<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <h2 class="font-display text-4xl font-semibold leading-tight text-brand-ink">
                Proyectos
            </h2>
            <div class="flex items-center gap-3">
                <a href="{{ route('dashboard') }}" class="text-sm text-brand-ink-soft transition-colors hover:text-brand-emerald">
                    Volver al panel
                </a>
                <a href="{{ route('admin.projects.create') }}" class="inline-flex items-center gap-1 rounded-md bg-brand-emerald px-4 py-2 text-sm font-semibold text-white transition-colors hover:bg-brand-pine">
                    Nuevo proyecto
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="mx-auto max-w-7xl space-y-6 px-6 sm:px-6 lg:px-8">
            @if (session('status'))
                <div class="rounded-md border border-blue-200 bg-blue-50 px-4 py-3 text-sm text-blue-800">
                    {{ session('status') }}
                </div>
            @endif

            <section class="syf-surface p-6 sm:p-8">
                <div class="flex flex-wrap items-center justify-between gap-4">
                    <h3 class="text-lg font-semibold text-gray-900">Obra pública publicada</h3>
                    <span class="text-xs font-semibold text-gray-500">{{ $projects->total() }} proyecto(s)</span>
                </div>

                <div class="mt-4 overflow-x-auto">
                    <table class="min-w-full divide-y divide-brand-stone/70 text-sm">
                        <thead class="bg-gradient-to-r from-slate-100 to-slate-50">
                            <tr>
                                <th scope="col" class="px-4 py-3 text-left font-semibold text-gray-700">Proyecto</th>
                                <th scope="col" class="px-4 py-3 text-left font-semibold text-gray-700">Tipo</th>
                                <th scope="col" class="px-4 py-3 text-left font-semibold text-gray-700">Localización</th>
                                <th scope="col" class="px-4 py-3 text-left font-semibold text-gray-700">Estado</th>
                                <th scope="col" class="px-4 py-3 text-left font-semibold text-gray-700">Año</th>
                                <th scope="col" class="px-4 py-3 text-left font-semibold text-gray-700">Notas</th>
                                <th scope="col" class="px-4 py-3 text-left font-semibold text-gray-700">Orden</th>
                                <th scope="col" class="px-4 py-3 text-left font-semibold text-gray-700">Acciones</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-brand-stone/55">
                            @forelse ($projects as $project)
                                <tr class="transition-colors hover:bg-slate-50/80">
                                    <td class="px-4 py-3 font-semibold text-gray-900">{{ $project->name }}</td>
                                    <td class="px-4 py-3 text-gray-600">{{ $project->type }}</td>
                                    <td class="px-4 py-3 text-gray-600">{{ $project->municipality }} ({{ $project->province }})</td>
                                    <td class="px-4 py-3">
                                        <span class="inline-flex items-center rounded-md bg-slate-100 px-2.5 py-1 text-xs font-semibold text-slate-700">
                                            {{ $project->status }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3 text-gray-600">{{ $project->year }}</td>
                                    <td class="px-4 py-3 text-gray-600">{{ $project->press_notes_count }}</td>
                                    <td class="px-4 py-3 text-gray-600">{{ $project->sort_order }}</td>
                                    <td class="px-4 py-3">
                                        <div class="flex items-center gap-2">
                                            <a href="{{ route('tsyf.proyecto', $project) }}" target="_blank" class="inline-flex items-center gap-1 rounded-md border border-slate-300 bg-slate-100 px-3 py-1.5 text-xs font-semibold text-slate-700 hover:bg-slate-200" title="Ver en web">
                                                Ver
                                            </a>
                                            <a href="{{ route('admin.projects.edit', $project) }}" class="inline-flex items-center gap-1 rounded-md border border-brand-emerald/45 bg-brand-mint-soft px-3 py-1.5 text-xs font-semibold text-brand-pine hover:border-brand-emerald hover:bg-brand-mint-soft/75">
                                                Editar
                                            </a>
                                            <form method="POST" action="{{ route('admin.projects.destroy', $project) }}" onsubmit="return confirm('¿Eliminar este proyecto y sus notas de prensa?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="inline-flex items-center gap-1 rounded-md border border-red-200 bg-red-50 px-3 py-1.5 text-xs font-semibold text-red-700 hover:bg-red-100">
                                                    Eliminar
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="px-4 py-10 text-center text-gray-500">
                                        No hay proyectos publicados todavía.
                                        <a href="{{ route('admin.projects.create') }}" class="ml-1 font-semibold text-brand-emerald hover:underline">Crear el primero</a>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-4">
                    {{ $projects->links() }}
                </div>
            </section>
        </div>
    </div>
</x-app-layout>