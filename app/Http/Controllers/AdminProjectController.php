<?php

namespace App\Http\Controllers;

use App\Livewire\Admin\ProjectForm;
use App\Models\PressNote;
use App\Models\Project;
use App\Services\MediaStorage;
use App\Services\ProjectImageManager;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Throwable;

/**
 * CRUD de proyectos (obra pública) para el panel de Administración.
 *
 * La creación y edición de los datos del proyecto, así como la gestión de sus
 * imágenes, viven en el componente Livewire {@see ProjectForm}.
 * Este controlador se encarga del listado, el borrado y las notas de prensa.
 */
class AdminProjectController extends Controller
{
    public function __construct(
        private readonly ProjectImageManager $images,
        private readonly MediaStorage $media,
    ) {}

    public function index(): View
    {
        $projects = Project::query()
            ->withCount('pressNotes')
            ->orderBy('sort_order')
            ->orderBy('year', 'desc')
            ->paginate(12);

        return view('admin.projects.index', compact('projects'));
    }

    public function create(): View
    {
        return view('admin.projects.form', [
            'project' => null,
            'pressNotes' => collect(),
        ]);
    }

    public function edit(Project $project): View
    {
        $project->load('pressNotes');

        return view('admin.projects.form', [
            'project' => $project,
            'pressNotes' => $project->pressNotes,
        ]);
    }

    public function destroy(Project $project): RedirectResponse
    {
        foreach ($project->images()->get() as $image) {
            $this->images->remove($image);
        }

        // Se borra una a una para que se ejecute la limpieza del PDF asociado.
        foreach ($project->pressNotes()->get() as $note) {
            $note->delete();
        }

        $project->delete();

        return redirect()
            ->route('admin.projects.index')
            ->with('status', 'Proyecto, sus imágenes y sus notas de prensa eliminados correctamente.');
    }

    public function storeNote(Request $request, Project $project): RedirectResponse
    {
        $validated = $this->validateNote($request);

        $payload = $this->notePayload($validated);
        $storedPath = null;

        try {
            if ($request->hasFile('document')) {
                $file = $request->file('document');
                $storedPath = $this->media->store($file, 'press-notes');
                $payload = array_merge($payload, $this->documentPayload($file, $storedPath));
            }

            $project->pressNotes()->create($payload);
        } catch (Throwable $exception) {
            if ($storedPath !== null) {
                $this->media->deleteIfUnreferenced($storedPath);
            }

            throw $exception;
        }

        return redirect()
            ->route('admin.projects.edit', $project)
            ->with('status', 'Nota de prensa añadida correctamente.');
    }

    public function updateNote(Request $request, Project $project, PressNote $note): RedirectResponse
    {
        if ((int) $note->project_id !== (int) $project->id) {
            abort(404);
        }

        $validated = $this->validateNote($request, $note);

        $payload = $this->notePayload($validated);
        $oldPath = $note->document_path;
        $newPath = null;

        if ($request->hasFile('document')) {
            $file = $request->file('document');
            $newPath = $this->media->store($file, 'press-notes');
            $payload = array_merge($payload, $this->documentPayload($file, $newPath));
        } elseif ($request->boolean('remove_document')) {
            $payload = array_merge($payload, $this->emptyDocumentPayload());
        }

        try {
            $note->update($payload);
        } catch (Throwable $exception) {
            if ($newPath !== null) {
                $this->media->deleteIfUnreferenced($newPath);
            }

            throw $exception;
        }

        if (filled($oldPath) && $oldPath !== $note->document_path) {
            $this->media->deleteIfUnreferenced($oldPath);
        }

        return redirect()
            ->route('admin.projects.edit', $project)
            ->with('status', 'Nota de prensa actualizada correctamente.');
    }

    public function destroyNote(Request $request, Project $project, PressNote $note): RedirectResponse
    {
        if ((int) $note->project_id !== (int) $project->id) {
            abort(404);
        }

        $note->delete();

        return redirect()
            ->route('admin.projects.edit', $project)
            ->with('status', 'Nota de prensa eliminada correctamente.');
    }

    private function validateNote(Request $request, ?PressNote $note = null): array
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'media_name' => ['required', 'string', 'max:255'],
            'published_at' => ['required', 'date'],
            'summary' => ['nullable', 'string'],
            'external_url' => ['nullable', 'url', 'max:255'],
            'document' => ['nullable', 'file', 'mimes:pdf', 'max:20480'],
            'remove_document' => ['nullable', 'boolean'],
        ]);

        $hasNewDocument = $request->hasFile('document');
        $hasExistingDocument = $note?->hasDocument() === true && ! $request->boolean('remove_document');

        if (blank($validated['external_url'] ?? null) && ! $hasNewDocument && ! $hasExistingDocument) {
            throw ValidationException::withMessages([
                'external_url' => 'Indica la URL de la noticia o adjunta un documento PDF.',
            ]);
        }

        return $validated;
    }

    /**
     * @param  array<string, mixed>  $validated
     * @return array<string, mixed>
     */
    private function notePayload(array $validated): array
    {
        return [
            'title' => trim($validated['title']),
            'media_name' => trim($validated['media_name']),
            'published_at' => $validated['published_at'],
            'summary' => filled($validated['summary'] ?? null) ? trim((string) $validated['summary']) : null,
            'external_url' => filled($validated['external_url'] ?? null) ? trim((string) $validated['external_url']) : null,
        ];
    }

    /**
     * @return array{document_path: string, document_original_name: string, document_size: int}
     */
    private function documentPayload(UploadedFile $file, string $path): array
    {
        return [
            'document_path' => $path,
            'document_original_name' => $file->getClientOriginalName(),
            'document_size' => (int) $file->getSize(),
        ];
    }

    /**
     * @return array{document_path: null, document_original_name: null, document_size: null}
     */
    private function emptyDocumentPayload(): array
    {
        return [
            'document_path' => null,
            'document_original_name' => null,
            'document_size' => null,
        ];
    }
}
