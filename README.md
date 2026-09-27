# Urban Drive Garage

Plataforma web de **Urban Drive Garage** (taller mecánico / chapa y pintura / venta de vehículos). Construida con **Laravel**, **Livewire** y **TipTap**, con autenticación, gestión de roles/permisos, publicaciones, vehículos, trabajos y contenido del sitio.

---

## Tabla de contenidos

1. [Resumen del stack](#resumen-del-stack)
2. [Requisitos previos](#requisitos-previos)
3. [Primer arranque (setup)](#primer-arranque-setup)
4. [Flujo de trabajo diario (desarrollo)](#flujo-de-trabajo-diario-desarrollo)
5. [Construcción para producción](#construcción-para-producción)
6. [Regla de oro: configuración por entorno](#regla-de-oro-configuración-por-entorno)
7. [Despliegue en Railway](#despliegue-en-railway)
8. [Comandos útiles](#comandos-útiles)
9. [Solución de problemas](#solución-de-problemas)

---

## Resumen del stack

| Capa        | Tecnología                                                        |
|-------------|-------------------------------------------------------------------|
| Backend     | PHP 8.4 / Laravel                                                 |
| Frontend    | Blade + Alpine.js + Tailwind + Vite                               |
| Editor      | TipTap (vía powered by Alpine)                                    |
| Estado/UI   | Livewire (subida de archivos, formularios reactivos)              |
| Base de datos | MySQL 8.4 (local via Sail / Railway)                             |
| Cache/Cola  | Redis + Database driver                                           |
| Local       | Laravel Sail (Docker)                                             |
| Producción  | Docker + Nginx + PHP-FPM (Railway)                                |

---

## Requisitos previos

- [Docker](https://www.docker.com/) con el motor corriendo.
- `composer` y `node` instalados en el host (Sail los usa para la mayoría de tareas, pero ciertos comandos se lanzan desde fuera).
- Bash/Zsh.

---

## Primer arranque (setup)

1. **Copiar variables y generar llave:**
   ```bash
   cp .env.example .env        # local: ajusta APP_URL=http://localhost y credenciales BD
   ./vendor/bin/sail artisan key:generate
   ```

2. **Levantar los servicios y migrar con seeders:**
   ```bash
   ./vendor/bin/sail up -d
   ./vendor/bin/sail artisan migrate --seed
   ```

3. **Crear el symlink de almacenamiento** (para servir imágenes de `storage/app/public`):
   ```bash
   ./vendor/bin/sail artisan storage:link
   ```
   Esto crea `public/storage`. Sin él, las imágenes subidas responden **403/404**.

4. **Compilar/o usar dev server de Vite** según el modo (ver secciones siguientes).

5. **Usuario seed** (definido en `database/seeders/RolesAndAdminSeeder.php`):
   ```
   Email:    admin@constructora.com
   Password: password
   Rol:      Administrador
   ```

---

## Flujo de trabajo diario (desarrollo)

El día a día mantiene **hot-reload** de JS/CSS. Abre **dos terminales**.

```bash
# Terminal 1 — servicios + servidor de la app (puerto 80)
./vendor/bin/sail up

# Terminal 2 — dev server de Vite (puerto 5173, hot-reload)
./vendor/bin/sail npm run dev
```

- App disponible en: **http://localhost** (por ejemplo `http://localhost/posts/create`).
- Vite inyecta los assets en caliente; Laravel lo detecta automáticamente por `public/hot`.
- `APP_URL` **no se toca** en este modo.

---

## Construcción para producción

Cuando quieras emular producción localmente (mismos pasos que el `Dockerfile`):

```bash
./vendor/bin/sail npm run build   # genera public/build (assets estáticos)
./vendor/bin/sail artisan config:cache
./vendor/bin/sail artisan route:cache
./vendor/bin/sail artisan view:cache
```

En producción no se usa `npm run dev`; se sirven los assets ya compilados.

---

## Regla de oro: configuración por entorno

> **El código es idéntico en todos los entornos; la configuración varía. Nunca cambies código ni `APP_URL` por un entorno concreto.**

| Variable | Local              | Producción (Railway)                    |
|----------|--------------------|-----------------------------------------|
| `APP_URL`| `http://localhost` | URL pública, p. ej. `https://app.up.railway.app` |
| `APP_ENV`| `local`            | `production`                            |
| `APP_DEBUG`| `true`          | `false`                                 |
| `DB_*`   | Sail (mysql/sail/password) | Variables del servicio de Railway  |
| Cachés   | recarga sola       | `config:cache` / `route:cache` / `view:cache` |
| Assets   | `npm run dev` + `public/hot` | `npm run build` + `public/build`   |

**Reglas inflexibles para no romperlo:**
1. `APP_URL` siempre es la URL pública de la app
2. `.env` **no** se versiona (está en `.gitignore`). `.env.example` sí, como plantilla.
3. `public/storage`, `public/hot` y `public/build` están en `.gitignore` (no se versionan).
4. Cambios de configuración: en el panel de Railway (producción) o en `.env` (local) — nunca en código.

---

## Despliegue en Railway

El `Dockerfile` ya compila assets (`npm run build`) y sirve con Nginx + PHP-FPM mediante `docker/nginx.conf` y `docker/supervisord.conf`. En Railway solo hay que **configurar variables**, no tocar `.env`:

1. En el panel del servicio, define las variables:
   - `APP_ENV=production`
   - `APP_DEBUG=false`
   - `APP_URL=https://<tu-app>.up.railway.app`
   - `APP_KEY` (generala con `php artisan key:generate`)
   - Variables `DB_*` apuntando al addon de bases de datos (MySQL/Postgres).
   - `SESSION_DRIVER`, `CACHE_STORE`, cola y correo según el addon que uses.
2. **Ejecutar bootstrap al desplegar** (start command o paso de deploy):
   ```bash
   php artisan storage:link
   php artisan migrate --force
   ```
   El `Dockerfile`/`CMD` debe garantizar que estos pasos corran con **volúmenes persistentes** para `storage/app/public` (el `.gitignore` no versiona `public/storage`).

3. No versiones `public/hot` ni `public/build` (ya están ignorados).

---

## Comandos útiles

```bash
# Servicios
./vendor/bin/sail up -d          # levantar en background
./vendor/bin/sail up             # levantar en foreground (logs)
./vendor/bin/sail down           # detener

# Tareas
./vendor/bin/sail artisan migrate --seed
./vendor/bin/sail artisan storage:link
./vendor/bin/sail npm run dev    # hot-reload
./vendor/bin/sail npm run build  # assets de producción
./vendor/bin/sail composer install

# Reset limpio
./vendor/bin/sail down -v        # borra volúmenes (BD) — CUIDADO: destruye datos locales
```

---

## Solución de problemas

**Imagen subida da 403/404 al mostrarse**
→ Falta el symlink. Ejecuta:
```bash
./vendor/bin/sail artisan storage:link
```
y verifica que `public/storage` existe (debe apuntar a `storage/app/public`).

**La app devuelve 404 en rutas pero abre al cambiar `APP_URL`**
→ Nunca apuntes `APP_URL` a un puerto de dev-tooling. Debe ser la URL pública de la app (ver [Regla de oro](#regla-de-oro-configuración-por-env)).

**Cambios de JS/CSS no se reflejan en local**
→ Asegúrate de que `./vendor/bin/sail npm run dev` está corriendo y que `public/hot` existe.

**Cache vieja tras cambiar configuración**
```bash
./vendor/bin/sail artisan config:clear
./vendor/bin/sail artisan cache:clear
./vendor/bin/sail artisan view:clear
```