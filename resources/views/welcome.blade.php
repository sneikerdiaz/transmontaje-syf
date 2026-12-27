<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" type="image/png" href="{{ $siteFaviconUrl ?? asset('logos/transmontaje.png') }}">
    <title>Transmontaje SYF | Construcción y obra pública en Cataluña</title>
    @include('partials.public.seo', ['seoTitle' => 'Transmontaje SYF | Construcción y obra pública en Cataluña', 'description' => 'Constructora en Terrassa especializada en obra pública, rehabilitación, obra civil, urbanización y equipamientos. Conoce nuestros proyectos y capacidad técnica.'])
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body id="top" data-ptm-public class="tmj-public-home">
@php
    $contactEmail = trim((string) ($siteContent['contact_email'] ?? ''));
    $contactPhone = trim((string) ($siteContent['contact_phone'] ?? ''));
    $contactPhoneHref = $contactPhone !== '' ? preg_replace('/[^0-9+]/', '', $contactPhone) : '';
    $customHero = trim((string) ($pageImages['hero'] ?? ''));
    $heroProject = $projects->first(fn ($project) => $project->cover_url !== '' && !str_contains($project->cover_url, 'dummyimage.com'));
    $heroImage = $customHero !== '' && !str_contains($customHero, 'images.unsplash.com') ? $customHero : ($heroProject?->cover_url ?? '');
    $heroCaption = $customHero !== '' && !str_contains($customHero, 'images.unsplash.com') ? null : $heroProject;
    $services = [
        ['01', 'Obra civil e infraestructuras', 'Pavimentación, vialidad, urbanización y servicios que conectan el territorio.', 'tsyf.obra-publica'],
        ['02', 'Rehabilitación y edificación', 'Intervenciones en edificios existentes, cubiertas, fachadas e instalaciones.', 'tsyf.areas'],
        ['03', 'Equipamientos y espacios públicos', 'Espacios municipales, culturales, deportivos y entornos accesibles.', 'tsyf.areas'],
    ];
@endphp
@include('partials.public.header', ['contactEmail' => $contactEmail, 'contactPhone' => $contactPhone, 'contactPhoneHref' => $contactPhoneHref, 'isHome' => true])

