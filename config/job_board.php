<?php

return [
    // Dos puertas de activación: aprobación final y servicio habilitado.
    'enabled' => (bool) env('JOB_BOARD_ENABLED', false),
    'legal_review_approved' => (bool) env('JOB_BOARD_LEGAL_REVIEW_APPROVED', false),
    'privacy_contact' => env('JOB_BOARD_PRIVACY_CONTACT', 'administracion@grupotransmontaje.com'),
    'retention_days' => (int) env('JOB_BOARD_RETENTION_DAYS', 180),
    'permission' => 'gestionar bolsa de trabajo',
    // No se conceden roles ni permisos automáticamente.
    'roles' => ['Gerencia', 'RRHH'],
];
