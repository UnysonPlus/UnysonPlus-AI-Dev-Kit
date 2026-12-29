# Ink Smoke (`ink_smoke`)

## What it is
A WebGL 2 stable-fluids simulation (curl, vorticity confinement, 22 pressure iterations, advection) drawn as ink into the section the element sits in: an opening bloom when the section first enters view, an optional ambient swirl every 3–6 s, and pointer stirring. Two ink colours (dense / thin), an opacity cap and a printed grain on the alpha. Needs Animation Engine 1.6.24+.

**A download** (Shortcodes Library, Animation Engine group; source `UnysonPlus-Library/shortcodes/ink-smoke/`). On a site without it, install it first: `describe_element` says so. Public doc: `/animation-engine/ink-smoke`.

## Notes / gotchas
- Drop it anywhere in the section: the marker takes no room; the script moves its `<canvas>` into the host (`fill: section` = closest `section, .fw-section, .fw-main-row, .fw-flexbox.fw-full-bleed`, else `.fw-flexbox`; `fill: column` = the column) and adds `sc-ink-host sc-ink-host--behind|over` (`isolation: isolate`; `position: relative` only if the host was static).
- `layer: behind` → canvas `z-index: -1` (above the host's own background, under its content; a classic section's absolutely-positioned overlay child still paints above it). `over` → `z-index: 50` inside the host. `pointer-events: none` always; the pointer listener is on the host.
- Bloom positions are % from the left / top of the host. Phone values (`< 800px` wide at load) replace them; phones also use SIM 96 / DYE 512 instead of 128 / 1024.
- Pauses off screen (IntersectionObserver). Reduced motion (AE setting respected) → bloom + 40 steps → one still frame, no pointer. No WebGL 2 / no `EXT_color_buffer_float` / shader failure → canvas hidden (`is-off`), nothing drawn.
- Resizes (ResizeObserver) only when the host changes by more than 80 px, then re-blooms smaller. Very tall/wide hosts clamp the grid's long side at 2.5×.
- One per section.

## Options
| id | type | default | choices | notes |
| --- | --- | --- | --- | --- |
| `layer` | select | `behind` | `behind` `over` | |
| `fill` | select | `section` | `section` `column` | |
| `dense` / `thin` | color-picker | `#141ab8` / `#3847ff` | | Thick ink / feathered edges. |
| `opacity` | slider | `90` | 20–100 | Alpha cap, %. |
| `grain` | slider | `38` | 0–80 | Printed speckle, %. |
| `fade` | select | `normal` | `slow` `normal` `quick` | Dye dissipation .3 / .55 / .95. |
| `bloom` | switch | `yes` | | Opening burst. |
| `bloom_x` / `bloom_y` | slider | `52` / `44` | 0–100 | % from left / top. |
| `strength` | slider | `100` | 10–150 | Bloom size and force; ~45 for a corner accent. |
| `phone_x` / `phone_y` / `phone_strength` | slider | `52` / `44` / `100` | | Phones. |
| `pointer` | switch | `yes` | | Pointer stirs it. |
| `drift` | switch | `yes` | | Ambient swirl every 3–6 s. |

## Example
```json
{ "type": "simple", "shortcode": "ink_smoke", "atts": { "layer": "over", "bloom_x": 52, "bloom_y": 44, "phone_x": 80, "phone_y": 20, "phone_strength": 60 } }
```
A small corner accent behind a closing section: `{ "layer": "behind", "drift": "no", "bloom_x": 86, "bloom_y": 30, "strength": 45, "phone_x": 92, "phone_y": 16, "phone_strength": 30 }`.
