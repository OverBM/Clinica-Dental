## Context

El sistema Arte Dental usa el webfont **Material Symbols** de Google Fonts para todos los iconos de UI. El webfont se carga desde `fonts.googleapis.com` y renderiza glifos tipográficos dentro de `<span class="material-symbols-outlined">nombre</span>`. Esto causa tres problemas:

1. **Alineación inconsistente** en `/operativos/*`, `/soporte/*` y otras vistas. El webfont no respeta `vertical-align: middle` ni `line-height` del contenedor de forma predecible. Los botones "Filtrar", "Limpiar", "Volver al Panel" tienen el icono desalineado.
2. **Dependencia externa**: si la red de la clínica bloquea Google (firewall corporativo común en Perú), los iconos aparecen como texto literal roto.
3. **Bug preexistente en `<x-tooth-3d>`**: el componente carga `three.js r128` con `<script src="..." onload="iniciarTooth3D()">`, pero el `<script>` inline que define la función se parsea DESPUÉS del onload, produciendo `Uncaught ReferenceError: iniciarTooth3D is not defined`. El "modelo dental" decorativo del dashboard y de las vistas operativas nunca se renderiza.

Este cambio resuelve ambos problemas sustituyendo el webfont por SVG inline de Material Symbols (vía el paquete oficial `@material-symbols/svg-400`) y arreglando el orden de scripts en `<x-tooth-3d>`.

El cambio previo `redesign-3d-ortho-models` ya estableció el sistema de diseño "Clinical Curator" (paleta Deep Blue + Soft Teal, tipografía Manrope + Inter, glassmorphism) y creó el componente `escaner-dental.blade.php` como SVG inline. Este cambio extiende ese patrón a los 56 iconos del sistema.

## Goals / Non-Goals

**Goals:**

- Reemplazar el webfont Material Symbols por 56 archivos SVG inline de Material Symbols
- Usar el paquete oficial `@material-symbols/svg-400` (Apache 2.0, 2000+ iconos, cobertura 100%)
- Mantener la API `<x-icon name="X" class="Y">` sin cambios para los consumidores
- Mantener el map de aliases en español (calendario → calendar_today, etc)
- Arreglar el bug de orden de scripts en `<x-tooth-3d>` sin reemplazar three.js
- Migrar los 58 `<span class="material-symbols-outlined">` directos a `<x-icon>`
- Reemplazar el efecto FILL variable por clases Tailwind condicionales
- Eliminar la dependencia del webfont de Google en los layouts
- Todo se queda local sin commitear (validación primero)
- Mantener alcance estrictamente dentro de `/resources/` para el output final

**Non-Goals:**

- No crear nuevos iconos (usamos los del paquete oficial)
- No eliminar `<x-tooth-3d>` ni reemplazar three.js
- No reemplazar la API `<x-icon>` por `<x-icons.X>` directo (mantenemos el dispatcher con map de aliases)
- No tocar `package.json` final (la dependencia es temporal)
- No tocar `tailwind.config.js` o `vite.config.js`
- No tocar backend PHP, rutas, modelos, migraciones
- No commitear nada durante esta iteración (todo es local para validación)

## Decisions

### 1. Origen de los paths: paquete `@material-symbols/svg-400` (no Heroicons)

**Decisión:** Instalar `@material-symbols/svg-400` vía `npm install --save-dev`, leer los archivos `.svg` de `node_modules/@material-symbols/svg-400/outlined/`, generar 56 archivos `.blade.php` con el contenido, desinstalar la dependencia.

**Razón:** Cobertura 100% del universo de iconos del proyecto. Los nombres del map de aliases coinciden 1:1 con los nombres oficiales de Material Symbols. Licencia Apache 2.0 (uso comercial permitido). Los SVGs del paquete ya vienen con `width: 1em; height: 1em; fill: currentColor` optimizados, lo que hace que `text-sm` produzca un icono de 14px y `text-6xl` produzca un icono de 60px automáticamente.

**Alternativa descartada — Heroicons:** Cobertura solo del 60%. Los 22 iconos médicos restantes (stethoscope, clinical_notes, medical_services, etc) no existen. Habría que dibujarlos a mano. Más trabajo, más riesgo de iconos feos.

**Alternativa descartada — Copiar/pegar manual:** Lento (5-8 horas para 56 iconos). Riesgo de typos en los paths.

### 2. Naming de archivos: nombre Material Symbol (no alias español)

**Decisión:** Cada archivo se llama por el nombre Material Symbol: `calendar_today.blade.php`, `search.blade.php`, `group.blade.php`, etc. 56 archivos únicos.

