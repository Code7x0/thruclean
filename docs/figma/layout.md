# Layout System — Thru Clean CT

---

## Page width

| Property | Value |
|---|---|
| Design artboard | 1920px |
| Implementation max | `max-w-[1920px] mx-auto` |
| Full bleed sections | `w-full` with inner container |
| Ultra-wide | Center 1920 content; optional side margins |

---

## Container hierarchy

```
<body>
  <section>                    ← full bleed bg/image
    <div max-w-[1920px]>       ← page cap
      <div px-[95px]>          ← gutter (lg)
        <content max-w-[1596]> ← heading constraint
```

### Gutter scale

| Viewport | Horizontal padding |
|---|---|
| Mobile | 16px (`px-4`) |
| sm | 24px |
| md | 40px |
| lg (1920) | 95px |
| Content left (intro) | 63px (homepage pattern) |

---

## Grid patterns

### 5-column trust badges (desktop)

- Equal visual weight across ~384px columns
- Icons vary in size (242–395px) — center within column
- Labels align below icons at y=1333

### 3-column service/siding cards

- Card width: 554px
- Gap: 1920 - (89 + 554×3 + gaps) ≈ 36px between cards
- Positions: x=89, 679, 1269

### 3+2 process step grid

**Row 1 (y=3042):** 3 cards at x≈52, 686, 1316  
**Row 2 (y=3666):** 2 cards at x≈311, 950 — centered as pair

Card size: 562.527 × 578px

### 2-column intro

- Text: 947px max, left x=100
- Image: 720px, right x=1116
- Gap: ~69px implicit

### Why choose split

- Text: 751px at x=114
- Images: 426 + 432px at x=996, 1422
- Background: full bleed 1075px tall

### 3-column testimonials

- Quote widths: ~694px each
- Positions: x=114, 957, 1809 (4th partially visible — implement as 3-col or slider)

---

## Section heights (desktop)

| Section | Height (px) |
|---|---|
| Top bar | 68 |
| Nav | 68 |
| Hero | 876 |
| Trust badges | 901 |
| Intro block | 1186 |
| Process | ~1610 (2800→4410) |
| Why choose | 1075 |
| Service area | 1033 |
| Siding types | ~975 (6755→7730) |
| FAQ | ~1907 (8031→9938) |
| Trust bar | 147 |
| Testimonials | ~721 |
| Final CTA | 790 |
| Footer | ~869+ |

**Total page:** 14458px

---

## Responsive behavior

### Mobile (< 640px)

- Single column throughout
- Hero: full width image, stacked CTAs, H1 clamp 2rem+
- Trust badges: 2×2 + 1 or horizontal scroll
- Process cards: vertical stack 01→05
- Intro: image above or below text
- Why choose: text then stacked images
- Siding: stacked cards
- FAQ: full width minus 32px gutter
- Testimonials: single column carousel

### Tablet (640–1024px)

- 2-column grids where possible
- Process: 2×2 + 1
- Trust badges: 3 + 2 or scroll
- Maintain readable line lengths (max ~65ch body)

### Laptop (1024–1536px)

- Scale gutters: 40–63px
- Typography clamp approaching desktop
- 3-column cards with reduced gap

### Desktop (1536–1920px)

- Match Figma px values at `lg`/`xl`
- Absolute positioning only where needed (trust badges) — prefer flex/grid

### Ultra-wide (> 1920px)

- `max-w-[1920px] mx-auto` on all sections
- Background images/images can extend full bleed
- Do not stretch content beyond 1920

---

## Z-index stack

| Layer | z-index | Elements |
|---|---|---|
| Base content | 0 | Text, cards |
| Images | 1 | Hero, intro photos |
| Overlays | 2 | Hero scrim, map overlay card |
| Nav | 50 | Sticky header (if implemented) |
| Mobile menu | 100 | Drawer |

---

## Sticky / fixed elements

Not specified in Figma. Recommended:

- Optional sticky nav after scroll past hero
- Do not sticky CTAs unless user requests

---

## Mobile stacking order (House Washing)

1. TopBar  
2. SiteHeader  
3. Hero (H1 → subtitle → quote btn → call link)  
4. Trust badges  
5. Intro text → intro image  
6. Process heading → steps 1–5 → CTA  
7. Why choose heading → body → image 1 → image 2  
8. Service area  
9. Siding cards × 3 → CTA  
10. FAQ  
11. Trust contact bar  
12. Testimonials  
13. Final CTA  
14. Footer  

---

## Alignment rules

- Section H2s: left-aligned except centered variants (`79:219`, `79:31`, service area heading)
- Body text: left-aligned, ragged right
- CTAs: centered in section when button node is centered (`84:266`, `109:50`)
- Hero: **left-aligned** (x=87) — differs from homepage center

---

## Spacing between sections

Derived from Y-position deltas:

| Transition | Gap |
|---|---|
| Hero → Trust | 137px (hero ends 1013, trust starts 1013) |
| Trust → Intro | Overlap/layer — intro container starts 1497 |
| Intro → Process | ~117px (2683→2800) |
| Process → Why choose | ~113px (4410→4523) |
| Why choose → Service area | ~25px (5598-5598) |
| Service area → Siding | ~124px |
| Siding → FAQ | ~301px |
| FAQ → Trust bar | ~143px |
| Trust bar → Testimonials | ~74px |
| Testimonials → Final CTA | ~89px |

Use `py-14 md:py-16 lg:py-20` as baseline; tune per section against screenshots.
