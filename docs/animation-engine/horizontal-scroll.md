<!-- SPDX-License-Identifier: CC-BY-NC-SA-4.0 -->
# horizontal-scroll — Horizontal Scroll Section (Animation Engine)

Pins a **Section** or **Flexbox** while the page scrolls and translates its columns (panels) sideways — a gallery / timeline / feature-strip. It is **not** a node `fx` slot — it is injected into the **Section's / Flexbox's Animations tab** (inside the animation-stack organizer) as the `horizontal_scroll` att; Section and Flexbox only (`upw_anim_layout_tags()`). Requires the `animation-engine` extension ACTIVE (not in the core-only plugin zip — download + activate it under Unyson+ → Extensions). Pure `position:sticky` + one passive scroll listener, no library. Honours "reduce motion" (panels flow normally). Global on/off: Theme Settings → Animations → Effects.

## Effects / styles
One `multi-picker` (picker id **`mode`**, off = `off`). 15 styles, **all sharing the same two options**: `standard` · `reverse` · `snap` · `parallax` · `fade` · `coverflow` (Center Focus) · `blur` (Blur Focus) · `grow` (Grow In) · `arc` · `wave` · `zigzag` · `rotate3d` (3D Carousel) · `wall` (Perspective Wall) · `skew` (Velocity Skew) · `drag` (Drag / Flick).

## Value shape
```json
"horizontal_scroll": { "mode": "standard", "standard": {
  "panel_width": "80vw", "intensity": 0.5 } }
```

## Params
| key | type | default | notes |
|---|---|---|---|
| `panel_width` | select | `80vw` | `auto` (natural) / `60vw` (narrow) / `80vw` (wide) / `100vw` (full screen) |
| `intensity` | slider | `0.5` | 0–1; JS maps it to the style's magnitude (scale / tilt / skew / parallax) |

## Notes
- `panel_width: "100vw"` on a Flexbox runs edge to edge (AE 1.6.22+; earlier the Flexbox's side padding pushed the panels in). Give each panel its own side padding.
- `snap` marks the panel it is gliding to with `.upw-hs-at`; Scroll Color Shift chapters follow that (AE 1.6.22+).
- Build the Section with **2+ columns**, or a Flexbox with **2+ direct items**, as the panels. Flexbox items keep their width and gap; wrap and grid are laid out as one row. Give items a width (or set `panel`) or they may all fit and there is nothing to scroll.
- Emits `class="upw-hscroll"` + `data-hs-style` / `data-hs-panel` / `data-hs-intensity` on the section wrapper.
- Track-level styles (`standard`/`reverse`/`snap`/`wall`/`skew`/`drag`) run inside the core; the 9 per-panel styles add a small partial. Forces a wrapper when horizontal scroll is the section's only non-default setting.
