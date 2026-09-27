<div class="space-y-6">
    @if (session('status'))
        <div class="rounded-md border border-blue-200 bg-blue-50 px-4 py-3 text-sm text-blue-800">
            {{ session('status') }}
        </div>
    @endif

    <form wire:submit="save" class="space-y-6">
        <section class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3">
            <div>
                <x-input-label for="marca" value="Marca" />
                <x-text-input
                    id="marca"
                    type="text"
                    wire:model.blur="marca"
                    placeholder="Ej: BMW"
                    class="mt-1 block w-full"
                />
                <x-input-error :messages="$errors->get('marca')" class="mt-2" />
            </div>

            <div>
                <x-input-label for="modelo" value="Modelo" />
                <x-text-input
                    id="modelo"
                    type="text"
                    wire:model.blur="modelo"
                    placeholder="Ej: Serie 3 320i"
                    class="mt-1 block w-full"
                />
                <x-input-error :messages="$errors->get('modelo')" class="mt-2" />
            </div>

            <div>
                <x-input-label for="año" value="Año" />
                <x-text-input
                    id="año"
                    type="number"
                    wire:model.blur="año"
                    placeholder="Ej: 2022"
                    min="1900"
                    :max="now()->year + 1"
                    class="mt-1 block w-full"
                />
                <x-input-error :messages="$errors->get('año')" class="mt-2" />
            </div>

            <div>
                <x-input-label for="color" value="Color" />
                <x-text-input
                    id="color"
                    type="text"
                    wire:model.blur="color"
                    placeholder="Ej: Negro metalizado"
                    class="mt-1 block w-full"
                />
                <x-input-error :messages="$errors->get('color')" class="mt-2" />
            </div>

            <div>
                <x-input-label for="precio" value="Precio (€)" />
                <x-text-input
                    id="precio"
                    type="number"
                    wire:model.blur="precio"
                    placeholder="Ej: 28500"
                    min="0"
                    step="0.01"
                    class="mt-1 block w-full"
                />
                <x-input-error :messages="$errors->get('precio')" class="mt-2" />
            </div>

            <div>
                <x-input-label for="transmision" value="Transmisión" />
                <select
                    id="transmision"
                    wire:model.blur="transmision"
                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-brand-emerald focus:ring-brand-emerald"
                >
                    <option value="">Selecciona...</option>
                    <option value="manual">Manual</option>
                    <option value="automatica">Automática</option>
                    <option value="cvt">CVT</option>
                    <option value="automatizada">Automatizada</option>
                </select>
                <x-input-error :messages="$errors->get('transmision')" class="mt-2" />
            </div>

            <div class="sm:col-span-2 lg:col-span-1">
                <x-input-label for="motor" value="Motor" />
                <x-text-input
                    id="motor"
                    type="text"
                    wire:model.blur="motor"
                    placeholder="Ej: 2.0 Turbo 184 CV"
                    class="mt-1 block w-full"
                />
                <x-input-error :messages="$errors->get('motor')" class="mt-2" />
            </div>
        </section>

        <section>
            <x-input-label for="detalles" value="Detalles" />
            <textarea
                id="detalles"
                wire:model.defer="detalles"
                rows="5"
                placeholder="Describe características generales, estado, equipamiento, historial, etc."
                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-brand-emerald focus:ring-brand-emerald"
            ></textarea>
            <x-input-error :messages="$errors->get('detalles')" class="mt-2" />
        </section>

        <section class="space-y-3" x-data="{ isDragging: false }">
            <x-input-label for="images" value="Fotografías del vehículo" />

            @php $existingImages = $vehicle->images()->get()->keyBy('id'); @endphp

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
            <a href="{{ route('admin.vehicles.index') }}" class="text-sm text-brand-ink-soft transition-colors hover:text-brand-emerald">
                Cancelar
            </a>
            <span wire:loading wire:target="save" class="text-sm text-gray-500">Guardando...</span>
        </div>
    </form>
</div>