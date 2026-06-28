# Window Cleaning Page — Design Context

**Route:** `/window-cleaning`  
**Figma frame:** `150:2` — "window cleaning"  
**File key:** `FA8dIpKUQzDZq5tjPoPuAg`  
**Layout:** Identical to House Washing (`79:2`) — only content and assets differ.

---

## Content differences from House Washing

### Hero (`150:28`–`150:34`)

| Element | Copy |
|---|---|
| H1 | Professional Window / Cleaning in Connecticut |
| Subtitle | Bring back the clarity your home deserves. Our professional window cleaning service removes dirt, streaks, pollen, and buildup for crystal-clear windows and a brighter-looking home. |
| CTA | GET A FREE QUOTE · Call Now: 860-707-7016 |

### Trust badges (`150:96`–`150:106`)

1. Streak-Free Finish  
2. Interior & Exterior Windows  
3. Screen Cleaning  
4. Fully Insured  
5. Connecticut-Based  

### Intro (`150:107`–`150:108`)

**Heading:** Connecticut Windows Lose Their Clarity Faster Than You Think

Three paragraphs on pollen, DIY streaks, and Thru Clean CT's professional approach.

### Process (`150:87`–`150:113`)

**Heading:** How We Clean Your Windows: / The Thru Clean CT Process

| Step | Title | Summary |
|---|---|---|
| 01 | Window Inspection | Assess glass, frames, screens |
| 02 | Screen and Frame Preparation | Clean sills, frames, debris |
| 03 | Professional Glass Cleaning | Purified water, streak-free finish |
| 04 | Detail Finish and Final Review | Quality walkthrough |
| 05 | Clean, Bright Results | Brighter home inside and out |

### Why choose (`150:88`, `150:40`)

Same section heading as House Washing. Body copy focuses on streak-free window results and reliable scheduling.

### Types carousel (`150:32`, `150:143`–`150:151`)

**Heading:** Windows We Clean — **6 cards** (3 visible per desktop viewport, carousel like House Washing)

1. Exterior Windows  
2. Interior Windows  
3. Multi-Story Windows  
4. Screens & Tracks  
5. Skylights & Specialty Glass  
6. French Doors & Bay Windows  

Cards 1–3 from Figma nodes `150:146`–`150:151`. Cards 4–6 follow the same carousel pattern as House Washing siding types.

### FAQ (`150:33`, `150:154`–`150:173`)

**Implementation heading:** Window Cleaning Questions, Answered  
*(Figma frame still shows "House Washing Questions, Answered" — treated as copy error.)*

Six window-specific Q&A items.

### Testimonials (`150:31`, `150:41`–`150:68`)

**Heading:** What Connecticut Homeowners / Say About Our Window Cleaning

### Final CTA (`150:73`, `150:133`)

**Heading:** Let More Light Back Into Your Home  
**Body:** Professional window cleaning instantly improves the way your home looks and feels. Thru Clean CT makes the process simple — **delivering crystal-clear windows with reliable service and detail-focused care.**

---

## Asset inventory

All assets exported to `public/images/window-cleaning/` — see `docs/assets/window-cleaning/README.md`.

Reference screenshots: `docs/reference/window-cleaning/`

---

## Implementation

- Page: `src/app/window-cleaning/page.tsx`
- Config: `src/lib/constants/window-cleaning-page.ts`
- Shared layout: `src/components/sections/service-page/*` (same structure as House Washing)
