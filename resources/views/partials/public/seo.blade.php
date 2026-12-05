@php
    $noindex = (bool) config('seo.noindex', true);
    $seoDescription = $description ?? ($pageData['description'] ?? config('seo.default_description'));
    $seoTitle = $seoTitle ?? null;
    $canonical = url()->current();
    $image = asset('logos/transmontaje.png');
@endphp

@if ($seoDescription !== '')
    <meta name="description" content="{{ $seoDescription }}">
@endif

<meta name="robots" content="{{ $noindex ? 'noindex,nofollow' : 'index,follow' }}">
<link rel="canonical" href="{{ $canonical }}">

<meta property="og:type" content="website">
<meta property="og:site_name" content="Transmontaje SYF">
<meta property="og:locale" content="es_ES">
@if ($seoTitle)
    <meta property="og:title" content="{{ $seoTitle }}">
@endif
<meta property="og:description" content="{{ $seoDescription }}">
<meta property="og:url" content="{{ $canonical }}">
<meta property="og:image" content="{{ $image }}">

<meta name="twitter:card" content="summary_large_image">
@if ($seoTitle)
    <meta name="twitter:title" content="{{ $seoTitle }}">
@endif
<meta name="twitter:description" content="{{ $seoDescription }}">
<meta name="twitter:image" content="{{ $image }}">
