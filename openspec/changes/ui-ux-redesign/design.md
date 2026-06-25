## Context

Arte Dental is a Laravel 12 dental clinic management system with 19 Blade views across 14 modules (dashboard, patients, appointments, clinical history, HR, finance, strategic, operations). The current UI uses:

- Inline custom CSS mixed with Blade templates (not leveraging Tailwind utility classes)
- Emoji icons (📊, ✅, 🧬) in navigation and buttons
- Dark theme with video background on login page
- No responsive design on most views
- Default Laravel Breeze components for auth

A Stitch project (ID: `7091382211545418679`) exists with a sophisticated "Clinical Editorial" design system featuring Deep Blue (#001d44) and Soft Teal (#008080) palette, Manrope + Inter typography, and glassmorphism patterns. This design doc bridges that Stitch design system into Laravel Blade.

## Goals / Non-Goals

**Goals:**
- Replace all emoji icons with custom SVG icons (medical-grade, thin-stroke, in `resources/views/components/icons/`)
- Apply the Clinical Editorial design system tokens (colors, typography, spacing, roundness) via Tailwind config
- Implement glassmorphism for nav/modals (`backdrop-filter: blur(24px)`) with `surface-container-lowest` at 80% opacity
- Redesign login page with a 3D dental model from Spline instead of video background
- Restructure sidebar as accordion navigation using tonal layering (no borders, background shifts)
- Remove all `<hr>` dividers; use `spacing-4` white space and background shifts between `surface` and `surface-container-low`
- Make all views responsive (mobile-first with hamburger nav at <768px)
- Replace all form inputs with subtle `surface-container-high` backgrounds
- Use gradient buttons (primary: `#001d44` to `#00326b`) with full roundness
- Apply `rounded-lg` (1rem) to all cards and containers

**Non-Goals:**
- No changes to PHP/backend logic, routes, controllers, or database
- No new JavaScript frameworks (keep Alpine.js + vanilla JS)
- No changes to authentication logic or middleware
- No new pages or features - purely visual redesign of existing views
- No files outside `resources/` will be modified (everything stays in views, CSS, JS, components)

## Decisions

### 1. Design System Implementation: Tailwind CSS v3 Config Extension
**Decision:** Extend the existing Tailwind config with custom tokens instead of using CSS custom properties.
**Rationale:** Tailwind's JIT compiler generates only used classes. Using `tailwind.config.js` extension keeps the existing workflow (no PostCSS changes) and allows Blade components to reference design tokens directly via utility classes (e.g., `bg-surface`, `text-on-surface`). CSS custom properties in `:root` are used only for glassmorphism effects that Tailwind can't express.

### 2. Icon System: Inline SVG Blade Components
**Decision:** Create a `resources/views/components/icons/` directory with individual Blade components for each icon (e.g., `x-icon- pacientes`, `x-icon-citas`).
**Rationale:** Inline SVGs are zero-request, colorizable via `fill="currentColor"`, and work with Alpine.js for interactive state changes. An `<x-icon name="...">` component renders the correct SVG based on the name parameter. This avoids spriting tools and keeps the codebase Laravel-native.

### 3. Navigation Architecture: Livewire-free Sidebar
**Decision:** Pure Alpine.js accordion with local state (`x-data="{ open: 'operativos' }"`), no Livewire.
**Rationale:** The navigation is static UI state (which accordion is open). No server data is needed. Alpine.js `x-data` on the sidebar element handles accordion toggle with smooth CSS transitions.

### 4. 3D Model Integration: Multiple Spline Embeds
**Decision:** Embed multiple contextually-relevant Spline models across the application using `<iframe>` tags from the Spline CDN. Each section or view that benefits from a 3D visual element receives its own appropriate model.
**Rationale:** Spline provides simple embed snippets (`<iframe src="https://prod.spline.design/...">`). Multiple models from the Spline community can be used:
- Dental tooth model (https://app.spline.design/community/file/2b20c173-3b91-4e4b-9b31-c4c051f4e701) for login and hero sections
- Dental tools or dental clinic environment models for dashboard empty states and operational views
The iframe approach avoids JavaScript bundle bloat, enables lazy loading, and allows different 3D assets to shine in their relevant context. Only visible models are loaded (hidden iframes use loading="lazy").

### 5. Login Page Enhancement
**Decision:** Keep the existing video background and enhance it with an improved frosted glass overlay on the auth card. The 3D Spline tooth model may be used as a decorative element on the dashboard or other views instead.
**Rationale:** The video background creates a strong visual impact for a dental clinic. The enhancement focuses on improving the glassmorphism card styling, responsive layout, and input components while preserving the existing video assets.

### 6. Spanish Language Conventions
**Decision:** All Blade comments, CSS class names where custom, Alpine.js variable names, and inline code comments SHALL use Spanish.
**Rationale:** The project targets a Spanish-speaking clinic staff. Using Spanish in comments and variable names improves maintainability for the local team. Tailwind utility classes remain in English (they are the framework API), but custom CSS class names like `.tarjeta-vidrio`, `.panel-principal`, `.barra-lateral` are preferred. Blade `@section` and `@yield` names use Spanish: `@section('contenido')`, `@section('titulo')`. 

### 7. Data Tables: No-Divider Approach
**Decision:** Remove all `<hr>` elements and table row dividers. Use alternating `surface` / `surface-container-low` row backgrounds. Table containers use `rounded-lg` with `overflow-hidden`.
**Rationale:** Follows the "No-Line Rule" from the design system. Sectioning comes from tonal contrast, not strokes.

## Risks / Trade-offs

- **Spline iframe performance**: Each 3D model iframe adds ~1-2MB of WebGL content. Mitigation: `loading="lazy"` attribute on all embeds; limit to 1-2 visible models per page; use poster/placeholder until loaded; hide non-visible instances with `display: none` to prevent GPU usage.
- **Browser compatibility**: `backdrop-filter` is not supported in IE11 (not a concern as Laravel projects target modern browsers). Mitigation: fallback to `surface-container-low` background without blur on unsupported browsers.
- **SVG icon maintenance**: 20+ custom SVG icons need creation/maintenance. Mitigation: Use a single `<x-icon>` component with a switch statement; add icons as needed.
- **Responsive sidebar**: Desktop sidebar (collapsed/expanded) vs mobile hamburger menu needs two interaction patterns. Mitigation: CSS media queries with Alpine.js for mobile drawer overlay.
