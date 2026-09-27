# Registro de Cambios: Secciones Públicas + Gestión Admin

**Fecha**: 2026-09-22  
**Versión**: 1.0.0  
**Autor**: Implementación asistida

---

## Resumen

Se añadieron **3 nuevas páginas públicas** con contenido visual (galería de fotos) y su **gestión en el panel de administración**, manteniendo el estilo visual existente del sitio.

---

## Cambios Realizados

### 1. Base de Datos (Migraciones)

| Archivo | Tabla | Descripción |
|---------|-------|-------------|
| `2026_09_22_000001_create_gallery_images_table.php` | `gallery_images` | Imágenes para la página **Galería** |
| `2026_09_22_000002_create_vehicle_images_table.php` | `vehicle_images` | Imágenes para **Venta de Vehículos** |
| `2026_09_22_000003_create_service_images_table.php` | `service_images` | Imágenes para **Servicios** |

**Estructura común**:
```sql
id (PK), path, original_name, sort_order (default 0), timestamps
```

> Ejecutar: `./vendor/bin/sail artisan migrate`

---

### 2. Modelos

| Archivo | Clase | Relación |
|---------|-------|----------|
| `app/Models/GalleryImage.php` | `GalleryImage` | Independiente (no polimórfico) |
| `app/Models/VehicleImage.php` | `VehicleImage` | Independiente |
| `app/Models/ServiceImage.php` | `ServiceImage` | Independiente |

**Patrón**: Idéntico a `PostImage` — `$fillable = ['path','original_name','sort_order']`

---

### 3. Controladores

#### `app/Http/Controllers/PublicController.php`
Métodos públicos (sin autenticación):
- `galeria()` → Vista `public.galeria` + imágenes ordenadas
- `ventaVehiculos()` → Vista `public.venta-vehiculos` + imágenes ordenadas
- `servicios()` → Vista `public.servicios` + imágenes + fallback a servicios por defecto

#### `app/Http/Controllers/MediaController.php`
CRUD unificado para admin (protegido `role:Administrador|admin`):
| Método | Ruta | Acción |
|--------|------|--------|
| `index($type)` | `GET /media/{type}` | Listar imágenes con drag & drop |
| `upload($type)` | `POST /media/{type}/upload` | Subir temporal (devuelve JSON con URL) |
| `store($type)` | `POST /media/{type}` | Guardar imágenes definitivas con orden |
| `reorder($type)` | `POST /media/{type}/reorder` | Reordenar vía AJAX (`ordered_ids[]`) |
| `destroy($type, $id)` | `DELETE /media/{type}/{id}` | Eliminar 1 imagen + archivo huérfano |
| `destroyAll($type)` | `DELETE /media/{type}` | Vaciar toda la galería |

**Tipos válidos**: `galeria`, `venta-vehiculos`, `servicios`

---

### 4. Vistas Públicas (`resources/views/public/`)

| Vista | Características |
|-------|-----------------|
| `galeria.blade.php` | Hero + grid 4/3/2/1 cols, lightbox Fancybox, `aspect-[4/3]` |
| `venta-vehiculos.blade.php` | Mismo grid, cards con título + "Consulte disponibilidad" |
| `servicios.blade.php` | Grid + sección "Compromiso" (4 cards), fallback a 3 servicios por defecto si no hay imágenes |

**Todas incluyen**:
- Header/footer públicos compartidos (`@include('partials.public.header')`)
- Navbar actualizado con enlaces a las 3 páginas
- Meta tags, fuentes, Vite assets
- `data-fancybox` para lightbox nativo

---

### 5. Rutas (`routes/web.php`)

```php
// Públicas
Route::get('galeria', [PublicController::class, 'galeria'])->name('galeria');
Route::get('venta-vehiculos', [PublicController::class, 'ventaVehiculos'])->name('venta-vehiculos');
Route::get('servicios', [PublicController::class, 'servicios'])->name('servicios');

// Admin (middleware: auth, verified, role:Administrador|admin)
Route::get('media/{type}', [MediaController::class, 'index'])->name('media.index');
Route::post('media/{type}/upload', [MediaController::class, 'upload'])->name('media.upload');
Route::post('media/{type}', [MediaController::class, 'store'])->name('media.store');
Route::post('media/{type}/reorder', [MediaController::class, 'reorder'])->name('media.reorder');
Route::delete('media/{type}/{id}', [MediaController::class, 'destroy'])->name('media.destroy');
Route::delete('media/{type}', [MediaController::class, 'destroyAll'])->name('media.destroyAll');
```

---

### 6. Navbar Público (`resources/views/partials/public/header.blade.php`)

**Desktop** (líneas 26-32) + **Mobile** (líneas 111-117):
```blade
<a href="{{ route('servicios') }}">Servicios</a>
<a href="{{ route('galeria') }}">Galería</a>
<a href="{{ route('venta-vehiculos') }}">Venta de vehículos</a>
```
Orden: Misión → Visión → **Servicios → Galería → Venta de vehículos** → Contacto

