# House Washing Page — Section Specifications

**Route:** `/house-washing`  
**Figma frame:** `79:2` — "House Washing"  
**Artboard:** 1920 × 14458px  
**File key:** `9Jx7s14lUJcQEGwlmN4gih`

All coordinates are **absolute within the 1920px frame** (Y from top of page).

---

## Section map (top → bottom)

| # | Section | Y range (approx) | Primary nodes |
|---|---|---|---|
| 1 | Top bar | 0–68 | `79:11`, `79:182`, `79:17` |
| 2 | Navigation | 43–137 | `180:497`, `79:170`–`79:174` |
| 3 | Hero | 137–1013 | `79:28`, `79:189`, `79:29`, `79:35`, `79:38`, `79:179` |
| 4 | Trust badges | 1013–1914 | `79:193`, `111:56`–`111:65`, `79:204`–`79:212` |
| 5 | Problem / intro | 1497–2683 | `79:222`, `79:190`, `79:213`, `79:216` |
| 6 | Soft-wash process | 2800–4410 | `79:219`, step groups `79:236`–`79:252`, `84:266` |
| 7 | Why choose us | 4523–5598 | `79:9`, `84:269`, `84:270`, `84:276`, `84:279` |
| 8 | Service area | 5598–6631 | `110:49`, `110:50`, `110:51`, `110:52` |
| 9 | Siding types | 6755–7730 | `79:33`, `109:11`–`109:31` |
| 10 | FAQ | 8031–9938 | `109:53`, `110:2`–`110:46`, `109:50` |
| 11 | Trust contact bar | 10081–10228 | `79:8`, `79:134`–`79:145` |
| 12 | Testimonials | 10302–11023 | `79:31`, quotes `79:59`–`79:161` |
| 13 | Final CTA | 11112–11902 | `79:163`, `79:164`, `79:167`–`79:169`, `85:281` |
| 14 | Footer | 11819–12688 | `79:84`, `79:152`–`79:157`, `184:34` |

---

## 1. Top bar

**Purpose:** Contact strip above navigation.

| Property | Value |
|---|---|
| Background | `#0c2d6a` (`79:11`) |
| Height | 68px |
| Width | 1920px full bleed |

**Content:**

- Phone: `860-707-7016` — Georgia 25px, `#f5f5f5`, x=92 (`79:16`)
- Phone icon: 20×20 in 35×34 ellipse, x=45 (`79:13`, `79:15`)
- Address + email: `68 englewood av waterbury ct 06705 | email@gmail.com` — x=1201 (`79:17`)

**Implementation notes:** Reuse `TopBar.tsx` from homepage.

---

## 2. Navigation

**Purpose:** Logo + primary nav links.

| Property | Value |
|---|---|
| Logo | `PNG-color 1` (`180:497`) — 196×110, x=-6, y=43 |
| Links | Home, About, Services, Contact us — y=86 |
| Link positions | x=747, 1013, 1305, 1629 |
| Font | Georgia ~27px |

**Note:** House Washing frame metadata does not include a separate white nav rectangle (`13:800` exists on homepage). Nav likely sits over hero top edge — match homepage `SiteHeader` with white 68px bar at y=69.

---

## 3. Hero

**Purpose:** Service-specific value proposition + dual CTA.

| Property | Value |
|---|---|
| Image | `Rectangle 2` (`79:28`) — 1920×876, y=137 |
| Gradient overlay | `gradient` (`79:189`) — 2726×876 |
| Scrim | Black 50% (inferred from homepage) |

**Typography:**

- **H1** (`79:29`): "Professional House Washing in Connecticut"
  - Position: x=87, y=221, w=1001, h=291
  - Archivo Black, cream/white, large display (~75px equivalent)
- **Subtitle** (`79:35`): "Reveal the true beauty of your home's exterior..."
  - Position: x=87, y=546, w=778, h=343
  - Georgia 35px, white, line-height 1.4

**CTAs:**

| CTA | Node | Position | Size |
|---|---|---|---|
| GET A FREE QUOTE | `79:38`/`79:39` | x=77, y=836 | 352×68 |
| Call Now: 860-707-7016 | `79:179`/`79:183` | x=473–489, y=836–852 | 452×68 |

Primary button: off-white bg, navy text, radius 12px.  
Secondary: phone icon + text link style.

**Image asset:** New hero image required (distinct from homepage hero). Export from Figma node `79:28` fill image.

**Responsive:** Stack CTAs vertically on mobile; left-align text (not centered like homepage hero).

---

## 4. Trust badges

**Purpose:** Five proof points below hero.

