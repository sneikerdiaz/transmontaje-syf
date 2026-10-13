<?php

namespace App\Http\Controllers;

use App\Models\PressNote;
use App\Models\Project;
use App\Models\SiteContent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

/**
 * Páginas públicas del sitio TRANSMONTAJE SYF, S.L.
 *
 * Constructora especializada PÚRAMENTE en OBRA PÚBLICA dirigida a
 * Administraciones, organismos y direcciones facultativas.
 * Mensaje: "CONSTRUIMOS PARA LO PÚBLICO".
 *
 * NOTA: Este controlador es específico del look & feel y de la navegación
 * pública de este sitio. La lógica admin/auth NO se toca.
 */
class TransmontajeController extends Controller
{
    public function empresa(): View
    {
        return view('public.tsyf.empresa');
    }

    public function obraPublica(): View
    {
        return view('public.tsyf.obra-publica');
    }

    public function areas(): View
    {
        $areas = [
            ['icon' => 'building', 'title' => 'Rehabilitación y reforma de edificios públicos', 'text' => 'Rehabilitación integral, reforma y adecuación de inmuebles de titularidad pública con mínima afección a los servicios.'],
            ['icon' => 'urban', 'title' => 'Equipamientos municipales', 'text' => 'Edificios y dotaciones para ayuntamientos: mercados, bibliotecas, centros cívicos y dependencias municipales.'],
            ['icon' => 'cultural', 'title' => 'Centros culturales y deportivos', 'text' => 'Centros cívicos, auditorios, museos, polideportivos, piscinas y demás equipamientos culturales y deportivos.'],
            ['icon' => 'road', 'title' => 'Obra civil e infraestructuras', 'text' => 'Carreteras, variantes, pasos superiores, redes de saneamiento y abastecimiento y reposición de servicios.'],
            ['icon' => 'urban', 'title' => 'Urbanización y espacios públicos', 'text' => 'Paseos, avenidas, plazas, parques y movilidad sostenible al servicio del espacio público.'],
            ['icon' => 'access', 'title' => 'Accesibilidad', 'text' => 'Eliminación de barreras arquitectónicas, itinerarios accesibles y adaptación de edificios y entornos públicos.'],
            ['icon' => 'facade', 'title' => 'Fachadas y sistemas SATE', 'text' => 'Revestimientos de fachadas, aislamiento térmico exterior (SATE) y mejora de la envolvente de los edificios.'],
            ['icon' => 'roof', 'title' => 'Cubiertas', 'text' => 'Reparación, sustitución y construcción de cubiertas planas, inclinadas y de nueva ejecución.'],
            ['icon' => 'struct', 'title' => 'Estructuras', 'text' => 'Estructuras de hormigón, acero y madera: cimentaciones, refuerzos y reparación estructural.'],
            ['icon' => 'install', 'title' => 'Instalaciones', 'text' => 'Electricidad, climatización, fontanería, protección contra incendios y otras instalaciones en obra pública.'],
            ['icon' => 'pave', 'title' => 'Pavimentación', 'text' => 'Pavimentos urbanos, acerados, calzadas y reposiciones con criterios de accesibilidad y durabilidad.'],
            ['icon' => 'building', 'title' => 'Adecuación integral de inmuebles', 'text' => 'Acondicionamiento completo de inmuebles públicos para nuevos usos: espacios administrativos y dotacionales.'],
            ['icon' => 'plus', 'title' => 'Actuaciones complementarias', 'text' => 'Demoliciones controladas, vallados, urbanización complementaria y trabajos auxiliares asociados a cada obra.'],
        ];

        return view('public.tsyf.areas-de-actuacion', compact('areas'));
    }

    public function proyectos(): View
    {
        $projects = Project::query()
            ->withCount('pressNotes')
            ->orderBy('sort_order')
            ->orderBy('year', 'desc')
            ->paginate(9);

        return view('public.tsyf.proyectos', compact('projects'));
    }

    public function proyectoShow(Project $project): View
    {
        $project->load('pressNotes');

        return view('public.tsyf.proyecto-show', compact('project'));
    }

    public function notasPrensa(): View
    {
        $notes = PressNote::query()
            ->with('project')
            ->latest('published_at')
            ->get();

        return view('public.tsyf.notas-prensa', compact('notes'));
    }

    public function capacidadTecnica(): View
    {
        return view('public.tsyf.capacidad-tecnica');
    }

    public function calidad(): View
    {
        return view('public.tsyf.calidad-medio-ambiente');
    }

    public function obraPrivada(): View
    {
        return view('public.tsyf.obra-privada');
    }

