<?php

return [
    // Activar únicamente después de validar los avisos, el contacto y la retención.
    'enabled' => (bool) env('JOB_BOARD_ENABLED', false),
    'privacy_contact' => env('JOB_BOARD_PRIVACY_CONTACT'),
    'retention_days' => (int) env('JOB_BOARD_RETENTION_DAYS', 180),
    'permission' => 'gestionar bolsa de trabajo',
];
