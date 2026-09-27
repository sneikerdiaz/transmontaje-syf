<?php

namespace App\Http\Controllers;

use App\Models\GalleryImage;
use App\Models\PageImage;
use App\Models\Post;
use App\Models\ServiceImage;
use App\Models\SiteContent;
use App\Models\Vehicle;
use App\Models\Work;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class PublicController extends Controller
{
    public function galeria(): View
    {
        $images = GalleryImage::query()->orderBy('sort_order')->orderBy('id')->get();
        $layoutData = $this->publicLayoutData();

        return view('public.galeria', array_merge($layoutData, compact('images')));
    }

    public function ventaVehiculos(Request $request): View
    {
        $q = trim((string) $request->query('q'));

        $vehicles = Vehicle::query()
            ->with(['images' => fn ($query) => $query->orderBy('sort_order')->orderBy('id')])
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($builder) use ($q) {
                    $builder->where('marca', 'like', "%{$q}%")
                        ->orWhere('modelo', 'like', "%{$q}%");
                });
            })
            ->latest()
            ->paginate(9)
            ->withQueryString();

        $layoutData = $this->publicLayoutData();

        return view('public.venta-vehiculos', array_merge($layoutData, compact('vehicles', 'q')));
    }

    public function showVehicle(Vehicle $vehicle): View
    {
        $vehicle->load(['images' => fn ($query) => $query->orderBy('sort_order')->orderBy('id')]);
        $layoutData = $this->publicLayoutData();

        return view('public.vehiculo-show', array_merge($layoutData, compact('vehicle')));
    }

    public function servicios(): View
    {
        $images = ServiceImage::query()->orderBy('sort_order')->orderBy('id')->get();
        $layoutData = $this->publicLayoutData();

        $defaultServices = [
            [
                'category' => 'Mecánica',
                'title' => 'Mecánica integral',
                'description' => 'Motor, frenos, suspensión, dirección y transmisión con protocolos de revisión por etapas.',
                'image' => 'https://dummyimage.com/800x600/0a0a0a/84cc16.png&text=Mecánica',
            ],
            [
                'category' => 'Diagnóstico',
                'title' => 'Diagnóstico digital',
                'description' => 'Escáneres avanzados y analítica técnica para detectar fallos con exactitud y reducir tiempos.',
                'image' => 'https://dummyimage.com/800x600/0a0a0a/84cc16.png&text=Diagnóstico',
            ],
            [
                'category' => 'Mantenimiento',
                'title' => 'Mantenimiento preventivo',
                'description' => 'Planes personalizados según fabricante para optimizar consumo, emisiones y vida útil.',
                'image' => 'https://dummyimage.com/800x600/0a0a0a/84cc16.png&text=Mantenimiento',
            ],
        ];

        $commitments = [
            ['label' => 'Precisión', 'title' => 'Diagnóstico exacto', 'description' => 'Tecnología de vanguardia para identificar el problema a la primera.'],
            ['label' => 'Transparencia', 'title' => 'Presupuestos claros', 'description' => 'Informamos cada paso y coste antes de intervenir, sin sorpresas.'],
            ['label' => 'Garantía', 'title' => 'Trabajo respaldado', 'description' => 'Todos nuestros servicios estan garantizados'],
            ['label' => 'Sostenibilidad', 'title' => 'Movilidad responsable', 'description' => 'Optimizamos recursos y emisiones en cada intervención.'],
        ];

        return view('public.servicios', array_merge($layoutData, compact('images', 'defaultServices', 'commitments')));
    }

    public function reparaciones(): View
    {
        $layoutData = $this->publicLayoutData();

        $repairAreas = [
            ['category' => 'Motor', 'title' => 'Reparación de motor', 'description' => 'Fugas, sobrecalentamientos, pérdida de potencia y reconstrucción de componentes internos.'],
            ['category' => 'Frenos', 'title' => 'Sistema de frenos', 'description' => 'Pastillas, discos, bombas y ABS para una frenada segura y firme en todo momento.'],
            ['category' => 'Suspensión', 'title' => 'Suspensión y dirección', 'description' => 'Amortiguadores, rótulas, bujes y alineación para un manejo estable y confortable.'],
            ['category' => 'Transmisión', 'title' => 'Transmisión', 'description' => 'Caja de cambios, embrague y diferencial con ajustes y sustituciones precisas.'],
            ['category' => 'Electricidad', 'title' => 'Sistema eléctrico', 'description' => 'Alternador, batería, arranque y electrónica de a bordo con diagnóstico digital.'],
            ['category' => 'Climatización', 'title' => 'Climatización', 'description' => 'Aire acondicionado, carga de gas y reparación de circuitos de refrigeración.'],
        ];

        $repairSteps = [
            ['label' => '01', 'title' => 'Diagnóstico', 'description' => 'Localizamos el origen del fallo con tecnología avanzada y sin destrozar.'],
            ['label' => '02', 'title' => 'Presupuesto', 'description' => 'Te informamos del coste y del tiempo antes de intervenir, sin sorpresas.'],
            ['label' => '03', 'title' => 'Reparación', 'description' => 'Ejecutamos la reparación con piezas de calidad y técnicos especializados.'],
            ['label' => '04', 'title' => 'Verificación', 'description' => 'Probamos cada sistema y te entregamos tu vehiculo con la garantia que nos identifica.'],
        ];

        $works = Work::query()
            ->with(['images' => fn ($query) => $query->orderBy('sort_order')->orderBy('id')])
            ->where('tipo', 'reparacion')
            ->latest()
            ->paginate(9);

        return view('public.reparaciones', array_merge($layoutData, compact('repairAreas', 'repairSteps', 'works')));
    }

    public function chapaYPintura(): View
    {
        $layoutData = $this->publicLayoutData();

        $bodyAreas = [
            ['category' => 'Chapa', 'title' => 'Reparación de chapa', 'description' => 'Golpes, abolladuras y daños estructurales corregidos con técnicas de estirado y relleno.'],
            ['category' => 'Pintura', 'title' => 'Pintado integral', 'description' => 'Repintado completo con cabina, color exacto y barniz de alta resistencia.'],
            ['category' => 'Color', 'title' => 'Igualación de color', 'description' => 'Fórmulas y herramientas de colorimetría para un acabado invisible al ojo.'],
            ['category' => 'Desabollado', 'title' => 'Desabollado sin pintura', 'description' => 'Eliminación de bollos con acceso por detrás, conservando la pintura original.'],
            ['category' => 'Ópticas', 'title' => 'Sustitución de elementos', 'description' => 'Paragolpes, retrovisores y piezas de carrocería con ajuste y montaje perfectos.'],
            ['category' => 'Pulido', 'title' => 'Pulido y abrillantado', 'description' => 'Eliminación de rayaduras y recuperación del brillo original de la carrocería.'],
        ];

        $bodyCommitments = [
            ['label' => 'Color exacto', 'title' => 'Acabado invisible', 'description' => 'Igualación por colorimetría para que la reparación pase desapercibida.'],
            ['label' => 'Calidad', 'title' => 'Materiales premium', 'description' => 'Pinturas y barnices de primeras marcas con máxima resistencia.'],
            ['label' => 'Garantía', 'title' => 'Trabajo respaldado', 'description' => 'Todos nuestros trabajos de chapa y pintura estan garantizados.'],
            ['label' => 'Plazos', 'title' => 'Entrega puntual', 'description' => 'Planificamos cada trabajo para entregarte el vehículo en el tiempo acordado.'],
        ];

        $works = Work::query()
            ->with(['images' => fn ($query) => $query->orderBy('sort_order')->orderBy('id')])
            ->where('tipo', 'chapa_pintura')
            ->latest()
            ->paginate(9);

        return view('public.chapa-pintura', array_merge($layoutData, compact('bodyAreas', 'bodyCommitments', 'works')));
    }

    public function showWork(Work $work): View
    {
        $work->load(['images' => fn ($query) => $query->orderBy('sort_order')->orderBy('id')]);
        $layoutData = $this->publicLayoutData();

        return view('public.trabajo-show', array_merge($layoutData, compact('work')));
    }

    /**
     * @return array{recentPosts: Collection<int, Post>, siteContent: array<string, mixed>, socialLinks: array<int, array{label: string, url: string}>, pageImages: array<string, string>, contactEmail: string, contactPhone: string, contactPhoneHref: string}
     */
    private function publicLayoutData(): array
    {
        $recentPosts = Post::query()
            ->with([
                'images' => fn ($query) => $query->orderBy('sort_order')->orderBy('id'),
            ])
            ->latest()
            ->take(3)
            ->get();

        $siteContent = SiteContent::defaults();
        $pageImages = PageImage::defaultUrls();

        if (Schema::hasTable('site_contents')) {
            $content = SiteContent::query()->first();

            if ($content) {
                $siteContent = array_merge($siteContent, $content->only(array_keys($siteContent)));
            }
        }

        if (Schema::hasTable('page_images')) {
            $storedImages = PageImage::query()
                ->whereIn('key', PageImage::keys())
                ->pluck('path', 'key');

            foreach (PageImage::keys() as $key) {
                $path = trim((string) ($storedImages[$key] ?? ''));

                if ($path !== '') {
                    $pageImages[$key] = asset('storage/'.$path);
                }
            }
        }

        $socialLinks = [
            'facebook' => ['label' => 'Facebook', 'url' => trim((string) ($siteContent['facebook_url'] ?? ''))],
            'twitter' => ['label' => 'Twitter', 'url' => trim((string) ($siteContent['twitter_url'] ?? ''))],
            'instagram' => ['label' => 'Instagram', 'url' => trim((string) ($siteContent['instagram_url'] ?? ''))],
            'youtube' => ['label' => 'YouTube', 'url' => trim((string) ($siteContent['youtube_url'] ?? ''))],
        ];

        $socialLinks = array_filter($socialLinks, fn (array $social) => $social['url'] !== '');

        $contactEmail = trim((string) ($siteContent['contact_email'] ?? ''));
        $contactPhone = trim((string) ($siteContent['contact_phone'] ?? ''));
        $contactPhoneHref = $contactPhone !== '' ? preg_replace('/[^0-9+]/', '', $contactPhone) : '';

        return [
            'recentPosts' => $recentPosts,
            'siteContent' => $siteContent,
            'socialLinks' => array_values($socialLinks),
            'pageImages' => $pageImages,
            'contactEmail' => $contactEmail,
            'contactPhone' => $contactPhone,
            'contactPhoneHref' => $contactPhoneHref,
        ];
    }
}
