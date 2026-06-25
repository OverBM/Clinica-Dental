## ADDED Requirements

### Requirement: Design tokens defined in Tailwind config
The system SHALL extend the Tailwind CSS configuration with custom design tokens matching the Clinical Editorial system.

#### Scenario: Colors match specification
- **WHEN** any view is rendered
- **THEN** CSS custom properties and Tailwind utility classes SHALL use: primary=#001d44, primary-container=#00326b, surface=#f7f9fb, surface-container-low=#f2f4f6, surface-container-lowest=#ffffff, tertiary=#002323, Tertiary-fixed=#93f2f2, on-surface=#191c1e

#### Scenario: Typography matches specification
- **WHEN** any view is rendered
- **THEN** headline fonts SHALL use Manrope and body/data fonts SHALL use Inter, with display-lg at 3.5rem (-0.04em letter-spacing) and body-md at 0.875rem

#### Scenario: Roundness matches specification
- **WHEN** any card or container is rendered
- **THEN** default radius SHALL be 0.5rem for inputs/chips and 1rem for cards/sections

### Requirement: Glassmorphism effects
Floating navigation and modals SHALL use glassmorphism with surface-container-lowest at 80% opacity and 24px backdrop blur.

#### Scenario: Glass card renders
- **WHEN** a modal or floating nav is displayed
- **THEN** it SHALL have background: rgba(255,255,255,0.8), backdrop-filter: blur(24px), and no solid borders

### Requirement: No-line rule
Sectioning SHALL be achieved through background color shifts, not borders or dividers.

#### Scenario: Sections without borders
- **WHEN** a section is rendered adjacent to another section
- **THEN** there SHALL be no 1px solid borders or `<hr>` elements; separation SHALL use surface-container-low vs surface background contrast

### Requirement: Gradient CTAs
Primary call-to-action buttons SHALL use a linear gradient from primary to primary-container at 135 degrees.

#### Scenario: Primary button gradient
- **WHEN** a primary button is rendered
- **THEN** it SHALL have background: linear-gradient(135deg, #001d44, #00326b) and border-radius: full (rounded-full)

### Requirement: SVG icons replace emojis
All emoji icons in navigation, buttons, and labels SHALL be replaced with thin-stroke SVG icons in tertiary accent color.

#### Scenario: Navigation without emojis
- **WHEN** the sidebar navigation is rendered
- **THEN** no emoji characters SHALL appear; all icons SHALL be inline SVG elements with currentColor fill

### Requirement: Spanish language in comments and variables
All Blade comments, custom CSS class names, Alpine.js variables, and inline code comments SHALL use Spanish.

#### Scenario: Comments in Spanish
- **WHEN** any Blade view or CSS file is inspected
- **THEN** ALL code comments SHALL be written in Spanish, not English

#### Scenario: Spanish variable names
- **WHEN** custom CSS classes are defined
- **THEN** they SHALL use Spanish names (e.g., `.tarjeta-vidrio`, `.barra-lateral`, `.panel-principal`, `.contenedor-vidrio`)

#### Scenario: Blade section names
- **WHEN** Blade @section and @yield directives are used
- **THEN** they SHALL use Spanish names (e.g., @section('contenido'), @section('titulo'), @section('navegacion'))

### Requirement: Contextual 3D model integration
The system SHALL embed Spline 3D models in contextually appropriate views using `<iframe>` with lazy loading.

#### Scenario: 3D model on dashboard
- **WHEN** the dashboard is accessed
- **THEN** a Spline 3D dental model MAY be displayed as a decorative element in a glass card widget, using loading="lazy"

#### Scenario: 3D model in empty states
- **WHEN** a list view has no records (empty state)
- **THEN** an appropriate Spline 3D model MAY be displayed as a visual placeholder instead of a text-only message

#### Scenario: Models load lazily
- **WHEN** a page with a 3D model is rendered
- **THEN** the iframe SHALL use loading="lazy" and a poster/placeholder SHALL be shown while loading

### Requirement: 3D model usage is optional decorative
3D models SHALL be decorative enhancements only and SHALL NOT affect functionality or accessibility.

#### Scenario: Degradation
- **WHEN** a 3D model fails to load
- **THEN** the page SHALL remain fully functional with a simple CSS placeholder or fallback icon
