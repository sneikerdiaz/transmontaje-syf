<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Media Disk
    |--------------------------------------------------------------------------
    |
    | Disco donde se almacenan las imágenes subidas (proyectos, galería,
    | servicios). Se resuelve a través de configuración para que funcione
    | correctamente cuando la configuración está cacheada en producción.
    |
    */

    'disk' => env('MEDIA_DRIVER', 'public'),

    /*
    |--------------------------------------------------------------------------
    | URL pública de medios
    |--------------------------------------------------------------------------
    |
    | Base pública para construir URLs de archivos (S3 directo, CloudFront o
    | un dominio de medios). Si está vacía y el disco es S3, se usa la URL
    | nativa del bucket. En local se mantiene la ruta proxy de Laravel.
    |
    */

    'public_url' => env('MEDIA_PUBLIC_URL'),

    'cache_control' => env('MEDIA_CACHE_CONTROL', 'public, max-age=31536000, immutable'),

];
