<?php

namespace App\Providers;

use App\Services\Branding;
use App\Services\MediaStorage;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->scoped(Branding::class, fn (): Branding => new Branding(
            $this->app->make(MediaStorage::class),
        ));
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        View::composer('*', function ($view): void {
            $logoUrl = app(Branding::class)->logoUrl();

            $view->with('siteLogoUrl', $logoUrl);
            $view->with('siteFaviconUrl', $logoUrl);
        });

        // 1. Detectar el host del túnel dinámicamente y forzar la URL base con HTTPS
        if (request()->hasHeader('X-Forwarded-Host')) {
            URL::forceRootUrl('https://'.request()->header('X-Forwarded-Host'));
        }

        // 2. Forzar esquemas de assets y paginación a HTTPS si viene de un túnel
        if (request()->hasHeader('X-Forwarded-Proto') && request()->header('X-Forwarded-Proto') === 'https') {
            URL::forceScheme('https');
        }
    }
}
