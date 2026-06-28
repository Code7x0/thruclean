# House Washing Page — Build Plan

**Status:** Implemented at `/house-washing` — pending Figma asset swap when MCP file access works  
**Route:** `/house-washing`  
**Figma:** `79:2` @ `9Jx7s14lUJcQEGwlmN4gih`

---

## Prerequisites checklist

- [x] Full metadata extracted to `docs/figma/raw/house-washing-79-2-metadata.xml`
- [x] Design system documented
- [x] Section specs documented
- [x] Component inventory documented
- [x] Asset inventory documented
- [x] Layout system documented
- [ ] Visual screenshots captured (blocked: Figma MCP rate limit)
- [ ] New image assets downloaded from Figma
- [ ] User approval to begin Phase 5 implementation

---

## Build order

Build **one section at a time**. Do not proceed until visual checkpoint passes.

| Step | Section | Component | Depends on | Checkpoint |
|---|---|---|---|---|
| 0 | Scaffold | `src/app/house-washing/page.tsx`, assets.ts | — | Route loads, layout shell |
| 1 | Shell | TopBar + SiteHeader + Footer | Existing layout | Nav links correct, logo visible |
| 2 | Hero | `HouseWashingHero` | HW hero asset | Compare `01-hero.png` |
| 3 | Trust badges | `HouseWashingTrustBadges` | 5 icon assets | Compare `02-trust-badges.png` |
| 4 | Intro | `HouseWashingIntro` | Intro image | Compare `03-intro.png` |
| 5 | Process | `ProcessStepGrid` | — | Compare `04-process.png` |
| 6 | Why choose | `WhyChooseSplit` | 2 images + bg | Compare `05-why-choose.png` |
| 7 | Service area | Reuse `ServiceAreaSection` | Map asset | Compare `06-service-area.png` |
| 8 | Siding types | `SidingTypesSection` | 3 siding images | Compare `07-siding-types.png` |
| 9 | FAQ | `FAQAccordion` | Chevron SVG | Compare `08-faq.png` |
| 10 | Trust bar | Reuse `TrustContactBar` | — | Compare `09-trust-bar.png` |
| 11 | Testimonials | Variant of `TestimonialsSection` | — | Compare `10-testimonials.png` |
| 12 | Final CTA | Variant of `FinalCTASection` | — | Compare `11-final-cta.png` |
| 13 | Footer | Reuse `SiteFooter` | — | Compare `12-footer.png` |

---

## Component dependency graph

```mermaid
flowchart TD
  page[house-washing/page.tsx]
  page --> TopBar
  page --> SiteHeader
  page --> HWHero[HouseWashingHero]
  page --> HWTrust[HouseWashingTrustBadges]
  page --> HWIntro[HouseWashingIntro]
  page --> Process[ProcessStepGrid]
  page --> WhyChoose[WhyChooseSplit]
  page --> ServiceArea[ServiceAreaSection]
  page --> Siding[SidingTypesSection]
  page --> FAQ[FAQAccordion]
  page --> TrustBar[TrustContactBar]
  page --> Testimonials[TestimonialsSection]
  page --> FinalCTA[FinalCTASection]
  page --> Footer[SiteFooter]

  Button --> HWHero
  Button --> Process
  Button --> Siding
  Button --> FinalCTA
  SectionHeading --> HWTrust
  SectionHeading --> Process
  SectionHeading --> Siding
  SectionHeading --> FAQ
  SectionHeading --> Testimonials
  assets[lib/assets.ts] --> HWHero
  assets --> HWIntro
  assets --> WhyChoose
  assets --> Siding
```

---

## Responsive strategy

1. **Desktop-first spec** — all px values from Figma at `lg` (1920px)
2. **Fluid typography** — `clamp()` anchored to Figma sizes
3. **Grid collapse** — 5→3→2→1 columns per section rules in `layout.md`
4. **No proportional scaling** — re-layout at each breakpoint
5. **Touch targets** — minimum 44px for CTAs on mobile

---

## Reusable vs new

| Reuse directly | Adapt | Build new |
|---|---|---|
| TopBar | SiteHeader (active state) | HouseWashingHero |
| SiteFooter | TrustBadgesSection | ProcessStepGrid |
| ServiceAreaSection | IntroSection | WhyChooseSplit |
| TrustContactBar | TestimonialsSection | SidingTypesSection |
| FinalCTASection | — | FAQAccordion |
| Button, Container, SectionHeading | — | — |

---

## Implementation risks

| Risk | Mitigation |
|---|---|
| Figma MCP unavailable | All specs in `/docs/figma/`; screenshots pending |
| Missing hero/siding assets | Block sections 2, 8 until assets downloaded |
| Trust badge icon size variance | Use flex columns; center icons individually |
| Process badge 124×134 vs homepage 64×64 | Separate component; don't reuse HowItWorks markers |
| FAQ accordion not in Figma expanded states | Implement all collapsed except first; match heights |
| No mobile Figma frames | Follow `layout.md` mobile stacking; user review required |
| Page length 14458px — perf | Lazy-load below-fold images; Next.js Image |
| 4th testimonial partially off-screen | Use 3-col grid or embla carousel matching visible 3 |
| Nav bar missing white rect in metadata | Match homepage SiteHeader exactly |

---

## Visual checkpoints

After each section:

1. Side-by-side with reference screenshot (when available)
2. Verify typography: font, size, weight, line-height, color
3. Verify spacing: padding, margin, gap vs Figma Y/X
4. Verify at 1920, 1440, 1024, 768, 375 widths
5. Fix before continuing

---

## Self-review passes (Phase 6)

Run after full page complete:

1. **Typography pass** — every text element vs `design-system.md`
2. **Spacing pass** — section gaps vs `layout.md`
3. **Color pass** — no hardcoded hex outside tokens
4. **Responsive pass** — all breakpoints
5. **A11y pass** — headings hierarchy, alt text, focus states, accordion ARIA
6. **Performance pass** — Image sizes, lazy loading, CLS
7. **Cross-page pass** — header/footer consistent with homepage

Repeat until no obvious visual differences.

---

## Expected outcome

- `/house-washing` route with 14 sections matching Figma `79:2`
- Pixel-accurate at 1920px desktop
- Polished responsive layouts mobile through ultra-wide
- All assets local in `public/images/`
- Zero dependency on Figma MCP for future edits
- Lighthouse: no CLS from images; semantic HTML; accessible FAQ

---

## Next actions

1. **When MCP available:** Run screenshot capture per `docs/reference/capture-manifest.md`
2. **Download assets** per `docs/figma/assets.md`
3. **User confirms** → begin Step 0 of build order
4. **Update NAV_LINKS** — add `/house-washing` route; set Services dropdown or direct link

---

## File structure (planned)

```
src/
├── app/
│   └── house-washing/
│       └── page.tsx
├── components/
│   └── sections/
│       ├── house-washing/
│       │   ├── HouseWashingHero.tsx
│       │   ├── HouseWashingTrustBadges.tsx
│       │   ├── HouseWashingIntro.tsx
│       │   ├── ProcessStepGrid.tsx
│       │   ├── WhyChooseSplit.tsx
│       │   ├── SidingTypesSection.tsx
│       │   └── FAQAccordion.tsx
│       └── (existing reused sections)
└── lib/
    ├── assets.ts          ← add HW assets
    └── constants/
        └── house-washing.ts  ← copy, FAQ data, process steps
```
