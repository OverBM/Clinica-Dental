## Context

Arte Dental es un sistema de gestión para una clínica dental general con capacidad ortodóncica, construido en Laravel 12 + Tailwind CSS v3 + Alpine.js. La clínica va a incorporar el escáner intraoral **Maestro3D** para digitalizar las fichas de los pacientes, y necesita que el viewer ortodóncico (basado en Three.js, accesible vía `https://cloud.maestro3d.com/webViewer/webviewer_ortho.aspx?...`) sea visible dentro de la propia aplicación, en la vista donde el odontólogo consulta la historia clínica del paciente.

El cambio previo `ui-ux-redesign` (completado al 92%) ya estableció:
- Tokens de diseño en `tailwind.config.js` (Deep Blue `#001d44`, Soft Teal `#008080`, Manrope + Inter, glassmorphism `backdrop-blur-glass: 24px`, `rounded-2xl` por defecto)
- `app.css` con la clase `.glass-panel` (fondo blanco al 80% + blur 24px)
- Componentes reutilizables: `<x-glass-card>`, `<x-tooth-3d>` (Three.js primitivo para decoración), `<x-icon>` (Material Symbols webfont), `<x-table>`, `<x-badge>`, `<x-section>`, `<x-primary-button>`, `<x-secondary-button>`, `<x-text-input>`, `<x-model-viewer>` (basado en `<model-viewer>` para `.glb`)
- Layouts `app.blade.php` y `guest.blade.php` con sidebar y video de fondo respectivamente
- Refactor de 18 vistas con el sistema de diseño

Lo que falta: **insertar el visor real de Maestro3D en `historias/show.blade.php`**. Esta vista existe, funciona, y es donde el odontólogo abre la ficha del paciente. La sección actual de "Notas clínicas" es el último bloque; entre los datos del paciente y las notas hay un espacio natural para una sección "Escaneo 3D" que muestre el modelo ortodóncico interactivo.

La URL demo de Maestro3D es temporal — la URL real con token por paciente la generará el backend de Laravel cuando esté integrado (la URL demo no tiene paciente asociado, solo muestra el viewer genérico). Por eso el componente se diseña con `$src` como parámetro obligatorio, no hardcodeado.

## Goals / Non-Goals

**Goals:**

- Crear `<x-visor-orto>` que reciba `$src` como prop y renderice el iframe de Maestro3D con glassmorphism, lazy load, fallback SVG y diseño responsivo
- Usar la URL demo de Maestro3D como valor por defecto del `$src` para que el componente funcione sin backend listo
- Insertar el visor en `historias/show.blade.php` como nueva sección "Escaneo 3D"
- Acompañar el visor con un odontograma SVG estático (32 dientes FDI numerados, color neutro) que sirve como referencia visual y como fallback si el iframe falla
- Carga diferida con `IntersectionObserver`: el iframe no se monta hasta que la sección entra al viewport
- Fallback de seguridad: si el iframe no carga en 5 segundos, se reemplaza por un SVG de "Escaneo no disponible" con el odontograma debajo
- Diseño responsivo: 520px de alto en `lg:`, 320px en móvil, aspect ratio 16:10 / 4:3
- Mantener convenciones del proyecto: comentarios en español, clases CSS en español (`envoltorio-visor-orto`), sin emojis, sin tocar Material Symbols ni reemplazar el cambio previo

**Non-Goals:**

- No crear un modelo de datos para el estado de cada diente del odontograma (caries, extracción, etc.) — requeriría backend
- No reemplazar `<x-tooth-3d>` (el dashboard lo sigue usando como elemento decorativo, no es el foco)
- No reemplazar `<x-icon>` (Material Symbols funciona; cambiarlo sería trabajo sin valor)
- No agregar modelos `.glb` decorativos — la clínica quiere el viewer real, no decoración
- No tocar login, dashboard, navegación, sidebar, layouts, autenticación, video de fondo
- No tocar vistas de pacientes, citas, notas, operativos, RRHH, odontólogos, finanzas, administración, users, profile — todas ya cubiertas por el cambio previo
- No modificar `tailwind.config.js`, `package.json`, `vite.config.js` ni dependencias
- No crear nuevas rutas, controladores, migraciones, ni archivos PHP
- No hacer que el visor funcione offline (requiere conexión a `cloud.maestro3d.com`)

