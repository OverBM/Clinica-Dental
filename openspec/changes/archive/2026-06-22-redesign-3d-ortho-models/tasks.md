## 0. Convenciones del proyecto

- [x] 0.1 Verificar que el trabajo se mantiene estrictamente dentro de `resources/`
- [x] 0.2 Mantener convención: comentarios en español, clases CSS en kebab-case español
- [x] 0.3 NO tocar Material Symbols (`<x-icon>`), `<x-tooth-3d>`, `<x-glass-card>`, layouts, navegación, ni ninguna vista fuera de `historias/show.blade.php`
- [x] 0.4 NO crear modelos `.glb` decorativos, NO modificar `tailwind.config.js`, `package.json`, `vite.config.js`

## 1. Icono SVG de escáner dental

- [x] 1.1 Crear `resources/views/components/icons/escaner-dental.blade.php` con un SVG de un escáner intraoral estilizado (viewBox `0 0 24 24`, `stroke="currentColor"`, `stroke-width="1.5"`, `fill="none"`, `stroke-linecap="round"`)
- [x] 1.2 Verificar que el SVG sea semánticamente un escáner (forma de pistola con punta, o escáner de varilla con base) y no un diente genérico
- [x] 1.3 Confirmar que el SVG hereda color vía `currentColor` (probar con clase `text-primary`)

## 2. Componente `<x-visor-orto>`

- [x] 2.1 Crear `resources/views/components/visor-orto.blade.php` con props: `src` (default = URL demo de Maestro3D), `alt` (default = "Escaneo intraoral"), `class` (opcional)
- [x] 2.2 Renderizar un contenedor `<div class="envoltorio-visor-orto">` con etiqueta `<h3>` "Escaneo 3D" y subtítulo con el valor de `$alt`
- [x] 2.3 Renderizar un `<div class="visor-orto-marco">` con póster SVG (icono escáner-dental) y un placeholder para el iframe
- [x] 2.4 El iframe MUST tener `loading="lazy"`, `referrerpolicy="no-referrer"`, `sandbox="allow-scripts allow-same-origin"`, `allowfullscreen`, `title="{{ $alt }}"`, y `src="{{ $src }}"`
- [x] 2.5 Agregar `@once @push('scripts')` con el código de `IntersectionObserver` que observe todos los `.envoltorio-visor-orto` y monte el iframe al entrar al viewport
- [x] 2.6 En el mismo script, agregar un `setTimeout` de 5000ms que reemplace el iframe por el SVG de fallback si no se montó
- [x] 2.7 Cancelar el `setTimeout` si el iframe se monta exitosamente (clase `visor-orto-cargado` agregada al contenedor)
- [x] 2.8 El SVG de fallback MUST ser un div con icono escáner-dental, fondo `surface-container-low`, `rounded-2xl`, y texto "Escaneo no disponible — verifique su conexión"

## 3. Estilos del visor

- [x] 3.1 Agregar a `resources/css/app.css` la clase `.envoltorio-visor-orto` con `backdrop-filter: blur(24px)`, `background: rgba(255, 255, 255, 0.72)`, `border: 1px solid rgba(255, 255, 255, 0.4)`, `border-radius: 1rem`, `padding: 1rem`
- [x] 3.2 Agregar `.visor-orto-marco` con `position: relative`, `width: 100%`, `aspect-ratio: 16/10`, `overflow: hidden`, `border-radius: 0.75rem`
- [x] 3.3 Agregar media query: en `@media (max-width: 1023px)` el `.visor-orto-marco` cambia a `aspect-ratio: 4/3` y altura mínima `420px`
- [x] 3.4 Agregar media query: en `@media (max-width: 639px)` la altura mínima cambia a `320px`
- [x] 3.5 Agregar `.visor-orto-marco iframe` con `width: 100%`, `height: 100%`, `border: 0`, `display: block`
- [x] 3.6 Agregar `.visor-orto-póster` con `position: absolute`, `inset: 0`, `display: flex`, `align-items: center`, `justify-content: center`, `flex-direction: column`, `gap: 0.75rem`, `color: var(--color-on-surface-variant)`, `background: var(--color-surface-container-low)`
- [x] 3.7 Definir la variable CSS `--vidrio-orto: rgba(255, 255, 255, 0.72)` en `:root`

## 4. Componente `<x-odontograma>`

