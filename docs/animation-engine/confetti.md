<!-- SPDX-License-Identifier: CC-BY-NC-SA-4.0 -->
# confetti — Confetti Burst (Animation Engine)

Fires a celebratory Canvas 2D particle burst from an element on a trigger. It is **not** an `fx`-block slot — it is appended to every element's **Animations tab** as the top-level `confetti` att (`sc_animation_fields`). Requires the `animation-engine` extension ACTIVE (not in the core-only plugin zip — download + activate it under Unyson+ → Extensions). One shared full-viewport `<canvas>`, no library. Honours "reduce motion" (no burst); global on/off: Theme Settings → Animations.

## Effects / styles
One `multi-picker` (picker id **`style`**, off = `none`). 26 styles across four tabbed groups; **all styles share one option group**:

- **Classic:** `confetti` · `stars` · `fireworks` · `streamers` · `hearts` · `snow`
- **Realistic & Foil:** `realistic` · `foil_gold` · `foil_silver` · `rose_gold` · `holographic` · `triangles` · `hexagons` · `money` · `serpentine`
- **Nature:** `sakura` · `autumn_leaves` · `realistic_snow` · `rain`
- **Glow & Sparkle:** `glitter` · `bokeh` · `fairy_dust` · `fireflies` · `embers` · `champagne` · `bubbles`
- **Bursts (roadmap 5b):** `burst_mix` · `burst_ring` · `burst_sparks` · `burst_lines` · `burst_confetti`; their OWN
  option group (below), not the shared one.

## Value shape
```json
"confetti": { "style": "confetti", "confetti": {
  "trigger": ["view"], "count": 90, "spread": 70, "power": 45,
  "duration": 3, "palette": "brand", "replay": "no" } }
```

## Params
| key | type | default | notes |
|---|---|---|---|
| `trigger` | image-picker (multi) | `["view"]` | any of `view` (scroll into view) / `click` / `load` / `hover` |
| `count` | slider | `90` | particle count (20–400) |
| `spread` | slider | `70` | fan-out degrees (20–360; 360 = all directions) |
| `power` | slider | `45` | initial launch velocity (15–100) |
| `duration` | slider | `3` | particle lifetime seconds (1–7) |
| `palette` | select | `brand` | `brand` / `rainbow` / `gold` / `pastel` / `mono` / `silver` / `natural` (used by colour-flexible styles; themed styles carry own colours) |
| `replay` | switch | `no` | re-fire on every re-entry (view trigger) |

### Burst params (`burst_*` styles)
| key | type | default | notes |
|---|---|---|---|
| `trigger` | image-picker (multi) | `["click"]` | as above |
| `count` | slider | `10` | rays / sparks (3–60); `burst_confetti` throws 3× pieces |
| `size` | slider | `70` | reach in px (10–400) |
| `duration` | slider | `0.6` | seconds (0.15–3) |
| `thickness` | slider | `3` | ring / line width, spark size (1–16) |
| `palette` | select | `brand` | as above |
| `colour` | rgba-color-picker | `''` | one colour for the whole burst (overrides `palette`) |

Group options save **flat** under the style key: `"confetti": { "style": "burst_mix", "burst_mix": { "trigger": ["click"],
"count": 12, "size": 80, … } }`. Emitted as `data-cf-style` + `data-cf-trigger` + `data-cf-palette` + `data-bf-n` /
`-r` / `-d` / `-w` (+ `data-bf-colors` JSON when `colour` is set).

Runtime: `fireBurst()` in `confetti.js` (time-based, eased, drawn on the shared canvas inside the same `step()` loop;
each burst re-reads its element's rect every frame). Public: `window.upwBurst( el, { k, n, r, d, w, c } )` (`c` = an
array of colours or a palette key); the Interactions **Burst** step (`a: 'burst'`, `bk bn br bc`) calls it, and
`interactions-render.php` enqueues this runtime (`upw_anim_use_asset( 'confetti', 'burst_mix' )`) when a page has one.

## Notes
- Emits `class="sc-confetti"` + `data-cf-style` / `data-cf-trigger` (space-joined) / `data-cf-count` / `data-cf-spread` / `data-cf-power` / `data-cf-duration` / `data-cf-palette` / `data-cf-replay` on the wrapper.
- Trigger tolerates a legacy scalar save; empty → `["view"]`. Forces an element wrapper when confetti is the only non-default setting.
- One on-demand script serves all 26 styles.
