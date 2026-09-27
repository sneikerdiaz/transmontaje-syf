<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link rel="icon" type="image/png" href="<?php echo e($siteFaviconUrl ?? asset('logo_solo.png')); ?>">
        <title>Proyectos | TRANSMONTAJE SYF, S.L.</title>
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
                    <p class="text-xs font-bold uppercase tracking-[0.3em] text-brand-accent">Proyectos</p>
                    <h1 class="mt-3 font-display text-4xl font-bold uppercase tracking-tight text-white md:text-6xl">Obra pública ejecutada</h1>
                    <p class="mt-4 max-w-3xl text-sm leading-relaxed text-brand-concrete-light md:text-base">
                        Una selección de obras finalizadas, en ejecución y adjudicadas en todos los ámbitos de la
                        contratación pública. Cada ficha incluye ficha técnica y galería del proceso y del resultado.
                    </p>
                </div>
            </section>

            <section class="mx-auto w-full max-w-7xl px-6 py-16 lg:px-8">
                <div class="grid grid-cols-1 gap-6 md:grid-cols-2 xl:grid-cols-3">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $projects; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $project): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <article class="group overflow-hidden rounded-2xl border border-brand-stone bg-white shadow-panel transition-all duration-300 hover:-translate-y-1 hover:shadow-float">
                            <a href="<?php echo e(route('tsyf.proyecto', $project)); ?>" class="block overflow-hidden border-b border-brand-stone" aria-label="Ficha de <?php echo e($project->name); ?>">
                                <img src="<?php echo e($project->cover_url); ?>" alt="<?php echo e($project->name); ?>" class="h-52 w-full object-cover transition-transform duration-500 group-hover:scale-105" loading="lazy">
                            </a>
                            <div class="space-y-4 p-6">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="rounded-md bg-brand-blue/10 px-3 py-1 text-[0.62rem] font-bold uppercase tracking-[0.16em] text-brand-blue"><?php echo e($project->type); ?></span>
                                    <span class="rounded-md border border-brand-stone px-3 py-1 text-[0.62rem] font-bold uppercase tracking-[0.16em] text-brand-ink-soft"><?php echo e($project->municipality); ?> (<?php echo e($project->province); ?>)</span>
                                    <span class="rounded-md bg-brand-green/10 px-3 py-1 text-[0.62rem] font-bold uppercase tracking-[0.16em] text-brand-green"><?php echo e($project->status); ?></span>
                                </div>
                                <h2 class="font-display text-xl font-bold uppercase tracking-tight text-brand-navy">
                                    <a href="<?php echo e(route('tsyf.proyecto', $project)); ?>" class="transition-colors duration-300 hover:text-brand-blue"><?php echo e($project->name); ?></a>
                                </h2>
                                <p class="text-sm leading-relaxed text-brand-ink-soft">
                                    <?php echo e(\Illuminate\Support\Str::limit($project->description ?? $project->scope_of_works, 120)); ?>

                                </p>
                                <dl class="grid grid-cols-2 gap-3 border-t border-brand-stone/70 pt-4 text-xs">
                                    <div>
                                        <dt class="font-bold uppercase tracking-wider text-brand-smoke">Contratante</dt>
                                        <dd class="mt-1 font-semibold text-brand-ink-soft"><?php echo e(\Illuminate\Support\Str::limit($project->contracting_administration, 28)); ?></dd>
                                    </div>
                                    <div>
                                        <dt class="font-bold uppercase tracking-wider text-brand-smoke">Año</dt>
                                        <dd class="mt-1 font-semibold text-brand-ink-soft"><?php echo e($project->year); ?></dd>
                                    </div>
                                </dl>
                                <div class="flex flex-wrap items-center gap-3">
                                    <a href="<?php echo e(route('tsyf.proyecto', $project)); ?>" class="inline-flex items-center gap-2 text-sm font-bold uppercase tracking-[0.14em] text-brand-blue transition-colors duration-300 hover:text-brand-accent">Ver ficha <span aria-hidden="true">&#8594;</span></a>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($project->press_notes_count > 0): ?>
                                        <span class="text-[0.65rem] font-semibold uppercase tracking-wider text-brand-smoke"><?php echo e($project->press_notes_count); ?> nota(s) de prensa</span>
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                </div>
                            </div>
                        </article>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <div class="col-span-full rounded-2xl border border-brand-stone bg-white p-8 text-brand-ink-soft shadow-panel">No hay proyectos publicados todavía.</div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
            </section>
        </main>

        <?php echo $__env->make('partials.public.footer', ['isHome' => false], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    </body>
</html><?php /**PATH /var/www/html/resources/views/public/tsyf/proyectos.blade.php ENDPATH**/ ?>