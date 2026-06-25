## ADDED Requirements

### Requirement: Dashboard sidebar navigation
The dashboard SHALL display a sticky sidebar with accordion-style navigation groups using tonal layering.

#### Scenario: Sidebar renders
- **WHEN** the dashboard is loaded on desktop
- **THEN** the sidebar SHALL be sticky, full-height, with surface-container background and no borders; accordion groups SHALL expand/collapse on summary click

#### Scenario: Responsive sidebar collapse
- **WHEN** the viewport is < 768px
- **THEN** the sidebar SHALL collapse to a hamburger-triggered overlay drawer

### Requirement: Quick actions grid
The dashboard SHALL display a responsive grid of quick-action cards.

#### Scenario: Grid layout
- **WHEN** the dashboard is loaded
- **THEN** quick action cards SHALL be displayed in a 4-column grid on desktop, 2 columns on tablet, 1 column on mobile

### Requirement: Today's appointments table
The dashboard SHALL display today's appointments in a no-divider table with background-shift row separation.

#### Scenario: Table without dividers
- **WHEN** today's appointments are listed
- **THEN** the table SHALL have no `<hr>` elements or border lines; rows SHALL alternate between surface and surface-container-low backgrounds; the container SHALL use rounded-lg

### Requirement: SVG icons replace emojis
Dashboard quick action buttons and sidebar items SHALL use SVG icons instead of emojis.

#### Scenario: No emojis in dashboard
- **WHEN** the dashboard is rendered
- **THEN** all icons SHALL be inline SVGs with currentColor, no emoji characters SHALL appear
