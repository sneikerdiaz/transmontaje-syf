<?php

namespace App\Http\Controllers;

use App\Models\PressNote;
use App\Models\Project;
use App\Services\MediaStorage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response;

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
            ->with('images')
            ->withCount('pressNotes')
            ->orderBy('sort_order')
            ->orderBy('year', 'desc')
            ->paginate(9);

        return view('public.tsyf.proyectos', compact('projects'));
    }

    public function proyectoShow(Project $project): View
    {
        $project->load(['pressNotes', 'images']);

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

    public function notaDocumento(PressNote $note): Response
    {
        abort_unless($note->hasDocument(), 404);

        return app(MediaStorage::class)->fileResponse(
            $note->document_path,
            $note->document_original_name ?: 'nota-de-prensa.pdf',
            'application/pdf',
        );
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
        $contactEmail = (string) config('contact.recipient');
        $contactPhone = (string) config('contact.phone');
        $contactPhoneHref = preg_replace('/[^0-9+]/', '', $contactPhone);
        $contactFormEnabled = $this->contactFormEnabled();

        return view('public.tsyf.contacto', compact('contactEmail', 'contactPhone', 'contactPhoneHref', 'contactFormEnabled'));
    }

    private function contactFormEnabled(): bool
    {
        // Never allow logging, array transports or fallback-to-log with personal inquiries.
        return config('contact.form_enabled') === true
            && config('mail.default') === 'smtp'
            && config('mail.mailers.smtp.transport') === 'smtp';
    }

    public function contactoStore(Request $request): RedirectResponse
    {
        if (! $this->contactFormEnabled()) {
            return redirect()->route('tsyf.contacto')->with('contact_failed', 'El formulario no está disponible. Puede contactar directamente por correo electrónico.');
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:254'],
            'phone' => ['nullable', 'string', 'max:32'],
            'entity' => ['nullable', 'string', 'max:160'],
            'area' => ['required', 'in:Administración / licitación,Dirección facultativa / técnico,Proveedor o subcontratista,Colaborador,Solicitud empresarial,Prensa,Otro'],
            'message' => ['required', 'string', 'max:3000'],
            'website' => ['prohibited'],
            'privacy_read' => ['accepted'],
        ]);

        $labels = [
            'name' => 'Nombre y apellidos / entidad',
            'email' => 'Email',
            'phone' => 'Teléfono',
            'entity' => 'Organismo / empresa',
            'area' => 'Vía de contacto',
            'message' => 'Mensaje',
        ];
        $body = collect($labels)
            ->filter(fn ($label, $key) => trim((string) ($validated[$key] ?? '')) !== '')
            ->map(fn ($label, $key) => $label.': '.$validated[$key])
            ->implode("\n");

        try {
            $sent = Mail::raw($body, function ($message): void {
                $message->to(config('contact.recipient'))->subject('Consulta web — TRANSMONTAJE SYF: contacto');
            });
            if ($sent !== null) {
                return redirect()->route('tsyf.contacto')->with('status', 'Su consulta se ha enviado al servicio de correo. Gracias por contactar con Transmontaje.');
            }
        } catch (\Throwable $e) {
            // Avoid recording the message, transport credentials or recipient data in application logs.
            Log::warning('Transmontaje contact mail delivery failed.');
        }

        return redirect()->route('tsyf.contacto')->with('contact_failed', 'No se ha podido enviar la consulta. Puede contactar directamente por correo electrónico.');
    }
}
