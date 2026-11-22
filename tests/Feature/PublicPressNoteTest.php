<?php

namespace Tests\Feature;

use App\Models\PressNote;
use App\Models\Project;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PublicPressNoteTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');
        config([
            'media.disk' => 'public',
            'media.public_url' => null,
        ]);
    }

    public function test_pdf_only_notes_show_a_pdf_action_but_not_a_web_action(): void
    {
        $project = $this->project();
        $note = $this->note($project, [
            'document_path' => 'press-notes/recorte.pdf',
            'document_original_name' => 'recorte.pdf',
            'document_size' => 2048,
            'external_url' => null,
        ]);
        Storage::disk('public')->put($note->document_path, 'fake-pdf');

        $this->get(route('tsyf.notas-prensa'))
            ->assertOk()
            ->assertSee('Ver nota en PDF')
            ->assertSee(route('storage.serve', $note->document_path), false)
            ->assertDontSee('Ver noticia en el medio');

        $this->get(route('tsyf.proyecto', $project))
            ->assertOk()
            ->assertSee('Ver nota en PDF')
            ->assertSee(route('storage.serve', $note->document_path), false);
    }

    public function test_web_only_notes_keep_the_external_link(): void
    {
        $project = $this->project();
        $this->note($project, [
            'external_url' => 'https://example.com/noticia',
            'document_path' => null,
        ]);

        $this->get(route('tsyf.notas-prensa'))
            ->assertOk()
            ->assertSee('Ver noticia en el medio')
            ->assertSee('https://example.com/noticia', false)
            ->assertDontSee('Ver nota en PDF');
    }

    public function test_public_pages_use_the_configured_s3_media_url(): void
    {
        config([
            'media.disk' => 's3',
            'media.public_url' => 'https://transmontaje-syf-media.s3.amazonaws.com',
        ]);

        $project = $this->project();
        $this->note($project, [
            'document_path' => 'press-notes/recorte.pdf',
            'document_original_name' => 'recorte.pdf',
        ]);

        $this->get(route('tsyf.notas-prensa'))
            ->assertOk()
            ->assertSee(
                'https://transmontaje-syf-media.s3.amazonaws.com/press-notes/recorte.pdf',
                false,
            );
    }

    private function project(): Project
    {
        return Project::create([
            'name' => 'Obra pública de prueba',
            'slug' => 'obra-publica-de-prueba',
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

    /**
     * @param  array<string, mixed>  $overrides
     */
    private function note(Project $project, array $overrides = []): PressNote
    {
        return $project->pressNotes()->create(array_merge([
            'title' => 'Nota de prensa',
            'media_name' => 'Diario Local',
            'published_at' => '2026-11-01',
            'summary' => 'Resumen de la nota.',
            'external_url' => null,
        ], $overrides));
    }
}
