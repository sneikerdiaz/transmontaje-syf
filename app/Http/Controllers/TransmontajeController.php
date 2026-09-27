<?php

namespace App\Http\Controllers;

use App\Models\PressNote;
use App\Models\Project;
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
            ['icon' => 'school', 'title' => 'Educación', 'text' => 'Colegios, institutos, escuelas infantiles y universidades: edificios docentes llave en mano para administraciones educativas.'],
            ['icon' => 'water', 'title' => 'Depuradoras y agua', 'text' => 'EDAR, estaciones de bombeo, redes de saneamiento y abastecimiento para ayuntamientos y organismos de cuenca.'],
            ['icon' => 'road', 'title' => 'Carreteras y obra civil', 'text' => 'Variantes, travesías, intersecciones, pasos superiores y reposición de servicios afectados.'],
            ['icon' => 'health', 'title' => 'Sanitario', 'text' => 'Hospitales, centros de salud y consultorios construidos bajo estrictos estándares de calidad hospitalaria.'],
            ['icon' => 'building', 'title' => 'Edificios institucionales', 'text' => 'Casas consistoriales, sedes administrativas, juzgados y centros de servicios públicos.'],
            ['icon' => 'sport', 'title' => 'Equipamiento deportivo', 'text' => 'Pabellones, piscinas, campos y pistas para la práctica deportiva municipal y autonómica.'],
            ['icon' => 'urban', 'title' => 'Urbanización y espacio público', 'text' => 'Paseos, avenidas, plazas, parques y movilidad sostenible en el espacio público.'],
        ];

        return view('public.tsyf.areas-de-actuacion', compact('areas'));
    }

    public function proyectos(): View
    {
        $projects = Project::query()
            ->with('pressNotes')
            ->orderBy('sort_order')
            ->orderBy('year', 'desc')
            ->get();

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
            ['name' => 'GESTIÓN DE ACTIVOS SYF, S.L.', 'role' => 'Sociedad patrimonialista', 'text' => 'Administración y puesta en valor del patrimonio inmobiliario del grupo.', 'url' => null],
            ['name' => 'SUTESYF', 'role' => 'Suministros técnicos B2B', 'text' => 'Proveedor técnico de ferretería y materiales para profesionales.', 'url' => null],
            ['name' => 'SEFAM', 'role' => 'Fabricación de mobiliario', 'text' => 'Fabricación y montaje de mobiliario a medida para equipamientos públicos y privados.', 'url' => null],
            ['name' => 'PROJECT TRAVEL MANAGER SL', 'role' => 'Gestión de alojamientos', 'text' => 'Desarrollo y gestión operativa de alojamientos turísticos.', 'url' => null],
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
        return view('public.tsyf.contacto');
    }
}