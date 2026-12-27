@php
    $isHome = $isHome ?? false;
    $topHref = $isHome ? '#top' : route('home').'#top';

    // Auto-suficiencia: si la vista huésped no pasó los datos de contacto,
    // se leen del contenido del sitio (siempre que la tabla exista).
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

<footer class="tmj-footer">
    <div class="tmj-shell tmj-footer-grid">
        <section>
            <a class="tmj-footer-logo" href="{{ route('home') }}"><img src="{{ asset('logos/transmontaje.png') }}" alt="Transmontaje SYF" width="154" height="84"></a>
            <h2>Construimos para lo público.</h2>
            <p>Construcción, rehabilitación, urbanización y equipamientos. Coordinamos cada proyecto desde la planificación hasta la entrega.</p>
            <p>Pol. Industrial Les Fonts · 08227 Terrassa (Barcelona)</p>
            @if ($contactEmail !== '')<a href="mailto:{{ $contactEmail }}">{{ $contactEmail }}</a>@endif
            @if ($contactPhone !== '' && $contactPhoneHref !== '')<a href="tel:{{ $contactPhoneHref }}">{{ $contactPhone }}</a>@endif
        </section>
        <nav aria-label="Construcción">
            <h3>Construcción</h3>
            <a href="{{ route('tsyf.obra-publica') }}">Obra pública</a>
            <a href="{{ route('tsyf.obra-privada') }}">Obra privada</a>
            <a href="{{ route('tsyf.areas') }}">Áreas de actuación</a>
            <a href="{{ route('tsyf.proyectos') }}">Proyectos</a>
            <a href="{{ route('tsyf.capacidad') }}">Capacidad técnica</a>
        </nav>
        <nav aria-label="Empresa">
            <h3>Empresa</h3>
            <a href="{{ route('tsyf.empresa') }}">Quiénes somos</a>
            <a href="{{ route('tsyf.calidad') }}">Calidad y medio ambiente</a>
            <a href="{{ route('tsyf.notas-prensa') }}">Medios</a>
            <a href="{{ route('tsyf.trabajo') }}">Trabaja con nosotros</a>
            <a href="{{ route('tsyf.contacto') }}">Contacto</a>
            @auth
                <a href="{{ route('dashboard') }}">Panel privado</a>
            @else
                <a href="{{ route('login') }}">Acceso al panel</a>
            @endauth
        </nav>
    </div>
    <div class="tmj-shell tmj-footer-bottom">
        <span>© {{ now()->year }} TRANSMONTAJE SYF, S.L.</span>
        <div>
            <a href="{{ route('legal.notice') }}">Aviso legal</a>
            <a href="{{ route('legal.privacy') }}">Privacidad</a>
            <a href="{{ route('legal.cookies') }}">Cookies</a>
        </div>
        <a href="{{ $topHref }}">Volver arriba ↑</a>
    </div>
</footer>
