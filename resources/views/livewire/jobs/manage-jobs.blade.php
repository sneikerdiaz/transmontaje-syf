<div class="space-y-6">
    @if (session('status'))
        <div class="rounded-md border border-blue-200 bg-blue-50 px-4 py-3 text-sm text-blue-800">
            {{ session('status') }}
        </div>
    @endif

    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div class="flex w-full flex-col gap-3 sm:max-w-md sm:flex-row sm:items-center">
            <input
                type="search"
                wire:model.live.debounce.300ms="search"
                placeholder="Buscar por título o descripción..."
                class="w-full rounded-md border-gray-300 shadow-sm focus:border-brand-emerald focus:ring-brand-emerald"
            >
            <select
                wire:model.live="tipo"
                class="w-full rounded-md border-gray-300 shadow-sm focus:border-brand-emerald focus:ring-brand-emerald sm:w-44"
            >
                <option value="">Todos los tipos</option>
                <option value="reparacion">Reparación</option>
                <option value="chapa_pintura">Chapa y pintura</option>
            </select>
        </div>

        <a
            href="{{ route('admin.jobs.create') }}"
            class="inline-flex items-center justify-center gap-2 rounded-md bg-brand-pine px-4 py-2 text-sm font-semibold text-white hover:bg-brand-emerald"
        >
            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            Subir nuevo trabajo
        </a>
    </div>

    <div class="overflow-hidden rounded-xl border border-brand-stone/70 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Trabajo</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Tipo</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Fotos</th>
                        <th class="px-4 py-3 text-right text-xs font-semibold uppercase tracking-wider text-gray-500">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 bg-white">
                    @forelse ($jobs as $job)
                        <tr>
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-3">
                                    @if ($job->images->isNotEmpty())
                                        <img
                                            src="{{ asset('storage/' . $job->images->first()->path) }}"
                                            alt="{{ $job->titulo }}"
                                            class="h-12 w-16 shrink-0 rounded-md object-cover"
                                        >
                                    @else
                                        <div class="flex h-12 w-16 shrink-0 items-center justify-center rounded-md bg-gray-100 text-gray-400">
                                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                            </svg>
                                        </div>
                                    @endif
                                    <div>
                                        <p class="text-sm font-semibold text-brand-ink">{{ $job->titulo }}</p>
                                        @if ($job->descripcion)
                                            <p class="line-clamp-1 text-xs text-gray-500">{{ $job->descripcion }}</p>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-3">
                                @if ($job->tipo === 'reparacion')
                                    <span class="inline-flex rounded-md bg-blue-50 px-2 py-1 text-xs font-semibold text-blue-700">Reparación</span>
                                @else
                                    <span class="inline-flex rounded-md bg-purple-50 px-2 py-1 text-xs font-semibold text-purple-700">Chapa y pintura</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-sm text-gray-500">{{ $job->images->count() }}</td>
                            <td class="px-4 py-3 text-right whitespace-nowrap">
                                <a
                                    href="{{ route('admin.jobs.edit', $job) }}"
                                    class="inline-flex items-center rounded-md border border-gray-300 bg-white px-3 py-1.5 text-xs font-semibold text-brand-ink transition hover:border-brand-emerald hover:text-brand-emerald"
                                >Editar</a>
                                <button
                                    type="button"
                                    wire:click="delete({{ $job->id }})"
                                    wire:confirm="¿Eliminar este trabajo?"
                                    class="ml-2 inline-flex items-center rounded-md border border-red-200 bg-white px-3 py-1.5 text-xs font-semibold text-red-600 transition hover:bg-red-50"
                                >Eliminar</button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-4 py-16 text-center text-gray-500">
                                No hay trabajos. Haz clic en "Subir nuevo trabajo" para añadir el primero.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div>
        {{ $jobs->links() }}
    </div>
</div>