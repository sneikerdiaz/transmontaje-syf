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

        // En produccion todos los enlaces y assets deben usar HTTPS.
        // El host se resuelve con APP_URL + TrustProxies, no con cabeceras
        // X-Forwarded-* sin validar (riesgo de host header injection).
        if ($this->app->environment('production')) {
            URL::forceScheme('https');
        }
    }
}
