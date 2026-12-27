<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" type="image/png" href="{{ $siteFaviconUrl ?? asset('logos/transmontaje.png') }}">
    <title>Proyectos de obra pública | Transmontaje SYF</title>
    @include('partials.public.seo', ['seoTitle' => 'Proyectos de obra pública | Transmontaje SYF', 'description' => 'Proyectos de construcción, rehabilitación, urbanización y equipamientos de Transmontaje SYF. Fichas y galerías de las obras.'])
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body id="top" data-ptm-public>
@include('partials.public.header', ['isHome' => false])
<main id="contenido" tabindex="-1">
    <section class="tmj-page-hero">
        <div class="tmj-shell">
            <p class="tmj-eyebrow"><span></span> PORTFOLIO TRANSMONTAJE</p>
            <h1>Proyectos <em>reales.</em></h1>
            <p>Obras finalizadas, en ejecución y adjudicadas. Descubre las fichas técnicas y las imágenes de cada actuación.</p>
        </div>
    </section>
    <section class="tmj-shell tmj-section">
        <div class="tmj-section-head"><div><p class="tmj-eyebrow"><span></span> TODAS LAS OBRAS PUBLICADAS</p><h2>Construcción y territorio.</h2></div><p>{{ $projects->total() }} proyectos</p></div>
        <div class="tmj-project-grid">
            @forelse($projects as $project)
                @include('partials.public.project-card', ['project' => $project])
            @empty
                <p class="tmj-empty">No hay proyectos publicados todavía.</p>
            @endforelse
        </div>
        <div class="mt-12">{{ $projects->links() }}</div>
    </section>
</main>
@include('partials.public.footer', ['isHome' => false])
</body>
</html>