**Razón:** Sin duplicación. El map de aliases en `<x-icon>` traduce `calendario` → `calendar_today`, `pacientes` → `group`, `buscar` → `search`. Los consumidores siguen diciendo `<x-icon name="calendario">` y el dispatcher resuelve al archivo correcto.

**Alternativa descartada — Nombre por alias español:** 59 archivos con 3 duplicados (porque `pago` y `finanzas` ambos apuntan a `payments`, etc). Más archivos sin valor adicional.

### 3. Script generador: PHP en `D:\generar-iconos.php` (temporal, no se commitea)

**Decisión:** Un script PHP vive en la raíz del proyecto. Lee el map de aliases del `<x-icon>` actual, para cada nombre busca el archivo `.svg` correspondiente en `node_modules/`, valida que existe, lee su contenido, y genera un archivo `.blade.php` con el contenido. El script se queda local, no se commitea.

**Razón:** Es una herramienta de setup de una sola vez, no un comando recurrente. Generar 56 archivos manualmente tomaría 30+ minutos. Con script: 5 minutos.

**Validaciones del script:**
- Verificar que `node_modules/@material-symbols/svg-400/outlined/<name>.svg` existe antes de copiar
- Si falta, escribir warning pero continuar
- Al final, mostrar resumen: `56 OK, 0 faltantes` o `54 OK, 2 faltantes: X, Y`

### 4. `<x-icon>` dispatcher: `<x-dynamic-component>` con map de aliases

**Decisión:** El nuevo `<x-icon>` mantiene el mismo map de aliases que el actual. Internamente usa `<x-dynamic-component :component="'icons.' . $icono" {{ $attributes }} />` donde `$icono` es el resultado del map.

**Razón:** API retrocompatible. Los consumidores no cambian. Laravel maneja errores limpios si el archivo no existe. El map de aliases se mantiene en español (calendario, buscar, etc) sin tocar las vistas.

**Alternativa descartada — `<x-icons.X>` directo:** Habría que renombrar todas las llamadas en 23 archivos. Más trabajo, no aporta valor inmediato.

**Fallback:** Si el `name` no existe en el map Y el archivo `.blade.php` no existe, el componente renderiza un icono `help_outline` como fallback silencioso. Sin error 500.

### 5. `<x-tooth-3d>` fix: solo reordenar scripts (no reemplazar three.js)

**Decisión:** Reordenar el contenido del `@once @push('scripts')`. El `<script>` que define `window.iniciarTooth3D = function() {...}` va PRIMERO. Después el `<script src="https://cdnjs.cloudflare.com/ajax/libs/three.js/r128/three.min.js" onload="iniciarTooth3D()">`. Cuando three.js termine de cargar, la función ya existe.

**Razón:** Es el fix más simple. Blade renderiza los scripts en el orden en que aparecen en el archivo fuente. Invertir el orden resuelve el bug sin cambiar la lógica del componente.

**Alternativa descartada — Reemplazar three.js por SVG estático:** Fue la decisión original, pero el usuario lo rechazó para preservar el three.js en el sistema.

### 6. CSS: el SVG hereda `width: 1em; height: 1em` del paquete oficial

**Decisión:** Los SVGs de `@material-symbols/svg-400` ya vienen con `width="1em" height="1em" fill="currentColor"` en el elemento `<svg>`. Esto significa que:
- Si el contenedor padre tiene `text-sm` (font-size 14px), el SVG mide 14px
- Si tiene `text-6xl` (font-size 60px), el SVG mide 60px
- Si tiene `text-primary`, el SVG es azul (vía `currentColor`)

**Razón:** El paquete oficial ya implementa este patrón. No necesitamos CSS adicional. Los consumidores que pasan `text-sm`, `text-6xl`, `text-primary` siguen funcionando sin cambios.

**CSS adicional mínimo en `app.css`:** Una clase defensiva `.icono-svg { width: 1em; height: 1em; flex-shrink: 0; }` por si el SVG del paquete no se carga correctamente. No es estrictamente necesaria pero añade robustez.

### 7. FILL en navigation.blade.php → clases Tailwind condicionales

**Decisión:** En `layouts/navigation.blade.php` línea 20, el `<span class="material-symbols-outlined" style="font-variation-settings: 'FILL' {{ Route::is('dashboard') ? '1' : '0' }};">dashboard</span>` se reemplaza por `<x-icon name="dashboard" class="{{ Route::is('dashboard') ? 'text-primary' : 'text-on-surface-variant' }}">`. Sin `style` inline, sin FILL variable.

