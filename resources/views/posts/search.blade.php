<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link rel="icon" type="image/png" href="{{ $siteFaviconUrl ?? asset('logos/transmontaje.png') }}">

        <title>Buscar publicaciones | URBAN DRIVE GARAGE SL</title>

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Rajdhani:wght@500;600;700&family=Sora:wght@400;500;600;700;800&display=swap" rel="stylesheet">

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-zinc-950 font-ui text-zinc-100 antialiased" id="top" data-ptm-public>
        @php
            $contactEmail = trim((string) ($siteContent['contact_email'] ?? ''));
            $contactPhone = trim((string) ($siteContent['contact_phone'] ?? ''));
            $contactPhoneHref = $contactPhone !== '' ? preg_replace('/[^0-9+]/', '', $contactPhone) : '';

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
            'queryValue' => $query,
            'isHome' => false,
        ])

        <main class="relative overflow-hidden bg-zinc-950 pb-20">
            <div class="pointer-events-none absolute inset-0 bg-[radial-gradient(circle_at_10%_10%,rgba(163,230,53,0.1),transparent_36%),radial-gradient(circle_at_90%_8%,rgba(132,204,22,0.08),transparent_32%)]"></div>

            <section class="relative isolate overflow-hidden py-16 md:py-20">
                <div class="absolute inset-0 bg-gradient-to-t from-zinc-950 via-zinc-950/80 to-transparent"></div>
                <div class="absolute inset-0 bg-[linear-gradient(135deg,rgba(163,230,53,0.08),transparent_45%)]"></div>
                <div class="absolute -bottom-24 left-[-6%] h-40 w-[112%] -skew-y-3 bg-zinc-950"></div>

                <div class="relative z-10 mx-auto w-full max-w-7xl px-6 lg:px-8">
                    <div class="flex flex-wrap items-center justify-between gap-4 border-b border-zinc-800 pb-6">
                        <a href="{{ route('home') }}" class="inline-flex items-center gap-3 text-zinc-100 transition-colors duration-300 hover:text-lime-300">
                            <img src="{{ $siteLogoUrl ?? asset('logos/transmontaje.png') }}" alt="Logo Urban Drive Garage" class="h-11 w-11 border border-lime-500/30 bg-zinc-900 p-1.5 object-contain shadow-[0_0_18px_rgba(163,230,53,0.15)]" onerror="this.onerror=null;this.src='{{ asset('logos/transmontaje.png') }}';">
                            <span class="font-display text-3xl font-black uppercase tracking-tight">Urban Drive Garage</span>
                        </a>

                        <a href="{{ route('home') }}#posts" class="inline-flex items-center border border-zinc-700 bg-zinc-900/70 px-4 py-2 text-xs font-semibold uppercase tracking-[0.16em] text-zinc-300 transition-all duration-300 hover:border-lime-500/50 hover:text-lime-300">
                            &#8592; Volver a inicio
                        </a>
                    </div>

                    <div class="mt-10 max-w-4xl">
                        <p class="text-xs font-semibold uppercase tracking-[0.3em] text-lime-300">Buscador de contenido tecnico</p>
                        <h1 class="mt-3 font-display text-5xl font-black uppercase tracking-tight text-zinc-100 md:text-6xl">
                            Encuentra guias, mantenimiento y novedades de automocion
                        </h1>
                    </div>

                    <form action="{{ route('public.posts.search') }}" method="get" class="mt-8">
                        <div class="flex w-full max-w-4xl flex-col gap-2 rounded-2xl border border-lime-500/30 bg-zinc-900/65 p-2 shadow-[0_0_20px_rgba(163,230,53,0.12)] sm:flex-row sm:items-center">
                            <input
                                type="search"
                                name="q"
                                value="{{ $query }}"
                                placeholder="Buscar por titulo, averia o concepto"
                                class="h-12 flex-1 rounded-xl border border-zinc-700 bg-zinc-950 px-4 text-sm text-zinc-100 placeholder:text-zinc-500 focus:border-lime-500/60 focus:ring-0"
                                autocomplete="off"
                                required
                            >
                            <button
                                type="submit"
                                class="inline-flex h-12 items-center justify-center rounded-xl border border-lime-500/40 bg-lime-500 px-8 text-sm font-semibold uppercase tracking-[0.16em] text-zinc-950 transition-all duration-300 hover:bg-lime-400 hover:shadow-[0_0_20px_rgba(163,230,53,0.2)]"
                            >
                                Buscar
                            </button>
                        </div>
                    </form>
                </div>
            </section>

            <section class="relative z-10 mx-auto mt-8 w-full max-w-7xl px-6 lg:px-8">
                @if ($query === '')
                    <div class="rounded-2xl border border-zinc-800 bg-zinc-900/60 p-8 text-zinc-300 backdrop-blur-md">
                        Ingresa una palabra para iniciar la busqueda.
                    </div>
                @elseif ($isAmbiguous || $isTooBroad)
                    <div class="rounded-2xl border border-lime-500/30 bg-zinc-900/65 p-8 text-zinc-200 shadow-[0_0_20px_rgba(163,230,53,0.12)] backdrop-blur-md">
                        <h2 class="font-display text-3xl font-black uppercase tracking-tight text-zinc-100">Tu busqueda es demasiado amplia</h2>
                        <p class="mt-2 text-sm leading-relaxed text-zinc-300">
                            Se encontraron {{ number_format($totalMatches) }} coincidencias para "{{ $query }}".
                            Usa un termino mas especifico para mostrar resultados utiles.
                        </p>
                    </div>
                @elseif ($posts && $posts->count() > 0)
                    <div class="mb-6 rounded-2xl border border-zinc-800 bg-zinc-900/60 px-5 py-3 text-sm text-zinc-300">
                        {{ number_format($totalMatches) }} resultado(s) para "{{ $query }}".
                    </div>

                    <div class="grid grid-cols-1 gap-8 md:grid-cols-2 xl:grid-cols-3">
                        @foreach ($posts as $post)
                            <article class="group overflow-hidden rounded-2xl border border-zinc-800 bg-zinc-900/60 backdrop-blur-md transition-all duration-300 ease-in-out hover:-translate-y-1 hover:border-lime-500/50 hover:shadow-[0_0_20px_rgba(163,230,53,0.15)]">
                                <a href="{{ route('public.posts.show', $post) }}" class="block overflow-hidden border-b border-zinc-800" aria-label="Leer {{ $post->title }}">
                                    <img
                                        src="{{ $post->search_cover_url }}"
                                        alt="Portada de {{ $post->title }}"
                                        class="h-56 w-full object-cover transition-transform duration-500 ease-in-out group-hover:scale-105"
                                        loading="lazy"
                                    >
                                </a>

                                <div class="space-y-4 p-6">
                                    <p class="text-xs font-semibold uppercase tracking-[0.2em] text-lime-300">
                                        {{ $post->created_at->format('d/m/Y') }}
                                    </p>

                                    <h2 class="font-display text-2xl font-black uppercase tracking-tight text-zinc-100">
                                        <a href="{{ route('public.posts.show', $post) }}" class="transition-colors duration-300 hover:text-lime-300">
                                            {{ $post->title }}
                                        </a>
                                    </h2>

                                    @if ($post->search_excerpt !== '')
                                        <p class="text-sm leading-relaxed text-zinc-400">{{ $post->search_excerpt }}</p>
                                    @endif

                                    <a
                                        href="{{ route('public.posts.show', $post) }}"
                                        class="inline-flex items-center gap-2 text-sm font-semibold uppercase tracking-[0.14em] text-zinc-200 transition-colors duration-300 group-hover:text-lime-300"
                                    >
                                        Leer articulo
                                        <span aria-hidden="true">&#8594;</span>
                                    </a>
                                </div>
                            </article>
                        @endforeach
                    </div>

                    <div class="mt-10 border-t border-zinc-800 pt-6">
                        {{ $posts->links() }}
                    </div>
                @else
                    <div class="rounded-2xl border border-zinc-800 bg-zinc-900/60 p-8 text-zinc-300">
                        No se encontraron publicaciones para "{{ $query }}".
                    </div>
                @endif
            </section>

            <section class="relative z-10 mx-auto mt-16 w-full max-w-7xl px-6 lg:px-8">
                <div class="flex flex-wrap items-end justify-between gap-4 border-t border-zinc-800 pt-10">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-[0.3em] text-lime-300">Exploracion adicional</p>
                        <h2 class="mt-2 font-display text-4xl font-black uppercase tracking-tight text-zinc-100">Ultimas publicaciones</h2>
                    </div>
                    <a href="{{ route('home') }}#posts" class="inline-flex items-center border border-lime-500/40 bg-zinc-900/70 px-5 py-2.5 text-xs font-semibold uppercase tracking-[0.16em] text-zinc-100 transition-all duration-300 hover:border-lime-400 hover:text-lime-300 hover:shadow-[0_0_20px_rgba(163,230,53,0.15)]">
                        Ver inicio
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