| Property | Value |
|---|---|
| Section bg | `Rectangle 34624200` (`79:193`) — 1935×901, y=1013 |
| Layout | 5 columns, icon above label |

**Badges (icon → label):**

| # | Icon node | Icon pos | Label (`79:20x`) | Label text |
|---|---|---|---|---|
| 1 | `111:56` | 84, 1080, 242×242 | `79:204` | Soft-Wash Technology |
| 2 | `111:57` | 414, 1045, 311×311 | `79:205` | Biodegradable Solutions |
| 3 | `111:58` | 807, 1062, 278×278 | `79:208` | All Siding Types |
| 4 | `111:64` | 1172, 1055, 304×304 | `79:209` | Fully Insured |
| 5 | `111:65` | 1500, 1013, 395×395 | `79:212` | Connecticut-Based |

**Label typography:** Georgia 35px black, y=1333, various widths (260–350px).

**Icon placeholders:** Pink squares 162×152 at y=1131 (`79:199`–`79:203`) under icon images.

**Implementation notes:** Similar to homepage trust badges but **different labels and larger icon assets**. Download `prime webpage icons` series from Figma.

---

## 5. Problem / intro

**Purpose:** Educate on soft-wash vs pressure washing.

| Property | Value |
|---|---|
| Container | `79:222` — 1830×1186, x=48, y=1497 |
| Heading | `79:190`: "Connecticut Homes Need More Than Just Pressure Washing" |
| Heading pos | x=103, y=1646, w=934, h=139 |
| Body | `79:213` — x=100, y=1857, w=947, h=764 |
| Image | `image 1` (`79:216`) — 720×889, x=1116, y=1646 |

**Layout:** Two-column — text left (~947px), image right (720px).

**Typography:**

- H2: Archivo Black 50px, navy, line-height 1.39
- Body: Georgia 35px, line-height 1.4, black

**Implementation notes:** Match homepage `IntroSection` pattern (63px left padding, image flush right).

---

## 6. Soft-wash process (5 steps)

**Purpose:** Explain the house washing workflow.

| Property | Value |
|---|---|
| Heading | `79:219`: "How We Wash Your Home: The Soft-Wash Difference" |
| Heading pos | x=458, y=2800, w=1018, centered |
| CTA | `84:266` — 531×103, centered x≈685, y=4333 |

**Step grid (2 rows):**

| Step | Card node | Position | Badge | Title node | Title |
|---|---|---|---|---|---|
| 01 | `79:236` | 52, 3042, 563×578 | `79:220`/`79:221` | `79:225` | Property Assessment |
| 02 | `79:239` | 686, 3042 | `79:228`/`79:229` | `79:230` | Plant and Surface Preparation |
| 03 | `79:242` | 1316, 3042 | `79:247`/`79:248` | `79:245` | Soft-Wash Application |
| 04 | `79:249` | 311, 3666 | `79:259`/`79:261` | `79:255` | Rinse and Final Review |
| 05 | `79:252` | 950, 3666 | `79:260`/`79:262` | `79:256` | Post-Rinse Plant Care |

**Card styling:**

- Background: `rgba(196,38,19,0.07)`
- Badge: 124×134 vector, number Archivo Black 32px white
- Title: Archivo Black ~40px navy
- Body: Georgia 24px, ~506px width, y ≈ title + 79px

**Body copy (exact):**

1. "Every house wash begins with a walkthrough..." (`79:226`)
2. "We pre-saturate your surrounding plants..." (`79:231`)
3. "We apply biodegradable cleaning solutions..." (`79:246`)
4. "After the solution has done its work..." (`79:257`)
5. "We give your surrounding greenery a final fresh-water rinse..." (`79:258`)

**Responsive:** 3+2 grid on desktop → 2+2+1 tablet → single column mobile.

---

## 7. Why choose us

**Purpose:** Brand differentiation with imagery.

| Property | Value |
|---|---|
| Background | `79:9` — 1920×1075, y=4523 (blurred/tinted) |
| Heading | `84:269`: "Why Homeowners Choose Thru Clean CT" — x=104, y=4642 |
| Body | `84:270` — x=114, y=4855, w=751, h=637 |
| Image 1 | `84:276` — 426×811, x=996, y=4642 |
| Image 2 | `84:279` — 432×812, x=1422, y=4642 |

**Layout:** Text left third; two portrait images right.

**Body copy:** "A cleaner home should never come at the cost of damaged siding..."

---

## 8. Service area

**Purpose:** Geographic coverage (reuse homepage pattern).

| Property | Value |
|---|---|
| Map bg | `110:49` — 1920×1033, y=5598 |
| White card | `110:50` — 1029×882, x=72, y=5672 |
| Intro text | `110:51` — x=151, y=5727 |
| Area list | `110:52` — x=136, y=5976, w=1413 |

