<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Primer administrador
    |--------------------------------------------------------------------------
    |
    | Solo se usa al ejecutar RolesAndAdminSeeder. No hay credenciales por
    | defecto: el seeder falla si faltan o si la contraseña es débil.
    |
    */

    'name' => env('ADMIN_NAME', 'Administrador'),

    'email' => env('ADMIN_EMAIL'),

    'password' => env('ADMIN_PASSWORD'),

];
