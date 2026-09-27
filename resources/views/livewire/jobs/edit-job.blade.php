<div class="space-y-6">
    @if (session('status'))
        <div class="rounded-md border border-blue-200 bg-blue-50 px-4 py-3 text-sm text-blue-800">
            {{ session('status') }}
        </div>
    @endif

    <form wire:submit="save" class="space-y-6">
        <section class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3">
            <div class="sm:col-span-2 lg:col-span-1">
                <x-input-label for="titulo" value="Nombre del trabajo" />
                <x-text-input
                    id="titulo"
                    type="text"
                    wire:model.blur="titulo"
                    placeholder="Ej: Reparación de motor BMW"
                    class="mt-1 block w-full"
                />
                <x-input-error :messages="$errors->get('titulo')" class="mt-2" />
            </div>

            <div>
                <x-input-label for="tipo" value="Tipo de trabajo" />
                <select
                    id="tipo"
                    wire:model.blur="tipo"
                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-brand-emerald focus:ring-brand-emerald"
                >
                    <option value="">Selecciona...</option>
                    <option value="reparacion">Reparación</option>
                    <option value="chapa_pintura">Chapa y pintura</option>
                </select>
                <x-input-error :messages="$errors->get('tipo')" class="mt-2" />
            </div>
        </section>

        <section>
            <x-input-label for="descripcion" value="Descripción" />
            <textarea
                id="descripcion"
                wire:model.defer="descripcion"
                rows="5"
                placeholder="Describe el trabajo realizado, alcance, materiales, etc."
                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-brand-emerald focus:ring-brand-emerald"
            ></textarea>
            <x-input-error :messages="$errors->get('descripcion')" class="mt-2" />
        </section>

        <section class="space-y-3" x-data="{ isDragging: false }">
            <x-input-label for="images" value="Fotografías del trabajo" />

            @php $existingImages = $work->images()->get()->keyBy('id'); @endphp

            @if ($orderedImageSlots)
                <div class="grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-4">
                    @foreach ($orderedImageSlots as $slotIndex => $slot)
                        @if ($slot['type'] === 'existing')
                            @php $image = $existingImages[$slot['id']] ?? null; @endphp
                            @continue($image === null)
                            <article class="relative overflow-hidden rounded-lg border border-gray-200 bg-white {{ $slotIndex === 0 ? 'ring-2 ring-brand-emerald' : '' }}">
                                <img src="{{ asset('storage/' . $image->path) }}" alt="{{ $image->original_name }}" class="h-40 w-full object-cover">
                                @if ($slotIndex === 0)
                                    <span class="absolute left-2 top-2 rounded-md bg-brand-emerald px-2 py-1 text-xs font-semibold text-white shadow">Portada</span>
                                @endif
                                <div class="absolute right-2 top-2 flex flex-col gap-1">
                                    <button type="button" wire:click="removeExistingImage({{ $image->id }})" class="rounded-md bg-white/95 px-2 py-1 text-xs font-semibold text-gray-700 shadow hover:bg-white">Quitar</button>
                                    @if ($slotIndex !== 0)
                                        <button type="button" wire:click="setCover({{ $slotIndex }})" class="rounded-md bg-white/95 px-2 py-1 text-xs font-semibold text-brand-emerald shadow hover:bg-white">Establecer como portada</button>
                                    @endif
                                </div>
                            </article>
                        @else
                            @php $image = $images[$slot['index']] ?? null; @endphp
                            @continue($image === null)
                            <article class="relative overflow-hidden rounded-lg border border-gray-200 bg-white {{ $slotIndex === 0 ? 'ring-2 ring-brand-emerald' : '' }}">
                                <img src="{{ $image->temporaryUrl() }}" alt="Preview" class="h-40 w-full object-cover">
                                @if ($slotIndex === 0)
                                    <span class="absolute left-2 top-2 rounded-md bg-brand-emerald px-2 py-1 text-xs font-semibold text-white shadow">Portada</span>
                                @endif
                                <div class="absolute right-2 top-2 flex flex-col gap-1">
                                    <button type="button" wire:click="removeImage({{ $slot['index'] }})" class="rounded-md bg-white/95 px-2 py-1 text-xs font-semibold text-gray-700 shadow hover:bg-white">Quitar</button>
                                    @if ($slotIndex !== 0)
                                        <button type="button" wire:click="setCover({{ $slotIndex }})" class="rounded-md bg-white/95 px-2 py-1 text-xs font-semibold text-brand-emerald shadow hover:bg-white">Establecer como portada</button>
                                    @endif
                                </div>
                            </article>
                        @endif
                    @endforeach
                </div>
            @endif

            <div
                class="rounded-2xl border-2 border-dashed p-6 transition"
                :class="isDragging ? 'border-blue-500 bg-blue-50' : 'border-gray-300 bg-gray-50'"
                x-on:dragover.prevent="isDragging = true"
                x-on:dragleave.prevent="isDragging = false"
                x-on:drop.prevent="
                    isDragging = false;
                    const files = $event.dataTransfer.files;
                    if (!files.length) return;
                    const transfer = new DataTransfer();
                    for (const file of files) transfer.items.add(file);
                    $refs.imagesInput.files = transfer.files;
                    $refs.imagesInput.dispatchEvent(new Event('change', { bubbles: true }));
                "
            >
                <input
                    id="images"
                    x-ref="imagesInput"
                    type="file"
                    wire:model="images"
                    multiple
                    accept="image/*"
                    class="hidden"
                >

                <div class="text-center">
                    <p class="text-sm font-medium text-gray-700">Añadir más fotografías</p>
                    <p class="mt-1 text-xs text-gray-500">o arrastra y suelta archivos aquí</p>
                    <button
                        type="button"
                        x-on:click="$refs.imagesInput.click()"
                        class="mt-4 inline-flex items-center rounded-md bg-brand-pine px-4 py-2 text-sm font-semibold text-white hover:bg-brand-emerald"
                    >Seleccionar imágenes</button>
                    <p class="mt-2 text-xs text-gray-500">Máximo 12 imágenes en total, 5MB por imagen.</p>
                </div>
            </div>

            <x-input-error :messages="$errors->get('images')" class="mt-2" />
            <x-input-error :messages="$errors->get('images.*')" class="mt-2" />

            <div wire:loading wire:target="images" class="text-sm text-gray-500">Cargando imágenes...</div>
        </section>

        <div class="flex items-center gap-3">
            <x-primary-button wire:loading.attr="disabled" wire:target="save,images">
                Guardar cambios
            </x-primary-button>
            <a href="{{ route('admin.jobs.index') }}" class="text-sm text-brand-ink-soft transition-colors hover:text-brand-emerald">
                Cancelar
            </a>
            <span wire:loading wire:target="save" class="text-sm text-gray-500">Guardando...</span>
        </div>
    </form>
</div>