<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link rel="icon" type="image/png" href="{{ $siteFaviconUrl ?? asset('logos/transmontaje.png') }}">
        <title>{{ $post->title }} | Transmontaje SYF</title>
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@400;500;600;700&family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
        <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.8/dist/cdn.min.js"></script>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-brand-paper font-ui text-brand-ink antialiased" id="top" data-ptm-public>
        @php
            $contactEmail = trim((string) ($siteContent['contact_email'] ?? ''));
            $contactPhone = trim((string) ($siteContent['contact_phone'] ?? ''));
            $contactPhoneHref = $contactPhone !== '' ? preg_replace('/[^0-9+]/', '', $contactPhone) : '';
            $authorName = $post->user?->name ?? 'Usuario no disponible';
            $socialLinks = [
                'facebook' => ['label' => 'Facebook', 'url' => trim((string) ($siteContent['facebook_url'] ?? ''))],
                'twitter' => ['label' => 'Twitter', 'url' => trim((string) ($siteContent['twitter_url'] ?? ''))],
                'instagram' => ['label' => 'Instagram', 'url' => trim((string) ($siteContent['instagram_url'] ?? ''))],
                'youtube' => ['label' => 'YouTube', 'url' => trim((string) ($siteContent['youtube_url'] ?? ''))],
            ];
            $socialLinks = array_filter($socialLinks, fn (array $social) => $social['url'] !== '');
        @endphp
        @include('partials.public.header', ['socialLinks' => $socialLinks, 'queryValue' => '', 'isHome' => false])
        <main class="overflow-hidden bg-brand-paper pb-20">
            <section class="relative isolate overflow-hidden bg-brand-navy py-24 md:py-28">
                <div class="absolute inset-0 bg-brand-navy/85"></div><div class="absolute bottom-0 left-0 h-32 w-full bg-gradient-to-t from-brand-navy to-transparent"></div>
                <div class="relative z-10 mx-auto w-full max-w-7xl px-6 lg:px-8">
                    <a href="{{ route('home') }}#posts" class="inline-flex items-center rounded-md border border-brand-sky/50 bg-white/5 px-4 py-2 text-xs font-bold uppercase tracking-[0.16em] text-brand-sky transition-all duration-300 hover:bg-white/10">&#8592; Volver a inicio</a>
                    <div class="mt-8 max-w-4xl">
                        <p class="text-xs font-bold uppercase tracking-[0.3em] text-brand-sky">Publicación de la marca</p>
                        <h1 class="mt-4 font-display text-4xl font-bold uppercase leading-[1.02] tracking-tight text-white md:text-6xl">{{ $post->title }}</h1>
                        <p class="mt-6 text-sm text-brand-concrete-light">{{ $post->created_at->format('d/m/Y H:i') }} <span class="mx-2 text-brand-sky/70">|</span> Por {{ $authorName }}</p>
                    </div>
                </div>
            </section>
            <section class="relative z-10 mx-auto -mt-8 w-full max-w-5xl px-6 lg:px-8">
                <article class="rounded-xl border border-brand-stone bg-white p-8 shadow-panel md:p-12">
                    <div class="prose max-w-none text-brand-ink-soft prose-headings:font-display prose-headings:font-bold prose-headings:uppercase prose-headings:tracking-tight prose-headings:text-brand-navy prose-p:text-brand-ink-soft prose-strong:text-brand-navy prose-a:text-brand-accent prose-blockquote:border-brand-accent/50 prose-img:border-brand-sky/30">{!! $post->contenido !!}</div>
                    @if ($post->galleryImages->isNotEmpty())
                        @php
                            $galleryItems = $post->galleryImages->map(fn ($image) => ['src' => asset('storage/' . $image->path), 'alt' => 'Anexo de ' . $post->title])->values();
                        @endphp
                        <section class="mt-12 border-b border-brand-sky/25 pt-10" x-data="{ images: @js($galleryItems), activeIndex: 0, isOpen: false, openAt(index) { this.activeIndex = index; this.isOpen = true; document.documentElement.classList.add('overflow-hidden'); document.body.classList.add('overflow-hidden'); }, close() { this.isOpen = false; document.documentElement.classList.remove('overflow-hidden'); document.body.classList.remove('overflow-hidden'); }, next() { if (this.images.length < 2) return; this.activeIndex = (this.activeIndex + 1) % this.images.length; }, prev() { if (this.images.length < 2) return; this.activeIndex = (this.activeIndex - 1 + this.images.length) % this.images.length; } }" x-on:keydown.escape.window="if (isOpen) close()" x-on:keydown.arrow-right.window="if (isOpen) next()" x-on:keydown.arrow-left.window="if (isOpen) prev()">
                            <h2 class="font-display text-3xl font-bold uppercase tracking-tight text-brand-navy">Galería de imágenes</h2>
                            <div class="mt-6 grid grid-cols-1 gap-4 sm:grid-cols-2 md:grid-cols-3">
                                @foreach ($post->galleryImages as $index => $image)
                                    <button type="button" class="block overflow-hidden rounded-xl border border-brand-stone bg-brand-paper hover:border-brand-accent/50" x-on:click="openAt({{ $index }})">
                                        <img src="{{ asset('storage/' . $image->path) }}" alt="Anexo de {{ $post->title }}" class="h-64 w-full object-cover transition-transform duration-500 ease-in-out hover:scale-105">
                                    </button>
                                @endforeach
                            </div>
                            <template x-teleport="body">
                                <div x-cloak x-show="isOpen" x-transition.opacity.duration.250ms class="fixed inset-0 z-[999] bg-black/95 backdrop-blur-sm" x-on:click.self="close()">
                                    <button type="button" class="absolute right-4 top-4 z-30 flex h-11 w-11 items-center justify-center border border-brand-sky/40 bg-brand-navy/95 text-white hover:bg-brand-accent hover:text-brand-navy sm:right-8 sm:top-8" aria-label="Cerrar modal" x-on:click="close()">&times;</button>
                                    <div class="flex h-full w-full items-center justify-center p-4 sm:p-8 md:p-10">
                                        <figure class="relative flex h-full w-full max-w-6xl items-center justify-center" x-transition.scale.duration.250ms>
                                            <button type="button" class="absolute left-0 top-1/2 z-20 -translate-y-1/2 border border-brand-sky/40 bg-brand-navy/95 text-white hover:bg-brand-accent hover:text-brand-navy sm:-left-3" aria-label="Imagen anterior" x-show="images.length > 1" x-on:click.stop="prev()"><span class="flex items-center gap-2"><span class="h-px w-7 bg-current"></span><span aria-hidden="true">&#8592;</span></span></button>
                                            <img x-bind:src="images[activeIndex]?.src" x-bind:alt="images[activeIndex]?.alt" class="mx-auto max-h-[86vh] w-auto max-w-[92vw] border border-brand-accent/35 object-contain">
                                            <button type="button" class="absolute right-0 top-1/2 z-20 -translate-y-1/2 border border-brand-sky/40 bg-brand-navy/95 text-white hover:bg-brand-accent hover:text-brand-navy sm:-right-3" aria-label="Imagen siguiente" x-show="images.length > 1" x-on:click.stop="next()"><span class="flex items-center gap-2"><span aria-hidden="true">&#8594;</span><span class="h-px w-7 bg-current"></span></span></button>
                                            <figcaption class="absolute -bottom-7 left-1/2 -translate-x-1/2 text-center text-sm text-white" x-show="images.length > 1"><span x-text="activeIndex + 1"></span> / <span x-text="images.length"></span></figcaption>
                                        </figure>
                                    </div>
                                </div>
                            </template>
                        </section>
                    @endif
                </article>
            </section>
            <section class="relative z-10 mx-auto mt-16 w-full max-w-7xl px-6 lg:px-8">
                <div class="flex flex-wrap items-end justify-between gap-4 border-b border-brand-sky/25 pt-10">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-[0.3em] text-brand-blue">Seguir leyendo</p>
                        <h2 class="mt-2 font-display text-3xl font-bold uppercase tracking-tight text-brand-navy">Más publicaciones</h2>
                    </div>
                    <a href="{{ route('public.posts.search') }}" class="inline-flex items-center rounded-md border border-brand-accent/50 bg-white px-5 py-2.5 text-xs font-bold uppercase tracking-[0.16em] text-brand-accent transition-all duration-300 hover:bg-brand-accent hover:text-brand-navy">Ver buscador</a>
                </div>
                <div class="mt-8 grid grid-cols-1 gap-6 md:grid-cols-2 xl:grid-cols-3">
                    @forelse ($recentPosts as $recentPost)
                        @php
                            $previewImage = $recentPost->images->first();
                            $previewUrl = $previewImage ? asset('storage/' . $previewImage->path) : null;
                            if ($previewUrl === null && preg_match('/<img[^>]+src=["\']([^"\']+)["\']/i', (string) $recentPost->contenido, $matches) === 1) {
                                $previewUrl = $matches[1];
                            }
                            $previewUrl ??= 'https://dummyimage.com/1200x800/0b1d33/3f7f5f.png&text=Sin+imagen';
                        @endphp
                        <article class="group overflow-hidden rounded-2xl border border-brand-stone bg-white shadow-panel transition-all duration-300 hover:-translate-y-1 hover:border-brand-accent/50">
                            <a href="{{ route('public.posts.show', $recentPost) }}" class="block overflow-hidden border-b border-brand-stone" aria-label="Leer {{ $recentPost->title }}">
                                <img src="{{ $previewUrl }}" alt="Portada de {{ $recentPost->title }}" class="h-56 w-full object-cover transition-transform duration-500 group-hover:scale-105" loading="lazy">
                            </a>
                            <div class="space-y-4 p-6">
                                <p class="text-xs font-semibold uppercase tracking-[0.18em] text-brand-accent">{{ $recentPost->created_at->format('d/m/Y') }}</p>
                                <h3 class="font-display text-2xl font-bold uppercase tracking-tight text-brand-navy"><a href="{{ route('public.posts.show', $recentPost) }}" class="transition-colors duration-300 hover:text-brand-accent">{{ $recentPost->title }}</a></h3>
                                <p class="text-sm leading-relaxed text-brand-ink-soft">{{ \Illuminate\Support\Str::limit(strip_tags((string) $recentPost->contenido), 120) }}</p>
                            </div>
                        </article>
                    @empty
                        <div class="col-span-full rounded-2xl border border-brand-stone bg-white p-8 text-brand-ink-soft">No hay publicaciones recientes disponibles.</div>
                    @endforelse
                </div>
            </section>
        </main>
        @include('partials.public.footer', ['socialLinks' => $socialLinks, 'contactEmail' => $contactEmail, 'contactPhone' => $contactPhone, 'contactPhoneHref' => $contactPhoneHref, 'isHome' => false])
    </body>
</html>
