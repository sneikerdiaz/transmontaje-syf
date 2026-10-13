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
            [
                'name' => 'Rehabilitación del Mercado de Abastos de Linares',
                'slug' => 'mercado-abastos-linares',
                'type' => 'Edificios institucionales',
                'municipality' => 'Linares',
                'province' => 'Jaén',
                'status' => 'Finalizada',
                'contracting_administration' => 'Excmo. Ayuntamiento de Linares',
                'year' => '2022',
                'scope_of_works' => 'Rehabilitación integral del mercado de abastos: refuerzo estructural de forjados, sustitución de la cubierta, renovación de puestos y almacenes, accesibilidad, climatización eficiente y nueva iluminación LED. Incluye restauración de la fachada protegida y de los elementos de cerrajería catalogados.',
                'description' => 'La intervención devuelve a la actividad comercial un edificio histórico de 1929 y mantiene el pequeño comercio tradicional en el centro de Linares, con una inversión de 2,4 millones de euros.',
                'cover_image' => 'https://dummyimage.com/1200x760/3A6B5B/f3f5f7.png&text=Mercado+Abastos+Linares',
                'sort_order' => 10,
            ],
            [
                'name' => 'Centro de Salud de Barbastro',
                'slug' => 'centro-salud-barbastro',
                'type' => 'Sanitario',
                'municipality' => 'Barbastro',
                'province' => 'Huesca',
                'status' => 'En ejecución',
                'contracting_administration' => 'Servicio Aragonés de Salud · Gobierno de Aragón',
                'year' => '2025',
                'scope_of_works' => 'Construcción de centro de salud de 4.200 m² con 18 consultas de medicina y enfermería, pediatría, extracciones, urgencias, sala de educación maternal y fisioterapia. Estructura de hormigón armado, fachada de ladrillo cara vista y cubierta transitable con instalaciones fotovoltaicas.',
                'description' => 'El nuevo centro agrupa las consultas dispersas del municipio y da servicio a más de 17.000 usuarios del Somontano, con una inversión de 6,1 millones de euros.',
                'cover_image' => 'https://dummyimage.com/1200x760/2B5A7D/f3f5f7.png&text=Centro+de+Salud+Barbastro',
                'sort_order' => 11,
            ],
            [
                'name' => 'Biblioteca Pública Municipal de Lorca',
                'slug' => 'biblioteca-publica-lorca',
                'type' => 'Equipamiento cultural',
                'municipality' => 'Lorca',
                'province' => 'Murcia',
                'status' => 'Finalizada',
                'contracting_administration' => 'Ayuntamiento de Lorca · Región de Murcia',
                'year' => '2024',
                'scope_of_works' => 'Rehabilitación del antiguo cuartel de la Guardia Civil para biblioteca pública: sala infantil, hemeroteca, sala de estudio, zona de préstamo, salón de actos y área administrativa. Consolidación de muros de mampostería, forjados de madera y nuevo núcleo de comunicaciones accesible.',
                'description' => 'La actuación recupera un inmueble protegido del centro histórico y dota a Lorca de una biblioteca de referencia comarcal, con una inversión de 3,2 millones de euros.',
                'cover_image' => 'https://dummyimage.com/1200x760/4C6FA5/f3f5f7.png&text=Biblioteca+Publica+Lorca',
                'sort_order' => 12,
            ],
            [
                'name' => 'Pasarela Peatonal sobre el Pisuerga',
                'slug' => 'pasarela-peatonal-pisuerga',
                'type' => 'Obra civil y urbanización',
                'municipality' => 'Valladolid',
                'province' => 'Valladolid',
                'status' => 'En ejecución',
                'contracting_administration' => 'Ayuntamiento de Valladolid',
                'year' => '2026',
                'scope_of_works' => 'Construcción de pasarela peatonal y ciclista de 168 m de luz sobre el río Pisuerga, con estructura mixta de acero y hormigón, iluminación integrada y miradores. Incluye rampas accesibles, conexión con el anillo verde y restauración de las riberas.',
                'description' => 'La pasarela une los barrios de Parquesol y Arturo Eyries y refuerza la movilidad sostenible sobre el río, con una inversión de 5,7 millones de euros.',
                'cover_image' => 'https://dummyimage.com/1200x760/245A46/f3f5f7.png&text=Pasarela+Pisuerga',
                'sort_order' => 13,
            ],
            [
                'name' => 'Instituto de Formación Profesional de Mérida',
                'slug' => 'instituto-formacion-profesional-merida',
                'type' => 'Educación',
                'municipality' => 'Mérida',
                'province' => 'Badajoz',
                'status' => 'Adjudicada',
                'contracting_administration' => 'Consejería de Educación y Empleo · Junta de Extremadura',
                'year' => '2026',
                'scope_of_works' => 'Construcción de centro integrado de Formación Profesional de 6.800 m² con talleres de mecánica, electricidad y automatización, aulas polivalentes, laboratorios, biblioteca, gimnasio y pistas deportivas. Estructura de pórticos metálicos y cerramiento prefabricado de hormigón texturizado.',
                'description' => 'El nuevo centro permitirá ampliar la oferta de FP industrial en el entorno de Mérida y dotar a la comarca de plazas en ciclos de alta demanda, con una inversión de 12,4 millones de euros.',
                'cover_image' => 'https://dummyimage.com/1200x760/1B4D6B/f3f5f7.png&text=Instituto+FP+Merida',
                'sort_order' => 14,
            ],
            [
                'name' => 'Aparcamiento Disuasorio y Estación de Autobuses de Úbeda',
                'slug' => 'aparcamiento-estacion-ubeda',
                'type' => 'Obra civil y urbanización',
                'municipality' => 'Úbeda',
                'province' => 'Jaén',
                'status' => 'Finalizada',
                'contracting_administration' => 'Ayuntamiento de Úbeda',
                'year' => '2023',
                'scope_of_works' => 'Ejecución de aparcamiento disuasorio en superficie para 420 plazas, estación de autobuses con 6 dársenas, marquesinas, taquillas, aseos y zona de espera, urbanización del entorno, red de pluviales y alumbrado eficiente con placas solares.',
                'description' => 'La actuación ordena el acceso al casco histórico ubetense y libera de tráfico la zona monumental, declarada Patrimonio de la Humanidad, con una inversión de 4,3 millones de euros.',
                'cover_image' => 'https://dummyimage.com/1200x760/356B4F/f3f5f7.png&text=Aparcamiento+Ubeda',
                'sort_order' => 15,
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
            [
                'title' => 'Linares reabre su Mercado de Abastos tras la rehabilitación integral',
                'media_name' => 'Ideal · Jaén',
                'project_slug' => 'mercado-abastos-linares',
                'published_at' => '2022-10-05',
                'summary' => 'El Ayuntamiento de Linares reabre el histórico mercado de 1929, recuperado por TRANSMONTAJE SYF, que mantiene la actividad comercial en el centro de la ciudad.',
                'external_url' => 'https://www.ideal.es/jaen/linares/mercado-abastos-rehabilitacion/',
            ],
            [
                'title' => 'El nuevo Centro de Salud de Barbastro avanza con la estructura ya levantada',
                'media_name' => 'Diario del Alto Aragón',
                'project_slug' => 'centro-salud-barbastro',
                'published_at' => '2025-07-14',
                'summary' => 'Las obras del centro de salud alcanzan el 55% de ejecución y afrontan ya los cerramientos y las instalaciones de la nueva infraestructura sanitaria del Somontano.',
                'external_url' => 'https://www.diariodelaltoaragon.es/salud/centro-salud-barbastro-2025/',
            ],
            [
                'title' => 'Lorca estrena biblioteca pública en el antiguo cuartel de la Guardia Civil',
                'media_name' => 'La Verdad de Murcia',
                'project_slug' => 'biblioteca-publica-lorca',
                'published_at' => '2024-04-22',
                'summary' => 'El inmueble protegido del centro histórico se transforma en una biblioteca de referencia comarcal tras la rehabilitación ejecutada por TRANSMONTAJE SYF.',
                'external_url' => 'https://www.laverdad.es/murcia/lorca/biblioteca-publica-cuartel/',
            ],
            [
                'title' => 'Valladolid licita la pasarela peatonal sobre el Pisuerga',
                'media_name' => 'El Norte de Castilla',
                'project_slug' => 'pasarela-peatonal-pisuerga',
                'published_at' => '2026-03-11',
                'summary' => 'El Ayuntamiento de Valladolid adjudica la pasarela que unirá Parquesol con la margen izquierda del río y ampliará las rutas peatonales y ciclistas de la ciudad.',
                'external_url' => 'https://www.elnortedecastilla.es/valladolid/pasarela-pisuerga-licitacion/',
            ],
            [
                'title' => 'La Junta adjudica el nuevo Instituto de Formación Profesional de Mérida',
                'media_name' => 'HOY · Badajoz',
                'project_slug' => 'instituto-formacion-profesional-merida',
                'published_at' => '2026-01-30',
                'summary' => 'La Consejería de Educación confía a TRANSMONTAJE SYF la construcción del centro integrado de FP, que ampliará la oferta industrial de la comarca emeritense.',
                'external_url' => 'https://www.hoy.es/merida/instituto-fp-adjudicacion/',
            ],
            [
                'title' => 'Úbeda abre el aparcamiento disuasorio y la nueva estación de autobuses',
                'media_name' => 'Ideal · Jaén',
                'project_slug' => 'aparcamiento-estacion-ubeda',
                'published_at' => '2023-09-19',
                'summary' => 'La ciudad monumental estrena 420 plazas de aparcamiento y una estación de autobuses moderna que ordena el acceso al conjunto histórico.',
                'external_url' => 'https://www.ideal.es/jaen/ubeda/aparcamiento-estacion-autobuses/',
            ],
        ];

        // Imágenes reales temáticas (Unsplash) para portadas y galerías.
        // Portada 1200x760, galería 1200x800. Se rotan para dar variedad.
        $cover = fn (string $id): string => "https://images.unsplash.com/{$id}?w=1200&h=760&fit=crop&q=80&auto=format";
        $shot = fn (string $id): string => "https://images.unsplash.com/{$id}?w=1200&h=800&fit=crop&q=80&auto=format";

        $covers = [
            'ceip-maestra-trinidad' => 'photo-1759643740737-9ba5a2e62332',
            'edar-ribera-del-ebro' => 'photo-1654220691341-be23a137bd0c',
            'variante-n-232-caspe' => 'photo-1559592413-7cec4d0cae2b',
            'hospital-comarcal-almendralejo' => 'photo-1769698678497-c41f0ab47c3e',
            'rehabilitacion-casa-consistorial-ronda' => 'photo-1543372993-db3d6409e431',
            'polideportivo-municipal-santiago-apostol' => 'photo-1577471488278-16eec37ffcc2',
            'paseo-maritimo-san-pedro-pinatar' => 'photo-1555881400-74d7acaacd8b',
            'ies-valle-del-cea' => 'photo-1785106189299-751f319fdd8a',
            'depuradora-almonte' => 'photo-1567789884554-0b844b597180',
            'mercado-abastos-linares' => 'photo-1775328023972-2e94b905b87d',
            'centro-salud-barbastro' => 'photo-1764885449332-7eb941d53b7e',
            'biblioteca-publica-lorca' => 'photo-1779262477802-00c41a540b5e',
            'pasarela-peatonal-pisuerga' => 'photo-1782985582979-a5db5b478246',
            'instituto-formacion-profesional-merida' => 'photo-1581092160562-40aa08e78837',
            'aparcamiento-estacion-ubeda' => 'photo-1698879398790-8c3bed75094a',
        ];

        $construction = [
            'photo-1748956628042-b73331e0b479',
            'photo-1763665814710-b0067b823603',
            'photo-1684497404598-6e844dff9cde',
            'photo-1783144182707-b04ce3b2d7e2',
            'photo-1787506361403-d38c3d72ba05',
        ];

        $resultPools = [
            'ceip-maestra-trinidad' => ['photo-1759643740737-9ba5a2e62332', 'photo-1580582932707-520aed937b7b', 'photo-1562774053-701939374585'],
            'edar-ribera-del-ebro' => ['photo-1654220691341-be23a137bd0c', 'photo-1567789884554-0b844b597180', 'photo-1487958449943-2429e8be8625'],
            'variante-n-232-caspe' => ['photo-1559592413-7cec4d0cae2b', 'photo-1533929736458-ca588d08c8be', 'photo-1782985582979-a5db5b478246'],
            'hospital-comarcal-almendralejo' => ['photo-1769698678497-c41f0ab47c3e', 'photo-1764885449332-7eb941d53b7e', 'photo-1487958449943-2429e8be8625'],
            'rehabilitacion-casa-consistorial-ronda' => ['photo-1543372993-db3d6409e431', 'photo-1781422921542-d1282f7bd1d3', 'photo-1745610976614-bf51adc509a7'],
            'polideportivo-municipal-santiago-apostol' => ['photo-1577471488278-16eec37ffcc2', 'photo-1559369064-c4d65141e408', 'photo-1577416412292-747c6607f055', 'photo-1645533929330-90578b2cb649', 'photo-1783906030228-04e0c6dce395'],
            'paseo-maritimo-san-pedro-pinatar' => ['photo-1555881400-74d7acaacd8b', 'photo-1776964177134-4ea1bdab4641', 'photo-1771335302998-1ab3492e1c17', 'photo-1485956547186-2c8e67895f72'],
            'ies-valle-del-cea' => ['photo-1785106189299-751f319fdd8a', 'photo-1759643740737-9ba5a2e62332', 'photo-1562774053-701939374585'],
            'depuradora-almonte' => ['photo-1567789884554-0b844b597180', 'photo-1654220691341-be23a137bd0c', 'photo-1487958449943-2429e8be8625'],
            'mercado-abastos-linares' => ['photo-1775328023972-2e94b905b87d', 'photo-1776722202734-af755875c4d1', 'photo-1775919422007-8b117e40b631', 'photo-1783272547854-e271d7fdb691'],
            'centro-salud-barbastro' => ['photo-1764885449332-7eb941d53b7e', 'photo-1769698678497-c41f0ab47c3e', 'photo-1487958449943-2429e8be8625'],
            'biblioteca-publica-lorca' => ['photo-1779262477802-00c41a540b5e', 'photo-1759949205882-eaa31dc36174', 'photo-1747515204290-6bf2511fb05b'],
            'pasarela-peatonal-pisuerga' => ['photo-1782985582979-a5db5b478246', 'photo-1559592413-7cec4d0cae2b', 'photo-1533929736458-ca588d08c8be'],
            'instituto-formacion-profesional-merida' => ['photo-1581092160562-40aa08e78837', 'photo-1562774053-701939374585', 'photo-1580582932707-520aed937b7b'],
            'aparcamiento-estacion-ubeda' => ['photo-1698879398790-8c3bed75094a', 'photo-1698222472029-7ebef66ad90f', 'photo-1722507157904-3a06451e85ed', 'photo-1657106385605-bd61d25018e9', 'photo-1634240413430-e0fdfaf46f71'],
        ];

        foreach ($projects as $i => $project) {
            $slug = $project['slug'];

            if (isset($covers[$slug])) {
                $project['cover_image'] = $cover($covers[$slug]);
            }

            $project['gallery_proceso'] = [
                $shot($construction[$i % count($construction)]),
                $shot($construction[($i + 1) % count($construction)]),
                $shot($construction[($i + 2) % count($construction)]),
            ];

            $pool = $resultPools[$slug] ?? $construction;
            $project['gallery_resultado'] = [
                $shot($pool[$i % count($pool)]),
                $shot($pool[($i + 1) % count($pool)]),
                $shot($pool[($i + 2) % count($pool)]),
            ];

            $project['sort_order'] = $project['sort_order'] ?? ($i + 1);

            Project::updateOrCreate(['slug' => $slug], $project);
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