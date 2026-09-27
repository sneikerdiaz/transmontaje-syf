<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link rel="icon" type="image/png" href="<?php echo e($siteFaviconUrl ?? asset('logo_solo.png')); ?>">
        <title><?php echo e($project->name); ?> | TRANSMONTAJE SYF, S.L.</title>
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@400;500;600;700&family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
        <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
    </head>
    <body class="min-h-screen bg-brand-paper font-ui text-brand-ink antialiased" id="top" data-ptm-public>
        <?php echo $__env->make('partials.public.header', ['isHome' => false], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

        <main class="pb-20">
            
            <section class="relative overflow-hidden bg-brand-navy py-16">
                <div class="absolute inset-0 bg-brand-blue/20"></div>
                <div class="absolute inset-0 bg-obra-grid opacity-30"></div>
                <div class="relative z-10 mx-auto w-full max-w-7xl px-6 lg:px-8">
                    <nav class="text-xs font-semibold uppercase tracking-[0.16em] text-brand-smoke" aria-label="Migas de pan">
                        <a href="<?php echo e(route('tsyf.proyectos')); ?>" class="transition-colors duration-300 hover:text-white">Proyectos</a>
                        <span class="mx-2 text-brand-slate">/</span>
                        <span class="text-brand-concrete-light"><?php echo e($project->name); ?></span>
                    </nav>
                    <div class="mt-6 flex flex-wrap items-center gap-3">
                        <span class="rounded-md bg-brand-blue/20 px-3 py-1 text-[0.65rem] font-bold uppercase tracking-[0.16em] text-brand-sky"><?php echo e($project->type); ?></span>
                        <span class="rounded-md bg-brand-green/20 px-3 py-1 text-[0.65rem] font-bold uppercase tracking-[0.16em] text-brand-green-soft"><?php echo e($project->status); ?></span>
                        <span class="rounded-md bg-white/10 px-3 py-1 text-[0.65rem] font-bold uppercase tracking-[0.16em] text-brand-concrete-light"><?php echo e($project->municipality); ?> (<?php echo e($project->province); ?>)</span>
                    </div>
                    <h1 class="mt-4 font-display text-4xl font-bold uppercase tracking-tight text-white md:text-6xl"><?php echo e($project->name); ?></h1>
                </div>
            </section>

            <section class="mx-auto grid w-full max-w-7xl gap-10 px-6 py-16 lg:grid-cols-[1fr_0.55fr] lg:px-8">
                <div class="space-y-10">
                    
                    <figure class="overflow-hidden rounded-2xl border border-brand-stone bg-white shadow-panel">
                        <img src="<?php echo e($project->cover_url); ?>" alt="Imagen principal de <?php echo e($project->name); ?>" class="aspect-[16/9] w-full object-cover">
                    </figure>

                    
                    <section class="rounded-2xl border border-brand-stone bg-white p-8 shadow-panel">
                        <h2 class="font-display text-2xl font-bold uppercase tracking-tight text-brand-navy">Alcance de los trabajos</h2>
                        <p class="mt-4 text-sm leading-relaxed text-brand-ink-soft"><?php echo e($project->scope_of_works); ?></p>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($project->description): ?>
                            <p class="mt-4 border-t border-brand-stone/70 pt-4 text-sm leading-relaxed text-brand-ink-soft"><?php echo e($project->description); ?></p>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </section>

                    
                    <section class="space-y-8">
                        <h2 class="font-display text-3xl font-bold uppercase tracking-tight text-brand-navy">Galería fotográfica</h2>

                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($project->gallery_proceso)): ?>
                            <div class="rounded-2xl border border-brand-stone bg-white p-6 shadow-panel">
                                <p class="flex items-center gap-2 text-xs font-bold uppercase tracking-[0.24em] text-brand-blue">
                                    <span class="inline-flex h-6 w-6 items-center justify-center rounded-md bg-brand-blue/10 text-brand-blue">&#9312;</span>
                                    Proceso de ejecución
                                </p>
                                <div class="mt-4 grid grid-cols-2 gap-4 md:grid-cols-3">
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $project->gallery_proceso; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $image): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <button
                                            type="button"
                                            class="group overflow-hidden rounded-xl border border-brand-stone focus:outline-none focus:ring-2 focus:ring-brand-blue"
                                            data-ptm-gallery-open
                                            data-image-src="<?php echo e($image); ?>"
                                            data-image-alt="Proceso de <?php echo e($project->name); ?>"
                                            aria-label="Ampliar imagen de proceso"
                                        >
                                            <img src="<?php echo e($image); ?>" alt="Proceso de obra de <?php echo e($project->name); ?>" class="aspect-square w-full object-cover transition-transform duration-300 group-hover:scale-105" loading="lazy">
                                        </button>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                </div>
                            </div>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($project->gallery_resultado)): ?>
                            <div class="rounded-2xl border border-brand-stone bg-white p-6 shadow-panel">
                                <p class="flex items-center gap-2 text-xs font-bold uppercase tracking-[0.24em] text-brand-green-soft">
                                    <span class="inline-flex h-6 w-6 items-center justify-center rounded-md bg-brand-green/10 text-brand-green">&#9313;</span>
                                    Resultado final
                                </p>
                                <div class="mt-4 grid grid-cols-2 gap-4 md:grid-cols-3">
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $project->gallery_resultado; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $image): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <button
                                            type="button"
                                            class="group overflow-hidden rounded-xl border border-brand-stone focus:outline-none focus:ring-2 focus:ring-brand-green"
                                            data-ptm-gallery-open
                                            data-image-src="<?php echo e($image); ?>"
                                            data-image-alt="Resultado de <?php echo e($project->name); ?>"
                                            aria-label="Ampliar imagen de resultado"
                                        >
                                            <img src="<?php echo e($image); ?>" alt="Resultado final de <?php echo e($project->name); ?>" class="aspect-square w-full object-cover transition-transform duration-300 group-hover:scale-105" loading="lazy">
                                        </button>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                </div>
                            </div>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </section>
                </div>

                <aside class="space-y-6">
                    
                    <section class="rounded-2xl border border-brand-stone bg-white p-8 shadow-panel">
                        <h2 class="flex items-center gap-2 font-display text-xl font-bold uppercase tracking-tight text-brand-navy">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true" class="h-5 w-5 text-brand-blue">
                                <path d="M3 21H21M5 21V7L12 3L19 7V21M9 21V15H15V21" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                            Ficha técnica
                        </h2>
                        <dl class="mt-6 space-y-5 text-sm">
                            <div>
                                <dt class="text-xs font-bold uppercase tracking-[0.16em] text-brand-smoke">Administración contratante</dt>
                                <dd class="mt-1 font-semibold leading-relaxed text-brand-ink"><?php echo e($project->contracting_administration); ?></dd>
                            </div>
                            <div>
                                <dt class="text-xs font-bold uppercase tracking-[0.16em] text-brand-smoke">Año</dt>
                                <dd class="mt-1 font-semibold text-brand-ink"><?php echo e($project->year); ?></dd>
                            </div>
                            <div>
                                <dt class="text-xs font-bold uppercase tracking-[0.16em] text-brand-smoke">Municipio</dt>
                                <dd class="mt-1 font-semibold text-brand-ink"><?php echo e($project->municipality); ?> (<?php echo e($project->province); ?>)</dd>
                            </div>
                            <div>
                                <dt class="text-xs font-bold uppercase tracking-[0.16em] text-brand-smoke">Estado</dt>
                                <dd class="mt-1">
                                    <span class="inline-flex rounded-md bg-brand-green/10 px-3 py-1 text-xs font-bold uppercase tracking-[0.14em] text-brand-green"><?php echo e($project->status); ?></span>
                                </dd>
                            </div>
                            <div>
                                <dt class="text-xs font-bold uppercase tracking-[0.16em] text-brand-smoke">Tipología</dt>
                                <dd class="mt-1 font-semibold text-brand-ink"><?php echo e($project->type); ?> &middot; Obra pública</dd>
                            </div>
                        </dl>
                    </section>

                    
                    <section class="rounded-2xl border border-brand-stone bg-white p-8 shadow-panel">
                        <h2 class="font-display text-xl font-bold uppercase tracking-tight text-brand-navy">Notas de prensa</h2>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $project->pressNotes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $note): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <article class="mt-5 border-t border-brand-stone/70 pt-5 first:mt-4 first:border-t-0 first:pt-0">
                                <p class="text-[0.65rem] font-bold uppercase tracking-[0.18em] text-brand-accent"><?php echo e($note->media_name); ?> &middot; <?php echo e($note->published_at->format('d/m/Y')); ?></p>
                                <h3 class="mt-2 font-display text-base font-bold uppercase tracking-tight text-brand-navy"><?php echo e($note->title); ?></h3>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($note->summary): ?>
                                    <p class="mt-2 text-xs leading-relaxed text-brand-ink-soft"><?php echo e(\Illuminate\Support\Str::limit($note->summary, 140)); ?></p>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                <a href="<?php echo e($note->external_url); ?>" target="_blank" rel="noopener noreferrer" class="mt-3 inline-flex items-center rounded-md border border-brand-blue/40 bg-brand-blue/5 px-4 py-2 text-[0.68rem] font-bold uppercase tracking-[0.14em] text-brand-blue transition-all duration-300 hover:bg-brand-blue hover:text-white">
                                    Ver noticia en el medio <span aria-hidden="true" class="ml-1">&#8599;</span>
                                </a>
                            </article>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <p class="mt-4 text-sm leading-relaxed text-brand-ink-soft">Esta obra no tiene notas de prensa asociadas.</p>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </section>

                    <a href="<?php echo e(route('tsyf.proyectos')); ?>" class="inline-flex items-center gap-2 text-sm font-bold uppercase tracking-[0.14em] text-brand-blue transition-colors duration-300 hover:text-brand-accent">
                        &#8592; Volver a proyectos
                    </a>
                </aside>
            </section>
        </main>

        
        <div class="fixed inset-0 z-[100] hidden items-center justify-center bg-brand-navy/90 p-6 backdrop-blur-sm" data-ptm-gallery-modal hidden>
            <button type="button" class="absolute right-6 top-6 rounded-full border border-white/30 bg-white/10 p-3 text-white transition-colors duration-300 hover:bg-white/20" data-ptm-gallery-close aria-label="Cerrar imagen">
                <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" class="h-5 w-5">
                    <path d="M6 6L18 18M18 6L6 18" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                </svg>
            </button>
            <img data-ptm-gallery-image src="" alt="" class="max-h-[84vh] max-w-full rounded-xl border border-white/20 object-contain shadow-[0_24px_60px_rgba(0,0,0,0.5)]">
        </div>

        <?php echo $__env->make('partials.public.footer', ['isHome' => false], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    </body>
</html><?php /**PATH /var/www/html/resources/views/public/tsyf/proyecto-show.blade.php ENDPATH**/ ?>