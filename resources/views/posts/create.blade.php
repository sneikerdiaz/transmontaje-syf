<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <h2 class="font-display text-4xl font-semibold leading-tight text-brand-ink">
                Crear publicacion
            </h2>
            <a href="{{ route('posts.index') }}" class="text-sm text-brand-ink-soft transition-colors hover:text-brand-emerald">
                Volver al listado
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="syf-surface p-6 sm:p-8">
                <livewire:posts.create-post />
            </div>
        </div>
    </div>
</x-app-layout>