## Decisions

### 1. El componente recibe `$src` como prop, con URL demo como default

**Decisión:** `<x-visor-orto :src="$urlEscaneo" alt="Escaneo intraoral — {{ $paciente->nombre }}">` con la URL demo hardcodeada como valor por defecto de la prop.

**Razón:** La URL demo no tiene paciente asociado; en producción el backend de Laravel pasará la URL tokenizada real. Hardcodear la demo como default permite que el componente funcione sin esperar al backend y que las pruebas visuales se puedan hacer hoy. La URL real con tokens sensibles nunca queda en el código frontend — solo se construye en el backend y se pasa como prop.

**Alternativa considerada:** Dejar el componente sin default y requerir siempre `$src`. Descartado: bloquea el desarrollo visual hasta que el backend exista.

### 2. Wrapper con glassmorphism usando clase CSS personalizada, no `<x-glass-card>`

**Decisión:** Crear `.envoltorio-visor-orto` en `app.css` en lugar de reutilizar `<x-glass-card>`.

**Razón:** `<x-glass-card>` está diseñado para tarjetas de contenido con padding interno y bordes sutiles. El visor 3D necesita un contenedor con aspect ratio, lazy load y comportamiento de iframe (puede fallar, debe tener fallback inline). Son responsabilidades distintas. Compartir clase CSS causaría acoplamiento accidental.

**Alternativa considerada:** Reutilizar `<x-glass-card>` y poner el iframe adentro. Descartado: la clase actual no define aspect ratio, ni los estados de loading/error del iframe.

### 3. Lazy load con IntersectionObserver en `@once @push('scripts')`, no atributo `loading="lazy"` puro

**Decisión:** Un script global que observe todos los `.envoltorio-visor-orto` con `IntersectionObserver` y monte el iframe solo cuando entren al viewport.

**Razón:** El atributo `loading="lazy"` solo funciona en el navegador nativo; el iframe de Maestro3D es pesado y queremos control total sobre cuándo se monta (no solo cuándo el navegador decide). `IntersectionObserver` permite:
- Mostrar póster SVG mientras la sección no es visible
- Montar el iframe solo cuando el usuario hace scroll hacia abajo
- Desmontar el iframe si la sección sale del viewport (libera memoria del contexto WebGL)

**Alternativa considerada:** Confiar solo en `loading="lazy"`. Descartado: no da control sobre el póster, no desmonta al salir del viewport, y el navegador no siempre honra el lazy en iframes en todos los navegadores.

### 4. Fallback a 5 segundos con `setTimeout`, no con listener de error del iframe

**Decisión:** Un `setTimeout` de 5000ms que, si el iframe sigue sin tener contenido cargado, lo reemplaza por el SVG de fallback.

**Razón:** Cross-origin iframes no exponen eventos de error al padre. No se puede detectar "el iframe falló" desde JS. Pero sí se puede detectar "pasaron 5 segundos y el iframe probablemente cargó o no" — si el iframe no tiene dimensiones visibles (sigue mostrando el póster), se reemplaza.

**Alternativa considerada:** Confiar solo en el evento `load` del iframe. Descartado: `load` se dispara incluso si el contenido del iframe es un error HTTP o una página de error de Maestro3D (token expirado). El timeout es la única señal confiable.

### 5. Odontograma SVG como referencia visual + fallback, no como componente interactivo

**Decisión:** Renderizar un SVG estático con 32 dientes numerados (sistema FDI: 11-18, 21-28, 31-38, 41-48), todos en color neutro, sin estado por diente.

**Razón:** No existe modelo de datos para el estado de cada diente. Crear uno sería backend. Si coloreo dientes, parecería funcional y mentiría sobre los datos. Mejor: odontograma como referencia visual estática (qué diente es cuál) que coexiste con el visor. Cuando el visor falla, el odontograma sigue siendo útil para anotar manualmente en la consulta.

