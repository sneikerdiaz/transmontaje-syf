<?php

namespace App\Console\Commands;

use App\Models\Project;
use App\Services\LegacyProjectImageImporter;
use Illuminate\Console\Command;

class BackfillProjectImages extends Command
{
    protected $signature = 'projects:backfill-images
                            {--dry-run : Muestra los cambios sin guardarlos}
                            {--project= : Procesa únicamente el proyecto con este ID}';

    protected $description = 'Migra las portadas y galerías heredadas (columnas JSON/URL) a la tabla project_images.';

    public function handle(LegacyProjectImageImporter $importer): int
    {
        $query = Project::query()->orderBy('id');

        if ($this->option('project') !== null) {
            $query->whereKey((int) $this->option('project'));
        }

        $projects = $query->get();

        if ($projects->isEmpty()) {
            $this->warn('No hay proyectos que migrar.');

            return self::SUCCESS;
        }

        $dryRun = (bool) $this->option('dry-run');
        $migrated = 0;
        $skipped = 0;

        foreach ($projects as $project) {
            if ($project->images()->exists()) {
                $this->line("· #{$project->id} {$project->name}: ya tiene imágenes en project_images, se omite.");
                $skipped++;

                continue;
            }

            $rows = $importer->rows($project);

            if ($rows === []) {
                $this->line("· #{$project->id} {$project->name}: sin imágenes heredadas.");
                $skipped++;

                continue;
            }

            $this->line(sprintf(
                '%s #%d %s: %d imagen(es)%s',
                $dryRun ? '[dry-run]' : 'Migrando',
                $project->id,
                $project->name,
                count($rows),
                $this->coverSummary($rows),
            ));

            if (! $dryRun) {
                $importer->import($project);
            }

            $migrated++;
        }

        $this->newLine();
        $this->info($dryRun
            ? "Simulación completada: {$migrated} proyecto(s) se migrarían, {$skipped} omitido(s)."
            : "Backfill completado: {$migrated} proyecto(s) migrado(s), {$skipped} omitido(s).");

        return self::SUCCESS;
    }

    /**
     * @param  list<array{collection: string, path: string, original_name: string, sort_order: int, is_cover: bool}>  $rows
     */
    private function coverSummary(array $rows): string
    {
        foreach ($rows as $row) {
            if ($row['is_cover']) {
                return ' · portada: '.$row['original_name'];
            }
        }

        return ' · sin portada explícita';
    }
}
