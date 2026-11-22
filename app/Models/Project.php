<?php

namespace App\Models;

use App\Services\MediaStorage;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Str;

class Project extends Model
{
    /** @var list<string> */
    public const STATUSES = [
        'Finalizada',
        'En ejecución',
        'Adjudicada',
        'En licitación',
    ];

    protected $fillable = [
        'name',
        'slug',
        'type',
        'municipality',
        'province',
        'status',
        'contracting_administration',
        'year',
        'contract_data',
        'scope_of_works',
        'description',
        'cover_image',
        'gallery_proceso',
        'gallery_resultado',
        'sort_order',
    ];

    protected $casts = [
        'gallery_proceso' => 'array',
        'gallery_resultado' => 'array',
    ];

    public function pressNotes(): HasMany
    {
        return $this->hasMany(PressNote::class);
    }

    public function images(): HasMany
    {
        return $this->hasMany(ProjectImage::class);
    }

    public function coverImage(): HasOne
    {
        return $this->hasOne(ProjectImage::class)->where('is_cover', true);
    }

    public function procesoImages(): HasMany
    {
        return $this->images()->where('collection', ProjectImage::COLLECTION_PROCESO);
    }

    public function resultadoImages(): HasMany
    {
        return $this->images()->where('collection', ProjectImage::COLLECTION_RESULTADO);
    }

    public function portadaImages(): HasMany
    {
        return $this->images()->where('collection', ProjectImage::COLLECTION_PORTADA);
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    /**
     * @return list<string>
     */
    public static function statuses(): array
    {
        return self::STATUSES;
    }

    public static function generateUniqueSlug(string $name, ?int $exceptId = null): string
    {
        $base = Str::slug($name);
        $base = $base !== '' ? $base : 'proyecto';
        $slug = $base;
        $suffix = 2;

        while (self::query()
            ->where('slug', $slug)
            ->when($exceptId !== null, fn ($query) => $query->whereKeyNot($exceptId))
            ->exists()) {
            $slug = $base.'-'.$suffix++;
        }

        return $slug;
    }

    /**
     * URLs públicas de una galería. Usa project_images y, mientras existan
     * proyectos sin backfill, cae a las columnas JSON heredadas.
     *
     * @return list<string>
     */
    public function galleryUrls(string $collection): array
    {
        if (! in_array($collection, ProjectImage::GALLERY_COLLECTIONS, true)) {
            return [];
        }

        $allImages = $this->relationLoaded('images')
            ? $this->images
            : $this->images()->ordered()->get();

        if ($allImages->isNotEmpty()) {
            return $allImages
                ->where('collection', $collection)
                ->sortBy([['sort_order', 'asc'], ['id', 'asc']])
                ->values()
                ->map(fn (ProjectImage $image): string => $image->url)
                ->all();
        }

        $legacy = $collection === ProjectImage::COLLECTION_PROCESO
            ? $this->gallery_proceso
            : $this->gallery_resultado;

        $media = app(MediaStorage::class);

        return array_values(array_filter(array_map(
            fn ($value): string => $media->url((string) $value),
            (array) ($legacy ?? []),
        )));
    }

    /**
     * Galerías listas para pintar en la ficha pública, priorizando la que
     * corresponde al estado del proyecto.
     *
     * @return list<array{key: string, title: string, description: string, images: list<string>}>
     */
    public function galleriesForDisplay(): array
    {
        $proceso = [
            'key' => ProjectImage::COLLECTION_PROCESO,
            'title' => 'Proceso de ejecución',
            'description' => 'Trabajos ejecutados durante la obra.',
            'images' => $this->galleryUrls(ProjectImage::COLLECTION_PROCESO),
        ];

        $resultado = [
            'key' => ProjectImage::COLLECTION_RESULTADO,
            'title' => 'Resultado final',
            'description' => 'Estado de la obra una vez finalizada.',
            'images' => $this->galleryUrls(ProjectImage::COLLECTION_RESULTADO),
        ];

        $galleries = $this->status === 'Finalizada'
            ? [$resultado, $proceso]
            : [$proceso, $resultado];

        return array_values(array_filter(
            $galleries,
            fn (array $gallery): bool => $gallery['images'] !== [],
        ));
    }

    public function coverUrl(): Attribute
    {
        return Attribute::get(function (): string {
            $images = $this->relationLoaded('images')
                ? $this->images
                : $this->images()->ordered()->get();

            $cover = $images->firstWhere('is_cover', true);

            if ($cover instanceof ProjectImage) {
                return $cover->url;
            }

            // Si el proyecto ya usa project_images, nunca resucitamos la portada
            // heredada: el usuario pudo haberla quitado explícitamente.
            if ($images->isNotEmpty()) {
                foreach ([ProjectImage::COLLECTION_RESULTADO, ProjectImage::COLLECTION_PROCESO] as $collection) {
                    $candidate = $images
                        ->where('collection', $collection)
                        ->sortBy([['sort_order', 'asc'], ['id', 'asc']])
                        ->first();

                    if ($candidate instanceof ProjectImage) {
                        return $candidate->url;
                    }
                }

                return 'https://dummyimage.com/1200x760/12365a/f3f5f7.png&text=Obra+Publica';
            }

            $legacyCover = trim((string) $this->cover_image);

            if ($legacyCover !== '') {
                return app(MediaStorage::class)->url($legacyCover);
            }

            return 'https://dummyimage.com/1200x760/12365a/f3f5f7.png&text=Obra+Publica';
        });
    }
}
