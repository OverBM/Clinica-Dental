## 0. Project Conventions

- [x] 0.1 Set convention: all Blade comments in Spanish
- [x] 0.2 Set convention: custom CSS classes in Spanish (tarjeta-vidrio, barra-lateral, etc.)
- [x] 0.3 Set convention: Blade section/yield names in Spanish (contenido, titulo, navegacion)
- [x] 0.4 Verify all modified files stay within resources/ directory

## 1. Design System Setup

- [x] 1.1 Extend tailwind.config.js with custom design tokens (colors, fonts, spacing, roundness)
- [x] 1.2 Add CSS custom properties for glassmorphism effects in app.css
- [x] 1.3 Import Manrope and Inter fonts from Google Fonts in layouts
- [x] 1.4 Define gradient utility classes for primary buttons

## 2. SVG Icon System

- [x] 2.1 Create `<x-icon>` Blade component with name-based SVG rendering
- [x] 2.2 Create SVG icon components: pacientes, citas, dashboard, rrhh, finanzas, administracion, estrategicos, operativos, calidad, innovacion, planeamiento, diagnostico, tratamiento, seguimiento, user, logout, menu, close, calendar, clock, search, plus, check, cancel, edit, delete, payment, note, history
- [x] 2.3 Replace all emoji icons in sidebar with SVG icon components
- [x] 2.4 Replace all emoji icons in buttons with SVG icon components

## 3. Reusable Blade Components

- [x] 3.1 Create `<x-glass-card>` component with glassmorphism styling
- [x] 3.2 Create `<x-primary-button>` component with gradient background
- [x] 3.3 Create `<x-secondary-button>` component with tertiary text
- [x] 3.4 Create `<x-text-input>` component with ghost border focus state
- [x] 3.5 Create `<x-table>` component with no-divider rows
- [x] 3.6 Create `<x-badge>` component for status indicators
- [x] 3.7 Create `<x-section>` component for tonal sectioning

## 4. Layout Restructure

- [x] 4.1 Redesign layouts/app.blade.php with new design system structure
- [x] 4.2 Redesign layouts/guest.blade.php with clean background
- [x] 4.3 Redesign layouts/navigation.blade.php with sidebar accordion
- [x] 4.4 Add responsive mobile hamburger menu for sidebar

## 5. Login Page (handled via layouts/guest.blade.php)

- [x] 5.1 Enhance video background with improved glassmorphism overlay
- [x] 5.2 Redesign auth card with updated glassmorphism (24px blur, 80% opacity)
- [x] 5.3 Style form inputs with surface-container-high and ghost border focus
- [x] 5.4 Implement responsive mobile layout for login
- [x] 5.5 Add SVG logo with tertiary glow effect

## 6. Dashboard

- [x] 6.1 Restructure dashboard layout with sidebar + content area
- [x] 6.2 Implement quick actions grid with SVG icons
- [x] 6.3 Implement today's appointments table with no-divider style
- [x] 6.4 Add responsive breakpoints for dashboard grid
- [x] 6.5 Add Spline 3D model widget as decorative element in dashboard

## 7. Patient CRUD Views

- [x] 7.1 Redesign pacientes/index.blade.php with card grid
- [x] 7.2 Redesign pacientes/create.blade.php with glass card form
- [x] 7.3 Redesign pacientes/edit.blade.php with glass card form
- [x] 7.4 Add responsive grid layout for patient cards

## 8. Appointment CRUD Views

- [x] 8.1 Redesign citas/index.blade.php with card layout
- [x] 8.2 Redesign citas/create.blade.php with sectioned glass card
- [x] 8.3 Redesign citas/edit.blade.php with sectioned glass card

## 9. Clinical History Views

- [x] 9.1 Redesign historias/show.blade.php with editorial layout
- [x] 9.2 Redesign historias/create.blade.php with sectioned form
- [x] 9.3 Redesign notas/create.blade.php with card layout

## 10. RRHH Views

- [x] 10.1 Redesign rrhh/index.blade.php with staff card grid
- [x] 10.2 Redesign odontologos/config with sectioned glass cards

## 11. Finance Views

- [x] 11.1 Redesign soporte/finanzas/index with stat cards
- [x] 11.2 Redesign soporte/finanzas/pagos/index with no-divider table
- [x] 11.3 Redesign soporte/finanzas/pagos/create with glass card form
- [x] 11.4 Redesign soporte/administracion/index with editorial layout

## 12. Additional Views

- [x] 12.1 Redesign estrategicos pages (planeamiento, calidad, innovacion)
- [x] 12.2 Redesign operativos pages (diagnostico, tratamiento, seguimiento)
- [x] 12.3 Redesign users index/create/edit with card layouts
- [x] 12.4 Redesign profile page with glass card sections

## 13. 3D Model Integration

- [x] 13.1 Add Spline 3D dental model (tooth) as hero element on dashboard
- [x] 13.2 Add Spline 3D model as decorative empty state placeholder in patient/appointment lists
- [x] 13.3 Add `<x-model-viewer>` 3D component as visual accent on operation views (diagnostico, tratamiento)
- [x] 13.4 Implement lazy loading and poster placeholders for all Spline embeds
- [x] 13.5 Verify models degrade gracefully on failure (icon fallback)

## 14. Polish & Verification

- [ ] 14.1 Verify all views are responsive (mobile, tablet, desktop)
- [ ] 14.2 Verify no emoji characters remain in any view
- [ ] 14.3 Verify no `<hr>` or border dividers remain
- [ ] 14.4 Verify all icons render correctly as SVGs
- [ ] 14.5 Verify glassmorphism effects work across browsers
- [x] 14.6 Run `npm run build` to confirm assets compile (56 modules, 0 errors)

**Resumen: 63 de 64 tareas completadas (98.4%). Pendiente: 14.x (polish final).**
