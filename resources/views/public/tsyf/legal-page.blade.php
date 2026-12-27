<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link rel="icon" type="image/png" href="{{ $siteFaviconUrl ?? asset('logos/transmontaje.png') }}">
        <title>{{ $pageData['title'] }} | Transmontaje SYF</title>
        @include('partials.public.seo')
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@400;500;600;700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-brand-paper font-ui text-brand-ink antialiased" id="top" data-ptm-public>
        @include('partials.public.header', ['isHome' => false])

        @php
            $replacements = [
                '{company}' => e(config('legal.company.name')),
                '{brand}' => e(config('legal.company.brand')),
                '{address}' => e(config('legal.company.address')),
                '{email}' => e(config('legal.company.email')),
                '{phone}' => e(config('legal.company.phone')),
                '{phone_href}' => e(preg_replace('/[^0-9+]/', '', (string) config('legal.company.phone'))),
                '{tax_id}' => e(config('legal.company.tax_id')),
                '{registry}' => e(config('legal.company.registry')),
                '{job_board_retention}' => e(config('job_board.retention_days')),
                '{job_board_email}' => e(config('job_board.privacy_contact') ?: config('legal.company.email')),
                '{session_lifetime}' => e(config('session.lifetime')),
                '{jurisdiction}' => e(config('legal.company.jurisdiction')),
                '{last_updated}' => e(config('legal.last_updated')),
                '{session_cookie}' => e(config('session.cookie')),
                '{cookies_url}' => route('legal.cookies'),
            ];

            $render = fn (string $text): string => str_replace(
                array_keys($replacements),
                array_values($replacements),
                $text,
            );
        @endphp

        <main id="contenido" tabindex="-1" class="pb-20">
            <section class="relative overflow-hidden bg-brand-navy py-20">
                <div class="absolute inset-0 bg-brand-blue/20"></div>
                <div class="absolute inset-0 bg-obra-grid opacity-30"></div>
                <div class="absolute inset-0 bg-obra-diagonal opacity-30"></div>
                <div class="relative z-10 mx-auto w-full max-w-7xl px-6 lg:px-8">
                    <p class="text-xs font-bold uppercase tracking-[0.3em] text-brand-accent-soft">Legal</p>
                    <h1 class="mt-3 font-display text-4xl font-extrabold uppercase tracking-tight text-white md:text-6xl">{{ $pageData['title'] }}</h1>
                    <p class="mt-4 text-sm text-brand-smoke">Última actualización: {{ config('legal.last_updated') }}</p>
                </div>
            </section>

            <section class="mx-auto w-full max-w-4xl px-6 py-16 lg:px-8">
                <article class="rounded-3xl border border-brand-stone bg-white p-8 shadow-panel md:p-12">
                    <div class="prose prose-slate max-w-none">
                        @foreach ($pageData['sections'] as $section)
                            <h2>{{ $section['heading'] }}</h2>
                            @foreach ($section['body'] as $paragraph)
                                <p>{!! $render($paragraph) !!}</p>
                            @endforeach
                        @endforeach
                    </div>
                </article>
            </section>
        </main>

        @include('partials.public.footer', [
            'isHome' => false,
            'contactEmail' => $contactEmail,
            'contactPhone' => $contactPhone,
            'contactPhoneHref' => $contactPhoneHref,
        ])
    </body>
</html>
