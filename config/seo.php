<?php

return [

    /*
    |--------------------------------------------------------------------------
    | SEO del sitio
    |--------------------------------------------------------------------------
    |
    | El sitio permanece noindex por defecto. Activar solo tras revisión legal
    | y de contenidos por el responsable, en el dominio público HTTPS.
    |
    */

    'noindex' => (bool) env('SEO_NOINDEX', true),

    'legal_review_approved' => (bool) env('SEO_LEGAL_REVIEW_APPROVED', false),

    'default_description' => 'Transmontaje SYF, S.L.: obra pública y privada, montaje industrial, capacidad técnica y proyectos de construcción.',

];
