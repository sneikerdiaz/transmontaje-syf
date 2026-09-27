<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link rel="icon" type="image/png" href="<?php echo e($siteFaviconUrl ?? asset('logo_solo.png')); ?>">
        <title>Obra Pública | TRANSMONTAJE SYF, S.L.</title>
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
                <div class="absolute inset-0 bg-obra-grid opacity-30"></div>
                <div class="relative z-10 mx-auto w-full max-w-7xl px-6 lg:px-8">
                    <p class="text-xs font-bold uppercase tracking-[0.3em] text-brand-accent">Obra pública</p>
                    <h1 class="mt-3 font-display text-4xl font-bold uppercase tracking-tight text-white md:text-6xl">Especialistas en contratación pública</h1>
                    <p class="mt-4 max-w-3xl text-sm leading-relaxed text-brand-concrete-light md:text-base">
                        Adjudicatarios de licitaciones públicas de Administraciones estatales, autonómicas y locales,
                        así como de empresas públicas y organismos dependientes.
                    </p>
                </div>
            </section>

            <section class="mx-auto w-full max-w-7xl px-6 py-16 lg:px-8">
                <div class="grid grid-cols-1 gap-6 md:grid-cols-2 xl:grid-cols-3">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = [
                        ['t' => 'Ayuntamientos y diputaciones', 'd' => 'Equipamientos municipales, urbanización y conservación de espacios públicos urbanos.'],
                        ['t' => 'Comunidades autónomas', 'd' => 'Consejerías de educación, sanidad, fomento y medio ambiente: colegios, hospitales y carreteras.'],
                        ['t' => 'Administración del Estado', 'd' => 'Demarcaciones de carreteras, confederaciones hidrográficas y organismos estatales.'],
                        ['t' => 'Organismos y empresas públicas', 'd' => 'Consorcios, empresas públicas, mancomunidades y sociedades de infraestructuras.'],
                        ['t' => 'Direcciones facultativas', 'd' => 'Ejecución fiel del proyecto y colaboración técnica permanente con la dirección de obra.'],
                        ['t' => 'Urbanizadores y concesionarios', 'd' => 'Obra pública concesional y colaboración público-privada en grandes infraestructuras.'],
                    ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <article class="rounded-2xl border border-brand-stone bg-white p-6 shadow-panel transition-all duration-300 hover:-translate-y-1 hover:border-brand-blue/50 hover:shadow-float">
                            <h2 class="font-display text-xl font-bold uppercase tracking-tight text-brand-navy"><?php echo e($item['t']); ?></h2>
                            <p class="mt-3 text-sm leading-relaxed text-brand-ink-soft"><?php echo e($item['d']); ?></p>
                        </article>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
            </section>

            <section class="border-t border-brand-stone/70 bg-brand-navy">
                <div class="mx-auto w-full max-w-7xl px-6 py-16 lg:px-8">
                    <div class="max-w-3xl">
                        <p class="text-xs font-bold uppercase tracking-[0.3em] text-brand-accent">Proceso</p>
                        <h2 class="mt-3 font-display text-4xl font-bold uppercase tracking-tight text-white">De la licitación a la puesta en servicio</h2>
                    </div>
                    <div class="mt-10 grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-4">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = [
                            ['n' => '01', 't' => 'Estudio de la licitación', 'd' => 'Análisis del expediente, pliego de cláusulas y proyecto técnico.'],
                            ['n' => '02', 't' => 'Oferta y adjudicación', 'd' => 'Propuesta económica y técnica ajustada y solvencia acreditada.'],
                            ['n' => '03', 't' => 'Ejecución en obra', 'd' => 'Planificación, medios propios, subcontratación local y dirección facultativa.'],
                            ['n' => '04', 't' => 'Entrega y garantía', 'd' => 'Acta de recepción, documentación final de obra y período de garantía.'],
                        ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $step): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <article class="rounded-2xl border border-white/10 bg-white/5 p-6 backdrop-blur-sm">
                                <p class="font-display text-3xl font-bold uppercase text-brand-accent"><?php echo e($step['n']); ?></p>
                                <h3 class="mt-3 font-display text-lg font-bold uppercase text-white"><?php echo e($step['t']); ?></h3>
                                <p class="mt-2 text-sm leading-relaxed text-brand-smoke"><?php echo e($step['d']); ?></p>
                            </article>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                </div>
            </section>
        </main>

        <?php echo $__env->make('partials.public.footer', ['isHome' => false], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    </body>
</html><?php /**PATH /var/www/html/resources/views/public/tsyf/obra-publica.blade.php ENDPATH**/ ?>