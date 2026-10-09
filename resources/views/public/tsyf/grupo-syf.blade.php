<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link rel="icon" type="image/png" href="{{ $siteFaviconUrl ?? asset('logos/transmontaje.png') }}">
        <title>Grupo SYF | TRANSMONTAJE SYF, S.L.</title>
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@400;500;600;700&family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-brand-paper font-ui text-brand-ink antialiased" id="top" data-ptm-public>
        @include('partials.public.header', ['isHome' => false])

        <main class="pb-20">
            <section class="relative overflow-hidden bg-brand-navy py-20">
                <div class="absolute inset-0 bg-brand-blue/20"></div>
                <div class="absolute inset-0 bg-obra-radial opacity-60"></div>
                <div class="relative z-10 mx-auto w-full max-w-7xl px-6 lg:px-8">
                    <p class="text-xs font-bold uppercase tracking-[0.3em] text-brand-accent">Grupo SYF</p>
                    <h1 class="mt-3 font-display text-4xl font-bold uppercase tracking-tight text-white md:text-6xl">Ecosistema empresarial del grupo</h1>
                    <p class="mt-4 max-w-3xl text-sm leading-relaxed text-brand-concrete-light md:text-base">
                        TRANSMONTAJE SYF forma parte de un grupo empresarial que cubre la construcción, la gestión
                        patrimonial, los suministros técnicos, la fabricación de mobiliario y la gestión de proyectos.
                    </p>
                </div>
            </section>

            <section class="mx-auto w-full max-w-7xl px-6 py-16 lg:px-8">
                <div class="grid grid-cols-1 gap-6 md:grid-cols-2 xl:grid-cols-3">
                    @foreach ($group as $company)
                        <article class="flex flex-col rounded-2xl border border-brand-stone bg-white p-6 shadow-panel transition-all duration-300 hover:-translate-y-1 hover:border-brand-blue/50 hover:shadow-float">
                            <p class="text-[0.65rem] font-bold uppercase tracking-[0.2em] text-brand-accent">{{ $company['role'] }}</p>
                            @if (!empty($company['url']))
                                <h2 class="mt-3 font-display text-xl font-bold uppercase tracking-tight text-brand-navy">
                                    <a href="{{ $company['url'] }}" target="_blank" rel="noopener noreferrer" class="transition-colors duration-300 hover:text-brand-blue">{{ $company['name'] }}</a>
                                </h2>
                            @else
                                <h2 class="mt-3 font-display text-xl font-bold uppercase tracking-tight text-brand-navy">{{ $company['name'] }}</h2>
                            @endif
                            <p class="mt-3 flex-1 text-sm leading-relaxed text-brand-ink-soft">{{ $company['text'] }}</p>
                            @if (!empty($company['url']))
                                <a href="{{ $company['url'] }}" target="_blank" rel="noopener noreferrer" class="mt-5 inline-flex items-center gap-1 text-xs font-bold uppercase tracking-[0.14em] text-brand-blue transition-colors duration-300 hover:text-brand-accent">
                                    Sitio oficial <span aria-hidden="true">&rarr;</span>
                                </a>
                            @else
                                <span class="mt-5 inline-flex items-center gap-2 text-xs font-bold uppercase tracking-[0.14em] text-brand-smoke">
                                    Grupo SYF <span aria-hidden="true">&#9670;</span>
                                </span>
                            @endif
                        </article>
                    @endforeach
                </div>

                <div class="mt-10 rounded-2xl border border-brand-stone bg-white p-8 text-center shadow-panel">
                    <h2 class="font-display text-2xl font-bold uppercase text-brand-navy">La constructora del grupo</h2>
                    <p class="mx-auto mt-3 max-w-2xl text-sm leading-relaxed text-brand-ink-soft">
                        Dentro del grupo, TRANSMONTAJE SYF es la sociedad contratista: ejecuta la obra pública y la
                        obra privada no residencial con sus propios medios y desde sus propias oficinas técnicas.
                    </p>
                </div>
            </section>
        </main>

        @include('partials.public.footer', ['isHome' => false])
    </body>
</html>