<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link rel="icon" type="image/png" href="<?php echo e($siteFaviconUrl ?? asset('logo_solo.png')); ?>">
        <title>Trabaja con Nosotros | TRANSMONTAJE SYF, S.L.</title>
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
                    <p class="text-xs font-bold uppercase tracking-[0.3em] text-brand-accent">Trabaja con nosotros</p>
                    <h1 class="mt-3 font-display text-4xl font-bold uppercase tracking-tight text-white md:text-6xl">Únete a un equipo de obra pública</h1>
                    <p class="mt-4 max-w-3xl text-sm leading-relaxed text-brand-concrete-light md:text-base">
                        Buscamos perfiles técnicos y profesionales comprometidos con la obra pública, la seguridad
                        en el trabajo y la calidad en la ejecución.
                    </p>
                </div>
            </section>

            <section class="mx-auto w-full max-w-7xl px-6 py-16 lg:px-8">
                <div class="grid grid-cols-1 gap-6 md:grid-cols-2 xl:grid-cols-4">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $positions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $position): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <article class="flex flex-col rounded-2xl border border-brand-stone bg-white p-6 shadow-panel transition-all duration-300 hover:-translate-y-1 hover:border-brand-blue/50 hover:shadow-float">
                            <div class="mb-4 inline-flex h-11 w-11 items-center justify-center rounded-xl bg-brand-blue/10 text-brand-blue">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true" class="h-5 w-5">
                                    <path d="M4 21V8L12 3L20 8V21M9 21V9H15V21M7 12H5M19 12H17" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </div>
                            <h2 class="font-display text-lg font-bold uppercase tracking-tight text-brand-navy"><?php echo e($position['title']); ?></h2>
                            <p class="mt-3 flex-1 text-sm leading-relaxed text-brand-ink-soft"><?php echo e($position['text']); ?></p>
                            <p class="mt-4 border-t border-brand-stone/70 pt-3 text-xs font-semibold uppercase tracking-[0.14em] text-brand-smoke">Ubicación: <?php echo e($position['place']); ?></p>
                        </article>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>

                <div class="mt-12 rounded-2xl border border-brand-stone bg-white p-8 shadow-panel">
                    <h2 class="font-display text-2xl font-bold uppercase tracking-tight text-brand-navy">¿Cómo enviar tu candidatura?</h2>
                    <p class="mt-4 max-w-3xl text-sm leading-relaxed text-brand-ink-soft">
                        Envíanos tu currículum con carta de presentación a nuestro departamento de recursos humanos.
                        Valoramos especialmente la experiencia en obra pública, la formación en PRL y la implicación
                        con los equipos de obra.
                    </p>
                    <div class="mt-6 flex flex-wrap items-center gap-4">
                        <a href="<?php echo e(route('tsyf.contacto')); ?>" class="inline-flex items-center rounded-md bg-brand-accent px-7 py-3 text-sm font-bold uppercase tracking-[0.16em] text-brand-navy shadow-glow transition-all duration-300 hover:brightness-110">Enviar candidatura</a>
                        <a href="<?php echo e(route('tsyf.empresa')); ?>" class="inline-flex items-center rounded-md border border-brand-blue/40 px-7 py-3 text-sm font-bold uppercase tracking-[0.16em] text-brand-blue transition-all duration-300 hover:bg-brand-blue hover:text-white">Sobre la empresa</a>
                    </div>
                </div>
            </section>
        </main>

        <?php echo $__env->make('partials.public.footer', ['isHome' => false], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    </body>
</html><?php /**PATH /var/www/html/resources/views/public/tsyf/trabaja-con-nosotros.blade.php ENDPATH**/ ?>