    public function grupoSyf(): View
    {
        $group = [
            ['name' => 'TRANSMONTAJE SYF, S.L.', 'role' => 'Construcción de obra pública', 'text' => 'Contratista general especializado en licitaciones de Administraciones y organismos públicos.', 'url' => null],
            ['name' => 'S & F GLOBAL CAPITAL', 'role' => 'Holding empresarial', 'text' => 'Cartera y estrategia corporativa del Grupo SYF.', 'url' => null],
            ['name' => 'GESTIÓN DE ACTIVOS SYF, S.L.', 'role' => 'Sociedad patrimonialista', 'text' => 'Administración y puesta en valor del patrimonio inmobiliario del grupo.', 'url' => 'https://www.gestiondeactivossyf.com'],
            ['name' => 'SUTESYF', 'role' => 'Suministros técnicos B2B', 'text' => 'Proveedor técnico de ferretería y materiales para profesionales.', 'url' => 'https://www.sutesyf.com'],
            ['name' => 'SEFAM', 'role' => 'Fabricación de mobiliario', 'text' => 'Fabricación y montaje de mobiliario a medida para equipamientos públicos y privados.', 'url' => 'https://www.sefam-mobiliario.com'],
            ['name' => 'PROJECT TRAVEL MANAGER SL', 'role' => 'Gestión de alojamientos', 'text' => 'Desarrollo y gestión operativa de alojamientos turísticos.', 'url' => 'https://www.projecttravelmanager.com'],
        ];

        return view('public.tsyf.grupo-syf', compact('group'));
    }

    public function trabajaConNosotros(): View
    {
        $positions = [
            ['icon' => 'engineer', 'title' => 'Jefe/a de obra', 'text' => 'Dirección de ejecución de obras de edificación y obra civil. Experiencia en sector público.', 'place' => 'Barcelona / Madrid'],
            ['icon' => 'tecnico', 'title' => 'Técnico/a de calidad', 'text' => 'Control de calidad, ensayos y documentación de obra. Conocimiento de pliegos de administraciones.', 'place' => 'Terrassa'],
            ['icon' => 'prevencion', 'title' => 'Técnico/a de prevención', 'text' => 'Coordinación de seguridad y salud en obra pública. Acreditación de nivel superior.', 'place' => 'Zona centro'],
            ['icon' => 'licitaciones', 'title' => 'Especialista en licitaciones', 'text' => 'Redacción y seguimiento de ofertas en plataformas de contratación del sector público.', 'place' => 'Terrassa'],
        ];

        return view('public.tsyf.trabaja-con-nosotros', compact('positions'));
    }

    public function contacto(): View
    {
        $siteContent = SiteContent::defaults();

        try {
            if (Schema::hasTable('site_contents')) {
                $row = SiteContent::query()->first();

                if ($row) {
                    $siteContent = array_merge($siteContent, $row->only(array_keys($siteContent)));
                }
            }
        } catch (\Throwable $e) {
            // silencioso: fallback a defaults vacíos
        }

        $contactEmail = trim((string) ($siteContent['contact_email'] ?? ''));
        $contactPhone = trim((string) ($siteContent['contact_phone'] ?? ''));
        $contactPhoneHref = $contactPhone !== '' ? preg_replace('/[^0-9+]/', '', $contactPhone) : '';

        return view('public.tsyf.contacto', compact('contactEmail', 'contactPhone', 'contactPhoneHref'));
    }

    public function contactoStore(Request $request): \Illuminate\Http\RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:255'],
            'entity' => ['nullable', 'string', 'max:255'],
            'area' => ['required', 'string', 'max:255'],
            'message' => ['required', 'string', 'max:3000'],
        ]);

        $this->sendContactEmail($validated);

        return back()->with('status', 'Gracias por su mensaje. El departamento correspondiente le responderá en menos de 48 horas laborables.');
    }

    /**
     * Envía la consulta al correo de contacto configurado.
     * Con MAIL_MAILER=log se escribe en storage/logs/laravel.log y nunca rompe la página.
     */
    private function sendContactEmail(array $data): void
    {
        $to = '';

        try {
            if (Schema::hasTable('site_contents')) {
                $row = SiteContent::query()->first();
                $to = trim((string) ($row->contact_email ?? ''));
            }
        } catch (\Throwable $e) {
            $to = '';
        }

        if ($to === '') {
            $to = 'administracion@transmontajesyf.com';
        }

        $labels = [
            'name' => 'Nombre y apellidos / entidad',
            'email' => 'Email',
            'phone' => 'Teléfono',
            'entity' => 'Organismo / empresa',
            'area' => 'Vía de contacto',
            'message' => 'Mensaje',
        ];

        $body = collect($data)
            ->filter(fn ($value, $key) => trim((string) $value) !== '')
            ->map(fn ($value, $key) => ($labels[$key] ?? ucfirst(str_replace('_', ' ', (string) $key))).': '.$value)
            ->implode("\n");

        try {
            Mail::raw($body, function ($message) use ($to): void {
                $message->to($to)->subject('Consulta web — TRANSMONTAJE SYF: contacto');
            });
        } catch (\Throwable $e) {
            // Silencioso: nunca romper la página por un fallo de correo.
        }
    }
}