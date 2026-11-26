# Sistema de diseño — NexaEnergi

Documento de referencia obligatoria para interfaces de la plataforma NexaEnergi.

**Estado:** Fase 1–3 aplicadas (tokens, identidad, login, shell de app / navbar / sección principal / componentes globales). PDF, email e imágenes raster de cotización pendientes.

---

## Identidad comercial

| Elemento | Valor |
|----------|--------|
| Nombre comercial | NexaEnergi |
| Nombre corto | NE |
| Eslogan principal | Tecnología solar inteligente para un futuro sostenible |
| Eslogan secundario | Soluciones solares inteligentes |
| Idioma | Español |

No renombrar namespaces, modelos, tablas, rutas ni endpoints internos.

---

## Recursos gráficos

Ubicación real en el proyecto:

```text
public/assets/branding/
├── favicon.png
├── login-solar-background.webp
├── logo-ne-hexagon.png
├── logo-ne-symbol.png
├── logo-nexaenergi-dark.png
├── logo-nexaenergi-horizontal.png
└── logo-nexaenergi-light.png
```

> Nota: la ruta del brief (`public/assets/images/branding/`) se adaptó a `public/assets/branding/`, donde se depositaron los archivos. No existe `logo-nexaenergi.png`; usar `logo-nexaenergi-horizontal.png` como logotipo completo equivalente.

### Uso recomendado

| Contexto | Archivo |
|----------|---------|
| Login / fondos oscuros | `logo-nexaenergi-light.png` |
| Fondos claros (cuando el PNG lo permita) | `logo-nexaenergi-dark.png` |
| Barra / documentos horizontales | `logo-nexaenergi-horizontal.png` |
| Sidebar contraído / favicon de marca | `logo-ne-symbol.png` |
| Favicon HTML | `favicon.png` |
| Fondo login | `login-solar-background.webp` |
| Variante hexagonal | `logo-ne-hexagon.png` |

Los PNG actuales incluyen fondo negro embebido: colocarlos sobre superficies oscuras (`--ne-dark-deep`) o dentro de un contenedor oscuro.

---

## Tokens CSS

Archivo: `public/css/nexaenergi-tokens.css`

Variables principales: `--ne-primary`, `--ne-secondary`, `--ne-accent`, `--ne-energy`, superficies, textos, estados, bordes, degradados, sombras, radios y `--ne-transition`.

**Aliases legacy:** `--darkBlue` → `--ne-primary` (para no romper CSS anterior de golpe).

**Componentes:** `public/css/nexaenergi-components.css`  
Clases nuevas: `.btn-nexaenergi`, `.table-nexaenergi`  
Aliases: `.btn-allelectric`, `.table-allelectric` (misma apariencia NexaEnergi).

**Login:** `public/css/nexaenergi-login.css`  
**App shell:** `public/css/nexaenergi-app.css` (navbar, main, sección principal, cards, botones Bootstrap/legacy, tablas, Select2, modal, footer)

Orden de carga en `templates/layout.blade.php`: CSS legacy → `style.css` → tokens → componentes → app → `@stack('styles')`.

### Templates base (herencia global)

| Template | Rol |
|----------|-----|
| `templates/layout.blade.php` | HTML, assets, favicon, tipografías |
| `templates/navbar.blade.php` | Shell autenticado (navbar + main + footer) |
| `templates/navbar_errors.blade.php` | Shell de errores |
| `templates/seccion_principal.blade.php` | Layout 2 columnas (título + panel) |
| `templates/modal.blade.php` | Modal global NexaEnergi |

Cualquier vista que haga `@extends('templates.navbar')` hereda automáticamente la identidad visual.

---

## Tipografía e iconografía

- Cuerpo / formularios / tablas: **Inter**
- Encabezados: **Space Grotesk**
- Iconos: **Font Awesome 6** (ya existente; no añadir otra librería)

---

## Paleta de uso

| Token | Uso |
|-------|-----|
| `--ne-secondary` / `--ne-gradient-primary` | Acciones primarias, foco, enlaces activos |
| `--ne-accent` | Indicadores, glow, detalles |
| `--ne-energy` | Ahorro, producción, éxito, sostenibilidad |
| `--ne-danger` | Acciones destructivas (nunca confundir con primario) |
| `--ne-primary` / `--ne-dark-*` | Navbar, superficies oscuras, headers de tabla |

Evitar colores hardcodeados en vistas cuando exista variable.

---

## Stack frontend (no cambiar)

Bootstrap + jQuery + DataTables + SweetAlert + Select2 + Font Awesome.  
No introducir frameworks frontend adicionales. Vite/Tailwind (Breeze) permanece fuera del flujo de cotizaciones.

---

## Pendiente (fases siguientes)

1. Sidebar colapsable (opcional; hoy el menú es navbar horizontal moderna).
2. PDF DomPDF, email y textos legales AllElectric (autorización).
3. Sustitución de imágenes raster en `storage/imagenes_cotizaciones/`.
4. Dashboard de métricas solo si existen datos reales.

---

## Checklist de calidad

- [x] Tokens centralizados
- [x] Favicon e identidad en layout
- [x] Login rediseñado (sin cambiar auth backend)
- [x] Navbar / shell de app global
- [x] Sección principal y componentes globales (cards, forms, tablas, modales)
- [ ] PDF / correo
- [ ] QA responsive y contraste exhaustivo
