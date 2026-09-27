<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <h2 class="font-display text-4xl font-semibold leading-tight text-brand-ink">
                Cuentas
            </h2>
            <a href="{{ route('dashboard') }}" class="text-sm text-brand-ink-soft transition-colors hover:text-brand-emerald">
                Volver al panel
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if (session('status'))
                <div class="rounded-md border border-blue-200 bg-blue-50 px-4 py-3 text-sm text-blue-800">
                    {{ session('status') }}
                </div>
            @endif

            <section class="syf-surface p-6 sm:p-8">
                <h3 class="text-lg font-semibold text-gray-900">Crear nueva cuenta</h3>
                <p class="mt-1 text-sm text-gray-500">Define correo, contraseña y rol operativo.</p>

                <form method="POST" action="{{ route('admin.accounts.store') }}" class="mt-6 grid grid-cols-1 gap-4 md:grid-cols-2">
                    @csrf

                    <div>
                        <x-input-label for="name" value="Nombre" />
                        <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" :value="old('name')" required />
                        <x-input-error :messages="$errors->get('name')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="email" value="Correo" />
                        <x-text-input id="email" name="email" type="email" class="mt-1 block w-full" :value="old('email')" required />
                        <x-input-error :messages="$errors->get('email')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="password" value="Contraseña" />
                        <x-text-input id="password" name="password" type="password" class="mt-1 block w-full" required />
                        <x-input-error :messages="$errors->get('password')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="role" value="Rol" />
                        <select id="role" name="role" class="mt-1 block w-full rounded-md border-slate-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" required>
                            <option value="">Selecciona un rol</option>
                            @foreach ($roles as $role)
                                <option value="{{ $role->name }}" @selected(old('role') === $role->name)>{{ $role->name }}</option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('role')" class="mt-2" />
                    </div>

                    <div class="md:col-span-2 flex justify-end">
                        <x-primary-button>
                            Crear cuenta
                        </x-primary-button>
                    </div>
                </form>
            </section>

            <section
                x-data="{
                    open: false,
                    userName: '',
                    softAction: '',
                    hardAction: '',
                    isUserDeactivated: false,
                    openModal(name, softUrl, hardUrl, isDeactivated) {
                        this.userName = name;
                        this.softAction = softUrl;
                        this.hardAction = hardUrl;
                        this.isUserDeactivated = !!isDeactivated;
                        this.open = true;
                    },
                    closeModal() {
                        this.open = false;
                        this.userName = '';
                        this.softAction = '';
                        this.hardAction = '';
                        this.isUserDeactivated = false;
                    }
                }"
                class="syf-surface p-6 sm:p-8"
            >
                <h3 class="text-lg font-semibold text-gray-900">Usuarios registrados</h3>

                <div class="mt-4 overflow-x-auto">
                    <table class="min-w-full divide-y divide-brand-stone/70 text-sm">
                        <thead class="bg-gradient-to-r from-slate-100 to-slate-50">
                            <tr>
                                <th scope="col" class="px-4 py-3 text-left font-semibold text-gray-700">Nombre</th>
                                <th scope="col" class="px-4 py-3 text-left font-semibold text-gray-700">Correo</th>
                                <th scope="col" class="px-4 py-3 text-left font-semibold text-gray-700">Rol</th>
                                <th scope="col" class="px-4 py-3 text-left font-semibold text-gray-700">Estado</th>
                                <th scope="col" class="px-4 py-3 text-left font-semibold text-gray-700">Alta</th>
                                <th scope="col" class="px-4 py-3 text-left font-semibold text-gray-700">Acciones</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-brand-stone/55">
                            @forelse ($users as $user)
                                <tr class="transition-colors hover:bg-slate-50/80">
                                    <td class="px-4 py-3 text-gray-900">{{ $user->name }}</td>
                                    <td class="px-4 py-3 text-gray-600">{{ $user->email }}</td>
                                    <td class="px-4 py-3">
                                        @php
                                            $roleName = $user->roles->pluck('name')->join(', ');
                                        @endphp
                                        <span class="inline-flex items-center rounded-md bg-slate-100 px-2.5 py-1 text-xs font-semibold text-slate-700">
                                            {{ $roleName !== '' ? $roleName : 'Sin rol' }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3">
                                        @if ($user->trashed())
                                            <span class="inline-flex items-center rounded-md bg-amber-100 px-2.5 py-1 text-xs font-semibold text-amber-800">
                                                Desactivado
                                            </span>
                                        @else
                                            <span class="inline-flex items-center rounded-md bg-blue-100 px-2.5 py-1 text-xs font-semibold text-blue-800">
                                                Activo
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3 text-gray-600">{{ $user->created_at->format('d/m/Y H:i') }}</td>
                                    <td class="px-4 py-3">
                                        @php
                                            $isProtected = $user->hasRole('Administrador') || $user->hasRole('admin') || (int) $user->id === (int) auth()->id();
                                        @endphp

                                        @if (auth()->user()->hasRole('Administrador') || auth()->user()->hasRole('admin'))
                                            <div class="flex items-center gap-2">
                                                @if (! $isProtected)
                                                    <a
                                                        href="{{ route('admin.accounts.edit', $user) }}"
                                                        class="inline-flex items-center gap-1 rounded-md border border-brand-emerald/45 bg-brand-mint-soft px-3 py-1.5 text-xs font-semibold text-brand-pine hover:border-brand-emerald hover:bg-brand-mint-soft/75"
                                                    >
                                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="h-4 w-4">
                                                            <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487a2.1 2.1 0 1 1 2.97 2.97L9.75 17.538l-4.5 1.125 1.125-4.5L16.862 4.487Z" />
                                                        </svg>
                                                        Editar
                                                    </a>

                                                    <button
                                                        type="button"
                                                        data-user-name="{{ $user->name }}"
                                                        data-soft-action="{{ route('admin.accounts.deactivate', $user) }}"
                                                        data-hard-action="{{ route('admin.accounts.hard-delete', $user->id) }}"
                                                        data-user-trashed="{{ $user->trashed() ? '1' : '0' }}"
                                                        x-on:click="openModal($el.dataset.userName, $el.dataset.softAction, $el.dataset.hardAction, $el.dataset.userTrashed === '1')"
                                                        class="inline-flex items-center gap-1 rounded-md border border-slate-300 bg-slate-100 px-3 py-1.5 text-xs font-semibold text-slate-800 hover:border-brand-emerald hover:bg-brand-mint-soft"
                                                    >
                                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="h-4 w-4">
                                                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 7.5h12M9.75 7.5V6A2.25 2.25 0 0 1 12 3.75h0A2.25 2.25 0 0 1 14.25 6v1.5m-7.5 0v10.5A2.25 2.25 0 0 0 9 20.25h6a2.25 2.25 0 0 0 2.25-2.25V7.5m-7.5 3.75v5.25m3-5.25v5.25" />
                                                        </svg>
                                                        Eliminar
                                                    </button>

                                                    @if ($user->trashed())
                                                        <form method="POST" action="{{ route('admin.accounts.reactivate', $user->id) }}">
                                                            @csrf
                                                            @method('PATCH')
                                                            <button
                                                                type="submit"
                                                                class="inline-flex items-center gap-1 rounded-md border border-brand-emerald/50 bg-brand-mint-soft px-3 py-1.5 text-xs font-semibold text-brand-pine hover:bg-brand-mint-soft/75"
                                                            >
                                                                Reactivar
                                                            </button>
                                                        </form>
                                                    @endif
                                                @else
                                                    <span class="inline-flex items-center rounded-md bg-slate-100 px-3 py-1.5 text-xs font-semibold text-slate-600">
                                                        Cuenta protegida
                                                    </span>
                                                @endif
                                            </div>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-4 py-5 text-center text-gray-500">No hay cuentas registradas.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-4">
                    {{ $users->links() }}
                </div>

                <div
                    x-show="open"
                    x-on:keydown.escape.window="closeModal()"
                    style="display: none;"
                    class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 px-4 backdrop-blur-sm"
                >
                    <div x-on:click.away="closeModal()" class="w-full max-w-lg rounded-2xl border border-brand-stone/80 bg-gradient-to-br from-white to-brand-mist p-6 shadow-2xl">
                        <h4 class="text-lg font-semibold text-slate-900">Gestion de usuario</h4>
                        <p class="mt-2 text-sm text-slate-600">
                            Usuario seleccionado: <span class="font-semibold text-slate-900" x-text="userName"></span>
                        </p>
                        <p class="mt-1 text-sm text-slate-600">¿Que accion deseas tomar sobre este usuario?</p>

                        <div class="mt-6 flex flex-wrap items-center justify-end gap-3">
                            <form method="POST" x-bind:action="softAction">
                                @csrf
                                @method('PATCH')
                                <button
                                    type="submit"
                                    x-bind:disabled="isUserDeactivated"
                                    x-bind:class="isUserDeactivated ? 'cursor-not-allowed bg-slate-300 text-slate-500' : 'bg-brand-emerald text-white hover:bg-brand-pine'"
                                    class="rounded-md px-4 py-2 text-sm font-semibold"
                                >
                                    Desactivar (Soft Delete)
                                </button>
                            </form>

                            <form method="POST" x-bind:action="hardAction">
                                @csrf
                                @method('DELETE')
                                <button
                                    type="submit"
                                    class="rounded-md bg-slate-800 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-700"
                                >
                                    Eliminar Definitivamente
                                </button>
                            </form>

                            <button
                                type="button"
                                x-on:click="closeModal()"
                                class="rounded-md border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700 hover:border-brand-emerald hover:bg-brand-mint-soft hover:text-brand-emerald"
                            >
                                Cancelar
                            </button>
                        </div>
                    </div>
                </div>
            </section>
        </div>
    </div>
</x-app-layout>
