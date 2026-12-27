<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Services\PublicSeo;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function index(Request $request): Response
    {
        $enabled = PublicSeo::enabled($request);
        $pages = $enabled
            ? collect(PublicSeo::PAGE_ROUTES)->map(fn (string $name) => PublicSeo::routeUrl($name))
            : collect();
        $projects = $enabled
            ? Project::query()->latest('id')->get(['id', 'slug', 'updated_at'])
                ->map(fn (Project $project) => [
                    'url' => PublicSeo::routeUrl('tsyf.proyecto', $project->slug),
                    'lastmod' => $project->updated_at?->toAtomString(),
                ])
            : collect();

        return response()
            ->view('sitemap', ['pages' => $pages, 'projects' => $projects])
            ->header('Content-Type', 'application/xml; charset=UTF-8')
            ->header('Cache-Control', 'no-store');
    }

    public function robots(Request $request): Response
    {
        if (! PublicSeo::enabled($request)) {
            return response("User-agent: *\nDisallow: /\n", 200)
                ->header('Content-Type', 'text/plain; charset=UTF-8')
                ->header('Cache-Control', 'no-store');
        }

        $lines = [
            'User-agent: *',
            'Allow: /',
            'Disallow: /admin',
            'Disallow: /login',
            'Disallow: /register',
            'Disallow: /dashboard',
            'Disallow: /profile',
            'Disallow: /content-management',
            'Disallow: /media',
            'Disallow: /storage/private',
            'Disallow: /livewire',
            'Disallow: /forgot-password',
            'Disallow: /reset-password',
            'Disallow: /confirm-password',
            'Disallow: /verify-email',
            '',
            'Sitemap: '.PublicSeo::ORIGIN.'/sitemap.xml',
            '',
        ];

        return response(implode("\n", $lines), 200)
            ->header('Content-Type', 'text/plain; charset=UTF-8')
            ->header('Cache-Control', 'no-store');
    }
}
