<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link rel="icon" type="image/png" href="<?php echo e($siteFaviconUrl ?? asset('logo_solo.png')); ?>">
        <title>Contacto | TRANSMONTAJE SYF, S.L.</title>
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@400;500;600;700&family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
        <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
    </head>
    <body class="min-h-screen bg-brand-paper font-ui text-brand-ink antialiased" id="top" data-ptm-public>
        <?php
            $siteContentData = \App\Models\SiteContent::defaults();

            try {
                if (\Illuminate\Support\Facades\Schema::hasTable('site_contents')) {
                    $row = \App\Models\SiteContent::query()->first();
                    if ($row) {
                        $siteContentData = array_merge($siteContentData, $row->only(array_keys($siteContentData)));
                    }
                }
            } catch (\Throwable $e) {
                // silencioso
            }

            $contactEmail = trim((string) ($siteContentData['contact_email'] ?? ''));
            $contactPhone = trim((string) ($siteContentData['contact_phone'] ?? ''));
            $contactPhoneHref = $contactPhone !== '' ? preg_replace('/[^0-9+]/', '', $contactPhone) : '';
        ?>

        <?php echo $__env->make('partials.public.header', [
            'contactEmail' => $contactEmail,
            'contactPhone' => $contactPhone,
            'contactPhoneHref' => $contactPhoneHref,
            'isHome' => false,
        ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

        <main class="pb-20">
            <section class="relative overflow-hidden bg-brand-navy py-20">
                <div class="absolute inset-0 bg-brand-blue/20"></div>
                <div class="absolute inset-0 bg-obra-grid opacity-30"></div>
                <div class="relative z-10 mx-auto w-full max-w-7xl px-6 lg:px-8">
                    <p class="text-xs font-bold uppercase tracking-[0.3em] text-brand-accent">Contacto</p>
                    <h1 class="mt-3 font-display text-4xl font-bold uppercase tracking-tight text-white md:text-6xl">Contacte con nuestra constructora</h1>
                    <p class="mt-4 max-w-3xl text-sm leading-relaxed text-brand-concrete-light md:text-base">
                        Atendemos a Administraciones, organismos y direcciones facultativas para licitaciones,
                        consultas técnicas y visitas a obra.
                    </p>
                </div>
            </section>

            <section class="mx-auto grid w-full max-w-7xl gap-10 px-6 py-16 lg:grid-cols-[1fr_0.9fr] lg:px-8">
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
                                    <p class="text-[0.62rem] font-bold uppercase tracking-[0.2em] text-brand-smoke">Oficinas centrales</p>
                                    <p class="mt-1 font-semibold text-brand-ink">Pol. Industrial Les Fonts &middot; 08227 Terrassa (Barcelona)</p>
                                </div>
                            </li>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($contactEmail !== ''): ?>
                                <li class="flex items-start gap-4 rounded-2xl border border-brand-stone bg-white p-5 shadow-panel">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true" class="mt-0.5 h-6 w-6 shrink-0 text-brand-blue">
                                        <path d="M4 4H20C20.6 4 21 4.4 21 5V19C21 19.6 20.6 20 20 20H4C3.4 20 3 19.6 3 19V5C3 4.4 3.4 4 4 4Z M3 7L12 13L21 7" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                    <div>
                                        <p class="text-[0.62rem] font-bold uppercase tracking-[0.2em] text-brand-smoke">Correo electrónico</p>
                                        <a href="mailto:<?php echo e($contactEmail); ?>" class="mt-1 font-semibold text-brand-ink transition-colors duration-300 hover:text-brand-blue"><?php echo e($contactEmail); ?></a>
                                    </div>
                                </li>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($contactPhone !== '' && $contactPhoneHref !== ''): ?>
                                <li class="flex items-start gap-4 rounded-2xl border border-brand-stone bg-white p-5 shadow-panel">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true" class="mt-0.5 h-6 w-6 shrink-0 text-brand-blue">
                                        <path d="M4 4H9L11 9L8.5 10.5C9.9 13.2 10.8 14.1 13.5 15.5L15 13L20 15V20C20 20.6 19.6 21 19 21C10.2 20.7 3.3 13.8 3 5C3 4.4 3.4 4 4 4Z" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                    <div>
                                        <p class="text-[0.62rem] font-bold uppercase tracking-[0.2em] text-brand-smoke">Teléfono</p>
                                        <a href="tel:<?php echo e($contactPhoneHref); ?>" class="mt-1 font-semibold text-brand-ink transition-colors duration-300 hover:text-brand-blue"><?php echo e($contactPhone); ?></a>
                                    </div>
                                </li>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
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
                            referencia de la plataforma de contratación; nuestro departamento de estudios le
                            responderá en menos de 48 horas laborables.
                        </p>
                        <div class="mt-6 space-y-3">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($contactEmail !== ''): ?>
                                <a href="mailto:<?php echo e($contactEmail); ?>?subject=Mesa+de+contrataci%C3%B3n+%7C+TRANSMONTAJE+SYF" class="flex w-full items-center justify-center rounded-md bg-brand-accent px-6 py-3 text-sm font-bold uppercase tracking-[0.16em] text-brand-navy shadow-glow transition-all duration-300 hover:brightness-110">
                                    Solicitar información de licitación
                                </a>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            <a href="<?php echo e(route('tsyf.capacidad')); ?>" class="flex w-full items-center justify-center rounded-md border border-brand-blue/40 px-6 py-3 text-sm font-bold uppercase tracking-[0.16em] text-brand-blue transition-all duration-300 hover:bg-brand-blue hover:text-white">
                                Ver capacidad técnica
                            </a>
                        </div>
                    </div>

                    <div class="rounded-2xl border border-brand-stone bg-white p-8 shadow-panel">
                        <h2 class="font-display text-2xl font-bold uppercase tracking-tight text-brand-navy">Cómo llegar</h2>
                        <p class="mt-4 text-sm leading-relaxed text-brand-ink-soft">
                            Nuestras oficinas se encuentran en el polígono industrial Les Fonts, a 5 minutos de la
                            autopista C-58 y de la estación de FGC de Terrassa.
                        </p>
                    </div>
                </div>
            </section>
        </main>

        <?php echo $__env->make('partials.public.footer', [
            'contactEmail' => $contactEmail,
            'contactPhone' => $contactPhone,
            'contactPhoneHref' => $contactPhoneHref,
            'isHome' => false,
        ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    </body>
</html><?php /**PATH /var/www/html/resources/views/public/tsyf/contacto.blade.php ENDPATH**/ ?>