- [x] 4.1 Crear `resources/views/components/odontograma.blade.php` que renderice un SVG estático
- [x] 4.2 El SVG MUST tener `viewBox="0 0 800 400"`, `xmlns="http://www.w3.org/2000/svg"`, `preserveAspectRatio="xMidYMid meet"`
- [x] 4.3 Renderizar 4 cuadrantes de dientes siguiendo el sistema FDI:
  - Superior derecho: dientes 18, 17, 16, 15, 14, 13, 12, 11 (de izquierda a derecha)
  - Superior izquierdo: dientes 21, 22, 23, 24, 25, 26, 27, 28 (de izquierda a derecha)
  - Inferior izquierdo: dientes 31, 32, 33, 34, 35, 36, 37, 38 (de derecha a izquierda visualmente)
  - Inferior derecho: dientes 41, 42, 43, 44, 45, 46, 47, 48 (de derecha a izquierda visualmente)
- [x] 4.4 Cada diente MUST ser un `<rect>` con `rx="0.3rem"`, `fill="#e6e8ea"`, `stroke="#737780"`, `stroke-width="1"`
- [x] 4.5 Anchos variables: incisivos (11-13, 21-23, 31-33, 41-43) `width="36"`, premolares (14-15, 24-25, 34-35, 44-45) `width="44"`, molares (16-18, 26-28, 36-38, 46-48) `width="52"`
- [x] 4.6 Altura uniforme: `height="60"`
- [x] 4.7 Cada diente MUST tener un `<text>` debajo con el número FDI, `font-size="0.7rem"`, `fill="#737780"`, `text-anchor="middle"`
- [x] 4.8 Renderizar una etiqueta `<h4>` con texto "Odontograma" y un `<p>` con "Referencia visual — 32 dientes (sistema FDI)" arriba del SVG
- [x] 4.9 Agregar un comentario Blade al inicio del archivo en español: `{{-- Placeholder visual sin estado por diente. Cuando exista el modelo de datos, aceptar prop :estados y colorear según corresponda. --}}`

## 5. Integración en historia clínica

- [x] 5.1 Abrir `resources/views/historias/show.blade.php` y ubicar el segundo `<x-glass-card>` (el que contiene los datos del paciente)
- [x] 5.2 Después del cierre de ese `<x-glass-card>` y antes del tercer `<x-glass-card>` (el de historia clínica), insertar un nuevo `<x-glass-card class="p-4" style="margin-top:16px">`
- [x] 5.3 Dentro del nuevo card, agregar un `<h2>` con texto "Escaneo 3D"
- [x] 5.4 Debajo del título, incluir `<x-visor-orto alt="Escaneo intraoral — {{ $paciente->nombre }} {{ $paciente->apellido }}">` (sin pasar `:src`, usa el default)
- [x] 5.5 Debajo del visor, agregar un separador visual sutil (un `<div>` con `margin: 1.5rem 0` y `border-top: 1px solid rgba(0, 50, 107, 0.08)`)
- [x] 5.6 Debajo del separador, incluir `<x-odontograma>`
- [x] 5.7 Verificar que el resto del archivo (datos del paciente, historia clínica, notas clínicas) permanezca intacto

## 6. Verificación final

- [x] 6.1 Verificar que solo se crearon/modificaron archivos dentro de `resources/`:
  - Nuevos: `components/visor-orto.blade.php`, `components/odontograma.blade.php`, `components/icons/escaner-dental.blade.php`
  - Modificados: `css/app.css`, `views/historias/show.blade.php`
- [x] 6.2 Ejecutar `npm run build` para confirmar que los assets compilan sin errores
- [x] 6.3 Ejecutar `php artisan view:cache` para confirmar que no haya errores de sintaxis en las vistas Blade
- [ ] 6.4 Verificar manualmente que la página de historia clínica carga con la nueva sección visible
- [ ] 6.5 Verificar manualmente que el póster SVG se muestra inicialmente (antes del scroll o interacción)
- [ ] 6.6 Verificar manualmente que el iframe se monta al hacer scroll a la sección
- [ ] 6.7 Verificar manualmente que el iframe de Maestro3D carga la URL demo correctamente
- [ ] 6.8 Verificar manualmente que el fallback SVG aparece si la URL no carga (probar con `:src="https://dominio-inexistente-12345.com"` temporal)
- [ ] 6.9 Verificar manualmente que el odontograma se ve bien en escritorio (4 cuadrantes) y móvil (escalado proporcional)
- [ ] 6.10 Verificar manualmente que la sección es responsiva: 520px en desktop, 420px en tablet, 320px en móvil
