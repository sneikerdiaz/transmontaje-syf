<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <h2 class="font-display text-3xl font-bold text-brand-ink">
                    Gestión de {{ $type === 'galeria' ? 'galería' : 'servicios' }}
                </h2>
                <p class="mt-1 text-sm text-brand-ink-soft">
                    Arrastra las imágenes para ordenarlas. El orden se guarda automáticamente.
                </p>
            </div>
            <button
                id="open-upload-modal"
                type="button"
                class="inline-flex items-center gap-2 rounded-full border border-brand-emerald/40 bg-brand-emerald px-5 py-2 text-xs font-semibold uppercase tracking-wider text-white shadow-[0_0_20px_rgba(163,230,53,0.2)] transition-all duration-300 hover:bg-brand-emerald/90"
            >
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                Subir imágenes
            </button>
        </div>
    </x-slot>

    <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
        @if (session('status'))
            <div class="mb-4 rounded-md border border-blue-200 bg-blue-50 px-4 py-3 text-sm text-blue-800">
                {{ session('status') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-4 rounded-md border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
                <p class="font-semibold">No se pudieron guardar las imágenes:</p>
                <ul class="mt-1 list-inside list-disc">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="syf-surface p-6">
            @if ($images->isEmpty())
                <div class="py-16 text-center">
                    <svg class="mx-auto h-16 w-16 text-brand-stone/50" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                    <p class="mt-4 text-brand-ink-soft">No hay imágenes en esta sección.</p>
                    <p class="mt-1 text-sm text-brand-stone">Haz clic en “Subir imágenes” para añadir la primera.</p>
                </div>
            @else
                <div
                    id="media-grid"
                    class="grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5"
                    data-type="{{ $type }}"
                    data-reorder-url="{{ route('media.reorder', $type) }}"
                    data-delete-url="{{ url('/media/'.$type) }}"
                >
                    @foreach ($images as $image)
                        <article
                            class="group relative cursor-grab overflow-hidden rounded-xl border border-brand-stone/50 bg-white active:cursor-grabbing"
                            data-id="{{ $image->id }}"
                            draggable="true"
                        >
                            <div class="aspect-[4/3] overflow-hidden">
                                <img
                                    src="{{ route('storage.serve', $image->path) }}"
                                    alt="{{ $image->original_name ?? 'Imagen' }}"
                                    class="pointer-events-none h-full w-full object-cover transition-transform duration-300 group-hover:scale-105"
                                    loading="lazy"
                                >
                            </div>

                            <div class="pointer-events-none absolute inset-0 flex items-end bg-gradient-to-t from-black/70 via-black/10 to-transparent p-3 opacity-0 transition-opacity duration-300 group-hover:opacity-100">
                                <p class="w-full truncate text-xs text-white">{{ $image->original_name ?? 'Sin nombre' }}</p>
                            </div>

                            <div class="absolute right-2 top-2">
                                <button
                                    type="button"
                                    class="delete-btn inline-flex h-8 w-8 items-center justify-center rounded-full bg-red-600/90 text-white transition-colors hover:bg-red-500"
                                    data-id="{{ $image->id }}"
                                    aria-label="Eliminar imagen"
                                    title="Eliminar imagen"
                                >
                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                    </svg>
                                </button>
                            </div>

                            <div class="absolute bottom-2 left-2 rounded bg-white/90 px-2 py-0.5 text-xs font-medium text-brand-ink backdrop-blur">
                                Orden: {{ $image->sort_order }}
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    {{-- Modal de subida --}}
    <div id="upload-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/60 p-4 backdrop-blur-sm" role="dialog" aria-modal="true" aria-labelledby="upload-modal-title">
        <div class="max-h-[90vh] w-full max-w-3xl overflow-y-auto rounded-2xl border border-brand-stone/70 bg-white p-6 shadow-panel">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <h3 id="upload-modal-title" class="text-lg font-semibold text-gray-900">Subir imágenes</h3>
                    <p class="mt-1 text-sm text-gray-500">Formatos JPG, PNG o WEBP. Máximo 10 MB por imagen y {{ $config['max_files'] }} por sección.</p>
                </div>
                <button id="close-upload-modal" type="button" class="inline-flex h-9 w-9 items-center justify-center rounded-full border border-slate-200 text-slate-500 hover:bg-slate-100" aria-label="Cerrar">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <div class="mt-5 rounded-2xl border-2 border-dashed border-gray-300 bg-gray-50 p-6 transition hover:border-brand-emerald/60">
                <div class="text-center">
                    <p class="text-sm font-medium text-gray-700">Selecciona las imágenes que quieres añadir</p>
                    <p class="mt-1 text-xs text-gray-500">Puedes elegir varias a la vez.</p>
                    <input id="media-files" type="file" accept="image/*" multiple class="sr-only">
                    <button
                        type="button"
                        id="pick-media-files"
                        class="mt-4 inline-flex items-center rounded-md bg-brand-emerald px-4 py-2 text-sm font-semibold text-white hover:bg-brand-emerald/90"
                    >
                        Seleccionar imágenes
                    </button>
                </div>
            </div>

            <div id="upload-preview" class="mt-5 grid grid-cols-2 gap-4 sm:grid-cols-3 md:grid-cols-4"></div>

            <div class="mt-6 flex justify-end gap-3">
                <button id="cancel-upload-modal" type="button" class="inline-flex items-center rounded-md border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-100">
                    Cancelar
                </button>
                <button id="submit-upload" type="button" class="inline-flex items-center rounded-md bg-brand-emerald px-4 py-2 text-sm font-semibold text-white hover:bg-brand-emerald/90">
                    Guardar imágenes
                </button>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                const grid = document.getElementById('media-grid');
                const type = grid?.dataset.type;
                const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ?? '';

                if (!grid || !type) {
                    return;
                }

                const reorderUrl = grid.dataset.reorderUrl;
                const deleteBaseUrl = grid.dataset.deleteUrl;

                // --- Reordenar con drag & drop nativo ---
                let draggedElement = null;

                grid.querySelectorAll('[data-id]').forEach((card) => {
                    card.addEventListener('dragstart', (event) => {
                        draggedElement = card;
                        card.classList.add('opacity-50');
                        event.dataTransfer.effectAllowed = 'move';
                        event.dataTransfer.setData('text/plain', card.dataset.id);
                    });

                    card.addEventListener('dragend', () => {
                        card.classList.remove('opacity-50');
                        draggedElement = null;
                    });

                    card.addEventListener('dragover', (event) => {
                        event.preventDefault();

                        if (!draggedElement || draggedElement === card) {
                            return;
                        }

                        const rect = card.getBoundingClientRect();
                        const after = (event.clientY - rect.top) > rect.height / 2;

                        if (after) {
                            card.parentNode.insertBefore(draggedElement, card.nextSibling);
                        } else {
                            card.parentNode.insertBefore(draggedElement, card);
                        }
                    });

                    card.addEventListener('drop', (event) => {
                        event.preventDefault();
                        persistOrder();
                    });
                });

                function persistOrder() {
                    const orderedIds = Array.from(grid.querySelectorAll('[data-id]')).map((el) => Number(el.dataset.id));

                    fetch(reorderUrl, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': csrfToken,
                            Accept: 'application/json',
                        },
                        body: JSON.stringify({ ordered_ids: orderedIds }),
                    }).then((response) => {
                        if (response.ok) {
                            location.reload();
                        }
                    });
                }

                // --- Eliminar una imagen ---
                grid.addEventListener('click', async (event) => {
                    const button = event.target.closest('.delete-btn');

                    if (!button) {
                        return;
                    }

                    event.preventDefault();
                    event.stopPropagation();

                    if (!window.confirm('¿Eliminar esta imagen? Esta acción no se puede deshacer.')) {
                        return;
                    }

                    try {
                        const response = await fetch(`${deleteBaseUrl}/${button.dataset.id}`, {
                            method: 'DELETE',
                            headers: {
                                'X-CSRF-TOKEN': csrfToken,
                                Accept: 'application/json',
                            },
                        });

                        if (response.ok) {
                            button.closest('[data-id]')?.remove();
                        } else {
                            window.alert('No se pudo eliminar la imagen.');
                        }
                    } catch (error) {
                        console.error(error);
                        window.alert('Error de red al eliminar la imagen.');
                    }
                });

                // --- Modal de subida ---
                const modal = document.getElementById('upload-modal');
                const openButton = document.getElementById('open-upload-modal');
                const closeButtons = [
                    document.getElementById('close-upload-modal'),
                    document.getElementById('cancel-upload-modal'),
                ];
                const fileInput = document.getElementById('media-files');
                const pickButton = document.getElementById('pick-media-files');
                const previewContainer = document.getElementById('upload-preview');
                const submitButton = document.getElementById('submit-upload');
                const storeUrl = @json(route('media.store', $type));
                let selectedFiles = [];

                const openModal = () => {
                    modal.classList.remove('hidden');
                    modal.classList.add('flex');
                };

                const closeModal = () => {
                    modal.classList.add('hidden');
                    modal.classList.remove('flex');
                    selectedFiles = [];
                    previewContainer.innerHTML = '';
                    fileInput.value = '';
                    submitButton.disabled = false;
                    submitButton.textContent = 'Guardar imágenes';
                };

                openButton?.addEventListener('click', openModal);
                closeButtons.forEach((button) => button?.addEventListener('click', closeModal));
                modal?.addEventListener('click', (event) => {
                    if (event.target === modal) {
                        closeModal();
                    }
                });

                pickButton?.addEventListener('click', () => fileInput.click());

                fileInput?.addEventListener('change', (event) => {
                    const files = Array.from(event.target.files ?? []);

                    files.forEach((file) => {
                        if (!file.type.startsWith('image/')) {
                            return;
                        }

                        const reader = new FileReader();
                        reader.onload = (readerEvent) => {
                            selectedFiles.push({
                                file,
                                preview: readerEvent.target?.result,
                                name: file.name,
                            });
                            renderPreviews();
                        };
                        reader.readAsDataURL(file);
                    });

                    fileInput.value = '';
                });

                function renderPreviews() {
                    previewContainer.innerHTML = selectedFiles.map((item, index) => `
                        <div class="group relative aspect-[4/3] overflow-hidden rounded-lg border border-brand-stone/30">
                            <img src="${item.preview}" alt="${item.name}" class="h-full w-full object-cover">
                            <button type="button" data-index="${index}" class="remove-preview absolute right-1 top-1 inline-flex h-7 w-7 items-center justify-center rounded-full bg-red-600/90 text-white opacity-0 transition-opacity hover:bg-red-500 group-hover:opacity-100" aria-label="Quitar ${item.name}">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                            </button>
                        </div>
                    `).join('');

                    previewContainer.querySelectorAll('.remove-preview').forEach((button) => {
                        button.addEventListener('click', () => {
                            selectedFiles.splice(Number(button.dataset.index), 1);
                            renderPreviews();
                        });
                    });
                }

                submitButton?.addEventListener('click', async () => {
                    if (selectedFiles.length === 0) {
                        window.alert('Selecciona al menos una imagen.');
                        return;
                    }

                    submitButton.disabled = true;
                    submitButton.textContent = 'Subiendo...';

                    const formData = new FormData();

                    selectedFiles.forEach((item, index) => {
                        formData.append(`images[${index}][file]`, item.file);
                        formData.append(`images[${index}][original_name]`, item.name);
                        formData.append(`images[${index}][sort_order]`, String(index));
                    });

                    try {
                        const response = await fetch(storeUrl, {
                            method: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': csrfToken,
                                Accept: 'application/json',
                            },
                            body: formData,
                        });

                        if (response.ok || response.redirected) {
                            window.location.reload();
                            return;
                        }

                        window.alert('No se pudieron subir las imágenes. Revisa los formatos y el tamaño.');
                    } catch (error) {
                        console.error(error);
                        window.alert('Error de red al subir las imágenes.');
                    } finally {
                        submitButton.disabled = false;
                        submitButton.textContent = 'Guardar imágenes';
                    }
                });
            });
        </script>
    @endpush
</x-app-layout>