**Implementation notes:** Reuse `ServiceAreaSection.tsx` — full-bleed map + overlay card.

---

## 9. Siding types

**Purpose:** Three siding categories with images.

| Property | Value |
|---|---|
| Heading | `79:33`: "Siding Types We Clean" — x=162, y=6755 |
| CTA | `109:50` — 531×103, y=7847 |

**Cards (same pattern as homepage services):**

| Card | Image node | Pos | Title | Body node |
|---|---|---|---|---|
| Vinyl | `109:14` | 89, 6927 | Vinyl Siding (`109:15`) | `109:16` |
| Wood | `109:23` | 679, 6927 | Wood Siding and Cedar Shake (`109:24`) | `109:25` |
| Stucco | `109:29` | 1269, 6927 | Stucco (`109:30`) | `109:31` |

Each card: 554×737 (382px image + body), red tint background.

---

## 10. FAQ

**Purpose:** Accordion-style Q&A.

| Property | Value |
|---|---|
| Heading | `109:53`: "House Washing Questions, Answered" — x=182, y=8031 |

**Items (question node → answer node):**

| # | Question | Q node | A node | Expanded height |
|---|---|---|---|---|
| 1 | What is house washing... | `110:4` | `110:5` | 269px |
| 2 | How often should I... | `110:19` | `110:20` | 219px |
| 3 | Is soft washing safe for vinyl... | `110:26` | `110:27` | 219px |
| 4 | How long does a professional... | `110:29` | `110:30` | 219px |
| 5 | Will house washing harm plants... | `110:38` | `110:39` | 241px |
| 6 | Is house washing eco-friendly? | `110:44` | `110:45` | 241px |

Row container width: 1758px, x=91. Chevron groups: `110:6`, `110:21`, etc.

**Implementation notes:** First item expanded by default in Figma. Build accessible `<details>` or headless accordion.

---

## 11. Trust contact bar

**Purpose:** Navy strip with phone, address, email.

| Property | Value |
|---|---|
| Background | `79:8` — 1920×147, y=10081 |
| Color | `#0c2d6a` |

**Content:** Same as homepage `TrustContactBar` — three columns with icon ellipses.

**Implementation notes:** Reuse existing component.

---

## 12. Testimonials

**Purpose:** Social proof specific to house washing.

| Property | Value |
|---|---|
| Heading | `79:31`: "What Connecticut Homeowners Say About Our House Washing" |
| Heading pos | x=172, y=10302, w=1596, centered |
| Layout | 3 columns + partial 4th (carousel or horizontal scroll in design) |

**Quotes:**

1. Glastonbury (`79:59`, `79:99`) — x=114
2. Avon (`79:61`, `79:100`) — x=957
3. Simsbury (`79:158`, `79:159`) — x=1809

**Decorative elements:** Quote vectors (`79:146`–`79:161`), bracket graphics.

**Implementation notes:** Adapt `TestimonialsSection` with new heading and quote content.

---

## 13. Final CTA

**Purpose:** Convert before footer.

| Property | Value |
|---|---|
| Background | `79:163` — 1948×790, y=11112 |
| Headline | `79:164`: "Your Home's Best Look Starts Here." — y=11221 |
| Subcopy | `85:281` — x=223, y=11362, w=1470 |
| Call headline | `79:169`: "👉 Call Now: 860-707-7016" — 55px white |
| Button | `79:167` — 779×103, x=581, y=11691 |
| Button text | `79:168`: "REQUEST YOUR FREE QUOTE" |

**Implementation notes:** Reuse `FinalCTASection` with updated copy.

---

## 14. Footer

**Purpose:** Site links, contact, logo.

| Property | Value |
|---|---|
| Background image | `79:84` — extends y=11819 |
| Logo white | `184:34` — 346×195, x=14, y=11956 |
| Tagline | `79:152` |
| Quick links | `79:153`, `79:165` |
| Dividers | `111:68`, `111:69` |

**Implementation notes:** Reuse `SiteFooter.tsx`; update active nav state for House Washing.

---

## Gaps requiring MCP (when available)

1. Hero background image asset URL (`79:28` fill)
2. Trust badge icon exports (`111:56`–`111:65`)
3. Intro image (`79:216`)
4. Why choose images (`84:276`, `84:279`)
5. Siding type photos (`109:14`, `109:23`, `109:29`)
6. Service area map (may reuse homepage asset)
7. Full-page and section screenshots
8. Gradient overlay exact values on `79:189`
9. Mobile/tablet frames (not present in Figma file)
