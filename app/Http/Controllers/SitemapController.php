<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function index(): Response
    {
        $pages = collect([
            route('home'),
            route('tsyf.empresa'),
            route('tsyf.obra-publica'),
            route('tsyf.areas'),
            route('tsyf.proyectos'),
            route('tsyf.notas-prensa'),
            route('tsyf.capacidad'),
            route('tsyf.calidad'),
            route('tsyf.obra-privada'),
            route('tsyf.trabajo'),
            route('tsyf.contacto'),
        ]);

        $projects = Project::query()->latest('id')->get(['id', 'slug', 'updated_at'])
            ->map(fn (Project $project) => [
                'url' => route('tsyf.proyecto', $project->slug),
                'lastmod' => $project->updated_at?->toAtomString(),
            ]);

        return response()
            ->view('sitemap', [
                'pages' => $pages,
                'projects' => $projects,
                'lastmod' => now()->toAtomString(),
            ])
            ->header('Content-Type', 'application/xml; charset=UTF-8');
    }

    public function robots(): Response
    {
        if (config('seo.noindex')) {
            return response("User-agent: *\nDisallow: /\n", 200)
                ->header('Content-Type', 'text/plain; charset=UTF-8');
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
            'Disallow: /storage/private',
            '',
            'Sitemap: '.url('/sitemap.xml'),
            '',
        ];

        return response(implode("\n", $lines), 200)
            ->header('Content-Type', 'text/plain; charset=UTF-8');
    }
}
