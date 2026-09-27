<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <h2 class="font-display text-4xl font-semibold leading-tight text-brand-ink">
                Publicaciones
            </h2>
            <a href="{{ route('posts.create') }}" class="inline-flex items-center rounded-full bg-gradient-to-r from-brand-emerald to-brand-pine px-5 py-2 text-sm font-semibold text-white shadow-sm transition-all duration-300 hover:-translate-y-0.5">
                Nueva publicacion
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="mx-auto max-w-7xl space-y-4 sm:px-6 lg:px-8">
            @if (session('status'))
                <div class="rounded-2xl border border-brand-stone/80 bg-white px-4 py-3 text-sm text-brand-ink-soft shadow-sm">
                    {{ session('status') }}
                </div>
            @endif

            @forelse ($posts as $post)
                @php
                    $images = $post->images->sortBy('sort_order')->values();
                    $visibleImages = $images->take(5);
                    $remainingImages = max($images->count() - 5, 0);
                    $authorName = $post->user?->name ?? 'Usuario no disponible';
                @endphp

                <article x-data="{ confirmDelete: false }" class="rounded-3xl border border-brand-stone/80 bg-gradient-to-br from-white to-brand-mist p-6 shadow-float">
                    <div class="flex items-center justify-between gap-6">
                        <div class="min-w-0">
                            <h3 class="text-lg font-semibold text-brand-ink">
                                <a href="{{ route('posts.show', $post) }}" class="transition-colors duration-300 hover:text-brand-emerald">{{ $post->title }}</a>
                            </h3>
                            <p class="mt-1 text-sm text-brand-ink-soft">Por {{ $authorName }} | {{ $post->created_at->format('d/m/Y H:i') }}</p>
                            <p class="mt-3 text-sm text-brand-ink">Imagenes: {{ $images->count() }}</p>

                            @if (auth()->check())
                                <div class="mt-4 flex flex-wrap items-center gap-2">
                                    @can('update', $post)
                                        <a
                                            href="{{ route('posts.edit', $post) }}"
                                            class="inline-flex items-center gap-2 rounded-full border border-brand-stone-deep/55 bg-white px-4 py-2 text-xs font-semibold text-brand-ink transition-colors duration-300 hover:border-brand-emerald hover:text-brand-emerald"
                                        >
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="h-4 w-4">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487a2.1 2.1 0 1 1 2.97 2.97L9.75 17.538l-4.5 1.125 1.125-4.5L16.862 4.487Z" />
                                            </svg>
                                            Editar
                                        </a>
                                    @endcan

                                    @can('delete', $post)
                                        <button
                                            type="button"
                                            x-on:click="confirmDelete = true"
                                            class="inline-flex items-center gap-2 rounded-full border border-brand-emerald/40 bg-brand-mint-soft px-4 py-2 text-xs font-semibold text-brand-pine hover:bg-brand-mint-soft/80"
                                        >
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="h-4 w-4">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 7.5h12M9.75 7.5V6A2.25 2.25 0 0 1 12 3.75h0A2.25 2.25 0 0 1 14.25 6v1.5m-7.5 0v10.5A2.25 2.25 0 0 0 9 20.25h6a2.25 2.25 0 0 0 2.25-2.25V7.5m-7.5 3.75v5.25m3-5.25v5.25" />
                                            </svg>
                                            Eliminar
                                        </button>
                                    @endcan
                                </div>
                            @endif
                        </div>

                        <div class="shrink-0">
                            @if ($images->isNotEmpty())
                                <div class="flex -space-x-4">
                                    @foreach ($visibleImages as $image)
                                        <img
                                            src="{{ asset('storage/' . $image->path) }}"
                                            alt="Imagen de {{ $post->title }}"
                                            class="h-12 w-12 rounded-xl border-2 border-white object-cover shadow-sm"
                                        >
                                    @endforeach

                                    @if ($remainingImages > 0)
                                        <div class="flex h-12 w-12 items-center justify-center rounded-xl border-2 border-white bg-brand-ink text-xs font-semibold text-white shadow-sm">
                                            +{{ $remainingImages }}
                                        </div>
                                    @endif
                                </div>
                            @else
                                <div class="flex h-12 w-12 items-center justify-center rounded-xl border-2 border-white bg-brand-stone text-xs font-semibold text-brand-ink-soft">
                                    ?
                                </div>
                            @endif
                        </div>
                    </div>

                    @can('delete', $post)
                        <div
                            x-show="confirmDelete"
                            x-on:keydown.escape.window="confirmDelete = false"
                            style="display: none;"
                            class="fixed inset-0 z-50 flex items-center justify-center bg-brand-ink/70 px-4 backdrop-blur-sm"
                        >
                            <div x-on:click.away="confirmDelete = false" class="w-full max-w-md rounded-3xl border border-brand-stone/80 bg-gradient-to-br from-white to-brand-mist p-6 shadow-2xl">
                                <h4 class="font-display text-3xl font-semibold text-brand-ink">Confirmar eliminacion</h4>
                                <p class="mt-2 text-sm text-brand-ink-soft">
                                    Esta accion eliminara la publicacion y todas sus imagenes del servidor de forma permanente.
                                </p>

                                <div class="mt-6 flex items-center justify-end gap-3">
                                    <button
                                        type="button"
                                        x-on:click="confirmDelete = false"
                                        class="rounded-full border border-brand-stone-deep/55 px-4 py-2 text-sm font-medium text-brand-ink hover:border-brand-emerald hover:text-brand-emerald"
                                    >
                                        Cancelar
                                    </button>

                                    <form method="POST" action="{{ route('posts.destroy', $post) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button
                                            type="submit"
                                            class="rounded-full bg-gradient-to-r from-brand-emerald to-brand-pine px-4 py-2 text-sm font-semibold text-white"
                                        >
                                            Si, eliminar
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endcan
                </article>
            @empty
                <div class="rounded-3xl border border-brand-stone/80 bg-white p-6 text-brand-ink-soft shadow-sm">
                    Aun no hay publicaciones.
                </div>
            @endforelse

            <div>
                {{ $posts->links() }}
            </div>
        </div>
    </div>
</x-app-layout>
