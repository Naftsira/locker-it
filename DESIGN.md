---
name: LockerIt
colors:
    surface: '#fcf9f8'
    surface-dim: '#dcd9d9'
    surface-bright: '#fcf9f8'
    surface-container-lowest: '#ffffff'
    surface-container-low: '#f6f3f2'
    surface-container: '#f0eded'
    surface-container-high: '#eae7e7'
    surface-container-highest: '#e5e2e1'
    on-surface: '#1b1b1c'
    on-surface-variant: '#4b4731'
    inverse-surface: '#303030'
    inverse-on-surface: '#f3f0ef'
    outline: '#7d775f'
    outline-variant: '#cec7aa'
    surface-tint: '#6a5f00'
    primary: '#6a5f00'
    on-primary: '#ffffff'
    primary-container: '#ffe500'
    on-primary-container: '#726600'
    inverse-primary: '#dec800'
    secondary: '#5e5e5e'
    on-secondary: '#ffffff'
    secondary-container: '#e2e2e2'
    on-secondary-container: '#646464'
    tertiary: '#5e5e5e'
    on-tertiary: '#ffffff'
    tertiary-container: '#e5e3e3'
    on-tertiary-container: '#656565'
    error: '#ba1a1a'
    on-error: '#ffffff'
    error-container: '#ffdad6'
    on-error-container: '#93000a'
    primary-fixed: '#fee400'
    primary-fixed-dim: '#dec800'
    on-primary-fixed: '#201c00'
    on-primary-fixed-variant: '#504700'
    secondary-fixed: '#e2e2e2'
    secondary-fixed-dim: '#c6c6c6'
    on-secondary-fixed: '#1b1b1b'
    on-secondary-fixed-variant: '#474747'
    tertiary-fixed: '#e4e2e2'
    tertiary-fixed-dim: '#c8c6c6'
    on-tertiary-fixed: '#1b1c1c'
    on-tertiary-fixed-variant: '#474747'
    background: '#fcf9f8'
    on-background: '#1b1b1c'
    surface-variant: '#e5e2e1'
typography:
    display-hero:
        fontFamily: Inter
        fontSize: 56px
        fontWeight: '700'
        lineHeight: 64px
        letterSpacing: -0.02em
    display-hero-mobile:
        fontFamily: Inter
        fontSize: 36px
        fontWeight: '700'
        lineHeight: 44px
        letterSpacing: -0.015em
    headline-xl:
        fontFamily: Inter
        fontSize: 40px
        fontWeight: '700'
        lineHeight: 48px
        letterSpacing: -0.02em
    headline-xl-mobile:
        fontFamily: Inter
        fontSize: 28px
        fontWeight: '700'
        lineHeight: 36px
        letterSpacing: -0.01em
    headline-lg:
        fontFamily: Inter
        fontSize: 32px
        fontWeight: '600'
        lineHeight: 40px
        letterSpacing: -0.015em
    headline-lg-mobile:
        fontFamily: Inter
        fontSize: 24px
        fontWeight: '600'
        lineHeight: 32px
        letterSpacing: -0.01em
    headline-md:
        fontFamily: Inter
        fontSize: 24px
        fontWeight: '600'
        lineHeight: 32px
        letterSpacing: -0.01em
    headline-sm:
        fontFamily: Inter
        fontSize: 20px
        fontWeight: '600'
        lineHeight: 28px
        letterSpacing: -0.005em
    body-lg:
        fontFamily: Inter
        fontSize: 18px
        fontWeight: '400'
        lineHeight: 28px
        letterSpacing: 0em
    body-md:
        fontFamily: Inter
        fontSize: 16px
        fontWeight: '400'
        lineHeight: 24px
        letterSpacing: 0em
    body-sm:
        fontFamily: Inter
        fontSize: 14px
        fontWeight: '400'
        lineHeight: 20px
        letterSpacing: 0em
    label-md:
        fontFamily: Inter
        fontSize: 14px
        fontWeight: '500'
        lineHeight: 20px
        letterSpacing: 0.01em
    label-sm:
        fontFamily: Inter
        fontSize: 12px
        fontWeight: '600'
        lineHeight: 16px
        letterSpacing: 0.02em
    mono-data:
        fontFamily: JetBrains Mono
        fontSize: 13px
        fontWeight: '500'
        lineHeight: 18px
        letterSpacing: -0.01em
rounded:
    sm: 0.125rem
    DEFAULT: 0.25rem
    md: 0.375rem
    lg: 0.5rem
    xl: 0.75rem
    full: 9999px
