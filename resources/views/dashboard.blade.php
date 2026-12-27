<x-app-layout>
    <x-slot name="header">
        <h2 class="font-display text-4xl font-semibold leading-tight text-brand-ink">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="mx-auto max-w-7xl space-y-6 sm:px-6 lg:px-8">
            <section class="overflow-hidden rounded-3xl border border-brand-stone/80 bg-gradient-to-br from-white via-brand-mist to-brand-cloud shadow-panel">
                <div class="p-8 sm:p-10">
                    <p class="text-xs font-semibold uppercase tracking-[0.22em] text-brand-emerald">Centro operativo</p>
                    <h3 class="mt-3 font-display text-4xl font-semibold text-brand-ink">Panel de gestión Transmontaje SYF</h3>
                    <p class="mt-3 max-w-2xl text-sm leading-relaxed text-brand-ink-soft">
                        Gestiona proyectos y notas de prensa, actualiza el contenido institucional y coordina la comunicacion de Transmontaje SYF.
                    </p>
                    <div class="mt-6 inline-flex rounded-full border border-brand-stone-deep/60 bg-white px-5 py-2 text-sm font-semibold text-brand-ink">
                        {{ __("Ya iniciaste sesion!") }}
                    </div>
                </div>
            </section>
            @hasanyrole('Administrador|admin')
                @can('gestionar bolsa de trabajo')
                    <a href="{{ route('admin.job-board.index') }}" class="inline-flex rounded-lg bg-brand-blue px-6 py-3 font-semibold text-white">Bolsa de trabajo</a>
                @endcan
            @endhasanyrole
        </div>
    </div>
</x-app-layout>
