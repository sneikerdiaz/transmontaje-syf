<?php

namespace App\Livewire\Admin;

use App\Models\Project;
use App\Models\ProjectImage;
use App\Services\LegacyProjectImageImporter;
use App\Services\MediaStorage;
use App\Services\ProjectImageManager;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use App\Livewire\Concerns\AuthorizesAdmin;
use Livewire\Component;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Livewire\WithFileUploads;
use Throwable;

class ProjectForm extends Component
{
    use AuthorizesAdmin;
    use WithFileUploads;

    public ?Project $project = null;

    public string $name = '';

    public string $type = '';

    public string $municipality = '';

    public string $province = '';

    public string $status = '';

    public string $contracting_administration = '';

    public string $year = '';

    public string $contract_data = '';

    public string $scope_of_works = '';

    public string $description = '';

    public int $sort_order = 0;

    /** @var array<string, array<int, TemporaryUploadedFile>> */
    public array $newImages = [
        ProjectImage::COLLECTION_PROCESO => [],
        ProjectImage::COLLECTION_RESULTADO => [],
        ProjectImage::COLLECTION_PORTADA => [],
    ];

    /** @var array<int, TemporaryUploadedFile> */
    public array $replacementFiles = [];

    /** @var TemporaryUploadedFile|null */
    public $coverUpload = null;

    /**
     * Portada seleccionada para imágenes todavía no guardadas.
     * Formato: "existing:{id}" o "new:{collection}:{index}".
     */
    public ?string $coverSelection = null;

    /** @var list<string> */
    public array $statusOptions = [];

    public function boot(): void
    {
        abort_unless(
            auth()->check() && auth()->user()->hasAnyRole(['Administrador', 'admin']),
            403,
        );
    }

    public function mount(?Project $project = null): void
    {
        $this->project = $project;
        $this->statusOptions = Project::statuses();

        if ($project instanceof Project) {
            Gate::authorize('update', $project);

            // Proyectos creados antes de project_images: se importan sus
            // galerías heredadas al abrir el editor por primera vez.
            app(LegacyProjectImageImporter::class)->import($project);

            $this->fill([
                'name' => $project->name,
                'type' => $project->type,
                'municipality' => $project->municipality,
                'province' => $project->province,
                'status' => $project->status,
                'contracting_administration' => $project->contracting_administration,
                'year' => $project->year,
                'contract_data' => (string) $project->contract_data,
                'scope_of_works' => $project->scope_of_works,
                'description' => (string) $project->description,
                'sort_order' => (int) $project->sort_order,
            ]);

            return;
        }

        Gate::authorize('create', Project::class);
    }

