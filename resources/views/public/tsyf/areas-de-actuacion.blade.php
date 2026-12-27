<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link rel="icon" type="image/png" href="{{ $siteFaviconUrl ?? asset('logos/transmontaje.png') }}">
        <title>Áreas de Actuación | TRANSMONTAJE SYF, S.L.</title>
        @include('partials.public.seo')
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@400;500;600;700&family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-brand-paper font-ui text-brand-ink antialiased" id="top" data-ptm-public>
        @include('partials.public.header', ['isHome' => false])

        <main id="contenido" tabindex="-1" class="pb-20">
            <section class="relative overflow-hidden bg-brand-navy py-20">
                <div class="absolute inset-0 bg-brand-blue/20"></div>
                <div class="absolute inset-0 bg-obra-radial opacity-60"></div>
                <div class="relative z-10 mx-auto w-full max-w-7xl px-6 lg:px-8">
                    <p class="text-xs font-bold uppercase tracking-[0.3em] text-brand-accent">Áreas de actuación</p>
                    <h1 class="mt-3 font-display text-4xl font-bold uppercase tracking-tight text-white md:text-6xl">Capacidades de obra pública</h1>
                    <p class="mt-4 max-w-3xl text-sm leading-relaxed text-brand-concrete-light md:text-base">
                        Rehabilitación, obra civil, urbanización, accesibilidad y especialidades constructivas para
                        licitaciones de Administraciones, organismos públicos y direcciones facultativas.
                    </p>
                </div>
            </section>

            <section class="mx-auto w-full max-w-7xl px-6 py-16 lg:px-8">
                <div class="grid grid-cols-1 gap-6 md:grid-cols-2 xl:grid-cols-3">
                    @foreach ($areas as $area)
                        <article class="group overflow-hidden rounded-2xl border border-brand-stone bg-white p-6 shadow-panel transition-all duration-300 hover:-translate-y-1 hover:border-brand-blue/50 hover:shadow-float">
                            <div class="mb-4 inline-flex h-12 w-12 items-center justify-center rounded-xl bg-brand-blue/10 text-brand-blue">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true" class="h-6 w-6">
                                    @if ($area['icon'] === 'building')
                                        <path d="M3 21H21M6 21V5L12 3V21M18 21V9H12M6 21H12" stroke-linecap="round" stroke-linejoin="round"/>
                                    @elseif ($area['icon'] === 'urban')
                                        <path d="M3 21H21M5 21V10L12 5L19 10V21M9 21V15H15V21" stroke-linecap="round" stroke-linejoin="round"/>
                                    @elseif ($area['icon'] === 'cultural')
                                        <path d="M4 21V5C4 4.4 4.4 4 5 4H19C19.6 4 20 4.4 20 5V21M8 21V17H16V21M8 8H16M8 12H16" stroke-linecap="round" stroke-linejoin="round"/>
                                    @elseif ($area['icon'] === 'road')
                                        <path d="M3 21H21M5 21V10L12 5L19 10V21M8 21V15H16V21" stroke-linecap="round" stroke-linejoin="round"/>
                                    @elseif ($area['icon'] === 'access')
                                        <path d="M3 21H21M4 14H9V21M5 17H20M8 3L6 5M14 8H16V16M16 8L14 10M16 8L18 10" stroke-linecap="round" stroke-linejoin="round"/>
                                    @elseif ($area['icon'] === 'facade')
                                        <path d="M4 21V7H20V21M4 7L12 2L20 7M8 21V10H16V21" stroke-linecap="round" stroke-linejoin="round"/>
                                    @elseif ($area['icon'] === 'roof')
                                        <path d="M3 12L12 4L21 12M5 12V21H19V12M9 21V16H15V21" stroke-linecap="round" stroke-linejoin="round"/>
                                    @elseif ($area['icon'] === 'struct')
                                        <path d="M3 4H21M3 20H21M3 4V20M21 4V20M7 4V20M17 4V20M12 4V20" stroke-linecap="round" stroke-linejoin="round"/>
                                    @elseif ($area['icon'] === 'install')
                                        <path d="M12 3V21M3 12H21M6 6H18M6 18H18" stroke-linecap="round" stroke-linejoin="round"/>
                                    @elseif ($area['icon'] === 'pave')
                                        <path d="M3 9H21M3 15H21M8 9V15M16 9V15M6 9L4 21M20 3L18 9" stroke-linecap="round" stroke-linejoin="round"/>
                                    @elseif ($area['icon'] === 'plus')
                                        <circle cx="12" cy="12" r="9" stroke-linecap="round" stroke-linejoin="round"/><path d="M12 8V16M8 12H16" stroke-linecap="round" stroke-linejoin="round"/>
                                    @else
                                        <path d="M3 21H21M5 21V10L12 5L19 10V21M9 21V15H15V21" stroke-linecap="round" stroke-linejoin="round"/>
                                    @endif
                                </svg>
                            </div>
                            <h2 class="font-display text-xl font-bold uppercase tracking-tight text-brand-navy">{{ $area['title'] }}</h2>
                            <p class="mt-3 text-sm leading-relaxed text-brand-ink-soft">{{ $area['text'] }}</p>
                        </article>
                    @endforeach
                </div>

                <div class="mt-12 rounded-2xl border border-brand-stone bg-white p-8 text-center shadow-panel">
                    <h2 class="font-display text-2xl font-bold uppercase text-brand-navy">¿Licita una obra pública?</h2>
                    <p class="mx-auto mt-3 max-w-2xl text-sm leading-relaxed text-brand-ink-soft">
                        Consulte nuestros datos de clasificación y referencia en la Plataforma de Contratación del Sector Público,
                        o contacte con el departamento de licitaciones para recibir nuestra documentación de solvencia.
                    </p>
                    <div class="mt-6 flex flex-wrap items-center justify-center gap-4">
                        <a href="{{ route('tsyf.proyectos') }}" class="inline-flex items-center rounded-md bg-brand-accent px-7 py-3 text-sm font-bold uppercase tracking-[0.16em] text-brand-navy shadow-glow transition-all duration-300 hover:brightness-110">Ver proyectos</a>
                        <a href="{{ route('tsyf.contacto') }}" class="inline-flex items-center rounded-md border border-brand-blue/40 px-7 py-3 text-sm font-bold uppercase tracking-[0.16em] text-brand-blue transition-all duration-300 hover:bg-brand-blue hover:text-white">Contactar</a>
                    </div>
                </div>
            </section>
        </main>

        @include('partials.public.footer', ['isHome' => false])
    </body>
</html>