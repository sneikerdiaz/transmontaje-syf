<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link rel="icon" type="image/png" href="{{ $siteFaviconUrl ?? asset('logos/transmontaje.png') }}">

        <title>{{ $post->title }} | URBAN DRIVE GARAGE SL</title>

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Rajdhani:wght@500;600;700&family=Sora:wght@400;500;600;700;800&display=swap" rel="stylesheet">
        <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.8/dist/cdn.min.js"></script>

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-zinc-950 font-ui text-zinc-100 antialiased" data-ptm-public>
        @php
            $contactEmail = trim((string) ($siteContent['contact_email'] ?? ''));
            $contactPhone = trim((string) ($siteContent['contact_phone'] ?? ''));
            $contactPhoneHref = $contactPhone !== '' ? preg_replace('/[^0-9+]/', '', $contactPhone) : '';
            $authorName = $post->user?->name ?? 'Usuario no disponible';

            $socialLinks = [
                'facebook' => [
                    'label' => 'Facebook',
                    'url' => trim((string) ($siteContent['facebook_url'] ?? '')),
                ],
                'twitter' => [
                    'label' => 'Twitter',
                    'url' => trim((string) ($siteContent['twitter_url'] ?? '')),
                ],
                'instagram' => [
                    'label' => 'Instagram',
                    'url' => trim((string) ($siteContent['instagram_url'] ?? '')),
                ],
                'youtube' => [
                    'label' => 'YouTube',
                    'url' => trim((string) ($siteContent['youtube_url'] ?? '')),
                ],
            ];

            $socialLinks = array_filter($socialLinks, fn (array $social) => $social['url'] !== '');
        @endphp

        @include('partials.public.header', [
            'socialLinks' => $socialLinks,
            'queryValue' => '',
            'isHome' => false,
        ])

        <main class="relative overflow-hidden bg-zinc-950 pb-20">
            <div class="pointer-events-none absolute inset-0 bg-[radial-gradient(circle_at_10%_8%,rgba(163,230,53,0.1),transparent_35%),radial-gradient(circle_at_90%_6%,rgba(132,204,22,0.08),transparent_32%)]"></div>

            <section class="relative isolate min-h-[58vh] overflow-hidden">
                <div class="absolute inset-0 bg-gradient-to-t from-zinc-950 via-zinc-950/80 to-transparent"></div>
                <div class="absolute inset-0 bg-[linear-gradient(125deg,rgba(163,230,53,0.08),transparent_42%)]"></div>
                <div class="absolute -bottom-24 left-[-6%] h-40 w-[112%] -skew-y-3 bg-zinc-950"></div>

                <div class="relative z-10 mx-auto flex min-h-[58vh] w-full max-w-6xl items-center px-6 py-16 lg:px-8">
                    <div class="max-w-4xl space-y-6">
                        <a href="{{ route('home') }}#posts" class="inline-flex items-center border border-zinc-700 bg-zinc-900/70 px-4 py-2 text-xs font-semibold uppercase tracking-[0.18em] text-zinc-300 transition-all duration-300 hover:border-lime-500/50 hover:text-lime-300">
                            &#8592; Volver a inicio
                        </a>

                        <header>
                            <p class="text-xs font-semibold uppercase tracking-[0.3em] text-lime-300">Publicacion tecnica</p>
                            <h1 class="mt-4 font-display text-5xl font-black uppercase tracking-tight text-zinc-100 md:text-7xl">
                                {{ $post->title }}
                            </h1>
                            <p class="mt-6 text-sm text-zinc-300">
                                {{ $post->created_at->format('d/m/Y H:i') }}
                                <span class="mx-2 text-lime-400/80">|</span>
                                Por {{ $authorName }}
                            </p>
                        </header>
                    </div>
                </div>
            </section>

            <section class="relative z-10 mx-auto -mt-8 w-full max-w-5xl px-6 lg:px-8">
                <article class="rounded-2xl border border-lime-500/25 bg-zinc-900/65 p-8 shadow-[0_0_20px_rgba(163,230,53,0.12)] backdrop-blur-md md:p-12">
                    <div class="prose prose-invert max-w-none text-zinc-300 prose-headings:font-display prose-headings:font-semibold prose-headings:uppercase prose-headings:tracking-tight prose-headings:text-zinc-100 prose-p:text-zinc-300 prose-strong:text-zinc-100 prose-a:text-lime-300 prose-a:no-underline hover:prose-a:text-lime-200 prose-blockquote:border-l-4 prose-blockquote:border-lime-500/50 prose-blockquote:text-zinc-300 prose-img:rounded-none prose-img:border-l-4 prose-img:border-lime-500/50 prose-img:shadow-none">
                        {!! $post->contenido !!}
                    </div>

                    @if ($post->galleryImages->isNotEmpty())
                        @php
                            $galleryItems = $post->galleryImages
                                ->map(fn ($image) => [
                                    'src' => asset('storage/' . $image->path),
                                    'alt' => 'Anexo de ' . $post->title,
                                ])
                                ->values();
                        @endphp

                        <section
                            class="mt-12 border-t border-zinc-800 pt-10"
                            x-data="{
                                images: @js($galleryItems),
                                activeIndex: 0,
                                isOpen: false,
                                openAt(index) {
                                    this.activeIndex = index;
                                    this.isOpen = true;
                                    document.documentElement.classList.add('overflow-hidden');
                                    document.body.classList.add('overflow-hidden');
                                },
                                close() {
                                    this.isOpen = false;
                                    document.documentElement.classList.remove('overflow-hidden');
                                    document.body.classList.remove('overflow-hidden');
                                },
                                next() {
                                    if (this.images.length < 2) return;
                                    this.activeIndex = (this.activeIndex + 1) % this.images.length;
                                },
                                prev() {
                                    if (this.images.length < 2) return;
                                    this.activeIndex = (this.activeIndex - 1 + this.images.length) % this.images.length;
                                }
                            }"
                            x-on:keydown.escape.window="if (isOpen) close()"
                            x-on:keydown.arrow-right.window="if (isOpen) next()"
                            x-on:keydown.arrow-left.window="if (isOpen) prev()"
                        >
                            <h2 class="font-display text-3xl font-black uppercase tracking-tight text-zinc-100">Galeria del servicio</h2>

                            <div class="mt-6 grid grid-cols-1 gap-4 sm:grid-cols-2 md:grid-cols-3">
                                @foreach ($post->galleryImages as $index => $image)
                                    <button
                                        type="button"
                                        class="block overflow-hidden rounded-xl border border-zinc-800 bg-zinc-950 transition-all duration-300 ease-in-out hover:-translate-y-1 hover:border-lime-500/50 hover:shadow-[0_0_18px_rgba(163,230,53,0.15)]"
                                        x-on:click="openAt({{ $index }})"
                                    >
                                        <img
                                            src="{{ asset('storage/' . $image->path) }}"
                                            alt="Anexo de {{ $post->title }}"
                                            class="h-64 w-full object-cover transition-transform duration-500 ease-in-out hover:scale-105"
                                        >
                                    </button>
                                @endforeach
                            </div>

                            <template x-teleport="body">
                                <div
                                    x-cloak
                                    x-show="isOpen"
                                    x-transition.opacity.duration.250ms
                                    class="fixed inset-0 z-[999] bg-black/95 backdrop-blur-sm"
                                    x-on:click.self="close()"
                                >
                                    <button
                                        type="button"
                                        class="absolute right-4 top-4 z-30 flex h-11 w-11 items-center justify-center border border-lime-500/40 bg-zinc-950/95 text-2xl leading-none text-zinc-100 transition-colors duration-300 hover:bg-lime-500 hover:text-zinc-950 sm:right-8 sm:top-8"
                                        aria-label="Cerrar modal"
                                        x-on:click="close()"
                                    >
                                        &times;
                                    </button>

                                    <div class="flex h-full w-full items-center justify-center p-4 sm:p-8 md:p-10">
                                        <figure class="relative flex h-full w-full max-w-6xl items-center justify-center" x-transition.scale.duration.250ms>
                                            <button
                                                type="button"
                                                class="absolute left-0 top-1/2 z-20 -translate-y-1/2 border border-lime-500/40 bg-zinc-950/95 px-3 py-2 text-zinc-100 transition-colors duration-300 hover:bg-lime-500 hover:text-zinc-950 sm:-left-3"
                                                aria-label="Imagen anterior"
                                                x-show="images.length > 1"
                                                x-on:click.stop="prev()"
                                            >
                                                <span class="flex items-center gap-2">
                                                    <span class="h-px w-7 bg-current"></span>
                                                    <span aria-hidden="true">&#8592;</span>
                                                </span>
                                            </button>

                                            <img
                                                x-bind:src="images[activeIndex]?.src"
                                                x-bind:alt="images[activeIndex]?.alt"
                                                class="mx-auto max-h-[86vh] w-auto max-w-[92vw] border border-lime-500/35 object-contain"
                                            >

                                            <button
                                                type="button"
                                                class="absolute right-0 top-1/2 z-20 -translate-y-1/2 border border-lime-500/40 bg-zinc-950/95 px-3 py-2 text-zinc-100 transition-colors duration-300 hover:bg-lime-500 hover:text-zinc-950 sm:-right-3"
                                                aria-label="Imagen siguiente"
                                                x-show="images.length > 1"
                                                x-on:click.stop="next()"
                                            >
                                                <span class="flex items-center gap-2">
                                                    <span aria-hidden="true">&#8594;</span>
                                                    <span class="h-px w-7 bg-current"></span>
                                                </span>
                                            </button>

                                            <figcaption class="absolute -bottom-7 left-1/2 -translate-x-1/2 text-center text-sm text-zinc-200" x-show="images.length > 1">
                                                <span x-text="activeIndex + 1"></span>
                                                /
                                                <span x-text="images.length"></span>
                                            </figcaption>
                                        </figure>
                                    </div>
                                </div>
                            </template>
                        </section>
                    @endif
                </article>
            </section>

            <section class="relative z-10 mx-auto mt-16 w-full max-w-7xl px-6 lg:px-8">
                <div class="flex flex-wrap items-end justify-between gap-4 border-t border-zinc-800 pt-10">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-[0.3em] text-lime-300">Siguiente lectura</p>
                        <h2 class="mt-2 font-display text-4xl font-black uppercase tracking-tight text-zinc-100">Mas publicaciones</h2>
                    </div>
                    <a href="{{ route('public.posts.search') }}" class="inline-flex items-center border border-lime-500/40 bg-zinc-900/70 px-5 py-2.5 text-xs font-semibold uppercase tracking-[0.16em] text-zinc-100 transition-all duration-300 hover:border-lime-400 hover:text-lime-300 hover:shadow-[0_0_20px_rgba(163,230,53,0.15)]">
                        Ver buscador
                    </a>
                </div>

                <div class="mt-8 grid grid-cols-1 gap-6 md:grid-cols-2 xl:grid-cols-3">
                    @forelse ($recentPosts as $recentPost)
                        @php
                            $previewImage = $recentPost->images->first();
                            $previewUrl = $previewImage ? asset('storage/' . $previewImage->path) : null;

                            if ($previewUrl === null && preg_match('/<img[^>]+src=["\']([^"\']+)["\']/i', (string) $recentPost->contenido, $matches) === 1) {
                                $previewUrl = $matches[1];
                            }

                            $previewUrl ??= 'https://dummyimage.com/1200x800/0a0a0a/84cc16.png&text=Sin+imagen';
                        @endphp
                        <article class="group overflow-hidden rounded-2xl border border-zinc-800 bg-zinc-900/60 backdrop-blur-md transition-all duration-300 hover:-translate-y-1 hover:border-lime-500/50 hover:shadow-[0_0_20px_rgba(163,230,53,0.15)]">
                            <a href="{{ route('public.posts.show', $recentPost) }}" class="block overflow-hidden border-b border-zinc-800" aria-label="Leer {{ $recentPost->title }}">
                                <img
                                    src="{{ $previewUrl }}"
                                    alt="Portada de {{ $recentPost->title }}"
                                    class="h-56 w-full object-cover transition-transform duration-500 group-hover:scale-105"
                                    loading="lazy"
                                >
                            </a>

                            <div class="space-y-4 p-6">
                                <p class="text-xs font-semibold uppercase tracking-[0.18em] text-lime-300">
                                    {{ $recentPost->created_at->format('d/m/Y') }}
                                </p>

                                <h3 class="font-display text-2xl font-black uppercase tracking-tight text-zinc-100">
                                    <a href="{{ route('public.posts.show', $recentPost) }}" class="transition-colors duration-300 hover:text-lime-300">
                                        {{ $recentPost->title }}
                                    </a>
                                </h3>

                                <p class="text-sm leading-relaxed text-zinc-400">
                                    {{ \Illuminate\Support\Str::limit(strip_tags((string) $recentPost->contenido), 120) }}
                                </p>
                            </div>
                        </article>
                    @empty
                        <div class="col-span-full rounded-2xl border border-zinc-800 bg-zinc-900/60 p-8 text-zinc-300">
                            No hay publicaciones recientes disponibles.
                        </div>
                    @endforelse
                </div>
            </section>
        </main>

        @include('partials.public.footer', [
            'socialLinks' => $socialLinks,
            'contactEmail' => $contactEmail,
            'contactPhone' => $contactPhone,
            'contactPhoneHref' => $contactPhoneHref,
            'isHome' => false,
        ])
    </body>
</html>
