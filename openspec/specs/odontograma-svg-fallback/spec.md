## ADDED Requirements

### Requirement: Componente Blade odontograma funcional
El sistema MUST proporcionar un componente Blade `<x-odontograma>` que renderice un odontograma SVG estático con los 32 dientes numerados según el sistema FDI.

#### Scenario: Renderizado del componente
- **WHEN** se utiliza `<x-odontograma>` en una vista Blade
- **THEN** el sistema MUST renderizar un SVG con los 32 dientes organizados en 4 cuadrantes

#### Scenario: Numeración FDI
- **WHEN** se renderiza el odontograma
- **THEN** cada diente MUST mostrar su número FDI (11-18, 21-28, 31-38, 41-48) como etiqueta visible

#### Scenario: Color neutro por defecto
- **WHEN** el componente se renderiza sin props adicionales
- **THEN** todos los dientes MUST tener el mismo color neutro (`fill="#e6e8ea"`, `stroke="#737780"`) indicando que no hay estado registrado

### Requirement: Layout del odontograma en 4 cuadrantes
El sistema MUST organizar los dientes siguiendo la disposición anatómica estándar.

#### Scenario: Cuadrante superior derecho
- **WHEN** se renderiza el odontograma
- **THEN** el cuadrante superior derecho MUST mostrar los dientes 11 al 18 (de central a molar)

#### Scenario: Cuadrante superior izquierdo
- **WHEN** se renderiza el odontograma
- **THEN** el cuadrante superior izquierdo MUST mostrar los dientes 21 al 28 (de central a molar)

#### Scenario: Cuadrante inferior izquierdo
- **WHEN** se renderiza el odontograma
- **THEN** el cuadrante inferior izquierdo MUST mostrar los dientes 31 al 38 (de molar a central)

#### Scenario: Cuadrante inferior derecho
- **WHEN** se renderiza el odontograma
- **THEN** el cuadrante inferior derecho MUST mostrar los dientes 41 al 48 (de molar a central)

### Requirement: Forma de los dientes
El sistema MUST representar cada diente con una forma simplificada (rectángulo redondeado o silueta dental) que evoque la anatomía.

#### Scenario: Forma simplificada
- **WHEN** se renderiza un diente individual
- **THEN** MUST tener `rx="0.3rem"` (esquinas redondeadas) y un ancho ligeramente variable según tipo (incisivos más angostos, molares más anchos)

### Requirement: Etiqueta descriptiva
El sistema MUST mostrar una etiqueta visible sobre el odontograma.

#### Scenario: Etiqueta del componente
- **WHEN** se renderiza `<x-odontograma>`
- **THEN** MUST incluir el texto "Odontograma" como `<h3>` o `<h4>` y un subtítulo "Referencia visual — 32 dientes (sistema FDI)"

### Requirement: Uso de viewBox responsivo
El sistema MUST usar `viewBox` para que el odontograma escale proporcionalmente sin perder nitidez.

#### Scenario: Escalado
- **WHEN** se cambia el tamaño del contenedor del odontograma
- **THEN** el SVG MUST escalar proporcionalmente preservando las proporciones

#### Scenario: Atributos base
- **WHEN** se renderiza el SVG
- **THEN** MUST incluir `viewBox="0 0 800 400"`, `preserveAspectRatio="xMidYMid meet"`, y `xmlns="http://www.w3.org/2000/svg"`

### Requirement: Convención de nombres en español
El sistema MUST nombrar el archivo del componente en español.

#### Scenario: Ubicación del archivo
- **WHEN** se crea el componente
- **THEN** el archivo MUST ubicarse en `resources/views/components/odontograma.blade.php`

### Requirement: Integración con el visor
El sistema MUST mostrar el odontograma en la misma sección que `<x-visor-orto>`.

#### Scenario: Coexistencia
- **WHEN** se renderiza la sección "Escaneo 3D" en `historias/show.blade.php`
- **THEN** el `<x-odontograma>` MUST aparecer junto al `<x-visor-orto>` (típicamente debajo o al lado en escritorio, abajo en móvil)

#### Scenario: Sin duplicar el glass-card
- **WHEN** se renderiza la sección
- **THEN** el visor y el odontograma MUST estar dentro del mismo `<x-glass-card>` compartido

### Requirement: Sin estado por diente
El sistema MUST no colorear los dientes según estados clínicos (caries, extracción, endodoncia) en esta versión.

#### Scenario: Color uniforme
- **WHEN** se renderiza el odontograma
- **THEN** todos los dientes MUST tener el mismo color neutro, indicando que es una referencia visual sin datos

#### Scenario: Documentación en código
- **WHEN** se crea el componente
- **THEN** el código MUST contener un comentario en español explicando que es un placeholder visual y que cuando exista el modelo de datos se le pasará un array de estados
