## ADDED Requirements

### Requirement: Editorial clinical history layout
The clinical history view SHALL use an editorial-style layout with tonal layering for sections (diagnosis, treatment plan, notes).

#### Scenario: History sections
- **WHEN** viewing a patient's clinical history
- **THEN** each section (diagnosis, treatment, notes) SHALL be separated by background shifts between surface and surface-container-low, with headline-md Manrope titles

### Requirement: Clinical notes card
Clinical notes SHALL display as individual cards in a vertical timeline.

#### Scenario: Note card
- **WHEN** a clinical note is displayed
- **THEN** it SHALL appear as a card with surface-container-lowest, rounded-lg, date header with caption styling, and note content in body-md (Inter)
