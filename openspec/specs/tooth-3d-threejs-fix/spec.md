## ADDED Requirements

### Requirement: Componente x-tooth-3d con orden de scripts corregido
El sistema MUST corregir el bug de orden de scripts en `<x-tooth-3d>` reordenando el contenido del bloque `@once @push('scripts')`.

#### Scenario: Renderizado sin error
- **WHEN** se carga una página que contiene `<x-tooth-3d>`
- **THEN** la consola del navegador MUST NO mostrar `Uncaught ReferenceError: iniciarTooth3D is not defined`

#### Scenario: Orden de scripts
- **WHEN** se renderiza el bloque `@once @push('scripts')` del componente
- **THEN** el `<script>` inline que define `window.iniciarTooth3D = function() {...}` MUST aparecer **ANTES** del `<script src="https://cdnjs.cloudflare.com/ajax/libs/three.js/r128/three.min.js" onload="iniciarTooth3D()">`

#### Scenario: Three.js se mantiene
- **WHEN** se carga el componente
- **THEN** el sistema MUST seguir cargando `three.js r128` desde el CDN
- **THEN** el sistema MUST seguir renderizando el modelo 3D con primitivas geométricas (esfera + cilindro + conos)

### Requirement: Funcion de inicializacion accesible
El sistema MUST garantizar que `window.iniciarTooth3D` esté definido antes de que `onload` se dispare.

#### Scenario: Funcion definida antes de three.js
- **WHEN** three.js termina de cargar y dispara el evento `onload`
- **THEN** `typeof window.iniciarTooth3D` MUST ser `"function"`

#### Scenario: Funcion itera todos los tooth-3d
- **WHEN** se llama a `window.iniciarTooth3D()`
- **THEN** el sistema MUST iterar todos los elementos `.tooth-3d-container` y renderizar el modelo 3D en cada uno

#### Scenario: Funcion idempotente
- **WHEN** se llama a `window.iniciarTooth3D()` múltiples veces
- **THEN** el sistema MUST inicializar cada contenedor solo una vez (no duplicar escenas)

### Requirement: Multiples instancias del componente
El sistema MUST soportar múltiples `<x-tooth-3d>` en la misma página.

#### Scenario: 3 instancias en dashboard
- **WHEN** el dashboard contiene 1 `<x-tooth-3d>` y las vistas operativas tienen 2 más
- **THEN** cada una MUST renderizar su propio modelo 3D sin conflictos

#### Scenario: Inicializacion global
- **WHEN** hay 3 `<x-tooth-3d>` en la misma página
- **THEN** el script de inicialización MUST ejecutarse una sola vez (gracias a `@once`)
- **THEN** el script MUST iterar los 3 contenedores con `document.querySelectorAll`

### Requirement: Sin errores de Three.js r128
El sistema MUST NO disparar errores conocidos de Three.js r128 al inicializar el componente.

#### Scenario: Sin error Box3.getCenter
- **WHEN** se inicializa el modelo 3D
- **THEN** la consola MUST NO mostrar `THREE.Box3: .getCenter() target is now required`

#### Scenario: Render exitoso
- **WHEN** se inicializa el modelo 3D correctamente
- **THEN** el sistema MUST renderizar el diente primitivo (esfera + cilindro + conos) en el contenedor

### Requirement: Props del componente
El sistema MUST mantener las props existentes del componente.

#### Scenario: Prop color
- **WHEN** se pasa `color="#00326b"` como prop
- **THEN** el sistema MUST aplicar ese color al material del modelo 3D

#### Scenario: Prop rotacion
- **WHEN** se pasa `:rotacion="true"` o `:rotacion="false"` como prop
- **THEN** el sistema MUST activar o desactivar la rotación automática del modelo

#### Scenario: Prop class
- **WHEN** se pasa `class="X"` como prop
- **THEN** el sistema MUST aplicar esa clase al contenedor principal

### Requirement: Limpieza de recursos
El sistema MUST permitir limpieza de recursos Three.js al desmontar el componente.

#### Scenario: Dispose manual
- **WHEN** se llama a `parent._dispose()` en cualquier instancia
- **THEN** el sistema MUST desconectar el `ResizeObserver` y liberar el `WebGLRenderer`

#### Scenario: Sin fugas de memoria
- **WHEN** se navega entre páginas con `<x-tooth-3d>` (Livewire navigation o similar)
- **THEN** los contextos WebGL MUST liberarse para no acumular hasta el límite del navegador (16 contextos)
