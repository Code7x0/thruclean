# Visual Reference Archive

Screenshot capture for House Washing page (`79:2`).

---

## Status

**2026-06-26:** Screenshots **not yet captured**. Figma MCP `get_screenshot` blocked by Starter plan rate limit during documentation phase.

Screenshots are required before Phase 5 implementation begins (visual checkpoint comparison).

---

## Capture method (when MCP available)

Use Figma MCP `get_screenshot` with:

- `fileKey`: `9Jx7s14lUJcQEGwlmN4gih`
- `nodeId`: per section below

Or export manually from Figma at 2x PNG.

---

## Required files

| File | Figma node | Description |
|---|---|---|
| `housewashing-full-page.png` | `79:2` | Full page (may need stitched exports — frame is 14458px tall) |
| `01-hero.png` | `79:28` or crop y=0–1013 | Top bar + nav + hero |
| `02-trust-badges.png` | `79:193` | Trust badge strip |
| `03-intro.png` | `79:222` | Problem / intro section |
| `04-process.png` | `79:219` | 5-step process grid + CTA |
| `05-why-choose.png` | `79:9` | Why choose section |
| `06-service-area.png` | `110:49` | Service area map |
| `07-siding-types.png` | `79:33` | Siding types cards |
| `08-faq.png` | `109:53` | FAQ accordion |
| `09-trust-bar.png` | `79:8` | Navy contact strip |
| `10-testimonials.png` | `79:31` | Testimonials |
| `11-final-cta.png` | `79:163` | Pre-footer CTA |
| `12-footer.png` | `79:84` | Footer |

---

## Full-page export note

Frame height is **14458px**. Figma may limit single export height. Options:

1. Export full frame as PNG (if supported)
2. Export 2–3 vertical slices and stitch
3. Use `get_screenshot` on `79:2` and accept MCP output format

Store best available result as `housewashing-full-page.png`.

---

## Comparison workflow (Phase 5)

1. Implement one section
2. Run dev server at `localhost:3000/house-washing`
3. Capture implementation screenshot at 1920px viewport
4. Overlay or side-by-side with reference PNG
5. Fix deltas before next section

---

## Alternative interim references

Until screenshots exist, use:

- `docs/figma/raw/house-washing-79-2-metadata.xml` — node positions
- `docs/figma/housewashing-page.md` — section specs
- Homepage implementation for shared components (visual proxy)

---

## Capture manifest

See [capture-manifest.md](./capture-manifest.md) for MCP commands checklist.
