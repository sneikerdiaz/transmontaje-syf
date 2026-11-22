<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\ProjectImage;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PublicProjectGalleryTest extends TestCase
{
    use RefreshDatabase;

    public function test_finalized_projects_show_the_result_gallery_before_the_process_gallery(): void
    {
        Storage::fake('public');
        config(['media.disk' => 'public']);

        $project = $this->project('Finalizada');

        $this->image($project, ProjectImage::COLLECTION_PROCESO, 'projects/process.jpg');
        $this->image($project, ProjectImage::COLLECTION_RESULTADO, 'projects/result.jpg');

        $this->get(route('tsyf.proyecto', $project))
            ->assertOk()
            ->assertSeeInOrder(['Resultado final', 'Proceso de ejecución']);
    }

    public function test_projects_in_progress_show_the_process_gallery_before_the_result_gallery(): void
    {
        Storage::fake('public');
        config(['media.disk' => 'public']);

        $project = $this->project('En ejecución');

        $this->image($project, ProjectImage::COLLECTION_PROCESO, 'projects/process.jpg');
        $this->image($project, ProjectImage::COLLECTION_RESULTADO, 'projects/result.jpg');

        $this->get(route('tsyf.proyecto', $project))
            ->assertOk()
            ->assertSeeInOrder(['Proceso de ejecución', 'Resultado final']);
    }

    private function project(string $status): Project
    {
        return Project::create([
            'name' => 'Obra pública de prueba',
            'slug' => 'obra-publica-de-prueba',
            'type' => 'Carreteras',
            'municipality' => 'Terrassa',
            'province' => 'Barcelona',
            'status' => $status,
            'contracting_administration' => 'Ayuntamiento de Terrassa',
            'year' => '2026',
            'scope_of_works' => 'Trabajos de prueba',
            'description' => 'Descripción',
            'sort_order' => 0,
        ]);
    }

    private function image(Project $project, string $collection, string $path): ProjectImage
    {
        Storage::disk('public')->put($path, 'fake-image-content');

        return $project->images()->create([
            'collection' => $collection,
            'path' => $path,
            'original_name' => basename($path),
            'sort_order' => 0,
            'is_cover' => false,
        ]);
    }
}
