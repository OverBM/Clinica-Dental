## ADDED Requirements

### Requirement: Componente x-icon basado en SVG inline de Material Symbols
El sistema MUST reemplazar el webfont Material Symbols por un sistema de iconos basado en SVG inline del paquete oficial `@material-symbols/svg-400`.

#### Scenario: Renderizado de icono existente
- **WHEN** se utiliza `<x-icon name="dashboard" class="w-5 h-5">` en una vista Blade
- **THEN** el sistema MUST renderizar un `<svg>` inline con el path de Material Symbols

#### Scenario: Atributos propagados
- **WHEN** se pasan props como `class`, `style`, `width` o `height` al `<x-icon>`
- **THEN** el sistema MUST propagar esos atributos al `<svg>` resultante

#### Scenario: Color por currentColor
- **WHEN** se aplica una clase de Tailwind de color al contenedor del icono (e.g. `text-primary`, `text-error`)
- **THEN** el icono MUST heredar ese color vía `currentColor`

#### Scenario: Tamaño por em units
- **WHEN** se aplica una clase de Tailwind de tamaño al contenedor del icono (e.g. `text-sm`, `text-6xl`)
- **THEN** el icono MUST escalar proporcionalmente al font-size del contenedor (text-sm → 14px, text-6xl → 60px)

#### Scenario: Aliases en español
- **WHEN** se llama `<x-icon name="calendario">` (alias en español)
- **THEN** el sistema MUST renderizar el icono `calendar_today` (Material Symbol oficial) sin error

### Requirement: Catálogo de 56 iconos SVG inline
El sistema MUST disponer de 56 archivos `.blade.php` en `resources/views/components/icons/`, uno por cada nombre único del map de aliases.

#### Scenario: Cobertura de iconos
- **WHEN** se consulta cualquier nombre del map de aliases del `<x-icon>`
- **THEN** el sistema MUST disponer de un archivo `.blade.php` correspondiente en `components/icons/`

#### Scenario: Lista mínima de iconos
- **WHEN** se valida la cobertura
- **THEN** el sistema MUST incluir al menos: `account_tree`, `add`, `arrow_back`, `arrow_forward`, `badge`, `calendar_month`, `calendar_today`, `cancel`, `check`, `check_circle`, `clinical_notes`, `close`, `dashboard`, `delete`, `delete_forever`, `description`, `download`, `edit`, `error`, `event`, `event_available`, `event_busy`, `expand_more`, `filter_list`, `grid_view`, `group`, `group_off`, `healing`, `help_outline`, `history_edu`, `home`, `inbox`, `info`, `language`, `lightbulb`, `location_on`, `lock`, `logout`, `mail`, `medical_services`, `medication`, `menu`, `more_vert`, `monitoring`, `note`, `notifications`, `person`, `person_add`, `phone`, `picture_as_pdf`, `print`, `schedule`, `search`, `select_check_box`, `settings`, `sort`, `stethoscope`, `strategy`, `support`, `sync`, `table_chart`, `upload`, `verified`, `warning`

#### Scenario: Estilo consistente
- **WHEN** se abre cualquier archivo de icono
- **THEN** MUST contener un único `<svg>` con `xmlns`, `viewBox`, `fill="currentColor"`, `width="1em"`, `height="1em"` heredados del paquete oficial

#### Scenario: Estructura de archivo
- **WHEN** se genera un archivo de icono
- **THEN** el archivo MUST contener solo el `<svg>...</svg>` con su `<title>` opcional, sin Blade components ni directivas (es HTML estático que se incluye vía `<x-dynamic-component>`)

### Requirement: Dispatcher de x-icon con dynamic component
El sistema MUST usar `<x-dynamic-component>` para resolver el icono desde el map de aliases.

#### Scenario: Dispatcher
- **WHEN** se llama `<x-icon name="X">` y X existe en el map
- **THEN** el sistema MUST renderizar `<x-dynamic-component :component="'icons.' . $valorMap">` con los atributos propagados