**Alternativa considerada:** Odontograma interactivo con clicks. Descartado: requiere modelo de datos, formularios, guardado — todo backend.

### 6. La sección "Escaneo 3D" va entre datos del paciente y la historia clínica, no al final

**Decisión:** Insertar la nueva sección en `historias/show.blade.php` entre el card "Datos del paciente" y el card "Historia clinica".

**Razón:** El flujo mental del doctor es: "veo los datos del paciente → veo su escaneo actual → leo la historia clínica → reviso las notas". El escaneo contextualiza la historia. Ponerlo al final lo relega a "anexo" cuando debería ser un insumo principal.

**Alternativa considerada:** Al final, después de las notas. Descartado: hace que el escaneo parezca opcional.

### 7. Sin aspect ratio en CSS — usar `aspect-ratio` con fallback a `padding-bottom` hack

**Decisión:** Usar la propiedad CSS `aspect-ratio` moderna con `min-height` como fallback para navegadores viejos.

**Razón:** `aspect-ratio` está soportada en todos los navegadores evergreen desde 2021 (Chrome 88, Firefox 89, Safari 15). El proyecto ya targetea esos navegadores. No necesitamos el hack de `padding-bottom: 56.25%` que era para navegadores pre-2021.

**Alternativa considerada:** `padding-bottom: 56.25%` (técnica del "intrinsic ratio box"). Descartado: complejidad innecesaria dado el target de navegadores.

## Risks / Trade-offs

- **URL demo puede caerse** → Mitigación: el componente tiene fallback SVG a 5s; si la demo se cae, el odontograma sigue visible
- **El iframe de Maestro3D es cross-origin** → No podemos detectar errores con eventos JS; solo el timeout de 5s nos da señal. Si Maestro3D devuelve un 404 dentro del iframe, el contenedor se ve cargado pero vacío hasta que pase el timeout
- **Un solo iframe pesado por vista** → La historia clínica solo carga UN visor, no múltiples. Riesgo bajo de problemas de concurrencia WebGL
- **Aspect ratio fijo puede dejar espacio vacío en pantallas muy anchas** → En `2xl:` (≥1536px) se mantiene un `max-w-4xl mx-auto` para que el visor no se estire demasiado
- **El odontograma sin estado por diente puede verse "vacío"** → Se documenta en el código que es un placeholder visual; cuando exista el modelo de datos, se le pasa un array de estados
- **`IntersectionObserver` requiere JS habilitado** → Si JS está deshabilitado, el iframe se monta inmediatamente (alpine.js ya es requerido por todo el proyecto, así que esta degradación es consistente con el resto)
- **El script de lazy load debe estar en `@once`** → Si el componente se usa múltiples veces en una misma página, solo se registra un observer global; cada `.envoltorio-visor-orto` se observa individualmente

## Migration Plan

No hay migración: este cambio solo agrega funcionalidad visual a una vista existente, sin tocar base de datos, rutas, ni lógica. Para revertir, basta con eliminar la nueva sección de `historias/show.blade.php` y los 3 archivos nuevos. No hay pasos de deploy especiales.

## Open Questions

- ¿La URL demo de Maestro3D funciona en la red de la clínica? Si hay firewall corporativo que bloquea `cloud.maestro3d.com`, el componente se verá vacío hasta el fallback. (El doctor debe validar este punto en su entorno.)
- ¿El backend de Laravel generará la URL tokenizada como string completo o como estructura (`{ base, tokens: {...} }`)? Si es estructura, el componente podría aceptar un array en lugar de un string. (Asumimos string por simplicidad; se puede refactorizar cuando exista el backend.)
- ¿Habrá un paciente "demo" pre-cargado para que la sección se vea con escaneo en el ambiente de desarrollo? (Asumimos que no — el default de la URL demo muestra el viewer genérico sin paciente, que ya es suficiente para validar el componente visualmente.)
