<!-- SPDX-License-Identifier: CC-BY-NC-SA-4.0 -->
# scroll-reveal — Scroll Reveal (Animation Engine)

The engine's one reveal system (roadmap 12f, AE 1.5.81): an animated **clip-path wipe**, a moving
**edge reveal** (scan / cloud / soft), a Canvas pixel/dissolve resolve for images, or a **pointer
reveal**. Wipes and edge reveals play once on scroll-in or follow the scroll. Rides the node **`fx.scroll_reveal`** slot (picker key **`mode`**;
"off" value `none`). Per-element (attaches from every element's Animations tab). Requires the
**animation-engine extension ACTIVE**.

## Effects / styles

Clip-wipe directions (share one option group):
`left` · `right` · `up` · `down` · `iris` · `diagonal` · `diag_tr` · `diag_bl` · `diag_br` ·
`split_h` · `split_v` · `box` · `rounded` · `diamond` · `ellipse` · `corner_iris` · `chevron` ·
`triangle` · `blinds` · `bars`.

Two Canvas styles with their own groups: `pixelate` (pixel-block resolve) · `dissolve` (random-block
reveal).

Edge reveals (1.5.81), each with its own group: `scan` (dissolving-pixel band behind a glowing line) ·
`cloud` (billowing cloud edge) · `soft` (feathered wipe). Pointer: `pointer` (only a circle around the
pointer shows the element). `pixel_wipe` (1.6.35: a wave of squares covers the element, then clears off it;
any element, Sections and Flexboxes too). 27 `mode` keys in all.

## Value shape

```json
"scroll_reveal": { "mode": "up", "up": {
  "duration": 0.7,
  "delay": 0,
  "easing": "cubic-bezier(0.22, 1, 0.36, 1)",
  "replay": "no"
} }
```

Canvas styles:

```json
"scroll_reveal": { "mode": "pixelate", "pixelate": {
  "coarseness": 100, "steps": 5, "speed": 80, "replay": "no" } }

"scroll_reveal": { "mode": "dissolve", "dissolve": {
  "block": 24, "speed": 40, "replay": "no" } }
```

Edge reveals and pointer (1.5.81):

```json
"scroll_reveal": { "mode": "scan", "scan": {
  "direction": "down", "play": "view", "duration": 1.2, "delay": 0,
  "easing": "cubic-bezier(0.22, 1, 0.36, 1)", "replay": "no",
  "band": 90, "pixel": 8, "line": "#7df9ff" } }

"scroll_reveal": { "mode": "cloud", "cloud": { "direction": "up", "play": "scroll", "edge": 200 } }

"scroll_reveal": { "mode": "soft", "soft": { "direction": "right", "edge": 120 } }

"scroll_reveal": { "mode": "pointer", "pointer": {
  "radius": 140, "soft": 40, "follow": 0.2, "leave": "close", "touch": "show" } }
```

A clip wipe takes `"play": "scroll"` too (not `blinds` / `bars`): `{ "mode": "iris", "iris": { "play": "scroll" } }`.

## Params

| Param | Type | Default | Applies to | Notes |
|---|---|---|---|---|
| `duration` | slider | `0.7` (0.2–2) | wipes | Seconds. |
| `delay` | number (float) | `0` | wipes | Wait after entering view. |
| `easing` | select | `cubic-bezier(0.22, 1, 0.36, 1)` | wipes | `ease` / `ease-out` / `ease-in-out` / `linear` / smooth default / `cubic-bezier(0.68, -0.55, 0.27, 1.55)` (overshoot). |
| `replay` | switch | `'no'` | all | Re-run on each re-entry. |
| `coarseness` | slider | `100` (20–200) | `pixelate` | Initial block size px. |
| `steps` | slider | `5` (3–8) | `pixelate` | Resolution steps to sharp. |
| `speed` (ms) | slider | `80` (40–300) | `pixelate` | Step speed. |
| `block` | slider | `24` (8–80) | `dissolve` | Block size px. |
| `speed` (ms) | slider | `40` (10–120) | `dissolve` | Batch delay. |
| `size` | slider | `28` (8–120) | `pixel_wipe` | Square size px. |
| `colour` | rgba-color-picker | `''` | `pixel_wipe` | Square colour; empty = the element's text colour. |
| `direction` | select | `'left'` | `pixel_wipe` | Where the wave STARTS: `left` (left to right) · `right` · `up` (bottom to top) · `down` (top to bottom). |
| `ragged` | slider | `50` (0–100) | `pixel_wipe` | 0 = straight front; higher = scattered. |
| `duration` | slider | `1.2` (0.3–4) | `pixel_wipe` | Seconds for cover + clear; the element appears half way. |
| `play` | select | `'view'` | wipes (not blinds/bars), scan/cloud/soft | `'view'` = once on scroll-in; `'scroll'` = scrubbed: open when the element's top reaches ~40% of the screen, closes on scroll back. Duration/delay/easing/replay are then ignored. |
| `direction` | select | scan `down`, cloud `up`, soft `right` | scan/cloud/soft | `up` / `down` / `left` / `right`: the way the edge travels. |
| `duration` | slider | 1.2 / 1.4 / 0.9 (0.3–3) | scan/cloud/soft | Seconds. |
| `band` | slider | `90` (20–300) | `scan` | Depth of the dissolving-pixel band, px. |
| `pixel` | slider | `8` (3–30) | `scan` | Pixel size, px. |
| `line` | color | `#7df9ff` | `scan` | The scan line; empty = no line. Hex or rgb(a). |
| `edge` | slider | cloud `200` (40–400), soft `120` (10–400) | cloud/soft | Cloud height / feather width, px. |
| `radius` | slider | `140` (40–400) | `pointer` | Circle radius px. |
| `soft` | slider | `40` (0–100) | `pointer` | % of the radius that fades. |
| `follow` | slider | `0.2` (0.05–1) | `pointer` | Catch-up per frame; 1 = instant. |
| `leave` | select | `'close'` | `pointer` | `'close'` / `'stay'`. |
| `touch` | select | `'show'` | `pointer` | No-hover devices: `'show'` the element whole, or `'finger'`: a tap opens the circle there and it stays (also while scrolling) until the next tap; a drag scrolls the page, so it cannot follow far. |

## Notes

- Triggered by a passive, rAF-throttled scroll check on the element's layout box; no library.
  **Not** an `IntersectionObserver`: the element starts clipped to zero area and Chromium folds
  the target's own `clip-path` into the intersection ratio, so a clipped element reports ratio 0
  and never fires. `getBoundingClientRect()` ignores `clip-path`, hence the scroll check.
- **The reveal starts as the element enters the screen** (`START = 1` in `scroll-reveal.js`: the
  top edge crossing the bottom of the viewport; `upwScrollRevealCfg.lead` overrides it, as a
  fraction of the viewport height; the mask reveals share it through `window.upwScrollRevealStart`).
  History, so it is not re-broken: it was 0.88 (only once nearly fully on screen: readers met a
  blank box, read as a broken image), then a runway BELOW the fold (1.6 viewports, then
  `1 + duration x 1.1`). The runway made every reveal finish off-screen when scrolling DOWN; the
  effect was only seen scrolling back UP, where Replay re-hid a card above the fold and it played
  coming down into view (user report 2026-12-13: "doesn't work on scroll down"). Starting at the
  screen edge is the balance: never a blank box waiting for a trigger, and always seen opening.
  Measured on the demo page at ~1.2 viewports/s: every card is still 80-90% through its wipe when
  its top reaches 70% of the screen (with the runway: all 100% open).
- **Replay re-arms only when the element is wholly off-screen** (`top >= vh || bottom <= 0`), so a
  card is never hidden again while any of it can be seen.
- **Duration is per element** (`--cr-dur`, default **0.7s**). A long value means a fast scroller sees the
  element still opening near mid-screen; 0.6-0.9s keeps up with brisk scrolling. When diagnosing "the image is late", check `--cr-dur` and the computed
  `clip-path` BEFORE assuming it is image loading; `img.complete` on the element settles it in one
  step.
- Honours "reduce motion" (shows instantly) and loads only on pages that use it.
- Canvas styles suit images (pixel/dissolve resolve); wipes suit any element.
- **Edge reveals** (`.sc-mask-reveal`, `data-mr-*`): the runtime builds the edge texture once per element
  as an SVG data-URI strip (seeded, so it is the same each visit) and moves two mask layers, the strip and a
  solid block overlapping it by 2px (layers that only touch leave an anti-aliased hairline). The mask is
  removed when the reveal completes. Scan adds one `span.sc-mask-line` inside the element (and sets
  `position:relative` only if the element was static). Start state is hidden by `base.css`.
- **Follow the scroll** on wipes (`data-cr-scrub`): the runtime reads the wipe's hidden and open
  `clip-path` from the CSS and drives a paused Web Animation with the scroll position, so every wipe
  shape scrubs without per-shape code. Blinds/bars animate a gradient (not interpolable) and so have no
  scrub option.
- **Pointer** (`.sc-pointer-reveal`, `data-pr-*`): one document `pointermove` listener for all of them,
  a radial-gradient mask per element. Keeps working under reduced motion (visitor-driven). Decorative use
  only; never on text a reader needs.
- **Pixel Wipe (1.6.35):** class `sc-pxw-reveal` + `data-pxw-size/-colour/-dir/-rag/-dur/-replay`; `static/js/effects/pixel_wipe.js` adds `is-pxw-on` (only then are the children hidden, so no script = nothing hidden), draws the squares on a `.sc-pxw-canvas` over the element and adds `is-pxw-shown` at half time; in view at 15%. Reduced motion → `is-pxw-fade` (a plain fade). Example: `"scroll_reveal":{"mode":"pixel_wipe","pixel_wipe":{"size":28,"direction":"left","ragged":50,"duration":1.2,"colour":"#14181f"}}`. Scrollytelling has the same change between scenes (`pixel_wipe` style).
