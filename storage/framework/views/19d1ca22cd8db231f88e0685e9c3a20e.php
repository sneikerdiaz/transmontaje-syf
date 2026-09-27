<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link rel="icon" type="image/png" href="<?php echo e($siteFaviconUrl ?? asset('logo_solo.png')); ?>">

        <title>TRANSMONTAJE SYF, S.L. | Construimos para lo público</title>
        <meta name="description" content="Constructora especializada en obra pública para Administraciones, organismos y direcciones facultativas. Colegios, depuradoras, carreteras, hospitales y equipamientos públicos.">

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@400;500;600;700&family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

        <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
    </head>
    <body class="min-h-screen bg-brand-paper font-ui text-brand-ink antialiased" id="top" data-ptm-public>
        <?php
            $missionParagraphs = preg_split('/\R{2,}/', trim((string) ($siteContent['mission'] ?? ''))) ?: [];
            $missionLead = '';
            foreach ($missionParagraphs as $paragraph) {
                if (trim($paragraph) !== '') {
                    $missionLead = trim($paragraph);
                    break;
                }
            }

            $contactEmail = trim((string) ($siteContent['contact_email'] ?? ''));
            $contactPhone = trim((string) ($siteContent['contact_phone'] ?? ''));
            $contactPhoneHref = $contactPhone !== '' ? preg_replace('/[^0-9+]/', '', $contactPhone) : '';

            $heroImageUrl = (string) ($pageImages['hero'] ?? 'https://dummyimage.com/1920x1080/0B2540/f3f5f7.png&text=Obra+publica+en+curso');

            $stats = [
                ['value' => '+25', 'label' => 'Años de experiencia'],
                ['value' => '+180', 'label' => 'Obras ejecutadas'],
                ['value' => '120', 'label' => 'Administraciones contratantes'],
                ['value' => '100%', 'label' => 'Obra pública'],
            ];

            $areas = [
                ['t' => 'Educación', 'd' => 'Colegios, institutos y universidades', 'i' => 'school'],
                ['t' => 'Depuradoras', 'd' => 'EDAR, saneamiento y abastecimiento', 'i' => 'water'],
                ['t' => 'Carreteras', 'd' => 'Variantes, travesías y obra civil', 'i' => 'road'],
                ['t' => 'Sanitario', 'd' => 'Hospitales y centros de salud', 'i' => 'health'],
            ];
        ?>

        <?php echo $__env->make('partials.public.header', [
            'contactEmail' => $contactEmail,
            'contactPhone' => $contactPhone,
            'contactPhoneHref' => $contactPhoneHref,
            'isHome' => true,
        ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

        <main class="overflow-hidden bg-brand-paper">
            
            <section class="relative isolate overflow-hidden bg-brand-navy">
                <div class="absolute inset-0 bg-cover bg-center bg-no-repeat" style="background-image: url('<?php echo e($heroImageUrl); ?>');"></div>
                <div class="absolute inset-0 bg-brand-navy/85"></div>
                <div class="absolute inset-0 bg-[radial-gradient(circle_at_16%_22%,rgba(31,95,168,0.45),transparent_45%),radial-gradient(circle_at_85%_18%,rgba(201,134,45,0.22),transparent_38%)]"></div>
                <div class="absolute inset-0 bg-obra-grid opacity-40"></div>
                <div class="absolute bottom-0 left-0 h-40 w-full bg-gradient-to-t from-brand-navy to-transparent"></div>

                <div class="relative z-10 mx-auto flex w-full max-w-7xl items-center px-6 py-24 lg:px-8 lg:py-32">
                    <div class="max-w-4xl space-y-8">
                        <p class="inline-flex items-center gap-2 rounded-md border border-brand-sky/40 bg-white/5 px-4 py-1.5 text-xs font-bold uppercase tracking-[0.24em] text-brand-sky">
                            TRANSMONTAJE SYF, S.L. &middot; Constructora de obra pública
                        </p>
                        <h1 class="font-display text-5xl font-bold uppercase leading-[1.02] tracking-tight text-white md:text-7xl">
                            Construimos <span class="text-brand-accent">para lo público</span>
                        </h1>
                        <p class="max-w-3xl text-base leading-relaxed text-brand-concrete-light md:text-lg">
                            Constructora especializada exclusivamente en obra pública dirigida a
                            Administraciones, organismos y direcciones facultativas. Ejecutamos colegios,
                            depuradoras, carreteras, hospitales y equipamientos cumpliendo cada pliego con rigor técnico.
                        </p>

                        <div class="flex flex-wrap items-center gap-4">
                            <a href="<?php echo e(route('tsyf.proyectos')); ?>" class="inline-flex items-center rounded-md bg-brand-accent px-7 py-3.5 text-sm font-bold uppercase tracking-[0.16em] text-brand-navy shadow-glow transition-all duration-300 hover:brightness-110">
                                Ver proyectos
                            </a>
                            <a href="<?php echo e(route('tsyf.obra-publica')); ?>" class="inline-flex items-center rounded-md border border-brand-sky/50 bg-white/5 px-7 py-3.5 text-sm font-bold uppercase tracking-[0.16em] text-white transition-all duration-300 hover:bg-white/10">
                                ¿Qué hacemos?
                            </a>
                        </div>
                    </div>
                </div>
            </section>

            
            <section class="border-b border-brand-stone/70 bg-brand-navy">
                <div class="mx-auto grid w-full max-w-7xl grid-cols-2 gap-px px-6 lg:grid-cols-4 lg:px-8">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $stats; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $stat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="border-t border-white/10 py-8 pr-6">
                            <p class="font-display text-4xl font-bold uppercase text-brand-accent"><?php echo e($stat['value']); ?></p>
                            <p class="mt-2 text-xs font-semibold uppercase tracking-[0.18em] text-brand-smoke"><?php echo e($stat['label']); ?></p>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
            </section>

            
            <section class="py-20">
                <div class="mx-auto grid w-full max-w-7xl gap-10 px-6 lg:grid-cols-2 lg:px-8">
                    <div class="space-y-6">
                        <p class="text-xs font-bold uppercase tracking-[0.3em] text-brand-blue">Empresa</p>
                        <h2 class="font-display text-4xl font-bold uppercase leading-tight tracking-tight text-brand-navy md:text-5xl">
                            Un único objetivo: la obra pública
                        </h2>
                        <div class="space-y-4 text-sm leading-relaxed text-brand-ink-soft">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $missionParagraphs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $paragraph): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(trim($paragraph) !== ''): ?>
                                    <p><?php echo e(trim($paragraph)); ?></p>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <p>Ejecutar obra pública de calidad, en plazo y con plena sujeción a los pliegos de contratación, poniendo el rigor constructivo al servicio de las Administraciones y de los ciudadanos que disfrutan de sus equipamientos.</p>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>
                        <a href="<?php echo e(route('tsyf.empresa')); ?>" class="inline-flex items-center gap-2 text-sm font-bold uppercase tracking-[0.14em] text-brand-blue transition-colors duration-300 hover:text-brand-accent">Conocer la empresa <span aria-hidden="true">&#8594;</span></a>
                    </div>

                    <div class="grid gap-5 sm:grid-cols-2">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = [
                            ['k' => 'L.O.U.', 't' => 'Licenciados en Obra de Urbanización', 'd' => 'Organización técnica y medios propios para la ejecución directa de obra pública.'],
                            ['k' => 'C.T.A.', 't' => 'Contratista acreditado', 'd' => 'Clasificación exigida en todas las especialidades de contratación pública.'],
                            ['k' => 'I+D+i', 't' => 'Innovación en construcción', 'd' => 'Sistemas constructivos industrializados y BIM en nuestras obras.'],
                            ['k' => 'A+', 't' => 'Eficiencia energética', 'd' => 'Edificios de consumo casi nulo (nZEB) y materiales sostenibles.'],
                        ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <article class="rounded-2xl border border-brand-stone bg-white p-6 shadow-panel transition-all duration-300 hover:-translate-y-1 hover:border-brand-blue/50 hover:shadow-float">
                                <p class="font-display text-3xl font-bold uppercase text-brand-accent"><?php echo e($item['k']); ?></p>
                                <h3 class="mt-3 font-display text-lg font-bold uppercase text-brand-navy"><?php echo e($item['t']); ?></h3>
                                <p class="mt-2 text-sm leading-relaxed text-brand-ink-soft"><?php echo e($item['d']); ?></p>
                            </article>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                </div>
            </section>

            
            <section class="relative overflow-hidden py-20">
                <div class="absolute inset-0 bg-brand-navy"></div>
                <div class="absolute inset-0 bg-obra-diagonal opacity-40"></div>
                <div class="relative z-10 mx-auto w-full max-w-7xl px-6 lg:px-8">
                    <div class="flex flex-wrap items-end justify-between gap-4">
                        <div class="max-w-3xl">
                            <p class="text-xs font-bold uppercase tracking-[0.3em] text-brand-accent">Áreas de actuación</p>
                            <h2 class="mt-3 font-display text-4xl font-bold uppercase tracking-tight text-white md:text-5xl">Obra pública para cada necesidad</h2>
                        </div>
                        <a href="<?php echo e(route('tsyf.areas')); ?>" class="inline-flex items-center rounded-md border border-brand-sky/50 px-5 py-2.5 text-xs font-bold uppercase tracking-[0.16em] text-brand-sky transition-all duration-300 hover:bg-white/10 hover:text-white">Todas las áreas</a>
                    </div>

                    <div class="mt-10 grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-4">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $areas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $area): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <article class="group rounded-2xl border border-white/10 bg-white/5 p-6 backdrop-blur-sm transition-all duration-300 hover:-translate-y-1 hover:border-brand-accent/50 hover:bg-white/10">
                                <div class="mb-4 inline-flex h-11 w-11 items-center justify-center rounded-lg bg-brand-blue/20 text-brand-sky">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true" class="h-5 w-5">
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($area['i'] === 'school'): ?>
                                            <path d="M3 21H21M5 21V10L12 5L19 10V21M9 21V15H15V21" stroke-linecap="round" stroke-linejoin="round"/>
                                        <?php elseif($area['i'] === 'water'): ?>
                                            <path d="M3 20H21M5 20V13H9V20M12 20V7H16V20M4 13L10.5 3L16 10.5" stroke-linecap="round" stroke-linejoin="round"/>
                                        <?php elseif($area['i'] === 'road'): ?>
                                            <path d="M3 21H21M5 21V10L12 5L19 10V21M8 21V15H16V21" stroke-linecap="round" stroke-linejoin="round"/>
                                        <?php else: ?>
                                            <path d="M3 21H21M9 21V17H15V21M7 21V14L12 10L17 14V21M5 17H3M3 15V19M21 17H19M21 15V19" stroke-linecap="round" stroke-linejoin="round"/>
                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                    </svg>
                                </div>
                                <h3 class="font-display text-lg font-bold uppercase text-white"><?php echo e($area['t']); ?></h3>
                                <p class="mt-2 text-sm leading-relaxed text-brand-smoke"><?php echo e($area['d']); ?></p>
                            </article>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                </div>
            </section>

            
            <section id="proyectos" class="py-20">
                <div class="mx-auto w-full max-w-7xl px-6 lg:px-8">
                    <div class="flex flex-wrap items-end justify-between gap-4 border-b border-brand-stone/80 pb-6">
                        <div>
                            <p class="text-xs font-bold uppercase tracking-[0.3em] text-brand-blue">Proyectos</p>
                            <h2 class="mt-2 font-display text-4xl font-bold uppercase tracking-tight text-brand-navy md:text-5xl">Obras en curso y entregadas</h2>
                        </div>
                        <a href="<?php echo e(route('tsyf.proyectos')); ?>" class="inline-flex items-center rounded-md border border-brand-blue/40 px-5 py-2.5 text-xs font-bold uppercase tracking-[0.16em] text-brand-blue transition-all duration-300 hover:bg-brand-blue hover:text-white">Ver todos</a>
                    </div>

                    <div class="mt-10 grid grid-cols-1 gap-6 md:grid-cols-2 xl:grid-cols-3">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $projects; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $project): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <article class="group overflow-hidden rounded-2xl border border-brand-stone bg-white shadow-panel transition-all duration-300 hover:-translate-y-1 hover:shadow-float">
                                <a href="<?php echo e(route('tsyf.proyecto', $project)); ?>" class="block overflow-hidden border-b border-brand-stone" aria-label="Ficha de <?php echo e($project->name); ?>">
                                    <img src="<?php echo e($project->cover_url); ?>" alt="<?php echo e($project->name); ?>" class="h-56 w-full object-cover transition-transform duration-500 group-hover:scale-105" loading="lazy">
                                </a>
                                <div class="space-y-4 p-6">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <span class="rounded-md bg-brand-blue/10 px-3 py-1 text-[0.62rem] font-bold uppercase tracking-[0.16em] text-brand-blue"><?php echo e($project->type); ?></span>
                                        <span class="rounded-md border border-brand-stone px-3 py-1 text-[0.62rem] font-bold uppercase tracking-[0.16em] text-brand-ink-soft"><?php echo e($project->municipality); ?> (<?php echo e($project->province); ?>)</span>
                                        <span class="rounded-md bg-brand-green/10 px-3 py-1 text-[0.62rem] font-bold uppercase tracking-[0.16em] text-brand-green"><?php echo e($project->status); ?></span>
                                    </div>
                                    <h3 class="font-display text-xl font-bold uppercase tracking-tight text-brand-navy">
                                        <a href="<?php echo e(route('tsyf.proyecto', $project)); ?>" class="transition-colors duration-300 hover:text-brand-blue"><?php echo e($project->name); ?></a>
                                    </h3>
                                    <p class="text-sm leading-relaxed text-brand-ink-soft"><?php echo e(\Illuminate\Support\Str::limit($project->description ?? $project->scope_of_works, 120)); ?></p>
                                    <a href="<?php echo e(route('tsyf.proyecto', $project)); ?>" class="inline-flex items-center gap-2 text-sm font-bold uppercase tracking-[0.14em] text-brand-blue transition-colors duration-300 hover:text-brand-accent">Ver ficha <span aria-hidden="true">&#8594;</span></a>
                                </div>
                            </article>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <div class="col-span-full rounded-2xl border border-brand-stone bg-white p-8 text-brand-ink-soft shadow-panel">No hay proyectos publicados todavía.</div>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                </div>
            </section>

            
            <section class="relative overflow-hidden py-20">
                <div class="absolute inset-0 bg-brand-porcelain"></div>
                <div class="relative mx-auto w-full max-w-7xl px-6 lg:px-8">
                    <div class="flex flex-wrap items-end justify-between gap-4 border-b border-brand-stone/80 pb-6">
                        <div>
                            <p class="text-xs font-bold uppercase tracking-[0.3em] text-brand-blue">Notas de prensa</p>
                            <h2 class="mt-2 font-display text-4xl font-bold uppercase tracking-tight text-brand-navy md:text-5xl">Nuestras obras en los medios</h2>
                        </div>
                        <a href="<?php echo e(route('tsyf.notas-prensa')); ?>" class="inline-flex items-center rounded-md border border-brand-blue/40 px-5 py-2.5 text-xs font-bold uppercase tracking-[0.16em] text-brand-blue transition-all duration-300 hover:bg-brand-blue hover:text-white">Todas las notas</a>
                    </div>

                    <div class="mt-10 grid grid-cols-1 gap-6 md:grid-cols-3">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $pressNotes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $note): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <article class="flex flex-col rounded-2xl border border-brand-stone bg-white p-6 shadow-panel transition-all duration-300 hover:-translate-y-1 hover:shadow-float">
                                <p class="text-xs font-bold uppercase tracking-[0.18em] text-brand-accent"><?php echo e($note->media_name); ?></p>
                                <h3 class="mt-3 font-display text-lg font-bold uppercase tracking-tight text-brand-navy"><?php echo e($note->title); ?></h3>
                                <p class="mt-2 flex-1 text-sm leading-relaxed text-brand-ink-soft"><?php echo e(\Illuminate\Support\Str::limit($note->summary ?? '', 150)); ?></p>
                                <div class="mt-5 flex flex-wrap items-center gap-3 text-xs">
                                    <span class="font-semibold uppercase tracking-wider text-brand-smoke"><?php echo e($note->published_at->format('d/m/Y')); ?></span>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($note->project): ?>
                                        <a href="<?php echo e(route('tsyf.proyecto', $note->project)); ?>" class="font-bold uppercase tracking-[0.14em] text-brand-blue transition-colors duration-300 hover:text-brand-accent">Ficha del proyecto &#8594;</a>
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                </div>
                            </article>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <div class="col-span-full rounded-2xl border border-brand-stone bg-white p-8 text-brand-ink-soft shadow-panel">No hay notas de prensa publicadas todavía.</div>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                </div>
            </section>

            
            <section class="py-20">
                <div class="mx-auto grid w-full max-w-7xl gap-10 px-6 lg:grid-cols-[0.9fr_1.1fr] lg:items-center lg:px-8">
                    <div class="space-y-6">
                        <p class="text-xs font-bold uppercase tracking-[0.3em] text-brand-blue">Calidad y medio ambiente</p>
                        <h2 class="font-display text-4xl font-bold uppercase tracking-tight text-brand-navy md:text-5xl">Rigor certificado en cada obra</h2>
                        <p class="text-sm leading-relaxed text-brand-ink-soft">
                            Procesos auditados y gestión ambiental integrada para cumplir los estándares exigidos por los
                            pliegos de contratación pública y las auditorías de las Administraciones.
                        </p>
                        <a href="<?php echo e(route('tsyf.calidad')); ?>" class="inline-flex items-center gap-2 text-sm font-bold uppercase tracking-[0.14em] text-brand-blue transition-colors duration-300 hover:text-brand-accent">Ver sistema de calidad <span aria-hidden="true">&#8594;</span></a>
                    </div>
                    <div class="grid gap-5 sm:grid-cols-3">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = [
                            ['n' => 'ISO 9001', 't' => 'Calidad', 'd' => 'Sistema de gestión de la calidad en construcción.'],
                            ['n' => 'ISO 14001', 't' => 'Medio ambiente', 'd' => 'Gestión ambiental y residuos en obra.'],
                            ['n' => 'ISO 45001', 't' => 'Seguridad', 'd' => 'Seguridad y salud en el trabajo.']
                        ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cert): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <article class="rounded-2xl border border-brand-stone bg-white p-6 text-center shadow-panel">
                                <p class="font-display text-2xl font-bold uppercase text-brand-accent"><?php echo e($cert['n']); ?></p>
                                <h3 class="mt-2 font-display text-lg font-bold uppercase text-brand-navy"><?php echo e($cert['t']); ?></h3>
                                <p class="mt-2 text-xs leading-relaxed text-brand-ink-soft"><?php echo e($cert['d']); ?></p>
                            </article>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                </div>
            </section>

            
            <section id="actualidad" class="relative border-t border-brand-stone/70 py-20">
                <div class="absolute inset-0 bg-brand-mist"></div>
                <div class="relative mx-auto w-full max-w-7xl px-6 lg:px-8">
                    <div class="flex flex-wrap items-end justify-between gap-4 border-b border-brand-stone/80 pb-6">
                        <div>
                            <p class="text-xs font-bold uppercase tracking-[0.3em] text-brand-blue">Actualidad</p>
                            <h2 class="mt-2 font-display text-4xl font-bold uppercase tracking-tight text-brand-navy md:text-5xl">Publicaciones e informes</h2>
                        </div>
                        <a href="<?php echo e(route('public.posts.search')); ?>" class="inline-flex items-center rounded-md border border-brand-blue/40 px-5 py-2.5 text-xs font-bold uppercase tracking-[0.16em] text-brand-blue transition-all duration-300 hover:bg-brand-blue hover:text-white">Ir al buscador</a>
                    </div>

                    <div class="mt-10 grid grid-cols-1 gap-6 md:grid-cols-2 xl:grid-cols-3">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $recentPosts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $post): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <?php
                                $previewImage = $post->images->first();
                                $previewUrl = $previewImage ? asset('storage/' . $previewImage->path) : null;

                                if ($previewUrl === null && preg_match('/<img[^>]+src=["\']([^"\']+)["\']/i', (string) $post->contenido, $matches) === 1) {
                                    $previewUrl = $matches[1];
                                }

                                $previewUrl ??= 'https://dummyimage.com/1200x800/0B2540/f3f5f7.png&text=Sin+imagen';
                            ?>
                            <article class="group overflow-hidden rounded-2xl border border-brand-stone bg-white shadow-panel transition-all duration-300 hover:-translate-y-1 hover:shadow-float">
                                <a href="<?php echo e(route('public.posts.show', $post)); ?>" class="block overflow-hidden border-b border-brand-stone" aria-label="Leer <?php echo e($post->title); ?>">
                                    <img src="<?php echo e($previewUrl); ?>" alt="Portada de <?php echo e($post->title); ?>" class="h-56 w-full object-cover transition-transform duration-500 group-hover:scale-105" loading="lazy">
                                </a>
                                <div class="space-y-4 p-6">
                                    <p class="text-xs font-bold uppercase tracking-[0.18em] text-brand-blue"><?php echo e($post->created_at->format('d/m/Y')); ?></p>
                                    <h3 class="font-display text-xl font-bold uppercase tracking-tight text-brand-navy">
                                        <a href="<?php echo e(route('public.posts.show', $post)); ?>" class="transition-colors duration-300 hover:text-brand-blue"><?php echo e($post->title); ?></a>
                                    </h3>
                                    <p class="text-sm leading-relaxed text-brand-ink-soft"><?php echo e(\Illuminate\Support\Str::limit(strip_tags((string) $post->contenido), 130)); ?></p>
                                    <a href="<?php echo e(route('public.posts.show', $post)); ?>" class="inline-flex items-center gap-2 text-sm font-bold uppercase tracking-[0.14em] text-brand-blue transition-colors duration-300 hover:text-brand-accent">Leer artículo <span aria-hidden="true">&#8594;</span></a>
                                </div>
                            </article>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <div class="col-span-full rounded-2xl border border-brand-stone bg-white p-8 text-brand-ink-soft shadow-panel">No hay publicaciones recientes disponibles.</div>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                </div>
            </section>
        </main>

        <?php echo $__env->make('partials.public.footer', [
            'contactEmail' => $contactEmail,
            'contactPhone' => $contactPhone,
            'contactPhoneHref' => $contactPhoneHref,
            'isHome' => true,
        ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    </body>
</html><?php /**PATH /var/www/html/resources/views/welcome.blade.php ENDPATH**/ ?>