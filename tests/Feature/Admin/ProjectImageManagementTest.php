<?php

namespace Tests\Feature\Admin;

use App\Livewire\Admin\ProjectForm;
use App\Models\Project;
use App\Models\ProjectImage;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class ProjectImageManagementTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');
        config(['media.disk' => 'public']);

        Role::firstOrCreate(['name' => 'Administrador']);
    }

    public function test_admin_creates_a_project_with_gallery_images_and_a_cover_selected_from_them(): void
    {
        $admin = $this->admin();

        $component = Livewire::actingAs($admin)
            ->test(ProjectForm::class)
            ->set('name', 'Obra de prueba')
            ->set('type', 'Carreteras')
            ->set('municipality', 'Terrassa')
            ->set('province', 'Barcelona')
            ->set('status', 'En ejecución')
            ->set('contracting_administration', 'Ayuntamiento de Terrassa')
            ->set('year', '2026')
            ->set('scope_of_works', 'Trabajos de prueba')
            ->set('newImages.proceso', [UploadedFile::fake()->image('proceso.jpg', 120, 90)])
            ->set('newImages.resultado', [UploadedFile::fake()->image('resultado.jpg', 120, 90)])
            ->call('setNewCover', 'resultado', 0)
            ->call('save')
            ->assertHasNoErrors();

        $project = Project::query()->firstOrFail();

        $component->assertRedirect(route('admin.projects.edit', $project));

        $this->assertSame(1, $project->procesoImages()->count());
        $this->assertSame(1, $project->resultadoImages()->count());
        $this->assertSame(2, $project->images()->count());

        $cover = $project->coverImage()->firstOrFail();

        $this->assertSame(ProjectImage::COLLECTION_RESULTADO, $cover->collection);
        $this->assertTrue($cover->is_cover);
    }

    public function test_admin_moves_reorders_covers_and_deletes_individual_images(): void
    {
        $admin = $this->admin();
        $project = $this->project();

        $first = $this->image($project, ProjectImage::COLLECTION_PROCESO, 'projects/first.jpg', 0);
        $second = $this->image($project, ProjectImage::COLLECTION_PROCESO, 'projects/second.jpg', 1);
        $result = $this->image($project, ProjectImage::COLLECTION_RESULTADO, 'projects/result.jpg', 0);

        Livewire::actingAs($admin)
            ->test(ProjectForm::class, ['project' => $project])
            ->call('reorderImages', ProjectImage::COLLECTION_PROCESO, [$second->id, $first->id])
            ->assertHasNoErrors();

        $this->assertSame(0, $second->refresh()->sort_order);
        $this->assertSame(1, $first->refresh()->sort_order);

        Livewire::actingAs($admin)
            ->test(ProjectForm::class, ['project' => $project])
            ->call('moveImage', $first->id, ProjectImage::COLLECTION_RESULTADO)
            ->assertHasNoErrors();

        $this->assertSame(ProjectImage::COLLECTION_RESULTADO, $first->refresh()->collection);
        $this->assertSame(1, $first->sort_order);

        Livewire::actingAs($admin)
            ->test(ProjectForm::class, ['project' => $project])
            ->call('setCover', $first->id)
            ->assertHasNoErrors();

        $this->assertTrue($first->refresh()->is_cover);
        $this->assertFalse($result->refresh()->is_cover);

        Livewire::actingAs($admin)
            ->test(ProjectForm::class, ['project' => $project])
            ->call('removeImage', $second->id)
            ->assertHasNoErrors();

        $this->assertDatabaseMissing('project_images', ['id' => $second->id]);
        Storage::disk('public')->assertMissing('projects/second.jpg');
    }

    public function test_deleting_a_project_removes_its_images_and_files(): void
    {
        $admin = $this->admin();
        $project = $this->project();
        $image = $this->image($project, ProjectImage::COLLECTION_PROCESO, 'projects/delete-me.jpg', 0);

        $this->actingAs($admin)
            ->delete(route('admin.projects.destroy', $project))
            ->assertRedirect(route('admin.projects.index'));

        $this->assertDatabaseMissing('project_images', ['id' => $image->id]);
        $this->assertDatabaseMissing('projects', ['id' => $project->id]);
        Storage::disk('public')->assertMissing('projects/delete-me.jpg');
    }

    public function test_admin_updates_an_existing_project_without_creating_a_duplicate(): void
    {
        $admin = $this->admin();
        $project = $this->project(['name' => 'Nombre original']);

        $component = Livewire::actingAs($admin)
            ->test(ProjectForm::class, ['project' => $project])
            ->set('name', 'Nombre actualizado')
            ->set('status', 'Finalizada')
            ->call('save')
            ->assertHasNoErrors();

        $project->refresh();

        $component->assertRedirect(route('admin.projects.edit', $project));

        $this->assertSame(1, Project::query()->count());
        $this->assertSame('Nombre actualizado', $project->name);
        $this->assertSame('Finalizada', $project->status);
        $this->assertSame('nombre-actualizado', $project->slug);
    }

    public function test_admin_can_upload_a_dedicated_cover_image_on_create(): void
    {
        $admin = $this->admin();

        Livewire::actingAs($admin)
            ->test(ProjectForm::class)
            ->set('name', 'Obra con portada dedicada')
            ->set('type', 'Edificación')
            ->set('municipality', 'Terrassa')
            ->set('province', 'Barcelona')
            ->set('status', 'Adjudicada')
            ->set('contracting_administration', 'Generalitat')
            ->set('year', '2026')
            ->set('scope_of_works', 'Trabajos')
            ->set('coverUpload', UploadedFile::fake()->image('portada.jpg', 120, 90))
            ->call('save')
            ->assertHasNoErrors();

        $project = Project::query()->firstOrFail();
        $cover = $project->coverImage()->firstOrFail();

        $this->assertSame(ProjectImage::COLLECTION_PORTADA, $cover->collection);
        $this->assertTrue($cover->is_cover);
    }

    public function test_clearing_the_cover_does_not_resurrect_the_legacy_cover(): void
    {
        $admin = $this->admin();
        $project = $this->project(['cover_image' => 'https://example.com/legacy-cover.jpg']);

        $image = $this->image($project, ProjectImage::COLLECTION_PROCESO, 'projects/process.jpg', 0);

        Livewire::actingAs($admin)
            ->test(ProjectForm::class, ['project' => $project])
            ->call('setCover', $image->id)
            ->call('clearCover')
            ->assertHasNoErrors();

        $project->refresh();

        $this->assertNull($project->cover_image);
        $this->assertFalse($image->refresh()->is_cover);
        $this->assertSame(route('storage.serve', 'projects/process.jpg'), $project->cover_url);
    }

    public function test_legacy_images_are_imported_when_opening_the_editor(): void
    {
        $admin = $this->admin();
        $project = $this->project([
            'cover_image' => 'https://example.com/storage/projects/legacy-cover.jpg',
            'gallery_proceso' => ['https://example.com/storage/projects/legacy-process.jpg'],
            'gallery_resultado' => ['https://example.com/storage/projects/legacy-result.jpg'],
        ]);

        Livewire::actingAs($admin)
            ->test(ProjectForm::class, ['project' => $project])
            ->assertHasNoErrors();

        $project->refresh();

        $this->assertSame(3, $project->images()->count());
        $this->assertSame(1, $project->procesoImages()->count());
        $this->assertSame(1, $project->resultadoImages()->count());
        $this->assertSame('projects/legacy-cover.jpg', $project->coverImage()->firstOrFail()->path);
    }

    public function test_admin_can_replace_an_existing_image_keeping_its_position(): void
    {
        $admin = $this->admin();
        $project = $this->project();
        $image = $this->image($project, ProjectImage::COLLECTION_PROCESO, 'projects/old.jpg', 3);
        $oldPath = $image->path;

        Livewire::actingAs($admin)
            ->test(ProjectForm::class, ['project' => $project])
            ->set('replacementFiles.'.$image->id, UploadedFile::fake()->image('nueva.jpg', 120, 90))
            ->assertHasNoErrors();

        $image->refresh();

        $this->assertNotSame($oldPath, $image->path);
        $this->assertSame('nueva.jpg', $image->original_name);
        $this->assertSame(3, $image->sort_order);
        Storage::disk('public')->assertMissing($oldPath);
        Storage::disk('public')->assertExists($image->path);
    }

    public function test_non_admin_users_cannot_access_project_management(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('admin.projects.create'))
            ->assertForbidden();
    }

    public function test_admin_project_pages_render_the_livewire_image_manager(): void
    {
        $admin = $this->admin();
        $project = $this->project();
        $this->image($project, ProjectImage::COLLECTION_PROCESO, 'projects/render.jpg', 0);

        $this->actingAs($admin)
            ->get(route('admin.projects.create'))
            ->assertOk()
            ->assertSeeLivewire(ProjectForm::class)
            ->assertSee('Imágenes del proyecto');

        $this->actingAs($admin)
            ->get(route('admin.projects.edit', $project))
            ->assertOk()
            ->assertSeeLivewire(ProjectForm::class)
            ->assertSee('Proceso de ejecución')
            ->assertSee('Resultado final');
    }

    public function test_cover_falls_back_to_the_first_result_then_process_image(): void
    {
        $project = $this->project(['cover_image' => null]);

        $this->assertStringContainsString('dummyimage.com', $project->cover_url);

        $this->image($project, ProjectImage::COLLECTION_PROCESO, 'projects/process.jpg', 0);
        $result = $this->image($project, ProjectImage::COLLECTION_RESULTADO, 'projects/result.jpg', 0);

        $this->assertSame(route('storage.serve', $result->path), $project->refresh()->cover_url);
    }

    public function test_galleries_follow_the_project_status_order(): void
    {
        $project = $this->project(['status' => 'Finalizada']);

        $this->image($project, ProjectImage::COLLECTION_PROCESO, 'projects/process.jpg', 0);
        $this->image($project, ProjectImage::COLLECTION_RESULTADO, 'projects/result.jpg', 0);

        $galleries = $project->refresh()->load('images')->galleriesForDisplay();

        $this->assertSame(
            [ProjectImage::COLLECTION_RESULTADO, ProjectImage::COLLECTION_PROCESO],
            array_column($galleries, 'key'),
        );
    }

    private function admin(): User
    {
        $user = User::factory()->create();
        $user->assignRole('Administrador');

        return $user;
    }

    /**
     * @param  array<string, mixed>  $overrides
     */
    private function project(array $overrides = []): Project
    {
        return Project::create(array_merge([
            'name' => 'Obra de prueba',
            'slug' => 'obra-de-prueba-'.uniqid(),
            'type' => 'Carreteras',
            'municipality' => 'Terrassa',
            'province' => 'Barcelona',
            'status' => 'En ejecución',
            'contracting_administration' => 'Ayuntamiento de Terrassa',
            'year' => '2026',
            'scope_of_works' => 'Trabajos de prueba',
            'description' => 'Descripción',
            'sort_order' => 0,
        ], $overrides));
    }

    private function image(Project $project, string $collection, string $path, int $sortOrder): ProjectImage
    {
        Storage::disk('public')->put($path, 'fake-image-content');

        return $project->images()->create([
            'collection' => $collection,
            'path' => $path,
            'original_name' => basename($path),
            'sort_order' => $sortOrder,
            'is_cover' => false,
        ]);
    }
}
