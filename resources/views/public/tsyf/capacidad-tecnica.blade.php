<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link rel="icon" type="image/png" href="{{ $siteFaviconUrl ?? asset('logos/transmontaje.png') }}">
        <title>Capacidad Técnica | TRANSMONTAJE SYF, S.L.</title>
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
                <div class="absolute inset-0 bg-brand-blue/20"></div>
                <div class="absolute inset-0 bg-obra-grid opacity-30"></div>
                <div class="relative z-10 mx-auto w-full max-w-7xl px-6 lg:px-8">
                    <p class="text-xs font-bold uppercase tracking-[0.3em] text-brand-accent">Capacidad técnica</p>
                    <h1 class="mt-3 font-display text-4xl font-bold uppercase tracking-tight text-white md:text-6xl">Medios propios y clasificación</h1>
                    <p class="mt-4 max-w-3xl text-sm leading-relaxed text-brand-concrete-light md:text-base">
                        Estructura organizativa, clasificación empresarial, maquinaria y personal propio para ejecutar
                        obra pública sin depender de la subcontratación generalizada.
                    </p>
                </div>
            </section>

            <section class="mx-auto w-full max-w-7xl px-6 py-16 lg:px-8">
                <div class="grid grid-cols-1 gap-6 md:grid-cols-2 xl:grid-cols-3">
                    @foreach ([
                        ['t' => 'Clasificación empresarial', 'd' => 'Grupos C (edificaciones) y G (obra civil), subgrupos y categorías exigibles en los principales pliegos de contratación.' ],
                        ['t' => 'Dirección técnica', 'd' => 'Jefes de obra, encargados e ingenieros con experiencia acreditada en edificación pública y obra civil.' ],
                        ['t' => 'Maquinaria propia', 'd' => 'Retroexcavadoras, grúas torre, camiones, dumper y pequeños medios auxiliares en propiedad y mantenidos.' ],
                        ['t' => 'Oficinas técnicas', 'd' => 'Departamento de estudios, planificación, mediciones y seguridad en obra con soporte BIM.' ],
                        ['t' => 'Laboratorio y control', 'd' => 'Acuerdos con laboratorios acreditados para ensayos de hormigones, suelos y materiales.' ],
                        ['t' => 'Subcontratación controlada', 'd' => 'Red de subcontratistas especializados dados de alta en el RETA y con certificados de calidad.' ],
                    ] as $item)
                        <article class="rounded-2xl border border-brand-stone bg-white p-6 shadow-panel transition-all duration-300 hover:-translate-y-1 hover:border-brand-blue/50 hover:shadow-float">
                            <h2 class="font-display text-xl font-bold uppercase tracking-tight text-brand-navy">{{ $item['t'] }}</h2>
                            <p class="mt-3 text-sm leading-relaxed text-brand-ink-soft">{{ $item['d'] }}</p>
                        </article>
                    @endforeach
                </div>

                <div class="mt-12 overflow-hidden rounded-2xl border border-brand-stone bg-white shadow-panel">
                    <div class="border-b border-brand-stone/70 bg-brand-porcelain px-8 py-6">
                        <h2 class="font-display text-2xl font-bold uppercase tracking-tight text-brand-navy">Medios humanos</h2>
                    </div>
                    <div class="grid grid-cols-1 gap-px bg-brand-stone/50 sm:grid-cols-2 lg:grid-cols-4">
                        @foreach ([
                            ['v' => '8', 'l' => 'Ingenieros y jefes de obra'],
                            ['v' => '25', 'l' => 'Oficiales y encargados'],
                            ['v' => '90', 'l' => 'Operarios de plantilla'],
                            ['v' => '30', 'l' => 'Equipos de maquinaria'],
                        ] as $stat)
                            <div class="bg-white px-8 py-6 text-center">
                                <p class="font-display text-4xl font-bold uppercase text-brand-blue">{{ $stat['v'] }}</p>
                                <p class="mt-2 text-xs font-semibold uppercase tracking-[0.16em] text-brand-ink-soft">{{ $stat['l'] }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>
            </section>
        </main>

        @include('partials.public.footer', ['isHome' => false])
    </body>
</html>