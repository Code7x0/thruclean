# Contact Page — Design Context

**Route:** `/contact`  
**Figma frame:** `169:236` — "Contact page"  
**File key:** `H1cRKKnPxWP9sIyhQnKBQA`  
**Frame size:** 1920 × 5111  
**Extracted:** 2026-06-28 via Figma MCP `get_design_context`

---

## Page structure

| Order | Section | Figma nodes | Notes |
|---|---|---|---|
| 1 | Top bar | `169:245`–`169:251` | Shared site chrome |
| 2 | Header nav | `169:404`–`169:408` | "Contact us" bold/active |
| 3 | Hero | `169:262`, `169:263` | Photo at 40% opacity, centered title |
| 4 | Intro | `169:415`, `169:456` | Two paragraphs + chevron marker |
| 5 | Quote form | `169:417`, `169:447`, `169:425`–`169:446` | Blue-tint card, 2×2 fields |
| 6 | Map + contact | `170:487`, `170:489`, `169:462`–`157:62` | Google Map + cream contact card |
| 7 | Footer | `169:318`–`169:399` | Shared site footer |

---

## Typography & color

| Element | Font | Size | Color |
|---|---|---|---|
| Hero H1 | Archivo Black | 150px | `#fef4f4` (cream) |
| Intro body | Georgia | 35px | `#000000` |
| Form heading | Archivo Black | 48px | `#000000` |
| Field placeholders | Georgia | 24px | `#3c3c3c` |
| Submit / map CTA | Archivo Black | 32px | `#f5f5f5` on `#0c2d6a` |
| Contact info | Georgia Bold | 40px | `#0c2d6a` |

---

## Content

### Hero (`169:263`)

**Contact us** — centered, no subtitle or hero CTAs.

### Intro (`169:415`)

1. Have questions or ready to schedule your service? We're here to help. Whether you need house washing, window cleaning, solar panel cleaning, or exterior maintenance, Thru Clean CT makes the process simple, professional, and stress-free.
2. Reach out today for a free quote

### Form (`169:447`)

**Heading:** To learn more about our services across Connecticut

| Field | Placeholder |
|---|---|
| First Name | First Name |
| Last Name | Last Name |
| Email | Email |
| Phone Number | Phone Number |

**Submit:** GET A FREE QUOTE (405×87px, `#0c2d6a`, radius 12px)

**Form card fill:** `rgba(23, 98, 154, 0.1)` — radius 60px (`Rectangle 170`)

**Inputs:** white, 750×94px, radius 11px

### Map + contact (`170:487`, `170:489`)

- Full-width map centered on **68 Englewood Ave, Waterbury, CT 06705**
- Contact card: `#fef4f4`, 1007×735px, radius 60px, right-aligned on desktop
- Phone: 860-707-7016
- Address: 68 englewood av waterbury ct 06705
- Email: email@gmail.com
- CTA: GET A FREE QUOTE → scrolls to `#quote-form`

Icons: navy circle + phone / location / email (exported from Figma)

---

## Asset inventory

| Asset | Path |
|---|---|
| Hero photo | `public/images/contact/hero.jpg` |
| Map reference (static) | `public/images/contact/map-static.jpg` |
| Form card SVG | `public/images/contact/form-card-bg.png` |
| Contact card SVG | `public/images/contact/contact-card-bg.png` |
| Intro chevron | `public/images/contact/intro-chevron.png` |
| Contact icons | `public/images/contact/icon-*.png` |

Reference: `docs/reference/contact/` — use live `/contact` + Figma screenshot from extraction.

---

## Implementation

- Page: `src/app/contact/page.tsx`
- Config: `src/lib/constants/contact-page.ts`
- Map embed: `SITE.mapEmbedSrc` in `src/lib/constants/site.ts`
- Components: `src/components/sections/contact/*`
- CTA routing: `CONTACT_PATH` → `/contact`
