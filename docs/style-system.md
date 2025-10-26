# Sistema de estilos: guía técnica

## Variables CSS (roles principales)
- `--primary`, `--primary-hover`, `--primary-active`, `--primary-contrast`
- `--secondary`, `--secondary-hover`, `--secondary-active`, `--secondary-contrast`
- `--surface`, `--surface-contrast`, `--surface-muted`
- `--gray-50`..`--gray-900`
- `--radius-sm`, `--radius-md`, `--border-width`
- `--shadow-sm`, `--shadow-md`, `--shadow-lg`
- `--transition-fast`, `--transition-base`

Estas variables se definen globalmente en `base.css` y se ajustan por tema en `themes.css` bajo `[data-theme="light|dark"]` y por marca en `[data-brand="..."]`.

## Temas y marcas
- Temas: `[data-theme="light"]` y `[data-theme="dark"]`.
- Marcas: ejemplos `ap`, `rose` y nueva `tuMarca`.
- Para seleccionar desde UI, usar los controles con `data-theme-toggle` y `data-brand-toggle`.

## Convenciones BEM y utilidades
- BEM: `bloque__elemento--modificador` en componentes (ver `components.css`).
- Utilidades clave:
  - `u-disabled`, `u-pointer-none`
  - `u-transition-fast`, `u-transition-base`, `u-theme-transition`
  - `u-bg-primary`, `u-bg-secondary`, `u-border`, `u-border-secondary`
  - `u-ring-focus`, `u-outline-focus`, `u-visually-hidden`

## Ejemplos de implementación
- Botón primario: `<button class="btn btn--primary u-transition-base">` usa `--primary` y `--primary-contrast`.
- Card de evento: `.event-card` consume `--surface` y sombras `--shadow-*`.
- Cambios de tema/marca programáticos:
  ```html
  <html data-theme="light" data-brand="tuMarca">
  ```
  o desde JS global (`resources/js/app.js`) usando persistencia en `localStorage`.

## Transiciones suaves entre temas
- La clase `.u-theme-transition` se aplica temporalmente al `<html>` y sus descendientes para suavizar color, fondo y borde.
- Respeta `prefers-reduced-motion` evitando animaciones cuando el usuario lo prefiere.

## Pruebas visuales (Playwright)
- Configuración en `playwright.config.ts` con `webServer` apuntando a Laravel.
- Ejecutar:
  - `npm run test:vr` para comparar con snapshots.
  - `npm run test:vr:update` para actualizar snapshots.
- Umbrales usados:
  - `maxDiffPixels: 100-120`, `maxDiffPixelRatio: 0.01-0.012`, `threshold: 0.2`.
- Pruebas en `tests/style-guide.spec.ts` recorren `/style-guide` y `/login` con combos `light|dark` × `default|tuMarca`.

## Añadir una nueva marca
- En `themes.css`, crear bloque:
  ```css
  :root[data-brand="miMarca"],
  [data-brand="miMarca"] {
    --primary: #xxxxxx;
    --primary-contrast: #yyyyyy;
    --primary-hover: #xxxxxx;
    --primary-active: #xxxxxx;
    --secondary: #xxxxxx;
    --secondary-contrast: #yyyyyy;
    --secondary-hover: #xxxxxx;
    --secondary-active: #xxxxxx;
  }
  ```
- Verificar contraste con WCAG (ratio ≥ 4.5:1 para texto normal).

## Buenas prácticas
- Importar `themes.css` al final de `app.css` para asegurar precedencia.
- Usar `var(--primary)`/`var(--secondary)` en componentes y utilidades.
- Mantener consistencia de estados hover/active y foco visible.