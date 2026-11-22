# Gestión de imágenes de proyectos

## Qué cambia

Las imágenes de los proyectos dejan de vivir en las columnas JSON `gallery_proceso`
y `gallery_resultado` y pasan a la tabla `project_images`, con una fila por imagen.
Esto permite:

- Borrar, reemplazar, mover y reordenar imágenes individuales.
- Marcar una portada explícita, incluso usando una imagen de una galería.
- Separar portada dedicada de las galerías de proceso y resultado.
- Eliminar archivos físicos solo cuando ninguna imagen los referencia.

Las columnas heredadas se conservan como respaldo durante la transición. La ficha
pública usa primero `project_images` y cae a las columnas antiguas si un proyecto
todavía no ha sido migrado.

## Modelo

`project_images`:

| Campo | Uso |
|---|---|
| `project_id` | FK con borrado en cascada |
| `collection` | `portada`, `proceso` o `resultado` |
| `path` | Ruta relativa en el disco de medios o URL externa heredada |
| `original_name` | Nombre original del archivo |
| `sort_order` | Orden dentro de la colección |
| `is_cover` | Una sola imagen marcada por proyecto |

Invariantes principales:

- `proceso` y `resultado`: máximo 30 imágenes.
- `portada`: máximo 1 imagen.
- Una portada puede ser una imagen de galería o una subida dedicada.
- Si no hay portada explícita, `Project::coverUrl()` usa la primera imagen de
  `resultado`, luego de `proceso`, y solo al final el placeholder.

## Interfaz

- Formulario Livewire `App\Livewire\Admin\ProjectForm` para crear y editar.
- Tres bloques visuales: Portada, Proceso de ejecución y Resultado final.
- Dropzone con arrastrar y soltar, previews y estados de carga.
- Acciones inmediatas sobre imágenes guardadas: borrar, reemplazar, mover,
  ordenar y marcar como portada.
- Los cambios sobre imágenes nuevas se confirman al guardar el proyecto.
- La ficha pública prioriza la galería según el estado: `Finalizada` muestra
  primero Resultado y `En ejecución` muestra primero Proceso.

## Disco de medios

`config/media.php` centraliza `MEDIA_DRIVER`. Se eliminó el uso directo de
`env('MEDIA_DRIVER')` en controladores porque con `config:cache` ese valor
puede resolverse como `null`.

## Despliegue

```bash
php artisan migrate --force
php artisan projects:backfill-images --dry-run
php artisan projects:backfill-images
php artisan config:cache
php artisan view:cache
```

El backfill es idempotente: omite proyectos que ya tienen filas en
`project_images`. Se puede limitar a un proyecto con `--project=ID`.

Además, al abrir el editor de un proyecto antiguo sin filas en
`project_images`, el formulario importa automáticamente sus imágenes heredadas
antes de mostrarlas, de modo que nunca se pierden al añadir nuevas fotos.

## Rollback

Las columnas antiguas no se eliminan, así que se puede volver a la versión
anterior sin pérdida de datos. La tabla `project_images` puede quedarse o
eliminarse con una migración posterior una vez validada la migración.

## Tests

- `tests/Feature/Admin/ProjectImageManagementTest.php`
- `tests/Feature/Admin/MediaManagementTest.php`
- `tests/Feature/PublicProjectGalleryTest.php`
