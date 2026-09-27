<x-app-layout>
    <x-slot name="header">
        <h2 class="font-display text-4xl font-semibold leading-tight text-brand-ink">
            {{ __('Perfil') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="mx-auto max-w-7xl space-y-6 sm:px-6 lg:px-8">
            <div class="rounded-3xl border border-brand-stone/80 bg-gradient-to-br from-white to-brand-mist p-4 shadow-float sm:p-8">
                <div class="max-w-xl">
                    <livewire:profile.update-profile-information-form />
                </div>
            </div>

            <div class="rounded-3xl border border-brand-stone/80 bg-gradient-to-br from-white to-brand-mist p-4 shadow-float sm:p-8">
                <div class="max-w-xl">
                    <livewire:profile.update-password-form />
                </div>
            </div>

            <div class="rounded-3xl border border-brand-stone/80 bg-gradient-to-br from-white to-brand-mist p-4 shadow-float sm:p-8">
                <div class="max-w-xl">
                    <livewire:profile.delete-user-form />
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
