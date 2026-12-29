# Integrations Hub (`integrations_hub`)

## What it is
A "works with" diagram: your logo in the middle, 2–16 connected apps around it, each joined by an SVG line. On first view the tiles pop in staggered and the lines draw out from the middle; pulses then run along each line (app → middle). Hover / focus on a tile shows its name and lights its line. Needs Animation Engine 1.6.24+.

**A download** (Shortcodes Library, Animation Engine group; source `UnysonPlus-Library/shortcodes/integrations-hub/`). On a site without it, install it first: `describe_element` says so. Public doc: `/animation-engine/integrations-hub`.

## Notes / gotchas
- All places and paths are computed in PHP (`views/view.php`) in a 1000-wide viewBox: `orbit` ≤ 8 apps = one ring (r 360, tile 15% of width); ≥ 9 = inner ring of round(n·0.4) at r 235 + outer ring at r 430, offset half a step (tile 11%). `sides` = left column x 90 / right x 910, box height max(420, 110·rows+60), tile 9%.
- `sides` also renders the ring places (`--rx/--ry`) and a second SVG (`.sc-ihub__lines--ring`); a container query (≤ 560 px of hub width) swaps to them. The hub is `container-type: inline-size`; tiles and initials are sized in `cqw`.
- Markup without the script: a real `<ul>` of tiles (links when a URL is set), SVG lines visible, no motion. JS adds `is-js` (entrance gating), `is-in` / `is-on` via IntersectionObserver (threshold 0.3), `is-paused` off screen, and `is-lit` on the hovered/focused tile's `data-i` lines.
- Reduced motion (AE setting respected) → no `is-js`, no pulses, no entrance; hover still lights lines.
- Logo `alt` is empty on tiles (the name is the accessible text); the centre is `role="img"` with `aria-label` = `logo_alt`.

## Options
| id | type | default | choices | notes |
| --- | --- | --- | --- | --- |
| `logo` | upload | — | | Middle mark. Empty → initials of `logo_alt`. |
| `logo_alt` | text | `Your app` | | Accessible name of the middle. |
| `apps` | addable-popup | 6 sample apps | | Items: `logo` (upload), `name`, `url`, `new_tab` (`yes`/`no`). 16 max. |
| `layout` | select | `orbit` | `orbit` `sides` | |
| `width` | slider | `640` | 280–1200 | Max width, px. |
| `lines` | select | `curved` | `curved` `straight` | |
| `tile` | select | `card` | `card` `circle` `plain` | |
| `names` | select | `hover` | `hover` `always` | |
| `pulses` | select | `loop` | `loop` `once` `off` | |
| `entrance` | switch | `yes` | | |
| `accent` | color-picker | `#2563eb` | | Pulses, lit line, centre glow. |
| `line` | color-picker | `#cbd5e1` | | |
| `tile_bg` / `centre_bg` | color-picker | `#ffffff` / empty | | Empty centre = tile colour. |
| `text` | color-picker | empty | | Names and initials; empty = inherit. |
