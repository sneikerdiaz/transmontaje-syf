<?php
    $isHome = $isHome ?? false;
    $topHref = $isHome ? '#top' : route('home').'#top';

    // Auto-suficiencia: si la vista huésped no pasó los datos de contacto,
    // se leen del contenido del sitio (siempre que la tabla exista).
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

<footer class="border-t border-brand-royal/60 bg-brand-navy text-white">
    <div class="mx-auto grid w-full max-w-7xl gap-10 px-6 py-16 lg:grid-cols-[1.1fr_0.9fr] lg:px-8">
        <section class="space-y-6">
            <div class="flex items-center gap-3">
                <img
                    src="<?php echo e($siteLogoUrl ?? asset('logo_solo.png')); ?>"
                    alt="Logo TRANSMONTAJE SYF"
                    class="h-12 w-12 rounded-lg border border-brand-sky/50 bg-white p-1.5 object-contain"
                    onerror="this.onerror=null;this.src='<?php echo e(asset('logo_solo.png')); ?>';"
                >
                <div>
                    <p class="font-display text-3xl font-semibold uppercase leading-none tracking-tight text-white">Transmontaje SYF</p>
                    <p class="mt-1 text-[0.62rem] font-semibold uppercase tracking-[0.24em] text-brand-concrete-light">Construimos para lo público</p>
                </div>
            </div>

            <p class="max-w-xl text-sm leading-relaxed text-brand-smoke">
                Constructora especializada en obra pública al servicio de Administraciones, organismos y
                direcciones facultativas. Ejecutamos colegios, depuradoras, carreteras, hospitales y
                equipamientos con plena sujeción a los pliegos de contratación pública.
            </p>

            <ul class="space-y-2 text-sm text-brand-smoke">
                <li class="flex items-start gap-2">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true" class="mt-0.5 h-4 w-4 shrink-0 text-brand-sky">
                        <path d="M12 21C12 21 19 14.7 19 9.5C19 5.6 15.9 3 12 3C8.1 3 5 5.6 5 9.5C5 14.7 12 21 12 21Z" stroke-linecap="round" stroke-linejoin="round"/>
                        <circle cx="12" cy="9.5" r="2.4" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    <span>Pol. Industrial Les Fonts · 08227 Terrassa (Barcelona)</span>
                </li>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($contactEmail !== ''): ?>
                    <li class="flex items-center gap-2">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true" class="h-4 w-4 shrink-0 text-brand-sky">
                            <path d="M4 4H20C20.6 4 21 4.4 21 5V19C21 19.6 20.6 20 20 20H4C3.4 20 3 19.6 3 19V5C3 4.4 3.4 4 4 4Z M3 7L12 13L21 7" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                        <a href="mailto:<?php echo e($contactEmail); ?>" class="transition-colors duration-300 hover:text-white"><?php echo e($contactEmail); ?></a>
                    </li>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($contactPhone !== '' && $contactPhoneHref !== ''): ?>
                    <li class="flex items-center gap-2">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true" class="h-4 w-4 shrink-0 text-brand-sky">
                            <path d="M4 4H9L11 9L8.5 10.5C9.9 13.2 10.8 14.1 13.5 15.5L15 13L20 15V20C20 20.6 19.6 21 19 21C10.2 20.7 3.3 13.8 3 5C3 4.4 3.4 4 4 4Z" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                        <a href="tel:<?php echo e($contactPhoneHref); ?>" class="transition-colors duration-300 hover:text-white"><?php echo e($contactPhone); ?></a>
                    </li>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </ul>
        </section>

        <nav class="space-y-6" aria-label="Navegacion secundaria">
            <h2 class="font-display text-3xl font-semibold uppercase tracking-tight text-white">Sitio</h2>
            <div class="grid gap-3 text-xs font-semibold uppercase tracking-[0.16em] text-brand-smoke sm:grid-cols-2">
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
            </div>
        </nav>
    </div>

    <div class="border-t border-white/15">
        <div class="mx-auto flex w-full max-w-7xl flex-col gap-3 px-6 py-5 text-xs text-brand-smoke sm:flex-row sm:items-center sm:justify-between lg:px-8">
            <p>Copyright &copy; <?php echo e(now()->year); ?> TRANSMONTAJE SYF, S.L. Todos los derechos reservados.</p>
            <a href="<?php echo e($topHref); ?>" class="font-semibold uppercase tracking-[0.16em] text-brand-smoke transition-colors duration-300 hover:text-white">Volver arriba &#8593;</a>
        </div>
    </div>
</footer><?php /**PATH /var/www/html/resources/views/partials/public/footer.blade.php ENDPATH**/ ?>