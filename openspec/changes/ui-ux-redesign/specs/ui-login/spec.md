## ADDED Requirements

### Requirement: Enhanced video background with glassmorphism overlay
The login page SHALL keep the existing video background with an improved frosted glass auth card overlay.

#### Scenario: Video background
- **WHEN** the login page is accessed
- **THEN** the existing background video SHALL continue to play with brightness filter, and the auth card SHALL use enhanced glassmorphism (surface-container-lowest at 80% opacity, 24px backdrop blur, rounded-lg)

#### Scenario: Responsive video
- **WHEN** the viewport is < 768px
- **THEN** the video SHALL maintain cover aspect ratio and the auth card SHALL be centered with appropriate padding

### Requirement: Glassmorphism auth card
The login form card SHALL use frosted glass effect with surface-container-lowest background.

#### Scenario: Auth card appearance
- **WHEN** the login form is displayed
- **THEN** the card SHALL have glassmorphism (80% opacity white, 24px backdrop blur), rounded-lg, and no solid borders

### Requirement: Form input styling
Form inputs on the login page SHALL use subtle surface-container-high backgrounds with focus state shifting to surface-container-lowest.

#### Scenario: Input focus
- **WHEN** an input field receives focus
- **THEN** its background SHALL shift to surface-container-lowest with a primary ghost border at 20% opacity

### Requirement: SVG logo
The login page SHALL display the Arte Dental logo as an optimized SVG or PNG with drop-shadow glow.

#### Scenario: Logo renders
- **WHEN** the login page is loaded
- **THEN** the logo SHALL display above the auth card with a subtle glow effect using tertiary color
