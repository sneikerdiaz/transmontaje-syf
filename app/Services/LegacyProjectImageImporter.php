<?php

namespace App\Services;

use App\Models\Project;
use App\Models\ProjectImage;
use Illuminate\Support\Facades\DB;

/**
 * Importa las portadas y galerías heredadas (columnas JSON con URLs) a
 * project_images. Es idempotente por proyecto: si ya hay filas, no hace nada.
 */
class LegacyProjectImageImporter
{
    public function __construct(private readonly MediaStorage $media) {}

    public function hasLegacyData(Project $project): bool
    {
        return $this->rows($project) !== [];
    }

    public function import(Project $project): int
    {
        if ($project->images()->exists()) {
            return 0;
        }

        $rows = $this->rows($project);

        if ($rows === []) {
            return 0;
        }

        DB::transaction(function () use ($project, $rows) {
            foreach ($rows as $row) {
                $project->images()->create($row);
            }
        });

        return count($rows);
    }

    /**
     * @return list<array{collection: string, path: string, original_name: string, sort_order: int, is_cover: bool}>
     */
    public function rows(Project $project): array
    {
        $rows = [];
        $pathIndexes = [];

        foreach (ProjectImage::GALLERY_COLLECTIONS as $collection) {
            $legacy = $collection === ProjectImage::COLLECTION_PROCESO
                ? (array) ($project->gallery_proceso ?? [])
                : (array) ($project->gallery_resultado ?? []);

            $order = 0;
            $seen = [];

            foreach ($legacy as $value) {
                $path = $this->media->pathFromUrl(is_string($value) ? $value : null);

                if ($path === '' || isset($seen[$path])) {
                    continue;
                }

                $seen[$path] = true;
                $pathIndexes[$path] = count($rows);

                $rows[] = [
                    'collection' => $collection,
                    'path' => $path,
                    'original_name' => $this->originalName($path),
                    'sort_order' => $order++,
                    'is_cover' => false,
                ];
            }
        }

        $coverPath = $this->media->pathFromUrl($project->cover_image);

        if ($coverPath !== '') {
            if (isset($pathIndexes[$coverPath])) {
                $rows[$pathIndexes[$coverPath]]['is_cover'] = true;
            } else {
                $rows[] = [
                    'collection' => ProjectImage::COLLECTION_PORTADA,
                    'path' => $coverPath,
                    'original_name' => $this->originalName($coverPath),
                    'sort_order' => 0,
                    'is_cover' => true,
                ];
            }
        }

        return $rows;
    }

    public function originalName(string $path): string
    {
        if (preg_match('#^https?://#i', $path) === 1) {
            $urlPath = (string) (parse_url($path, PHP_URL_PATH) ?: '');

            return basename($urlPath) ?: 'imagen';
        }

        return basename($path) ?: 'imagen';
    }
}
