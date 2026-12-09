# DESIGN.md — Giant Anugerah

Company profile for an IT procurement supplier (Apple, NEC, Toshiba, Belden,
MikroTik + Managed Services) selling to corporate and government buyers.
Feeling: bright, orderly, trustworthy, technical without being cold.
Every page follows these tokens; pages use token names, never raw values.

## Color

Light theme is the default. No black surfaces in light mode.

| Token | Light | Dark | Role |
|---|---|---|---|
| `bg` | `#FFFFFF` | `#0F1C30` | Page background |
| `bg-soft` | `#EEF2F7` | `#16263F` | Alternate sections, hero ground, inputs |
| `bg-warm` | `#FFF4EC` | `#2A2220` | One highlighted section per page (Managed Services, CTA) |
| `ink` | `#1F3A68` | `#F2F5FA` | Headings, logo, nav |
| `text` | `#2B3A52` | `#D5DDE8` | Body text |
| `muted` | `#5B6B82` | `#9AA8BC` | Secondary text, captions (≥4.5:1 on `bg` and `bg-soft`) |
| `line` | `#D5DDE8` | `#2A3B57` | Borders, dividers |
| `accent` | `#F26B1D` | `#FF8A47` | Decoration only: logo bar, underlines, active markers. Never text on white. |
| `action` | `#C94F0C` | `#FF8A47` | Primary buttons (white text in light; `#0F1C30` text in dark) |
| `action-hover` | `#A8410A` | `#FFA36E` | Primary button hover |
| `success` | `#1E7A4C` | `#4CC38A` | Form success |
| `error` | `#B42318` | `#F97066` | Form errors |

One primary (`action`), one accent (`accent`). No gradients, no glass.

## Typography

- **Red Hat Display** (600/700/800): headings, brand names, large numbers.
- **Red Hat Text** (400/500/600): body, UI, buttons.

| Step | Size / line height | Use |
|---|---|---|
| display | 64 / 1.04, 800, -0.025em | Home hero only (40 on mobile) |
| h1 | 48 / 1.1, 800, -0.02em | Page titles (34 on mobile) |
| h2 | 40 / 1.12, 800, -0.02em | Section titles (30 on mobile) |
| h3 | 22 / 1.3, 700 | Item titles |
| lead | 19 / 1.6, 400 | Intro paragraphs |
| body | 16 / 1.6, 400 | Default; lines max 72ch |
| small | 14 / 1.5, 400 | Captions, meta |

Rules: sentence case everywhere. No all-caps labels, no eyebrow above every
heading, no monospace, no single highlighted word in a headline, no `→` in
button text. Numbers use tabular figures.

## Spacing and layout

- 8px scale: 4, 8, 12, 16, 24, 32, 48, 64, 96.
- Content width 1240px, side padding 32px (20px mobile).
- Section spacing 96px desktop, 64px mobile.
- Content is left-aligned. Centered text only for short one-liners.

## Shape and depth

- Radius: 4px (images, panels), 6px (buttons, inputs). Nothing pill-shaped.
- Shadow, only for floating things (dropdowns, the RFQ sheet):
  `0 1px 2px rgba(31,58,104,.08), 0 12px 32px rgba(31,58,104,.10)`.
- Elsewhere structure comes from `line` dividers and `bg-soft` bands, not cards.

## Components

- **Button primary**: `action` bg, white text, 48px high, 600 weight. Hover
  `action-hover`. Focus: 2px `action` outline, 2px offset. Disabled: 40% opacity.
- **Button secondary**: 1px `ink` border, `ink` text, transparent bg.
- **Link (quiet)**: `ink` text with 2px `accent` underline offset 2px.
- **Input**: 48px, `bg` fill, 1px `line` border, focus border `ink`; label above.
- **Header**: logo left, nav center-left, ID/EN + theme toggle + primary button right.
  Transparent over the hero image, white with `line` bottom border after scroll.
- **Brand index row**: brand name (h3 Display) | product lines | actions; rows
  separated by `line`, list topped by a 2px `ink` rule.
- **RFQ sheet ("Daftar kebutuhan")**: white panel with the floating shadow;
  rows with quantity stepper and remove; summary + primary button at the bottom.
- **Footer**: `bg-soft`, contact, nav, legal line (NIB).

## Imagery and icons

- Photography leads: real people, installations, racks, cabling, offices.
  Full-bleed hero photo with a solid `bg`-colored text panel, never a gradient overlay.
- Product photos on plain light backgrounds, 4:3, cut out where possible.
- Brand logos as official SVGs in `muted` gray, full color on hover.
- Icons: Lucide, 1.75px stroke, `ink` color. No emoji.

## Motion

- One orchestrated moment per page (home: hero image slow scale 1.06 → 1 on load).
- Logo strip may scroll slowly; pauses on hover.
- Respond to actions (RFQ row added, menu open). No fade-up on every section.
- `prefers-reduced-motion`: all of the above off.
