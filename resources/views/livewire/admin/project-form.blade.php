<div class="space-y-6">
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

    @php
        $galleryConfig = [
            'proceso' => [
                'title' => 'Proceso de ejecución',
                'description' => 'Fotografías de la obra durante su ejecución. Se priorizan en la ficha pública cuando el estado es “En ejecución”.',
                'images' => $procesoImages,
                'accent' => 'blue',
                'border' => 'border-brand-blue/30',
                'surface' => 'bg-brand-blue/5',
                'titleColor' => 'text-brand-blue',
                'chip' => 'bg-brand-blue/10 text-brand-blue',
                'button' => 'bg-brand-blue hover:bg-brand-navy',
            ],
            'resultado' => [
                'title' => 'Resultado final',
                'description' => 'Fotografías de la obra terminada. Se priorizan en la ficha pública cuando el estado es “Finalizada”.',
                'images' => $resultadoImages,
                'accent' => 'green',
                'border' => 'border-brand-green/30',
                'surface' => 'bg-brand-green/5',
                'titleColor' => 'text-brand-green',
                'chip' => 'bg-brand-green/10 text-brand-green',
                'button' => 'bg-brand-green hover:bg-brand-green-deep',
            ],
        ];

        $tempCoverImage = null;

        if ($coverSelection !== null && str_starts_with($coverSelection, 'new:')) {
            [, $coverCollection, $coverIndex] = array_pad(explode(':', $coverSelection, 3), 3, null);
            $tempCoverImage = $newImages[$coverCollection][(int) $coverIndex] ?? null;
        }

        $allExistingImages = $procesoImages->concat($resultadoImages)->values();
    @endphp

    <form wire:submit="save" class="space-y-6">
        <section class="syf-surface p-6 sm:p-8">
            <h3 class="text-lg font-semibold text-gray-900">Datos generales</h3>
            <div class="mt-6 grid grid-cols-1 gap-4 md:grid-cols-2">
                <div>
                    <x-input-label for="name" value="Nombre del proyecto" />
                    <x-text-input id="name" type="text" wire:model.blur="name" class="mt-1 block w-full" required />
                    <x-input-error :messages="$errors->get('name')" class="mt-2" />
                </div>
                <div>
                    <x-input-label for="type" value="Tipología" />
                    <x-text-input id="type" type="text" wire:model.blur="type" class="mt-1 block w-full" placeholder="Ej. Educación, Depuradora, Carreteras" required />
                    <x-input-error :messages="$errors->get('type')" class="mt-2" />
                </div>
                <div>
                    <x-input-label for="municipality" value="Municipio" />
                    <x-text-input id="municipality" type="text" wire:model.blur="municipality" class="mt-1 block w-full" required />
                    <x-input-error :messages="$errors->get('municipality')" class="mt-2" />
                </div>
                <div>
                    <x-input-label for="province" value="Provincia" />
                    <x-text-input id="province" type="text" wire:model.blur="province" class="mt-1 block w-full" required />
                    <x-input-error :messages="$errors->get('province')" class="mt-2" />
                </div>
                <div>
                    <x-input-label for="status" value="Estado" />
                    <select id="status" wire:model.blur="status" class="mt-1 block w-full rounded-md border-slate-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" required>
                        <option value="">Selecciona un estado</option>
                        @foreach ($statusOptions as $statusOption)
                            <option value="{{ $statusOption }}">{{ $statusOption }}</option>
                        @endforeach
                    </select>
                    <x-input-error :messages="$errors->get('status')" class="mt-2" />
                </div>
                <div>
                    <x-input-label for="year" value="Año" />
                    <x-text-input id="year" type="text" wire:model.blur="year" class="mt-1 block w-full" maxlength="20" required />
                    <x-input-error :messages="$errors->get('year')" class="mt-2" />
                </div>
                <div class="md:col-span-2">
                    <x-input-label for="contracting_administration" value="Administración contratante" />
                    <x-text-input id="contracting_administration" type="text" wire:model.blur="contracting_administration" class="mt-1 block w-full" required />
                    <x-input-error :messages="$errors->get('contracting_administration')" class="mt-2" />
                </div>
                <div class="md:col-span-2">
                    <x-input-label for="contract_data" value="Datos públicos del contrato" />
                    <textarea id="contract_data" wire:model.blur="contract_data" rows="3" class="mt-1 block w-full rounded-md border-slate-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" placeholder="Ej. Presupuesto base de licitación, nº de expediente, plazo de ejecución... (opcional)"></textarea>
                    <x-input-error :messages="$errors->get('contract_data')" class="mt-2" />
                </div>
                <div class="md:col-span-2">
                    <x-input-label for="scope_of_works" value="Alcance de los trabajos" />
                    <textarea id="scope_of_works" wire:model.blur="scope_of_works" rows="6" class="mt-1 block w-full rounded-md border-slate-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" required></textarea>
                    <x-input-error :messages="$errors->get('scope_of_works')" class="mt-2" />
                </div>
                <div class="md:col-span-2">
                    <x-input-label for="description" value="Descripción / Necesidades que resuelve" />
                    <textarea id="description" wire:model.blur="description" rows="4" class="mt-1 block w-full rounded-md border-slate-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"></textarea>
                    <x-input-error :messages="$errors->get('description')" class="mt-2" />
                </div>
                <div>
                    <x-input-label for="sort_order" value="Orden de aparición (menor primero)" />
                    <x-text-input id="sort_order" type="number" min="0" wire:model.blur="sort_order" class="mt-1 block w-full" />
                    <x-input-error :messages="$errors->get('sort_order')" class="mt-2" />
                </div>
            </div>
        </section>

        <section class="syf-surface p-6 sm:p-8">
            <div class="flex flex-wrap items-start justify-between gap-4">
                <div>
                    <h3 class="text-lg font-semibold text-gray-900">Imágenes del proyecto</h3>
                    <p class="mt-1 text-sm text-gray-500">
                        Arrastra las imágenes a la sección correcta. Puedes borrarlas, reemplazarlas, reordenarlas y moverlas de una galería a otra en cualquier momento.
                    </p>
                </div>
                <span class="rounded-md bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-600">
                    JPG, PNG o WEBP · Máx. 10 MB por imagen
                </span>
            </div>

            {{-- PORTADA --}}
            <div class="mt-8 rounded-2xl border border-brand-accent/30 bg-brand-accent-soft/40 p-5">
                <div class="flex flex-wrap items-start justify-between gap-4">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-[0.18em] text-brand-accent">Portada</p>
                        <p class="mt-1 text-sm text-gray-600">
                            Imagen principal de la ficha y los listados. Puede ser una imagen de cualquier galería o una subida específica.
                        </p>
                    </div>

                    @if ($coverImage || $portadaImage)
                        <button
                            type="button"
                            wire:click="clearCover"
                            wire:confirm="¿Quitar la portada actual? La imagen de galería seguirá disponible en su sección."
                            class="inline-flex items-center rounded-md border border-red-200 bg-white px-3 py-2 text-xs font-semibold text-red-700 hover:bg-red-50"
                        >
                            Quitar portada
                        </button>
                    @endif
                </div>

                <div class="mt-4 grid grid-cols-1 gap-5 lg:grid-cols-[0.9fr_1.1fr]">
                    <div class="overflow-hidden rounded-xl border border-brand-stone/70 bg-white">
                        @if ($coverUpload)
                            <div class="relative">
                                <img src="{{ $coverUpload->temporaryUrl() }}" alt="Portada seleccionada" class="aspect-[4/3] w-full object-cover">
                                <span class="absolute left-3 top-3 rounded-md bg-brand-accent px-2.5 py-1 text-[0.65rem] font-bold uppercase tracking-wider text-white shadow">
                                    Pendiente de guardar
                                </span>
                            </div>
                            <button type="button" wire:click="removeCoverUpload" class="w-full border-t border-brand-stone/60 bg-slate-50 px-3 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-100">
                                Descartar subida
                            </button>
                        @elseif ($tempCoverImage)
                            <div class="relative">
                                <img src="{{ $tempCoverImage->temporaryUrl() }}" alt="Portada seleccionada" class="aspect-[4/3] w-full object-cover">
                                <span class="absolute left-3 top-3 rounded-md bg-brand-accent px-2.5 py-1 text-[0.65rem] font-bold uppercase tracking-wider text-white shadow">
                                    Pendiente de guardar
                                </span>
                            </div>
                            <button type="button" wire:click="clearNewCover" class="w-full border-t border-brand-stone/60 bg-slate-50 px-3 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-100">
                                Descartar selección
                            </button>
                        @elseif ($coverImage)
                            <img src="{{ $coverImage->url }}" alt="Portada actual" class="aspect-[4/3] w-full object-cover">
                        @elseif ($portadaImage)
                            <img src="{{ $portadaImage->url }}" alt="Portada actual" class="aspect-[4/3] w-full object-cover">
                        @else
                            <div class="flex aspect-[4/3] flex-col items-center justify-center gap-2 bg-slate-50 px-6 text-center">
                                <svg class="h-10 w-10 text-brand-stone-deep" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                                <p class="text-sm font-semibold text-gray-700">Sin portada seleccionada</p>
                                <p class="text-xs text-gray-500">Elige una de las imágenes subidas o sube una portada específica.</p>
                            </div>
                        @endif
                    </div>

                    <div class="space-y-4">
                        <div>
                            <p class="text-xs font-bold uppercase tracking-[0.16em] text-brand-smoke">Elegir entre las imágenes subidas</p>

                            @if ($allExistingImages->isEmpty() && collect($newImages['proceso'])->isEmpty() && collect($newImages['resultado'])->isEmpty())
                                <p class="mt-2 rounded-lg border border-dashed border-brand-stone/70 bg-white px-4 py-4 text-sm text-gray-500">
                                    Todavía no hay imágenes. Sube fotos en las galerías de proceso o resultado y podrás usarlas como portada.
                                </p>
                            @else
                                <div class="mt-2 flex flex-wrap gap-2">
                                    @foreach ($allExistingImages as $candidate)
                                        <button
                                            type="button"
                                            wire:click="setCover({{ $candidate->id }})"
                                            class="group relative h-20 w-20 overflow-hidden rounded-lg border-2 transition {{ $candidate->is_cover ? 'border-brand-accent ring-2 ring-brand-accent/30' : 'border-white hover:border-brand-accent' }}"
                                            title="Usar como portada"
                                        >
                                            <img src="{{ $candidate->url }}" alt="Candidata a portada" class="h-full w-full object-cover">
                                            @if ($candidate->is_cover)
                                                <span class="absolute inset-x-0 bottom-0 bg-brand-accent/95 px-1 py-0.5 text-[0.55rem] font-bold uppercase tracking-wide text-white">Portada</span>
                                            @endif
                                        </button>
                                    @endforeach

                                    @foreach (['proceso', 'resultado'] as $tempCollection)
                                        @foreach ($newImages[$tempCollection] as $tempIndex => $tempImage)
                                            <button
                                                type="button"
                                                wire:click="setNewCover('{{ $tempCollection }}', {{ $tempIndex }})"
                                                class="relative h-20 w-20 overflow-hidden rounded-lg border-2 transition {{ $coverSelection === 'new:'.$tempCollection.':'.$tempIndex ? 'border-brand-accent ring-2 ring-brand-accent/30' : 'border-white hover:border-brand-accent' }}"
                                                title="Usar como portada"
                                            >
                                                <img src="{{ $tempImage->temporaryUrl() }}" alt="Candidata a portada" class="h-full w-full object-cover">
                                                <span class="absolute inset-x-0 bottom-0 bg-slate-900/80 px-1 py-0.5 text-[0.55rem] font-bold uppercase tracking-wide text-white">Nueva</span>
                                            </button>
                                        @endforeach
                                    @endforeach
                                </div>
                            @endif
                        </div>

                        <div class="rounded-xl border border-dashed border-brand-accent/40 bg-white/70 p-4">
                            <label for="cover-upload" class="block cursor-pointer">
                                <span class="text-xs font-bold uppercase tracking-[0.16em] text-brand-accent">Subir portada específica</span>
                                <span class="mt-1 block text-xs text-gray-500">Se usará solo como portada y no aparecerá en las galerías.</span>
                                <input id="cover-upload" type="file" accept="image/*" wire:model="coverUpload" class="mt-3 block w-full text-sm text-gray-600 file:mr-3 file:rounded-md file:border-0 file:bg-brand-accent file:px-3 file:py-2 file:text-xs file:font-semibold file:text-white hover:file:bg-brand-accent/90">
                            </label>
                            <div wire:loading wire:target="coverUpload" class="mt-2 text-xs text-gray-500">Subiendo portada...</div>
                            <x-input-error :messages="$errors->get('coverUpload')" class="mt-2" />
                            @if ($coverUpload)
                                <div class="mt-3 flex items-center gap-3">
                                    <img src="{{ $coverUpload->temporaryUrl() }}" alt="Nueva portada" class="h-16 w-16 rounded-lg object-cover">
                                    <button type="button" wire:click="removeCoverUpload" class="text-xs font-semibold text-red-600 hover:underline">Quitar</button>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            {{-- GALERÍAS --}}
            <div class="mt-8 space-y-8">
                @foreach ($galleryConfig as $key => $gallery)
                    <div class="rounded-2xl border {{ $gallery['border'] }} {{ $gallery['surface'] }} p-5">
                        <div class="flex flex-wrap items-start justify-between gap-3">
                            <div>
                                <div class="flex items-center gap-2">
                                    <h4 class="text-base font-semibold {{ $gallery['titleColor'] }}">{{ $gallery['title'] }}</h4>
                                    <span class="rounded-md {{ $gallery['chip'] }} px-2 py-0.5 text-[0.65rem] font-bold uppercase tracking-wider">
                                        {{ $gallery['images']->count() + count($newImages[$key]) }}/{{ $maxGalleryImages }}
                                    </span>
                                </div>
                                <p class="mt-1 max-w-2xl text-sm text-gray-600">{{ $gallery['description'] }}</p>
                            </div>
                        </div>

                        <div
                            class="mt-4 rounded-xl border-2 border-dashed border-brand-stone/70 bg-white/80 p-5 transition"
                            x-data="{ isDragging: false }"
                            x-on:dragover.prevent="isDragging = true"
                            x-on:dragleave.prevent="isDragging = false"
                            x-on:drop.prevent="
                                isDragging = false;
                                const files = $event.dataTransfer.files;
                                if (!files.length) return;
                                const transfer = new DataTransfer();
                                for (const file of files) transfer.items.add(file);
                                $refs.galleryInput.files = transfer.files;
                                $refs.galleryInput.dispatchEvent(new Event('change', { bubbles: true }));
                            "
                            :class="isDragging ? 'border-brand-emerald bg-brand-cloud/70' : 'border-brand-stone/70 bg-white/80'"
                        >
                            <input
                                id="gallery-{{ $key }}"
                                x-ref="galleryInput"
                                type="file"
                                multiple
                                accept="image/*"
                                wire:model="newImages.{{ $key }}"
                                class="hidden"
                            >

                            <div class="flex flex-col items-center justify-center gap-2 text-center">
                                <svg class="h-9 w-9 {{ $gallery['titleColor'] }}" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M7 16a4 4 0 01-.88-7.9A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M12 12v9m0-9l-3 3m3-3l3 3" />
                                </svg>
                                <p class="text-sm font-semibold text-gray-700">Arrastra y suelta imágenes aquí</p>
                                <p class="text-xs text-gray-500">o selecciona archivos manualmente</p>
                                <button
                                    type="button"
                                    x-on:click="$refs.galleryInput.click()"
                                    class="mt-2 inline-flex items-center rounded-md {{ $gallery['button'] }} px-4 py-2 text-sm font-semibold text-white"
                                >
                                    Seleccionar imágenes
                                </button>
                            </div>
                        </div>

                        <div wire:loading wire:target="newImages.{{ $key }}" class="mt-3 text-sm text-gray-500">
                            Subiendo imágenes...
                        </div>

                        @foreach ($errors->get('newImages.'.$key.'.*') as $messages)
                            @foreach ($messages as $message)
                                <p class="mt-2 text-xs font-semibold text-red-600">{{ $message }}</p>
                            @endforeach
                        @endforeach

                        @if ($gallery['images']->isEmpty() && empty($newImages[$key]))
                            <p class="mt-4 rounded-lg border border-dashed border-brand-stone/70 bg-white px-4 py-5 text-center text-sm text-gray-500">
                                Esta galería todavía no tiene imágenes.
                            </p>
                        @else
                            <div
                                class="mt-4 grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-4"
                                data-gallery-grid
                                x-data="{
                                    draggedId: null,
                                    onDragStart(id) { this.draggedId = id; },
                                    onDrop(targetId, event) {
                                        const grid = event.currentTarget.closest('[data-gallery-grid]');
                                        const ids = Array.from(grid.querySelectorAll('[data-image-id]')).map((el) => Number(el.dataset.imageId));
                                        const from = ids.indexOf(this.draggedId);
                                        const to = ids.indexOf(targetId);
                                        if (from < 0 || to < 0 || from === to) return;
                                        ids.splice(to, 0, ids.splice(from, 1)[0]);
                                        $wire.reorderImages('{{ $key }}', ids);
                                        this.draggedId = null;
                                    }
                                }"
                                x-on:dragover.prevent
                                x-on:drop.prevent
                            >
                                @foreach ($gallery['images'] as $image)
                                    <article
                                        wire:key="existing-{{ $image->id }}"
                                        data-image-id="{{ $image->id }}"
                                        draggable="true"
                                        x-on:dragstart="onDragStart({{ $image->id }})"
                                        x-on:drop.stop.prevent="onDrop({{ $image->id }}, $event)"
                                        class="group flex flex-col overflow-hidden rounded-xl border border-brand-stone/70 bg-white shadow-sm"
                                    >
                                        <div class="relative">
                                            <img src="{{ $image->url }}" alt="{{ $image->original_name ?? 'Imagen del proyecto' }}" class="aspect-[4/3] w-full object-cover">
                                            @if ($image->is_cover)
                                                <span class="absolute left-2 top-2 rounded-md bg-brand-accent px-2 py-1 text-[0.6rem] font-bold uppercase tracking-wider text-white shadow">Portada</span>
                                            @endif
                                            <span class="absolute right-2 top-2 rounded-md bg-white/90 px-2 py-1 text-[0.6rem] font-semibold text-slate-700 shadow">{{ $loop->iteration }}</span>
                                        </div>

                                        <div class="flex flex-1 flex-col gap-2 p-3">
                                            <p class="truncate text-xs font-medium text-gray-700" title="{{ $image->original_name }}">{{ $image->original_name ?? 'Imagen' }}</p>

                                            <div class="flex flex-wrap gap-1">
                                                @if (! $image->is_cover)
                                                    <button type="button" wire:click="setCover({{ $image->id }})" class="rounded-md border border-brand-accent/40 bg-brand-accent-soft px-2 py-1 text-[0.65rem] font-semibold text-brand-accent hover:bg-brand-accent-soft/70">
                                                        Portada
                                                    </button>
                                                @endif

                                                @if ($image->collection === 'proceso')
                                                    <button type="button" wire:click="moveImage({{ $image->id }}, 'resultado')" class="rounded-md border border-brand-green/30 bg-brand-green/5 px-2 py-1 text-[0.65rem] font-semibold text-brand-green hover:bg-brand-green/10">
                                                        → Resultado
                                                    </button>
                                                @else
                                                    <button type="button" wire:click="moveImage({{ $image->id }}, 'proceso')" class="rounded-md border border-brand-blue/30 bg-brand-blue/5 px-2 py-1 text-[0.65rem] font-semibold text-brand-blue hover:bg-brand-blue/10">
                                                        ← Proceso
                                                    </button>
                                                @endif
                                            </div>

                                            <div class="mt-auto flex flex-wrap items-center gap-1 border-t border-slate-100 pt-2">
                                                <button type="button" wire:click="moveImageUp({{ $image->id }})" class="rounded-md px-1.5 py-1 text-xs text-slate-500 hover:bg-slate-100" title="Subir" aria-label="Subir imagen">↑</button>
                                                <button type="button" wire:click="moveImageDown({{ $image->id }})" class="rounded-md px-1.5 py-1 text-xs text-slate-500 hover:bg-slate-100" title="Bajar" aria-label="Bajar imagen">↓</button>

                                                <label class="cursor-pointer rounded-md px-1.5 py-1 text-[0.65rem] font-semibold text-slate-600 hover:bg-slate-100">
                                                    Reemplazar
                                                    <input type="file" accept="image/*" wire:model="replacementFiles.{{ $image->id }}" wire:key="replace-{{ $image->id }}-{{ md5($image->path) }}" class="sr-only">
                                                </label>

                                                <button
                                                    type="button"
                                                    wire:click="removeImage({{ $image->id }})"
                                                    wire:confirm="¿Eliminar esta imagen? Esta acción no se puede deshacer."
                                                    class="ml-auto rounded-md px-1.5 py-1 text-[0.65rem] font-semibold text-red-600 hover:bg-red-50"
                                                >
                                                    Eliminar
                                                </button>
                                            </div>

                                            <div wire:loading wire:target="replacementFiles.{{ $image->id }}" class="text-[0.65rem] text-gray-500">
                                                Reemplazando...
                                            </div>
                                        </div>
                                    </article>
                                @endforeach

                                @foreach ($newImages[$key] as $index => $tempImage)
                                    <article
                                        wire:key="new-{{ $key }}-{{ $tempImage->getFilename() }}"
                                        class="flex flex-col overflow-hidden rounded-xl border-2 border-dashed border-brand-emerald/40 bg-white shadow-sm"
                                    >
                                        <div class="relative">
                                            <img src="{{ $tempImage->temporaryUrl() }}" alt="Imagen nueva" class="aspect-[4/3] w-full object-cover">
                                            <span class="absolute left-2 top-2 rounded-md bg-brand-emerald px-2 py-1 text-[0.6rem] font-bold uppercase tracking-wider text-white shadow">Nueva</span>
                                        </div>

                                        <div class="flex flex-1 flex-col gap-2 p-3">
                                            <p class="truncate text-xs font-medium text-gray-700" title="{{ $tempImage->getClientOriginalName() }}">{{ $tempImage->getClientOriginalName() }}</p>

                                            <div class="flex flex-wrap gap-1">
                                                <button type="button" wire:click="setNewCover('{{ $key }}', {{ $index }})" class="rounded-md border border-brand-accent/40 bg-brand-accent-soft px-2 py-1 text-[0.65rem] font-semibold text-brand-accent hover:bg-brand-accent-soft/70">
                                                    Portada
                                                </button>

                                                @if ($key === 'proceso')
                                                    <button type="button" wire:click="moveNewImage('proceso', {{ $index }}, 'resultado')" class="rounded-md border border-brand-green/30 bg-brand-green/5 px-2 py-1 text-[0.65rem] font-semibold text-brand-green hover:bg-brand-green/10">
                                                        → Resultado
                                                    </button>
                                                @else
                                                    <button type="button" wire:click="moveNewImage('resultado', {{ $index }}, 'proceso')" class="rounded-md border border-brand-blue/30 bg-brand-blue/5 px-2 py-1 text-[0.65rem] font-semibold text-brand-blue hover:bg-brand-blue/10">
                                                        ← Proceso
                                                    </button>
                                                @endif
                                            </div>

                                            <div class="mt-auto flex items-center justify-end border-t border-slate-100 pt-2">
                                                <button type="button" wire:click="removeNewImage('{{ $key }}', {{ $index }})" class="rounded-md px-1.5 py-1 text-[0.65rem] font-semibold text-red-600 hover:bg-red-50">
                                                    Quitar
                                                </button>
                                            </div>
                                        </div>
                                    </article>
                                @endforeach
                            </div>

                            @if ($gallery['images']->count() > 1)
                                <p class="mt-3 text-xs text-gray-500">Arrastra las tarjetas o usa ↑ / ↓ para cambiar el orden. El orden se guarda automáticamente.</p>
                            @endif
                        @endif
                    </div>
                @endforeach
            </div>

            <div class="mt-6 rounded-xl border border-brand-stone/60 bg-slate-50 px-4 py-3 text-xs leading-relaxed text-gray-600">
                <strong class="text-gray-800">Cómo funciona:</strong> los cambios sobre imágenes ya guardadas (borrar, mover, reemplazar, ordenar o marcar portada) se aplican al instante. Las imágenes nuevas se guardan al pulsar “{{ $project ? 'Guardar cambios' : 'Crear proyecto' }}”.
            </div>
        </section>

        <div class="flex flex-wrap justify-end gap-3">
            <a href="{{ route('admin.projects.index') }}" class="inline-flex items-center rounded-md border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-100">
                Cancelar
            </a>
            <button
                type="submit"
                wire:loading.attr="disabled"
                wire:target="save,newImages,replacementFiles,coverUpload"
                class="inline-flex items-center rounded-md bg-brand-emerald px-4 py-2 text-sm font-semibold text-white transition hover:bg-brand-emerald/90 disabled:cursor-wait disabled:opacity-60"
            >
                {{ $project ? 'Guardar cambios' : 'Crear proyecto' }}
            </button>
        </div>
    </form>
</div>
