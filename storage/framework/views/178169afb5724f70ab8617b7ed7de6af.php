<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link rel="icon" type="image/png" href="<?php echo e($siteFaviconUrl ?? asset('logo_solo.png')); ?>">
        <title>Grupo SYF | TRANSMONTAJE SYF, S.L.</title>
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
                    <p class="text-xs font-bold uppercase tracking-[0.3em] text-brand-accent">Grupo SYF</p>
                    <h1 class="mt-3 font-display text-4xl font-bold uppercase tracking-tight text-white md:text-6xl">Ecosistema empresarial del grupo</h1>
                    <p class="mt-4 max-w-3xl text-sm leading-relaxed text-brand-concrete-light md:text-base">
                        TRANSMONTAJE SYF forma parte de un grupo empresarial que cubre la construcción, la gestión
                        patrimonial, los suministros técnicos, la fabricación de mobiliario y la gestión de proyectos.
                    </p>
                </div>
            </section>

            <section class="mx-auto w-full max-w-7xl px-6 py-16 lg:px-8">
                <div class="grid grid-cols-1 gap-6 md:grid-cols-2 xl:grid-cols-3">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $group; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $company): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <article class="flex flex-col rounded-2xl border border-brand-stone bg-white p-6 shadow-panel transition-all duration-300 hover:-translate-y-1 hover:border-brand-blue/50 hover:shadow-float">
                            <p class="text-[0.65rem] font-bold uppercase tracking-[0.2em] text-brand-accent"><?php echo e($company['role']); ?></p>
                            <h2 class="mt-3 font-display text-xl font-bold uppercase tracking-tight text-brand-navy"><?php echo e($company['name']); ?></h2>
                            <p class="mt-3 flex-1 text-sm leading-relaxed text-brand-ink-soft"><?php echo e($company['text']); ?></p>
                            <span class="mt-5 inline-flex items-center gap-2 text-xs font-bold uppercase tracking-[0.14em] text-brand-smoke">
                                Grupo SYF <span aria-hidden="true">&#9670;</span>
                            </span>
                        </article>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>

                <div class="mt-10 rounded-2xl border border-brand-stone bg-white p-8 text-center shadow-panel">
                    <h2 class="font-display text-2xl font-bold uppercase text-brand-navy">La constructora del grupo</h2>
                    <p class="mx-auto mt-3 max-w-2xl text-sm leading-relaxed text-brand-ink-soft">
                        Dentro del grupo, TRANSMONTAJE SYF es la sociedad contratista: ejecuta la obra pública y la
                        obra privada no residencial con sus propios medios y desde sus propias oficinas técnicas.
                    </p>
                </div>
            </section>
        </main>

        <?php echo $__env->make('partials.public.footer', ['isHome' => false], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    </body>
</html><?php /**PATH /var/www/html/resources/views/public/tsyf/grupo-syf.blade.php ENDPATH**/ ?>