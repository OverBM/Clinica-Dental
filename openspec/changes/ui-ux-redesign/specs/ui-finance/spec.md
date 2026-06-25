## ADDED Requirements

### Requirement: Finance dashboard cards
The finance overview page SHALL display financial metrics in stat cards with tertiary accent numbers and SVG icons.

#### Scenario: Stat cards
- **WHEN** the finance index page is accessed
- **THEN** financial metrics SHALL display in cards with surface-container-lowest, large tertiary-colored numbers, and descriptive labels in caption style

### Requirement: Payment records table
The payment records page SHALL use the no-divider table component with payment status badges.

#### Scenario: Payment table
- **WHEN** viewing payment records
- **THEN** payments SHALL display in a no-divider table with status badges (tertiary for completed, surface-variant for pending) and date formatting
