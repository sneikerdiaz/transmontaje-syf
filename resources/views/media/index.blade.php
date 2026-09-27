<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-display text-3xl font-bold text-brand-ink">
                Gestión de {{ ucfirst($type) }}
            </h2>
            <button
                id="open-upload-modal"
                class="inline-flex items-center gap-2 rounded-full border border-brand-emerald/40 bg-brand-emerald px-5 py-2 text-xs font-semibold uppercase tracking-wider text-white shadow-[0_0_20px_rgba(163,230,53,0.2)] transition-all duration-300 hover:bg-brand-emerald/90"
            >
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                Subir imágenes
            </button>
        </div>
    </x-slot>

    <div class="syf-surface p-6">
        @if ($images->isEmpty())
            <div class="text-center py-16">
                <svg class="mx-auto h-16 w-16 text-brand-stone/50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                </svg>
                <p class="mt-4 text-brand-ink-soft">No hay imágenes en esta sección.</p>
                <p class="mt-1 text-sm text-brand-stone">Haz clic en "Subir imágenes" para añadir la primera.</p>
            </div>
        @else
            <div id="sortable-grid" class="grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5" data-type="{{ $type }}">
                @foreach ($images as $image)
                    <article class="group relative overflow-hidden rounded-xl border border-brand-stone/50 bg-white" data-id="{{ $image->id }}">
                        <div class="aspect-[4/3] overflow-hidden">
                            <img
                                src="{{ asset('storage/' . $image->path) }}"
                                alt="{{ $image->original_name }}"
                                class="h-full w-full object-cover transition-transform duration-300 group-hover:scale-105"
                                loading="lazy"
                            >
                        </div>
                        <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-end p-3">
                            <p class="text-xs text-white truncate w-full">{{ $image->original_name ?? 'Sin nombre' }}</p>
                        </div>
                        <div class="absolute top-2 right-2 opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                            <button
                                type="button"
                                class="delete-btn inline-flex h-8 w-8 items-center justify-center rounded-full bg-red-600/90 text-white transition-colors hover:bg-red-500"
                                data-id="{{ $image->id }}"
                                aria-label="Eliminar imagen"
                            >
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </button>
                        </div>
                        <div class="absolute bottom-2 left-2 bg-white/90 backdrop-blur px-2 py-0.5 rounded text-xs font-medium text-brand-ink">
                            Orden: {{ $image->sort_order }}
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
    </div>
</x-app-layout>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const grid = document.getElementById('sortable-grid');
    const type = grid?.dataset.type;
    
    if (!grid || !type) return;

    // SortableJS para drag & drop
    if (typeof Sortable !== 'undefined') {
        new Sortable(grid, {
            animation: 200,
            handle: '.sort-handle', // opcional: solo arrastrar desde un handle
            onEnd: function(evt) {
                const orderedIds = Array.from(grid.children).map(el => el.dataset.id);
                fetch(`/media/${type}/reorder`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    },
                    body: JSON.stringify({ ordered_ids: orderedIds })
                });
            }
        });
    }

    // Modal de subida
    const openBtn = document.getElementById('open-upload-modal');
    const modal = document.getElementById('upload-modal');
    const closeBtn = document.getElementById('close-upload-modal');
    const fileInput = document.getElementById('media-files');
    const previewContainer = document.getElementById('upload-preview');
    const submitBtn = document.getElementById('submit-upload');
    let selectedFiles = [];

    if (openBtn && modal) {
        openBtn.addEventListener('click', () => modal.classList.remove('hidden'));
        closeBtn?.addEventListener('click', () => { modal.classList.add('hidden'); resetModal(); });
        modal?.addEventListener('click', (e) => { if (e.target === modal) { modal.classList.add('hidden'); resetModal(); } });
    }

    fileInput?.addEventListener('change', (e) => {
        const files = Array.from(e.target.files);
        if (files.length === 0) return;
        
        files.forEach(file => {
            if (!file.type.startsWith('image/')) return;
            const reader = new FileReader();
            reader.onload = (ev) => {
                selectedFiles.push({ file, preview: ev.target.result, name: file.name });
                renderPreviews();
            };
            reader.readAsDataURL(file);
        });
        fileInput.value = '';
    });

    function renderPreviews() {
        previewContainer.innerHTML = selectedFiles.map((item, idx) => `
            <div class="relative group aspect-[4/3] rounded-lg overflow-hidden border border-brand-stone/30">
                <img src="${item.preview}" alt="${item.name}" class="h-full w-full object-cover">
                <button type="button" data-idx="${idx}" class="remove-preview absolute top-1 right-1 hidden group-hover:block h-6 w-6 rounded-full bg-red-600/90 text-white hover:bg-red-500">
                    <svg class="h-4 w-4 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
        `).join('');

        previewContainer.querySelectorAll('.remove-preview').forEach(btn => {
            btn.addEventListener('click', () => {
                selectedFiles.splice(parseInt(btn.dataset.idx), 1);
                renderPreviews();
            });
        });
    }

    function resetModal() {
        selectedFiles = [];
        previewContainer.innerHTML = '';
        fileInput.value = '';
    }

    submitBtn?.addEventListener('click', async () => {
        if (selectedFiles.length === 0) return;
        submitBtn.disabled = true;
        submitBtn.textContent = 'Subiendo...';

        const formData = new FormData();
        selectedFiles.forEach((item, idx) => {
            formData.append(`images[${idx}][file]`, item.file);
            formData.append(`images[${idx}][original_name]`, item.name);
            formData.append(`images[${idx}][sort_order]`, idx);
        });

        try {
            const res = await fetch(`/media/${type}`, {
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content },
                body: formData
            });
            if (res.ok) {
                location.reload();
            } else {
                alert('Error al subir imágenes');
            }
        } catch (e) {
            alert('Error de red');
        } finally {
            submitBtn.disabled = false;
            submitBtn.textContent = 'Guardar';
        }
    });

    // Delete individual
    grid.addEventListener('click', async (e) => {
        const btn = e.target.closest('.delete-btn');
        if (!btn) return;
        const id = btn.dataset.id;
        if (!confirm('¿Eliminar esta imagen?')) return;
        
        try {
            const res = await fetch(`/media/${type}/${id}`, {
                method: 'DELETE',
                headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content }
            });
            if (res.ok) {
                btn.closest('[data-id]').remove();
            }
        } catch (e) {
            alert('Error al eliminar');
        }
    });
});
</script>
@endpush