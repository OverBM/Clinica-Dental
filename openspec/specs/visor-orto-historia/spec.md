## ADDED Requirements

### Requirement: Componente Blade visor-orto funcional
El sistema MUST proporcionar un componente Blade `<x-visor-orto>` que embeba el viewer ortodóncico de Maestro3D en la vista de historia clínica.

#### Scenario: Renderizado del componente
- **WHEN** se utiliza `<x-visor-orto :src="$url">` en una vista Blade
- **THEN** el sistema MUST renderizar un iframe con la URL recibida, envuelto en un contenedor con la clase `.envoltorio-visor-orto`

#### Scenario: URL por defecto
- **WHEN** se utiliza `<x-visor-orto>` sin pasar `:src`
- **THEN** el sistema MUST usar la URL demo de Maestro3D como valor por defecto

#### Scenario: Atributo alt accesible
- **WHEN** el componente recibe la prop `alt`
- **THEN** el iframe MUST incluir el atributo `title` con ese valor

### Requirement: Contenedor con glassmorphism
El sistema MUST envolver el iframe en un contenedor con efecto glassmorphism consistente con el sistema de diseño existente.

#### Scenario: Estilos del contenedor
- **WHEN** se renderiza `<x-visor-orto>`
- **THEN** el contenedor MUST aplicar `backdrop-filter: blur(24px)`, fondo `rgba(255, 255, 255, 0.72)`, `border-radius: 1rem` y borde `1px solid rgba(255, 255, 255, 0.4)`

#### Scenario: Padding y etiqueta
- **WHEN** se renderiza el visor
- **THEN** el contenedor MUST tener padding `1rem` y MUST mostrar una etiqueta visible con el texto "Escaneo 3D" y la prop `alt` como subtítulo

### Requirement: Carga diferida con IntersectionObserver
El sistema MUST aplazar la carga del iframe de Maestro3D hasta que el contenedor entre al viewport.

#### Scenario: Iframe no montado inicialmente
- **WHEN** la página carga y la sección del visor está fuera del viewport
- **THEN** el iframe NO debe existir en el DOM; en su lugar MUST mostrarse un póster SVG estático con el icono de escáner dental

#### Scenario: Iframe montado al entrar al viewport
- **WHEN** el contenedor del visor entra al viewport (mediante scroll)
- **THEN** el sistema MUST montar el iframe y reemplazar el póster

#### Scenario: Observer registrado una sola vez
- **WHEN** la vista contiene múltiples instancias de `<x-visor-orto>`
- **THEN** el sistema MUST registrar el `IntersectionObserver` una sola vez mediante `@once @push('scripts')`

### Requirement: Fallback SVG por timeout
El sistema MUST reemplazar el iframe por un SVG de fallback si no se detecta carga exitosa dentro de 5 segundos.

#### Scenario: Reemplazo por timeout
- **WHEN** pasan 5 segundos desde el montaje del iframe y el contenedor sigue mostrando el póster
- **THEN** el sistema MUST ocultar el iframe y MUST mostrar el SVG de fallback con el texto "Escaneo no disponible"

#### Scenario: Cancelación del timeout al cargar
- **WHEN** el iframe carga exitosamente antes de los 5 segundos
- **THEN** el sistema MUST cancelar el `setTimeout` pendiente

### Requirement: Diseño responsivo del visor
El sistema MUST adaptar la altura y proporción del visor según el tamaño de pantalla.

#### Scenario: Vista de escritorio
- **WHEN** el viewport es mayor o igual a 1024px
- **THEN** el visor MUST tener una altura de `520px` y aspect ratio `16:10`

#### Scenario: Vista móvil
- **WHEN** el viewport es menor a 640px
- **THEN** el visor MUST tener una altura de `320px` y aspect ratio `4:3`

#### Scenario: Vista de tableta
- **WHEN** el viewport está entre 640px y 1024px
- **THEN** el visor MUST tener una altura de `420px` y aspect ratio `16:10`

### Requirement: Atributos de seguridad del iframe
El sistema MUST aplicar atributos de seguridad al iframe de Maestro3D.

#### Scenario: Sandbox y referrer
- **WHEN** se renderiza el iframe
- **THEN** el iframe MUST incluir los atributos `referrerpolicy="no-referrer"` y `sandbox="allow-scripts allow-same-origin"`

#### Scenario: Permitir pantalla completa
- **WHEN** se renderiza el iframe
- **THEN** el iframe MUST incluir el atributo `allowfullscreen`

### Requirement: Convención de nombres en español
El sistema MUST nombrar todos los nuevos componentes, clases CSS y variables Alpine.js en español.

#### Scenario: Nombres de archivos
- **WHEN** se crea el nuevo componente
- **THEN** el archivo MUST ubicarse en `resources/views/components/visor-orto.blade.php`

#### Scenario: Clases CSS
- **WHEN** se define la clase del contenedor
- **THEN** MUST llamarse `.envoltorio-visor-orto` (kebab-case español)

### Requirement: Integración en la vista de historia clínica
El sistema MUST integrar `<x-visor-orto>` en `resources/views/historias/show.blade.php` como una nueva sección llamada "Escaneo 3D".

#### Scenario: Posición de la sección
- **WHEN** se carga la vista de historia clínica
- **THEN** la sección "Escaneo 3D" MUST aparecer entre el card "Datos del paciente" y el card "Historia clinica"

#### Scenario: Contenido de la sección
- **WHEN** se renderiza la sección "Escaneo 3D"
- **THEN** MUST incluir un `<x-glass-card>` que envuelva el `<x-visor-orto>` y el `<x-odontograma>`

#### Scenario: Sin cambios al resto de la vista
- **WHEN** se modifica `historias/show.blade.php`
- **THEN** el resto del contenido (datos del paciente, historia clínica, notas clínicas) MUST permanecer intacto