    /**
     * @return array<string, mixed>
     */
    protected function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'type' => ['required', 'string', 'max:255'],
            'municipality' => ['required', 'string', 'max:255'],
            'province' => ['required', 'string', 'max:255'],
            'status' => ['required', 'string', 'in:'.implode(',', Project::STATUSES)],
            'contracting_administration' => ['required', 'string', 'max:255'],
            'year' => ['required', 'string', 'max:20'],
            'contract_data' => ['nullable', 'string', 'max:2000'],
            'scope_of_works' => ['required', 'string'],
            'description' => ['nullable', 'string'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'newImages.proceso' => ['array', 'max:'.ProjectImageManager::MAX_GALLERY_IMAGES],
            'newImages.proceso.*' => ['image', 'max:10240'],
            'newImages.resultado' => ['array', 'max:'.ProjectImageManager::MAX_GALLERY_IMAGES],
            'newImages.resultado.*' => ['image', 'max:10240'],
            'newImages.portada' => ['array', 'max:1'],
            'newImages.portada.*' => ['image', 'max:10240'],
            'coverUpload' => ['nullable', 'image', 'max:10240'],
            'replacementFiles.*' => ['nullable', 'image', 'max:10240'],
        ];
    }

    /**
     * @return array<string, string>
     */
    protected function messages(): array
    {
        return [
            'newImages.proceso.*.image' => 'Cada archivo de la galería de proceso debe ser una imagen válida.',
            'newImages.proceso.*.max' => 'Cada imagen de proceso puede pesar como máximo 10 MB.',
            'newImages.resultado.*.image' => 'Cada archivo de la galería de resultado debe ser una imagen válida.',
            'newImages.resultado.*.max' => 'Cada imagen de resultado puede pesar como máximo 10 MB.',
            'newImages.portada.*.image' => 'La portada debe ser una imagen válida.',
            'newImages.portada.*.max' => 'La portada puede pesar como máximo 10 MB.',
            'coverUpload.image' => 'La portada debe ser una imagen válida.',
            'coverUpload.max' => 'La portada puede pesar como máximo 10 MB.',
            'replacementFiles.*.image' => 'El archivo de reemplazo debe ser una imagen válida.',
            'replacementFiles.*.max' => 'La imagen de reemplazo puede pesar como máximo 10 MB.',
        ];
    }

    public function save(): void
    {
        $validated = $this->validate();
        $this->assertGalleryCapacity();

        $manager = app(ProjectImageManager::class);
        $media = app(MediaStorage::class);
        $storedPaths = [];

        try {
            $project = DB::transaction(function () use ($validated, $manager, &$storedPaths) {
                $data = [
                    'name' => trim($validated['name']),
                    'type' => trim($validated['type']),
                    'municipality' => trim($validated['municipality']),
                    'province' => trim($validated['province']),
                    'status' => $validated['status'],
                    'contracting_administration' => trim($validated['contracting_administration']),
                    'year' => trim($validated['year']),
                    'contract_data' => trim((string) ($validated['contract_data'] ?? '')),
                    'scope_of_works' => trim($validated['scope_of_works']),
                    'description' => trim((string) ($validated['description'] ?? '')),
                    'sort_order' => (int) ($validated['sort_order'] ?? 0),
                ];

                if ($this->project instanceof Project) {
                    $project = $this->project;
                    $data['slug'] = Project::generateUniqueSlug($data['name'], $project->id);
                    $project->update($data);
                } else {
                    $data['slug'] = Project::generateUniqueSlug($data['name']);
                    $project = Project::create($data);
                }

                $created = [];

                foreach ($this->newImages as $collection => $files) {
                    foreach ($files as $index => $file) {
                        $image = $manager->add($project, $collection, $file);
                        $storedPaths[] = $image->path;
                        $created[$collection][$index] = $image;
                    }
                }

                if ($this->coverUpload !== null) {
                    $image = $manager->add($project, ProjectImage::COLLECTION_PORTADA, $this->coverUpload);
                    $storedPaths[] = $image->path;
                }

                $this->applyCoverSelection($project, $created, $manager);

                return $project;
            });
        } catch (Throwable $exception) {
            foreach ($storedPaths as $path) {
                $media->deleteIfUnreferenced($path);
            }

            throw $exception;
        }

        $this->newImages = [
            ProjectImage::COLLECTION_PROCESO => [],
            ProjectImage::COLLECTION_RESULTADO => [],
            ProjectImage::COLLECTION_PORTADA => [],
        ];
        $this->coverUpload = null;
        $this->coverSelection = null;

        session()->flash('status', $this->project ? 'Proyecto actualizado correctamente.' : 'Proyecto creado correctamente. Ahora puedes gestionar sus imágenes y notas de prensa.');

        $this->redirectRoute('admin.projects.edit', $project, navigate: true);
    }

    public function removeImage(int $imageId): void
    {
        $image = $this->ownedImage($imageId);

        app(ProjectImageManager::class)->remove($image);

        $this->dispatch('project-image-updated');
    }

    public function moveImage(int $imageId, string $collection): void
    {
        $this->assertGalleryCollection($collection);

        $image = $this->ownedImage($imageId);

        app(ProjectImageManager::class)->move($image, $collection);

        $this->dispatch('project-image-updated');
    }

    public function setCover(int $imageId): void
    {
        $project = $this->requireProject();
        $image = $this->ownedImage($imageId);

        app(ProjectImageManager::class)->setCover($project, $image);

        $this->coverUpload = null;
        $this->coverSelection = null;

        $this->dispatch('project-image-updated');
    }

    public function clearCover(): void
    {
        if ($this->project instanceof Project) {
            app(ProjectImageManager::class)->clearCover($this->project);
        }

        $this->coverSelection = null;

        $this->dispatch('project-image-updated');
    }

    /**
     * @param  array<int, int|string>  $orderedIds
     */
    public function reorderImages(string $collection, array $orderedIds): void
    {
        $this->assertGalleryCollection($collection);

        app(ProjectImageManager::class)->reorder($this->requireProject(), $collection, $orderedIds);
    }

    public function moveImageUp(int $imageId): void
    {
        $this->shiftImage($imageId, -1);
    }

    public function moveImageDown(int $imageId): void
    {
        $this->shiftImage($imageId, 1);
    }

    public function updatedReplacementFiles(mixed $value, string $key): void
    {
        $imageId = (int) $key;
        $file = $this->replacementFiles[$imageId] ?? null;

        if ($file === null) {
            return;
        }

        $this->validate([
            'replacementFiles.*' => ['image', 'max:10240'],
        ]);

        $image = $this->ownedImage($imageId);

        app(ProjectImageManager::class)->replace($image, $file);

        unset($this->replacementFiles[$imageId]);

        session()->flash('status', 'Imagen reemplazada correctamente.');

        $this->dispatch('project-image-updated');
    }

    public function removeNewImage(string $collection, int $index): void
    {
        $this->assertCollection($collection);

        if (! isset($this->newImages[$collection][$index])) {
            return;
        }

        unset($this->newImages[$collection][$index]);
        $this->newImages[$collection] = array_values($this->newImages[$collection]);

        if (str_starts_with((string) $this->coverSelection, 'new:'.$collection.':')) {
            $this->coverSelection = null;
        }

        $this->clearSelectionIfMissing();
    }

    public function moveNewImage(string $collection, int $index, string $target): void
    {
        $this->assertCollection($collection);
        $this->assertGalleryCollection($target);

        if ($collection === $target || ! isset($this->newImages[$collection][$index])) {
            return;
        }

        $file = $this->newImages[$collection][$index];

        unset($this->newImages[$collection][$index]);
        $this->newImages[$collection] = array_values($this->newImages[$collection]);
        $this->newImages[$target][] = $file;

        $this->coverSelection = null;
    }

    public function setNewCover(string $collection, int $index): void
    {
        $this->assertCollection($collection);

        if (! isset($this->newImages[$collection][$index])) {
            return;
        }

        $this->coverUpload = null;
        $this->coverSelection = 'new:'.$collection.':'.$index;
    }

    public function clearNewCover(): void
    {
        $this->coverSelection = null;
    }

    public function updatedCoverUpload(): void
    {
        $this->coverSelection = null;
    }

    public function removeCoverUpload(): void
    {
        $this->coverUpload = null;
    }

    public function updatedNewImages(mixed $value, string $key): void
    {
        $collection = str_contains($key, '.') ? explode('.', $key)[0] : $key;

        if (! in_array($collection, ProjectImage::COLLECTIONS, true)) {
            return;
        }

        if ($collection === ProjectImage::COLLECTION_PORTADA) {
            $this->newImages[$collection] = array_slice(
                array_values($this->newImages[$collection] ?? []),
                0,
                1,
            );
            $this->coverSelection = null;
        }
    }

    public function render(): View
    {
        $images = $this->project instanceof Project
            ? $this->project->images()->ordered()->get()
            : collect();

        $grouped = $images->groupBy('collection');

        return view('livewire.admin.project-form', [
            'procesoImages' => $grouped->get(ProjectImage::COLLECTION_PROCESO, collect()),
            'resultadoImages' => $grouped->get(ProjectImage::COLLECTION_RESULTADO, collect()),
            'portadaImage' => $grouped->get(ProjectImage::COLLECTION_PORTADA, collect())->first(),
            'coverImage' => $images->firstWhere('is_cover', true),
            'maxGalleryImages' => ProjectImageManager::MAX_GALLERY_IMAGES,
        ]);
    }

    private function shiftImage(int $imageId, int $direction): void
    {
        $image = $this->ownedImage($imageId);
        $project = $this->requireProject();

        $ids = $project->images()
            ->where('collection', $image->collection)
            ->ordered()
            ->pluck('id')
            ->map(fn ($id) => (int) $id)
            ->all();

        $currentIndex = array_search((int) $image->id, $ids, true);

        if ($currentIndex === false) {
            return;
        }

        $targetIndex = $currentIndex + $direction;

        if ($targetIndex < 0 || $targetIndex >= count($ids)) {
            return;
        }

        $moved = array_splice($ids, $currentIndex, 1);
        array_splice($ids, $targetIndex, 0, $moved);

        app(ProjectImageManager::class)->reorder($project, $image->collection, $ids);
    }

    private function applyCoverSelection(Project $project, array $created, ProjectImageManager $manager): void
    {
        if ($this->coverSelection === null || $this->coverSelection === '') {
            return;
        }

        [$type, $first, $second] = array_pad(explode(':', $this->coverSelection, 3), 3, null);

        if ($type === 'existing' && $first !== null) {
            $image = $project->images()->whereKey((int) $first)->first();

            if ($image instanceof ProjectImage) {
                $manager->setCover($project, $image);
            }

            return;
        }

        if ($type === 'new' && $first !== null && $second !== null) {
            $image = $created[$first][(int) $second] ?? null;

            if ($image instanceof ProjectImage) {
                $manager->setCover($project, $image);
            }
        }
    }

    private function assertGalleryCapacity(): void
    {
        foreach (ProjectImage::GALLERY_COLLECTIONS as $collection) {
            $existing = $this->project instanceof Project
                ? $this->project->images()->where('collection', $collection)->count()
                : 0;

            $new = count($this->newImages[$collection] ?? []);

            if ($existing + $new > ProjectImageManager::MAX_GALLERY_IMAGES) {
                throw ValidationException::withMessages([
                    'newImages.'.$collection => 'La galería de '.$collection.' admite un máximo de '.ProjectImageManager::MAX_GALLERY_IMAGES.' imágenes.',
                ]);
            }
        }
    }

    private function clearSelectionIfMissing(): void
    {
        if ($this->coverSelection === null || ! str_starts_with($this->coverSelection, 'new:')) {
            return;
        }

        [, $collection, $index] = array_pad(explode(':', $this->coverSelection, 3), 3, null);

        if ($collection === null || $index === null || ! isset($this->newImages[$collection][(int) $index])) {
            $this->coverSelection = null;
        }
    }

    private function ownedImage(int $imageId): ProjectImage
    {
        $project = $this->requireProject();

        $image = $project->images()->whereKey($imageId)->first();

        if (! $image instanceof ProjectImage) {
            throw ValidationException::withMessages([
                'images' => 'La imagen indicada no pertenece a este proyecto.',
            ]);
        }

        Gate::authorize('manageImages', $project);

        return $image;
    }

    private function requireProject(): Project
    {
        if (! $this->project instanceof Project) {
            throw ValidationException::withMessages([
                'images' => 'Guarda el proyecto antes de gestionar sus imágenes.',
            ]);
        }

        return $this->project;
    }

    private function assertCollection(string $collection): void
    {
        if (! in_array($collection, ProjectImage::COLLECTIONS, true)) {
            throw ValidationException::withMessages([
                'images' => 'La sección de imágenes no es válida.',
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
