<?php

return [
    // Enable only after the actual privacy text and SMTP/mailbox flow are verified.
    'form_enabled' => (bool) env('CONTACT_FORM_ENABLED', false),
    'recipient' => 'administracion@grupotransmontaje.com',
    'phone' => '+34 643 670 478',
    // Número corporativo; confirmar que recibe WhatsApp antes de publicar la edición.
    'whatsapp' => env('CONTACT_WHATSAPP_NUMBER', '34643670478'),
    'address' => 'Carrer Mossèn Josep Pons, 1, 2.º, oficina 14, 08228 Terrassa (Barcelona)',
];
