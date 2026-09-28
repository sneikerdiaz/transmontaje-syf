<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link rel="icon" type="image/png" href="{{ $siteFaviconUrl ?? asset('logos/transmontaje.png') }}">
        <title>Buscar publicaciones | Transmontaje SYF</title>
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@400;500;600;700&family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-brand-paper font-ui text-brand-ink antialiased" id="top" data-ptm-public>
        @php
            $contactEmail = trim((string) ($siteContent['contact_email'] ?? ''));
            $contactPhone = trim((string) ($siteContent['contact_phone'] ?? ''));
            $contactPhoneHref = $contactPhone !== '' ? preg_replace('/[^0-9+]/', '', $contactPhone) : '';
            $socialLinks = [
                'facebook' => ['label' => 'Facebook', 'url' => trim((string) ($siteContent['facebook_url'] ?? ''))],
                'twitter' => ['label' => 'Twitter', 'url' => trim((string) ($siteContent['twitter_url'] ?? ''))],
                'instagram' => ['label' => 'Instagram', 'url' => trim((string) ($siteContent['instagram_url'] ?? ''))],
                'youtube' => ['label' => 'YouTube', 'url' => trim((string) ($siteContent['youtube_url'] ?? ''))],
            ];
            $socialLinks = array_filter($socialLinks, fn (array $social) => $social['url'] !== '');
        @endphp
        @include('partials.public.header', ['socialLinks' => $socialLinks, 'queryValue' => $query, 'isHome' => false])
        <main class="overflow-hidden bg-brand-paper pb-20">
            <section class="relative isolate overflow-hidden bg-brand-navy py-16 md:py-20">
                <div class="absolute inset-0 bg-brand-navy/85"></div><div class="absolute bottom-0 left-0 h-32 w-full bg-gradient-to-t from-brand-navy to-transparent"></div>
                <div class="relative z-10 mx-auto w-full max-w-7xl px-6 lg:px-8">
                    <div class="flex flex-wrap items-center justify-between gap-4 border-b border-brand-sky/25 pb-6">
                        <a href="{{ route('home') }}" class="inline-flex items-center gap-3 text-brand-sky transition-colors duration-300 hover:text-white">
                            <img src="{{ $siteLogoUrl ?? asset('logos/transmontaje.png') }}" alt="Logo Transmontaje SYF" class="h-11 w-11 rounded-lg border border-brand-sky/40 bg-white p-1.5 object-contain" onerror="this.onerror=null;this.src='{{ asset('logos/transmontaje.png') }}';">
                            <span class="font-display text-3xl font-bold uppercase tracking-tight text-white">Transmontaje SYF</span>
                        </a>
                        <a href="{{ route('home') }}#posts" class="inline-flex items-center rounded-md border border-brand-sky/50 bg-white/5 px-4 py-2 text-xs font-bold uppercase tracking-[0.16em] text-brand-sky transition-all duration-300 hover:bg-white/10">&#8592; Volver a inicio</a>
                    </div>
                    <div class="mt-10 max-w-4xl">
                        <p class="text-xs font-bold uppercase tracking-[0.3em] text-brand-sky">Buscar publicaciones</p>
                        <h1 class="mt-3 font-display text-4xl font-bold uppercase leading-[1.02] tracking-tight text-white md:text-6xl">Encuentra artículos, noticias y novedades</h1>
                    </div>
                    <form action="{{ route('public.posts.search') }}" method="get" class="mt-8">
                        <div class="flex w-full max-w-4xl flex-col gap-2 rounded-lg border border-brand-sky/30 bg-white p-2 sm:flex-row sm:items-center">
                            <input type="search" name="q" value="{{ $query }}" placeholder="Buscar por título o concepto" class="h-12 flex-1 rounded-md border border-brand-stone bg-white px-4 text-sm text-brand-ink placeholder:text-brand-ink-soft focus:border-brand-accent focus:ring-0" autocomplete="off" required>
                            <button type="submit" class="inline-flex h-12 items-center justify-center rounded-md bg-brand-accent px-8 text-sm font-bold uppercase tracking-[0.16em] text-brand-navy shadow-glow transition-all duration-300 hover:brightness-110">Buscar</button>
                        </div>
                    </form>
                </div>
            </section>
            <section class="relative z-10 mx-auto mt-8 w-full max-w-7xl px-6 lg:px-8">
                @if ($query === '')
                    <div class="rounded-2xl border border-brand-stone bg-white p-8 text-brand-ink-soft">Ingresa una palabra para iniciar la búsqueda.</div>
                @elseif ($isAmbiguous || $isTooBroad)
                    <div class="rounded-2xl border border-brand-accent/40 bg-brand-accent/10 p-8 text-brand-ink">
                        <h2 class="font-display text-3xl font-bold uppercase tracking-tight text-brand-navy">Tu búsqueda es demasiado amplia</h2>
                        <p class="mt-2 text-sm leading-relaxed text-brand-ink-soft">Se encontraron {{ number_format($totalMatches) }} coincidencias para "{{ $query }}". Usa un término más específico para mostrar resultados útiles.</p>
                    </div>
                @elseif ($posts && $posts->count() > 0)
                    <div class="mb-6 rounded-2xl border border-brand-stone bg-white px-5 py-3 text-sm text-brand-ink-soft">{{ number_format($totalMatches) }} resultado(s) para "{{ $query }}".</div>
                    <div class="grid grid-cols-1 gap-8 md:grid-cols-2 xl:grid-cols-3">
                        @foreach ($posts as $post)
                            <article class="rounded-2xl border border-brand-stone bg-white shadow-panel transition-all duration-300 hover:-translate-y-1 hover:border-brand-accent/50">
                                <a href="{{ route('public.posts.show', $post) }}" class="block overflow-hidden border-b border-brand-stone" aria-label="Leer {{ $post->title }}">
                                    <img src="{{ $post->search_cover_url }}" alt="Portada de {{ $post->title }}" class="h-56 w-full object-cover transition-transform duration-500 ease-in-out group-hover:scale-105" loading="lazy">
                                </a>
                                <div class="space-y-4 p-6">
                                    <p class="text-xs font-semibold uppercase tracking-[0.2em] text-brand-accent">{{ $post->created_at->format('d/m/Y') }}</p>
                                    <h2 class="font-display text-2xl font-bold uppercase tracking-tight text-brand-navy"><a href="{{ route('public.posts.show', $post) }}" class="transition-colors duration-300 hover:text-brand-accent">{{ $post->title }}</a></h2>
                                    @if ($post->search_excerpt !== '')
                                        <p class="text-sm leading-relaxed text-brand-ink-soft">{{ $post->search_excerpt }}</p>
                                    @endif
                                    <a href="{{ route('public.posts.show', $post) }}" class="inline-flex items-center gap-2 text-sm font-semibold uppercase tracking-[0.14em] text-brand-navy hover:text-brand-accent">Leer artículo <span aria-hidden="true">&#8594;</span></a>
                                </div>
                            </article>
                        @endforeach
                    </div>
                    <div class="mt-10 border-b border-brand-sky/25 pt-6">{{ $posts->links() }}</div>
                @else
                    <div class="rounded-2xl border border-brand-stone bg-white p-8 text-brand-ink-soft">No se encontraron publicaciones para "{{ $query }}".</div>
                @endif
            </section>
            <section class="relative z-10 mx-auto mt-16 w-full max-w-7xl px-6 lg:px-8">
                <div class="flex flex-wrap items-end justify-between gap-4 border-b border-brand-sky/25 pt-10">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-[0.3em] text-brand-blue">Más contenido</p>
                        <h2 class="mt-2 font-display text-3xl font-bold uppercase tracking-tight text-brand-navy">Últimas publicaciones</h2>
                    </div>
                    <a href="{{ route('home') }}#posts" class="inline-flex items-center rounded-md border border-brand-accent/50 bg-white px-5 py-2.5 text-xs font-bold uppercase tracking-[0.16em] text-brand-accent transition-all duration-300 hover:bg-brand-accent hover:text-brand-navy">Ver inicio</a>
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
