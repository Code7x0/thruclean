# Design System — Thru Clean CT

Source: Figma file `9Jx7s14lUJcQEGwlmN4gih`, validated against implemented homepage (`src/app/globals.css`).

---

## Color palette

| Token | Hex / value | Usage |
|---|---|---|
| Navy (primary) | `#0c2d6a` | Headings, primary buttons, nav accents, footer |
| Pink accent | `#ff99b7` | Trust badge icon tile backgrounds |
| Cream | `#fef4f4` | Hero text, light section backgrounds |
| Off-white | `#f5f5f5` | Secondary buttons, top bar text, FAQ surfaces |
| Red accent | `#c42613` | Process step markers, emphasis |
| Red tint | `rgba(196, 38, 19, 0.07)` | Service cards, process card backgrounds |
| Pink tint | `rgba(255, 153, 183, 0.14)` | Why Choose Us icon boxes |
| Body grey | `#505050` | Process step labels (homepage) |
| Black overlay | `rgba(0, 0, 0, 0.5)` | Hero image scrim |
| White | `#ffffff` | Cards, nav bar, page base |
| Text black | `#000000` | Body copy on light backgrounds |
| Top bar text | `#f5f5f5` | Phone, address on navy bar |

CSS variables (already in project):

```css
--color-navy: #0c2d6a;
--color-pink: #ff99b7;
--color-cream: #fef4f4;
--color-off-white: #f5f5f5;
--color-red-tint: rgba(196, 38, 19, 0.07);
--color-pink-tint: rgba(255, 153, 183, 0.14);
--color-red-accent: #c42613;
```

---

## Typography

### Font families

| Role | Family | CSS |
|---|---|---|
| Display / headings | Archivo Black | `font-display` → `--font-archivo` |
| Body | Georgia | `font-body` |

### Type scale (desktop 1920px reference)

| Element | Font | Size | Line height | Weight | Color |
|---|---|---|---|---|---|
| Hero H1 | Archivo Black | ~75px (clamp on web) | 1.211 | Regular | `#fef4f4` |
| Section H2 | Archivo Black | 50px | 1.39 | Regular | `#0c2d6a` |
| Section H2 (centered) | Archivo Black | 50px | 1.39 | Regular | `#0c2d6a` |
| Card / feature title | Archivo Black | 40px | 1.23–1.39 | Regular | `#0c2d6a` |
| Intro subheading | Archivo Black | 50px | 1.39 | Regular | `#0c2d6a` |
| Body large | Georgia | 35px | 1.4 | Regular | `#000000` |
| Body medium | Georgia | 24px | 1.4 | Regular | `#000000` |
| Body bold callout | Georgia | 35px | 1.4 | Bold | `#000000` |
| Top bar | Georgia | 25px | normal | Regular | `#f5f5f5` |
| Nav links | Georgia | 27px | normal | Regular | `#000000` |
| Trust badge label | Georgia | 35px | normal | Regular | `#000000` |
| Button (sm/md) | Archivo Black | 32px | 1.4 | Regular | white / navy |
| Button (lg section) | Archivo Black | 40px | 1.4 | Regular | white |
| Final CTA headline | Archivo Black | 55px | 1.4 | Regular | white |
| FAQ question | Georgia | ~36px | — | Regular | `#000000` |
| FAQ answer | Georgia | ~24px | — | Regular | `#000000` |
| Testimonial quote | Georgia | 24px | 1.4 | Regular | `#000000` |
| Attribution | Georgia | 24px | normal | Regular | `#000000` |
| Process step number | Archivo Black | 32px | 1.39 | Regular | white |

Use `clamp()` for fluid scaling on web; anchor to Figma px at `lg` (1920px).

---

## Spacing scale

Derived from repeated Figma measurements:

| Token | Value | Usage |
|---|---|---|
| Page gutter | 63–95px | Section horizontal padding at 1920 |
| Section content max | 1596px | Centered headings |
| Narrow text max | 877–947px | Intro columns |
| Card gap (3-col) | ~36px between 554px cards | Services, siding |
| Icon box inset | 23px from card edge | Why Choose Us |
| Label gap (process) | 48px | Marker to label |
| Section vertical rhythm | 80–160px between major blocks | Varies by section |

Common horizontal anchors at 1920:

- Left content: `63px`, `77px`, `87px`, `95px`, `103px`
- Centered blocks: `960px` (50%)
- Right image columns: `1116px`, `1297px`

---

## Container widths

