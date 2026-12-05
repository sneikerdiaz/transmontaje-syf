<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Cabeceras de seguridad
    |--------------------------------------------------------------------------
    |
    | Se pueden desactivar por entorno si un proxy las añade por su cuenta.
    | La CSP es deliberadamente pragmática: permite los estilos/scripts inline
    | que ya usa el sitio y Alpine/Livewire, pero limita los orígenes externos.
    |
    */

    'csp_enabled' => env('SECURITY_CSP_ENABLED', true),

    'hsts_enabled' => env('SECURITY_HSTS_ENABLED', true),

    'csp_report_only' => env('SECURITY_CSP_REPORT_ONLY', false),

];
