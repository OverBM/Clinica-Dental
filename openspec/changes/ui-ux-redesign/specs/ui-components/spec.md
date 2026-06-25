## ADDED Requirements

### Requirement: Reusable SVG icon component
The system SHALL provide an `<x-icon name="..." />` Blade component that renders inline SVGs by name.

#### Scenario: Icon renders
- **WHEN** `<x-icon name="pacientes" />` is used in a Blade view
- **THEN** it SHALL render the corresponding SVG inline with class="w-5 h-5" and fill="currentColor"

### Requirement: Gradient primary button component
The system SHALL provide a primary button component with gradient background.

#### Scenario: Primary button renders
- **WHEN** `<x-primary-button>` is used
- **THEN** it SHALL render a button with gradient background (135deg, #001d44 to #00326b), full roundness, and white text

### Requirement: Glass card component
The system SHALL provide a card component with glassmorphism effect.

#### Scenario: Glass card renders
- **WHEN** `<x-glass-card>` is used
- **THEN** it SHALL render a container with glassmorphism (80% opacity, 24px blur), rounded-lg, and spacing-5 internal padding

### Requirement: No-divider table component
The system SHALL provide a table component that omits `<hr>` and row borders.

#### Scenario: Table renders without lines
- **WHEN** `<x-table>` is rendered
- **THEN** rows SHALL not have border-bottom; alternating rows SHALL shift background between surface and surface-container-low

### Requirement: Input component with ghost border
The system SHALL provide a text input component with surface-container-high background and focus ghost border.

#### Scenario: Input focus state
- **WHEN** an input receives focus
- **THEN** its background SHALL shift to surface-container-lowest with a primary ghost border (20% opacity)
