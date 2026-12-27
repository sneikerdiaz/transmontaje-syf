<?php

namespace Tests\Feature\Admin;

use App\Models\PressNote;
use App\Models\Project;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class PressNoteDocumentTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');
        config(['media.disk' => 'public']);

        Role::firstOrCreate(['name' => 'Administrador']);
    }

    public function test_admin_can_create_a_press_note_with_only_a_pdf(): void
    {
        $project = $this->project();

        $response = $this->actingAs($this->admin())
            ->post(route('admin.projects.notes.store', $project), [
                'title' => 'Recorte de prensa',
                'media_name' => 'Diario Local',
                'published_at' => '2026-11-01',
                'summary' => 'Reseña escaneada.',
                'external_url' => '',
                'document' => UploadedFile::fake()->create('recorte.pdf', 120, 'application/pdf'),
            ]);

        $response->assertRedirect(route('admin.projects.edit', $project));

        $note = PressNote::query()->firstOrFail();

        $this->assertNull($note->external_url);
        $this->assertNotNull($note->document_path);
        $this->assertSame('recorte.pdf', $note->document_original_name);
        $this->assertGreaterThan(0, $note->document_size);
        Storage::disk('public')->assertExists($note->document_path);
    }

    public function test_admin_can_create_a_web_only_press_note(): void
    {
        $project = $this->project();

        $this->actingAs($this->admin())
            ->post(route('admin.projects.notes.store', $project), [
                'title' => 'Noticia digital',
                'media_name' => 'Portal de noticias',
                'published_at' => '2026-11-01',
                'external_url' => 'https://example.com/noticia',
            ])
            ->assertRedirect(route('admin.projects.edit', $project));

        $note = PressNote::query()->firstOrFail();

        $this->assertSame('https://example.com/noticia', $note->external_url);
        $this->assertNull($note->document_path);
    }

    public function test_a_press_note_requires_a_url_or_a_pdf(): void
    {
        $project = $this->project();

        $this->actingAs($this->admin())
            ->post(route('admin.projects.notes.store', $project), [
                'title' => 'Nota sin fuente',
                'media_name' => 'Medio',
                'published_at' => '2026-11-01',
                'external_url' => '',
            ])
            ->assertSessionHasErrors('external_url');

        $this->assertDatabaseCount('press_notes', 0);
    }

    public function test_only_pdf_files_are_accepted(): void
    {
        $project = $this->project();

        $this->actingAs($this->admin())
            ->post(route('admin.projects.notes.store', $project), [
                'title' => 'Documento incorrecto',
                'media_name' => 'Medio',
                'published_at' => '2026-11-01',
                'document' => UploadedFile::fake()->create('nota.docx', 80, 'application/msword'),
            ])
            ->assertSessionHasErrors('document');

        $this->assertDatabaseCount('press_notes', 0);
    }

    public function test_admin_can_replace_a_press_note_pdf(): void
    {
        $note = $this->noteWithPdf();
        $oldPath = $note->document_path;

        $this->actingAs($this->admin())
            ->put(route('admin.projects.notes.update', [$note->project, $note]), [
                'title' => $note->title,
                'media_name' => $note->media_name,
                'published_at' => '2026-11-02',
                'external_url' => '',
                'document' => UploadedFile::fake()->create('nuevo.pdf', 140, 'application/pdf'),
            ])
            ->assertRedirect(route('admin.projects.edit', $note->project));

        $note->refresh();

        $this->assertNotSame($oldPath, $note->document_path);
        $this->assertSame('nuevo.pdf', $note->document_original_name);
        Storage::disk('public')->assertMissing($oldPath);
        Storage::disk('public')->assertExists($note->document_path);
    }

    public function test_admin_can_remove_a_press_note_pdf_keeping_a_web_link(): void
    {
        $note = $this->noteWithPdf();
        $oldPath = $note->document_path;

        $this->actingAs($this->admin())
            ->put(route('admin.projects.notes.update', [$note->project, $note]), [
                'title' => $note->title,
                'media_name' => $note->media_name,
                'published_at' => '2026-11-02',
                'external_url' => 'https://example.com/nota',
                'remove_document' => '1',
            ])
            ->assertRedirect(route('admin.projects.edit', $note->project));

        $note->refresh();

        $this->assertNull($note->document_path);
        $this->assertSame('https://example.com/nota', $note->external_url);
        Storage::disk('public')->assertMissing($oldPath);
    }

    public function test_deleting_a_press_note_removes_its_pdf(): void
    {
        $note = $this->noteWithPdf();
        $path = $note->document_path;

        $this->actingAs($this->admin())
            ->delete(route('admin.projects.notes.destroy', [$note->project, $note]))
            ->assertRedirect(route('admin.projects.edit', $note->project));

        $this->assertDatabaseMissing('press_notes', ['id' => $note->id]);
        Storage::disk('public')->assertMissing($path);
    }

    public function test_deleting_a_project_removes_its_press_note_pdfs(): void
    {
        $note = $this->noteWithPdf();
        $project = $note->project;
        $path = $note->document_path;

        $this->actingAs($this->admin())
            ->delete(route('admin.projects.destroy', $project))
            ->assertRedirect(route('admin.projects.index'));

        $this->assertDatabaseMissing('press_notes', ['id' => $note->id]);
        Storage::disk('public')->assertMissing($path);
    }

    public function test_pdf_document_is_served_with_the_correct_content_type(): void
    {
        $note = $this->noteWithPdf();

        $this->get(route('tsyf.nota.document', $note))
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf');
    }

    public function test_document_route_returns_404_when_note_has_no_pdf(): void
    {
        $project = $this->project();
        $note = $project->pressNotes()->create([
            'title' => 'Solo web',
            'media_name' => 'Medio',
            'published_at' => '2026-11-01',
            'external_url' => 'https://example.com',
        ]);

        $this->get(route('tsyf.nota.document', $note))->assertNotFound();
    }

    public function test_document_url_uses_the_configured_public_media_base(): void
    {
        config([
            'media.disk' => 's3',
            'media.public_url' => 'https://media.example.com/base/',
        ]);

        $note = new PressNote(['document_path' => 'press-notes/nota.pdf']);

        $this->assertSame(
            'https://media.example.com/base/press-notes/nota.pdf',
            $note->documentUrl(),
        );
    }

    public function test_document_url_falls_back_to_the_native_s3_url(): void
    {
        config([
            'media.disk' => 's3',
            'media.public_url' => null,
            'filesystems.disks.s3.bucket' => 'test-bucket',
            'filesystems.disks.s3.region' => 'us-east-1',
            'filesystems.disks.s3.url' => null,
            'filesystems.disks.s3.key' => 'testing',
            'filesystems.disks.s3.secret' => 'testing',
        ]);

        // El disco s3 está simulado en Tests\TestCase; para comprobar la URL
        // nativa se resuelve el adaptador real solo para generarla (sin red).
        Storage::forgetDisk('s3');

        $url = (new PressNote(['document_path' => 'press-notes/nota.pdf']))->documentUrl();

        $this->assertIsString($url);
        $this->assertStringContainsString('test-bucket', $url);
        $this->assertStringEndsWith('press-notes/nota.pdf', $url);
    }

    private function admin(): User
    {
        $user = User::factory()->create();
        $user->assignRole('Administrador');

        return $user;
    }

    private function project(): Project
    {
        return Project::create([
            'name' => 'Obra de prueba',
            'slug' => 'obra-de-prueba-'.uniqid(),
            'type' => 'Carreteras',
            'municipality' => 'Terrassa',
            'province' => 'Barcelona',
            'status' => 'En ejecución',
            'contracting_administration' => 'Ayuntamiento de Terrassa',
            'year' => '2026',
            'scope_of_works' => 'Trabajos de prueba',
            'sort_order' => 0,
        ]);
    }

    private function noteWithPdf(): PressNote
    {
        $project = $this->project();
        $path = 'press-notes/nota.pdf';

        Storage::disk('public')->put($path, 'fake-pdf-content');

        return $project->pressNotes()->create([
            'title' => 'Recorte de prensa',
            'media_name' => 'Diario Local',
            'published_at' => '2026-11-01',
            'summary' => 'Reseña escaneada.',
            'external_url' => null,
            'document_path' => $path,
            'document_original_name' => 'nota.pdf',
            'document_size' => 1024,
        ]);
    }
}
