<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <h2 class="font-display text-4xl font-semibold leading-tight text-brand-ink">
                Gestión de Vehículos
            </h2>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="syf-surface p-6 sm:p-8">
                <livewire:vehicles.manage-vehicles />
            </div>
        </div>
    </div>
</x-app-layout>