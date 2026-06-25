## ADDED Requirements

### Requirement: Componente x-icon basado en SVG inline
El sistema MUST proporcionar un componente Blade `<x-icon>` que renderice un SVG inline en lugar de un `<span>` con webfont Material Symbols.

#### Scenario: Renderizado de icono existente
- **WHEN** se utiliza `<x-icon name="dashboard" class="w-5 h-5">` en una vista Blade
- **THEN** el sistema MUST renderizar un `<svg>` inline con `viewBox="0 0 24 24"`, `stroke="currentColor"`, `stroke-width="1.5"`, `fill="none"`

#### Scenario: Atributos propagados
- **WHEN** se pasan props como `class`, `style`, `width` o `height` al `<x-icon>`
- **THEN** el sistema MUST propagar esos atributos al `<svg>` resultante

#### Scenario: Color por currentColor
- **WHEN** se aplica una clase de Tailwind de color al contenedor del icono (e.g. `text-primary`, `text-error`)
- **THEN** el icono MUST heredar ese color vía `currentColor`

### Requirement: Catálogo de iconos SVG médicos
El sistema MUST disponer de un componente Blade individual por cada nombre de icono usado en el sistema, almacenado en `resources/views/components/icons/`.

#### Scenario: Cobertura de nombres
- **WHEN** se consulta cualquier nombre de icono referenciado en el código (`dashboard`, `pacientes`, `citas`, `cerrar`, `salir`, `buscar`, `tooth`, etc.)
- **THEN** el sistema MUST disponer de un archivo `resources/views/components/icons/<nombre>.blade.php` que renderice el SVG correspondiente

#### Scenario: Estilo consistente
- **WHEN** se abre cualquier archivo de icono en `resources/views/components/icons/`
- **THEN** MUST contener un único `<svg>` con `xmlns`, `viewBox="0 0 24 24"`, `stroke="currentColor"`, `stroke-width="1.5"`, `fill="none"`, `stroke-linecap="round"`, `stroke-linejoin="round"`

#### Scenario: Lista mínima de iconos requeridos
- **WHEN** se valida la cobertura
- **THEN** el sistema MUST incluir al menos los siguientes iconos: `dashboard`, `pacientes`, `citas`, `historias`, `rrhh`, `finanzas`, `administracion`, `estrategicos`, `operativos`, `calidad`, `innovacion`, `planeamiento`, `diagnostico`, `tratamiento`, `seguimiento`, `usuario`, `salir`, `menu`, `cerrar`, `calendario`, `reloj`, `buscar`, `mas`, `verificar`, `cancelar`, `editar`, `eliminar`, `pago`, `nota`, `tooth`, `pdf`, `excel`, `filtro`, `ordenar`, `check`, `atras`, `adelante`, `descargar`, `subir`, `imprimir`, `email`, `telefono`, `direccion`, `web`, `info`, `advertencia`, `exito`, `vacio`, `cargando`, `configuracion`, `notificacion`, `ayuda`, `reporte`, `mas-opciones`, `group`, `event`, `stethoscope`, `medication`, `monitoring`, `badge`, `payments`, `settings`, `support`, `strategy`, `verified`, `lightbulb`, `account_tree`, `medical_services`, `schedule`, `calendar_today`, `person`, `lock`, `delete_forever`, `add`, `logout`, `person_add`, `history_edu`, `clinical_notes`, `grid_view`, `expand_more`, `arrow_forward`, `event_available`, `event_busy`, `calendar_month`, `check_circle`, `group_off`, `arrow_back`, `dentistry`

### Requirement: Eliminación del webfont Material Symbols
El sistema MUST eliminar la dependencia del webfont Material Symbols de Google Fonts.

#### Scenario: Sin enlace a Material Symbols en layouts
- **WHEN** se renderiza cualquier layout (`layouts/app.blade.php` o `layouts/guest.blade.php`)
- **THEN** el sistema MUST NO incluir ningún `<link>` que importe `Material+Symbols+Outlined` desde `fonts.googleapis.com`

#### Scenario: Sin uso directo de la clase material-symbols-outlined
- **WHEN** se ejecuta `grep -r "material-symbols-outlined" resources/`
- **THEN** el sistema MUST retornar cero resultados

#### Scenario: Sin import del webfont en componentes
- **WHEN** se ejecuta `grep -r "Material+Symbols" resources/`
- **THEN** el sistema MUST retornar cero resultados

### Requirement: Accesibilidad de iconos SVG
El sistema MUST permitir que los iconos SVG sean accesibles para lectores de pantalla.

#### Scenario: aria-hidden por defecto
- **WHEN** un icono SVG es decorativo (acompaña a un texto visible)
- **THEN** el componente MUST aplicar `aria-hidden="true"` automáticamente

#### Scenario: aria-label funcional
- **WHEN** un icono SVG es funcional (botón solo con icono) y se le pasa un atributo `aria-label`
- **THEN** el componente MUST aplicar ese `aria-label` al `<svg>` resultante

### Requirement: Alineación de iconos en botones
El sistema MUST garantizar que los iconos SVG inline estén correctamente alineados dentro de los botones de las vistas operativas y de soporte.

#### Scenario: Botones de filtro
- **WHEN** se renderiza un botón con clase `.btn-link` que contiene un `<x-icon>` y texto (e.g. "Filtrar", "Limpiar")
- **THEN** el icono MUST estar alineado verticalmente con el texto del botón

#### Scenario: Botón Volver
- **WHEN** se renderiza un enlace con clase `.btn-link` y un `<x-icon name="cerrar">` (e.g. "Volver al Panel")
- **THEN** el icono MUST estar alineado verticalmente con el texto sin desbordar

#### Scenario: Estilos de alineación
- **WHEN** se aplica la clase `.btn-link` a un elemento
- **THEN** el elemento MUST tener `display: inline-flex; align-items: center; gap: 0.5rem;` para garantizar alineación del icono

### Requirement: Convención de nombres
El sistema MUST almacenar los iconos en kebab-case español dentro de `resources/views/components/icons/`.

#### Scenario: Ubicación
- **WHEN** se crea un nuevo icono
- **THEN** el archivo MUST ubicarse en `resources/views/components/icons/<nombre-kebab>.blade.php`

#### Scenario: Nombres en español
- **WHEN** se nombra un icono
- **THEN** el nombre del archivo MUST estar en kebab-case español (e.g. `escaner-dental.blade.php`, `cerrar.blade.php`)
