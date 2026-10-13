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
        <div class="mx-auto max-w-4xl space-y-6 px-6 sm:px-6 lg:px-8">
            @if (session('status'))
                <div class="rounded-md border border-blue-200 bg-blue-50 px-4 py-3 text-sm text-blue-800">
                    {{ session('status') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="rounded-md border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
                    <p class="font-semibold">Se han producido errores de validación:</p>
                    <ul class="mt-1 list-inside list-disc">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ $project ? route('admin.projects.update', $project) : route('admin.projects.store') }}" enctype="multipart/form-data" class="space-y-6">
                @csrf
                @if ($project)
                    @method('PUT')
                @endif

                <section class="syf-surface p-6 sm:p-8">
                    <h3 class="text-lg font-semibold text-gray-900">Datos generales</h3>
                    <div class="mt-6 grid grid-cols-1 gap-4 md:grid-cols-2">
                        <div>
                            <x-input-label for="name" value="Nombre del proyecto" />
                            <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" :value="old('name', $project->name ?? '')" required />
                            <x-input-error :messages="$errors->get('name')" class="mt-2" />
                        </div>
                        <div>
                            <x-input-label for="type" value="Tipología" />
                            <x-text-input id="type" name="type" type="text" class="mt-1 block w-full" :value="old('type', $project->type ?? '')" placeholder="Ej. Educación, Depuradora, Carreteras" required />
                            <x-input-error :messages="$errors->get('type')" class="mt-2" />
                        </div>
                        <div>
                            <x-input-label for="municipality" value="Municipio" />
                            <x-text-input id="municipality" name="municipality" type="text" class="mt-1 block w-full" :value="old('municipality', $project->municipality ?? '')" required />
                            <x-input-error :messages="$errors->get('municipality')" class="mt-2" />
                        </div>
                        <div>
                            <x-input-label for="province" value="Provincia" />
                            <x-text-input id="province" name="province" type="text" class="mt-1 block w-full" :value="old('province', $project->province ?? '')" required />
                            <x-input-error :messages="$errors->get('province')" class="mt-2" />
                        </div>
                        <div>
                            <x-input-label for="status" value="Estado" />
                            <select id="status" name="status" class="mt-1 block w-full rounded-md border-slate-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" required>
                                <option value="">Selecciona un estado</option>
                                @foreach ($statusOptions as $status)
                                    <option value="{{ $status }}" @selected(old('status', $project->status ?? '') === $status)>{{ $status }}</option>
                                @endforeach
                            </select>
                            <x-input-error :messages="$errors->get('status')" class="mt-2" />
                        </div>
                        <div>
                            <x-input-label for="year" value="Año" />
                            <x-text-input id="year" name="year" type="text" class="mt-1 block w-full" :value="old('year', $project->year ?? '')" maxlength="20" required />
                            <x-input-error :messages="$errors->get('year')" class="mt-2" />
                        </div>
                        <div class="md:col-span-2">
                            <x-input-label for="contracting_administration" value="Administración contratante" />
                            <x-text-input id="contracting_administration" name="contracting_administration" type="text" class="mt-1 block w-full" :value="old('contracting_administration', $project->contracting_administration ?? '')" required />
                            <x-input-error :messages="$errors->get('contracting_administration')" class="mt-2" />
                        </div>
                        <div class="md:col-span-2">
                            <x-input-label for="contract_data" value="Datos públicos del contrato" />
                            <textarea id="contract_data" name="contract_data" rows="3" class="mt-1 block w-full rounded-md border-slate-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" placeholder="Ej. Presupuesto base de licitación, nº de expediente, plazo de ejecución... (opcional)">{{ old('contract_data', $project->contract_data ?? '') }}</textarea>
                            <x-input-error :messages="$errors->get('contract_data')" class="mt-2" />
                        </div>
                        <div class="md:col-span-2">
                            <x-input-label for="scope_of_works" value="Alcance de los trabajos" />
                            <textarea id="scope_of_works" name="scope_of_works" rows="6" class="mt-1 block w-full rounded-md border-slate-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" required>{{ old('scope_of_works', $project->scope_of_works ?? '') }}</textarea>
                            <x-input-error :messages="$errors->get('scope_of_works')" class="mt-2" />
                        </div>
                        <div class="md:col-span-2">
                            <x-input-label for="description" value="Descripción / Necesidades que resuelve" />
                            <textarea id="description" name="description" rows="4" class="mt-1 block w-full rounded-md border-slate-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">{{ old('description', $project->description ?? '') }}</textarea>
                            <x-input-error :messages="$errors->get('description')" class="mt-2" />
                        </div>
                        <div>
                            <x-input-label for="sort_order" value="Orden de aparición (menor primero)" />
                            <x-text-input id="sort_order" name="sort_order" type="number" min="0" class="mt-1 block w-full" :value="old('sort_order', $project->sort_order ?? 0)" />
                            <x-input-error :messages="$errors->get('sort_order')" class="mt-2" />
                        </div>
                    </div>
                </section>

                <section class="syf-surface p-6 sm:p-8">
                    <h3 class="text-lg font-semibold text-gray-900">Imágenes</h3>
                    <p class="mt-1 text-sm text-gray-500">Las imágenes se guardan en el disco de medios del sitio.</p>

                    <div class="mt-6 grid grid-cols-1 gap-6 md:grid-cols-3">
                        <div>
                            <x-input-label for="cover_image" value="Portada" />
                            <input id="cover_image" name="cover_image" type="file" accept="image/*" class="mt-1 block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm shadow-sm">
                            <p class="mt-1 text-xs text-gray-500">JPG, PNG, WEBP. Máx 10MB.</p>
                            <x-input-error :messages="$errors->get('cover_image')" class="mt-2" />
                            @if ($project && $project->cover_image)
                                <img src="{{ $project->cover_image }}" alt="Portada actual" class="mt-3 h-36 w-full rounded-md object-cover">
                            @endif
                        </div>

                        <div>
                            <x-input-label for="gallery_proceso" value="Galería: proceso de ejecución" />
                            <input id="gallery_proceso" name="gallery_proceso[]" type="file" accept="image/*" multiple class="mt-1 block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm shadow-sm">
                            <p class="mt-1 text-xs text-gray-500">Múltiples. Al subir, reemplaza la galería actual.</p>
                            <x-input-error :messages="$errors->get('gallery_proceso')" class="mt-2" />
                            @if ($project && ! empty($project->gallery_proceso))
                                <div class="mt-3 flex flex-wrap gap-2">
                                    @foreach ($project->gallery_proceso as $img)
                                        <img src="{{ $img }}" alt="Proceso actual" class="h-16 w-16 rounded-md object-cover">
                                    @endforeach
                                </div>
                            @endif
                        </div>

                        <div>
                            <x-input-label for="gallery_resultado" value="Galería: resultado final" />
                            <input id="gallery_resultado" name="gallery_resultado[]" type="file" accept="image/*" multiple class="mt-1 block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm shadow-sm">
                            <p class="mt-1 text-xs text-gray-500">Múltiples. Al subir, reemplaza la galería actual.</p>
                            <x-input-error :messages="$errors->get('gallery_resultado')" class="mt-2" />
                            @if ($project && ! empty($project->gallery_resultado))
                                <div class="mt-3 flex flex-wrap gap-2">
                                    @foreach ($project->gallery_resultado as $img)
                                        <img src="{{ $img }}" alt="Resultado actual" class="h-16 w-16 rounded-md object-cover">
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    </div>
                </section>

                <div class="flex justify-end gap-3">
                    <a href="{{ route('admin.projects.index') }}" class="inline-flex items-center rounded-md border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-100">
                        Cancelar
                    </a>
                    <x-primary-button>
                        {{ $project ? 'Guardar cambios' : 'Crear proyecto' }}
                    </x-primary-button>
                </div>
            </form>

            @if ($project)
                <section class="syf-surface p-6 sm:p-8">
                    <div class="flex items-center justify-between gap-4">
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900">Notas de prensa vinculadas</h3>
                            <p class="mt-1 text-sm text-gray-500">Estas notas aparecen en la ficha pública del proyecto con enlace al medio original.</p>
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
                                <form method="POST" action="{{ route('admin.projects.notes.update', [$project, $note]) }}" class="grid grid-cols-1 gap-3 md:grid-cols-2">
                                    @csrf
                                    @method('PUT')
                                    <div>
                                        <x-input-label for="title-{{ $note->id }}" value="Título" />
                                        <x-text-input id="title-{{ $note->id }}" name="title" type="text" class="mt-1 block w-full" :value="old('title', $note->title)" required />
                                    </div>
                                    <div>
                                        <x-input-label for="media_name-{{ $note->id }}" value="Medio" />
                                        <x-text-input id="media_name-{{ $note->id }}" name="media_name" type="text" class="mt-1 block w-full" :value="old('media_name', $note->media_name)" required />
                                    </div>
                                    <div>
                                        <x-input-label for="published_at-{{ $note->id }}" value="Fecha de publicación" />
                                        <x-text-input id="published_at-{{ $note->id }}" name="published_at" type="date" class="mt-1 block w-full" :value="old('published_at', $note->published_at->format('Y-m-d'))" required />
                                    </div>
                                    <div>
                                        <x-input-label for="external_url-{{ $note->id }}" value="Enlace al medio (URL)" />
                                        <x-text-input id="external_url-{{ $note->id }}" name="external_url" type="url" class="mt-1 block w-full" :value="old('external_url', $note->external_url)" required />
                                    </div>
                                    <div class="md:col-span-2">
                                        <x-input-label for="summary-{{ $note->id }}" value="Resumen" />
                                        <textarea id="summary-{{ $note->id }}" name="summary" rows="2" class="mt-1 block w-full rounded-md border-slate-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">{{ old('summary', $note->summary) }}</textarea>
                                    </div>
                                    <div class="md:col-span-2">
                                        <button type="submit" class="inline-flex items-center rounded-md bg-brand-emerald px-4 py-2 text-sm font-semibold text-white hover:bg-brand-pine">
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

                        <div class="rounded-xl border border-brand-emerald/40 bg-brand-mint-soft/60 p-5">
                            <h4 class="text-sm font-semibold text-brand-pine">Añadir nota de prensa</h4>
                            <form method="POST" action="{{ route('admin.projects.notes.store', $project) }}" class="mt-4 grid grid-cols-1 gap-3 md:grid-cols-2">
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
                                    <x-input-label for="new-external_url" value="Enlace al medio (URL)" />
                                    <x-text-input id="new-external_url" name="external_url" type="url" class="mt-1 block w-full" value="{{ old('external_url') }}" required />
                                    <x-input-error :messages="$errors->get('external_url')" class="mt-2" />
                                </div>
                                <div class="md:col-span-2">
                                    <x-input-label for="new-summary" value="Resumen" />
                                    <textarea id="new-summary" name="summary" rows="2" class="mt-1 block w-full rounded-md border-slate-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">{{ old('summary') }}</textarea>
                                    <x-input-error :messages="$errors->get('summary')" class="mt-2" />
                                </div>
                                <div class="md:col-span-2">
                                    <button type="submit" class="inline-flex items-center rounded-md bg-brand-emerald px-4 py-2 text-sm font-semibold text-white hover:bg-brand-pine">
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