spacing:
    gutter: 1rem
    gutter-desktop: 1.5rem
    margin: 1rem
    margin-desktop: 2rem
    space-xs: 0.25rem
    space-sm: 0.5rem
    space-md: 1rem
    space-lg: 1.5rem
    space-xl: 2rem
---

## Brand & Style

The design system establishes a high-performance, utilitarian aesthetic engineered for security, fleet operations, and mission-critical hardware-software interfaces. Rooted in the visual precision of modern logistical platforms, the interface relies on uncompromising visual clarity, content-driven density, and instantaneous data readability.

The visual style is **High-Contrast Utilitarianism with Purposeful Accentuation**. It strips away decorative textures, decorative gradients, and frivolous ornamentation in favor of architectural structure, deliberate typography, and high functional contrast. The primary impression is authoritative, unshakeable, and hyper-legible under field and high-stress operations. Every visual attribute exists to accelerate spatial decision-making and operational security.

## Colors

The palette operates under a disciplined monochrome foundation where 90% of surfaces and text elements are stark black, crisp white, and precise neutral grays. The primary electric yellow (`#FFE500`) serves as a hyper-targeted focal point, reserved exclusively for decisive interactions, live power/security status indicators, and primary calls-to-action.

### Neutral Scale Application

- **Deep Obsidian (`#000000`)**: Primary button surfaces, active state anchors, and high-priority headline text.
- **Off-Black Charcoal (`#1F1F1F`)**: Primary body typography, primary iconography, and structural high-contrast borders.
- **Mid Neutral (`#545454`)**: Secondary labels, metadata strings, and deactivated states.
- **Divider Gray (`#E2E2E2`)**: Structural grid lines, table dividers, and subtle outlines.
- **Field Canvas (`#F6F6F6`)**: Subtle container fills, background alternation, and secondary input states.
- **Pure White (`#FFFFFF`)**: Base surface, card panels, and high-visibility text on black containers.

### Feedback Architecture

Status indicators bypass ambient pastel washes in favor of solid, high-visibility tokens:

- **Positive (`#0E8345`)**: System locked, power secure, operational.
- **Warning (`#E57E00`)**: Telemetry threshold exceeded, maintenance impending.
- **Negative (`#E11900`)**: Security breach, interlock triggered, connection terminated.
- **Information / Accent (`#FFE500`)**: Active selection, live state, brand anchor (paired with `#000000` text for strict contrast compliance).

## Typography

Typography relies on `Inter` across all structural levels, complemented by `JetBrains Mono` for hardware telemetries, IP keys, lock IDs, and audit logs. The typographic hierarchy utilizes geometric clarity and disciplined weight stepping (Regular 400, Medium 500, Semi-Bold 600, Bold 700).

- **Headlines**: Set tightly with negative tracking to convey mechanical solidity. Line heights are strictly proportioned to align cleanly within 4px and 8px base units.
- **Body & Content**: Preserves generous line spacing to ensure prolonged operational legibility without visual fatigue.
- **Labels & Microcopy**: Medium and Semi-Bold weights paired with positive letter spacing ensure uncompromised character discrimination on ambient status bars, field screens, and low-resolution industrial displays.

## Layout & Spacing

The layout is anchored to a strict **8pt Grid System** (with a secondary 4pt half-grid for micro-alignments such as form controls and badge padding). Content adheres to a structured fluid grid that transforms predictably across screen densities:

- **Mobile (< 768px)**: 4-column layout, 16px (`1rem`) outer canvas margins, and 16px gutters. Structural stack is strictly vertical. Full-width controls replace multi-column button sets.
- **Tablet (768px – 1024px)**: 8-column layout, 24px (`1.5rem`) outer canvas margins, 16px gutters. Navigation collapses to a unified rail or docked header.
- **Desktop (> 1024px)**: 12-column layout, 32px (`2rem`) outer canvas margins, 24px (`1.5rem`) gutters, with a maximum layout container constraint of 1440px to prevent excessive horizontal eye travel across wide-screen telemetry views.

All structural gaps, vertical component separations, and internal container paddings strictly compute as multiples of 4px and 8px (`0.25rem`, `0.5rem`, `1rem`, `1.5rem`, `2rem`).

## Elevation & Depth

Visual hierarchy prioritizes surface boundaries over exaggerated shadows. Elevation relies on **crisp structural borders and subtle neutral drop shadows**.

### Border Discipline

