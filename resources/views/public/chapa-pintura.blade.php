<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link rel="icon" type="image/png" href="{{ $siteFaviconUrl ?? asset('logos/transmontaje.png') }}">

        <title>Chapa y Pintura | Urban Drive Garage SL</title>

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Rajdhani:wght@500;600;700&family=Sora:wght@400;500;600;700;800&display=swap" rel="stylesheet">

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-black font-ui text-zinc-200 antialiased" data-ptm-public>
        @php
            $socialLinks = $socialLinks ?? [];
            $queryValue = '';
            $isHome = false;
            $heroImageUrl = (string) ($pageImages['hero'] ?? 'https://dummyimage.com/1920x1080/0a0a0a/84cc16.png&text=Chapa+y+Pintura');
        @endphp

        @include('partials.public.header', [
            'socialLinks' => $socialLinks,
            'queryValue' => $queryValue,
            'isHome' => $isHome,
        ])

        <main class="overflow-hidden bg-black">
            <section class="relative isolate min-h-[50vh] overflow-hidden bg-cover bg-center bg-no-repeat" style="background-image: url('{{ $heroImageUrl }}');">
                <div class="absolute inset-0 bg-black/60"></div>
                <div class="absolute inset-0 bg-gradient-to-t from-zinc-950 via-zinc-950/80 to-transparent"></div>

                <div class="relative z-10 mx-auto flex min-h-[50vh] w-full max-w-7xl items-center px-6 py-20 lg:px-8">
                    <div class="w-full max-w-4xl space-y-6 text-center">
                        <p class="text-xs font-semibold uppercase tracking-[0.34em] text-lime-400">Chapa y pintura</p>
                        <h1 class="font-display text-5xl font-black uppercase tracking-tight text-zinc-100 md:text-7xl">
                            Recupera la imagen de tu vehículo
                        </h1>
                        <p class="max-w-3xl mx-auto text-base leading-relaxed text-zinc-300 md:text-lg">
                            Trabajo de carrocería y acabados con precisión, color exacto y calidad de fábrica.
                        </p>
                    </div>
                </div>
            </section>

            <section class="relative overflow-hidden py-20">
                <div class="absolute inset-0 bg-zinc-950"></div>
                <div class="absolute inset-0 bg-[linear-gradient(115deg,rgba(163,230,53,0.08),transparent_45%)]"></div>

                <div class="relative mx-auto w-full max-w-7xl px-6 lg:px-8">
                    <div class="max-w-3xl mb-12">
                        <p class="text-xs font-semibold uppercase tracking-[0.3em] text-lime-400">Nuestros servicios</p>
                        <h2 class="mt-3 font-display text-4xl font-black uppercase tracking-tight text-zinc-100 md:text-5xl">
                            Carrocería y acabado
                        </h2>
                    </div>

                    <div class="grid grid-cols-1 gap-6 md:grid-cols-2 xl:grid-cols-3">
                        @foreach ($bodyAreas as $area)
                            <article class="overflow-hidden rounded-2xl border border-zinc-800 bg-zinc-900/60 p-8 backdrop-blur-md transition-all duration-300 hover:border-lime-500/50 hover:shadow-[0_0_20px_rgba(163,230,53,0.15)]">
                                <p class="text-xs font-semibold uppercase tracking-[0.24em] text-lime-400">{{ $area['category'] }}</p>
                                <h3 class="mt-3 text-2xl font-black uppercase tracking-tight text-zinc-100">{{ $area['title'] }}</h3>
                                <p class="mt-4 text-sm leading-relaxed text-zinc-300">{{ $area['description'] }}</p>
                            </article>
                        @endforeach
                    </div>
                </div>
            </section>

            <section class="relative overflow-hidden py-20">
                <div class="absolute inset-0 bg-zinc-950"></div>
                <div class="absolute inset-0 bg-[linear-gradient(115deg,rgba(163,230,53,0.08),transparent_45%)]"></div>

                <div class="relative mx-auto w-full max-w-7xl px-6 lg:px-8">
                    <div class="max-w-3xl mb-12 text-center">
                        <p class="text-xs font-semibold uppercase tracking-[0.3em] text-lime-400">Calidad garantizada</p>
                        <h2 class="mt-3 font-display text-4xl font-black uppercase tracking-tight text-zinc-100 md:text-5xl">
                            Por qué elegirnos
                        </h2>
                    </div>

                    <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-4">
                        @foreach ($bodyCommitments as $commitment)
                            <article class="rounded-2xl border border-zinc-800 bg-zinc-900/60 p-8 backdrop-blur-md transition-all duration-300 hover:border-lime-500/50 hover:shadow-[0_0_20px_rgba(163,230,53,0.15)]">
                                <p class="text-xs font-semibold uppercase tracking-[0.24em] text-lime-400">{{ $commitment['label'] }}</p>
                                <h3 class="mt-4 text-2xl font-black uppercase tracking-tight text-zinc-100">{{ $commitment['title'] }}</h3>
                                <p class="mt-4 text-sm leading-relaxed text-zinc-300">{{ $commitment['description'] }}</p>
                            </article>
                        @endforeach
                    </div>
                </div>
            </section>

            <section class="relative overflow-hidden py-20">
                <div class="absolute inset-0 bg-zinc-950"></div>
                <div class="absolute inset-0 bg-[linear-gradient(115deg,rgba(163,230,53,0.08),transparent_45%)]"></div>

                <div class="relative mx-auto w-full max-w-7xl px-6 lg:px-8">
                    <div class="max-w-3xl mb-12">
                        <p class="text-xs font-semibold uppercase tracking-[0.3em] text-lime-400">Galería de trabajos</p>
                        <h2 class="mt-3 font-display text-4xl font-black uppercase tracking-tight text-zinc-100 md:text-5xl">
                            Trabajos de chapa y pintura
                        </h2>
                    </div>

                    @if ($works->isEmpty())
                        <div class="rounded-2xl border border-zinc-800 bg-zinc-900/60 p-12 text-center backdrop-blur-md">
                            <p class="text-zinc-300">Aún no hay trabajos de chapa y pintura publicados.</p>
                        </div>
                    @else
                        <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
                            @foreach ($works as $work)
                                @php
                                    $cover = $work->images->first();
                                    $coverUrl = $cover ? asset('storage/' . $cover->path) : 'https://dummyimage.com/800x600/0a0a0a/84cc16.png&text=Sin+imagen';
                                @endphp
                                <article class="group flex flex-col overflow-hidden rounded-2xl border border-zinc-800 bg-zinc-900/60 backdrop-blur-md transition-all duration-500 hover:-translate-y-2 hover:border-lime-500/50 hover:shadow-[0_0_30px_rgba(163,230,53,0.15)]">
                                    <a href="{{ route('trabajos.show', $work) }}" class="block overflow-hidden aspect-[4/3]" aria-label="Ver trabajo: {{ $work->titulo }}">
                                        <img
                                            src="{{ $coverUrl }}"
                                            alt="{{ $work->titulo }}"
                                            class="h-full w-full object-cover transition-transform duration-700 group-hover:scale-110"
                                            loading="lazy"
                                        >
                                    </a>

                                    <div class="flex flex-1 flex-col p-6 border-t border-zinc-800">
                                        <h3 class="font-display text-xl font-bold uppercase tracking-tight text-zinc-100">
                                            {{ $work->titulo }}
                                        </h3>
                                        @if (trim((string) $work->descripcion) !== '')
                                            <p class="mt-2 text-sm leading-relaxed text-zinc-400">
                                                {{ \Illuminate\Support\Str::limit(strip_tags($work->descripcion), 110) }}
                                            </p>
                                        @endif
                                        <a href="{{ route('trabajos.show', $work) }}" class="mt-auto inline-flex items-center justify-center gap-2 rounded-full border border-lime-500/40 bg-lime-500/10 px-5 py-2.5 text-xs font-semibold uppercase tracking-[0.16em] text-lime-300 transition-all duration-300 hover:bg-lime-500/20 hover:text-lime-200 mt-5">
                                            Ver trabajo
                                        </a>
                                    </div>
                                </article>
                            @endforeach
                        </div>
                    @endif

                    @if ($works->hasPages())
                        <div class="mt-10">
                            {{ $works->links('vendor.pagination.dark') }}
                        </div>
                    @endif
                </div>
            </section>
        </main>

        @include('partials.public.footer', [
            'socialLinks' => $socialLinks,
            'contactEmail' => $contactEmail ?? '',
            'contactPhone' => $contactPhone ?? '',
            'contactPhoneHref' => $contactPhoneHref ?? '',
            'isHome' => false,
        ])
    </body>
</html>