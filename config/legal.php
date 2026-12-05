<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Datos legales del titular
    |--------------------------------------------------------------------------
    |
    | Completa estos datos con la información societaria real antes de publicar.
    | Las páginas legales usan estos valores mediante placeholders.
    |
    */

    'company' => [
        'name' => 'TRANSMONTAJE SYF, S.L.',
        'brand' => 'Transmontaje SYF',
        'address' => 'España',
        'email' => 'administracion@transmontajesyf.com',
        'phone' => '',
        'tax_id' => '',
        'jurisdiction' => 'España',
    ],

    'last_updated' => '5 de diciembre de 2026',

    'pages' => [

        'notice' => [
            'title' => 'Aviso legal',
            'description' => 'Información legal del titular del sitio de Transmontaje SYF.',
            'sections' => [
                [
                    'heading' => '1. Titular del sitio',
                    'body' => [
                        'Este sitio web es titularidad de <strong>{company}</strong>, sociedad constituida en {jurisdiction}, con domicilio en {address}.',
                        'Correo de contacto: <a href="mailto:{email}">{email}</a>.',
                        'Los datos registrales y fiscales (CIF/NIF) se facilitan a los usuarios que los soliciten por escrito en la dirección anterior.',
                    ],
                ],
                [
                    'heading' => '2. Objeto y condiciones de uso',
                    'body' => [
                        'Este sitio web ofrece información institucional sobre Transmontaje SYF y su actividad de obra pública y privada, montaje industrial y servicios de construcción.',
                        'El acceso al sitio es gratuito e implica la aceptación de este aviso legal. La información publicada tiene carácter orientativo y no constituye una oferta, asesoramiento ni compromiso contractual.',
                    ],
                ],
                [
                    'heading' => '3. Propiedad intelectual e industrial',
                    'body' => [
                        'Los textos, diseños, gráficos, imágenes, logotipos, código fuente y demás contenidos de este sitio están protegidos por la normativa de propiedad intelectual e industrial. No pueden reproducirse, distribuirse, transformarse ni utilizarse comercialmente sin autorización previa y por escrito del titular o del correspondiente titular de derechos.',
                    ],
                ],
                [
                    'heading' => '4. Responsabilidad',
                    'body' => [
                        'Adoptamos medidas razonables para mantener la información actualizada y el sitio disponible, pero no garantizamos la ausencia de errores, interrupciones u omisiones. En la medida permitida por la ley, no somos responsables de los daños derivados del uso del sitio o de la confianza depositada en sus contenidos.',
                    ],
                ],
                [
                    'heading' => '5. Enlaces a sitios de terceros',
                    'body' => [
                        'El sitio puede incluir enlaces a páginas externas. No controlamos esos sitios y no somos responsables de su contenido, políticas o disponibilidad.',
                    ],
                ],
                [
                    'heading' => '6. Legislación aplicable y jurisdicción',
                    'body' => [
                        'Este aviso legal se rige por las leyes de {jurisdiction}, sin perjuicio de las normas imperativas de protección de consumidores que resulten aplicables. Cualquier controversia se someterá a los tribunales competentes de {jurisdiction}, salvo que la ley exija otra jurisdicción.',
                    ],
                ],
                [
                    'heading' => '7. Última actualización',
                    'body' => [
                        'Este aviso legal se actualizó por última vez el {last_updated}.',
                    ],
                ],
            ],
        ],

        'privacy' => [
            'title' => 'Política de privacidad',
            'description' => 'Cómo trata Transmontaje SYF los datos personales enviados a través de su sitio web.',
            'sections' => [
                [
                    'heading' => '1. Responsable del tratamiento',
                    'body' => [
                        'El responsable del tratamiento es <strong>{company}</strong>, con domicilio en {address}. Puedes contactar en <a href="mailto:{email}">{email}</a>.',
                    ],
                ],
                [
                    'heading' => '2. Datos que recogemos',
                    'body' => [
                        'Cuando nos contactas por correo electrónico, teléfono o mediante nuestros formularios, recogemos los datos que nos facilitas (nombre, empresa, correo, teléfono y el contenido de tu consulta). También podemos almacenar la dirección IP y el user agent de las comunicaciones electrónicas con fines de seguridad y prueba del consentimiento.',
                        'No solicitamos categorías especiales de datos personales. Evita incluir información sensible en tus comunicaciones.',
                    ],
                ],
                [
                    'heading' => '3. Finalidad y base jurídica',
                    'body' => [
                        'Utilizamos tus datos para responder a tu consulta, valorar una posible relación comercial y dejar constancia de tu consentimiento. La base jurídica es tu consentimiento al contactarnos y, cuando proceda, nuestro interés legítimo en responder a comunicaciones comerciales y proteger el sitio web.',
                    ],
                ],
                [
                    'heading' => '4. Conservación',
                    'body' => [
                        'Las consultas de contacto se conservan durante un máximo de 12 meses desde su envío, salvo que se establezca una relación comercial o la ley exija un plazo mayor. Transcurrido ese periodo, los datos se eliminan o se anonimizan.',
                    ],
                ],
                [
                    'heading' => '5. Destinatarios y transferencias internacionales',
                    'body' => [
                        'No vendemos tus datos. Pueden tratarlos los proveedores que alojan el sitio, envían correo o prestan soporte técnico, con compromisos adecuados de confidencialidad y protección de datos. La sociedad está radicada en España y tus datos se tratan dentro del Espacio Económico Europeo, salvo proveedores tecnológicos que ofrezcan garantías adecuadas.',
                    ],
                ],
                [
                    'heading' => '6. Tus derechos',
                    'body' => [
                        'Puedes solicitar el acceso a tus datos, su rectificación, supresión, limitación, oposición, portabilidad y la retirada del consentimiento escribiendo a <a href="mailto:{email}">{email}</a>. Responderemos en el plazo exigido por la normativa aplicable. También puedes presentar una reclamación ante la autoridad de protección de datos que corresponda.',
                    ],
                ],
                [
                    'heading' => '7. Seguridad',
                    'body' => [
                        'Aplicamos medidas técnicas y organizativas para proteger los datos personales frente a accesos no autorizados, pérdidas o alteraciones, incluyendo conexiones cifradas, controles de acceso y actualizaciones periódicas del software. Ninguna transmisión por internet es completamente segura, así que evita enviar información especialmente sensible por correo electrónico.',
                    ],
                ],
                [
                    'heading' => '8. Cookies',
                    'body' => [
                        'Utilizamos únicamente cookies técnicas necesarias para el funcionamiento del sitio. Puedes consultar más información en nuestra <a href="{cookies_url}">política de cookies</a>.',
                    ],
                ],
                [
                    'heading' => '9. Cambios',
                    'body' => [
                        'Podemos actualizar esta política para reflejar cambios legales u operativos. La versión vigente estará siempre publicada en esta página. Última actualización: {last_updated}.',
                    ],
                ],
            ],
        ],

        'cookies' => [
            'title' => 'Política de cookies',
            'description' => 'Cookies utilizadas por el sitio de Transmontaje SYF y cómo gestionarlas.',
            'sections' => [
                [
                    'heading' => '1. ¿Qué son las cookies?',
                    'body' => [
                        'Las cookies son pequeños archivos que un sitio web guarda en el navegador para recordar información, mantener una sesión activa o proteger los formularios frente a falsificaciones de peticiones entre sitios.',
                    ],
                ],
                [
                    'heading' => '2. Cookies que utilizamos',
                    'body' => [
                        'Este sitio utiliza únicamente cookies técnicas necesarias para su funcionamiento:',
                        '<strong>{session_cookie}</strong>: cookie de sesión que identifica la sesión del usuario y mantiene el sitio operativo. Duración: sesión o hasta 2 horas.',
                        '<strong>XSRF-TOKEN</strong>: cookie de seguridad que protege los formularios frente a falsificaciones de peticiones entre sitios. Duración: hasta 2 horas.',
                        'No utilizamos cookies analíticas, publicitarias ni de perfilado.',
                    ],
                ],
                [
                    'heading' => '3. Recursos de terceros',
                    'body' => [
                        'Algunas páginas cargan tipografías de Google Fonts e imágenes de proveedores externos. Estos proveedores pueden recibir tu dirección IP como parte de la petición. No controlamos sus cookies ni sus prácticas de privacidad; consulta sus políticas correspondientes.',
                    ],
                ],
                [
                    'heading' => '4. Cómo gestionar las cookies',
                    'body' => [
                        'Puedes bloquear o eliminar las cookies desde la configuración de tu navegador. Bloquear las cookies técnicas puede impedir que funcionen correctamente el acceso al panel u otras partes del sitio.',
                    ],
                ],
                [
                    'heading' => '5. Cambios',
                    'body' => [
                        'Podemos actualizar esta política si cambian las cookies utilizadas por el sitio. Última actualización: {last_updated}.',
                    ],
                ],
            ],
        ],

    ],

];