---

### 7. Navbar Admin (`resources/views/livewire/layout/navigation.blade.php`)

Tres ubicaciones (solo `Administrador|admin`):

1. **Desktop** (líneas 56-64): 3 `<x-nav-link>` con `active` dinámico
2. **Dropdown usuario** (líneas 83-93): 3 `<x-dropdown-link>`
3. **Mobile** (líneas 145-157 + 172-181): 3 `<x-responsive-nav-link>`

Rutas: `route('media.index', 'galeria')`, `route('media.index', 'venta-vehiculos')`, `route('media.index', 'servicios')`

---

### 8. Vista Admin Media (`resources/views/media/index.blade.php`)

- Grid responsive (2/3/4/5 cols) con `aspect-[4/3]`
- Drag & drop (SortableJS) → `POST /media/{type}/reorder`
- Modal de subida múltiple con preview → `POST /media/{type}/upload` → `POST /media/{type}`
- Botón eliminar por imagen → `DELETE /media/{type}/{id}`
- Badge "Orden: N" en cada card

---

## Cómo Probar

### 1. Verificar páginas públicas (sin login)

```bash
# HTTP 200 en todas
curl -s -o /dev/null -w "%{http_code}" http://localhost/galeria
curl -s -o /dev/null -w "%{http_code}" http://localhost/venta-vehiculos
curl -s -o /dev/null -w "%{http_code}" http://localhost/servicios
```

- Abrir `http://localhost/` → Navbar muestra **Servicios | Galería | Venta de vehículos**
- Click en cada enlace → Página dedicada con hero + grid vacío (estado inicial)

### 2. Subir imágenes (admin)

1. Login como usuario con rol `Administrador` o `admin`
2. Dropdown usuario (avatar superior derecho) → **Gestionar Galería / Gestionar Vehículos / Gestionar Servicios**
3. Click **"Subir imágenes"** → Seleccionar múltiples archivos (max 10MB c/u)
4. Previews aparecen → Click **"Guardar"**
5. Grid se actualiza con thumbnails + badge de orden
6. Arrastrar cards para reordenar → Se persiste automáticamente
7. Click 🗑️ en card → Confirmar → Imagen eliminada + archivo borrado de disco

### 3. Verificar lightbox (público)

1. Ir a `http://localhost/galeria` (tras subir imágenes)
2. Click en cualquier imagen → Abre Fancybox fullscreen
3. Navegar ← →, zoom con rueda, ESC para cerrar

### 4. Verificar rutas registradas

```bash
docker exec urban-drive-garage-sl-laravel.test-1 php artisan route:list | grep -E "galeria|venta-vehiculos|servicios|media"
```

Debe mostrar 3 GET públicas + 6 rutas admin (GET, 2 POST, POST reorder, DELETE, DELETE all)

---

## Estructura de Archivos Creados/Modificados

```
database/migrations/
├── 2026_09_22_000001_create_gallery_images_table.php
├── 2026_09_22_000002_create_vehicle_images_table.php
└── 2026_09_22_000003_create_service_images_table.php

app/Models/
├── GalleryImage.php
├── VehicleImage.php
└── ServiceImage.php

app/Http/Controllers/
├── PublicController.php          (nuevo)
└── MediaController.php           (nuevo)

resources/views/
├── public/
│   ├── galeria.blade.php
│   ├── venta-vehiculos.blade.php
│   └── servicios.blade.php
├── media/
│   └── index.blade.php           (admin)
├── partials/public/
│   └── header.blade.php          (modificado: +3 enlaces)
└── livewire/layout/
    └── navigation.blade.php      (modificado: +3 opciones admin)

routes/
└── web.php                       (modificado: +9 rutas)
```

---

## Notas Técnicas

- **Almacenamiento**: `storage/app/public/{galeria|venta-vehiculos|servicios}/` (symlink `php artisan storage:link` ya existe)
- **Limpieza huérfanos**: `MediaController::destroy()` y `destroyAll()` borran archivo físico si no hay otra BD referenciando mismo `path`
- **Validación**: `max:10240` (10MB) en upload, `max:50` archivos (galería/vehículos), `max:30` (servicios)
- **Orden**: `sort_order` entero, 0-based, actualizado en batch transaccional
- **Seguridad**: Rutas admin requieren `role:Administrador|admin` (Spatie Permission)

---

## Rollback (si necesario)

```bash
# Borrar tablas
./vendor/bin/sail artisan migrate:rollback --step=3

# Borrar archivos creados (manual)
rm app/Models/GalleryImage.php
rm app/Models/VehicleImage.php
rm app/Models/ServiceImage.php
rm app/Http/Controllers/PublicController.php
rm app/Http/Controllers/MediaController.php
rm -r resources/views/public
rm -r resources/views/media
# Revertir cambios en header.blade.php, navigation.blade.php, web.php
```