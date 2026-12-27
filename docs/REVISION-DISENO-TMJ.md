# Transmontaje SYF · Cambio de diseño para revisión
27/12/2026 · Rama de origen cliente/mejora-diseno, commit 98fd6f36b70f5c9bfd36a402f89cbc773e75703e (ZIP remitido por el equipo).
 
## Alcance
- Portada editorial inspirada en la organización visual de Sutega, con diseño original, logo oficial de TMJ, imágenes existentes de las propias obras, navegación, proyectos, áreas, metodología, medios y colaboración. Sin recursos de Sutega.
- Vista de proyectos y fichas con galería de proceso y resultado, ampliación de imagen y retorno de foco. Sin sustituir las fotos ni los registros de la base de datos. Conserva rutas, enlaces a notas, panel y contactos.
- Diseño responsive, menú móvil, enlace accesible a contenido, sin animación intrusiva. Se eliminan afirmaciones de clasificación, cifras de plantilla/maquinaria y certificaciones ISO no acreditadas en el material entregado; se pueden reincorporar únicamente con evidencia vigente.
- SEO: canonicals y sitemap, metadatos de páginas, marcado Organization/WebSite. Por defecto mantiene noindex y acceso restringido de staging. No garantiza posiciones en Google. Ver docs/SEO-PUBLICACION-REVISION.md.
- Bolsa de trabajo: recepción de perfiles de profesionales y autónomos, con consentimiento, campos limitados, retención y consulta privada. Desactivada por defecto, no envía emails ni recopila CV o documentos de identidad. Ver docs/BOLSA-TRABAJO-REVISION.md.
- Revisar que los cuatro medios solicitados por Gerencia estén realmente asociados a sus proyectos en la BD de staging, sin duplicar registros ni incluir Solsona: El Castell/Cal Ganxo, Montònec/La Cooperativa, Ajuntament de Mataró/Pericó y CIDO/Mollet. No incluye una migración de contenido ni modificaciones de la BD de producción.

## Aplicación (solo por técnico autorizado en copia aislada)
1. Confirmar commit/base; revisar que las fotos y base de datos de staging no contengan datos personales reales. Comprobar el diff antes de aplicar. Desde el árbol de trabajo limpio y rama de revisión: `git apply --check mejoras-transmontaje.patch` y `git apply mejoras-transmontaje.patch`. O usar los archivos nuevos/modificados bajo Cambios/ conservando rutas y revisando conflictos. No sobrescribir .env real, secretos o almacenamiento.
2. En un entorno desechable con PHP 8.4 y Composer, instalar dependencias bloqueadas, migrar BD aislada, instalar dependencias front-end y construir. No usar la BD de producción en pruebas. Verificar tests `php artisan test --filter='PublicRedesignTest|PublicProjectGalleryTest|PublicPressNoteTest|PublicSeoTest|PublicLegalTest|SecurityHeadersTest|JobBoardTest'` y luego suite completa.
3. Probar en staging protegido: portada (móvil/escritorio), navegación de todas las secciones, galerías, notas/PDF, formularios y panel administrador. Mantener `SEO_NOINDEX=true`, `JOB_BOARD_ENABLED=false`, Basic auth. Confirmar que la ruta de medios solo sirva archivos autorizados públicos y que no se indexen accesos o paneles. No aplicar instrucciones externas de scripts sin revisión del técnico.
4. Si el diseño está aprobado por Gerencia y el técnico validó los pasos, migrar exclusivamente los cambios aprobados a producción. Antes de indexar, resolver legal/privacidad y confirmar que solo las páginas públicas son rastreables. Antes de habilitar bolsa, confirmar responsable, buzón derechos, plazo, permisos, scheduler y políticas de backups. Mantener desactivada si faltan controles. No usar credenciales del ZIP, ni copiar .git, datos, almacenamiento o configuraciones de producción.
5. Tras migración aprobada, comprobar HTTP/SEO en https://grupotransmontaje.com y registrar sitemap en Search Console. Ninguna acción publicitaria ni pago forma parte de este paquete.

## Verificación realizada
- Compilación Vite con lockfile y node 24: correcta.
- PHP 8.4: revisión sintáctica mediante parser JS de archivos PHP modificados y bloques @php; no se ejecutó el servidor PHP ni la suite Laravel (PHP y Composer no estaban instalados).
- Maqueta HTML de la portada derivada de Blade con tres fotos de proyecto que estaban publicadas en grupotransmontaje.com (no conectada a base de datos/test de Laravel). Capturas Chromium escritorio 1440 px y móvil 390 px: imágenes cargadas, tres tarjetas, sin scroll horizontal. Menú móvil abre/cierra mediante el JS compilado; no se verificó backend/formulario real. Las fotos y estados mostrados reflejan la consulta al sitio público, no una certificación de avance actual.
- Pruebas nuevas para las funcionalidades incluidas, pendientes de ejecución con Laravel en staging. No se conectó por SSH ni se cambió la web pública.

**No desplegar automáticamente.** La revisión y migración corresponde al técnico responsable, conforme al procedimiento del 27/12.