**Razón:** El efecto visual del FILL (icono "lleno" cuando activo vs "vacío" cuando no) se reemplaza con un cambio de color (azul vs gris). El color es suficiente diferenciador visual y elimina la dependencia del webfont.

### 8. Migración de `<span>` directos: clases Tailwind se migran, styles se descartan

**Decisión:** Los `<span class="material-symbols-outlined X">Y</span>` se migran a `<x-icon name="Y" class="X'">` donde `X'` son las clases del span SIN `material-symbols-outlined`. Los `style="font-variation-settings..."` se descartan (no aplican a SVG).

**Razón:** El `material-symbols-outlined` es la clase del webfont; al migrar a SVG, ya no aplica. Las clases utilitarias (`text-sm`, `text-6xl`, `text-primary`, `text-on-surface-variant`, `align-middle`, `absolute left-4 top-1/2 -translate-y-1/2`) sí se migran porque controlan el aspecto visual del icono.

**Nota sobre `align-middle`:** El `align-middle` del span se ignora en el SVG. Pero la mayoría de los iconos están dentro de `<button>` o `<a>` con `display: inline-flex; align-items: center` (visto en el código existente), así que el icono se centra automáticamente. En los casos donde el icono está suelto, se puede agregar `class="inline-block align-middle"` o usar `display: flex` en el contenedor.

### 9. Tests: sin riesgo

**Decisión:** No se ejecutan tests automatizados como parte de este cambio.

**Razón:** Verificado con `grep -r "material-symbols|three.js|<x-icon|material" tests/` — 0 coincidencias. Los 18 tests existentes no referencian ninguno de los componentes modificados.

## Risks / Trade-offs

- **El script PHP requiere PHP 7.4+** → El proyecto usa PHP 8.x (Laravel 12). No hay riesgo.
- **El paquete `@material-symbols/svg-400` pesa ~2MB** → Se descarga solo durante la generación. Después se desinstala. El output (56 archivos blade.php) pesa ~50KB total.
- **Em units requieren font-size definido en algún ancestro** → El body tiene `font-size: 16px` por defecto (de Tailwind). El layout `app.blade.php` no cambia el font-size. El layout `guest.blade.php` tiene `class="font-body antialiased"` que tampoco cambia el font-size. No hay riesgo.
- **El fallback a `help_outline`** → Si un consumidor pasa `<x-icon name="icono_que_no_existe">`, ve un `help_outline` en lugar de un error. Es más amable que un 500, pero puede ocultar typos. Para debug, se puede cambiar el fallback a un error 500 temporalmente.
- **El script `generar-iconos.php` se queda en la raíz** → Si alguien en el futuro corre `php generar-iconos.php` accidentalmente, sobrescribe los 56 archivos. Mitigación: el script valida que la dependencia esté instalada antes de ejecutar; si no, falla con mensaje claro. Y como todo es local sin commit, no hay riesgo de contaminar el repo.
- **Align-middle en `<a>` y `<button>`** → Las vistas existentes ya usan `display: inline-flex; align-items: center` en la mayoría de los casos. El icono queda centrado. En casos puntuales, puede haber desalineación de 1-2px que se corrige con `display: flex` en el contenedor o `align-items: center`.

## Migration Plan

No hay migración de base de datos. Para revertir, basta con:
1. Restaurar el `<link>` de Material Symbols en `layouts/app.blade.php` y `layouts/guest.blade.php`
2. Restaurar `<x-icon>` a la versión con webfont
3. Restaurar los 58 `<span>` en 7 archivos
4. Borrar los 56 archivos `.blade.php` en `components/icons/`
5. Borrar el script `D:\generar-iconos.php`

No hay pasos de deploy especiales. El cambio es puramente de assets frontend.

## Open Questions

- ¿El paquete oficial incluye todos los 56 iconos que necesitamos? — Asumimos que sí, basado en que los nombres son nombres oficiales de Material Symbols. El script valida y reporta faltantes.
- ¿Los SVGs del paquete vienen con stroke o con fill? — Verificado: vienen con `fill="currentColor"` por defecto (estilo filled/outlined de Material Symbols, weight 400).
- ¿Habrá algún problema con el encoding de los archivos `.blade.php`? — PHP escribe UTF-8 sin BOM por defecto. Los SVGs del paquete son UTF-8 sin BOM. No hay riesgo.
- ¿Los nombres con guion bajo (ej. `arrow_back`) funcionan en el map de aliases? — Sí, los nombres del map son strings PHP, no tienen restricciones.
- ¿El orden de `@once @push('scripts')` en Blade es determinístico? — Sí, Blade renderiza en orden de aparición en el archivo fuente.
