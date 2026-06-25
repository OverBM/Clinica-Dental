## ADDED Requirements

### Requirement: Operational process cards
Operational process pages (diagnostico, tratamiento, seguimiento) SHALL use a clinical card layout with clear visual hierarchy.

#### Scenario: Diagnosis card
- **WHEN** the diagnosis page is accessed
- **THEN** the diagnosis form SHALL render inside a glass card with sectioned groups for subjective, objective, assessment, and plan

#### Scenario: Treatment card
- **WHEN** the treatment page is accessed
- **THEN** the treatment plan SHALL display as a structured card with phases listed in a no-divider vertical list

#### Scenario: Follow-up card
- **WHEN** the seguimiento page is accessed
- **THEN** follow-up records SHALL display in a timeline-style card layout with status indicators
