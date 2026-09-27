# CLONAR.md — Runbook para duplicar el proyecto base en sitios hermanos

Documento guía para **regenerar los 10 proyectos hijos** a partir de
`urban-drive-garage-sl` reutilizando el backend y modelos, sin reconstruir
`vendor`/`node_modules` localmente y preservando la portabilidad local/producción.

---

## 1. Qué se reutiliza (NO se cambia)

| Capa | Archivos | Notas |
|------|----------|-------|
| Auth / Login | `app/Http/Controllers/Auth/*`, `routes/auth.php`, `app/Livewire/Forms/LoginForm.php`, vistas Volt en `resources/views/pages/auth` | Idénticos en todos los sitios |
| Creación de posts | `app/Livewire/Posts/CreatePost.php`, `app/Http/Controllers/PostController.php` (métodos autenticados) | Idénticos |
| Gestión de contenido | `app/Http/Controllers/ContentManagementController.php`, `app/Livewire/ContentManagementForm.php` | Idénticos |
| Perfil / Dashboard | `app/Livewire/...`, `resources/views/dashboard.blade.php`, `profile.blade.php` | Idénticos |
| Modelos | `app/Models/*` | Idénticos (misma BD) |
| Migraciones | `database/migrations/*` | Idénticos |
| Roles/permisos | `database/seeders/*` | Idénticos (seed admin@constructora.com / password) |
| Admin panel | `resources/views/admin/*`, `resources/views/livewire/layout/*`, `resources/views/media/*` | Idéntico (consistencia de gestión) |
| Deploy | `Dockerfile`, `docker/*`, `compose.yaml`, `.env.example` | Idénticos |

## 2. Qué SÍ cambia por sitio (look & feel público + contenido)

| Área | Archivos | Qué hacer |
|------|----------|-----------|
| Paleta y fuentes | `tailwind.config.js` | Cambiar `colors.brand`, `fontFamily`, sombras, fondos industriales |
| Home | `resources/views/welcome.blade.php` | Reescribir hero, secciones, CTAs según el concepto del sitio |
| Páginas públicas | `resources/views/public/*` | Reescribir servicios/proyectos/galería por rubro |
| Header/Footer públicos | `resources/views/partials/public/*` | Navegación exacta del sitio + marca + accesos login/panel |
| Rutas públicas | `routes/web.php` (solo el bloque público fuera de auth) | Añadir/cambiar rutas de visualización pública |
| Contenido | `database/seeders/` + `site_contents` (ya migrado: misión, visión, contacto) | Cargar contenido/misión/visión del sitio en admin |
| Imágenes | `storage/app/public` + admin `Media` | Logos, héroes, proyectos vía panel |

> **Regla dura:** los controladores de login, posts, contenido y perfil NO se
> tocan. Solo cambian los que manipulan rutas y permiten visualizar contenido
> específico de cada página (p. ej. `PublicController`, `routes/web.php`).

## 3. Comandos de instalación (por sitio)

Requiere: Docker corriendo, `rsync`, y haber creado antes el `.env`.

```bash
# Desde el proyecto BASE
cd /home/sneiker1/urban-drive-garage-sl

# 1) Clonar sitio (hardlinks local de vendor + node_modules)
./docs/clonar_sitio.sh <nombre-destino>

# 2) Dentro del sitio nuevo: primer arranque completo
cd /home/sneiker1/<nombre-destino>
./vendor/bin/sail up -d
./vendor/bin/sail artisan key:generate --force   # si php host no lo generó
./vendor/bin/sail artisan storage:link
./vendor/bin/sail artisan migrate --seed          # login: admin@constructora.com / password

# 3) Desarrollo local
./vendor/bin/sail up
./vendor/bin/sail npm run dev

# 4) Producción (Railway): el Dockerfile reconstruye deps/asset (sin hardlinks)
#    En el panel: APP_URL=https://<app>.up.railway.app, APP_ENV=production,
#    DB_* del addon, y start extra: php artisan storage:link && php artisan migrate --force
```

## 4. Personalizar el look & feel (orden recomendado)

1. `tailwind.config.js` — paleta `brand`, fuentes, sombras. (CSS centralizado)
2. `resources/views/partials/public/header.blade.php` + `footer.blade.php` — navegación exacta + marca + accesos.
3. `resources/views/welcome.blade.php` — hero + secciones del home.
4. `resources/views/public/*` — páginas secundarias públicas.
5. `routes/web.php` — rutas públicas nuevas/cambios de URL.
6. Cargar contenido real (misión/visión/contacto) + imágenes vía panel admin.

## 5. Producción sin dolores de cabeza

- Los hardlinks son **solo locales**. Al hacer `COPY . .` en el Dockerfile, Docker
  copia el **contenido** y rompe los hardlinks — nunca se despliegan referencias.
- Cada sitio es un **repo/Docker autónomo** con su propio `Dockerfile`,
  `docker/*`, `compose.yaml` y `.env.example` copiados del base.
- En Railway: configura solo variables de entorno + `storage:link`/`migrate`
  en el start. Nunca `.env` en git.

## 6. Los 10 sitios objetivo (según PAGINAS_ADICIONALES.md)

| # | Nombre del sitio (carpeta sugerida) | Concepto |
|---|-----------------------------------|----------|
| 1 | `common-space-fitters` | B2B coordinación de montaje internacional |
| 2 | `wowee` | Editorial/productos esenciales (afiliación) |
| 3 | `tmj-group` | Consultoría internacional, inversiones, real estate |
| 4 | `transmontaje-syf` | Constructora de obra pública |
| 5 | `sutesyf` | E-commerce B2B ferretería/proveedor técnico |
| 6 | `sefam` | Fabricante de mobiliario a medida |
| 7 | `project-travel-manager` | Gestión de alojamientos turísticos |
| 8 | `global-office-consulting` | Consultoría de gestión empresarial |
| 9 | `sf-global-capital` | Holding empresarial |
| 10 | `gestion-de-activos-syf` | Sociedad patrimonialista inmobiliaria |

Estructura de navegación, secciones, textos, CTAs y formularios exactos de cada
uno viven en **PAGINAS_ADICIONALES.md** (copiado como referencia en la raíz de
este proyecto y disponible para la fase de maquetación).