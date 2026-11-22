<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <h2 class="font-display text-4xl font-semibold leading-tight text-brand-ink">
                {{ $project ? 'Editar proyecto' : 'Nuevo proyecto' }}
            </h2>
            <a href="{{ route('admin.projects.index') }}" class="text-sm text-brand-ink-soft transition-colors hover:text-brand-emerald">
                Volver a proyectos
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="mx-auto max-w-5xl space-y-6 px-6 sm:px-6 lg:px-8">
            <livewire:admin.project-form :project="$project" />

            @if ($project)
                <section class="syf-surface p-6 sm:p-8">
                    <div class="flex items-center justify-between gap-4">
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900">Notas de prensa vinculadas</h3>
                            <p class="mt-1 text-sm text-gray-500">Estas notas aparecen en la ficha pública del proyecto. Pueden enlazar al medio original o adjuntar la reseña en PDF.</p>
                        </div>
                    </div>

                    <div class="mt-6 space-y-6">
                        @forelse ($pressNotes as $note)
                            <div class="rounded-xl border border-brand-stone/80 bg-slate-50/60 p-5">
                                <div class="mb-3 flex items-center justify-between gap-4">
                                    <span class="text-xs font-semibold uppercase tracking-wider text-brand-smoke">{{ $note->media_name }} &middot; {{ $note->published_at->format('d/m/Y') }}</span>
                                    <form method="POST" action="{{ route('admin.projects.notes.destroy', [$project, $note]) }}" onsubmit="return confirm('¿Eliminar esta nota de prensa?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="inline-flex items-center rounded-md border border-red-200 bg-red-50 px-3 py-1 text-xs font-semibold text-red-700 hover:bg-red-100">
                                            Eliminar nota
                                        </button>
                                    </form>
                                </div>
                                <form method="POST" action="{{ route('admin.projects.notes.update', [$project, $note]) }}" enctype="multipart/form-data" class="grid grid-cols-1 gap-3 md:grid-cols-2">
                                    @csrf
                                    @method('PUT')
                                    <div>
                                        <x-input-label for="title-{{ $note->id }}" value="Título" />
                                        <x-text-input id="title-{{ $note->id }}" name="title" type="text" class="mt-1 block w-full" :value="old('title', $note->title)" required />
                                        <x-input-error :messages="$errors->get('title')" class="mt-2" />
                                    </div>
                                    <div>
                                        <x-input-label for="media_name-{{ $note->id }}" value="Medio" />
                                        <x-text-input id="media_name-{{ $note->id }}" name="media_name" type="text" class="mt-1 block w-full" :value="old('media_name', $note->media_name)" required />
                                        <x-input-error :messages="$errors->get('media_name')" class="mt-2" />
                                    </div>
                                    <div>
                                        <x-input-label for="published_at-{{ $note->id }}" value="Fecha de publicación" />
                                        <x-text-input id="published_at-{{ $note->id }}" name="published_at" type="date" class="mt-1 block w-full" :value="old('published_at', $note->published_at->format('Y-m-d'))" required />
                                        <x-input-error :messages="$errors->get('published_at')" class="mt-2" />
                                    </div>
                                    <div>
                                        <x-input-label for="external_url-{{ $note->id }}" value="Enlace web al medio (opcional)" />
                                        <x-text-input id="external_url-{{ $note->id }}" name="external_url" type="url" class="mt-1 block w-full" :value="old('external_url', $note->external_url)" placeholder="https://..." />
                                        <x-input-error :messages="$errors->get('external_url')" class="mt-2" />
                                    </div>
                                    <div class="md:col-span-2">
                                        <x-input-label for="summary-{{ $note->id }}" value="Resumen" />
                                        <textarea id="summary-{{ $note->id }}" name="summary" rows="2" class="mt-1 block w-full rounded-md border-slate-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">{{ old('summary', $note->summary) }}</textarea>
                                        <x-input-error :messages="$errors->get('summary')" class="mt-2" />
                                    </div>
                                    <div class="md:col-span-2 rounded-lg border border-dashed border-brand-stone/80 bg-white p-4">
                                        <x-input-label for="document-{{ $note->id }}" value="Documento PDF (opcional)" />
                                        <p class="mt-1 text-xs text-gray-500">
                                            Adjunta un PDF si la nota no está publicada en una web o si quieres conservar la reseña original. Máximo 20 MB.
                                        </p>
                                        <input id="document-{{ $note->id }}" name="document" type="file" accept="application/pdf" class="mt-2 block w-full text-sm text-gray-600 file:mr-3 file:rounded-md file:border-0 file:bg-brand-blue file:px-3 file:py-2 file:text-xs file:font-semibold file:text-white hover:file:brightness-110">
                                        <x-input-error :messages="$errors->get('document')" class="mt-2" />

                                        @if ($note->hasDocument())
                                            <div class="mt-3 flex flex-wrap items-center gap-3 rounded-lg bg-slate-50 px-3 py-2 text-xs text-gray-600">
                                                <span class="font-semibold text-gray-800">PDF actual:</span>
                                                <a href="{{ $note->documentUrl() }}" target="_blank" rel="noopener noreferrer" class="font-semibold text-brand-blue hover:underline">
                                                    {{ $note->document_original_name ?: 'nota-de-prensa.pdf' }}
                                                </a>
                                                @if ($note->documentSizeForHumans())
                                                    <span>({{ $note->documentSizeForHumans() }})</span>
                                                @endif
                                                <label class="ml-auto inline-flex items-center gap-2 font-semibold text-red-700">
                                                    <input type="checkbox" name="remove_document" value="1" class="rounded border-slate-300 text-red-600 focus:ring-red-500">
                                                    Eliminar documento
                                                </label>
                                            </div>
                                        @endif
                                    </div>
                                    <div class="md:col-span-2">
                                        <button type="submit" class="inline-flex items-center rounded-md bg-brand-emerald px-4 py-2 text-sm font-semibold text-white hover:bg-brand-emerald/90">
                                            Guardar nota
                                        </button>
                                    </div>
                                </form>
                            </div>
                        @empty
                            <p class="rounded-lg border border-dashed border-brand-stone/80 bg-slate-50 px-4 py-6 text-center text-sm text-gray-500">
                                Este proyecto aún no tiene notas de prensa. Añade la primera abajo.
                            </p>
                        @endforelse

                        <div class="rounded-xl border border-brand-emerald/40 bg-brand-cloud/60 p-5">
                            <h4 class="text-sm font-semibold text-brand-green">Añadir nota de prensa</h4>
                            <form method="POST" action="{{ route('admin.projects.notes.store', $project) }}" enctype="multipart/form-data" class="mt-4 grid grid-cols-1 gap-3 md:grid-cols-2">
                                @csrf
                                <div>
                                    <x-input-label for="new-title" value="Título" />
                                    <x-text-input id="new-title" name="title" type="text" class="mt-1 block w-full" value="{{ old('title') }}" required />
                                    <x-input-error :messages="$errors->get('title')" class="mt-2" />
                                </div>
                                <div>
                                    <x-input-label for="new-media_name" value="Medio" />
                                    <x-text-input id="new-media_name" name="media_name" type="text" class="mt-1 block w-full" value="{{ old('media_name') }}" required />
                                    <x-input-error :messages="$errors->get('media_name')" class="mt-2" />
                                </div>
                                <div>
                                    <x-input-label for="new-published_at" value="Fecha de publicación" />
                                    <x-text-input id="new-published_at" name="published_at" type="date" class="mt-1 block w-full" value="{{ old('published_at') }}" required />
                                    <x-input-error :messages="$errors->get('published_at')" class="mt-2" />
                                </div>
                                <div>
                                    <x-input-label for="new-external_url" value="Enlace web al medio (opcional)" />
                                    <x-text-input id="new-external_url" name="external_url" type="url" class="mt-1 block w-full" value="{{ old('external_url') }}" placeholder="https://..." />
                                    <x-input-error :messages="$errors->get('external_url')" class="mt-2" />
                                </div>
                                <div class="md:col-span-2">
                                    <x-input-label for="new-summary" value="Resumen" />
                                    <textarea id="new-summary" name="summary" rows="2" class="mt-1 block w-full rounded-md border-slate-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">{{ old('summary') }}</textarea>
                                    <x-input-error :messages="$errors->get('summary')" class="mt-2" />
                                </div>
                                <div class="md:col-span-2 rounded-lg border border-dashed border-brand-emerald/40 bg-white p-4">
                                    <x-input-label for="new-document" value="Documento PDF (opcional)" />
                                    <p class="mt-1 text-xs text-gray-500">
                                        Adjunta un PDF si la nota no está publicada en una web o si quieres conservar la reseña original. Máximo 20 MB.
                                    </p>
                                    <input id="new-document" name="document" type="file" accept="application/pdf" class="mt-2 block w-full text-sm text-gray-600 file:mr-3 file:rounded-md file:border-0 file:bg-brand-emerald file:px-3 file:py-2 file:text-xs file:font-semibold file:text-white hover:file:bg-brand-emerald/90">
                                    <x-input-error :messages="$errors->get('document')" class="mt-2" />
                                </div>
                                <div class="md:col-span-2">
                                    <button type="submit" class="inline-flex items-center rounded-md bg-brand-emerald px-4 py-2 text-sm font-semibold text-white hover:bg-brand-emerald/90">
                                        Añadir nota
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </section>
            @endif
        </div>
    </div>
</x-app-layout>