#### Scenario: Fallback silencioso
- **WHEN** se llama `<x-icon name="X">` y X NO existe en el map Y el archivo `icons/X.blade.php` no existe
- **THEN** el sistema MUST renderizar el icono `help_outline` como fallback sin error

#### Scenario: API retrocompatible
- **WHEN** se compara el uso de `<x-icon>` antes y después del cambio
- **THEN** la API MUST ser idéntica: misma prop `name`, misma forma de pasar `class`, mismo output (un `<svg>` en lugar de un `<span>`)

### Requirement: Eliminación del webfont Material Symbols
El sistema MUST eliminar la dependencia del webfont Material Symbols de Google Fonts.

#### Scenario: Sin enlace a Material Symbols en layouts
- **WHEN** se renderiza cualquier layout (`layouts/app.blade.php` o `layouts/guest.blade.php`)
- **THEN** el sistema MUST NO incluir ningún `<link>` que importe `Material+Symbols+Outlined` desde `fonts.googleapis.com`

#### Scenario: Sin uso de la clase material-symbols-outlined
- **WHEN** se ejecuta `grep -r "material-symbols-outlined" resources/`
- **THEN** el sistema MUST retornar cero resultados

#### Scenario: Sin import del webfont en CSS
- **WHEN** se ejecuta `grep -r "Material+Symbols" resources/`
- **THEN** el sistema MUST retornar cero resultados

### Requirement: Migración de span directos a x-icon
El sistema MUST migrar los 58 `<span class="material-symbols-outlined">` directos a `<x-icon>` con la API equivalente.

#### Scenario: Migración en dashboard
- **WHEN** se renderiza `dashboard.blade.php`
- **THEN** el sistema MUST usar `<x-icon>` en lugar de `<span class="material-symbols-outlined">` para los 13 iconos del dashboard

#### Scenario: Migración en navigation
- **WHEN** se renderiza `layouts/navigation.blade.php`
- **THEN** el sistema MUST usar `<x-icon>` en lugar de `<span class="material-symbols-outlined">` para los 20 iconos de la barra lateral

#### Scenario: Migración en otros archivos
- **WHEN** se renderiza `pacientes/index.blade.php`, `citas/index.blade.php`, `profile/edit.blade.php` o `layouts/app.blade.php`
- **THEN** el sistema MUST usar `<x-icon>` en lugar de `<span class="material-symbols-outlined">` para los 25 iconos restantes

### Requirement: Reemplazo del efecto FILL por clases Tailwind
El sistema MUST reemplazar el efecto `FILL` variable de Material Symbols en el dashboard activo de la barra lateral por clases condicionales Tailwind.

#### Scenario: Dashboard activo en navigation
- **WHEN** la ruta actual es `dashboard` (Route::is('dashboard') es true)
- **THEN** el icono MUST renderizarse con `text-primary` (azul Deep Blue)

#### Scenario: Dashboard inactivo
- **WHEN** la ruta actual NO es `dashboard`
- **THEN** el icono MUST renderizarse con `text-on-surface-variant` (gris)

#### Scenario: Sin style inline font-variation
- **WHEN** se renderiza el icono de dashboard en navigation
- **THEN** el sistema MUST NO incluir `style="font-variation-settings: 'FILL' ..."` en el HTML

### Requirement: Convención de nombres
El sistema MUST almacenar los iconos en kebab-case (igual al nombre Material Symbol) dentro de `resources/views/components/icons/`.

#### Scenario: Ubicación
- **WHEN** se crea un nuevo icono
- **THEN** el archivo MUST ubicarse en `resources/views/components/icons/<nombre-kebab>.blade.php`

#### Scenario: Nombre = Material Symbol
- **WHEN** se nombra un icono
- **THEN** el nombre del archivo MUST ser el nombre oficial Material Symbol (e.g. `calendar_today.blade.php`, NO `calendario.blade.php`)
