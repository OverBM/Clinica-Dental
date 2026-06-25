## Why

Arte Dental es una clínica dental general con capacidad ortodóncica que va a adoptar el escáner **Maestro3D** para digitalizar las fichas de sus pacientes. La propuesta de rediseño previa (`ui-ux-redesign`) ya estableció el sistema de diseño "Clinical Curator" (paleta Deep Blue + Soft Teal, tipografía Manrope + Inter, glassmorphism, layouts responsivos) sobre `resources/`. Lo que falta es **insertar el visor 3D real de Maestro3D en la vista donde el odontólogo abre la ficha clínica del paciente** (`historias/show.blade.php`), que es donde el escaneo cobra sentido clínico.

Actualmente la ficha del paciente muestra datos textuales (DNI, teléfono, motivo de consulta, diagnóstico, notas) pero no hay forma de visualizar el escaneo intraoral. La clínica quiere que el doctor pueda ver — junto al historial textual — el modelo 3D del arco dental del paciente escaneado con Maestro3D, renderizado en un visor interactivo dentro de la propia ficha.

## What Changes

- Crear un nuevo componente Blade `<x-visor-orto>` que envuelve el iframe del viewer ortodóncico de Maestro3D en un contenedor con glassmorphism y carga diferida
- El componente acepta el `$src` del iframe como parámetro, con la URL demo de Maestro3D como valor por defecto para desarrollo
- Insertar el componente en `resources/views/historias/show.blade.php` como una nueva sección "Escaneo 3D" entre los datos del paciente y la historia clínica
- Agregar un **odontograma SVG estático** en la misma sección, como fallback visual cuando el paciente aún no tiene escaneo (32 dientes numerados con el sistema FDI, todos en color neutro, sin estado por diente porque no existe modelo de datos)
- Implementar carga diferida del iframe mediante `IntersectionObserver` y un fallback SVG si el iframe no carga en 5 segundos (token expirado, sin red)
- Hacer la sección responsiva: 520px de alto en escritorio (16:10), 320px en móvil (4:3)
- Todo el trabajo se mantiene estrictamente dentro de `resources/` (componentes, CSS, vistas)
- Sin cambios de backend, sin cambios de rutas, sin cambios de modelo de datos
- Sin reemplazar Material Symbols (decisión confirmada: el cambio previo `ui-ux-redesign` ya los introdujo y funcionan; no se tocan)
- Sin modelos `.glb` decorativos (la clínica quiere el viewer real, no decoraciones)
- Sin cambios en login, dashboard, navegación, RRHH, pacientes, citas, notas, operativos, finanzas, administración, users, profile — esas vistas ya están bien cubiertas por el cambio previo

## Capabilities

### New Capabilities

- `visor-orto-historia`: Componente Blade `<x-visor-orto>` que embebe el viewer de Maestro3D dentro de la vista de historia clínica, con glassmorphism, lazy load, fallback SVG y diseño responsivo
- `odontograma-svg-fallback`: Odontograma SVG estático con 32 dientes numerados (sistema FDI) que se muestra junto al visor como referencia visual y fallback cuando no hay escaneo

### Modified Capabilities

*(No hay specs existentes en `openspec/specs/` que modificar — este sigue siendo un proyecto sin specs previas; los cambios al diseño se acumulan en el código de `resources/`, no en specs.)*

## Impact

- **Archivos nuevos**:
  - `resources/views/components/visor-orto.blade.php` — componente wrapper del iframe Maestro3D
  - `resources/views/components/odontograma.blade.php` — SVG estático de los 32 dientes
  - `resources/views/components/icons/escaner-dental.blade.php` — SVG usado como póster y fallback
- **Archivos modificados**:
  - `resources/css/app.css` — agregar `.envoltorio-visor-orto` con glassmorphism, aspect ratios responsivos, y CSS custom property `--vidrio-orto`
  - `resources/views/historias/show.blade.php` — agregar nueva sección "Escaneo 3D" con `<x-visor-orto>` + `<x-odontograma>`
- **Sin cambios**:
  - Ningún archivo fuera de `resources/`
  - Ningún archivo de otro módulo (auth, dashboard, navigation, pacientes, citas, etc.)
  - Ningún archivo PHP de backend, rutas, controladores, modelos, migraciones
  - `package.json`, `tailwind.config.js`, `vite.config.js` — se quedan como están
  - `resources/views/components/tooth-3d.blade.php` — se queda como está (lo sigue usando el dashboard)
- **Recursos externos**:
  - `https://cloud.maestro3d.com/webViewer/webviewer_ortho.aspx?token_a=1&token_b=EE228751BB924D6DBE3ECF7A543B883D&token_c=EC1B57F79FE04DB08AC222FC9F5A2654&token_d=2806ABBAF6DB451AB159F27DB9CD8E74&token_time=490773673D33EC9A&token_to=webviewer_ortho.aspx&token_sign=c579b170b28983702061a50db734c4cdc0cfd8700f2de81ec685bb4df033f163401f201163a05b9bb7356bf5e42258632b23fe62a8faae820e4c03bda0a04878` — URL demo de Maestro3D, usada como `$src` por defecto
- **Navegadores**: Chrome, Firefox, Safari, Edge actuales (ya es el target del proyecto)
- **Sin cambios de dependencias**: no se añade ningún paquete npm ni composer
