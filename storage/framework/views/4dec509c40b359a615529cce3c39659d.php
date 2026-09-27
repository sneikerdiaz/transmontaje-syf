<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
        <link rel="icon" type="image/png" href="<?php echo e($siteFaviconUrl ?? asset('logo_solo.png')); ?>">

        <title><?php echo e(config('app.name', 'Urban Drive Garage SL')); ?></title>

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Rajdhani:wght@500;600;700&family=Sora:wght@400;500;600;700;800&display=swap" rel="stylesheet">

        <!-- Scripts -->
        <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
    </head>
    <body class="min-h-screen bg-gradient-to-br from-brand-fog via-white to-brand-cloud font-ui text-brand-ink antialiased">
        <div class="relative flex min-h-screen flex-col items-center justify-center px-4 py-10">
            <div class="pointer-events-none absolute inset-0 overflow-hidden">
                <div class="absolute -left-20 top-16 h-56 w-56 rounded-full bg-brand-emerald/12 blur-3xl"></div>
                <div class="absolute right-0 top-1/3 h-64 w-64 rounded-full bg-brand-forest/30 blur-3xl"></div>
                <div class="absolute inset-0 bg-industrial-grid bg-grid-md opacity-40"></div>
            </div>

            <div class="relative w-full max-w-md">
                <a href="/" wire:navigate class="mx-auto mb-6 flex w-fit items-center gap-3" aria-label="Ir al inicio de Urban Drive Garage SL">
                    <img
                        src="<?php echo e($siteLogoUrl ?? asset('logo_solo.png')); ?>"
                        alt="Logo Urban Drive Garage SL"
                        class="h-16 w-16 object-contain rounded-xl border border-brand-stone-deep/40 bg-white p-2 shadow-float"
                        onerror="this.onerror=null;this.src='<?php echo e(asset('logo_solo.png')); ?>';"
                    >
                    <div>
                        <p class="font-display text-4xl font-semibold leading-none text-brand-ink">Urban Drive Garage SL</p>
                        <p class="mt-1 text-[0.65rem] font-semibold uppercase tracking-[0.22em] text-brand-ink-soft">Mantenimiento y reparacion de vehiculos</p>
                    </div>
                </a>

                <div class="overflow-hidden rounded-2xl border border-brand-stone/80 bg-white/90 px-6 py-7 shadow-panel backdrop-blur-sm sm:px-8">
                    <div class="mb-6 border-b border-brand-stone/70 pb-4">
                        <h1 class="font-display text-3xl font-semibold text-brand-ink">Acceso tecnico seguro</h1>
                        <p class="mt-2 text-sm text-brand-ink-soft">
                            Gestiona contenido y comunicaciones corporativas de Urban Drive Garage SL.
                        </p>
                    </div>

                    <?php echo e($slot); ?>

                </div>
            </div>
        </div>
    </body>
</html>
<?php /**PATH /var/www/html/resources/views/layouts/guest.blade.php ENDPATH**/ ?>