| Container | Width | Notes |
|---|---|---|
| Artboard | 1920px | Design reference frame |
| Max content | 1920px | Full bleed sections |
| Heading block | 1596px | Most H2 elements |
| Hero title | 1001–1799px | Service pages ~1001px |
| Hero subtitle | 778px | House washing |
| Intro text | 947px | Problem section |
| Process card | 562.527px | Soft-wash steps |
| Service/siding card | 554px | Image + body |
| FAQ item | 1758px | Accordion rows |
| Primary button (hero) | 352px | GET A FREE QUOTE |
| Secondary hero link | 452px | Call Now row |
| Section CTA button | 531px (530.795) | Process, FAQ |
| Final CTA button | 779px | Pre-footer |

---

## Breakpoints (implementation)

Figma provides **desktop 1920px only**. Responsive behavior must be inferred:

| Breakpoint | Target |
|---|---|
| `< 640px` | Mobile — single column, stacked CTAs |
| `640–1024px` | Tablet — 2-column where applicable |
| `1024–1536px` | Laptop — scaled typography, reduced gutters |
| `1536–1920px` | Desktop — approach Figma px values |
| `> 1920px` | Ultra-wide — max-width container, centered |

Never shrink desktop layouts proportionally; re-stack with intentional hierarchy.

---

## Shadows

| Name | Value | Usage |
|---|---|---|
| Card | `0 4px 30px rgba(23, 98, 154, 0.1)` | White feature cards |
| Card elevated | Multi-layer (see globals.css) | Emphasis cards |
| Hero text | `0 4px 4px rgba(0, 0, 0, 0.25)` | Hero headlines |
| Marker | `0 4px 12px rgba(196, 38, 19, 0.25)` | Process badges |

---

## Border radius

| Element | Radius |
|---|---|
| Primary button | 12px |
| Feature card | 10px |
| Icon tile (trust) | 14–15px |
| Process marker | 20px |
| Pink trust squares | 15px |

---

## Icon sizing

| Context | Size |
|---|---|
| Top bar phone icon | 20×20 in 35×34 ellipse |
| Trust badge icons | 78–395px (varies by badge) |
| Why Choose icon box | 101×90 pink tile, 59–70px icon |
| Process step badge | 124×134 vector frame |
| Footer / trust bar icons | 40×40 frame in 70×68 ellipse |

---

## Button system

| Variant | Size (W×H) | BG | Text | Radius |
|---|---|---|---|---|
| Hero primary | 352×68 | `#f5f5f5` | `#0c2d6a`, 32px Archivo | 12px |
| Hero secondary (call) | 452×68 | transparent / text link | white, 35px Georgia | — |
| Section primary | 531×103 | `#0c2d6a` | white, 40px Archivo | 12px |
| Final CTA | 779×103 | `#f5f5f5` | `#0c2d6a`, ~34px Archivo | 12px |
| Service card CTA | 340×56 | `#0c2d6a` | white, 24px Archivo | 12px |

### States (implementation)

- **Hover:** `brightness-110`, subtle shadow (matches existing `Button.tsx`)
- **Active:** `scale-[0.98]`
- **Focus:** 2px navy outline, 2px offset

---

## Input styles

Not used on House Washing page. Contact page uses form fields (~51px label height, rounded inputs) — defer to contact page docs.

---

## Cards

### White feature card (Why Choose Us pattern)

- 848×302px
- Background: white
- Radius: 10px
- Shadow: card
- Icon tile: 101×90, `rgba(255,153,183,0.14)`, radius 14px, inset 23px
- Title: Archivo Black 40px navy
- Body: Georgia 24px, 657px max width

### Red-tint service card

- 554×737px total (382px image + body)
- Background: `rgba(196,38,19,0.07)`
- Image: 554×382, object-cover
- Title: Archivo Black 40px
- Body: Georgia 24px, ~479px width

### Process step card

- 562.527×578px
- Background: red tint
- Step badge: 124×134, top-left area
- Title: Archivo Black ~40px
- Body: Georgia 24px, ~506px width

---

## FAQ accordion

- Row width: 1758px
- Collapsed height: 219px (some 241px)
- Expanded first item: 269px
- Question padding-left: ~138px
- Chevron: 20.78×23.39, right ~1781px
- Surface: light rounded rectangle (`Rectangle 34624180`)

---

## Animations & transitions

No motion data extracted for House Washing frame. Default implementation:

- Button hover: 200ms ease
- FAQ accordion: height + opacity 250ms ease
- Smooth scroll: enabled globally (`html { scroll-behavior: smooth }`)

When MCP available, call `get_motion_context` on `79:2` and update this section.

---

## Hover states

Documented in Figma as static. Implement:

- Buttons: brightness + shadow (see Button system)
- Nav links: underline or opacity 0.8
- FAQ rows: cursor pointer, subtle bg shift
- Cards: optional 2px translate-y (not in Figma — use sparingly)
