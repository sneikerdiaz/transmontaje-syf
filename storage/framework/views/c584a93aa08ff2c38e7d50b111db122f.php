<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link rel="icon" type="image/png" href="<?php echo e($siteFaviconUrl ?? asset('logo_solo.png')); ?>">
        <title>Obra Privada | TRANSMONTAJE SYF, S.L.</title>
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
                <div class="absolute inset-0 bg-obra-grid opacity-30"></div>
                <div class="relative z-10 mx-auto w-full max-w-7xl px-6 lg:px-8">
                    <p class="text-xs font-bold uppercase tracking-[0.3em] text-brand-accent">Obra privada</p>
                    <h1 class="mt-3 font-display text-4xl font-bold uppercase tracking-tight text-white md:text-6xl">Un criterio claro</h1>
                    <p class="mt-4 max-w-3xl text-sm leading-relaxed text-brand-concrete-light md:text-base">
                        TRANSMONTAJE SYF es una constructora de obra pública. Nuestra actividad privada se limita a
                        proyectos no residenciales vinculados al Grupo SYF y a clientes que comparten nuestros
                        estándares técnicos.
                    </p>
                </div>
            </section>

            <section class="mx-auto w-full max-w-7xl px-6 py-16 lg:px-8">
                <div class="grid gap-6 lg:grid-cols-2">
                    <article class="rounded-2xl border border-brand-stone bg-white p-8 shadow-panel">
                        <h2 class="flex items-center gap-2 font-display text-2xl font-bold uppercase tracking-tight text-brand-navy">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true" class="h-5 w-5 text-brand-blue">
                                <path d="M3 21H21M6 21V5C6 4.4 6.4 4 7 4H17C17.6 4 18 4.4 18 5V21M10 21V9H14V21" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                            Qué construimos
                        </h2>
                        <ul class="mt-5 space-y-3 text-sm leading-relaxed text-brand-ink-soft">
                            <li class="flex gap-3"><span class="mt-1.5 h-2 w-2 shrink-0 rounded-full bg-brand-blue"></span>Naves industriales y logísticas para el tejido empresarial.</li>
                            <li class="flex gap-3"><span class="mt-1.5 h-2 w-2 shrink-0 rounded-full bg-brand-blue"></span>Oficinas corporativas y sedes de empresa.</li>
                            <li class="flex gap-3"><span class="mt-1.5 h-2 w-2 shrink-0 rounded-full bg-brand-blue"></span>Edificios singulares e inmuebles patrimoniales del Grupo SYF.</li>
                            <li class="flex gap-3"><span class="mt-1.5 h-2 w-2 shrink-0 rounded-full bg-brand-blue"></span>Obra privada con cooperación de promotores públicos.</li>
                        </ul>
                    </article>

                    <article class="rounded-2xl border border-brand-stone bg-white p-8 shadow-panel">
                        <h2 class="flex items-center gap-2 font-display text-2xl font-bold uppercase tracking-tight text-brand-navy">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true" class="h-5 w-5 text-brand-green">
                                <path d="M6 6L18 18M18 6L6 18" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/>
                            </svg>
                            Qué no hacemos
                        </h2>
                        <ul class="mt-5 space-y-3 text-sm leading-relaxed text-brand-ink-soft">
                            <li class="flex gap-3"><span class="mt-1.5 h-2 w-2 shrink-0 rounded-full bg-brand-green"></span>Reformas de vivienda, pisos o casas particulares.</li>
                            <li class="flex gap-3"><span class="mt-1.5 h-2 w-2 shrink-0 rounded-full bg-brand-green"></span>Rehabilitación de hogares y pequeñas obras domésticas.</li>
                            <li class="flex gap-3"><span class="mt-1.5 h-2 w-2 shrink-0 rounded-full bg-brand-green"></span>Interiorismo, baños, cocinas o acabados residenciales.</li>
                            <li class="flex gap-3"><span class="mt-1.5 h-2 w-2 shrink-0 rounded-full bg-brand-green"></span>Promoción inmobiliaria residencial de carácter comercial.</li>
                        </ul>
                    </article>
                </div>

                <div class="mt-10 rounded-2xl border border-brand-stone bg-white p-8 shadow-panel">
                    <h2 class="font-display text-2xl font-bold uppercase tracking-tight text-brand-navy">Colaboración con el Grupo SYF</h2>
                    <p class="mt-4 max-w-3xl text-sm leading-relaxed text-brand-ink-soft">
                        A través del grupo empresarial, ejecutamos obra privada no residencial para sociedades del
                        grupo (naves, oficinas y activos patrimoniales) aplicando los mismos protocolos de calidad,
                        seguridad y plazos que en la obra pública. Conozca la estructura en
                        <a href="<?php echo e(route('tsyf.grupo')); ?>" class="font-bold text-brand-blue underline decoration-brand-blue/40 underline-offset-4 transition-colors duration-300 hover:text-brand-accent">Grupo SYF</a>.
                    </p>
                </div>
            </section>
        </main>

        <?php echo $__env->make('partials.public.footer', ['isHome' => false], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    </body>
</html><?php /**PATH /var/www/html/resources/views/public/tsyf/obra-privada.blade.php ENDPATH**/ ?>