## ADDED Requirements

### Requirement: Appointment card-based layout
The appointment index page SHALL display upcoming appointments in a card-based layout.

#### Scenario: Appointment cards
- **WHEN** the appointments list is accessed
- **THEN** each appointment SHALL be a card with surface-container-lowest, rounded-lg, status badge with tertiary accent, and action buttons with SVG icons

### Requirement: Appointment creation form
The appointment creation page SHALL use the glass card layout with sectioned form groups.

#### Scenario: Create form structure
- **WHEN** creating a new appointment
- **THEN** the form SHALL display inside a glass card with patient selector, datetime picker, odontologo selector, and notes field in sectioned groups separated by background shifts
