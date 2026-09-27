<section id="posts" class="relative overflow-hidden py-20 md:py-24" aria-labelledby="posts-heading">
    <div class="pointer-events-none absolute inset-0 bg-[radial-gradient(circle_at_10%_10%,rgba(206,31,47,0.12),transparent_36%),radial-gradient(circle_at_90%_15%,rgba(99,84,88,0.11),transparent_35%)]"></div>

    <div class="relative z-10 mx-auto w-full max-w-7xl px-6 lg:px-8">
        <div class="mb-12 flex flex-col gap-6 md:flex-row md:items-end md:justify-between">
            <div class="max-w-2xl">
                <p class="text-xs font-semibold uppercase tracking-[0.28em] text-brand-emerald">Ultimas publicaciones</p>
                <h2 id="posts-heading" class="mt-3 font-display text-4xl font-semibold leading-tight text-brand-ink md:text-5xl">
                    Soluciones tecnicas, disponibilidad y operativa para entornos profesionales
                </h2>
            </div>
            <p class="max-w-md text-sm leading-relaxed text-brand-ink-soft">
                Descubre novedades de suministro, recomendaciones de instalacion y actualizaciones de catalogo para clientes B2B.
            </p>
        </div>

        @if ($recentPosts->isNotEmpty())
            <div class="grid grid-cols-1 gap-8 md:grid-cols-2 xl:grid-cols-3">
                @foreach ($recentPosts as $post)
                    @php
                        $coverImage = $post->images->first();
                        $contentImage = null;

                        if (preg_match('/<img[^>]+src=["\']([^"\']+)["\']/i', $post->contenido, $matches) === 1) {
                            $contentImage = $matches[1];
                        }

                        $coverUrl = $coverImage
                            ? asset('storage/' . $coverImage->path)
                            : ($contentImage ?: 'https://images.unsplash.com/photo-1536623975707-c4b3b2af565d?auto=format&fit=crop&w=1200&q=80');
                        $excerpt = \Illuminate\Support\Str::limit(trim(strip_tags($post->contenido)), 132);
                    @endphp

                    <article class="group overflow-hidden rounded-3xl border border-brand-stone/80 bg-gradient-to-br from-white to-brand-mist shadow-float transition-all duration-300 ease-in-out hover:-translate-y-1 hover:shadow-panel">
                        <a href="{{ route('public.posts.show', $post) }}" class="block" aria-label="Leer {{ $post->title }}">
                            <img
                                src="{{ $coverUrl }}"
                                alt="Portada de {{ $post->title }}"
                                class="h-56 w-full object-cover transition-transform duration-500 ease-in-out group-hover:scale-105"
                                loading="lazy"
                            >
                        </a>

                        <div class="space-y-4 p-6">
                            <p class="text-xs font-semibold uppercase tracking-[0.2em] text-brand-emerald">
                                {{ $post->created_at->format('d/m/Y') }}
                            </p>

                            <h3 class="font-display text-2xl font-semibold leading-tight text-brand-ink">
                                <a href="{{ route('public.posts.show', $post) }}" class="transition-colors duration-300 hover:text-brand-emerald">
                                    {{ $post->title }}
                                </a>
                            </h3>

                            @if ($excerpt !== '')
                                <p class="text-sm leading-relaxed text-brand-ink-soft">{{ $excerpt }}</p>
                            @endif

                            <a
                                href="{{ route('public.posts.show', $post) }}"
                                class="inline-flex items-center gap-2 text-sm font-semibold text-brand-ink transition-all duration-300 group-hover:translate-x-1 group-hover:text-brand-emerald"
                            >
                                Leer articulo
                                <span aria-hidden="true">&#8594;</span>
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>
        @else
            <div class="rounded-3xl border border-brand-stone/75 bg-white p-8 text-center text-brand-ink-soft shadow-sm">
                Aun no hay publicaciones disponibles.
            </div>
        @endif
    </div>
</section>
