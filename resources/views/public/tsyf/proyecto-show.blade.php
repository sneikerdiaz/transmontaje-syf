<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link rel="icon" type="image/png" href="{{ $siteFaviconUrl ?? asset('logos/transmontaje.png') }}">
        <title>{{ $project->name }} | TRANSMONTAJE SYF, S.L.</title>
        @include('partials.public.seo')
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@400;500;600;700&family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-brand-paper font-ui text-brand-ink antialiased" id="top" data-ptm-public>
        @include('partials.public.header', ['isHome' => false])

        <main id="contenido" tabindex="-1" class="pb-20 tmj-detail">
            {{-- CABECERA --}}
            <section class="relative overflow-hidden bg-brand-navy py-16">
                <div class="absolute inset-0 bg-brand-blue/20"></div>
                <div class="absolute inset-0 bg-obra-grid opacity-30"></div>
                <div class="relative z-10 mx-auto w-full max-w-7xl px-6 lg:px-8">
                    <nav class="text-xs font-semibold uppercase tracking-[0.16em] text-brand-smoke" aria-label="Migas de pan">
                        <a href="{{ route('tsyf.proyectos') }}" class="transition-colors duration-300 hover:text-white">Proyectos</a>
                        <span class="mx-2 text-brand-slate">/</span>
                        <span class="text-brand-concrete-light">{{ $project->name }}</span>
                    </nav>
                    <div class="mt-6 flex flex-wrap items-center gap-3">
                        <span class="rounded-md bg-brand-blue/20 px-3 py-1 text-[0.65rem] font-bold uppercase tracking-[0.16em] text-brand-sky">{{ $project->type }}</span>
                        <span class="rounded-md bg-brand-green/20 px-3 py-1 text-[0.65rem] font-bold uppercase tracking-[0.16em] text-brand-green-soft">{{ $project->status }}</span>
                        <span class="rounded-md bg-white/10 px-3 py-1 text-[0.65rem] font-bold uppercase tracking-[0.16em] text-brand-concrete-light">{{ $project->municipality }} ({{ $project->province }})</span>
                    </div>
                    <h1 class="mt-4 font-display text-4xl font-bold uppercase tracking-tight text-white md:text-6xl">{{ $project->name }}</h1>
                </div>
            </section>

            <section class="mx-auto grid w-full max-w-7xl gap-10 px-6 py-16 lg:grid-cols-[1fr_0.55fr] lg:px-8">
                <div class="space-y-10">
                    {{-- IMAGEN PRINCIPAL --}}
                    <figure class="tmj-detail-cover overflow-hidden bg-white">
                        @if($project->cover_url !== '' && !str_contains($project->cover_url, 'dummyimage.com'))
                        <img src="{{ $project->cover_url }}" alt="Imagen principal de {{ $project->name }}" class="aspect-[16/9] w-full object-cover" fetchpriority="high">
                        @else
                            <div class="tmj-project-placeholder aspect-[16/9]">TMJ<br><small>IMAGEN NO PUBLICADA</small></div>
                        @endif
                    </figure>

                    {{-- ALCANCE DE TRABAJOS --}}
                    <section class="rounded-2xl border border-brand-stone bg-white p-8 shadow-panel">
                        <h2 class="font-display text-2xl font-bold uppercase tracking-tight text-brand-navy">Alcance de los trabajos</h2>
                        <p class="mt-4 text-sm leading-relaxed text-brand-ink-soft">{{ $project->scope_of_works }}</p>
                        @if ($project->description)
                            <p class="mt-4 border-t border-brand-stone/70 pt-4 text-sm leading-relaxed text-brand-ink-soft">{{ $project->description }}</p>
                        @endif
                    </section>

                    {{-- GALERÍA: PROCESO Y RESULTADO --}}
                    <section class="space-y-8">
                        <h2 class="font-display text-3xl font-bold uppercase tracking-tight text-brand-navy">Galería fotográfica</h2>

                        @php
                            $galleries = $project->galleriesForDisplay();
                        @endphp

                        @forelse ($galleries as $gallery)
                            @php
                                $isProceso = $gallery['key'] === 'proceso';
                                $labelClass = $isProceso ? 'text-brand-blue' : 'text-brand-green-soft';
                                $badgeClass = $isProceso ? 'bg-brand-blue/10 text-brand-blue' : 'bg-brand-green/10 text-brand-green';
                                $ringClass = $isProceso ? 'focus:ring-brand-blue' : 'focus:ring-brand-green';
                                $altLabel = $isProceso ? 'Proceso' : 'Resultado';
                            @endphp

                            <div class="rounded-2xl border border-brand-stone bg-white p-6 shadow-panel">
                                <div class="flex flex-wrap items-center justify-between gap-2">
                                    <p class="flex items-center gap-2 text-xs font-bold uppercase tracking-[0.24em] {{ $labelClass }}">
                                        <span class="inline-flex h-6 w-6 items-center justify-center rounded-md {{ $badgeClass }}">{{ $isProceso ? '①' : '②' }}</span>
                                        {{ $gallery['title'] }}
                                    </p>
                                    <span class="text-[0.65rem] font-semibold uppercase tracking-wider text-brand-smoke">{{ count($gallery['images']) }} imagen(es)</span>
                                </div>
                                <p class="mt-2 text-xs leading-relaxed text-brand-ink-soft">{{ $gallery['description'] }}</p>
                                <div class="mt-4 grid grid-cols-2 gap-4 md:grid-cols-3">
                                    @foreach ($gallery['images'] as $image)
                                        <button
                                            type="button"
                                            class="tmj-gallery-thumb group overflow-hidden border border-brand-stone focus:outline-none focus:ring-2 {{ $ringClass }}"
                                            data-ptm-gallery-open
                                            data-image-src="{{ $image }}"
                                            data-image-alt="{{ $altLabel }} de {{ $project->name }}"
                                            aria-label="Ampliar imagen de {{ strtolower($altLabel) }}"
                                        >
                                            <img src="{{ $image }}" alt="{{ $altLabel }} de la obra {{ $project->name }}" class="aspect-square w-full object-cover transition-transform duration-300 group-hover:scale-105" loading="lazy">
                                        </button>
                                    @endforeach
                                </div>
                            </div>
                        @empty
                            <p class="rounded-2xl border border-dashed border-brand-stone bg-white p-6 text-sm text-brand-ink-soft shadow-panel">
                                Este proyecto todavía no tiene fotografías publicadas.
                            </p>
                        @endforelse
                    </section>
                </div>

                <aside class="space-y-6">
                    {{-- FICHA TÉCNICA --}}
                    <section class="rounded-2xl border border-brand-stone bg-white p-8 shadow-panel">
                        <h2 class="flex items-center gap-2 font-display text-xl font-bold uppercase tracking-tight text-brand-navy">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true" class="h-5 w-5 text-brand-blue">
                                <path d="M3 21H21M5 21V7L12 3L19 7V21M9 21V15H15V21" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                            Ficha técnica
                        </h2>
                        <dl class="mt-6 space-y-5 text-sm">
                            <div>
                                <dt class="text-xs font-bold uppercase tracking-[0.16em] text-brand-smoke">Administración contratante</dt>
                                <dd class="mt-1 font-semibold leading-relaxed text-brand-ink">{{ $project->contracting_administration }}</dd>
                            </div>
                            <div>
                                <dt class="text-xs font-bold uppercase tracking-[0.16em] text-brand-smoke">Año</dt>
                                <dd class="mt-1 font-semibold text-brand-ink">{{ $project->year }}</dd>
                            </div>
                            @if ($project->contract_data)
                                <div>
                                    <dt class="text-xs font-bold uppercase tracking-[0.16em] text-brand-smoke">Datos del contrato</dt>
                                    <dd class="mt-1 font-semibold leading-relaxed text-brand-ink">{{ $project->contract_data }}</dd>
                                </div>
                            @endif
                            <div>
                                <dt class="text-xs font-bold uppercase tracking-[0.16em] text-brand-smoke">Municipio</dt>
                                <dd class="mt-1 font-semibold text-brand-ink">{{ $project->municipality }} ({{ $project->province }})</dd>
                            </div>
                            <div>
                                <dt class="text-xs font-bold uppercase tracking-[0.16em] text-brand-smoke">Estado</dt>
                                <dd class="mt-1">
                                    <span class="inline-flex rounded-md bg-brand-green/10 px-3 py-1 text-xs font-bold uppercase tracking-[0.14em] text-brand-green">{{ $project->status }}</span>
                                </dd>
                            </div>
                            <div>
                                <dt class="text-xs font-bold uppercase tracking-[0.16em] text-brand-smoke">Tipología</dt>
                                <dd class="mt-1 font-semibold text-brand-ink">{{ $project->type }} &middot; Obra pública</dd>
                            </div>
                        </dl>
                    </section>

                    {{-- NOTAS DE PRENSA RELACIONADAS (relación bidireccional) --}}
                    <section class="rounded-2xl border border-brand-stone bg-white p-8 shadow-panel">
                        <h2 class="font-display text-xl font-bold uppercase tracking-tight text-brand-navy">Notas de prensa</h2>
                        @forelse ($project->pressNotes as $note)
                            <article class="mt-5 border-t border-brand-stone/70 pt-5 first:mt-4 first:border-t-0 first:pt-0">
                                <p class="text-[0.65rem] font-bold uppercase tracking-[0.18em] text-brand-accent">{{ $note->media_name }} &middot; {{ $note->published_at->format('d/m/Y') }}</p>
                                <h3 class="mt-2 font-display text-base font-bold uppercase tracking-tight text-brand-navy">{{ $note->title }}</h3>
                                @if ($note->summary)
                                    <p class="mt-2 text-xs leading-relaxed text-brand-ink-soft">{{ \Illuminate\Support\Str::limit($note->summary, 140) }}</p>
                                @endif
                                @if ($note->hasExternalUrl())
                                    <a href="{{ $note->external_url }}" target="_blank" rel="noopener noreferrer" class="mt-3 inline-flex items-center rounded-md border border-brand-blue/40 bg-brand-blue/5 px-4 py-2 text-[0.68rem] font-bold uppercase tracking-[0.14em] text-brand-blue transition-all duration-300 hover:bg-brand-blue hover:text-white">
                                        Ver noticia en el medio <span aria-hidden="true" class="ml-1">&#8599;</span>
                                    </a>
                                @endif

                                @if ($note->hasDocument())
                                    <a href="{{ $note->documentUrl() }}" target="_blank" rel="noopener noreferrer" class="mt-2 inline-flex items-center gap-2 rounded-md border border-brand-accent/50 bg-brand-accent-soft px-4 py-2 text-[0.68rem] font-bold uppercase tracking-[0.14em] text-brand-accent transition-all duration-300 hover:bg-brand-accent-soft/70">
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
                            </article>
                        @empty
                            <p class="mt-4 text-sm leading-relaxed text-brand-ink-soft">Esta obra no tiene notas de prensa asociadas.</p>
                        @endforelse
                    </section>

                    <a href="{{ route('tsyf.proyectos') }}" class="inline-flex items-center gap-2 text-sm font-bold uppercase tracking-[0.14em] text-brand-blue transition-colors duration-300 hover:text-brand-accent">
                        &#8592; Volver a proyectos
                    </a>
                </aside>
            </section>
        </main>

        {{-- Modal de galería --}}
        <div class="fixed inset-0 z-[100] hidden items-center justify-center bg-brand-navy/90 p-6 backdrop-blur-sm" data-ptm-gallery-modal role="dialog" aria-modal="true" aria-label="Imagen ampliada del proyecto" hidden>
            <button type="button" class="absolute right-6 top-6 rounded-full border border-white/30 bg-white/10 p-3 text-white transition-colors duration-300 hover:bg-white/20" data-ptm-gallery-close aria-label="Cerrar imagen">
                <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" class="h-5 w-5">
                    <path d="M6 6L18 18M18 6L6 18" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                </svg>
            </button>
            <img data-ptm-gallery-image src="" alt="" class="max-h-[84vh] max-w-full rounded-xl border border-white/20 object-contain shadow-[0_24px_60px_rgba(0,0,0,0.5)]">
        </div>

        @include('partials.public.footer', ['isHome' => false])
    </body>
</html>