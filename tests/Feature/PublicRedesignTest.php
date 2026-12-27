<?php

namespace Tests\Feature;

use App\Models\Project;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PublicRedesignTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_has_public_navigation_and_no_implied_classification_or_stock_photo(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Construimos')
            ->assertSeeText('para lo público')
            ->assertSee(route('tsyf.proyectos'), false)
            ->assertSee(route('tsyf.notas-prensa'), false)
            ->assertSee(route('tsyf.trabajo'), false)
            ->assertSee(route('login'), false)
            ->assertSee('id="tsyf-mobile-menu"', false)
            ->assertDontSee('images.unsplash.com', false)
            ->assertDontSee('Clasificación exigida en todas')
            ->assertDontSee('ISO 9001');
    }

    public function test_actual_project_cover_is_in_home_and_gallery_and_no_artificial_image(): void
    {
        Storage::fake('public');
        config(['media.disk' => 'public']);
        $project = Project::create([
            'name' => 'Obra de prueba',
            'slug' => 'obra-de-prueba',
            'type' => 'Urbanización',
            'municipality' => 'Terrassa',
            'province' => 'Barcelona',
            'status' => 'En ejecución',
            'contracting_administration' => 'Ayuntamiento de prueba',
            'year' => '2026',
            'scope_of_works' => 'Trabajos de prueba',
            'description' => 'Descripción de prueba',
            'sort_order' => 0,
            'cover_image' => 'projects/test.jpg',
        ]);
        Storage::disk('public')->put('projects/test.jpg', 'synthetic image');
        $this->get('/')->assertOk()->assertSee($project->name)->assertSee($project->cover_url, false);
        $this->get('/proyectos')->assertOk()->assertSee($project->name)->assertSee($project->cover_url, false);
        $this->get(route('tsyf.proyecto', $project))->assertOk()->assertSee('Galería fotográfica');
    }
}
