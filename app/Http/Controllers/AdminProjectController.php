<?php

namespace App\Http\Controllers;

use App\Models\PressNote;
use App\Models\Project;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

/**
 * CRUD de proyectos (obra pública) para el panel de Administración.
 *
 * Cada proyecto soporta ficha técnica, alcance, portada, galerías de proceso y
 * resultado, datos públicos del contrato y notas de prensa vinculadas.
 * Las imágenes se guardan en el disco de medios activo (public/s3) y se sirven
 * a través de la ruta proxy {@see MediaController::serve}.
 */
class AdminProjectController extends Controller
{
    protected const STATUSES = ['Finalizada', 'En ejecución', 'Adjudicada', 'En licitación'];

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
            'statusOptions' => self::STATUSES,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateProject($request);

        $project = Project::create([
            'name' => trim($validated['name']),
            'slug' => $this->uniqueSlug(trim($validated['name'])),
            'type' => trim($validated['type']),
            'municipality' => trim($validated['municipality']),
            'province' => trim($validated['province']),
            'status' => $validated['status'],
            'contracting_administration' => trim($validated['contracting_administration']),
            'year' => trim($validated['year']),
            'contract_data' => trim((string) ($validated['contract_data'] ?? '')),
            'scope_of_works' => trim($validated['scope_of_works']),
            'description' => trim((string) ($validated['description'] ?? '')),
            'cover_image' => $this->storeUpload($request->file('cover_image')),
            'gallery_proceso' => $this->storeGallery($request->file('gallery_proceso')),
            'gallery_resultado' => $this->storeGallery($request->file('gallery_resultado')),
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
        ]);

        return redirect()
            ->route('admin.projects.edit', $project)
            ->with('status', 'Proyecto creado correctamente. Ahora puedes añadir sus notas de prensa y galería.');
    }

    public function edit(Project $project): View
    {
        $project->load('pressNotes');

        return view('admin.projects.form', [
            'project' => $project,
            'pressNotes' => $project->pressNotes,
            'statusOptions' => self::STATUSES,
        ]);
    }

    public function update(Request $request, Project $project): RedirectResponse
    {
        $validated = $this->validateProject($request);

        $data = [
            'name' => trim($validated['name']),
            'slug' => $this->uniqueSlug(trim($validated['name']), $project->id),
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

        if ($request->hasFile('cover_image')) {
            $data['cover_image'] = $this->storeUpload($request->file('cover_image'));
        }

        if ($request->hasFile('gallery_proceso')) {
            $data['gallery_proceso'] = $this->storeGallery($request->file('gallery_proceso'));
        }

        if ($request->hasFile('gallery_resultado')) {
            $data['gallery_resultado'] = $this->storeGallery($request->file('gallery_resultado'));
        }

        $project->update($data);

        return redirect()
            ->route('admin.projects.edit', $project)
            ->with('status', 'Proyecto actualizado correctamente.');
    }

    public function destroy(Project $project): RedirectResponse
    {
        $project->pressNotes()->delete();

        $project->delete();

        return redirect()
            ->route('admin.projects.index')
            ->with('status', 'Proyecto y sus notas de prensa eliminados correctamente.');
    }

    public function storeNote(Request $request, Project $project): RedirectResponse
    {
        $validated = $this->validateNote($request);

        $project->pressNotes()->create($validated);

        return redirect()
            ->route('admin.projects.edit', $project)
            ->with('status', 'Nota de prensa añadida correctamente.');
    }

    public function updateNote(Request $request, Project $project, PressNote $note): RedirectResponse
    {
        if ((int) $note->project_id !== (int) $project->id) {
            abort(404);
        }

        $validated = $this->validateNote($request);

        $note->update($validated);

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

    private function validateProject(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'type' => ['required', 'string', 'max:255'],
            'municipality' => ['required', 'string', 'max:255'],
            'province' => ['required', 'string', 'max:255'],
            'status' => ['required', 'string', 'in:' . implode(',', self::STATUSES)],
            'contracting_administration' => ['required', 'string', 'max:255'],
            'year' => ['required', 'string', 'max:20'],
            'contract_data' => ['nullable', 'string', 'max:2000'],
            'scope_of_works' => ['required', 'string'],
            'description' => ['nullable', 'string'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'cover_image' => ['nullable', 'image', 'max:10240'],
            'gallery_proceso' => ['nullable', 'array', 'max:30'],
            'gallery_proceso.*' => ['image', 'max:10240'],
            'gallery_resultado' => ['nullable', 'array', 'max:30'],
            'gallery_resultado.*' => ['image', 'max:10240'],
        ]);
    }

    private function validateNote(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'media_name' => ['required', 'string', 'max:255'],
            'published_at' => ['required', 'date'],
            'summary' => ['nullable', 'string'],
            'external_url' => ['required', 'url', 'max:255'],
        ]);
    }

    private function uniqueSlug(string $name, ?int $exceptId = null): string
    {
        $base = Str::slug($name);
        $slug = $base;
        $i = 2;

        while (Project::where('slug', $slug)
            ->when($exceptId, fn ($q) => $q->where('id', '!=', $exceptId))
            ->exists()) {
            $slug = $base . '-' . $i++;
        }

        return $slug;
    }

    /**
     * Sube una imagen al disco de medios activo y devuelve su URL pública.
     */
    private function storeUpload(?\Symfony\Component\HttpFoundation\File\UploadedFile $file): ?string
    {
        if ($file === null) {
            return null;
        }

        $path = $file->store('projects', $this->mediaDisk());

        return route('storage.serve', $path);
    }

    /**
     * Sube una lista de imágenes y devuelve un array de URLs públicas (o null).
     */
    private function storeGallery(?array $files): ?array
    {
        if (empty($files)) {
            return null;
        }

        $urls = [];
        foreach ($files as $file) {
            if ($file) {
                $urls[] = $this->storeUpload($file);
            }
        }

        return $urls === [] ? null : $urls;
    }

    private function mediaDisk(): string
    {
        return env('MEDIA_DRIVER', 'public') === 's3' ? 's3' : 'public';
    }
}