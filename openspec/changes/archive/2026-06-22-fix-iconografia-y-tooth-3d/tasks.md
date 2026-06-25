## 1. Convenciones y alcance

- [x] 1.1 Verificar que el OUTPUT final se mantiene estrictamente dentro de `resources/`
- [x] 1.2 NO commitear nada durante esta iteración (todo local para validación)
- [x] 1.3 NO tocar `package.json` final, `tailwind.config.js`, `vite.config.js`, ni archivos PHP de backend
- [x] 1.4 Mantener la API `<x-icon name="X" class="Y">` retrocompatible
- [x] 1.5 Usar convención: archivos .blade.php con UN solo `<svg>` (sin directivas Blade)

## 2. Generar los 56 iconos SVG

- [x] 2.1 Instalar `@material-symbols/svg-400` con `npm install --save-dev @material-symbols/svg-400`
- [x] 2.2 Verificar que la instalación creó `node_modules/@material-symbols/svg-400/outlined/`
- [x] 2.3 Crear `D:\generar-iconos.php` con el script generador
- [x] 2.4 El script lee los 56 nombres del map de aliases del `<x-icon>` actual
- [x] 2.5 El script busca cada `.svg` en `node_modules/@material-symbols/svg-400/outlined/<nombre>.svg`
- [x] 2.6 El script genera `resources/views/components/icons/<nombre>.blade.php` con el contenido del `<svg>`
- [x] 2.7 El script valida con `file_exists()` y reporta warnings para iconos faltantes
- [x] 2.8 El script muestra resumen al final: "56 OK, 0 faltantes" o "X OK, Y faltantes: nombres"
- [x] 2.9 Ejecutar `php D:\generar-iconos.php` y verificar que se crean 56 archivos
- [x] 2.10 Verificar que 3 archivos de muestra tienen el contenido correcto (dashboard, search, calendar_today)
- [x] 2.11 Desinstalar con `npm uninstall @material-symbols/svg-400`
- [x] 2.12 Verificar que `package.json` no tiene la dependencia agregada

## 3. Reescribir <x-icon>

- [x] 3.1 Reescribir `resources/views/components/icon.blade.php` con la nueva implementación
- [x] 3.2 Mantener el map de aliases (calendario → calendar_today, etc) tal cual
- [x] 3.3 Usar `<x-dynamic-component :component="'icons.' . $icono" {{ $attributes }} />` para el dispatch
- [x] 3.4 Agregar fallback: si el archivo no existe, renderizar `help_outline`
- [x] 3.5 Quitar el `style="font-variation-settings: 'FILL' 0, ..."` (no aplica a SVG)
- [x] 3.6 Mantener `$attributes` propagación para `class`, `style`, etc
- [x] 3.7 Verificar que `<x-icon name="X">` y `<x-icon name="X" class="Y">` funcionan ambos

## 4. Agregar CSS defensivo

- [x] 4.1 Agregar a `resources/css/app.css` la clase `.icono-svg { width: 1em; height: 1em; flex-shrink: 0; vertical-align: middle; }`
- [x] 4.2 Ejecutar `npm run build` para compilar el CSS
- [x] 4.3 Verificar que el CSS compilado tiene la clase

## 5. Arreglar <x-tooth-3d> reordenando scripts

- [x] 5.1 Abrir `resources/views/components/tooth-3d.blade.php`
- [x] 5.2 Mover el `<script>` inline que define `window.iniciarTooth3D = function() {...}` ANTES del `<script src="...three.min.js" onload="iniciarTooth3D()">`
- [x] 5.3 Verificar que el bloque `@once @push('scripts')` ahora tiene: PRIMERO el script de definición, DESPUÉS el script de three.js
- [x] 5.4 NO cambiar la lógica interna de la función `iniciarTooth3D`
- [x] 5.5 NO eliminar la carga de three.js
- [x] 5.6 Ejecutar `php artisan view:clear`

## 6. Quitar webfont de layouts

- [x] 6.1 En `resources/views/layouts/app.blade.php` línea 12, eliminar el `<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined...">`
- [x] 6.2 En `resources/views/layouts/guest.blade.php` línea 12, eliminar el mismo `<link>`
- [x] 6.3 Mantener los webfonts de Manrope e Inter (sí se usan para tipografía)

## 7. Migrar <span> directos en dashboard

- [x] 7.1 Abrir `resources/views/dashboard.blade.php`
- [x] 7.2 Línea 31: `<span class="material-symbols-outlined">arrow_forward</span>` → `<x-icon name="arrow_forward">`
- [x] 7.3 Línea 45: `<span class="material-symbols-outlined text-tertiary-fixed">grid_view</span>` → `<x-icon name="grid_view" class="text-tertiary-fixed">`
- [x] 7.4 Línea 50: `person_add` → `<x-icon name="person_add" class="text-tertiary-fixed-dim">`
- [x] 7.5 Línea 54: `calendar_today` → `<x-icon name="calendar_today" class="text-tertiary-fixed-dim">`
- [x] 7.6 Línea 58: `history_edu` → `<x-icon name="history_edu" class="text-tertiary-fixed-dim">`
- [x] 7.7 Línea 62: `payments` → `<x-icon name="payments" class="text-tertiary-fixed-dim">`
- [x] 7.8 Línea 71: `search` con clases `absolute left-4 top-1/2 -translate-y-1/2 text-white/50` → `<x-icon name="search" class="absolute left-4 top-1/2 -translate-y-1/2 text-white/50">`
- [x] 7.9 Línea 85: `event_available` con `text-white` → `<x-icon name="event_available" class="text-white">`
- [x] 7.10 Línea 101: `calendar_month` con `text-6xl text-on-tertiary-container` y `style="font-variation-settings: 'FILL' 0, 'wght' 200;"` → `<x-icon name="calendar_month" class="text-6xl text-on-tertiary-container">` (descartar el style)
- [x] 7.11 Línea 135: `schedule` con `text-sm text-on-surface-variant` → `<x-icon name="schedule" class="text-sm text-on-surface-variant">`
- [x] 7.12 Líneas 150, 156, 160: `check_circle`, `stethoscope`, `edit` con `text-sm align-middle` → `<x-icon name="X" class="text-sm">` (descartar align-middle)
- [x] 7.13 Verificar con `grep -c "material-symbols-outlined" dashboard.blade.php` → debe ser 0

