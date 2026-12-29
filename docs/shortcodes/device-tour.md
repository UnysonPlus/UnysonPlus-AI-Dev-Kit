# Device Tour (`device_tour`)

## What it is
App screenshots in a laptop, browser window or phone frame (drawn in HTML/CSS). The tall screenshot scrolls inside the frame; numbered marks (`top%, left%` on the screenshot) light up with a matching numbered list beside the frame. 1–5 screens follow each other, with tabs. Modes: `scroll` (pinned with `position: sticky`; the page scroll drives screen after screen, each top → bottom), `auto` (scrolls itself while in view, pauses on hover, stops for good on a click), `still` (native scroll inside the frame). Needs Animation Engine 1.6.24+.

**A download** (Shortcodes Library, Animation Engine group; source `UnysonPlus-Library/shortcodes/device-tour/`). On a site without it, install it first: `describe_element` says so. Public doc: `/animation-engine/device-tour`.

## Notes / gotchas
- Screenshots: the whole app page, tall. ~1440 wide for laptop / browser (frame 16:10), 780 wide (390 @2x) for phone (9:19.5). Same width for every screen of a tour. Use demo data only.
- `callouts`: one per line, `down, across | Title | sentence` (both in %). One number = centred across. Sorted by `down` and numbered across all screens.
- Active callout = the one nearest 45% down the visible screen, in every mode.
- `scroll` mode: track height = `100svh - top + length × screens` (svh); frame width is capped by the screen height. Steps / tabs are `#screen` links; the script stops their click from reaching a theme's smooth `#` scroller (it otherwise scrolls back to the screen's anchor).
- Phones (≤ 900 px) in `scroll` mode: the list is visually hidden and `.sc-dvt__cap` shows the current callout. `list: no` does the same at every size (the `<ol>` stays for screen readers).
- Reduced motion → always `still`. No JS → `still`-like frame, all marks shown, tabs and steps open their screen through `:target`.
- Screens 2+ carry `data-src` / `data-srcset` / `data-sizes` on `img[data-defer]` (hidden) plus a `<noscript>` copy; loaded 1.5 s after the tour nears the viewport, or when shown.

## Options
| id | type | default | choices | notes |
| --- | --- | --- | --- | --- |
| `screens` | addable-popup | `[]` | 1–5 of `{ image, alt, name, address, callouts }` | `image` is an upload value `{ attachment_id, url }`; `alt` empty = saved alt; `address` empty = the global one. |
| `device` | select | `laptop` | `laptop` `browser` `phone` | |
| `finish` | select | `dark` | `dark` `silver` | |
| `address` | text | `app.example.com` | | Browser bar. |
| `width` | slider | `860` | 320–1400 | Max frame width (phone ≤ 340). |
| `mode` | select | `scroll` | `scroll` `auto` `still` | |
| `length` | slider | `200` | 100–500 | `scroll`: page scroll per screen, % of the screen height. |
| `seconds` | slider | `12` | 4–40 | `auto`: time per screen. |
| `top` | slider | `80` | 0–200 | `scroll`: room kept for a fixed header. |
| `kicker` / `title` / `title_tag` / `intro` | text / text / select / textarea | `Product tour` / `Everything in one place` / `h2` / `''` | | Heading; empty = none. |
| `list` | switch | `yes` | | Off = caption under the frame. |
| `side` | select | `right` | `right` `left` | |
| `list_label` | text | `What the screen shows` | | `aria-label` of the list. |
| `accent` | color | `#2563eb` | | Marks + active step. |
| `text_color` / `muted` | color | `''` | | Empty = inherit / inherit at 75%. |
| `screen_bg` | color | `#ffffff` | | Behind a short screenshot. |

## Example
```json
{ "type": "simple", "shortcode": "device_tour", "atts": {
  "mode": "scroll", "device": "laptop", "title": "Everything in one place",
  "screens": [
    { "image": { "attachment_id": 486, "url": "…/dashboard.webp" }, "name": "Overview",
      "callouts": "14, 30 | Live numbers | Updated every minute.\n40, 50 | One clear chart | This month against the last." },
    { "image": { "attachment_id": 487, "url": "…/orders.webp" }, "name": "Orders",
      "callouts": "6, 12 | Orders | Every order, newest first." }
  ] } }
```
