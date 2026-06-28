# Screenshot Capture Manifest — House Washing

Execute when Figma MCP rate limit resets. **One batch call session** — do not re-fetch after documentation is complete unless nodes changed.

---

## Batch 1 — Full page + hero

```json
{
  "tool": "get_screenshot",
  "fileKey": "9Jx7s14lUJcQEGwlmN4gih",
  "nodeId": "79:2",
  "output": "docs/reference/housewashing-full-page.png"
}
```

```json
{
  "tool": "get_screenshot",
  "fileKey": "9Jx7s14lUJcQEGwlmN4gih",
  "nodeId": "79:28",
  "output": "docs/reference/01-hero.png"
}
```

---

## Batch 2 — Content sections

| nodeId | output |
|---|---|
| `79:193` | `02-trust-badges.png` |
| `79:222` | `03-intro.png` |
| `79:219` | `04-process.png` |
| `79:9` | `05-why-choose.png` |
| `110:49` | `06-service-area.png` |

---

## Batch 3 — Lower page

| nodeId | output |
|---|---|
| `79:33` | `07-siding-types.png` |
| `109:53` | `08-faq.png` |
| `79:8` | `09-trust-bar.png` |
| `79:31` | `10-testimonials.png` |
| `79:163` | `11-final-cta.png` |
| `79:84` | `12-footer.png` |

---

## Batch 4 — Asset export (get_design_context)

Single call on `79:2` with `forceCode: true` to extract all MCP asset URLs, then curl to `public/images/` per `docs/figma/assets.md`.

---

## Completion checklist

- [ ] `housewashing-full-page.png`
- [ ] `01-hero.png` through `12-footer.png`
- [ ] All assets in `public/images/` per assets.md
- [ ] Update `docs/reference/README.md` status to "Complete"
- [ ] Proceed to Phase 5 build Step 0
