<?php
    $isHome = $isHome ?? false;
    $queryValue = $queryValue ?? '';

    // Auto-suficiencia: contacto corporativo leído del contenido del sitio.
    if (!isset($contactEmail, $contactPhone, $contactPhoneHref)) {
        $siteContentData = \App\Models\SiteContent::defaults();

        try {
            if (\Illuminate\Support\Facades\Schema::hasTable('site_contents')) {
                $row = \App\Models\SiteContent::query()->first();

                if ($row) {
                    $siteContentData = array_merge($siteContentData, $row->only(array_keys($siteContentData)));
                }
            }
        } catch (\Throwable $e) {
            // silencioso: fallback a defaults vacíos
        }

        $contactEmail = trim((string) ($siteContentData['contact_email'] ?? ''));
        $contactPhone = trim((string) ($siteContentData['contact_phone'] ?? ''));
        $contactPhoneHref = $contactPhone !== '' ? preg_replace('/[^0-9+]/', '', $contactPhone) : '';
    }
?>

<header class="sticky top-0 z-50 border-b border-brand-royal/40 bg-brand-navy text-white shadow-[0_10px_24px_rgba(11,37,64,0.45)]" data-ptm-header>
    
    <div class="mx-auto flex w-full max-w-7xl items-center gap-3 px-6 py-3 lg:px-8">
        <a href="<?php echo e(route('home')); ?>" class="inline-flex items-center gap-3" aria-label="Ir a inicio de TRANSMONTAJE SYF">
            <img
                src="<?php echo e($siteLogoUrl ?? asset('logo_solo.png')); ?>"
                alt="Logo TRANSMONTAJE SYF"
                class="h-12 w-12 rounded-lg border border-brand-sky/50 bg-white p-1.5 object-contain shadow-[0_0_18px_rgba(201,134,45,0.15)]"
                onerror="this.onerror=null;this.src='<?php echo e(asset('logo_solo.png')); ?>';"
            >
            <div>
                <p class="font-display text-2xl font-semibold uppercase leading-none tracking-tight text-white">Transmontaje SYF</p>
                <p class="mt-1 text-[0.6rem] font-semibold uppercase tracking-[0.24em] text-brand-concrete-light">Construimos para lo público</p>
            </div>
        </a>

        <div class="ml-auto hidden items-center gap-5 text-xs lg:flex">
            <div class="hidden items-center gap-2 text-brand-smoke xl:flex">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true" class="h-4 w-4 text-brand-sky">
                    <path d="M4 4H9L11 9L8.5 10.5C9.9 13.2 10.8 14.1 13.5 15.5L15 13L20 15V20C20 20.6 19.6 21 19 21C10.2 20.7 3.3 13.8 3 5C3 4.4 3.4 4 4 4Z" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
                <a href="tel:<?php echo e($contactPhoneHref); ?>" class="font-bold tracking-wider text-white transition-colors duration-300 hover:text-brand-accent"><?php echo e($contactPhone); ?></a>
            </div>

            <div class="hidden items-center gap-2 text-brand-smoke md:flex">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true" class="h-4 w-4 text-brand-sky">
                    <path d="M4 4H20C20.6 4 21 4.4 21 5V19C21 19.6 20.6 20 20 20H4C3.4 20 3 19.6 3 19V5C3 4.4 3.4 4 4 4Z M3 7L12 13L21 7" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
                <a href="mailto:<?php echo e($contactEmail); ?>" class="font-semibold transition-colors duration-300 hover:text-brand-accent"><?php echo e($contactEmail); ?></a>
            </div>

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(Route::has('login')): ?>
                <div>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(auth()->guard()->check()): ?>
                        <a href="<?php echo e(url('/dashboard')); ?>" class="inline-flex items-center rounded-md border border-brand-sky/50 bg-white/5 px-4 py-2 text-xs font-bold uppercase tracking-wider text-white transition-all duration-300 hover:bg-white/10">Panel</a>
                    <?php else: ?>
                        <a href="<?php echo e(route('login')); ?>" class="inline-flex items-center rounded-md border border-brand-sky/50 bg-transparent px-4 py-2 text-xs font-bold uppercase tracking-wider text-brand-sky transition-all duration-300 hover:bg-white/10">Ingresar</a>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>

        <button
            type="button"
            class="ml-auto inline-flex h-10 w-10 items-center justify-center rounded-lg border border-brand-sky/50 bg-white/5 text-white transition-colors duration-300 hover:bg-white/10 lg:hidden"
            aria-label="Abrir menu"
            aria-expanded="false"
            aria-controls="tsyf-mobile-menu"
            data-ptm-nav-toggle
        >
            <span class="sr-only">Abrir menu</span>
            <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" class="h-5 w-5" data-ptm-nav-icon-open>
                <path d="M4 7H20M4 12H20M4 17H20" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
            </svg>
            <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" class="hidden h-5 w-5" data-ptm-nav-icon-close>
                <path d="M6 6L18 18M18 6L6 18" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
            </svg>
        </button>
    </div>

    
    <nav class="hidden border-t border-white/10 bg-brand-royal/40 lg:block" aria-label="Navegacion principal">
        <div class="mx-auto flex w-full max-w-7xl items-center justify-between gap-2 px-6 py-0 lg:px-8">
            <a href="<?php echo e($isHome ? '#top' : route('home')); ?>" class="whitespace-nowrap border-b-2 border-transparent py-3 text-[0.72rem] font-bold uppercase tracking-[0.12em] text-brand-smoke transition-all duration-300 hover:border-brand-accent hover:text-white">Inicio</a>
            <a href="<?php echo e(route('tsyf.empresa')); ?>" class="whitespace-nowrap border-b-2 border-transparent py-3 text-[0.72rem] font-bold uppercase tracking-[0.12em] text-brand-smoke transition-all duration-300 hover:border-brand-accent hover:text-white">Empresa</a>
            <a href="<?php echo e(route('tsyf.obra-publica')); ?>" class="whitespace-nowrap border-b-2 border-transparent py-3 text-[0.72rem] font-bold uppercase tracking-[0.12em] text-brand-smoke transition-all duration-300 hover:border-brand-accent hover:text-white">Obra pública</a>
            <a href="<?php echo e(route('tsyf.areas')); ?>" class="whitespace-nowrap border-b-2 border-transparent py-3 text-[0.72rem] font-bold uppercase tracking-[0.12em] text-brand-smoke transition-all duration-300 hover:border-brand-accent hover:text-white">Áreas de actuación</a>
            <a href="<?php echo e(route('tsyf.proyectos')); ?>" class="whitespace-nowrap border-b-2 border-transparent py-3 text-[0.72rem] font-bold uppercase tracking-[0.12em] text-brand-smoke transition-all duration-300 hover:border-brand-accent hover:text-white">Proyectos</a>
            <a href="<?php echo e(route('tsyf.notas-prensa')); ?>" class="whitespace-nowrap border-b-2 border-transparent py-3 text-[0.72rem] font-bold uppercase tracking-[0.12em] text-brand-smoke transition-all duration-300 hover:border-brand-accent hover:text-white">Notas de prensa</a>
            <a href="<?php echo e(route('tsyf.capacidad')); ?>" class="whitespace-nowrap border-b-2 border-transparent py-3 text-[0.72rem] font-bold uppercase tracking-[0.12em] text-brand-smoke transition-all duration-300 hover:border-brand-accent hover:text-white">Capacidad técnica</a>
            <a href="<?php echo e(route('tsyf.calidad')); ?>" class="whitespace-nowrap border-b-2 border-transparent py-3 text-[0.72rem] font-bold uppercase tracking-[0.12em] text-brand-smoke transition-all duration-300 hover:border-brand-accent hover:text-white">Calidad y medio ambiente</a>
            <a href="<?php echo e(route('tsyf.obra-privada')); ?>" class="whitespace-nowrap border-b-2 border-transparent py-3 text-[0.72rem] font-bold uppercase tracking-[0.12em] text-brand-smoke transition-all duration-300 hover:border-brand-accent hover:text-white">Obra privada</a>
            <a href="<?php echo e(route('tsyf.grupo')); ?>" class="whitespace-nowrap border-b-2 border-transparent py-3 text-[0.72rem] font-bold uppercase tracking-[0.12em] text-brand-smoke transition-all duration-300 hover:border-brand-accent hover:text-white">Grupo SYF</a>
            <a href="<?php echo e(route('tsyf.trabajo')); ?>" class="whitespace-nowrap border-b-2 border-transparent py-3 text-[0.72rem] font-bold uppercase tracking-[0.12em] text-brand-smoke transition-all duration-300 hover:border-brand-accent hover:text-white">Trabaja con nosotros</a>
            <a href="<?php echo e(route('tsyf.contacto')); ?>" class="whitespace-nowrap border-b-2 border-transparent py-3 text-[0.72rem] font-bold uppercase tracking-[0.12em] text-brand-accent transition-all duration-300 hover:border-brand-accent hover:text-white">Contacto</a>
        </div>
    </nav>

    
    <div id="tsyf-mobile-menu" class="border-t border-white/10 bg-brand-navy/97 px-6 py-5 backdrop-blur lg:hidden" data-ptm-mobile-menu hidden>
        <div class="mx-auto w-full max-w-7xl space-y-5">
            <nav class="grid gap-3 text-xs font-semibold uppercase tracking-[0.14em] text-brand-smoke" aria-label="Navegacion movil">
                <a href="<?php echo e($isHome ? '#top' : route('home')); ?>" class="transition-colors duration-300 hover:text-white">Inicio</a>
                <a href="<?php echo e(route('tsyf.empresa')); ?>" class="transition-colors duration-300 hover:text-white">Empresa</a>
                <a href="<?php echo e(route('tsyf.obra-publica')); ?>" class="transition-colors duration-300 hover:text-white">Obra pública</a>
                <a href="<?php echo e(route('tsyf.areas')); ?>" class="transition-colors duration-300 hover:text-white">Áreas de actuación</a>
                <a href="<?php echo e(route('tsyf.proyectos')); ?>" class="transition-colors duration-300 hover:text-white">Proyectos</a>
                <a href="<?php echo e(route('tsyf.notas-prensa')); ?>" class="transition-colors duration-300 hover:text-white">Notas de prensa</a>
                <a href="<?php echo e(route('tsyf.capacidad')); ?>" class="transition-colors duration-300 hover:text-white">Capacidad técnica</a>
                <a href="<?php echo e(route('tsyf.calidad')); ?>" class="transition-colors duration-300 hover:text-white">Calidad y medio ambiente</a>
                <a href="<?php echo e(route('tsyf.obra-privada')); ?>" class="transition-colors duration-300 hover:text-white">Obra privada</a>
                <a href="<?php echo e(route('tsyf.grupo')); ?>" class="transition-colors duration-300 hover:text-white">Grupo SYF</a>
                <a href="<?php echo e(route('tsyf.trabajo')); ?>" class="transition-colors duration-300 hover:text-white">Trabaja con nosotros</a>
                <a href="<?php echo e(route('tsyf.contacto')); ?>" class="transition-colors duration-300 hover:text-white">Contacto</a>
            </nav>

            <div class="flex flex-wrap items-center gap-3 pt-1">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($contactPhone !== '' && $contactPhoneHref !== ''): ?>
                    <a href="tel:<?php echo e($contactPhoneHref); ?>" class="inline-flex items-center rounded-md border border-brand-sky/50 bg-white/5 px-4 py-2 text-xs font-bold uppercase tracking-wider text-white"><?php echo e($contactPhone); ?></a>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($contactEmail !== ''): ?>
                    <a href="mailto:<?php echo e($contactEmail); ?>" class="inline-flex items-center rounded-md border border-brand-sky/50 bg-white/5 px-4 py-2 text-xs font-bold uppercase tracking-wider text-brand-sky"><?php echo e($contactEmail); ?></a>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(Route::has('login')): ?>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(auth()->guard()->check()): ?>
                        <a href="<?php echo e(url('/dashboard')); ?>" class="inline-flex items-center rounded-md border border-brand-sky/50 bg-white/5 px-4 py-2 text-xs font-bold uppercase tracking-wider text-white">Panel</a>
                    <?php else: ?>
                        <a href="<?php echo e(route('login')); ?>" class="inline-flex items-center rounded-md border border-brand-sky/50 bg-transparent px-4 py-2 text-xs font-bold uppercase tracking-wider text-brand-sky">Ingresar</a>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
        </div>
    </div>
</header><?php /**PATH /var/www/html/resources/views/partials/public/header.blade.php ENDPATH**/ ?>