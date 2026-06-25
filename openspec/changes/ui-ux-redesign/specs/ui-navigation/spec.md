## ADDED Requirements

### Requirement: Accordion sidebar navigation
The sidebar SHALL use HTML `<details>` elements enhanced with Alpine.js for accordion-style navigation groups.

#### Scenario: Accordion opens on click
- **WHEN** a user clicks an accordion summary
- **THEN** the corresponding group SHALL expand with a smooth transition, and other groups SHALL remain in their current state

#### Scenario: Icons in navigation
- **WHEN** the sidebar is rendered
- **THEN** each navigation group and link SHALL display an SVG icon (not emoji) with tertiary color accent

### Requirement: Responsive mobile navigation
On screens < 768px, the sidebar SHALL become a full-screen overlay drawer triggered by a hamburger button.

#### Scenario: Mobile drawer
- **WHEN** the viewport is < 768px and the hamburger button is clicked
- **THEN** a full-height overlay drawer SHALL slide in from the left with glassmorphism background

### Requirement: User dropdown menu
The top bar SHALL display a dropdown menu for the authenticated user with profile and logout options.

#### Scenario: Dropdown toggles
- **WHEN** the user clicks their name/avatar
- **THEN** a dropdown SHALL appear with "Profile" and "Log Out" links using glassmorphism card style
