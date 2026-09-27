<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link rel="icon" type="image/png" href="<?php echo e($siteFaviconUrl ?? asset('logo_solo.png')); ?>">
        <title>Áreas de Actuación | TRANSMONTAJE SYF, S.L.</title>
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@400;500;600;700&family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
        <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
    </head>
    <body class="min-h-screen bg-brand-paper font-ui text-brand-ink antialiased" id="top" data-ptm-public>
        <?php echo $__env->make('partials.public.header', ['isHome' => false], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

        <main class="pb-20">
            <section class="relative overflow-hidden bg-brand-navy py-20">
                <div class="absolute inset-0 bg-brand-blue/20"></div>
                <div class="absolute inset-0 bg-obra-radial opacity-60"></div>
                <div class="relative z-10 mx-auto w-full max-w-7xl px-6 lg:px-8">
                    <p class="text-xs font-bold uppercase tracking-[0.3em] text-brand-accent">Áreas de actuación</p>
                    <h1 class="mt-3 font-display text-4xl font-bold uppercase tracking-tight text-white md:text-6xl">Dónde construimos</h1>
                    <p class="mt-4 max-w-3xl text-sm leading-relaxed text-brand-concrete-light md:text-base">
                        Siete grandes áreas de obra pública en las que reunimos clasificación, medios y experiencia:
                        edificios, infraestructuras y espacios urbanos al servicio de los ciudadanos.
                    </p>
                </div>
            </section>

            <section class="mx-auto w-full max-w-7xl px-6 py-16 lg:px-8">
                <div class="grid grid-cols-1 gap-6 md:grid-cols-2 xl:grid-cols-3">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $areas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $area): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <article class="group overflow-hidden rounded-2xl border border-brand-stone bg-white p-6 shadow-panel transition-all duration-300 hover:-translate-y-1 hover:border-brand-blue/50 hover:shadow-float">
                            <div class="mb-4 inline-flex h-12 w-12 items-center justify-center rounded-xl bg-brand-blue/10 text-brand-blue">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true" class="h-6 w-6">
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($area['icon'] === 'school'): ?>
                                        <path d="M3 21H21M5 21V10L12 5L19 10V21M9 21V15H15V21" stroke-linecap="round" stroke-linejoin="round"/>
                                    <?php elseif($area['icon'] === 'water'): ?>
                                        <path d="M3 20H21M5 20V13H9V20M12 20V7H16V20M4 13L10.5 3L16 10.5" stroke-linecap="round" stroke-linejoin="round"/>
                                    <?php elseif($area['icon'] === 'road'): ?>
                                        <path d="M3 21H21M5 21V10L12 5L19 10V21M8 21V15H16V21" stroke-linecap="round" stroke-linejoin="round"/>
                                    <?php elseif($area['icon'] === 'health'): ?>
                                        <path d="M3 21H21M9 21V17H15V21M7 21V14L12 10L17 14V21M5 17H3M3 15V19M21 17H19M21 15V19" stroke-linecap="round" stroke-linejoin="round"/>
                                    <?php elseif($area['icon'] === 'building'): ?>
                                        <path d="M3 21H21M6 21V5L12 3V21M18 21V9H12M6 21H12" stroke-linecap="round" stroke-linejoin="round"/>
                                    <?php elseif($area['icon'] === 'sport'): ?>
                                        <path d="M4 21V5C4 4.4 4.4 4 5 4H19C19.6 4 20 4.4 20 5V21M8 21V17H16V21M8 8H16M8 12H16" stroke-linecap="round" stroke-linejoin="round"/>
                                    <?php else: ?>
                                        <path d="M3 21H21M4 21V10L12 5L20 10V21M9 21V15H15V21" stroke-linecap="round" stroke-linejoin="round"/>
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                </svg>
                            </div>
                            <h2 class="font-display text-xl font-bold uppercase tracking-tight text-brand-navy"><?php echo e($area['title']); ?></h2>
                            <p class="mt-3 text-sm leading-relaxed text-brand-ink-soft"><?php echo e($area['text']); ?></p>
                        </article>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>

                <div class="mt-12 rounded-2xl border border-brand-stone bg-white p-8 text-center shadow-panel">
                    <h2 class="font-display text-2xl font-bold uppercase text-brand-navy">¿Licita una obra pública?</h2>
                    <p class="mx-auto mt-3 max-w-2xl text-sm leading-relaxed text-brand-ink-soft">
                        Consulte nuestros datos de clasificación y referencia en la Plataforma de Contratación del Sector Público,
                        o contacte con el departamento de licitaciones para recibir nuestra documentación de solvencia.
                    </p>
                    <div class="mt-6 flex flex-wrap items-center justify-center gap-4">
                        <a href="<?php echo e(route('tsyf.proyectos')); ?>" class="inline-flex items-center rounded-md bg-brand-accent px-7 py-3 text-sm font-bold uppercase tracking-[0.16em] text-brand-navy shadow-glow transition-all duration-300 hover:brightness-110">Ver proyectos</a>
                        <a href="<?php echo e(route('tsyf.contacto')); ?>" class="inline-flex items-center rounded-md border border-brand-blue/40 px-7 py-3 text-sm font-bold uppercase tracking-[0.16em] text-brand-blue transition-all duration-300 hover:bg-brand-blue hover:text-white">Contactar</a>
                    </div>
                </div>
            </section>
        </main>

        <?php echo $__env->make('partials.public.footer', ['isHome' => false], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    </body>
</html><?php /**PATH /var/www/html/resources/views/public/tsyf/areas-de-actuacion.blade.php ENDPATH**/ ?>