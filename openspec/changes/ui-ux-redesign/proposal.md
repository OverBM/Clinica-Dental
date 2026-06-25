## Why

Arte Dental's current UI uses inconsistent custom CSS, emoji icons, dark-themed styling that doesn't reflect a professional dental clinic brand, and lacks responsive design. The interface needs a complete visual overhaul to convey trust, clinical excellence, and modern professionalism.

## What Changes

- Replace all Blade inline/Custom CSS with Tailwind CSS utility classes using the new design system tokens
- Replace all emoji icons (📊, ✅, 🧬, etc.) with custom SVG icons and medical-grade iconography
- Implement the "Clinical Editorial" design system with Deep Blue primary, Soft Teal tertiary, and glassmorphism
- Add glassmorphism effects for navigation and modals (frosted glass with backdrop blur)
- Integrate multiple 3D dental models from Spline across the application -- hero sections, empty states, dashboard widgets, and decorative elements -- using contextually appropriate models (teeth, dental tools, clinic environment) from https://app.spline.design
- Make all layouts fully responsive (mobile, tablet, desktop)
- Keep existing video background on login page and enhance with glassmorphism overlay
- Create a new navigation sidebar with accordion-style sections using tonal layering
- Implement professional data tables without dividers, using background shifts
- Add micro-interactions and smooth transitions throughout
- No backend or logic changes - pure UI/UX redesign
- All modified files MUST stay within `resources/` directory (views, CSS, JS, components)
- Code comments SHALL be written in Spanish
- CSS class names and Blade variable names SHALL use Spanish where applicable (e.g., `$pacientes`, `$citas`, `class="tarjeta-vidrio"`)

## Capabilities

### New Capabilities

- `ui-design-system`: Design tokens, color palette, typography scale (Manrope + Inter), spacing, glassmorphism
- `ui-login`: Redesigned login page with 3D Spline model, frosted glass card, responsive layout
- `ui-dashboard`: Dashboard with sidebar navigation, quick actions grid, today's appointments table
- `ui-navigation`: Sidebar accordion navigation with SVG icons, responsive mobile hamburger menu
- `ui-components`: Reusable Blade components (buttons, cards, inputs, modals, tables, badges)
- `ui-patient-crud`: Patient list, create, edit views with consistent card-based layout
- `ui-appointment-crud`: Appointment management views with calendar integration
- `ui-clinical-history`: Clinical history and notes views with editorial card layout
- `ui-rrhh`: HR management views for odontologo scheduling and configuration
- `ui-finance`: Finance and payment views with clean data presentation
- `ui-strategic`: Strategic process views (planning, quality, innovation)
- `ui-operations`: Operational process views (diagnosis, treatment, follow-up)

### Modified Capabilities

*(No existing specs to modify - this is the first spec-driven change for this project)*

## Impact

- All Blade view files in `resources/views/` will be rewritten
- `resources/css/app.css` will be replaced with new Tailwind design tokens
- `resources/js/app.js` may need Alpine.js enhancements for interactivity
- `resources/views/layouts/app.blade.php` and `guest.blade.php` will be fully restructured
- Spline 3D viewer embed will be added to login page and potentially dashboard
- SVG icon set will be created in `resources/views/components/icons/`
- No PHP/backend changes, no route changes, no database changes