<main id="contenido" tabindex="-1">
    <section class="tmj-hero">
        @if($heroImage !== '')
            <img class="tmj-hero-media" src="{{ $heroImage }}" alt="" fetchpriority="high" decoding="async">
        @endif
        <div class="tmj-hero-overlay"></div>
        <div class="tmj-shell tmj-hero-inner">
            <p class="tmj-eyebrow tmj-hero-eyebrow"><span></span> CONSTRUCCIÓN · OBRA PÚBLICA</p>
            <h1>Construimos<br>para <em>lo público.</em></h1>
            <p class="tmj-hero-copy">Transformamos infraestructuras y espacios para las personas. Desde Terrassa, ejecutamos proyectos con planificación, rigor técnico y compromiso con cada obra.</p>
            <div class="tmj-actions">
                <a class="tmj-button tmj-button-primary" href="{{ route('tsyf.proyectos') }}">Explorar proyectos <span aria-hidden="true">↗</span></a>
                <a class="tmj-button tmj-button-light" href="{{ route('tsyf.contacto') }}">Hablar con nosotros <span aria-hidden="true">→</span></a>
            </div>
            @if($heroCaption)
                <a class="tmj-hero-caption" href="{{ route('tsyf.proyecto', $heroCaption) }}"><span>Proyecto</span>{{ $heroCaption->name }} · {{ $heroCaption->municipality }} ↗</a>
            @endif
        </div>
        <a class="tmj-hero-scroll" href="#proyectos" aria-label="Ver proyectos">↓</a>
    </section>
    <div class="tmj-proof-strip">
        <div class="tmj-shell">
            <span>TRANSMONTAJE SYF, S.L.</span>
            <span>OBRA CIVIL <i></i> EDIFICACIÓN <i></i> URBANIZACIÓN</span>
            <span>TERRASSA · BARCELONA</span>
        </div>
    </div>

    <section class="tmj-section tmj-shell" id="proyectos">
        <div class="tmj-section-head">
            <div>
                <p class="tmj-eyebrow"><span></span> NUESTROS PROYECTOS</p>
                <h2>Obras que dejan huella.</h2>
                <p>Una selección de actuaciones en curso, adjudicadas y finalizadas. Consulta las fichas y las galerías reales de cada proyecto.</p>
            </div>
            <a class="tmj-text-link" href="{{ route('tsyf.proyectos') }}">Ver todos los proyectos <span aria-hidden="true">↗</span></a>
        </div>
        <div class="tmj-project-grid">
            @forelse($projects as $project)
                @include('partials.public.project-card', ['project' => $project])
            @empty
                <p class="tmj-empty">Nuestra selección de proyectos se está actualizando.</p>
            @endforelse
        </div>
    </section>
    <section class="tmj-dark-section">
        <div class="tmj-shell tmj-section">
            <div class="tmj-section-head">
                <div>
                    <p class="tmj-eyebrow"><span></span> QUÉ HACEMOS</p>
                    <h2>Capacidad técnica.<br>Soluciones integrales.</h2>
                </div>
                <a class="tmj-text-link" href="{{ route('tsyf.areas') }}">Todas las áreas <span aria-hidden="true">↗</span></a>
            </div>
            <div class="tmj-service-grid">
                @foreach($services as [$number, $title, $description, $route])
                <a class="tmj-service" href="{{ route($route) }}">
                    <span class="tmj-service-number">{{ $number }} /</span>
                    <div><h3>{{ $title }}</h3><p>{{ $description }}</p></div>
                    <span aria-hidden="true" class="tmj-service-arrow">↗</span>
                </a>
                @endforeach
            </div>
        </div>
    </section>
    <section class="tmj-shell tmj-section tmj-method">
        <div>
            <p class="tmj-eyebrow"><span></span> NUESTRA FORMA DE TRABAJAR</p>
            <h2>Del proyecto<br> a la realidad.</h2>
            <p>Gestionamos el proceso constructivo poniendo el foco en el detalle, la coordinación, la seguridad y la calidad de la ejecución.</p>
            <a class="tmj-text-link" href="{{ route('tsyf.empresa') }}">Conoce Transmontaje <span aria-hidden="true">↗</span></a>
        </div>
        <ol class="tmj-method-list">
            <li><span>01</span><div><h3>Planificación</h3><p>Estudio de documentación, mediciones, recursos y calendario.</p></div></li>
            <li><span>02</span><div><h3>Coordinación</h3><p>Organización de equipos, proveedores y dirección facultativa.</p></div></li>
            <li><span>03</span><div><h3>Ejecución y control</h3><p>Seguimiento de partidas, seguridad, calidad y avances de obra.</p></div></li>
            <li><span>04</span><div><h3>Entrega</h3><p>Revisión de los trabajos y documentación de cierre.</p></div></li>
        </ol>
    </section>
    <section class="tmj-media-section">
        <div class="tmj-shell tmj-section">
            <div class="tmj-section-head">
                <div><p class="tmj-eyebrow"><span></span> ACTUALIDAD</p><h2>Transmontaje en los medios.</h2><p>Noticias y referencias públicas vinculadas con nuestras obras.</p></div>
                <a class="tmj-text-link" href="{{ route('tsyf.notas-prensa') }}">Ver todas las publicaciones ↗</a>
            </div>
            <div class="tmj-media-grid">
                @forelse($pressNotes as $note)
                <article class="tmj-media-card">
                    <p>{{ $note->media_name }} @if($note->published_at) · {{ $note->published_at->format('d/m/Y') }} @endif</p>
                    <h3>{{ $note->title }}</h3>
                    @if($note->summary)<p class="tmj-media-summary">{{ \Illuminate\Support\Str::limit($note->summary, 145) }}</p>@endif
                    @if($note->hasExternalUrl())
                        <a class="tmj-text-link" href="{{ $note->external_url }}" target="_blank" rel="noopener noreferrer">Publicación original ↗</a>
                    @elseif($note->hasDocument())
                        <a class="tmj-text-link" href="{{ $note->documentUrl() }}" target="_blank" rel="noopener noreferrer">Ver documento ↗</a>
                    @elseif($note->project)
                        <a class="tmj-text-link" href="{{ route('tsyf.proyecto', $note->project) }}">Ver proyecto ↗</a>
                    @endif
                </article>
                @empty
                <p class="tmj-empty">Próximamente, nuevas publicaciones.</p>
                @endforelse
            </div>
        </div>
    </section>
    <section class="tmj-shell tmj-section">
        <div class="tmj-cta">
            <div><p class="tmj-eyebrow"><span></span> TRABAJA CON NOSOTROS</p><h2>Construyamos juntos.</h2><p>Profesionales, autónomos y empresas colaboradoras: conoce las oportunidades para formar parte de nuestros proyectos.</p></div>
            <a class="tmj-button tmj-button-primary" href="{{ route('tsyf.trabajo') }}">Trabaja con nosotros ↗</a>
        </div>
    </section>
</main>
@include('partials.public.footer', ['contactEmail' => $contactEmail, 'contactPhone' => $contactPhone, 'contactPhoneHref' => $contactPhoneHref, 'isHome' => true])
</body>
</html>
