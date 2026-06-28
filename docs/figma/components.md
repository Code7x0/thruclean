# Reusable Components — Thru Clean CT

Maps Figma patterns to codebase components. House Washing page should **extend** homepage components where nodes match.

---

## Layout shell

### TopBar (`src/components/layout/TopBar.tsx`)

| Property | Value |
|---|---|
| Figma ref | `79:11`, `79:182`, `79:17` |
| Height | 68px |
| BG | `#0c2d6a` |
| Typography | Georgia 25px, `#f5f5f5` |

**Variants:** None  
**States:** Default only

---

### SiteHeader (`src/components/layout/SiteHeader.tsx`)

| Property | Value |
|---|---|
| Figma ref | `180:497`, `79:170`–`79:174` |
| Height | 68px nav + logo |
| Logo | 196×110 color PNG |
| Links | Georgia 27px |

**Variants:**

- `activeLink` — current page highlight (House Washing when on `/house-washing`)

**States:** Default, active link, mobile menu (TBD — not in Figma)

---

### SiteFooter (`src/components/layout/SiteFooter.tsx`)

| Property | Value |
|---|---|
| Figma ref | `79:84`, `79:152`–`79:157`, `184:34` |
| Logo | White PNG 346×195 |
| Columns | About blurb, Quick Links, Phone, Email |

---

## UI primitives

### Button (`src/components/ui/Button.tsx`)

| Variant | Figma size | Tailwind mapping |
|---|---|---|
| `primary-sm` | 340×56 | Service card CTAs |
| `primary-md` | 352×68 | Hero quote button |
| `primary-lg` | 531×103 | Section CTAs |
| `inverse` | 352×68 off-white | Hero on dark bg |
| `light` | 779×103 | Final CTA |

**Typography:** Archivo Black, leading 1.4  
**Radius:** 12px (`rounded-xl` in code — verify 12px match)  
**Colors:** Navy bg + white text, or inverse  
**Shadow:** Hover shadow-lg  
**Transitions:** 200ms

---

### Container (`src/components/ui/Container.tsx`)

| Property | Value |
|---|---|
| Max width | 1920px |
| Padding | `px-4 sm:px-6 md:px-10 lg:px-[95px]` |

---

### SectionHeading (`src/components/ui/SectionHeading.tsx`)

| Property | Value |
|---|---|
| Font | Archivo Black |
| Size | 50px desktop (`lg:text-[50px]`) |
| Line height | 1.39 |
| Color | Navy |
| Max width | 1596px (when centered) |

**Variants:**

- `align: left | center`
- `size: default | large`

---

## Section components (homepage → house washing)

| Component | Reuse on HW page | Modifications needed |
|---|---|---|
| `HeroSection` | **New variant** | Left-aligned, different H1/subcopy, dual CTA |
| `TrustBadgesSection` | **New variant** | 5 different labels + icons |
| `IntroSection` | **Reuse pattern** | New copy + image |
| `ServiceAreaSection` | **Reuse as-is** | Same layout |
| `WhyChooseUsSection` | **New layout** | Text + 2 images (not card grid) |
| `ServicesSection` | **Pattern for siding** | 3 cards, different content |
| `TestimonialsSection` | **Reuse pattern** | New heading + quotes |
| `TrustContactBar` | **Reuse as-is** | — |
| `FinalCTASection` | **Reuse with copy** | Updated headline |
| `HowItWorksSection` | **Do not reuse** | HW uses 5-card grid, not path diagram |

---

## New components required for House Washing

### `HouseWashingHero`

- Left-aligned hero (distinct from centered homepage hero)
- Dual CTA: quote button + phone link
- Service-specific background image

### `ProcessStepGrid`

- 5 cards in 3+2 grid
- Red tint card bg
- Step badge (124×134) with number
- Title + body

### `FAQAccordion`

- 1758px max width centered
- Expand/collapse rows
- Chevron icon right-aligned
- First item open by default

### `WhyChooseSplit`

- Text column (751px) + two portrait images
- Blurred background section

### `SidingTypesSection`

- Clone of `ServicesSection` structure
- 3 cards: Vinyl, Wood, Stucco
- Section CTA at bottom

---

## Process step badge

| Property | Value |
|---|---|
| Size | 124×134px (Figma vector frame) |
| Number font | Archivo Black 32px white |
| Background | Navy or red accent — Figma uses vector frames; homepage markers use `#c42613` 64×64 radius 20px |

**Note:** House Washing process badges (124×134) differ from homepage How It Works markers (64×64). Use Figma dimensions for this page.

---

## Testimonial card

| Property | Value |
|---|---|
| Quote width | ~694–671px |
| Quote font | Georgia 24px, line-height 1.4 |
| Attribution | Georgia 24px |
| Decor | Quote bracket vectors, horizontal rules |

---

## FAQ row

| Property | Value |
|---|---|
| Width | 1758px |
| Collapsed height | 219–241px |
| Expanded height | 269px (first item) |
| Question font | ~36px Georgia |
| Answer font | ~24px Georgia, x≈190 |
| Chevron | 20.78×23.39, right inset |
| Radius | Rounded rectangle (match 10–12px) |
| BG | Off-white / cream |

**States:** collapsed, expanded, hover

---

## Trust badge (HW variant)

| Property | Value |
|---|---|
| Icon size | 242–395px (large illustrations) |
| Label | Georgia 35px |
| Layout | Icon stacked above label, 5-column |
| Section bg | Full-width rectangle 901px tall |

---

## Component dependency graph

```
layout.tsx
├── TopBar
├── SiteHeader
├── HouseWashingHero (new)
├── TrustBadgesSection (variant)
├── IntroSection (variant)
├── ProcessStepGrid (new)
├── WhyChooseSplit (new)
├── ServiceAreaSection
├── SidingTypesSection (new)
├── FAQAccordion (new)
├── TrustContactBar
├── TestimonialsSection (variant)
├── FinalCTASection (variant)
└── SiteFooter
```
