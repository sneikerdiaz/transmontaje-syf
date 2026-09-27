<div
    x-data="{
        ...postTiptapEditor({
            uploadUrl: @js(route('posts.images.upload')),
        }),
        content: $wire.entangle('content').live,
    }"
    x-init="init()"
    class="space-y-6"
>
    @if (session('status'))
        <div class="rounded-md border border-blue-200 bg-blue-50 px-4 py-3 text-sm text-blue-800">
            {{ session('status') }}
        </div>
    @endif

    <form wire:submit="save" class="space-y-6">
        <div>
            <x-input-label for="title" value="Titulo del articulo" />
            <x-text-input
                id="title"
                type="text"
                wire:model.blur="title"
                placeholder="Ej: Avance de la nueva sede"
                class="mt-1 block w-full"
            />
            <x-input-error :messages="$errors->get('title')" class="mt-2" />
        </div>

        <section class="rounded-2xl border border-brand-stone/80 bg-white shadow-sm">
            {{-- Ajusta este top-* manualmente segun la altura real del navbar/header del dashboard. --}}
            <div
                class="sticky top-52 z-30 flex flex-wrap items-center gap-2 border-b border-slate-200 bg-gradient-to-r from-white to-slate-50 px-3 py-3 shadow-sm"
                x-on:mousedown.prevent
            >
                <button
                    type="button"
                    x-on:click="toggleHeading(2)"
                    class="rounded-md px-3 py-1.5 text-xs font-semibold transition"
                    :class="isActive('heading', { level: 2 }) ? 'bg-brand-pine text-white' : 'bg-white text-gray-700 ring-1 ring-gray-300 hover:border-brand-emerald hover:text-brand-emerald'"
                >H2</button>

                <button
                    type="button"
                    x-on:click="toggleHeading(3)"
                    class="rounded-md px-3 py-1.5 text-xs font-semibold transition"
                    :class="isActive('heading', { level: 3 }) ? 'bg-brand-pine text-white' : 'bg-white text-gray-700 ring-1 ring-gray-300 hover:border-brand-emerald hover:text-brand-emerald'"
                >H3</button>

                <button
                    type="button"
                    x-on:click="toggleBold()"
                    class="rounded-md px-3 py-1.5 text-xs font-semibold transition"
                    :class="isActive('bold') ? 'bg-brand-pine text-white' : 'bg-white text-gray-700 ring-1 ring-gray-300 hover:border-brand-emerald hover:text-brand-emerald'"
                >Negrita</button>

                <button
                    type="button"
                    x-on:click="toggleItalic()"
                    class="rounded-md px-3 py-1.5 text-xs font-semibold transition"
                    :class="isActive('italic') ? 'bg-brand-pine text-white' : 'bg-white text-gray-700 ring-1 ring-gray-300 hover:border-brand-emerald hover:text-brand-emerald'"
                >Italica</button>

                <div class="ms-auto flex items-center gap-2">
                    <input
                        x-ref="imageInput"
                        type="file"
                        accept="image/*"
                        class="hidden"
                        x-on:change="uploadAndInsertImage($event)"
                    >

                    <button
                        type="button"
                        x-on:click="openImagePicker()"
                        class="rounded-md bg-white px-3 py-1.5 text-xs font-semibold text-gray-700 ring-1 ring-gray-300 hover:border-brand-emerald hover:text-brand-emerald"
                        :disabled="isUploadingImage"
                    >
                        <span x-show="!isUploadingImage">Insertar Imagen</span>
                        <span x-show="isUploadingImage">Subiendo...</span>
                    </button>
                </div>
            </div>

            <div wire:ignore>
                <div
                    x-ref="bubbleMenu"
                    class="flex items-center gap-1 rounded-lg border border-slate-700 bg-slate-800 p-1 text-white shadow-xl"
                    style="visibility: hidden;"
                    x-on:mousedown.prevent
                >
                    <button
                        type="button"
                        x-on:click="toggleBold()"
                        class="rounded-md px-2 py-1 text-[11px] font-semibold transition"
                        :class="isActive('bold') ? 'bg-white text-slate-900' : 'text-slate-100 hover:bg-slate-700'"
                    >N</button>

                    <button
                        type="button"
                        x-on:click="toggleItalic()"
                        class="rounded-md px-2 py-1 text-[11px] font-semibold transition"
                        :class="isActive('italic') ? 'bg-white text-slate-900' : 'text-slate-100 hover:bg-slate-700'"
                    >I</button>

                    <button
                        type="button"
                        x-on:click="toggleHeading(2)"
                        class="rounded-md px-2 py-1 text-[11px] font-semibold transition"
                        :class="isActive('heading', { level: 2 }) ? 'bg-white text-slate-900' : 'text-slate-100 hover:bg-slate-700'"
                    >H2</button>

                    <button
                        type="button"
                        x-on:click="toggleHeading(3)"
                        class="rounded-md px-2 py-1 text-[11px] font-semibold transition"
                        :class="isActive('heading', { level: 3 }) ? 'bg-white text-slate-900' : 'text-slate-100 hover:bg-slate-700'"
                    >H3</button>
                </div>

                <div x-ref="editor" class="min-h-[320px]"></div>
            </div>
        </section>
        <x-input-error :messages="$errors->get('content')" class="mt-2" />

        <section class="space-y-3" x-data="{ isDragging: false }">
            <x-input-label for="images" value="Imagenes de la publicacion" />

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
                    <p class="text-sm font-medium text-gray-700">Arrastra y suelta imagenes aqui</p>
                    <p class="mt-1 text-xs text-gray-500">o selecciona archivos manualmente</p>
                    <button
                        type="button"
                        x-on:click="$refs.imagesInput.click()"
                        class="mt-4 inline-flex items-center rounded-md bg-brand-pine px-4 py-2 text-sm font-semibold text-white hover:bg-brand-emerald"
                    >Seleccionar imagenes</button>
                    <p class="mt-2 text-xs text-gray-500">Maximo 10 imagenes, 5MB por imagen.</p>
                </div>
            </div>

            <x-input-error :messages="$errors->get('images')" class="mt-2" />
            <x-input-error :messages="$errors->get('images.*')" class="mt-2" />

            <div wire:loading wire:target="images" class="text-sm text-gray-500">Cargando imagenes...</div>

            @if ($images)
                <div class="grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-4">
                    @foreach ($images as $index => $image)
                        <article class="relative overflow-hidden rounded-lg border border-gray-200 bg-white">
                            <img src="{{ $image->temporaryUrl() }}" alt="Preview" class="h-40 w-full object-cover">
                            <button
                                type="button"
                                wire:click="removeImage({{ $index }})"
                                   class="absolute right-2 top-2 rounded-md bg-white/95 px-2 py-1 text-xs font-semibold text-gray-700 shadow hover:bg-white"
                            >Quitar</button>
                        </article>
                    @endforeach
                </div>
            @endif
        </section>

        <div class="flex items-center gap-3">
            <x-primary-button wire:loading.attr="disabled" wire:target="save,images">
                Guardar publicacion
            </x-primary-button>
            <span wire:loading wire:target="save" class="text-sm text-gray-500">Guardando...</span>
        </div>
    </form>
</div>
