<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link rel="icon" type="image/png" href="<?php echo e($siteFaviconUrl ?? asset('logo_solo.png')); ?>">
        <title>Empresa | TRANSMONTAJE SYF, S.L.</title>
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@400;500;600;700&family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
        <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
    </head>
    <body class="min-h-screen bg-brand-paper font-ui text-brand-ink antialiased" id="top" data-ptm-public>
        <?php
            $missionParagraphs = preg_split('/\R{2,}/', trim((string) (\App\Models\SiteContent::defaults()['mission'] ?? ''))) ?: [];
            $visionParagraphs = preg_split('/\R{2,}/', trim((string) (\App\Models\SiteContent::defaults()['vision'] ?? ''))) ?: [];

            try {
                if (\Illuminate\Support\Facades\Schema::hasTable('site_contents')) {
                    $row = \App\Models\SiteContent::query()->first();
                    if ($row) {
                        $missionParagraphs = preg_split('/\R{2,}/', trim((string) $row->mission)) ?: [];
                        $visionParagraphs = preg_split('/\R{2,}/', trim((string) $row->vision)) ?: [];
                    }
                }
            } catch (\Throwable $e) {
                // silencioso
            }
        ?>

        <?php echo $__env->make('partials.public.header', ['isHome' => false], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

        <main class="pb-20">
            <section class="relative overflow-hidden bg-brand-navy py-20">
                <div class="absolute inset-0 bg-brand-blue/20"></div>
                <div class="absolute inset-0 bg-obra-diagonal opacity-40"></div>
                <div class="relative z-10 mx-auto w-full max-w-7xl px-6 lg:px-8">
                    <p class="text-xs font-bold uppercase tracking-[0.3em] text-brand-accent">Empresa</p>
                    <h1 class="mt-3 font-display text-4xl font-bold uppercase tracking-tight text-white md:text-6xl">Construimos para lo público</h1>
                    <p class="mt-4 max-w-3xl text-sm leading-relaxed text-brand-concrete-light md:text-base">
                        TRANSMONTAJE SYF, S.L. es una constructora especializada exclusivamente en obra pública,
                        dirigida a Administraciones, organismos y direcciones facultativas.
                    </p>
                </div>
            </section>

            <section class="mx-auto grid w-full max-w-7xl gap-10 px-6 py-16 lg:grid-cols-2 lg:px-8">
                <div class="space-y-6">
                    <h2 class="font-display text-3xl font-bold uppercase tracking-tight text-brand-navy md:text-4xl">Trayectoria y vocación</h2>
                    <div class="space-y-4 text-sm leading-relaxed text-brand-ink-soft">
                        <p>
                            Desde hace más de 25 años ejecutamos colegios, institutos, depuradoras, carreteras,
                            hospitales y equipamientos públicos en toda España. Nuestra actividad se dirige a las
                            Administraciones, organismos y direcciones facultativas con un único compromiso:
                            cumplir el proyecto, en plazo y con la calidad que exigen los pliegos.
                        </p>
                        <p>
                            No hacemos reformas de vivienda ni obra residencial. Cada contrato, cada equipo y cada
                            proceso está pensado para el contratante público y para los ciudadanos que usarán el
                            equipamiento durante décadas.
                        </p>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = [
                            ['v' => '+25', 'l' => 'años de experiencia'],
                            ['v' => '+180', 'l' => 'obras ejecutadas'],
                            ['v' => '120', 'l' => 'administraciones'],
                            ['v' => '0', 'l' => 'viviendas particulares'],
                        ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $stat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="rounded-2xl border border-brand-stone bg-white p-5 text-center shadow-panel">
                                <p class="font-display text-3xl font-bold uppercase text-brand-accent"><?php echo e($stat['v']); ?></p>
                                <p class="mt-1 text-xs font-semibold uppercase tracking-[0.16em] text-brand-ink-soft"><?php echo e($stat['l']); ?></p>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                </div>

                <div class="space-y-8">
                    <article class="rounded-2xl border border-brand-stone bg-white p-8 shadow-panel">
                        <h2 class="font-display text-2xl font-bold uppercase tracking-tight text-brand-navy">Misión</h2>
                        <div class="mt-4 space-y-3 text-sm leading-relaxed text-brand-ink-soft">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $missionParagraphs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $paragraph): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(trim($paragraph) !== ''): ?>
                                    <p><?php echo e(trim($paragraph)); ?></p>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <p>Ejecutar obra pública de calidad, en plazo y con plena sujeción a los pliegos junto a las Administraciones contratantes.</p>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>
                    </article>

                    <article class="rounded-2xl border border-brand-stone bg-white p-8 shadow-panel">
                        <h2 class="font-display text-2xl font-bold uppercase tracking-tight text-brand-navy">Visión</h2>
                        <div class="mt-4 space-y-3 text-sm leading-relaxed text-brand-ink-soft">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $visionParagraphs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $paragraph): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(trim($paragraph) !== ''): ?>
                                    <p><?php echo e(trim($paragraph)); ?></p>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <p>Ser un contratista de referencia del sector público en España, reconocido por la excelencia técnica y el cumplimiento de los pliegos.</p>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>
                    </article>
                </div>
            </section>

            <section class="border-t border-brand-stone/70 bg-brand-porcelain">
                <div class="mx-auto w-full max-w-7xl px-6 py-16 lg:px-8">
                    <p class="text-xs font-bold uppercase tracking-[0.3em] text-brand-blue">Valores</p>
                    <h2 class="mt-3 font-display text-3xl font-bold uppercase tracking-tight text-brand-navy">Cómo trabajamos con las Administraciones</h2>
                    <div class="mt-10 grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-4">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = [
                            ['n' => '01', 't' => 'Rigor contractual', 'd' => 'Cumplimiento estricto de pliegos, prescripciones y normativa de contratación pública.'],
                            ['n' => '02', 't' => 'Transparencia', 'd' => 'Cuadros de precios, mediciones y certificaciones auditables por la dirección facultativa.'],
                            ['n' => '03', 't' => 'Seguridad jurídica', 'd' => 'Avales, seguros y garantías exigidas para operar con las Administraciones.'],
                            ['n' => '04', 't' => 'Compromiso territorial', 'd' => 'Subcontratación local y colaboración con empresas de la zona de la obra.'],
                        ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <article class="rounded-2xl border border-brand-stone bg-white p-6 shadow-panel">
                                <p class="font-display text-3xl font-bold uppercase text-brand-accent/60"><?php echo e($value['n']); ?></p>
                                <h3 class="mt-3 font-display text-lg font-bold uppercase text-brand-navy"><?php echo e($value['t']); ?></h3>
                                <p class="mt-2 text-sm leading-relaxed text-brand-ink-soft"><?php echo e($value['d']); ?></p>
                            </article>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                    <div class="mt-10 flex flex-wrap items-center gap-4">
                        <a href="<?php echo e(route('tsyf.obra-publica')); ?>" class="inline-flex items-center rounded-md bg-brand-blue px-6 py-3 text-sm font-bold uppercase tracking-[0.16em] text-white transition-all duration-300 hover:brightness-110">Sobre nuestra obra pública</a>
                        <a href="<?php echo e(route('tsyf.contacto')); ?>" class="inline-flex items-center rounded-md border border-brand-blue/40 px-6 py-3 text-sm font-bold uppercase tracking-[0.16em] text-brand-blue transition-all duration-300 hover:bg-brand-blue hover:text-white">Contactar</a>
                    </div>
                </div>
            </section>
        </main>

        <?php echo $__env->make('partials.public.footer', ['isHome' => false], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    </body>
</html><?php /**PATH /var/www/html/resources/views/public/tsyf/empresa.blade.php ENDPATH**/ ?>