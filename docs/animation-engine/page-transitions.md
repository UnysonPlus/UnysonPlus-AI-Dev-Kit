<!-- SPDX-License-Identifier: CC-BY-NC-SA-4.0 -->
# page-transitions — Page Transitions (Animation Engine)

A full-screen overlay reveals each page on load and covers it when the visitor navigates, so pages
feel connected. **Site-wide** — configured in Theme Settings → Animations → Page Transitions (not a
node `fx` slot). Front end only. Requires the `animation-engine` extension to be **ACTIVE**.

## Effects / styles

The `transition` picker (key **`transition`**, default `fade`), grouped: **Wipe & Slide** — `wipe` ·
`slide` · `diagonal` · `curtain` · `doors` · `split` · `bars` · `blinds` · `stripes`. **Shape & Iris**
— `reveal` (circle) · `iris` · `shape` · `conic` · `morph`. **Fade & Zoom** — `fade` · `contentfade`
· `zoom`. **3D & FX** — `flip` · `rotate` · `glitch` · `pixels` · `checkerboard` · `ripple`.

## Value shape

Theme Settings option `animation_pt` (a `multi`):

```json
"animation_pt": {
  "enable": "no",
  "transition": { "transition": "slide", "slide": { "direction": "up" } },
  "color": { "predefined": "", "custom": "#0e1524" },
  "duration": 0.6,
  "loader": "no",
  "loader_style": "spinner" }
```

## Params

| Param | Default | Notes |
|---|---|---|
| `enable` | `no` | Master switch (`yes`/`no`) |
| `transition` | `fade` | Transition style (multi-picker, key `transition`) |
| **`color` COLOR** | `#0e1524` | Overlay colour (compact `{predefined,custom}`) |
| `duration` | `0.6` | Overlay seconds (0.2–1.5) |
| `loader` | `no` | First-visit loading indicator, once per session (`yes`/`no`) |
| `loader_style` | `spinner` | `spinner` / `bar` / `dots` |

Per-transition reveals (only these carry sub-options):

| Transition | Sub-option (default) |
|---|---|
| `slide` | `direction` up `[up/down/left/right]` |
| `wipe` | `direction` left `[left/right/up/down]` |
| `curtain` / `split` | `split`/`direction` vertical `[vertical/horizontal]` |
| `reveal` | `origin` center `[center/tl/tr/bl/br]` |
| `diagonal` | `direction` tlbr `[tlbr/trbl]` |
| `shape` | `shape` circle `[circle/square/diamond]` |
| `flip` | `axis` y `[y/x]` |
| `blinds` | `direction` vertical `[vertical/horizontal]`, `count` 6 (3–10) |
| `checkerboard` | `density` 12 (8–20) |
| `pixels` | `density` 14 (8–20) |

## Shared elements (roadmap 6e) — `includes/shared-elements.php`, `static/js/shared-elements.js`
Cross-document View Transitions. A page opts in (`<style id="upw-shared-elements">@view-transition{navigation:auto}…`
+ the runtime, printed at `wp_head` priority 3) when `upw_pt_shared_posts()` is on, or when the queried post's
builder JSON contains `"upw_shared":{"mode":"on"` (`upw_pt_page_has_shared()`, filter `upw_pt_page_has_shared`).

- **Per element:** `"upw_shared": { "mode": "on", "on": { "name": "product-photo" } }` (Animations tab) →
  `style="view-transition-name: upw-product-photo"` + `data-upw-vt` on the wrapper (`upw_pt_shared_name()`:
  `{post}` → `get_the_ID()`, slugged, `upw-` prefix). Duplicates on a page are set to `none` by the runtime.
- **Settings** (in `animation_pt`): `shared_posts` yes/no (independent of `enable`), `shared_duration` (0.2–1.5,
  0.45), `shared_ease` (shared easing key, `soft_land`). Duration / easing go on `::view-transition-group(*)`,
  `-old(*)`, `-new(*)`; reduced motion (when respected) → `@view-transition{navigation:none}`.
- **Runtime** (in `<head>`, no-op without `onpagereveal`): adds `.upw-vt` to `<html>` (CSS hides `.upw-pt`, the
  overlay; `page-transitions.js` also skips its click cover); `pageswap` / `pagereveal` name `upw-hero` (image) and
  `upw-hero-title` (heading): on a singular page its `.wp-post-image` / first `article img` and first `h1`; on a list,
  the card (nearest `article` / `li`, else `.post, .card, [class*=card], [class*=item], [class*=entry]` above the link)
  linking to the other URL (`activation.entry.url` on swap, `navigation.activation.from.url` on reveal). Auto names
  are cleared when `viewTransition.finished` settles; `upw-vt-active` sits on `<html>` while a page arrives.
- **Testing:** Playwright's bundled Chromium never renders the new page after a cross-document view transition (rAF
  stalls, screenshots time out, even with two bare pages). Test with `chromium.launch({ channel: 'chrome' })` (the
  system Chrome / Edge) and read `pagereveal` + `getAnimations({ subtree: true })` pseudo-elements.
- Demo: `/animation-engine/interactions/` → *Shared elements* (`sharedDemo`) ↔ the small square on `/exit/`.

## Notes

- Ships disabled by default; front end only (no effect in the builder/editor).
- Overlay colour and all transition SVG tiles resolve through the compact color-preset shape where
  applicable, staying live-linked to Theme Settings → Colors.
