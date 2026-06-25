## ADDED Requirements

### Requirement: Componente x-tooth-3d basado en SVG estático
El sistema MUST proporcionar un componente Blade `<x-tooth-3d>` que renderice un SVG estático de un diente estilizado, sin dependencias de three.js.

#### Scenario: Renderizado sin JavaScript
- **WHEN** se utiliza `<x-tooth-3d color="#00326b" :rotacion="true">` en una vista Blade
- **THEN** el sistema MUST renderizar un `<svg>` inline con un diente estilizado, sin necesidad de cargar three.js ni ejecutar JavaScript

#### Scenario: Sin error de Three.js
- **WHEN** se carga una página que contiene `<x-tooth-3d>`
- **THEN** la consola del navegador MUST NO mostrar `Uncaught ReferenceError: iniciarTooth3D is not defined` ni `THREE.Box3: .getCenter() target is now required`

### Requirement: Forma anatómica del diente
El sistema MUST representar el diente con tres partes: corona, cuello y raíces.

#### Scenario: Corona
- **WHEN** se renderiza el diente
- **THEN** MUST incluir una corona (parte superior) representada como un rect redondeado

#### Scenario: Cuello
- **WHEN** se renderiza el diente
- **THEN** MUST incluir un cuello (parte media) que conecta la corona con las raíces

#### Scenario: Raíces
- **WHEN** se renderiza el diente
- **THEN** MUST incluir al menos una raíz representada como un path con terminación en punta

### Requirement: Color personalizable
El sistema MUST permitir personalizar el color del diente.

#### Scenario: Color por prop
- **WHEN** se pasa `color="#00326b"` como prop al componente
- **THEN** el diente MUST renderizarse con ese color de relleno

#### Scenario: Color por currentColor
- **WHEN** se aplica una clase de color al contenedor del diente (e.g. `text-primary`)
- **THEN** el diente MUST heredar ese color vía `currentColor`

### Requirement: Propagación de la prop rotación (compatibilidad)
El sistema MUST aceptar la prop `rotacion` por compatibilidad con los consumidores existentes, aunque el SVG estático no requiera rotación.

#### Scenario: Prop rotación ignorada sin error
- **WHEN** se pasa `:rotacion="true"` o `:rotacion="false"` al componente
- **THEN** el sistema MUST renderizar el diente sin errores, ignorando la prop (es decorativa, no aplica a SVG estático)

### Requirement: Dimensiones responsivas
El sistema MUST permitir controlar las dimensiones del SVG.

#### Scenario: Sin dimensiones explícitas
- **WHEN** se utiliza `<x-tooth-3d>` sin props de tamaño
- **THEN** el SVG MUST tener `width="100%"` y `height="100%"` para llenar su contenedor

#### Scenario: Con dimensiones explícitas
- **WHEN** se pasa `class="w-32 h-32"` u otras utilidades de tamaño
- **THEN** el SVG MUST respetar esas dimensiones

### Requirement: Sin dependencias externas
El sistema MUST NO cargar librerías externas para renderizar el diente.

#### Scenario: Sin import de three.js
- **WHEN** se ejecuta `grep -r "three.min.js" resources/`
- **THEN** el sistema MUST retornar cero resultados

#### Scenario: Sin request a CDN
- **WHEN** se carga una página con `<x-tooth-3d>`
- **THEN** la pestaña Network del navegador MUST NO mostrar requests a `cdnjs.cloudflare.com` ni a `unpkg.com` para three.js
