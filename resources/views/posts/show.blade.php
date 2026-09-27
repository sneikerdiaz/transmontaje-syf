<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <h2 class="font-display text-4xl font-semibold leading-tight text-brand-ink">Detalle de publicacion</h2>
            <div class="flex items-center gap-4 text-sm">
                <a
                    href="{{ route('public.posts.show', $post) }}"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="font-medium text-brand-emerald hover:text-brand-pine hover:underline"
                    aria-label="Ver publicacion publica en una nueva pestana"
                >
                    Ver publicacion
                </a>
                <a href="{{ route('posts.index') }}" class="text-brand-ink-soft hover:text-brand-emerald">Volver</a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="mx-auto max-w-4xl sm:px-6 lg:px-8">
            @php
                $authorName = $post->user?->name ?? 'Usuario no disponible';
            @endphp

            <article class="rounded-3xl border border-brand-stone/80 bg-gradient-to-br from-white to-brand-mist p-6 shadow-panel sm:p-8">
                <header class="border-b border-brand-stone pb-5">
                    <h1 class="font-display text-4xl font-semibold tracking-tight text-brand-ink sm:text-5xl">
                        {{ $post->title }}
                    </h1>
                    <p class="mt-3 text-sm text-brand-ink-soft">
                        Por {{ $authorName }}
                        <span class="mx-2 text-brand-stone-deep">|</span>
                        {{ $post->created_at->format('d/m/Y H:i') }}
                    </p>
                </header>

                <div class="prose prose-slate mt-8 max-w-none prose-headings:font-display prose-headings:font-semibold prose-headings:text-brand-ink prose-img:rounded-xl prose-img:shadow-lg">
                    {!! $post->content !!}
                </div>

                @if ($post->galleryImages->isNotEmpty())
                    <section class="mt-12 border-t border-brand-stone pt-8">
                        <h2 class="font-display text-3xl font-semibold text-brand-ink">Anexos</h2>

                        <div class="mt-5 grid grid-cols-1 gap-4 sm:grid-cols-2 md:grid-cols-3">
                            @foreach ($post->galleryImages as $image)
                                <img
                                    src="{{ asset('storage/' . $image->path) }}"
                                    alt="Anexo de {{ $post->title }}"
                                    class="h-64 w-full rounded-xl object-cover shadow-md transition-transform duration-300 hover:scale-105"
                                >
                            @endforeach
                        </div>
                    </section>
                @endif
            </article>
        </div>
    </div>
</x-app-layout>
