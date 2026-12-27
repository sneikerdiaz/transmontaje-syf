# SEO — revisión y publicación

Esta entrega no modifica la web pública, no cambia credenciales ni elimina el acceso restringido de la copia de revisión.

## Qué incorpora

- Metadatos de descripción, Open Graph y Twitter diferenciados por página; las fichas de proyectos usan sus propios datos existentes.
- Canónica HTTPS del dominio corporativo, sin utm ni otros parámetros de seguimiento; en el listado conserva la página cuando corresponde. No publica canónicas desde la copia de revisión.
- Datos estructurados Organization y WebSite de la portada, sin reseñas, direcciones, ratings, premios, clasificaciones, presupuestos ni otras afirmaciones no comprobadas.
- Sitemap con únicamente páginas públicas y fichas de proyectos, fecha real de modificación de cada ficha; no se inventa una fecha para cada página estática.
- Robots con lista de exclusión de accesos internos; cabecera X-Robots-Tag noindex, nofollow en todas las rutas que no son páginas públicas GET/HEAD indexables.
- Seguridad de publicación: requiere simultáneamente APP_ENV=production, host exacto grupotransmontaje.com por HTTPS, SEO_NOINDEX=false y SEO_LEGAL_REVIEW_APPROVED=true. Sin los cuatro controles, bloquea rastreo, noindex y sitemap vacío. El host de revisión no puede indexarse por error.

## Antes de activar en producción — responsabilidad del técnico y Gerencia

1. Revisar la copia con la contraseña de revisión; confirmar imágenes propias y permisos de uso, fichas vigentes y estado real de cada obra. No publicar afirmaciones de clasificación, cifras, acreditaciones, ni oficinas no verificadas.
2. Completar y aprobar aviso legal, CIF/domicilio fiscal real, contacto real, tratamiento de datos, cookies y, si se cambia la bolsa de trabajo, su información de privacidad/retención específica. No usar estos textos como certificación de cumplimiento; revisión jurídica cuando proceda.
3. Verificar que panel, usuarios, gestión de archivos, recursos privados, datos personales y copias de revisión exigen autenticación/autorización real. Robots y noindex **no protegen información**. Verificar dominio canonical, HTTPS, redirecciones permanentes del host www/HTTP y cabeceras desde el proxy. No desproteger admin para que Google indexe contenido.
4. En producción únicamente, después de la aprobación anterior, configurar:
   ```dotenv
   APP_ENV=production
   APP_URL=https://grupotransmontaje.com
   SEO_NOINDEX=false
   SEO_LEGAL_REVIEW_APPROVED=true
   ```
   En revisión mantener SEO_NOINDEX=true y SEO_LEGAL_REVIEW_APPROVED=false. No editar/copiarlos a producción antes de la revisión. Conservar archivo .env existente y secretos; no incluirlo en los paquetes.
5. Regenerar caché de configuración según procedimiento del técnico; comprobar de forma anónima HTTP 200 para páginas públicas y robots.txt con Allow: / + sitemap, meta index,follow, canonical correcto y sitemap sin rutas privadas. Confirmar noindex en login y restricciones de acceso del panel. Si hay un error, volver inmediatamente a SEO_NOINDEX=true, limpiar caché.
6. Verificar dominio en Google Search Console por el titular; enviar https://grupotransmontaje.com/sitemap.xml y solicitar inspección/indexación de portada y páginas principales. Optimizar fichas reales, enlazado, velocidad e imágenes. El acceso e indexabilidad no garantizan primeras posiciones ni fechas de indexación.

## Pruebas que debe ejecutar el técnico

```bash
php artisan test --filter='PublicSeoTest|PublicLegalTest|SecurityHeadersTest'
```

Hacer pruebas en una base de datos de pruebas aislada, nunca copiar datos reales ni ejecutar migraciones o tests contra producción. Laravel 13 exige PHP >=8.4 y dependencias de Composer. La comprobación de indexación pública no se realiza en el staging protegido: hacerla solamente tras aprobar publicación. El entorno de trabajo de esta entrega no dispone de PHP ni Composer; se aportan pruebas automatizadas pendientes de ejecución.
