# Solar Panel Cleaning Page — Design Context

**Route:** `/solar-panel-cleaning`  
**Figma frame:** `157:8` — "Solar panel cleaning"  
**File key:** `FA8dIpKUQzDZq5tjPoPuAg`  
**Layout:** Identical to House Washing (`79:2`) — only content and assets differ.

---

## Content differences from House Washing

### Hero (`157:34`–`157:39`)

| Element | Copy |
|---|---|
| H1 | Professional Solar Panel Cleaning in Connecticut |
| Subtitle | Restore the performance and appearance of your solar panels with safe, streak-free cleaning designed to maximize energy efficiency and protect your investment. |
| CTA | GET A FREE QUOTE · Call Now: 860-707-7016 |

### Trust badges (`157:100`–`157:110`)

1. Purified Water Cleaning  
2. Non-Abrasive Methods  
3. Streak-Free Finish  
4. Fully Insured  
5. Connecticut-Based  

### Intro (`157:111`–`157:112`)

**Heading:** Better Panel Performance Starts With a Cleaner Surface

Three paragraphs on buildup, warranty concerns, and panel-safe cleaning.

### Process (`157:92`–`157:117`)

**Heading:** How We Clean Your Solar Panels *(single line in Figma)*

| Step | Title | Summary |
|---|---|---|
| 01 | System Inspection | Assess panels and buildup |
| 02 | Surface Preparation | Remove loose debris |
| 03 | Purified Water Cleaning | Deionized water, non-abrasive tools |
| 04 | Spot-Free Rinse and Final Review | Rinse and walkthrough |
| 05 | Cleaner Panels, Better Performance | Maximize sunlight capture |

### Why choose (`157:93`, `157:45`)

Same section heading as House Washing. Body copy focuses on protecting solar investment and panel-safe methods.

**Images:** Before/after solar panel cleaning (`solar-panel-cleaning-hollister-before-after-1`)

### Types carousel (`157:37`, `157:145`–`157:153`)

**Heading:** Solar Panel Systems We Clean — **6 cards** (3 visible per desktop viewport, carousel like House Washing)

1. Residential Solar Panels  
2. Ground-Mounted Solar Panels  
3. Multi-Panel Solar Arrays  
4. Commercial Solar Arrays  
5. Steep-Roof Installations  
6. Seasonal Maintenance Plans  

Cards 1–3 from Figma nodes `157:148`–`157:153`. Cards 4–6 follow the same carousel pattern as House Washing siding types.

### FAQ (`157:38`, `157:156`–`157:193`)

**Implementation heading:** Solar Panel Cleaning Questions, Answered  
*(Figma frame still shows "House Washing Questions, Answered" — treated as copy error.)*

Six solar-specific Q&A items.

### Testimonials (`157:206`, `157:46`–`157:73`)

**Heading:** What Connecticut Homeowners Say About / Our Solar Panel Cleaning

### Final CTA (`157:78`, `157:135`)

**Heading:** Protect Your Solar Investment With Professional Cleaning  
**Body:** Clean solar panels perform better, look better, and last longer. Thru Clean CT makes solar panel maintenance simple with safe, professional cleaning designed for Connecticut homes.

---

## Asset inventory

All assets exported to `public/images/solar-panel-cleaning/` — see `docs/assets/solar-panel-cleaning/README.md`.

Reference screenshots: `docs/reference/solar-panel-cleaning/`

---

## Implementation

- Page: `src/app/solar-panel-cleaning/page.tsx`
- Config: `src/lib/constants/solar-panel-cleaning-page.ts`
- Shared layout: `src/components/sections/service-page/*` (same structure as House Washing)
