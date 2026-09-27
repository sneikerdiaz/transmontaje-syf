<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <h2 class="font-display text-4xl font-semibold leading-tight text-brand-ink">
                Editar publicacion
            </h2>
            <div class="flex items-center gap-4 text-sm">
                <a href="{{ route('posts.show', $post) }}" class="text-brand-ink-soft transition-colors hover:text-brand-emerald">Ver detalle</a>
                <a href="{{ route('posts.index') }}" class="text-brand-ink-soft transition-colors hover:text-brand-emerald">Volver al listado</a>
            </div>
        </div>
    </x-slot>

    @php
        $images = $post->images->sortBy('sort_order')->values();
        $defaultKeepIds = $images->pluck('id')->map(fn ($id) => (string) $id)->all();
        $oldKeepIds = old('keep_image_ids', $defaultKeepIds);
        $keepIdIndex = array_fill_keys(array_map('strval', is_array($oldKeepIds) ? $oldKeepIds : []), true);
    @endphp

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="syf-surface p-6 sm:p-8">
                <form
                    method="POST"
                    action="{{ route('posts.update', $post) }}"
                    enctype="multipart/form-data"
                    x-data="{
                        ...postTiptapEditor({ uploadUrl: @js(route('posts.images.upload')) }),
                        content: @js(old('content', $post->content)),
                        newImagePreviews: [],
                        refreshNewImagePreviews(event) {
                            this.newImagePreviews = [];

                            for (const file of event.target.files ?? []) {
                                this.newImagePreviews.push({
                                    name: file.name,
                                    url: URL.createObjectURL(file),
                                });
                            }
                        },
                    }"
                    x-init="init()"
                    class="space-y-6"
                >
                    @csrf
                    @method('PUT')

                    @if ($errors->any())
                        <div class="rounded-md border border-blue-200 bg-blue-50 px-4 py-3 text-sm text-blue-800">
                            Revisa el formulario. Hay campos con errores.
                        </div>
                    @endif

                    <div>
                        <x-input-label for="title" value="Titulo del articulo" />
                        <x-text-input
                            id="title"
                            type="text"
                            name="title"
                            value="{{ old('title', $post->title) }}"
                            placeholder="Ej: Avance de la nueva sede"
                            class="mt-1 block w-full"
                        />
                        <x-input-error :messages="$errors->get('title')" class="mt-2" />
                    </div>

                    <input type="hidden" name="content" x-model="content">

                    <section class="rounded-2xl border border-brand-stone/80 bg-white shadow-sm">
                        <div
                            class="sticky top-32 z-30 flex flex-wrap items-center gap-2 border-b border-slate-200 bg-gradient-to-r from-white to-slate-50 px-3 py-3 shadow-sm"
                            x-on:mousedown.prevent
                        >
                            <button
                                type="button"
                                x-on:click="toggleHeading(2)"
                                class="rounded-md px-3 py-1.5 text-xs font-semibold transition"
                                :class="isActive('heading', { level: 2 }) ? 'bg-gray-900 text-white' : 'bg-white text-gray-700 ring-1 ring-gray-300 hover:bg-gray-100'"
                            >H2</button>

                            <button
                                type="button"
                                x-on:click="toggleHeading(3)"
                                class="rounded-md px-3 py-1.5 text-xs font-semibold transition"
                                :class="isActive('heading', { level: 3 }) ? 'bg-gray-900 text-white' : 'bg-white text-gray-700 ring-1 ring-gray-300 hover:bg-gray-100'"
                            >H3</button>

                            <button
                                type="button"
                                x-on:click="toggleBold()"
                                class="rounded-md px-3 py-1.5 text-xs font-semibold transition"
                                :class="isActive('bold') ? 'bg-gray-900 text-white' : 'bg-white text-gray-700 ring-1 ring-gray-300 hover:bg-gray-100'"
                            >Negrita</button>

                            <button
                                type="button"
                                x-on:click="toggleItalic()"
                                class="rounded-md px-3 py-1.5 text-xs font-semibold transition"
                                :class="isActive('italic') ? 'bg-gray-900 text-white' : 'bg-white text-gray-700 ring-1 ring-gray-300 hover:bg-gray-100'"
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
                                    class="rounded-md bg-white px-3 py-1.5 text-xs font-semibold text-gray-700 ring-1 ring-gray-300 hover:bg-gray-100"
                                    :disabled="isUploadingImage"
                                >
                                    <span x-show="!isUploadingImage">Insertar imagen</span>
                                    <span x-show="isUploadingImage">Subiendo...</span>
                                </button>
                            </div>
                        </div>

                        <div>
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

                    <section class="space-y-4">
                        <header>
                            <h3 class="text-sm font-semibold uppercase tracking-wide text-gray-700">Imagenes actuales</h3>
                            <p class="mt-1 text-xs text-gray-500">Desmarca las que quieras eliminar. Las embebidas en el contenido se preservan automaticamente.</p>
                        </header>

                        @if ($images->isNotEmpty())
                            <div class="grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-4">
                                @foreach ($images as $image)
                                    @php
                                        $checked = isset($keepIdIndex[(string) $image->id]);
                                    @endphp

                                    <label class="relative block overflow-hidden rounded-lg border {{ $checked ? 'border-blue-500' : 'border-gray-200' }} bg-white">
                                        <img src="{{ asset('storage/' . $image->path) }}" alt="Imagen de {{ $post->title }}" class="h-36 w-full object-cover">

                                        <div class="p-3">
                                            <div class="flex items-center gap-2">
                                                <input
                                                    type="checkbox"
                                                    name="keep_image_ids[]"
                                                    value="{{ $image->id }}"
                                                    @checked($checked)
                                                    class="rounded border-gray-300 text-brand-emerald focus:ring-blue-500"
                                                >
                                                <span class="text-xs font-semibold text-gray-700">Mantener</span>
                                            </div>

                                            <p class="mt-2 truncate text-[11px] text-gray-500">{{ $image->original_name ?: basename($image->path) }}</p>
                                            <p class="mt-1 text-[11px] text-gray-500">
                                                {{ $image->is_embedded ? 'Embebida en contenido' : 'Galeria' }}
                                            </p>
                                        </div>
                                    </label>
                                @endforeach
                            </div>
                        @else
                            <div class="rounded-lg border border-dashed border-gray-300 bg-gray-50 px-4 py-5 text-sm text-gray-500">
                                Esta publicacion no tiene imagenes asociadas.
                            </div>
                        @endif

                        <x-input-error :messages="$errors->get('keep_image_ids')" class="mt-2" />
                        <x-input-error :messages="$errors->get('keep_image_ids.*')" class="mt-2" />
                    </section>

                    <section class="space-y-3" x-data="{ isDragging: false }">
                        <x-input-label for="images" value="Agregar nuevas imagenes" />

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
                                refreshNewImagePreviews({ target: $refs.imagesInput });
                            "
                        >
                            <input
                                id="images"
                                x-ref="imagesInput"
                                type="file"
                                name="images[]"
                                multiple
                                accept="image/*"
                                class="hidden"
                                x-on:change="refreshNewImagePreviews($event)"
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

                        <template x-if="newImagePreviews.length">
                            <div class="grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-4">
                                <template x-for="preview in newImagePreviews" :key="preview.url">
                                    <article class="overflow-hidden rounded-lg border border-gray-200 bg-white">
                                        <img :src="preview.url" :alt="preview.name" class="h-36 w-full object-cover">
                                        <p class="truncate px-3 py-2 text-[11px] text-gray-600" x-text="preview.name"></p>
                                    </article>
                                </template>
                            </div>
                        </template>
                    </section>

                    <div class="flex items-center gap-3">
                        <x-primary-button>
                            Guardar cambios
                        </x-primary-button>

                        <a href="{{ route('posts.show', $post) }}" class="rounded-md border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 hover:border-brand-emerald hover:bg-brand-mint-soft hover:text-brand-emerald">
                            Cancelar
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
