<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Datos legales del titular
    |--------------------------------------------------------------------------
    |
    | Datos societarios documentados. Validar los textos y la operación real antes de autorizar SEO.
    | Las páginas legales usan estos valores mediante placeholders.
    |
    */

    'company' => [
        'name' => 'TRANSMONTAJE.SYF, S.L.',
        'brand' => 'Transmontaje SYF',
        'address' => 'Carrer Mossèn Josep Pons, 1, 2.º, oficina 14, 08228 Terrassa (Barcelona), España',
        'email' => 'administracion@grupotransmontaje.com',
        'phone' => '+34 643 670 478',
        'tax_id' => 'B72576085',
        'registry' => 'Registro Mercantil de Barcelona, tomo 48480, folio 124, hoja 585348, inscripción 1.ª',
        'jurisdiction' => 'España',
    ],

    'last_updated' => '27 de diciembre de 2026',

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
                        'NIF: <strong>{tax_id}</strong>. {registry}.',
                        'Teléfono: <a href="tel:{phone_href}">{phone}</a>.',
                    ],
                ],
                [
                    'heading' => '2. Objeto y condiciones de uso',
                    'body' => [
                        'Este sitio web ofrece información institucional sobre Transmontaje SYF y su actividad de obra pública y privada, montaje industrial y servicios de construcción.',
                        'El acceso a la información pública del sitio es gratuito. La información publicada tiene carácter orientativo y no constituye una oferta, asesoramiento ni compromiso contractual.',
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
                        'Cuando nos contactas por correo electrónico, teléfono o mediante nuestros formularios, recogemos los datos que nos facilitas (nombre, empresa, correo, teléfono y el contenido de tu consulta). Las solicitudes técnicas al servidor pueden incluir datos de conexión necesarios para operar y proteger el servicio.',
                        'No solicitamos categorías especiales de datos personales. Evita incluir información sensible en tus comunicaciones.',
                    ],
                ],
                [
                    'heading' => '3. Finalidad y base jurídica',
                    'body' => [
                        'Tratamos tus datos para responder y gestionar las consultas que nos remites. Si solicitas una oferta o una relación contractual, la base jurídica es la aplicación de medidas precontractuales a tu solicitud (art. 6.1.b del RGPD). Para otras consultas profesionales y la seguridad del sitio, el interés legítimo de atender comunicaciones y proteger el servicio (art. 6.1.f), cuando no prevalezcan tus derechos. También podemos tratar los datos para cumplir obligaciones legales (art. 6.1.c). No utilizamos el envío de una consulta como autorización para enviarte publicidad.',
                    ],
                ],
                [
                    'heading' => '4. Conservación',
                    'body' => [
                        'Conservamos los datos de contacto durante el tiempo necesario para gestionar la consulta y, cuando proceda, durante los plazos exigibles para el cumplimiento de obligaciones y la atención de posibles reclamaciones. Si se establece una relación contractual, se aplican los plazos de conservación propios de esa relación.',
                    ],
                ],
                [
                    'heading' => '5. Destinatarios y transferencias internacionales',
                    'body' => [
                        'El acceso a las consultas se limita al personal que las gestiona. Los proveedores de alojamiento, correo o soporte que actúen como encargados pueden acceder a los datos en la medida necesaria para prestar su servicio. También podrán comunicarse a autoridades cuando exista obligación legal. Cuando un tratamiento implique transferencias internacionales, se aplicarán las garantías exigidas por el capítulo V del RGPD.',
                    ],
                ],
                [
                    'heading' => '6. Tus derechos',
                    'body' => [
                        'Puedes solicitar el acceso a tus datos, su rectificación, supresión, limitación, oposición, portabilidad y la retirada del consentimiento escribiendo a <a href="mailto:{email}">{email}</a>. Responderemos en el plazo exigido por la normativa aplicable. También puedes presentar una reclamación ante la <a href="https://www.aepd.es/">Agencia Española de Protección de Datos</a>. Los campos señalados como obligatorios son necesarios para gestionar la solicitud; sin ellos no podremos tramitarla.',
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
                        'El sitio usa cookies técnicas necesarias para su funcionamiento. Puedes consultar más información en nuestra <a href="{cookies_url}">política de cookies</a>.',
                    ],
                ],
                [
                    'heading' => '9. Bolsa de trabajo y colaboración profesional',
                    'body' => [
                        'Si está habilitada la bolsa, se recogen únicamente los datos facilitados en el formulario: nombre, correo, teléfono opcional, perfil, especialidad, zona y disponibilidad.',
                        '<strong>Profesionales que buscan empleo:</strong> valoramos el perfil para un posible proceso de selección y, con el consentimiento específico para la bolsa de futuras oportunidades, podemos contactar con la persona candidata (art. 6.1.a del RGPD). Si solicita participar en una vacante concreta, pueden resultar aplicables las medidas precontractuales (art. 6.1.b).',
                        '<strong>Autónomos y colaboradores:</strong> valoramos el perfil como posible proveedor o profesional independiente y, con su consentimiento para permanecer en el directorio, podemos contactar por futuras necesidades de colaboración (art. 6.1.a). La inscripción no acredita aptitud contractual, no supone adjudicación ni garantiza trabajo; se realizarán las comprobaciones necesarias antes de contratar.',
                        'El acceso a la bolsa se limita al personal de Gerencia o de Recursos Humanos expresamente autorizado. Los datos se conservan hasta {job_board_retention} días desde el alta, salvo que se retiren antes o exista una obligación legal específica; después se eliminan los registros de la bolsa. Si se inicia una relación laboral o mercantil, el tratamiento se informa por separado. Puedes retirar tu consentimiento o ejercer tus derechos escribiendo a <a href="mailto:{job_board_email}">{job_board_email}</a>. La retirada no afecta a los tratamientos anteriores a ella.',
                        'No envíes documentos de identidad, currículos completos, identificadores oficiales ni categorías especiales de datos por este formulario.',
                    ],
                ],
                [
                    'heading' => '10. Cambios',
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
                        'Este sitio utiliza cookies técnicas que permiten mantener la sesión y proteger los formularios:',
                        '<strong>{session_cookie}</strong>: cookie de sesión que identifica la sesión del usuario y mantiene el sitio operativo. Duración: sesión o hasta {session_lifetime} minutos según la configuración del servicio.',
                        '<strong>XSRF-TOKEN</strong>: cookie de seguridad que protege los formularios frente a falsificaciones de peticiones entre sitios. Duración: hasta {session_lifetime} minutos según la configuración del servicio.',
                        'No se contempla activar cookies analíticas, publicitarias ni de perfilado sin actualizar previamente la información y, cuando corresponda, obtener consentimiento.',
                    ],
                ],
                [
                    'heading' => '3. Recursos de terceros',
                    'body' => [
                        'Algunas páginas solicitan tipografías de Google Fonts a servidores de terceros. La solicitud técnica puede comunicar la dirección IP y otros datos de conexión al proveedor. Los enlaces a otras webs no forman parte del tratamiento propio de sus titulares. Consulta la política de privacidad de los proveedores cuando accedas a servicios externos.',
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
