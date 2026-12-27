@php
    $indexable = \App\Services\PublicSeo::indexable(request());
    $routeName = request()->route()?->getName();
    $pageMeta = [
        'home' => ['Transmontaje SYF | Construimos para lo público', 'Constructora especializada en obra pública, rehabilitación, urbanización, accesibilidad y gestión de proyectos de construcción.'],
        'tsyf.empresa' => ['Empresa | Transmontaje SYF', 'Conoce la actividad de Transmontaje SYF, su enfoque de planificación, coordinación y ejecución de proyectos de obra pública.'],
        'tsyf.obra-publica' => ['Obra pública | Transmontaje SYF', 'Rehabilitación, obra civil, urbanización y equipamientos públicos. Conoce nuestras áreas de actuación y proyectos.'],
        'tsyf.areas' => ['Áreas de actuación | Transmontaje SYF', 'Rehabilitación, obra civil, urbanización, accesibilidad, cubiertas, instalaciones y actuaciones complementarias.'],
        'tsyf.proyectos' => ['Proyectos de construcción | Transmontaje SYF', 'Consulta las fichas de proyectos, sus ubicaciones, estado y galerías de obra.'],
        'tsyf.notas-prensa' => ['Medios y prensa | Transmontaje SYF', 'Publicaciones y noticias relacionadas con los proyectos de Transmontaje SYF, con referencias a sus fuentes.'],
        'tsyf.capacidad' => ['Capacidad técnica | Transmontaje SYF', 'Conoce el enfoque de coordinación técnica, planificación, medios de ejecución y seguimiento de los trabajos.'],
        'tsyf.calidad' => ['Calidad y medio ambiente | Transmontaje SYF', 'Control de calidad, seguridad en obra y atención al medio ambiente en los proyectos de construcción.'],
        'tsyf.obra-privada' => ['Obra privada | Transmontaje SYF', 'Información sobre los servicios de obra privada y montaje de Transmontaje SYF.'],
        'tsyf.trabajo' => ['Trabaja con nosotros | Transmontaje SYF', 'Información para profesionales, autónomos y empresas colaboradoras interesados en trabajar con Transmontaje SYF.'],
        'tsyf.contacto' => ['Contacto | Transmontaje SYF', 'Contacta con Transmontaje SYF para consultas relacionadas con nuestros servicios y proyectos.'],
    ];
    [$defaultTitle, $defaultDescription] = $pageMeta[$routeName] ?? ['Transmontaje SYF', config('seo.default_description')];
    $seoTitle = $seoTitle ?? (isset($pageData['title']) ? $pageData['title'].' | Transmontaje SYF' : $defaultTitle);
    $seoDescription = $description ?? ($pageData['description'] ?? $defaultDescription);
    $image = \App\Services\PublicSeo::ORIGIN.'/logos/transmontaje.png';
    if ($routeName === 'tsyf.proyecto' && isset($project)) {
        $seoTitle = $project->name.' | Transmontaje SYF';
        $seoDescription = \Illuminate\Support\Str::limit(trim(strip_tags((string) ($project->description ?: $project->scope_of_works ?: $project->name.' · '.$project->municipality))), 160);
        // Use the official logo unless the project has an explicit local cover;
        // never publish temporary media URLs or artificial placeholder images.
        if (str_starts_with((string) $project->cover_url, \App\Services\PublicSeo::ORIGIN.'/storage/')) {
            $image = $project->cover_url;
        }
    }
    $canonical = \App\Services\PublicSeo::canonical(request());
@endphp

@if ($seoDescription !== '')
    <meta name="description" content="{{ $seoDescription }}">
@endif

<meta name="robots" content="{{ $indexable ? 'index,follow' : 'noindex,nofollow' }}">
@if ($indexable)
    <link rel="canonical" href="{{ $canonical }}">
@endif

<meta property="og:type" content="website">
<meta property="og:site_name" content="Transmontaje SYF">
<meta property="og:locale" content="es_ES">
<meta property="og:title" content="{{ $seoTitle }}">
<meta property="og:description" content="{{ $seoDescription }}">
@if ($indexable)
    <meta property="og:url" content="{{ $canonical }}">
@endif
<meta property="og:image" content="{{ $image }}">

<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="{{ $seoTitle }}">
<meta name="twitter:description" content="{{ $seoDescription }}">
<meta name="twitter:image" content="{{ $image }}">

@if ($indexable && $routeName === 'home')
    @php
        $schema = [
            '@context' => 'https://schema.org',
            '@graph' => [
                [
                    '@type' => 'Organization',
                    '@id' => \App\Services\PublicSeo::ORIGIN.'/#organization',
                    'name' => 'Transmontaje SYF',
                    'legalName' => config('legal.company.name'),
                    'taxID' => config('legal.company.tax_id'),
                    'email' => config('legal.company.email'),
                    'telephone' => config('legal.company.phone'),
                    'address' => [
                        '@type' => 'PostalAddress',
                        'streetAddress' => 'Carrer Mossèn Josep Pons, 1, 2.º, oficina 14',
                        'addressLocality' => 'Terrassa',
                        'postalCode' => '08228',
                        'addressRegion' => 'Barcelona',
                        'addressCountry' => 'ES',
                    ],
                    'url' => \App\Services\PublicSeo::ORIGIN.'/',
                    'logo' => \App\Services\PublicSeo::ORIGIN.'/logos/transmontaje.png',
                ],
                [
                    '@type' => 'WebSite',
                    '@id' => \App\Services\PublicSeo::ORIGIN.'/#website',
                    'url' => \App\Services\PublicSeo::ORIGIN.'/',
                    'name' => 'Transmontaje SYF',
                    'inLanguage' => 'es',
                    'publisher' => ['@id' => \App\Services\PublicSeo::ORIGIN.'/#organization'],
                ],
            ],
        ];
    @endphp
    <script type="application/ld+json">{!! json_encode($schema, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}</script>
@endif
