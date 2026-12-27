<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link rel="icon" type="image/png" href="{{ $siteFaviconUrl ?? asset('logos/transmontaje.png') }}">
        <title>Trabaja con Nosotros | TRANSMONTAJE SYF, S.L.</title>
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
                <div class="absolute inset-0 bg-brand-green/25"></div>
                <div class="absolute inset-0 bg-obra-diagonal opacity-40"></div>
                <div class="relative z-10 mx-auto w-full max-w-7xl px-6 lg:px-8">
                    <p class="text-xs font-bold uppercase tracking-[0.3em] text-brand-accent">Trabaja con nosotros</p>
                    <h1 class="mt-3 font-display text-4xl font-bold uppercase tracking-tight text-white md:text-6xl">Únete a un equipo de obra pública</h1>
                    <p class="mt-4 max-w-3xl text-sm leading-relaxed text-brand-concrete-light md:text-base">
                        Buscamos perfiles técnicos y profesionales comprometidos con la obra pública, la seguridad
                        en el trabajo y la calidad en la ejecución.
                    </p>
                </div>
            </section>

            <section class="mx-auto w-full max-w-7xl px-6 py-16 lg:px-8">
                <div class="grid grid-cols-1 gap-6 md:grid-cols-2 xl:grid-cols-4">
                    @foreach ($positions as $position)
                        <article class="flex flex-col rounded-2xl border border-brand-stone bg-white p-6 shadow-panel transition-all duration-300 hover:-translate-y-1 hover:border-brand-blue/50 hover:shadow-float">
                            <div class="mb-4 inline-flex h-11 w-11 items-center justify-center rounded-xl bg-brand-blue/10 text-brand-blue">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true" class="h-5 w-5">
                                    <path d="M4 21V8L12 3L20 8V21M9 21V9H15V21M7 12H5M19 12H17" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </div>
                            <h2 class="font-display text-lg font-bold uppercase tracking-tight text-brand-navy">{{ $position['title'] }}</h2>
                            <p class="mt-3 flex-1 text-sm leading-relaxed text-brand-ink-soft">{{ $position['text'] }}</p>
                            <p class="mt-4 border-t border-brand-stone/70 pt-3 text-xs font-semibold uppercase tracking-[0.14em] text-brand-smoke">Ubicación: {{ $position['place'] }}</p>
                        </article>
                    @endforeach
                </div>

                <div class="mt-12 rounded-2xl border border-brand-stone bg-white p-8 shadow-panel">
                    <h2 class="font-display text-2xl font-bold uppercase tracking-tight text-brand-navy">¿Cómo enviar tu candidatura?</h2>
                    <p class="mt-4 max-w-3xl text-sm leading-relaxed text-brand-ink-soft">
                        Envíanos tu currículum con carta de presentación a nuestro departamento de recursos humanos.
                        Valoramos especialmente la experiencia en obra pública, la formación en PRL y la implicación
                        con los equipos de obra.
                    </p>
                    <div class="mt-6 flex flex-wrap items-center gap-4">
                        <a href="{{ route('tsyf.contacto') }}" class="inline-flex items-center rounded-md bg-brand-accent px-7 py-3 text-sm font-bold uppercase tracking-[0.16em] text-brand-navy shadow-glow transition-all duration-300 hover:brightness-110">Enviar candidatura</a>
                        <a href="{{ route('tsyf.empresa') }}" class="inline-flex items-center rounded-md border border-brand-blue/40 px-7 py-3 text-sm font-bold uppercase tracking-[0.16em] text-brand-blue transition-all duration-300 hover:bg-brand-blue hover:text-white">Sobre la empresa</a>
                    </div>
                </div>
            <div class="mt-12 rounded-2xl border border-brand-stone bg-white p-8 shadow-panel">
                    <h2 class="font-display text-2xl font-bold uppercase tracking-tight text-brand-navy">¿Quiere colaborar con nosotros?</h2>
                    <p class="mt-4 max-w-3xl text-sm leading-relaxed text-brand-ink-soft">
                        Proveedores, subcontratistas y empresas colaboradoras pueden remitir su documentación y
                        especialidades a nuestro departamento de compras. Valoramos la experiencia en obra pública
                        y los certificados de calidad.
                    </p>
                    <div class="mt-6 flex flex-wrap items-center gap-4">
                        <a href="{{ route('tsyf.contacto') }}" class="inline-flex items-center rounded-md bg-brand-blue px-7 py-3 text-sm font-bold uppercase tracking-[0.16em] text-white transition-all duration-300 hover:brightness-110">Alta como proveedor</a>
                    </div>
                </div>
                @include('public.tsyf.job-board')
            </section>
        </main>

        @include('partials.public.footer', ['isHome' => false])
    </body>
</html>