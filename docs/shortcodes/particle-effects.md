<!-- SPDX-License-Identifier: CC-BY-NC-SA-4.0 -->
# `particle_effects` — Particle Effects

Hundreds of moving particles on a 2D canvas, reacting to the pointer and the scroll: vortex, halo, dandelion, light filaments, a storm of pictures, embers, words drawn in dots, your logo drawn in dots (1.6.31+), or a scroll-led path of light (1.5.92+). Stands on its own or fills its Section **behind** the content. **Requires the `animation-engine` extension (1.5.78+).** Leaf node: `{ type:'simple', shortcode:'particle_effects', _items:[], atts:{…} }` — plus the shared wrapper blocks documented in `README.md`.

## atts
| key | type | default | value shape / choices | what it does |
|---|---|---|---|---|
| `effect` | multi-picker | `{"style":"vortex"}` | `{ "style": "<slug>", "<slug>": {…} }` — see below | Which effect, and its own options. |
| `amount` | slider | `100` | 20–200 (%) | How many particles (phones get ~55% of it). |
| `size` | slider | `1` | 0.4–3 | Particle size. |
| `speed` | slider | `1` | 0–3 | Speed; 0 stands still. |
| `pointer` | multi-picker | `{"mode":"push"}` | `mode`: `none` `push` `pull` `swirl`; `"<mode>": {"radius": 40–400}` | What particles do near the mouse. |
| `scroll` | select | `'none'` | `none` `spin` `scatter` | Scroll reaction (speed up / scatter on leaving the top). |
| `placement` | multi-picker | `{"mode":"inline"}` | `{"mode":"inline","inline":{"height":520,"rounded":0}}` or `{"mode":"section"}` | On its own, or behind the closest Section. |
| `color_a` `color_b` `color_c` | color-preset | `#e9fff6` `#2ad38b` `#00b295` | `{ "predefined":"", "custom":"#hex" }` | The particle colours, blended first → third (a preset is resolved to a hex). |
| `glow` | switch | `'yes'` | `'yes'` \| `'no'` | Additive light; use `'no'` on a light background. |
| `background` | multi-picker | `{"mode":"color"}` | `{"mode":"color","color":{"color":{…compact color…}}}` or `{"mode":"none"}` | Background (default `#07130f`). |

### `effect` sub-options
| `style` | options (default) |
|---|---|
| `vortex` | `arms` 1–8 (3) · `inflow` 0–1 (0.5) · `tilt` 0–85 (58) |
| `halo` | `thickness` 0.05–1 (0.4) · `tilt` 0–85 (62) |
| `dandelion` | `wind` 0–1 (0.5); `gust` yes/no (yes): a click or tap (not on a link, button or field) blows the nearby seeds away from the press and they grow back; `gust_strength` 0.2–1 (0.6) = reach and share of seeds. Reduced motion: no gust (AE 1.6.37+) |
| `filaments` | `strands` 10–120 (50) · `spread` 0.1–1 (0.6) |
| `storm` | `images` — multi-upload `[{ "attachment_id", "url" }]` · `img_size` 40–320 px (130) · `radius` 0–60 px (10) |
| `embers` | `direction` `up` `down` `left` `right` (`up`) |
| `words` | `text` (newline = new line; 1–3 words) · `weight` `400` `600` `800` (`800`) |
| `logo` | Your Logo (1.6.31+): `picture` upload `{ "attachment_id", "url" }` (a transparent PNG/SVG is best; on a solid background the corner colour is dropped; must be same-origin, else the plain picture shows) · `alt` (empty = Media Library alt; the picture stays in the DOM for screen readers and no-JS) · `fit` 30–95 % (70) · `colours` `own` (each particle the colour of its spot) `theme` (`color_a`→`color_c` ramp) (`own`). Reduced motion: the finished logo, still. |
| `path` | Light Path (1.5.92+): `shape` `wave` `zigzag` `loops` `straight` `custom` (`wave`) · `turns` 1–8 (3) · `swing` 5–45 % of the width (30) · `custom` an SVG path `d` in 0–100 units across and down, top to bottom (only for `custom`; only path characters are kept; empty falls back to `wave`) · `trail` `grow` (lit from the top to the head) `comet` (a tail) · `width` 2–80 px (18) · `ahead` `yes`/`no` (a faint line ahead). The head sits on the furthest point of the path above 55% of the viewport and glides there; reduced motion draws the whole path lit and still. Use with `placement: {mode:'section'}` behind a tall Section. |

## Ready-to-use example (a hero background)
```json
{
  "effect": { "style": "filaments", "filaments": { "strands": 60, "spread": 0.7 } },
  "amount": 100, "size": 1, "speed": 1,
  "pointer": { "mode": "push", "push": { "radius": 160 } },
  "scroll": "none",
  "placement": { "mode": "section" },
  "color_a": { "predefined": "", "custom": "#f6e9ff" },
  "color_b": { "predefined": "", "custom": "#a66bff" },
  "color_c": { "predefined": "", "custom": "#4b6bff" },
  "glow": "yes",
  "background": { "mode": "color", "color": { "color": { "predefined": "", "custom": "#0c0818" } } }
}
```

## Notes
- **Behind a section:** put it first in any column of the Section; it moves itself to the Section's edge at run time and lets clicks through. The text on top needs to read on `background` (dark by default), so use a dark Section band.
- `storm` without `images` shows plain coloured cards. Give it 5–40.
- Reduced motion shows one still frame; nothing is drawn off screen. Two per page at most.
- Not this element: a three.js particle sphere or a picture made of dots → `webgl_object`; an animated section background with no content of its own → the Backgrounds module.
