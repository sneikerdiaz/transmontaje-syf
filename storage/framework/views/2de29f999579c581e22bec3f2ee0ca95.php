<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link rel="icon" type="image/png" href="<?php echo e($siteFaviconUrl ?? asset('logo_solo.png')); ?>">

        <title>Venta de Vehículos | Urban Drive Garage SL</title>

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Rajdhani:wght@500;600;700&family=Sora:wght@400;500;600;700;800&display=swap" rel="stylesheet">

        <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
    </head>
    <body class="min-h-screen bg-black font-ui text-zinc-200 antialiased" data-ptm-public>
        <?php
            $socialLinks = $socialLinks ?? [];
            $queryValue = '';
            $isHome = false;

            $formatPrice = fn ($value) => number_format((float) $value, 0, ',', '.');
            $transmisionLabel = fn ($value) => match ($value) {
                'manual' => 'Manual',
                'automatica' => 'Automática',
                'cvt' => 'CVT',
                'automatizada' => 'Automatizada',
                default => ucfirst((string) $value),
            };
            $heroImageUrl = (string) ($pageImages['hero'] ?? 'https://dummyimage.com/1920x1080/0a0a0a/84cc16.png&text=Venta+de+Vehículos');
        ?>

        <?php echo $__env->make('partials.public.header', [
            'socialLinks' => $socialLinks,
            'queryValue' => $queryValue,
            'isHome' => $isHome,
        ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

        <main class="overflow-hidden bg-black">
            <section class="relative isolate min-h-[50vh] overflow-hidden bg-cover bg-center bg-no-repeat" style="background-image: url('<?php echo e($heroImageUrl); ?>');">
                <div class="absolute inset-0 bg-black/60"></div>
                <div class="absolute inset-0 bg-gradient-to-t from-zinc-950 via-zinc-950/80 to-transparent"></div>

                <div class="relative z-10 mx-auto flex min-h-[50vh] w-full max-w-7xl items-center px-6 py-20 lg:px-8">
                    <div class="w-full max-w-4xl space-y-6 text-center">
                        <p class="text-xs font-semibold uppercase tracking-[0.34em] text-lime-400">Venta de vehículos</p>
                        <h1 class="font-display text-5xl font-black uppercase tracking-tight text-zinc-100 md:text-7xl">
                            Vehículos disponibles
                        </h1>
                        <p class="max-w-3xl mx-auto text-base leading-relaxed text-zinc-300 md:text-lg">
                            Seleccionamos y preparamos cada vehículo con los mismos estándares de calidad que aplicamos en nuestro taller.
                        </p>
                    </div>
                </div>
            </section>

            <section class="relative overflow-hidden py-20">
                <div class="absolute inset-0 bg-zinc-950"></div>
                <div class="absolute inset-0 bg-[linear-gradient(115deg,rgba(163,230,53,0.06),transparent_50%)]"></div>

                <div class="relative mx-auto w-full max-w-7xl px-6 lg:px-8">
                    <div class="max-w-3xl mb-12">
                        <p class="text-xs font-semibold uppercase tracking-[0.3em] text-lime-400">Stock actual</p>
                        <h2 class="mt-3 font-display text-4xl font-black uppercase tracking-tight text-zinc-100 md:text-5xl">
                            Vehículos en venta
                        </h2>

                        <form method="get" action="<?php echo e(route('venta-vehiculos')); ?>" role="search" class="mt-8 max-w-md">
                            <div class="flex items-center gap-2 rounded-full border border-zinc-700 bg-zinc-900 px-4 py-2 shadow-sm transition-all duration-300 focus-within:border-lime-500/50 focus-within:shadow-[0_0_14px_rgba(163,230,53,0.16)]">
                                <label for="vehiculos-search" class="sr-only">Buscar por marca o modelo</label>
                                <input
                                    id="vehiculos-search"
                                    type="search"
                                    name="q"
                                    value="<?php echo e($q); ?>"
                                    placeholder="Buscar por marca o modelo..."
                                    class="w-full border-0 bg-transparent p-0 text-sm text-zinc-100 placeholder:text-zinc-500 focus:ring-0"
                                >
                                <button type="submit" aria-label="Buscar" class="inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-full border border-lime-500/40 bg-lime-500 text-zinc-950 transition-all duration-300 hover:bg-lime-400">
                                    <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" class="h-4 w-4">
                                        <path d="M21 21L16.65 16.65M18.5 11C18.5 15.1421 15.1421 18.5 11 18.5C6.85786 18.5 3.5 15.1421 3.5 11C3.5 6.85786 6.85786 3.5 11 3.5C15.1421 3.5 18.5 6.85786 18.5 11Z" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                </button>
                            </div>
                        </form>
                    </div>

                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($vehicles->isEmpty()): ?>
                        <div class="rounded-2xl border border-zinc-800 bg-zinc-900/60 p-12 text-center backdrop-blur-md">
                            <svg class="mx-auto h-16 w-16 text-brand-stone/50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                            <p class="mt-4 text-zinc-300">No hay vehículos disponibles en este momento.</p>
                        </div>
                    <?php else: ?>
                        <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $vehicles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $vehicle): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php
                                    $cover = $vehicle->images->first();
                                    $coverUrl = $cover ? asset('storage/' . $cover->path) : 'https://dummyimage.com/800x600/0a0a0a/84cc16.png&text=Sin+imagen';
                                ?>
                                <article class="group flex flex-col overflow-hidden rounded-2xl border border-zinc-800 bg-zinc-900/60 backdrop-blur-md transition-all duration-500 hover:-translate-y-2 hover:border-lime-500/50 hover:shadow-[0_0_30px_rgba(163,230,53,0.15)]">
                                    <a href="<?php echo e(route('vehiculos.show', $vehicle)); ?>" class="block overflow-hidden aspect-[4/3]" aria-label="Ver <?php echo e($vehicle->marca); ?> <?php echo e($vehicle->modelo); ?>">
                                        <img
                                            src="<?php echo e($coverUrl); ?>"
                                            alt="<?php echo e($vehicle->marca); ?> <?php echo e($vehicle->modelo); ?>"
                                            class="h-full w-full object-cover transition-transform duration-700 group-hover:scale-110"
                                            loading="lazy"
                                        >
                                    </a>

                                    <div class="flex flex-1 flex-col p-6 border-t border-zinc-800">
                                        <div class="flex items-start justify-between gap-3">
                                            <div>
                                                <p class="text-[0.62rem] font-semibold uppercase tracking-[0.2em] text-zinc-400"><?php echo e($vehicle->año); ?></p>
                                                <h3 class="mt-1 font-display text-2xl font-black uppercase tracking-tight text-zinc-100">
                                                    <?php echo e($vehicle->marca); ?> <?php echo e($vehicle->modelo); ?>

                                                </h3>
                                            </div>
                                        </div>

                                        <p class="mt-3 text-2xl font-black text-lime-400"><?php echo e($formatPrice($vehicle->precio)); ?> €</p>

                                        <div class="mt-4 grid grid-cols-2 gap-2 text-xs text-zinc-400">
                                            <span class="inline-flex items-center gap-1.5 rounded-md border border-zinc-800 bg-zinc-950/60 px-2 py-1">
                                                <span class="text-zinc-600">Motor</span>
                                                <span class="text-zinc-200"><?php echo e(\Illuminate\Support\Str::limit($vehicle->motor, 18)); ?></span>
                                            </span>
                                            <span class="inline-flex items-center gap-1.5 rounded-md border border-zinc-800 bg-zinc-950/60 px-2 py-1">
                                                <span class="text-zinc-600">Trans.</span>
                                                <span class="text-zinc-200"><?php echo e($transmisionLabel($vehicle->transmision)); ?></span>
                                            </span>
                                            <span class="inline-flex items-center gap-1.5 rounded-md border border-zinc-800 bg-zinc-950/60 px-2 py-1">
                                                <span class="text-zinc-600">Color</span>
                                                <span class="text-zinc-200"><?php echo e($vehicle->color); ?></span>
                                            </span>
                                            <span class="inline-flex items-center gap-1.5 rounded-md border border-zinc-800 bg-zinc-950/60 px-2 py-1">
                                                <span class="text-zinc-600">Fotos</span>
                                                <span class="text-zinc-200"><?php echo e($vehicle->images->count()); ?></span>
                                            </span>
                                        </div>

                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(trim((string) $vehicle->detalles) !== ''): ?>
                                            <p class="mt-4 text-sm leading-relaxed text-zinc-400">
                                                <?php echo e(\Illuminate\Support\Str::limit(strip_tags($vehicle->detalles), 110)); ?>

                                            </p>
                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                                        <a href="<?php echo e(route('vehiculos.show', $vehicle)); ?>" class="mt-auto inline-flex items-center justify-center gap-2 rounded-full border border-lime-500/40 bg-lime-500/10 px-5 py-2.5 text-xs font-semibold uppercase tracking-[0.16em] text-lime-300 transition-all duration-300 hover:bg-lime-500/20 hover:text-lime-200 mt-5">
                                            Ver detalle
                                        </a>
                                    </div>
                                </article>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($vehicles->hasPages()): ?>
                        <div class="mt-10">
                            <?php echo e($vehicles->links('vendor.pagination.dark')); ?>

                        </div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
            </section>
        </main>

        <?php echo $__env->make('partials.public.footer', [
            'socialLinks' => $socialLinks,
            'contactEmail' => $contactEmail ?? '',
            'contactPhone' => $contactPhone ?? '',
            'contactPhoneHref' => $contactPhoneHref ?? '',
            'isHome' => false,
        ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    </body>
</html><?php /**PATH /var/www/html/resources/views/public/venta-vehiculos.blade.php ENDPATH**/ ?>