# Constructora Visual System Guide

## 1) Objetivo

Este documento explica como funciona la portada publica de Constructora:
- Estructura visual por componentes.
- Comportamiento del menu movil tipo hamburguesa.
- Sistema de paleta centralizada para cambiar colores desde un solo lugar.
- Pasos para agregar nuevos componentes sin romper estilos existentes.

---

## 2) Mapa de archivos

### Vista principal
- `resources/views/welcome.blade.php`
- Contiene: navbar, hero, bloque de contenido, seccion vision/objetivos y footer.

### Estilos principales
- `resources/css/app.css`
- Contiene:
  - estilos globales Tailwind existentes,
  - estilos del editor,
  - estilos de la portada bajo el scope `.constructora-home`,
  - tokens de color en `:root`.

### Interacciones JS
- `resources/js/app.js`
- Contiene:
  - logica del editor Tiptap,
  - funcion `initConstructoraMobileMenu()` para abrir/cerrar el menu movil.

---

## 3) Componentes visuales y clases clave

## 3.1 Navbar sticky

### Estructura
- Wrapper sticky: `.cst-nav-wrap`
- Contenedor: `.cst-nav`
- Logo: `.cst-logo`, `.cst-logo-mark`
- Links desktop: `.cst-nav-links`
- Herramientas desktop (buscador, redes, acceso): `.cst-nav-tools`

### Movil
- Boton hamburguesa: `.cst-nav-toggle` con atributo `data-cst-nav-toggle`
- Panel movil: `.cst-mobile-menu` con atributo `data-cst-mobile-menu`
- Contenido interno movil: `.cst-mobile-menu-inner`
- Links moviles: `.cst-mobile-links`

### Estado abierto/cerrado
- JS agrega o quita la clase `cst-mobile-open` en `body`.
- Cuando esta abierto:
  - `aria-expanded="true"` en el boton,
  - el panel movil deja de estar oculto,
  - el body se bloquea para evitar scroll de fondo.

## 3.2 Hero principal

- Seccion: `.cst-hero`
- Capa oscura: `.cst-hero-overlay`
- Contenido centrado: `.cst-hero-content`

## 3.3 Bloque informativo

- Seccion: `.cst-about`
- Imagen: `.cst-about-media`
- Texto: `.cst-about-copy`
- Boton accion: `.cst-button`

## 3.4 Vision y objetivos

- Wrapper: `.cst-focus`
- Grid tarjetas: `.cst-focus-grid`

## 3.5 Footer

- Footer general: `.cst-footer`
- Capa visual principal: `.cst-footer-main`
- Grid columnas: `.cst-footer-grid`
- Tarjetas del footer: `.cst-footer-col`
- Barra inferior: `.cst-footer-bottom`

---

## 4) Sistema de paleta centralizada (un solo archivo)

La paleta se controla en `resources/css/app.css` dentro del bloque `:root`.

Ejemplo de tokens:
- `--cst-color-bg`
- `--cst-color-paper`
- `--cst-color-ink`
- `--cst-color-accent`
- `--cst-color-border`
- `--cst-color-footer-base`
- `--cst-color-logo-grad-1` a `--cst-color-logo-grad-4`

### Recomendacion
No pongas colores directos nuevos en componentes (`#xxxxxx` o `rgb(...)`) para portada.
Si necesitas un color nuevo:
1. Crealo en `:root` como token.
2. Usalo con `var(--tu-token)` en el componente.

Esto permite cambiar toda la identidad visual desde un solo bloque central.

---

## 5) Como agregar un componente nuevo

Sigue este flujo:

1. Agrega el HTML en `resources/views/welcome.blade.php`.
2. Usa prefijo `cst-` en las clases nuevas (ejemplo: `.cst-testimonials`).
3. Agrega estilos en `resources/css/app.css` dentro del area de portada.
4. Si usas colores nuevos, define tokens en `:root`.
5. Si hay comportamiento interactivo, agrega JS en `resources/js/app.js` dentro de una funcion dedicada.
6. Si el componente debe verse bien en movil, agrega reglas en media queries existentes (`1024px` y `680px`).

---

## 6) Patron recomendado para nueva seccion

### HTML (Blade)
```html
<section id="nuevo-bloque" class="cst-shell cst-nuevo-bloque cst-reveal">
    <h2>Titulo de seccion</h2>
    <p>Contenido...</p>
</section>
```

### CSS
```css
.cst-nuevo-bloque {
    background: var(--cst-color-paper);
    color: var(--cst-color-ink);
    border: 1px solid var(--cst-color-border);
    border-radius: 0.6rem;
    padding: 2rem;
}
```

---

## 7) Comportamiento JS del menu movil

Funcion: `initConstructoraMobileMenu()` en `resources/js/app.js`

Que hace:
- Verifica que el body tenga `.constructora-home`.
- Toma referencias de:
  - `[data-cst-nav-toggle]`
  - `[data-cst-mobile-menu]`
- Abre/cierra menu en click.
- Cierra con tecla `Escape`.
- Cierra al tocar links de ancla del panel.
- Cierra automaticamente al volver a desktop (`min-width: 1025px`).

---

## 8) Checklist despues de cambios visuales

1. Build de assets:
   - `./vendor/bin/sail npm run build`
2. Verificar desktop:
   - navbar sticky,
   - menu principal,
   - hero,
   - footer.
3. Verificar movil:
   - boton hamburguesa visible,
   - panel abre/cierra,
   - bloqueo de scroll de fondo,
   - cierre por enlace y por Escape.
4. Confirmar que no agregaste colores fuera de `:root` para portada.

---

## 9) Limites actuales

- Las imagenes de portada usan URLs remotas como placeholder.
- Para produccion, se recomienda migrarlas a archivos locales (public/) o CDN propio.
