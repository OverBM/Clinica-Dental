## Why

El sistema de iconos del proyecto usa el webfont **Material Symbols** de Google Fonts en lugar de SVG inline, lo que causa tres problemas concretos: (1) los iconos se desalinean dentro de botones y enlaces porque el webfont no respeta las dimensiones del contenedor de forma predecible, (2) si el webfont de Google no carga (firewall corporativo común en clínicas peruanas), los iconos aparecen como texto literal roto (e.g. "person_add" en lugar del icono real), y (3) cualquier consumidor del webfont agrega un request externo a `fonts.googleapis.com` por cada visita. Adicionalmente, el componente `<x-tooth-3d>` tiene un bug preexistente: el atributo `onload="iniciarTooth3D()"` se ejecuta **antes** de que se defina la función `window.iniciarTooth3D`, lo que produce `Uncaught ReferenceError: iniciarTooth3D is not defined` en la consola. Resultado: el "modelo dental" del dashboard y de las vistas operativas nunca se renderiza.

## What Changes

- Instalar el paquete npm `@material-symbols/svg-400` (Apache 2.0, 2000+ iconos, cobertura 100% del universo de iconos del proyecto) **temporalmente** vía `npm install --save-dev`
- Crear un script PHP `D:\generar-iconos.php` que lee los archivos `.svg` de `node_modules/@material-symbols/svg-400/outlined/` y genera **56 archivos `.blade.php`** en `resources/views/components/icons/<nombre>.blade.php`, uno por cada nombre único del map de aliases del `<x-icon>` actual
- Cada archivo `.blade.php` contiene un único `<svg>` con el path de Material Symbols, heredando el `width: 1em; height: 1em; fill: currentColor` que ya provee el paquete oficial
- **Reescribir** el componente `resources/views/components/icon.blade.php` para que use `<x-dynamic-component :component="'icons.' . $icono">` con el map de aliases (calendario → calendar_today, buscar → search, etc). Mantiene la API `<x-icon name="X" class="Y">` sin cambios para los consumidores
- **Migrar los 58 `<span class="material-symbols-outlined">X</span>` directos** en 7 archivos (`dashboard.blade.php`, `layouts/navigation.blade.php`, `layouts/app.blade.php`, `profile/edit.blade.php`, `pacientes/index.blade.php`, `citas/index.blade.php`, `components/icon.blade.php`) a `<x-icon name="X" class="Y">`. Las clases Tailwind (`text-sm`, `text-6xl`, `text-primary`, etc.) se migran tal cual al `<x-icon>`. Los `style="font-variation-settings..."` se descartan (no aplican a SVG)
- **Reemplazar** el efecto `FILL` variable de Material Symbols en `layouts/navigation.blade.php` línea 20 (dashboard activo) con clases condicionales Tailwind: `text-primary` cuando activo, `text-on-surface-variant` cuando inactivo
- **Arreglar el bug** de `<x-tooth-3d>` reordenando los scripts: el `<script>` inline que define `window.iniciarTooth3D = function() {...}` debe ir **ANTES** del `<script src="...three.min.js" onload="iniciarTooth3D()">`. Three.js se mantiene (no se reemplaza por SVG), solo se reordena para que cuando three.js termine de cargar, la función ya exista
- **Eliminar** el `<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined...">` de `resources/views/layouts/app.blade.php` y `resources/views/layouts/guest.blade.php`
- **Desinstalar** la dependencia temporal con `npm uninstall @material-symbols/svg-400` después de generar los archivos
- **Resultado final**: 56 archivos `.blade.php` de iconos en `/resources/`, sin dependencia npm agregada al `package.json` final, sin request externo a Google Fonts en cada visita
- **No se commitea nada** — todo el cambio se queda local para validación
- **Sin cambios de backend** (PHP, rutas, controladores, modelos, migraciones) — solo frontend

## Capabilities

### New Capabilities