Containers, dialogs, cards, and tables default to a 1px solid hairline border (`#E2E2E2` on light backgrounds, transitioning to `#1F1F1F` in inverted dark panels). Gratuitous, wide, or colorful drop shadows are prohibited.

### Elevation Tiers

1. **Level 0 (Flat Ground)**: Baseline canvas (`#FFFFFF` or `#F6F6F6`). No shadow; separation achieved entirely through 1px hairline borders (`#E2E2E2`).
2. **Level 1 (Card & Section Containers)**: Resting state cards and modules. `box-shadow: 0 1px 3px rgba(0, 0, 0, 0.08)`.
3. **Level 2 (Dropdowns, Flyouts & Tooltips)**: Floating contextual menus. `box-shadow: 0 4px 12px rgba(0, 0, 0, 0.12)`.
4. **Level 3 (Modals & Command Overlays)**: Full modal dialogs and high-priority emergency prompts. `box-shadow: 0 12px 32px rgba(0, 0, 0, 0.18)`, overlaid upon a high-contrast darkened scrim (`rgba(0, 0, 0, 0.60)`).

## Shapes

The design system enforces a sharp, architectural shape system with a roundedness factor of `1` (Soft, 4px base radius).

- **Interactive Elements & Containers**: Buttons, input fields, cards, table wrappers, and modals feature a uniform `4px` corner radius (`rounded`), expanding to `8px` (`rounded-lg`) exclusively for macro modals and full-screen cards.
- **Pill Exception**: Pill radii (`rounded-full` / `9999px`) are strictly quarantined to micro-badges, status pills, and categorical counter tags to provide instant visual distinction against rectangular interactive controls.
- **Zero Pill Controls**: Buttons, text inputs, and table rows must never feature pill or capsule shaping.

## Components

### Buttons

- **Primary**: Solid Obsidian (`#000000`) background with stark white (`#FFFFFF`) text. Hover state shifts to `#1F1F1F`. Active click state scales to `0.99`.
- **Accent Primary**: Vibrant Electric Yellow (`#FFE500`) fill with `#000000` text (700 weight). Reserved for high-value system execution (e.g., "Engage Lock", "Deploy Firmware").
- **Secondary**: Crisp neutral wash (`#F6F6F6`) with `#000000` text and an optional hairline border (`#E2E2E2`). Hover state darkens to `#EEEEEE`.
- **Tertiary / Ghost**: Transparent fill, `#000000` text, flat underline or minimal background wash on hover (`rgba(0, 0, 0, 0.04)`).
- **Destructive**: Solid Crimson (`#E11900`) with white text.

### Form Inputs & Text Fields

- Standard height: 48px for high hit-target reliability; compact variant at 40px for data density.
- Border: 1px solid `#E2E2E2` on `#FFFFFF` ground.
- Focus State: Instant 2px solid `#000000` outline with zero offset. No blurred outer glow rings.
- Error State: 1px solid `#E11900` with inline validation text and leading status glyph.

### Badges & Status Chips

- Height: 24px fixed. Geometry: Full pill (`rounded-full`).
- Typography: `label-sm` (12px, 600 weight, uppercase or capitalized mono).
- Variants:
    - _Active / Interlock_: `#FFE500` fill with `#000000` text.
    - _Secure / Normal_: Soft tint (`#E8F5E9`) with `#0E8345` text.
    - _Warning_: Soft amber (`#FFF3E0`) with `#E57E00` text.
    - _Critical_: Soft red (`#FFEBEE`) with `#E11900` text.
    - _Neutral_: `#EEEEEE` fill with `#1F1F1F` text.

### Data Tables

- Header: `#F6F6F6` background, 40px height, `label-sm` uppercase text in `#545454`, bottom border 1px solid `#E2E2E2`.
- Row: 52px height, 1px solid `#E2E2E2` bottom divider, white background transitioning to `#F6F6F6` on hover.
- Cell: Numeric and hash data rendered in `JetBrains Mono` (`mono-data`). Action triggers docked to the far right column with persistent alignment.

### Cards & Panels

- Structured with `#FFFFFF` background, 1px solid `#E2E2E2`, Level 1 drop shadow, and 16px/24px internal padding.
- Card headers strictly compartmentalized via a horizontal hairline divider when housing complex telemetry charts or lock status arrays.

### Checkboxes & Radios

- Size: 18x18px with a 2px corner radius for checkboxes, full circle for radios.
- Unchecked: `#FFFFFF` fill with 1.5px solid `#545454` border.
- Checked: `#000000` fill with a crisp white interior checkmark or concentric dot. Focus yields a 2px `#000000` boundary ring.
