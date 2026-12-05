<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link rel="icon" type="image/png" href="{{ $siteFaviconUrl ?? asset('logos/transmontaje.png') }}">
        <title>Notas de Prensa | TRANSMONTAJE SYF, S.L.</title>
        @include('partials.public.seo')
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@400;500;600;700&family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-brand-paper font-ui text-brand-ink antialiased" id="top" data-ptm-public>
        @include('partials.public.header', ['isHome' => false])

        <main class="pb-20">
            <section class="relative overflow-hidden bg-brand-navy py-20">
                <div class="absolute inset-0 bg-brand-accent/15"></div>
                <div class="absolute inset-0 bg-obra-stripes opacity-50"></div>
                <div class="relative z-10 mx-auto w-full max-w-7xl px-6 lg:px-8">
                    <p class="text-xs font-bold uppercase tracking-[0.3em] text-brand-accent">Notas de prensa</p>
                    <h1 class="mt-3 font-display text-4xl font-bold uppercase tracking-tight text-white md:text-6xl">Nuestras obras en los medios</h1>
                    <p class="mt-4 max-w-3xl text-sm leading-relaxed text-brand-concrete-light md:text-base">
                        Noticias publicadas por diarios regionales y locales sobre nuestras obras de construcción de
                        escuelas, depuradoras, carreteras y hospitales. Cada nota enlaza al medio original o adjunta la
                        reseña en PDF, y permite acceder a la ficha técnica del proyecto en esta web.
                    </p>
                </div>
            </section>

            <section class="mx-auto w-full max-w-7xl px-6 py-16 lg:px-8">
                @forelse ($notes as $note)
                    <article class="mb-6 grid gap-6 rounded-2xl border border-brand-stone bg-white p-6 shadow-panel transition-all duration-300 hover:-translate-y-0.5 hover:shadow-float md:grid-cols-[1fr_auto] md:p-8">
                        <div class="space-y-3">
                            <p class="text-xs font-bold uppercase tracking-[0.18em] text-brand-accent">
                                {{ $note->media_name }}
                            </p>
                            <h2 class="font-display text-2xl font-bold uppercase tracking-tight text-brand-navy">
                                {{ $note->title }}
                            </h2>
                            @if ($note->summary)
                                <p class="max-w-3xl text-sm leading-relaxed text-brand-ink-soft">{{ $note->summary }}</p>
                            @endif
                            <p class="text-xs font-semibold uppercase tracking-wider text-brand-smoke">
                                {{ $note->published_at->format('d/m/Y') }}
                            </p>
                        </div>

                        <div class="flex flex-wrap items-start gap-3 md:flex-col md:items-end md:justify-center">
                            @if ($note->hasExternalUrl())
                                <a href="{{ $note->external_url }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center rounded-md bg-brand-blue px-5 py-2.5 text-xs font-bold uppercase tracking-[0.14em] text-white transition-all duration-300 hover:brightness-110">
                                    Ver noticia en el medio <span aria-hidden="true" class="ml-1">&#8599;</span>
                                </a>
                            @endif

                            @if ($note->hasDocument())
                                <a href="{{ $note->documentUrl() }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 rounded-md border border-brand-accent/50 bg-brand-accent-soft px-5 py-2.5 text-xs font-bold uppercase tracking-[0.14em] text-brand-accent transition-all duration-300 hover:bg-brand-accent-soft/70">
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                        <path d="M14 3H7a2 2 0 00-2 2v14a2 2 0 002 2h10a2 2 0 002-2V8l-5-5z" stroke-linecap="round" stroke-linejoin="round"/>
                                        <path d="M14 3v5h5M9 13h6M9 17h6" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                    Ver nota en PDF
                                    @if ($note->documentSizeForHumans())
                                        <span class="text-[0.6rem] font-semibold normal-case tracking-normal opacity-80">({{ $note->documentSizeForHumans() }})</span>
                                    @endif
                                </a>
                            @endif

                            @if ($note->project)
                                <a href="{{ route('tsyf.proyecto', $note->project) }}" class="inline-flex items-center gap-2 text-xs font-bold uppercase tracking-[0.14em] text-brand-blue transition-colors duration-300 hover:text-brand-accent">
                                    Ficha del proyecto <span aria-hidden="true">&#8594;</span>
                                </a>
                            @endif
                        </div>
                    </article>
                @empty
                    <div class="rounded-2xl border border-brand-stone bg-white p-8 text-brand-ink-soft shadow-panel">No hay notas de prensa publicadas todavía.</div>
                @endforelse
            </section>
        </main>

        @include('partials.public.footer', ['isHome' => false])
    </body>
</html>