<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link rel="icon" type="image/png" href="{{ $siteFaviconUrl ?? asset('logos/transmontaje.png') }}">

        <title>{{ $vehicle->marca }} {{ $vehicle->modelo }} | Urban Drive Garage SL</title>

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

            $formatPrice = fn ($value) => number_format((float) $value, 0, ',', '.');
            $transmisionLabel = fn ($value) => match ($value) {
                'manual' => 'Manual',
                'automatica' => 'Automática',
                'cvt' => 'CVT',
                'automatizada' => 'Automatizada',
                default => ucfirst((string) $value),
            };
        @endphp

        @include('partials.public.header', [
            'socialLinks' => $socialLinks,
            'queryValue' => $queryValue,
            'isHome' => $isHome,
        ])

        <main class="overflow-hidden bg-black">
            <section class="relative overflow-hidden py-14">
                <div class="absolute inset-0 bg-zinc-950"></div>

                <div class="relative mx-auto w-full max-w-7xl px-6 lg:px-8">
                    <a href="{{ route('venta-vehiculos') }}" class="inline-flex items-center gap-2 text-xs font-semibold uppercase tracking-[0.16em] text-zinc-400 transition-colors hover:text-lime-300">
                        <span aria-hidden="true">&#8592;</span> Volver al catálogo
                    </a>

                    <div class="mt-8 flex flex-wrap items-end justify-between gap-4">
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-[0.3em] text-lime-400">{{ $vehicle->año }}</p>
                            <h1 class="mt-2 font-display text-4xl font-black uppercase tracking-tight text-zinc-100 md:text-6xl">
                                {{ $vehicle->marca }} {{ $vehicle->modelo }}
                            </h1>
                            <p class="mt-3 text-3xl font-black text-lime-400">{{ $formatPrice($vehicle->precio) }} €</p>
                        </div>
                    </div>
                </div>
            </section>

            <section class="relative overflow-hidden py-14">
                <div class="absolute inset-0 bg-zinc-950"></div>

                <div class="relative mx-auto w-full max-w-7xl px-6 lg:px-8">
                    @if ($vehicle->images->isNotEmpty())
                        <div class="grid grid-cols-2 gap-4 lg:grid-cols-3" id="vehicle-gallery">
                            @foreach ($vehicle->images as $image)
                                <a
                                    href="{{ asset('storage/' . $image->path) }}"
                                    class="{{ $loop->first ? 'col-span-2 lg:col-span-2 lg:row-span-2' : '' }} group block overflow-hidden rounded-2xl border border-zinc-800 bg-zinc-900/60"
                                    data-fancybox="vehicle"
                                >
                                    <img
                                        src="{{ asset('storage/' . $image->path) }}"
                                        alt="{{ $image->original_name ?? $vehicle->marca . ' ' . $vehicle->modelo }}"
                                        class="h-full w-full object-cover transition-transform duration-700 group-hover:scale-105"
                                        loading="lazy"
                                    >
                                </a>
                            @endforeach
                        </div>
                    @else
                        <div class="rounded-2xl border border-zinc-800 bg-zinc-900/60 p-16 text-center">
                            <p class="text-zinc-400">Este vehículo aún no tiene fotografías.</p>
                        </div>
                    @endif
                </div>
            </section>

            <section class="relative overflow-hidden py-14">
                <div class="absolute inset-0 bg-zinc-950"></div>
                <div class="absolute inset-0 bg-[linear-gradient(115deg,rgba(163,230,53,0.06),transparent_50%)]"></div>

                <div class="relative mx-auto grid w-full max-w-7xl gap-10 px-6 lg:grid-cols-[0.9fr_1.1fr] lg:px-8">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-[0.28em] text-lime-400">Ficha técnica</p>
                        <h2 class="mt-3 font-display text-3xl font-black uppercase tracking-tight text-zinc-100 md:text-4xl">Especificaciones</h2>

                        <dl class="mt-8 grid grid-cols-1 gap-3 sm:grid-cols-2">
                            @php
                                $specs = [
                                    'Marca' => $vehicle->marca,
                                    'Modelo' => $vehicle->modelo,
                                    'Año' => $vehicle->año,
                                    'Color' => $vehicle->color,
                                    'Transmisión' => $transmisionLabel($vehicle->transmision),
                                    'Motor' => $vehicle->motor,
                                ];
                            @endphp
                            @foreach ($specs as $label => $value)
                                <div class="flex items-center justify-between rounded-xl border border-zinc-800 bg-zinc-900/60 px-4 py-3 backdrop-blur-md">
                                    <dt class="text-xs font-semibold uppercase tracking-[0.16em] text-zinc-500">{{ $label }}</dt>
                                    <dd class="text-sm font-semibold text-zinc-100">{{ $value }}</dd>
                                </div>
                            @endforeach
                        </dl>
                    </div>

                    <div>
                        <p class="text-xs font-semibold uppercase tracking-[0.28em] text-lime-400">Detalles</p>
                        <h2 class="mt-3 font-display text-3xl font-black uppercase tracking-tight text-zinc-100 md:text-4xl">Descripción</h2>

                        <div class="mt-8 space-y-4 text-sm leading-relaxed text-zinc-300">
                            @if (trim((string) $vehicle->detalles) !== '')
                                @foreach (preg_split('/\R{2,}/', trim($vehicle->detalles)) ?: [] as $paragraph)
                                    @if (trim($paragraph) !== '')
                                        <p>{{ trim($paragraph) }}</p>
                                    @endif
                                @endforeach
                            @else
                                <p>Consulte disponibilidad y condiciones de este vehículo contactando con nuestro equipo.</p>
                            @endif
                        </div>

                        <div class="mt-8 rounded-2xl border border-lime-500/30 bg-lime-500/10 p-6">
                            <p class="text-sm font-semibold text-lime-300">¿Interesado en este vehículo?</p>
                            <p class="mt-1 text-sm text-zinc-300">
                                Contáctanos para más información, pruebas de conducción y condiciones de financiación.
                            </p>
                        </div>
                    </div>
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
                    Fancybox.bind('[data-fancybox="vehicle"]', {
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