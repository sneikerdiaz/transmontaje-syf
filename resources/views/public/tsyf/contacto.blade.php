<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link rel="icon" type="image/png" href="{{ $siteFaviconUrl ?? asset('logos/transmontaje.png') }}">
        <title>Contacto | TRANSMONTAJE SYF, S.L.</title>
        @include('partials.public.seo')
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@400;500;600;700&family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-brand-paper font-ui text-brand-ink antialiased" id="top" data-ptm-public>
        @include('partials.public.header', [
            'contactEmail' => $contactEmail,
            'contactPhone' => $contactPhone,
            'contactPhoneHref' => $contactPhoneHref,
            'isHome' => false,
        ])

        <main id="contenido" tabindex="-1" class="pb-20">
            <section class="relative overflow-hidden bg-brand-navy py-20">
                <div class="absolute inset-0 bg-brand-blue/20"></div>
                <div class="absolute inset-0 bg-obra-grid opacity-30"></div>
                <div class="relative z-10 mx-auto w-full max-w-7xl px-6 lg:px-8">
                    <p class="text-xs font-bold uppercase tracking-[0.3em] text-brand-accent">Contacto</p>
                    <h1 class="mt-3 font-display text-4xl font-bold uppercase tracking-tight text-white md:text-6xl">Contacta con nosotros</h1>
                    <p class="mt-4 max-w-3xl text-sm leading-relaxed text-brand-concrete-light md:text-base">
                        Atendemos a Administraciones, organismos y direcciones facultativas para licitaciones,
                        consultas técnicas y visitas a obra.
                    </p>
                </div>
            </section>

            <section class="mx-auto w-full max-w-7xl px-6 pt-10 lg:px-8" aria-label="Canales de atención">
                <div class="rounded-2xl border border-brand-stone bg-white p-6 shadow-panel">
                    <h2 class="font-display text-2xl font-bold uppercase text-brand-navy">¿En qué podemos ayudarte?</h2>
                    <p class="mt-2 text-sm text-brand-ink-soft">Elige el canal que prefieras. Atención comercial, obra pública, presupuestos y colaboraciones.</p>
                    <div class="mt-5">
                        @include('partials.public.contact-channels', ['contactChannelsLarge' => true])
                    </div>
                </div>
            </section>

            <section class="tmj-contact-layout mx-auto grid w-full max-w-7xl gap-10 px-6 py-16 lg:grid-cols-[1fr_0.9fr] lg:px-8">
                <div class="space-y-8">
                    <div class="space-y-6">
                        <h2 class="font-display text-3xl font-bold uppercase tracking-tight text-brand-navy">Datos institucionales</h2>
                        <ul class="space-y-5 text-sm">
                            <li class="flex items-start gap-4 rounded-2xl border border-brand-stone bg-white p-5 shadow-panel">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true" class="mt-0.5 h-6 w-6 shrink-0 text-brand-blue">
                                    <path d="M12 21C12 21 19 14.7 19 9.5C19 5.6 15.9 3 12 3C8.1 3 5 5.6 5 9.5C5 14.7 12 21 12 21Z" stroke-linecap="round" stroke-linejoin="round"/>
                                    <circle cx="12" cy="9.5" r="2.4" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                                <div>
                                    <p class="text-[0.62rem] font-bold uppercase tracking-[0.2em] text-brand-smoke">Domicilio social</p>
                                    <p class="mt-1 font-semibold text-brand-ink">{{ config('contact.address') }}</p>
                                </div>
                            </li>
                            @if ($contactEmail !== '')
                                <li class="flex items-start gap-4 rounded-2xl border border-brand-stone bg-white p-5 shadow-panel">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true" class="mt-0.5 h-6 w-6 shrink-0 text-brand-blue">
                                        <path d="M4 4H20C20.6 4 21 4.4 21 5V19C21 19.6 20.6 20 20 20H4C3.4 20 3 19.6 3 19V5C3 4.4 3.4 4 4 4Z M3 7L12 13L21 7" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                    <div>
                                        <p class="text-[0.62rem] font-bold uppercase tracking-[0.2em] text-brand-smoke">Correo electrónico</p>
                                        <a href="mailto:{{ $contactEmail }}" class="mt-1 font-semibold text-brand-ink transition-colors duration-300 hover:text-brand-blue">{{ $contactEmail }}</a>
                                    </div>
                                </li>
                            @endif
                            @if ($contactPhone !== '' && $contactPhoneHref !== '')
                                <li class="flex items-start gap-4 rounded-2xl border border-brand-stone bg-white p-5 shadow-panel">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true" class="mt-0.5 h-6 w-6 shrink-0 text-brand-blue">
                                        <path d="M4 4H9L11 9L8.5 10.5C9.9 13.2 10.8 14.1 13.5 15.5L15 13L20 15V20C20 20.6 19.6 21 19 21C10.2 20.7 3.3 13.8 3 5C3 4.4 3.4 4 4 4Z" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                    <div>
                                        <p class="text-[0.62rem] font-bold uppercase tracking-[0.2em] text-brand-smoke">Teléfono</p>
                                        <a href="tel:{{ $contactPhoneHref }}" class="mt-1 font-semibold text-brand-ink transition-colors duration-300 hover:text-brand-blue">{{ $contactPhone }}</a>
                                    </div>
                                </li>
                            @endif
                        </ul>
                    </div>

                    <div class="rounded-2xl border border-brand-stone bg-white p-6 shadow-panel">
                        <h3 class="font-display text-lg font-bold uppercase tracking-tight text-brand-navy">Horario</h3>
                        <p class="mt-2 text-sm leading-relaxed text-brand-ink-soft">Lunes a viernes, de 8:00 a 18:00. Fuera de horario, puede dejar su consulta por correo electrónico.</p>
                    </div>
                </div>

                <div class="space-y-6">
                    <div class="rounded-2xl border border-brand-stone bg-white p-8 shadow-panel">
                        <h2 class="font-display text-2xl font-bold uppercase tracking-tight text-brand-navy">Para Administraciones</h2>
                        <p class="mt-4 text-sm leading-relaxed text-brand-ink-soft">
                            Para consultas sobre licitaciones y contratación pública, envíenos su expediente o
                            referencia de la plataforma de contratación; nuestro departamento de estudios atenderá su consulta.
                        </p>
                        <div class="mt-6 space-y-3">
                            @if ($contactEmail !== '')
                                <a href="mailto:{{ $contactEmail }}?subject=Mesa+de+contrataci%C3%B3n+%7C+TRANSMONTAJE+SYF" class="flex w-full items-center justify-center rounded-md bg-brand-accent px-6 py-3 text-sm font-bold uppercase tracking-[0.16em] text-brand-navy shadow-glow transition-all duration-300 hover:brightness-110">
                                    Solicitar información de licitación
                                </a>
                            @endif
                            <a href="{{ route('tsyf.capacidad') }}" class="flex w-full items-center justify-center rounded-md border border-brand-blue/40 px-6 py-3 text-sm font-bold uppercase tracking-[0.16em] text-brand-blue transition-all duration-300 hover:bg-brand-blue hover:text-white">
                                Ver capacidad técnica
                            </a>
                        </div>
                    </div>

                    <div class="rounded-2xl border border-brand-stone bg-white p-8 shadow-panel">
                        <h2 class="font-display text-2xl font-bold uppercase tracking-tight text-brand-navy">Proveedores y colaboradores</h2>
                        <p class="mt-4 text-sm leading-relaxed text-brand-ink-soft">
                            Para participar como proveedor, subcontratista o empresa colaboradora, indíquenos su especialidad y disponibilidad. No envíe documentación personal por este formulario.
                        </p>
                        <div class="mt-6 space-y-3">
                            @if ($contactEmail !== '')
                                <a href="mailto:{{ $contactEmail }}?subject=Alta+de+proveedor+%7C+TRANSMONTAJE+SYF" class="flex w-full items-center justify-center rounded-md border border-brand-blue/40 px-6 py-3 text-sm font-bold uppercase tracking-[0.16em] text-brand-blue transition-all duration-300 hover:bg-brand-blue hover:text-white">
                                    Contactar como proveedor
                                </a>
                            @endif
                        </div>
                    </div>

                    <div class="rounded-2xl border border-brand-stone bg-white p-8 shadow-panel">
                        <h2 class="font-display text-2xl font-bold uppercase tracking-tight text-brand-navy">Solicitudes empresariales</h2>
                        <p class="mt-4 text-sm leading-relaxed text-brand-ink-soft">
                            Para propuestas comerciales, alianzas, inversión o cualquier otra solicitud empresarial,
                            escriba a nuestro departamento corporativo.
                        </p>
                        <div class="mt-6 space-y-3">
                            @if ($contactEmail !== '')
                                <a href="mailto:{{ $contactEmail }}?subject=Solicitud+empresarial+%7C+TRANSMONTAJE+SYF" class="flex w-full items-center justify-center rounded-md border border-brand-blue/40 px-6 py-3 text-sm font-bold uppercase tracking-[0.16em] text-brand-blue transition-all duration-300 hover:bg-brand-blue hover:text-white">
                                    Solicitud empresarial
                                </a>
                            @endif
                        </div>
                    </div>

                    <div class="rounded-2xl border border-brand-stone bg-white p-8 shadow-panel">
                        <h2 class="font-display text-2xl font-bold uppercase tracking-tight text-brand-navy">Cómo llegar</h2>
                        <p class="mt-4 text-sm leading-relaxed text-brand-ink-soft">
                            Para visitas y reuniones, confirme previamente la ubicación y la cita con Administración.
                        </p>
                    </div>
                </div>
            </section>

            {{-- FORMULARIO DE CONTACTO --}}
            <section id="consulta" class="mx-auto w-full max-w-7xl px-6 pb-16 lg:px-8">
                <div class="rounded-2xl border border-brand-stone bg-white p-8 shadow-panel">
                    @if (session('status'))
                        <div class="mb-6 rounded-xl border border-brand-green/40 bg-brand-green/10 px-4 py-3 text-sm font-semibold text-brand-green">{{ session('status') }}</div>
                    @endif
                    @if (session('contact_failed'))
                        <div role="alert" class="mb-6 rounded-xl border border-red-400 bg-red-50 px-4 py-3 text-sm text-red-800">{{ session('contact_failed') }}</div>
                    @endif

                    <h2 class="font-display text-2xl font-bold uppercase tracking-tight text-brand-navy">Formulario de contacto</h2>
                    <p class="mt-3 max-w-3xl text-sm leading-relaxed text-brand-ink-soft">
                        Indique la vía de contacto y su consulta; derivaremos su mensaje al departamento
                        correspondiente (licitaciones, proveedores, prensa o dirección).
                    </p>

                    @if ($contactFormEnabled)
                    <form method="POST" action="{{ route('tsyf.contacto.store') }}" class="mt-8 grid grid-cols-1 gap-5 sm:grid-cols-2">
                        @csrf
                                    <div class="hidden" aria-hidden="true">
                                        <label for="website">No rellenar este campo</label>
                                        <input id="website" type="text" name="website" tabindex="-1" autocomplete="off">
                                    </div>
                        <div>
                            <label for="name" class="text-xs font-bold uppercase tracking-wider text-brand-ink-soft">Nombre y apellidos *</label>
                            <input id="name" type="text" name="name" value="{{ old('name') }}" required class="mt-1 w-full rounded-lg border-brand-stone bg-brand-mist px-3 py-2 text-sm text-brand-ink focus:border-brand-blue focus:ring-brand-blue">
                            @error('name')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label for="email" class="text-xs font-bold uppercase tracking-wider text-brand-ink-soft">Email *</label>
                            <input id="email" type="email" name="email" value="{{ old('email') }}" required class="mt-1 w-full rounded-lg border-brand-stone bg-brand-mist px-3 py-2 text-sm text-brand-ink focus:border-brand-blue focus:ring-brand-blue">
                            @error('email')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label for="phone" class="text-xs font-bold uppercase tracking-wider text-brand-ink-soft">Teléfono</label>
                            <input id="phone" type="tel" name="phone" value="{{ old('phone') }}" placeholder="p.ej. 600 000 000" class="mt-1 w-full rounded-lg border-brand-stone bg-brand-mist px-3 py-2 text-sm text-brand-ink focus:border-brand-blue focus:ring-brand-blue">
                            @error('phone')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label for="entity" class="text-xs font-bold uppercase tracking-wider text-brand-ink-soft">Organismo / empresa</label>
                            <input id="entity" type="text" name="entity" value="{{ old('entity') }}" class="mt-1 w-full rounded-lg border-brand-stone bg-brand-mist px-3 py-2 text-sm text-brand-ink focus:border-brand-blue focus:ring-brand-blue">
                            @error('entity')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                        </div>
                        <div class="sm:col-span-2">
                            <label for="area" class="text-xs font-bold uppercase tracking-wider text-brand-ink-soft">Vía de contacto *</label>
                            <select id="area" name="area" required class="mt-1 w-full rounded-lg border-brand-stone bg-brand-mist px-3 py-2 text-sm text-brand-ink focus:border-brand-blue focus:ring-brand-blue">
                                <option value="">Seleccione una vía</option>
                                @foreach (['Administración / licitación', 'Dirección facultativa / técnico', 'Proveedor o subcontratista', 'Colaborador', 'Solicitud empresarial', 'Prensa', 'Otro'] as $option)
                                    <option value="{{ $option }}" @selected(old('area') === $option)>{{ $option }}</option>
                                @endforeach
                            </select>
                            @error('area')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                        </div>
                        <div class="sm:col-span-2">
                            <label for="message" class="text-xs font-bold uppercase tracking-wider text-brand-ink-soft">Consulta *</label>
                            <textarea id="message" name="message" rows="5" required class="mt-1 w-full rounded-lg border-brand-stone bg-brand-mist px-3 py-2 text-sm text-brand-ink focus:border-brand-blue focus:ring-brand-blue">{{ old('message') }}</textarea>
                            @error('message')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                        </div>
                        <div class="sm:col-span-2 rounded-lg border border-brand-stone bg-brand-paper p-4 text-sm text-brand-ink">
                            <p><strong>Responsable:</strong> TRANSMONTAJE.SYF, S.L. <strong>Finalidad:</strong> tramitar y responder su consulta. <strong>Base jurídica:</strong> medidas precontractuales cuando proceda o interés legítimo de atender consultas y comunicaciones profesionales. No se utilizarán estos datos para publicidad. Consulte la <a class="underline" href="{{ route('legal.privacy') }}">política de privacidad</a> y cómo ejercer sus derechos en <a class="underline" href="mailto:{{ $contactEmail }}">{{ $contactEmail }}</a>. No incluya información sensible ni documentos identificativos.</p>
                            <label class="mt-3 flex items-start gap-2"><input type="checkbox" name="privacy_read" value="1" required @checked(old('privacy_read'))><span>He leído la información de privacidad.</span></label>
                            @error('privacy_read')<p role="alert" class="text-red-700">{{ $message }}</p>@enderror
                        </div>
                        <div class="sm:col-span-2">
                            <button type="submit" class="inline-flex items-center rounded-md bg-brand-accent px-8 py-3.5 text-sm font-bold uppercase tracking-[0.16em] text-brand-navy shadow-glow transition-all duration-300 hover:brightness-110">Enviar consulta</button>
                        </div>
                    </form>
                    @else
                        <p class="mt-4 text-sm">El formulario se encuentra temporalmente en preparación. Puede escribirnos directamente a <a class="underline" href="mailto:{{ $contactEmail }}">{{ $contactEmail }}</a> o llamarnos al <a class="underline" href="tel:{{ $contactPhoneHref }}">{{ $contactPhone }}</a>.</p>
                    @endif
                </div>
            </section>
        </main>

        @include('partials.public.footer', [
            'contactEmail' => $contactEmail,
            'contactPhone' => $contactPhone,
            'contactPhoneHref' => $contactPhoneHref,
            'isHome' => false,
        ])
    </body>
</html>