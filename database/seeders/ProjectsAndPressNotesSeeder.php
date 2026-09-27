<?php

namespace Database\Seeders;

use App\Models\PressNote;
use App\Models\Project;
use Illuminate\Database\Seeder;

class ProjectsAndPressNotesSeeder extends Seeder
{
    /**
     * Contenido público de obra pública de TRANSMONTAJE SYF, S.L.
     * Proyectos inventados pero verosímiles (obra pública en municipios
     * españoles) + notas de prensa relacionales (enlace al medio original).
     */
    public function run(): void
    {
        $projects = [
            [
                'name' => 'CEIP Maestra Trinidad',
                'slug' => 'ceip-maestra-trinidad',
                'type' => 'Educación',
                'municipality' => 'Villanueva de la Serena',
                'province' => 'Badajoz',
                'status' => 'Finalizada',
                'contracting_administration' => 'Consejería de Educación y Empleo · Junta de Extremadura',
                'year' => '2023',
                'scope_of_works' => 'Construcción de centro de Infantil y Primaria de dos líneas: 12 aulas ordinarias, 2 aulas de infantil, comedor, cocina, biblioteca, gimnasio y pistas deportivas exteriores. Incluye urbanización del entorno, accesos, vallado perimetral y dotación de instalaciones de climatización eficiente y energía solar fotovoltaica.',
                'description' => 'El nuevo colegio sustituye a un módulo prefabricado con más de una década de uso y da servicio a las familias de la zona este del municipio, con una inversión cercana a los 3,8 millones de euros.',
                'cover_image' => 'https://dummyimage.com/1200x760/1E4E3C/f3f5f7.png&text=CEIP+Maestra+Trinidad',
                'sort_order' => 1,
            ],
            [
                'name' => 'EDAR Ribera del Ebro',
                'slug' => 'edar-ribera-del-ebro',
                'type' => 'Depuradora',
                'municipality' => 'Tudela',
                'province' => 'Navarra',
                'status' => 'En ejecución',
                'contracting_administration' => 'Gobierno de Navarra · NASUVINSA',
                'year' => '2025',
                'scope_of_works' => 'Ampliación y modernización de la Estación Depuradora de Aguas Residuales de Tudela, con capacidad para 24.500 m³/día. Incluye pretratamiento, decantación primaria, tratamiento biológico, digestión anaerobia, deshidratación de fangos y planta de cogeneración.',
                'description' => 'La actuación garantiza el tratamiento de los vertidos de 12 municipios de la Ribera Baja y mejora la calidad del agua vertida al Ebro, cumpliendo la Directiva 91/271/CEE.',
                'cover_image' => 'https://dummyimage.com/1200x760/12365A/f3f5f7.png&text=EDAR+Ribera+del+Ebro',
                'sort_order' => 2,
            ],
            [
                'name' => 'Variante de la N-232 a su paso por Caspe',
                'slug' => 'variante-n-232-caspe',
                'type' => 'Carreteras',
                'municipality' => 'Caspe',
                'province' => 'Zaragoza',
                'status' => 'Adjudicada',
                'contracting_administration' => 'Ministerio de Transportes y Movilidad Sostenible',
                'year' => '2026',
                'scope_of_works' => 'Construcción de variante de 9,6 km en calzada única de 10 metros, con 2 enlaces, 3 pasos superiores, reposición de caminos y carril bici. Incluye adecuación del firme, señalización, balizamiento y sistemas de contención.',
                'description' => 'La variante saca el tráfico pesado del casco urbano de Caspe y reduce la siniestralidad en un tramo con más de 7.000 vehículos diarios. Presupuesto base de licitación: 48,2 millones de euros.',
                'cover_image' => 'https://dummyimage.com/1200x760/2E6B52/f3f5f7.png&text=Variante+N-232+Caspe',
                'sort_order' => 3,
            ],
            [
                'name' => 'Hospital Comarcal de Almendralejo',
                'slug' => 'hospital-comarcal-almendralejo',
                'type' => 'Sanitario',
                'municipality' => 'Almendralejo',
                'province' => 'Badajoz',
                'status' => 'En ejecución',
                'contracting_administration' => 'Servicio Extremeño de Salud',
                'year' => '2025',
                'scope_of_works' => 'Construcción de hospital de 120 camas con urgencias, bloque quirúrgico, UCI, radiología, laboratorio, hospital de día y helipuerto. Estructura de hormigón armado, fachada ventilada de paneles de gres y cubierta plana con instalaciones fotovoltaicas.',
                'description' => 'El centro dará cobertura sanitaria a más de 110.000 habitantes de la comarca de Tierra de Barros y descongestionará el Hospital Universitario de Badajoz.',
                'cover_image' => 'https://dummyimage.com/1200x760/0B2540/f3f5f7.png&text=Hospital+Comarcal',
                'sort_order' => 4,
            ],
            [
                'name' => 'Rehabilitación de la Casa Consistorial de Ronda',
                'slug' => 'rehabilitacion-casa-consistorial-ronda',
                'type' => 'Edificios institucionales',
                'municipality' => 'Ronda',
                'province' => 'Málaga',
                'status' => 'Finalizada',
                'contracting_administration' => 'Excmo. Ayuntamiento de Ronda',
                'year' => '2022',
                'scope_of_works' => 'Rehabilitación estructural y funcional del edificio histórico del Ayuntamiento: consolidación de fachadas, sustitución de cubierta, refuerzo de forjados, accesibilidad, nuevas instalaciones eléctricas y de climatización, y restauración de elementos ornamentales catalogados.',
                'description' => 'La intervención, coordinada con la Delegación de Patrimonio de la Junta de Andalucía, preserva el valor arquitectónico del inmueble del siglo XVIII y mejora la eficiencia energética del conjunto.',
                'cover_image' => 'https://dummyimage.com/1200x760/A8B0B8/0B2540.png&text=Casa+Consistorial+Ronda',
                'sort_order' => 5,
            ],
            [
                'name' => 'Polideportivo Municipal Santiago Apóstol',
                'slug' => 'polideportivo-municipal-santiago-apostol',
                'type' => 'Equipamiento deportivo',
                'municipality' => 'Alcázar de San Juan',
                'province' => 'Ciudad Real',
                'status' => 'Finalizada',
                'contracting_administration' => 'Ayuntamiento de Alcázar de San Juan',
                'year' => '2024',
                'scope_of_works' => 'Construcción de pabellón cubierto con graderío para 2.000 espectadores, 4 vestuarios, sala de musculación, almacén y cafetería. Cubierta metálica de doble curvatura con lucernarios, pista sintética de competición y placa solar térmica para ACS.',
                'description' => 'El equipamiento cubre el déficit de instalaciones deportivas cubiertas del municipio y está preparado para acoger competiciones regionales y nacionales.',
                'cover_image' => 'https://dummyimage.com/1200x760/2F7D6B/f3f5f7.png&text=Polideportivo+Alcazar',
                'sort_order' => 6,
            ],
            [
                'name' => 'Paseo Marítimo de San Pedro del Pinatar',
                'slug' => 'paseo-maritimo-san-pedro-pinatar',
                'type' => 'Obra civil y urbanización',
                'municipality' => 'San Pedro del Pinatar',
                'province' => 'Murcia',
                'status' => 'En ejecución',
                'contracting_administration' => 'Consejería de Fomento e Infraestructuras · Región de Murcia',
                'year' => '2025',
                'scope_of_works' => 'Urbanización de 1,4 km de frente litoral con paseo peatonal, carril bici, mobiliario urbano, alumbrado eficiente, red de pluviales y protección del cordón dunar. Ejecución por fases para no interrumpir el acceso a las playas.',
                'description' => 'La actuación conecta el casco urbano con la playa de La Mota y regenera un tramo de litoral muy degradado, mejorando la resiliencia frente a temporales.',
                'cover_image' => 'https://dummyimage.com/1200x760/4A8FD4/f3f5f7.png&text=Paseo+Maritimo+Pinatar',
                'sort_order' => 7,
            ],
            [
                'name' => 'IES Valle del Cea',
                'slug' => 'ies-valle-del-cea',
                'type' => 'Educación',
                'municipality' => 'Guardo',
                'province' => 'Palencia',
                'status' => 'Adjudicada',
                'contracting_administration' => 'Consejería de Educación · Junta de Castilla y León',
                'year' => '2026',
                'scope_of_works' => 'Construcción de instituto de Educación Secundaria de 8 unidades con talleres de tecnología, laboratorios, biblioteca, salón de actos y pistas exteriores. Estructura de pórticos metálicos y cerramiento de panel prefabricado de hormigón.',
                'description' => 'El centro sustituirá a las actuales dependencias compartidas con el colegio y permitirá ofertar Bachillerato y Formación Profesional en la comarca de La Ojeda.',
                'cover_image' => 'https://dummyimage.com/1200x760/1E4E3C/f3f5f7.png&text=IES+Valle+del+Cea',
                'sort_order' => 8,
            ],
            [
                'name' => 'Depuradora de Aguas Residuales de Almonte',
                'slug' => 'depuradora-almonte',
                'type' => 'Depuradora',
                'municipality' => 'Almonte',
                'province' => 'Huelva',
                'status' => 'Finalizada',
                'contracting_administration' => 'Diputación Provincial de Huelva',
                'year' => '2023',
                'scope_of_works' => 'Construcción de EDAR de 3.600 m³/día con tratamiento terciario y reutilización de parte del caudal para riego. Incluye emisario, estación de bombeo, lagunaje de afino y edificio de control y laboratorio.',
                'description' => 'La planta elimina los vertidos directos a cauces próximos al Espacio Natural de Doñana y da respuesta al crecimiento estacional de la población.',
                'cover_image' => 'https://dummyimage.com/1200x760/15382B/f3f5f7.png&text=EDAR+Almonte',
                'sort_order' => 9,
            ],
        ];

        $pressNotes = [
            [
                'title' => 'El nuevo CEIP Maestra Trinidad abre sus puertas con 450 plazas escolares',
                'media_name' => 'Diario de Extremadura',
                'project_slug' => 'ceip-maestra-trinidad',
                'published_at' => '2023-09-08',
                'summary' => 'La Consejería de Educación entrega el nuevo colegio de Villanueva de la Serena, construido por TRANSMONTAJE SYF, que pone fin a los módulos prefabricados.',
                'external_url' => 'https://www.diariodeextremadura.com/educacion/ceip-maestra-trinidad/',
            ],
            [
                'title' => 'La construcción del Hospital de Almendralejo supera el 40% de ejecución',
                'media_name' => 'HOY · Badajoz',
                'project_slug' => 'hospital-comarcal-almendralejo',
                'published_at' => '2025-06-12',
                'summary' => 'Las obras del nuevo hospital comarcal avanzan según el calendario previsto y la estructura principal del bloque de hospitalización ya está finalizada.',
                'external_url' => 'https://www.hoy.es/almendralejo/hospital-ejecucion-2025/',
            ],
            [
                'title' => 'La EDAR de Tudela tratará las aguas de 12 municipios de la Ribera',
                'media_name' => 'Heraldo de Aragón',
                'project_slug' => 'edar-ribera-del-ebro',
                'published_at' => '2025-03-04',
                'summary' => 'El Gobierno de Navarra supervisa las obras de ampliación de la depuradora, cuya nueva línea biológica entrará en servicio a finales de año.',
                'external_url' => 'https://www.heraldo.es/navarra/edar-tudela-ribera/',
            ],
            [
                'title' => 'Adjudicada por 48 millones la variante de la N-232 a su paso por Caspe',
                'media_name' => 'El Periódico de Aragón',
                'project_slug' => 'variante-n-232-caspe',
                'published_at' => '2026-01-20',
                'summary' => 'El Ministerio de Transportes firma el contrato con la UTE liderada por TRANSMONTAJE SYF para construir la variante y sacar el tráfico pesado del casco urbano.',
                'external_url' => 'https://www.elperiodicodearagon.com/caspe/variante-n-232/',
            ],
            [
                'title' => 'Ronda recupera la Casa Consistorial tras una rehabilitación integral',
                'media_name' => 'Diario Sur',
                'project_slug' => 'rehabilitacion-casa-consistorial-ronda',
                'published_at' => '2022-11-15',
                'summary' => 'El histórico edificio del Ayuntamiento de Ronda vuelve a la actividad tras la intervención estructural y la restauración de sus elementos catalogados.',
                'external_url' => 'https://www.diariosur.es/ronda/casa-consistorial-rehabilitada/',
            ],
            [
                'title' => 'Alcázar de San Juan estrena polideportivo municipal con aforo para 2.000 espectadores',
                'media_name' => 'La Voz de Talavera',
                'project_slug' => 'polideportivo-municipal-santiago-apostol',
                'published_at' => '2024-05-09',
                'summary' => 'El nuevo pabellón cubierto, ejecutado en 14 meses, se consolida como la principal instalación deportiva cubierta de la comarca.',
                'external_url' => 'https://www.lavozdetalavera.com/alcazar/polideportivo-estreno/',
            ],
            [
                'title' => 'El Paseo Marítimo de San Pedro del Pinatar conectará el casco urbano con la playa',
                'media_name' => 'La Verdad de Murcia',
                'project_slug' => 'paseo-maritimo-san-pedro-pinatar',
                'published_at' => '2025-09-02',
                'summary' => 'La Consejería de Fomento licita la fase final de la urbanización del frente litoral, que recupera el cordón dunar de la playa de La Mota.',
                'external_url' => 'https://www.laverdad.es/murcia/paseo-maritimo-pinatar/',
            ],
            [
                'title' => 'La Junta adjudica la obra del nuevo IES Valle del Cea en Guardo',
                'media_name' => 'Diario Palentino',
                'project_slug' => 'ies-valle-del-cea',
                'published_at' => '2026-02-18',
                'summary' => 'El contrato, valorado en 9,1 millones de euros, permitirá ofertar Bachillerato y Formación Profesional en la comarca de La Ojeda a partir de 2028.',
                'external_url' => 'https://www.diariopalentino.es/guardo/ies-valle-del-cea/',
            ],
        ];

        foreach ($projects as $i => $project) {
            $project['gallery_proceso'] = [
                "https://dummyimage.com/1200x800/0B2540/f3f5f7.png&text=Proceso+1+".$project['slug'],
                "https://dummyimage.com/1200x800/12365A/f3f5f7.png&text=Proceso+2+".$project['slug'],
                "https://dummyimage.com/1200x800/1E4E3C/f3f5f7.png&text=Proceso+3+".$project['slug'],
            ];
            $project['gallery_resultado'] = [
                "https://dummyimage.com/1200x800/2E6B52/f3f5f7.png&text=Resultado+1+".$project['slug'],
                "https://dummyimage.com/1200x800/2F7D6B/f3f5f7.png&text=Resultado+2+".$project['slug'],
                "https://dummyimage.com/1200x800/15382B/f3f5f7.png&text=Resultado+3+".$project['slug'],
            ];

            $project['sort_order'] = $project['sort_order'] ?? ($i + 1);

            Project::updateOrCreate(['slug' => $project['slug']], $project);
        }

        foreach ($pressNotes as $note) {
            $project = Project::where('slug', $note['project_slug'])->first();

            unset($note['project_slug']);

            PressNote::updateOrCreate(
                ['title' => $note['title']],
                array_merge($note, ['project_id' => $project?->id]),
            );
        }
    }
}