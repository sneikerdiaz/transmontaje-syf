<?php

namespace App\Providers;

use App\Models\Post;
use App\Models\SiteContent;
use App\Policies\PostPolicy;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\URL; 

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Gate::policy(Post::class, PostPolicy::class);

        View::composer('*', function (): void {
            $defaultLogoUrl = asset('logos/transmontaje.png');
            $logoUrl = $defaultLogoUrl;

            if (Schema::hasTable('site_contents') && Schema::hasColumn('site_contents', 'logo_path')) {
                $logoPath = trim((string) SiteContent::query()->value('logo_path'));

                if ($logoPath !== '' && Storage::disk('public')->exists($logoPath)) {
                    $logoUrl = asset('storage/'.$logoPath);
                }
            }

            View::share('siteLogoUrl', $logoUrl);
            View::share('siteFaviconUrl', $logoUrl);
        });

        // 1. Detectar el host del túnel dinámicamente y forzar la URL base con HTTPS
        if (request()->hasHeader('X-Forwarded-Host')) {
            URL::forceRootUrl('https://' . request()->header('X-Forwarded-Host'));
        }

        // 2. Forzar esquemas de assets y paginación a HTTPS si viene de un túnel
        if (request()->hasHeader('X-Forwarded-Proto') && request()->header('X-Forwarded-Proto') === 'https') {
            URL::forceScheme('https');
        }
    }
}