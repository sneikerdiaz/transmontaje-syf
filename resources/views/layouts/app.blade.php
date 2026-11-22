<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <link rel="icon" type="image/png" href="{{ $siteFaviconUrl ?? asset('logos/transmontaje.png') }}">

        <title>Transmontaje SYF | Panel</title>

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Rajdhani:wght@500;600;700&family=Sora:wght@400;500;600;700;800&display=swap" rel="stylesheet">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-gradient-to-br from-brand-fog via-brand-porcelain to-brand-cloud font-ui text-brand-ink antialiased">
        <div class="relative min-h-screen overflow-x-clip">
            <div class="pointer-events-none absolute inset-0 -z-10 bg-gradient-to-b from-white via-slate-50 to-gray-100"></div>
            <livewire:layout.navigation />

            <!-- Page Heading -->
            @if (isset($header))
                <header class="sticky top-16 z-40 border-b border-brand-stone-deep/35 bg-white/85 backdrop-blur-md">
                    <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
                        <div class="syf-surface p-6">
                            {{ $header }}
                        </div>
                    </div>
                </header>
            @endif

            <!-- Page Content -->
            <main class="pb-16">
                {{ $slot }}
            </main>
        </div>

        @stack('scripts')
    </body>
</html>
