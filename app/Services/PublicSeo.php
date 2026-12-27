<?php

namespace App\Services;

use Illuminate\Http\Request;

final class PublicSeo
{
    /** Exact canonical site; do not infer production from the incoming host. */
    public const ORIGIN = 'https://grupotransmontaje.com';

    /** Public GET routes only. Administrative pages remain excluded. */
    public const PAGE_ROUTES = [
        'home', 'tsyf.empresa', 'tsyf.obra-publica', 'tsyf.areas',
        'tsyf.proyectos', 'tsyf.notas-prensa', 'tsyf.capacidad',
        'tsyf.calidad', 'tsyf.obra-privada', 'tsyf.trabajo', 'tsyf.contacto',
        'legal.notice', 'legal.privacy', 'legal.cookies',
    ];

    public static function enabled(Request $request): bool
    {
        return app()->environment('production')
            && config('seo.noindex', true) === false
            && config('seo.legal_review_approved', false) === true
            && $request->isSecure()
            && $request->getHost() === 'grupotransmontaje.com';
    }

    public static function indexable(Request $request): bool
    {
        $route = $request->route()?->getName();

        return self::enabled($request)
            && in_array($request->method(), ['GET', 'HEAD'], true)
            && in_array($route, [...self::PAGE_ROUTES, 'tsyf.proyecto'], true);
    }

    /** Canonical URL strips tracking parameters, but retains meaningful pagination. */
    public static function canonical(Request $request): string
    {
        $path = $request->getPathInfo();
        $url = self::ORIGIN.($path === '/' ? '/' : rtrim($path, '/'));
        $page = $request->query('page');

        if ($request->routeIs('tsyf.proyectos') && is_scalar($page)
            && preg_match('/^[1-9][0-9]{0,5}$/D', (string) $page)
            && (int) $page > 1) {
            $url .= '?page='.(int) $page;
        }

        return $url;
    }

    public static function routeUrl(string $name, mixed $parameters = []): string
    {
        return self::ORIGIN.route($name, $parameters, absolute: false);
    }
}
