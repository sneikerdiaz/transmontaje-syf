<?php

return [

    /*
    |--------------------------------------------------------------------------
    | SEO del sitio
    |--------------------------------------------------------------------------
    |
    | Mientras los textos legales estén pendientes, el sitio se publica con
    | noindex. Cuando se complete el bloque legal, poner SEO_NOINDEX=false.
    |
    */

    'noindex' => (bool) env('SEO_NOINDEX', true),

    'default_description' => 'Transmontaje SYF, S.L.: obra pública y privada, montaje industrial, capacidad técnica y proyectos de construcción.',

];
