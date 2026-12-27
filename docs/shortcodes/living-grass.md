<!-- SPDX-License-Identifier: CC-BY-NC-SA-4.0 -->
# `living_grass` — Living Grass

A field of 3D grass drawn in WebGL (instanced blades, one draw call; WebGL2 or WebGL1 + `ANGLE_instanced_arrays`): wind gusts roll across it, the grass bends away from the pointer and springs back with a small overshoot, the far grass fades into the sky at the horizon (46% down the box). Needs Animation Engine 1.6.24+.

**A download** (Shortcodes Library, Animation Engine group; source `UnysonPlus-Library/shortcodes/living-grass/`). On a site without it, install it first: `describe_element` says so. Public page: `/animation-engine/living-grass`.

## Build rules
- One per page, as the hero or one strong section: it draws every frame while on screen.
- As a hero: `placement.mode` `background` inside a full-width section with a Min Height, the heading and buttons in the same section, heading in the top third (it stands on the sky; dark text reads best).
- For a product: `ground` `mound` and the product picture centred in the same section.
- Brand colours go on `base_colour` / `tip_colour`; keep the sky light.
- It is decorative (`aria-hidden`): put the meaning in real text.

## Atts
| key | type | default | value shape / choices | what it does |
|---|---|---|---|---|
| `ground` | select | `hills` | `flat` `hills` `mound` | Ground shape. |
| `blade_height` / `thickness` | slider | `1` / `1` | 0.4–2.5 | Blade size. |
| `density` | slider | `1` | 0.3–1.5 | Blade count multiplier. |
| `base_colour` / `tip_colour` | color-picker | `#1f4d1a` / `#9ccc4a` | `#rrggbb` | Root → tip gradient of each blade. |
| `variety` | slider | `0.5` | 0–1 | Per-blade colour spread. |
| `sky` | select | `sky` | `sky` `none` | `none` = transparent above the field. |
| `sky_top` / `sky_bottom` | color-picker | `#7fb8e6` / `#e8f1e0` | `#rrggbb` | Sky gradient; the far field fades into `sky_bottom`, or out to transparent when `sky` is `none` (1.0.1). |
| `wind` | slider | `0.5` | 0–1.5 | Lean; 0 = still air. |
| `wind_speed` | slider | `1` | 0.2–3 | |
| `pointer` | switch | `yes` | | Part the grass round the pointer. |
| `reach` | slider | `1` | 0.4–2.5 | Width of the parting. |
| `placement` | multi-picker | `{ "mode":"inline" }` | `{ "mode":"inline", "inline":{ "height":"520" } }` or `{ "mode":"background" }` | Inline block (px height) or fill the parent section behind its content. |
| `still` | upload | — | `{ "attachment_id":"12", "url":"…" }` | Shown without WebGL and to reduced-motion visitors. |
| `quality` | select | `auto` | `auto` `high` `medium` `low` | Blades: 60k / 32k / 14k × `density`; auto = high, or low on phones and weak devices. |

## Behaviour
- Starts when within 300px of the viewport; pauses off screen and when the tab is hidden; on the shared frame scheduler (`window.upwAnimRaf`).
- Adaptive: if most frames take longer than 1/38 s it draws 25% fewer blades (down to 30%).
- Reduced motion (and the AE "respect reduced motion" setting): one still frame, no loop, no pointer; with `still` set, the picture instead.
- No WebGL: the CSS sky/ground gradient (or `still`) stays.
- Classes: `.sc-grass`, `--inline` / `--background`, `is-grass-live`, `is-grass-still`; the host section gets `.sc-grass-host`.
