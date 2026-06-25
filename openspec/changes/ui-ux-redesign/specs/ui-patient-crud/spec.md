## ADDED Requirements

### Requirement: Card-based patient list
The patient index page SHALL display patients in a card-based layout with surface-container-lowest background and rounded-lg.

#### Scenario: Patient cards render
- **WHEN** the patient list is accessed
- **THEN** patients SHALL be displayed as cards with surface-container-lowest background, no borders, rounded-lg, and spacing-5 padding

### Requirement: Responsive patient grid
The patient list SHALL use a responsive grid (3 columns desktop, 2 tablet, 1 mobile).

#### Scenario: Grid responsiveness
- **WHEN** the viewport changes size
- **THEN** the patient card grid SHALL adjust columns responsively

### Requirement: Create/Edit patient forms
Patient create and edit pages SHALL use glassmorphism cards with the new input component styling.

#### Scenario: Form card
- **WHEN** creating or editing a patient
- **THEN** the form SHALL be inside a glass card with surface-container-low sectioning for field groups