## 8. Migrar <span> directos en navigation

- [x] 8.1 Abrir `resources/views/layouts/navigation.blade.php`
- [x] 8.2 Línea 20: dashboard con FILL variable → `<x-icon name="dashboard" class="{{ Route::is('dashboard') ? 'text-primary' : 'text-on-surface-variant' }}">`
- [x] 8.3 Líneas 28-30: strategy, expand_more → `<x-icon name="X" class="...">`
- [x] 8.4 Líneas 36-48: account_tree, verified, lightbulb → `<x-icon name="X" class="text-lg">`
- [x] 8.5 Líneas 58-60: medical_services, expand_more → `<x-icon name="X">`
- [x] 8.6 Líneas 66-90: group, event, stethoscope, medication, monitoring → `<x-icon name="X" class="text-lg">`
- [x] 8.7 Líneas 100-102: support, expand_more → `<x-icon name="X">`
- [x] 8.8 Líneas 108-120: badge, payments, settings → `<x-icon name="X" class="text-lg">`
- [x] 8.9 Líneas 143: add con `text-sm` → `<x-icon name="add" class="text-sm">`
- [x] 8.10 Línea 152: logout → `<x-icon name="logout">`
- [x] 8.11 Verificar con `grep -c "material-symbols-outlined" navigation.blade.php` → debe ser 0
- [x] 8.12 Verificar con `grep -c "font-variation-settings" navigation.blade.php` → debe ser 0

## 9. Migrar <span> directos en otros archivos

- [x] 9.1 Abrir `resources/views/pacientes/index.blade.php`
- [x] 9.2 Líneas 15, 28, 31, 36, 47, 60, 90, 94: migrar 8 spans a `<x-icon>` con sus clases
- [x] 9.3 Verificar con `grep -c "material-symbols-outlined" pacientes/index.blade.php` → debe ser 0
- [x] 9.4 Abrir `resources/views/citas/index.blade.php`
- [x] 9.5 Líneas 15, 51, 57, 66, 76, 89, 126, 132, 145, 151, 155, 162: migrar 12 spans a `<x-icon>`
- [x] 9.6 Verificar con `grep -c "material-symbols-outlined" citas/index.blade.php` → debe ser 0
- [x] 9.7 Abrir `resources/views/profile/edit.blade.php`
- [x] 9.8 Líneas 26, 41, 56: migrar 3 spans a `<x-icon>` con sus clases (`text-white`, `text-error`)
- [x] 9.9 Verificar con `grep -c "material-symbols-outlined" profile/edit.blade.php` → debe ser 0
- [x] 9.10 Abrir `resources/views/layouts/app.blade.php`
- [x] 9.11 Línea 31: `person` con `text-sm align-middle` → `<x-icon name="person" class="text-sm">`
- [x] 9.12 Verificar con `grep -c "material-symbols-outlined" layouts/app.blade.php` → debe ser 0

## 10. Verificación final

- [x] 10.1 Ejecutar `grep -r "material-symbols-outlined" resources/` → debe retornar 0 resultados
- [x] 10.2 Ejecutar `grep -r "Material+Symbols" resources/` → debe retornar 0 resultados
- [x] 10.3 Ejecutar `grep -r "font-variation-settings" resources/` → debe retornar 0 resultados (1 ocurrencia en welcome.blade.php es del CSS de Tailwind v4, no de Material Symbols)
- [x] 10.4 Ejecutar `php artisan view:clear`
- [x] 10.5 Ejecutar `npm run build` → debe compilar sin errores
- [x] 10.6 Ejecutar `php artisan view:cache` → debe cachear sin errores
- [x] 10.7 Verificar visualmente que los iconos se ven en el dashboard
- [x] 10.8 Verificar visualmente que los iconos se ven en la navegación lateral
- [x] 10.9 Verificar visualmente que el dashboard activo en navigation se ve en azul (text-primary)
- [x] 10.10 Verificar visualmente que el `<x-tooth-3d>` del dashboard renderiza el modelo 3D sin errores en consola
- [x] 10.11 Verificar visualmente que el `<x-tooth-3d>` en `/operativos/diagnostico` renderiza
- [x] 10.12 Verificar visualmente que el `<x-tooth-3d>` en `/operativos/tratamiento` renderiza
- [x] 10.13 Confirmar que `package.json` final NO tiene `@material-symbols/svg-400`
- [x] 10.14 Borrar `D:\generar-iconos.php` (no se commitea, no debe quedar en el proyecto)
- [x] 10.15 Verificar que `node_modules/@material-symbols/svg-400/` ya no existe (desinstalado)
