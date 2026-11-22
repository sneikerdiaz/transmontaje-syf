<?php

namespace App\Services;

use App\Models\Project;
use App\Models\ProjectImage;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/**
 * Operaciones sobre las imágenes de un proyecto.
 *
 * Mantiene las invariantes del dominio: una sola portada por proyecto, orden
 * consecutivo por colección, límites por galería y borrado seguro de archivos.
 */
class ProjectImageManager
{
    public const MAX_GALLERY_IMAGES = 30;

    public function __construct(private readonly MediaStorage $media) {}

    public function add(
        Project $project,
        string $collection,
        UploadedFile $file,
        ?int $sortOrder = null,
    ): ProjectImage {
        $this->assertCollection($collection);

        if ($collection !== ProjectImage::COLLECTION_PORTADA) {
            $this->assertGalleryHasRoom($project, $collection);
        }

        return DB::transaction(function () use ($project, $collection, $file, $sortOrder) {
            if ($collection === ProjectImage::COLLECTION_PORTADA) {
                $this->removePortadaImages($project);
            }

            $path = $this->media->store($file);

            try {
                $image = $project->images()->create([
                    'collection' => $collection,
                    'path' => $path,
                    'original_name' => $file->getClientOriginalName(),
                    'sort_order' => $sortOrder ?? $this->nextSortOrder($project, $collection),
                    'is_cover' => false,
                ]);
            } catch (\Throwable $exception) {
                $this->media->deleteIfUnreferenced($path);

                throw $exception;
            }

            if ($collection === ProjectImage::COLLECTION_PORTADA) {
                $this->markAsCover($project, $image);
            }

            return $image->refresh();
        });
    }

    public function remove(ProjectImage $image): void
    {
        $path = $image->path;

        $image->delete();

        DB::afterCommit(fn () => $this->media->deleteIfUnreferenced($path));
    }

    public function replace(ProjectImage $image, UploadedFile $file): ProjectImage
    {
        $oldPath = $image->path;
        $newPath = $this->media->store($file);

        try {
            $image->update([
                'path' => $newPath,
                'original_name' => $file->getClientOriginalName(),
            ]);
        } catch (\Throwable $exception) {
            $this->media->deleteIfUnreferenced($newPath);

            throw $exception;
        }

        DB::afterCommit(fn () => $this->media->deleteIfUnreferenced($oldPath));

        return $image->refresh();
    }

    public function move(ProjectImage $image, string $collection): ProjectImage
    {
        $this->assertCollection($collection);

        if ($image->collection === $collection) {
            return $image;
        }

        if ($collection === ProjectImage::COLLECTION_PORTADA) {
            return DB::transaction(function () use ($image) {
                $this->removePortadaImages($image->project, $image->id);

                $image->update([
                    'collection' => ProjectImage::COLLECTION_PORTADA,
                    'sort_order' => 0,
                ]);

                $this->markAsCover($image->project, $image);

                return $image->refresh();
            });
        }

        $this->assertGalleryHasRoom($image->project, $collection);

        $image->update([
            'collection' => $collection,
            'sort_order' => $this->nextSortOrder($image->project, $collection),
        ]);

        return $image->refresh();
    }

    /**
     * @param  array<int, int|string>  $orderedIds
     */
    public function reorder(Project $project, string $collection, array $orderedIds): void
    {
        $this->assertGalleryCollection($collection);

        $orderedIds = array_values(array_map('intval', $orderedIds));

        $existingIds = $project->images()
            ->where('collection', $collection)
            ->pluck('id')
            ->map(fn ($id) => (int) $id)
            ->all();

        sort($existingIds);
        $sortedRequested = $orderedIds;
        sort($sortedRequested);

        if ($existingIds !== $sortedRequested) {
            throw ValidationException::withMessages([
                'images' => 'No se pudo reordenar: la lista de imágenes no coincide con la galería.',
            ]);
        }

        DB::transaction(function () use ($project, $collection, $orderedIds) {
            foreach ($orderedIds as $index => $id) {
                $project->images()
                    ->where('collection', $collection)
                    ->whereKey($id)
                    ->update(['sort_order' => $index]);
            }
        });
    }

    public function setCover(Project $project, ProjectImage $image): void
    {
        if ((int) $image->project_id !== (int) $project->id) {
            throw ValidationException::withMessages([
                'cover' => 'La imagen seleccionada no pertenece a este proyecto.',
            ]);
        }

        DB::transaction(function () use ($project, $image) {
            $this->removePortadaImages($project, $image->id);
            $this->markAsCover($project, $image);
        });
    }

    public function clearCover(Project $project): void
    {
        DB::transaction(function () use ($project) {
            $project->images()->update(['is_cover' => false]);
            $this->removePortadaImages($project);
            $project->update(['cover_image' => null]);
        });
    }

    public function cover(Project $project): ?ProjectImage
    {
        return $project->images()
            ->where('is_cover', true)
            ->orderBy('sort_order')
            ->first();
    }

    /**
     * Imágenes de una galería, ordenadas. Incluye la portada si pertenece a ella.
     *
     * @return Collection<int, ProjectImage>
     */
    public function gallery(Project $project, string $collection): Collection
    {
        return $project->images()
            ->where('collection', $collection)
            ->ordered()
            ->get();
    }

    private function markAsCover(Project $project, ProjectImage $image): void
    {
        $project->images()->update(['is_cover' => false]);

        $image->update(['is_cover' => true]);

        // La portada heredada deja de tener sentido en cuanto hay una nueva.
        if ($project->cover_image !== null) {
            $project->update(['cover_image' => null]);
        }
    }

    private function removePortadaImages(Project $project, ?int $exceptId = null): void
    {
        $images = $project->images()
            ->where('collection', ProjectImage::COLLECTION_PORTADA)
            ->when($exceptId !== null, fn ($query) => $query->whereKeyNot($exceptId))
            ->get();

        foreach ($images as $image) {
            $this->remove($image);
        }
    }

    private function nextSortOrder(Project $project, string $collection): int
    {
        $max = $project->images()
            ->where('collection', $collection)
            ->max('sort_order');

        return $max === null ? 0 : ((int) $max + 1);
    }

    private function assertGalleryHasRoom(Project $project, string $collection): void
    {
        $this->assertGalleryCollection($collection);

        if ($project->images()->where('collection', $collection)->count() >= self::MAX_GALLERY_IMAGES) {
            throw ValidationException::withMessages([
                'images' => 'Cada galería admite un máximo de '.self::MAX_GALLERY_IMAGES.' imágenes.',
            ]);
        }
    }

    private function assertCollection(string $collection): void
    {
        if (! in_array($collection, ProjectImage::COLLECTIONS, true)) {
            throw ValidationException::withMessages([
                'images' => 'La sección de imágenes seleccionada no es válida.',
            ]);
        }
    }

    private function assertGalleryCollection(string $collection): void
    {
        if (! in_array($collection, ProjectImage::GALLERY_COLLECTIONS, true)) {
            throw ValidationException::withMessages([
                'images' => 'La galería seleccionada no es válida.',
            ]);
        }
    }
}