- `sistema-iconos-svg-material`: Sistema de iconografía basado en SVG inline de Material Symbols (Apache 2.0) con 56 archivos `.blade.php` en `resources/views/components/icons/`, accesibles vía `<x-icon name="X" class="Y">`. Cero requests externos, zero webfonts, color via `currentColor`, tamaño via `em` units (text-sm → 14px, text-6xl → 60px, etc.)
- `tooth-3d-threejs-fix`: Componente `<x-tooth-3d>` con el bug del orden de scripts corregido. Three.js se mantiene como dependencia, solo se reordena la definición de `window.iniciarTooth3D` para que exista cuando three.js termine de cargar

### Modified Capabilities

*(No hay specs existentes en `openspec/specs/` que modificar con cambio de requirements; los cambios al `<x-icon>` y `<x-tooth-3d>` son solo implementación, no cambian comportamiento observable más allá de arreglar bugs.)*

## Impact

- **Archivos nuevos** (57 archivos):
  - 1 script PHP temporal: `D:\generar-iconos.php` (no se commitea, se borra al final)
  - 56 archivos `.blade.php` en `resources/views/components/icons/`:
    - `account_tree`, `add`, `arrow_back`, `arrow_forward`, `badge`, `calendar_month`, `calendar_today`, `cancel`, `check`, `check_circle`, `clinical_notes`, `close`, `dashboard`, `delete`, `delete_forever`, `description`, `download`, `edit`, `error`, `event`, `event_available`, `event_busy`, `expand_more`, `filter_list`, `grid_view`, `group`, `group_off`, `healing`, `help_outline`, `history_edu`, `home`, `inbox`, `info`, `language`, `lightbulb`, `location_on`, `lock`, `logout`, `mail`, `medical_services`, `medication`, `menu`, `more_vert`, `monitoring`, `note`, `notifications`, `person`, `person_add`, `phone`, `picture_as_pdf`, `print`, `schedule`, `search`, `select_check_box`, `settings`, `sort`, `stethoscope`, `strategy`, `support`, `sync`, `table_chart`, `upload`, `verified`, `warning`
- **Archivos modificados** (10 archivos):
  - `resources/views/components/icon.blade.php` — reescrito con `<x-dynamic-component>`
  - `resources/views/components/tooth-3d.blade.php` — reordenado scripts
  - `resources/views/layouts/app.blade.php` — eliminar `<link>` Material Symbols + migrar `<span>` interno
  - `resources/views/layouts/guest.blade.php` — eliminar `<link>` Material Symbols
  - `resources/views/layouts/navigation.blade.php` — migrar 20 `<span>` + FILL → text-{primary|on-surface-variant}
  - `resources/views/dashboard.blade.php` — migrar 13 `<span>`
  - `resources/views/profile/edit.blade.php` — migrar 3 `<span>`
  - `resources/views/pacientes/index.blade.php` — migrar 8 `<span>`
  - `resources/views/citas/index.blade.php` — migrar 12 `<span>`
  - `resources/css/app.css` — agregar clase `.icono-svg { width: 1em; height: 1em }` (redundante con el paquete, pero asegura compatibilidad)
- **Sin cambios**:
  - `package.json` final (la dependencia es temporal, se desinstila)
  - `tailwind.config.js`, `vite.config.js` se quedan igual
  - Ningún archivo PHP de backend
  - Ninguna ruta, modelo, migración, controlador
- **Archivos temporales** (fuera de `/resources/`, no se commitean):
  - `D:\generar-iconos.php` — script de generación
  - `package.json` durante la instalación (luego se desinstala)
  - `node_modules/@material-symbols/svg-400/`
- **Tests**: 18 archivos de tests, **NINGUNO** referencia Material Symbols, three.js o `<x-icon>`. Sin riesgo de romper tests
- **Cache**: Vite solo compila CSS y JS, no procesa SVGs. No requiere rebuild. `php artisan view:clear` sí es necesario
- **Beneficio**: eliminación de request externo a `fonts.googleapis.com` (~30KB), mejor accesibilidad (SVG inline es nativo), renderizado consistente entre navegadores, sin dependencia de red
- **Riesgo bajo**: cambio cosmético, no cambia lógica
- **Riesgo medio**: alinear 7 archivos con muchos `<span>`; un error de sintaxis rompe la vista
