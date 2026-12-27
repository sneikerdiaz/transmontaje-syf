@php
    $isHome = $isHome ?? false;
    $queryValue = $queryValue ?? '';

    // Auto-suficiencia: contacto corporativo leído del contenido del sitio.
    if (!isset($contactEmail, $contactPhone, $contactPhoneHref)) {
        $siteContentData = \App\Models\SiteContent::defaults();

        try {
            if (\Illuminate\Support\Facades\Schema::hasTable('site_contents')) {
                $row = \App\Models\SiteContent::query()->first();

                if ($row) {
                    $siteContentData = array_merge($siteContentData, $row->only(array_keys($siteContentData)));
                }
            }
        } catch (\Throwable $e) {
            // silencioso: fallback a defaults vacíos
        }

        $contactEmail = trim((string) ($siteContentData['contact_email'] ?? ''));
        $contactPhone = trim((string) ($siteContentData['contact_phone'] ?? ''));
        $contactPhoneHref = $contactPhone !== '' ? preg_replace('/[^0-9+]/', '', $contactPhone) : '';
    }
@endphp

@php
    $mainNav = [
        ['tsyf.empresa', 'Empresa'],
        ['tsyf.obra-publica', 'Obra pública'],
        ['tsyf.areas', 'Áreas de actuación'],
        ['tsyf.proyectos', 'Proyectos'],
        ['tsyf.notas-prensa', 'Medios'],
    ];
    $moreNav = [
        ['tsyf.capacidad', 'Capacidad técnica'],
        ['tsyf.calidad', 'Calidad y medio ambiente'],
        ['tsyf.obra-privada', 'Obra privada'],
        ['tsyf.trabajo', 'Trabaja con nosotros'],
    ];
@endphp
<header class="tmj-header" data-ptm-header>
    <a class="tmj-skip" href="#contenido">Saltar al contenido</a>
    <div class="tmj-shell tmj-header-inner">
        <a href="{{ route('home') }}" class="tmj-brand" aria-label="Transmontaje SYF · Inicio">
            <img src="{{ $siteLogoUrl ?? asset('logos/transmontaje.png') }}" alt="TRANSMONTAJE" width="154" height="84"
                onerror="this.onerror=null;this.src='{{ asset('logos/transmontaje.png') }}';">
        </a>
        <nav class="tmj-desktop-nav" aria-label="Navegación principal">
            @foreach ($mainNav as [$name, $label])
                <a href="{{ route($name) }}" @if(request()->routeIs($name) || ($name === 'tsyf.proyectos' && request()->routeIs('tsyf.proyecto'))) aria-current="page" @endif>{{ $label }}</a>
            @endforeach
            <details class="tmj-more">
                <summary>Más <span aria-hidden="true">＋</span></summary>
                <div>
                    @foreach ($moreNav as [$name, $label])
                        <a href="{{ route($name) }}">{{ $label }}</a>
                    @endforeach
                </div>
            </details>
        </nav>
        <div class="tmj-header-actions">
            <a class="tmj-header-contact" href="{{ route('tsyf.contacto') }}">Contacta con nosotros <span aria-hidden="true">↗</span></a>
            <button type="button" class="tmj-mobile-toggle" aria-label="Abrir menú" aria-expanded="false" aria-controls="tsyf-mobile-menu" data-ptm-nav-toggle>
                <span data-ptm-nav-icon-open aria-hidden="true">☰</span>
                <span data-ptm-nav-icon-close class="hidden" aria-hidden="true">×</span>
                <span>Menú</span>
            </button>
        </div>
    </div>
    <div id="tsyf-mobile-menu" class="tmj-mobile-menu" data-ptm-mobile-menu hidden>
        <nav class="tmj-shell" aria-label="Navegación móvil">
            <a href="{{ route('home') }}">Inicio</a>
            @foreach (array_merge($mainNav, $moreNav) as [$name, $label])
                <a href="{{ route($name) }}">{{ $label }}</a>
            @endforeach
            <a href="{{ route('tsyf.contacto') }}">Contacta con nosotros</a>
            @auth
                <a href="{{ route('dashboard') }}">Panel privado</a>
            @else
                <a href="{{ route('login') }}">Acceso al panel</a>
            @endauth
        </nav>
    </div>
</header>
