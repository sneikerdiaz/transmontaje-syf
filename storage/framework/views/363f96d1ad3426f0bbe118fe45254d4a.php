<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link rel="icon" type="image/png" href="<?php echo e($siteFaviconUrl ?? asset('logo_solo.png')); ?>">
        <title>Calidad y Medio Ambiente | TRANSMONTAJE SYF, S.L.</title>
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@400;500;600;700&family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
        <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
    </head>
    <body class="min-h-screen bg-brand-paper font-ui text-brand-ink antialiased" id="top" data-ptm-public>
        <?php echo $__env->make('partials.public.header', ['isHome' => false], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

        <main class="pb-20">
            <section class="relative overflow-hidden bg-brand-navy py-20">
                <div class="absolute inset-0 bg-brand-green/25"></div>
                <div class="absolute inset-0 bg-obra-diagonal opacity-40"></div>
                <div class="relative z-10 mx-auto w-full max-w-7xl px-6 lg:px-8">
                    <p class="text-xs font-bold uppercase tracking-[0.3em] text-brand-accent">Calidad y medio ambiente</p>
                    <h1 class="mt-3 font-display text-4xl font-bold uppercase tracking-tight text-white md:text-6xl">Gestión auditada y sostenibilidad</h1>
                    <p class="mt-4 max-w-3xl text-sm leading-relaxed text-brand-concrete-light md:text-base">
                        Sistemas de gestión certificados, control de calidad en obra y gestión ambiental integrada
                        para cumplir los estándares exigidos por los pliegos públicos.
                    </p>
                </div>
            </section>

            <section class="mx-auto w-full max-w-7xl px-6 py-16 lg:px-8">
                <div class="grid grid-cols-1 gap-6 md:grid-cols-3">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = [
                        ['n' => 'ISO 9001', 't' => 'Sistema de calidad', 'd' => 'Control documental, inspecciones, ensayos y no conformidades gestionadas con trazabilidad en cada obra.'],
                        ['n' => 'ISO 14001', 't' => 'Gestión ambiental', 'd' => 'Reducción de residuos, gestión de vertidos, protección de fauna y flora y planes de seguimiento ambiental.'],
                        ['n' => 'ISO 45001', 't' => 'Seguridad y salud', 'd' => 'Coordinación de seguridad, evaluación de riesgos y formación continua del personal de obra.'],
                    ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cert): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <article class="rounded-2xl border border-brand-stone bg-white p-8 text-center shadow-panel transition-all duration-300 hover:-translate-y-1 hover:shadow-float">
                            <p class="font-display text-4xl font-bold uppercase text-brand-accent"><?php echo e($cert['n']); ?></p>
                            <h2 class="mt-4 font-display text-xl font-bold uppercase tracking-tight text-brand-navy"><?php echo e($cert['t']); ?></h2>
                            <p class="mt-3 text-sm leading-relaxed text-brand-ink-soft"><?php echo e($cert['d']); ?></p>
                        </article>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>

                <div class="mt-12 grid gap-6 lg:grid-cols-2">
                    <article class="rounded-2xl border border-brand-stone bg-white p-8 shadow-panel">
                        <h2 class="font-display text-2xl font-bold uppercase tracking-tight text-brand-navy">Control de calidad en obra</h2>
                        <ul class="mt-5 space-y-3 text-sm leading-relaxed text-brand-ink-soft">
                            <li class="flex gap-3"><span class="mt-1.5 h-2 w-2 shrink-0 rounded-full bg-brand-blue"></span>Plan de calidad específico para cada obra pública adjudicada.</li>
                            <li class="flex gap-3"><span class="mt-1.5 h-2 w-2 shrink-0 rounded-full bg-brand-blue"></span>Ensayos y pruebas conforme al CTE y normativa de aplicación.</li>
                            <li class="flex gap-3"><span class="mt-1.5 h-2 w-2 shrink-0 rounded-full bg-brand-blue"></span>Documentación AS-BUILT y legalización de instalaciones.</li>
                            <li class="flex gap-3"><span class="mt-1.5 h-2 w-2 shrink-0 rounded-full bg-brand-blue"></span>Colaboración permanente con la dirección facultativa.</li>
                        </ul>
                    </article>
                    <article class="rounded-2xl border border-brand-stone bg-white p-8 shadow-panel">
                        <h2 class="font-display text-2xl font-bold uppercase tracking-tight text-brand-navy">Compromiso ambiental</h2>
                        <ul class="mt-5 space-y-3 text-sm leading-relaxed text-brand-ink-soft">
                            <li class="flex gap-3"><span class="mt-1.5 h-2 w-2 shrink-0 rounded-full bg-brand-green"></span>Economía circular: gestión de residuos RCD y reutilización de tierras.</li>
                            <li class="flex gap-3"><span class="mt-1.5 h-2 w-2 shrink-0 rounded-full bg-brand-green"></span>Edificios de consumo casi nulo (nZEB) y materiales con DAP.</li>
                            <li class="flex gap-3"><span class="mt-1.5 h-2 w-2 shrink-0 rounded-full bg-brand-green"></span>Medidas de protección de espacios naturales en obra civil.</li>
                            <li class="flex gap-3"><span class="mt-1.5 h-2 w-2 shrink-0 rounded-full bg-brand-green"></span>Huella de carbono calculada en los proyectos de mayor presupuesto.</li>
                        </ul>
                    </article>
                </div>
            </section>
        </main>

        <?php echo $__env->make('partials.public.footer', ['isHome' => false], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    </body>
</html><?php /**PATH /var/www/html/resources/views/public/tsyf/calidad-medio-ambiente.blade.php ENDPATH**/ ?>