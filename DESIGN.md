# DESIGN.md — Giant Anugerah

Company profile for an IT procurement supplier (Apple, NEC, Toshiba, Belden,
MikroTik + Managed Services) selling to corporate and government buyers.
Feeling: bright, orderly, trustworthy, technical without being cold.
Every page follows these tokens; pages use token names, never raw values.

## Color

Light theme is the default. No black surfaces in light mode. Dark mode is true black with neutral grays (no blue tint).

| Token | Light | Dark | Role |
|---|---|---|---|
| `bg` | `#FFFFFF` | `#000000` | Page background |
| `bg-soft` | `#EEF2F7` | `#0F0F0F` | Alternate sections, inputs |
| `bg-warm` | `#FFF4EC` | `#0B0B0B` | One highlighted section per page (Managed Services, CTA) |
| `ink` | `#1F3A68` | `#FFFFFF` | Headings, logo, nav |
| `text` | `#2B3A52` | `#D6D6D6` | Body text |
| `muted` | `#5B6B82` | `#9C9C9C` | Secondary text, captions (≥4.5:1 on `bg` and `bg-soft`) |
| `line` | `#D5DDE8` | `#2A2A2A` | Borders, dividers |
| `accent` | `#F26B1D` | `#FF8A47` | Decoration only: logo bar, underlines, active markers. Never text on white. |
| `action` | `#C94F0C` | `#FF8A47` | Primary buttons (white text in light; `#000000` text in dark) |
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

- Radius: 4px (images, panels), 6px (buttons, inputs). Pill (999px) only for the navbar and the buttons inside it.
- Shadow, only for floating things (dropdowns, the RFQ sheet):
  `0 1px 2px rgba(31,58,104,.08), 0 12px 32px rgba(31,58,104,.10)`.
- Elsewhere structure comes from `line` dividers and `bg-soft` bands, not cards. Glass blur is used only on the navbar.

## Components

- **Button primary**: `action` bg, white text, 48px high, 600 weight. Hover
  `action-hover`. Focus: 2px `action` outline, 2px offset. Disabled: 40% opacity.
- **Button secondary**: 1px `ink` border, `ink` text, transparent bg.
- **Link (quiet)**: `ink` text with 2px `accent` underline offset 2px.
- **Input**: 48px, `bg` fill, 1px `line` border, focus border `ink`; label above.
- **Header**: floating glass pill, fixed 20px from the top, max 1208px wide, 68px high.
  Background `rgba(255,255,255,.62)` (dark: `rgba(0,0,0,.55)`) with `backdrop-filter: blur(18px) saturate(160%)`,
  1px edge `rgba(31,58,104,.12)`, shadow `0 8px 32px rgba(31,58,104,.14)`. Logo left, nav, ID/EN + theme toggle + pill primary button right.
  After 40px of scroll it shrinks: 10px from top, max 1000px, 56px high, wordmark collapses to the G mark. Transition .35s ease.
  Under 1080px: nav and toggles move into a menu button that opens a glass dropdown panel.
- **Brand index row**: brand name (h3 Display) | product lines | actions; rows
  separated by `line`, list topped by a 2px `ink` rule.
- **RFQ sheet ("Daftar kebutuhan")**: white panel with the floating shadow;
  rows with quantity stepper and remove; summary + primary button at the bottom.
- **Footer**: `bg-soft`, contact, nav, legal line (NIB).

## Imagery and icons

- Photography leads: real people, installations, racks, cabling, offices.
  Home hero: full-bleed photo carousel, 4 slides, 760px high (640 on mobile). Text sits on the photo, left,
  white, over a neutral black left-to-right scrim (`rgba(0,0,0,.55)` → transparent at 72%). White button with `ink` text.
  Controls bottom-center in a dark glass pill: prev, dots, next, pause. Auto-advance 7s, crossfade .7s; no autoplay with reduced motion.
- Product photos on plain light backgrounds, 4:3, cut out where possible.
- Brand logos as official SVGs in `muted` gray, full color on hover.
- Icons: Lucide, 1.75px stroke, `ink` color. No emoji.

## Motion

- One orchestrated moment per page (home: hero slide crossfade with a slow 1.05 → 1 scale).
- Brand cards panel (5 cards) overlaps the hero bottom by 64px; each card links to its product tab.
- Hover on every interactive element, 200–350ms ease: primary buttons lift 2px and darken; outline buttons fill with `ink`;
  quiet links redraw their accent underline left to right; nav links grow an accent underline; brand cards get `bg-soft`,
  an accent top bar that wipes in, and a chevron that moves 5px; photos zoom 1.04 inside their frame; service rows indent with
  an accent bar; client logos and process steps lift. Inputs get an `ink` border and soft orange ring on focus. Press: scale .97.
- Sections and headings fade up 28px once as they enter the viewport (scroll-driven, no JS).
- Respond to actions (RFQ row added, menu open). No fade-up on every section.
- `prefers-reduced-motion`: all of the above off.
