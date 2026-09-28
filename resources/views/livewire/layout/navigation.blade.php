<?php

use App\Livewire\Actions\Logout;
use Livewire\Volt\Component;

new class extends Component
{
    /**
     * Log the current user out of the application.
     */
    public function logout(Logout $logout): void
    {
        $logout();

        $this->redirect('/', navigate: true);
    }
}; ?>

<nav x-data="{ open: false }" class="sticky top-0 z-50 border-b border-brand-stone/70 bg-white/90 shadow-sm backdrop-blur-md">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex h-16 justify-between">
            <div class="flex">
                <div class="flex shrink-0 items-center">
                    <a href="{{ route('dashboard') }}" wire:navigate class="inline-flex items-center gap-2">
                        <img
                            src="{{ $siteLogoUrl ?? asset('logos/transmontaje.png') }}"
                            alt="Logo SYF"
                            class="block h-10 w-10 rounded-lg border border-brand-stone-deep/40 bg-white p-1.5 object-contain"
                            onerror="this.onerror=null;this.src='{{ asset('logos/transmontaje.png') }}';"
                        >
                        <span class="hidden font-display text-3xl font-semibold leading-none text-brand-ink sm:inline">SYF</span>
                    </a>
                </div>

                <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex">
                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" wire:navigate>
                        {{ __('Dashboard') }}
                    </x-nav-link>

                    <x-nav-link :href="route('home')" :active="request()->routeIs('home')" wire:navigate>
                        Inicio
                    </x-nav-link>

                    @can('viewAny', \App\Models\Post::class)
                        <x-nav-link :href="route('posts.index')" :active="request()->routeIs('posts.*')" wire:navigate>
                            Publicaciones
                        </x-nav-link>
                    @endcan

                    @can('create', \App\Models\Post::class)
                        <x-nav-link :href="route('posts.create')" :active="request()->routeIs('posts.create')" wire:navigate>
                            Crear publicacion
                        </x-nav-link>
                    @endcan

                    @if (auth()->user()->hasRole('Administrador') || auth()->user()->hasRole('admin'))
                        <x-nav-link :href="route('content-management.edit')" :active="request()->routeIs('content-management.*')" wire:navigate>
                            Gestion de Contenido
                        </x-nav-link>
                        <x-nav-link :href="route('admin.vehicles.index')" :active="request()->routeIs('admin.vehicles.*')" wire:navigate>
                            Gestionar Vehículos
                        </x-nav-link>
                        <x-nav-link :href="route('admin.jobs.index')" :active="request()->routeIs('admin.jobs.*')" wire:navigate>
                            Subir Trabajos
                        </x-nav-link>
                    @endif
                </div>
            </div>

            <div class="hidden sm:ms-6 sm:flex sm:items-center">
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center rounded-full border border-brand-stone-deep/55 bg-white px-3 py-2 text-sm font-medium leading-4 text-brand-ink-soft transition duration-150 ease-in-out hover:text-brand-emerald focus:outline-none">
                            <div x-data="{{ json_encode(['name' => auth()->user()->name]) }}" x-text="name" x-on:profile-updated.window="name = $event.detail.name"></div>

                            <div class="ms-1">
                                <svg class="h-4 w-4 fill-current" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </div>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile')" wire:navigate>
                            {{ __('Perfil') }}
                        </x-dropdown-link>

                        @if (auth()->user()->hasRole('Administrador') || auth()->user()->hasRole('admin'))
                            <x-dropdown-link :href="route('admin.accounts.index')" wire:navigate>
                                Cuentas
                            </x-dropdown-link>
                            <x-dropdown-link :href="route('admin.vehicles.index')" wire:navigate>
                                Gestionar Vehículos
                            </x-dropdown-link>
                            <x-dropdown-link :href="route('admin.jobs.index')" wire:navigate>
                                Subir Trabajos
                            </x-dropdown-link>
                        @endif

                        <button wire:click="logout" class="w-full text-start">
                            <x-dropdown-link>
                                {{ __('Cerrar sesion') }}
                            </x-dropdown-link>
                        </button>
                    </x-slot>
                </x-dropdown>
            </div>

            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center rounded-md border border-brand-stone-deep/45 bg-white p-2 text-brand-ink-soft transition duration-150 ease-in-out hover:border-brand-emerald hover:text-brand-emerald focus:outline-none">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <div :class="{'block': open, 'hidden': ! open}" class="hidden border-t border-brand-stone/70 bg-white/95 sm:hidden">
        <div class="space-y-1 pb-3 pt-2">
            <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" wire:navigate>
                {{ __('Dashboard') }}
            </x-responsive-nav-link>

            @can('viewAny', \App\Models\Post::class)
                <x-responsive-nav-link :href="route('posts.index')" :active="request()->routeIs('posts.*')" wire:navigate>
                    Publicaciones
                </x-responsive-nav-link>
            @endcan

            @can('create', \App\Models\Post::class)
                <x-responsive-nav-link :href="route('posts.create')" :active="request()->routeIs('posts.create')" wire:navigate>
                    Crear publicacion
                </x-responsive-nav-link>
            @endcan

            @if (auth()->user()->hasRole('Administrador') || auth()->user()->hasRole('admin'))
                <x-responsive-nav-link :href="route('content-management.edit')" :active="request()->routeIs('content-management.*')" wire:navigate>
                    Gestion de Contenido
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('admin.vehicles.index')" :active="request()->routeIs('admin.vehicles.*')" wire:navigate>
                    Gestionar Vehículos
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('admin.jobs.index')" :active="request()->routeIs('admin.jobs.*')" wire:navigate>
                    Subir Trabajos
                </x-responsive-nav-link>
            @endif
        </div>

        <div class="border-t border-brand-stone/70 pb-1 pt-4">
            <div class="px-4">
                <div class="text-base font-semibold text-brand-ink" x-data="{{ json_encode(['name' => auth()->user()->name]) }}" x-text="name" x-on:profile-updated.window="name = $event.detail.name"></div>
                <div class="text-sm font-medium text-brand-ink-soft">{{ auth()->user()->email }}</div>
            </div>

            <div class="mt-3 space-y-1">
                <x-responsive-nav-link :href="route('profile')" wire:navigate>
                    {{ __('Perfil') }}
                </x-responsive-nav-link>

                @if (auth()->user()->hasRole('Administrador') || auth()->user()->hasRole('admin'))
                    <x-responsive-nav-link :href="route('admin.accounts.index')" wire:navigate>
                        Cuentas
                    </x-responsive-nav-link>
                    <x-responsive-nav-link :href="route('admin.vehicles.index')" wire:navigate>
                        Gestionar Vehículos
                    </x-responsive-nav-link>
                    <x-responsive-nav-link :href="route('admin.jobs.index')" wire:navigate>
                        Subir Trabajos
                    </x-responsive-nav-link>
                @endif

                <button wire:click="logout" class="w-full text-start">
                    <x-responsive-nav-link>
                        {{ __('Cerrar sesion') }}
                    </x-responsive-nav-link>
                </button>
            </div>
        </div>
    </div>
</nav>
