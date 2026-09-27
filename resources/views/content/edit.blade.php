<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <h2 class="font-display text-4xl font-semibold leading-tight text-brand-ink">
                Gestion de Contenido
            </h2>
            <a href="{{ route('dashboard') }}" class="text-sm text-brand-ink-soft transition-colors hover:text-brand-emerald">
                Volver al panel
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <livewire:content-management-form />
        </div>
    </div>
</x-app-layout>
