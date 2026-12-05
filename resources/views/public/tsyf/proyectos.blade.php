<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link rel="icon" type="image/png" href="{{ $siteFaviconUrl ?? asset('logos/transmontaje.png') }}">
        <title>Proyectos | TRANSMONTAJE SYF, S.L.</title>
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
                <div class="absolute inset-0 bg-brand-green/25"></div>
                <div class="absolute inset-0 bg-obra-diagonal opacity-40"></div>
                <div class="relative z-10 mx-auto w-full max-w-7xl px-6 lg:px-8">
                    <p class="text-xs font-bold uppercase tracking-[0.3em] text-brand-accent">Proyectos</p>
                    <h1 class="mt-3 font-display text-4xl font-bold uppercase tracking-tight text-white md:text-6xl">Obra pública ejecutada</h1>
                    <p class="mt-4 max-w-3xl text-sm leading-relaxed text-brand-concrete-light md:text-base">
                        Una selección de obras finalizadas, en ejecución y adjudicadas en todos los ámbitos de la
                        contratación pública. Cada ficha incluye ficha técnica y galería del proceso y del resultado.
                    </p>
                </div>
            </section>

            <section class="mx-auto w-full max-w-7xl px-6 py-16 lg:px-8">
                <div class="grid grid-cols-1 gap-6 md:grid-cols-2 xl:grid-cols-3">
                    @forelse ($projects as $project)
                        <article class="group overflow-hidden rounded-2xl border border-brand-stone bg-white shadow-panel transition-all duration-300 hover:-translate-y-1 hover:shadow-float">
                            <a href="{{ route('tsyf.proyecto', $project) }}" class="block overflow-hidden border-b border-brand-stone" aria-label="Ficha de {{ $project->name }}">
                                <img src="{{ $project->cover_url }}" alt="{{ $project->name }}" class="h-52 w-full object-cover transition-transform duration-500 group-hover:scale-105" loading="lazy">
                            </a>
                            <div class="space-y-4 p-6">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="rounded-md bg-brand-blue/10 px-3 py-1 text-[0.62rem] font-bold uppercase tracking-[0.16em] text-brand-blue">{{ $project->type }}</span>
                                    <span class="rounded-md border border-brand-stone px-3 py-1 text-[0.62rem] font-bold uppercase tracking-[0.16em] text-brand-ink-soft">{{ $project->municipality }} ({{ $project->province }})</span>
                                    <span class="rounded-md bg-brand-green/10 px-3 py-1 text-[0.62rem] font-bold uppercase tracking-[0.16em] text-brand-green">{{ $project->status }}</span>
                                </div>
                                <h2 class="font-display text-xl font-bold uppercase tracking-tight text-brand-navy">
                                    <a href="{{ route('tsyf.proyecto', $project) }}" class="transition-colors duration-300 hover:text-brand-blue">{{ $project->name }}</a>
                                </h2>
                                <p class="text-sm leading-relaxed text-brand-ink-soft">
                                    {{ \Illuminate\Support\Str::limit($project->description ?? $project->scope_of_works, 120) }}
                                </p>
                                <dl class="grid grid-cols-2 gap-3 border-t border-brand-stone/70 pt-4 text-xs">
                                    <div>
                                        <dt class="font-bold uppercase tracking-wider text-brand-smoke">Contratante</dt>
                                        <dd class="mt-1 font-semibold text-brand-ink-soft">{{ \Illuminate\Support\Str::limit($project->contracting_administration, 28) }}</dd>
                                    </div>
                                    <div>
                                        <dt class="font-bold uppercase tracking-wider text-brand-smoke">Año</dt>
                                        <dd class="mt-1 font-semibold text-brand-ink-soft">{{ $project->year }}</dd>
                                    </div>
                                </dl>
                                <div class="flex flex-wrap items-center gap-3">
                                    <a href="{{ route('tsyf.proyecto', $project) }}" class="inline-flex items-center gap-2 text-sm font-bold uppercase tracking-[0.14em] text-brand-blue transition-colors duration-300 hover:text-brand-accent">Ver ficha <span aria-hidden="true">&#8594;</span></a>
                                    @if ($project->press_notes_count > 0)
                                        <span class="text-[0.65rem] font-semibold uppercase tracking-wider text-brand-smoke">{{ $project->press_notes_count }} nota(s) de prensa</span>
                                    @endif
                                </div>
                            </div>
                        </article>
                    @empty
                        <div class="col-span-full rounded-2xl border border-brand-stone bg-white p-8 text-brand-ink-soft shadow-panel">No hay proyectos publicados todavía.</div>
                    @endforelse
                </div>

                <div class="mt-12">
                    {{ $projects->links() }}
                </div>
            </section>
        </main>

        @include('partials.public.footer', ['isHome' => false])
    </body>
</html>