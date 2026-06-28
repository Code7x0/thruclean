# Asset Inventory — House Washing Page

**Figma frame:** `79:2`  
**Project path:** `public/images/` (existing homepage assets may be reused where noted)

---

## Already in codebase (reusable)

| File | Figma node | Used on HW page |
|---|---|---|
| `logo-color.png` | `180:497` | Header |
| `logo-white.png` | `184:34` | Footer |
| `icon-phone.svg` | Top bar / trust bar | Top bar, trust bar |
| `icon-email.svg` | Trust bar | Trust bar |
| `icon-location.svg` | Trust bar | Trust bar |
| `icon-phone-circle.svg` | Hero call CTA | Hero secondary |
| `service-area-bg.jpg` | `110:49` (same pattern as `42:6`) | Service area — verify same map |
| `quote-bracket.svg` | Testimonials | Testimonials |
| `quote-line.svg` | Testimonials | Testimonials |
| `footer-divider.svg` | Footer | Footer |

---

## Required — new downloads from Figma

Export when MCP available via `get_design_context` asset URLs or manual export.

| Asset ID | Figma node | Description | Target filename | Section |
|---|---|---|---|---|
| HW-HERO-01 | `79:28` | Hero background photo | `house-washing-hero.jpg` | Hero |
| HW-GRADIENT | `79:189` | Hero gradient overlay | `house-washing-hero-gradient.png` or CSS | Hero |
| HW-INTRO-01 | `79:216` | Intro side image | `house-washing-intro.jpg` | Problem/intro |
| HW-WHY-01 | `84:276` | Why choose portrait 1 | `house-washing-why-1.jpg` | Why choose |
| HW-WHY-02 | `84:279` | Why choose portrait 2 | `house-washing-why-2.jpg` | Why choose |
| HW-BG-WHY | `79:9` | Section blurred background | `house-washing-why-bg.png` | Why choose |
| HW-SIDING-01 | `109:14` | Vinyl siding photo | `siding-vinyl.jpg` | Siding types |
| HW-SIDING-02 | `109:23` | Wood siding photo | `siding-wood.jpg` | Siding types |
| HW-SIDING-03 | `109:29` | Stucco photo | `siding-stucco.jpg` | Siding types |
| HW-ICON-01 | `111:56` | Soft-wash technology | `hw-icon-soft-wash.png` | Trust badges |
| HW-ICON-02 | `111:57` | Biodegradable | `hw-icon-biodegradable.png` | Trust badges |
| HW-ICON-03 | `111:58` | All siding types | `hw-icon-siding.png` | Trust badges |
| HW-ICON-04 | `111:64` | Fully insured | `hw-icon-insured.png` | Trust badges |
| HW-ICON-05 | `111:65` | Connecticut-based | `hw-icon-local.png` | Trust badges |
| HW-FOOTER-BG | `79:84` | Footer background | `footer-bg.jpg` (may exist) | Footer |

---

## SVG / vector assets

| Figma node | Description | Target | Section |
|---|---|---|---|
| `79:220`–`79:260` | Process step badge frames | Inline SVG or `process-step-badge.svg` | Process |
| `110:6`–`110:46` | FAQ chevron | `icon-chevron.svg` | FAQ |
| `79:146`–`79:161` | Testimonial quote marks | Reuse `quote-bracket.svg` | Testimonials |

---

## Homepage assets NOT used on House Washing

| File | Reason |
|---|---|
| `hero.jpg` | Different hero image on HW page |
| `intro-cleaner.jpg` | Different intro image |
| `process-diagram.svg` | HW uses card grid, not path diagram |
| `how-it-works-bg.png` | HW process section uses red tint cards |
| `house-washing.jpg` | Services thumbnail — not full hero |
| Service card images | Siding section uses different photos |

---

## Asset placement map

```
public/images/
├── house-washing-hero.jpg          → HouseWashingHero
├── house-washing-intro.jpg         → IntroSection variant
├── house-washing-why-1.jpg         → WhyChooseSplit
├── house-washing-why-2.jpg         → WhyChooseSplit
├── house-washing-why-bg.png        → WhyChooseSplit background
├── siding-vinyl.jpg                → SidingTypesSection
├── siding-wood.jpg                 → SidingTypesSection
├── siding-stucco.jpg               → SidingTypesSection
├── hw-icon-soft-wash.png           → TrustBadges variant
├── hw-icon-biodegradable.png       → TrustBadges variant
├── hw-icon-siding.png              → TrustBadges variant
├── hw-icon-insured.png             → TrustBadges variant
├── hw-icon-local.png               → TrustBadges variant
└── (existing shared assets)        → Layout, footer, service area
```

---

## `src/lib/assets.ts` additions (planned)

```typescript
// House Washing page — add when assets downloaded
houseWashingHero: "/images/house-washing-hero.jpg",
houseWashingIntro: "/images/house-washing-intro.jpg",
houseWashingWhy1: "/images/house-washing-why-1.jpg",
houseWashingWhy2: "/images/house-washing-why-2.jpg",
sidingVinyl: "/images/siding-vinyl.jpg",
sidingWood: "/images/siding-wood.jpg",
sidingStucco: "/images/siding-stucco.jpg",
hwIconSoftWash: "/images/hw-icon-soft-wash.png",
// ... etc
```

---

## Download commands (when MCP asset URLs available)

```bash
cd public/images
curl -sL -o house-washing-hero.jpg "<figma-mcp-asset-url>"
# Repeat per asset in Required table
```

---

## Image dimensions reference

| Asset | Display size (1920) | Object fit |
|---|---|---|
| Hero | 1920×876 | cover |
| Intro image | 720×889 | cover |
| Why choose 1 | 426×811 | cover |
| Why choose 2 | 432×812 | cover |
| Siding card image | 554×382 | cover |
| Trust icons | 242–395 | contain |

---

## Alt text guidelines

- Hero: "Professional soft-wash house cleaning on Connecticut home exterior"
- Intro: "Before and after house washing results"
- Siding cards: "Vinyl siding" / "Wood cedar shake siding" / "Stucco exterior"
- Why choose: "Thru Clean CT technician washing home siding"
- Trust icons: Match badge label text
