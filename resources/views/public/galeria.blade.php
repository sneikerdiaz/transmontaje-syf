<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link rel="icon" type="image/png" href="{{ $siteFaviconUrl ?? asset('logos/transmontaje.png') }}">

        <title>Galería | Urban Drive Garage SL</title>

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Rajdhani:wght@500;600;700&family=Sora:wght@400;500;600;700;800&display=swap" rel="stylesheet">

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-black font-ui text-zinc-200 antialiased" data-ptm-public>
        @php
            $socialLinks = $socialLinks ?? [];
            $queryValue = '';
            $isHome = false;
        @endphp

        @include('partials.public.header', [
            'socialLinks' => $socialLinks,
            'queryValue' => $queryValue,
            'isHome' => $isHome,
        ])

        <main class="overflow-hidden bg-black">
            <section class="relative isolate min-h-[50vh] overflow-hidden bg-cover bg-center bg-no-repeat" style="background-image: url('https://dummyimage.com/1920x800/0a0a0a/84cc16.png&text=Galería');">
                <div class="absolute inset-0 bg-black/60"></div>
                <div class="absolute inset-0 bg-gradient-to-t from-zinc-950 via-zinc-950/80 to-transparent"></div>

                <div class="relative z-10 mx-auto flex min-h-[50vh] w-full max-w-7xl items-center px-6 py-20 lg:px-8">
                    <div class="w-full max-w-4xl space-y-6 text-center">
                        <p class="text-xs font-semibold uppercase tracking-[0.34em] text-lime-400">Galería de imágenes</p>
                        <h1 class="font-display text-5xl font-black uppercase tracking-tight text-zinc-100 md:text-7xl">
                            Nuestros trabajos en detalle
                        </h1>
                        <p class="max-w-3xl mx-auto text-base leading-relaxed text-zinc-300 md:text-lg">
                            Una selección de fotografías de alta resolución que muestran la calidad y precisión de nuestro trabajo diario.
                        </p>
                    </div>
                </div>
            </section>

            <section class="relative overflow-hidden py-20">
                <div class="absolute inset-0 bg-zinc-950"></div>

                <div class="relative mx-auto w-full max-w-7xl px-6 lg:px-8">
                    <div class="max-w-3xl mb-12">
                        <p class="text-xs font-semibold uppercase tracking-[0.3em] text-lime-400">Galería completa</p>
                        <h2 class="mt-3 font-display text-4xl font-black uppercase tracking-tight text-zinc-100 md:text-5xl">
                            Fotografías de nuestros servicios
                        </h2>
                    </div>

                    @if ($images->isEmpty())
                        <div class="rounded-2xl border border-zinc-800 bg-zinc-900/60 p-12 text-center backdrop-blur-md">
                            <svg class="mx-auto h-16 w-16 text-brand-stone/50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                            <p class="mt-4 text-brand-ink-soft">No hay imágenes en la galería todavía.</p>
                        </div>
                    @else
                        <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4" id="galeria-grid">
                            @foreach ($images as $image)
                                <article class="group overflow-hidden rounded-2xl border border-zinc-800 bg-zinc-900/60 backdrop-blur-md transition-all duration-500 hover:-translate-y-2 hover:border-lime-500/50 hover:shadow-[0_0_30px_rgba(163,230,53,0.15)]">
                                    <a href="{{ asset('storage/' . $image->path) }}" class="block overflow-hidden aspect-[4/3]" aria-label="Ver imagen ampliada: {{ $image->original_name ?? 'Imagen de galería' }}" data-fancybox="galeria">
                                        <img
                                            src="{{ asset('storage/' . $image->path) }}"
                                            alt="{{ $image->original_name ?? 'Imagen de galería' }}"
                                            class="h-full w-full object-cover transition-transform duration-700 group-hover:scale-110"
                                            loading="lazy"
                                        >
                                    </a>
                                    <div class="p-4 border-t border-zinc-800">
                                        <p class="text-xs font-semibold uppercase tracking-[0.18em] text-lime-400">
                                            {{ $image->original_name ?? 'Imagen de galería' }}
                                        </p>
                                    </div>
                                </article>
                            @endforeach
                        </div>
                    @endif
                </div>
            </section>
        </main>

        @include('partials.public.footer', [
            'socialLinks' => $socialLinks,
            'contactEmail' => $contactEmail ?? '',
            'contactPhone' => $contactPhone ?? '',
            'contactPhoneHref' => $contactPhoneHref ?? '',
            'isHome' => false,
        ])

        @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                if (typeof Fancybox !== 'undefined') {
                    Fancybox.bind('[data-fancybox="galeria"]', {
                        infinite: true,
                        loop: true,
                        zoom: true,
                        panOnlyZoomed: true,
                    });
                }
            });
        </script>
        @endpush
    </body>
</html>