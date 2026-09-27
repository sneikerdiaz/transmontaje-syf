<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link rel="icon" type="image/png" href="<?php echo e($siteFaviconUrl ?? asset('logo_solo.png')); ?>">
        <title>Notas de Prensa | TRANSMONTAJE SYF, S.L.</title>
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@400;500;600;700&family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
        <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
    </head>
    <body class="min-h-screen bg-brand-paper font-ui text-brand-ink antialiased" id="top" data-ptm-public>
        <?php echo $__env->make('partials.public.header', ['isHome' => false], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

        <main class="pb-20">
            <section class="relative overflow-hidden bg-brand-navy py-20">
                <div class="absolute inset-0 bg-brand-accent/15"></div>
                <div class="absolute inset-0 bg-obra-stripes opacity-50"></div>
                <div class="relative z-10 mx-auto w-full max-w-7xl px-6 lg:px-8">
                    <p class="text-xs font-bold uppercase tracking-[0.3em] text-brand-accent">Notas de prensa</p>
                    <h1 class="mt-3 font-display text-4xl font-bold uppercase tracking-tight text-white md:text-6xl">Nuestras obras en los medios</h1>
                    <p class="mt-4 max-w-3xl text-sm leading-relaxed text-brand-concrete-light md:text-base">
                        Noticias publicadas por diarios regionales y locales sobre nuestras obras de construcción de
                        escuelas, depuradoras, carreteras y hospitales. Cada nota enlaza al medio original y a la
                        ficha técnica del proyecto en esta web.
                    </p>
                </div>
            </section>

            <section class="mx-auto w-full max-w-7xl px-6 py-16 lg:px-8">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $notes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $note): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <article class="mb-6 grid gap-6 rounded-2xl border border-brand-stone bg-white p-6 shadow-panel transition-all duration-300 hover:-translate-y-0.5 hover:shadow-float md:grid-cols-[1fr_auto] md:p-8">
                        <div class="space-y-3">
                            <p class="text-xs font-bold uppercase tracking-[0.18em] text-brand-accent">
                                <?php echo e($note->media_name); ?>

                            </p>
                            <h2 class="font-display text-2xl font-bold uppercase tracking-tight text-brand-navy">
                                <?php echo e($note->title); ?>

                            </h2>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($note->summary): ?>
                                <p class="max-w-3xl text-sm leading-relaxed text-brand-ink-soft"><?php echo e($note->summary); ?></p>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            <p class="text-xs font-semibold uppercase tracking-wider text-brand-smoke">
                                <?php echo e($note->published_at->format('d/m/Y')); ?>

                            </p>
                        </div>

                        <div class="flex flex-wrap items-start gap-3 md:flex-col md:items-end md:justify-center">
                            <a href="<?php echo e($note->external_url); ?>" target="_blank" rel="noopener noreferrer" class="inline-flex items-center rounded-md bg-brand-blue px-5 py-2.5 text-xs font-bold uppercase tracking-[0.14em] text-white transition-all duration-300 hover:brightness-110">
                                Ver noticia en el medio <span aria-hidden="true" class="ml-1">&#8599;</span>
                            </a>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($note->project): ?>
                                <a href="<?php echo e(route('tsyf.proyecto', $note->project)); ?>" class="inline-flex items-center gap-2 text-xs font-bold uppercase tracking-[0.14em] text-brand-blue transition-colors duration-300 hover:text-brand-accent">
                                    Ficha del proyecto <span aria-hidden="true">&#8594;</span>
                                </a>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>
                    </article>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <div class="rounded-2xl border border-brand-stone bg-white p-8 text-brand-ink-soft shadow-panel">No hay notas de prensa publicadas todavía.</div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </section>
        </main>

        <?php echo $__env->make('partials.public.footer', ['isHome' => false], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    </body>
</html><?php /**PATH /var/www/html/resources/views/public/tsyf/notas-prensa.blade.php ENDPATH**/ ?>