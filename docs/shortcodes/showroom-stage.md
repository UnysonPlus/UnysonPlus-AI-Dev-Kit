<!-- SPDX-License-Identifier: CC-BY-NC-SA-4.0 -->
# `showroom_stage` — Showroom Stage

A first screen for anything shown in a room (cars, boats, furniture, bikes, pianos): 2–8 photos of the **same room from the same camera** with a different product in each, shown one at a time full-bleed, picked from a frosted bar of named picks at the bottom. The bar auto-advances (a progress line fills under the current pick) until the visitor picks, then holds. Optional muted clip per pick (desktop only). Holds the page heading (small line + title with an `<em>` second line) over a top/bottom shade. Openings: `none`, `settle` (1.12 → 1 scale), `doors` (beige loader counting to 100% while the first photo loads, then two tinted glass doors with the brand word etched across them slide apart). Needs Animation Engine 1.6.24+.

**A download** (Shortcodes Library, Animation Engine group; source `UnysonPlus-Library/shortcodes/showroom-stage/`). On a site without it, install it first: `describe_element` says so. Public doc: `/animation-engine/showroom-stage`.

## Build rules
- Put it first on the page, in a section with no top/bottom spacing; `title_tag` stays `h1` there (it is the page heading). `full_width: yes` (default) breaks out of a boxed section to the window edges (minus the scrollbar).
- The photos crossfade, so they must line up: same room, camera, light; only the product changes. First photo = LCP (eager, `fetchpriority="high"`). Since 1.0.4 the others carry `data-src` / `data-srcset` / `data-sizes` on a `<picture data-defer>` (hidden) plus a real copy in `<noscript>`; the script swaps them in 1.7 s after the stage opens, on a pick's `pointerenter` / `focus`, 1 s before the auto-advance, and in `show(i)` (`loading="lazy"` alone did not hold them back: the stacked shots sit in the viewport). ~2400×1340 desktop, optional `image_phone` ~1200 wide (a `<picture>` source at ≤ 820 px).
- `opening: doors` only once a page, on the first screen. The loader + doors are moved to the end of `<body>` by an inline line (so they cover the site header) and open by themselves after 7 s even if the script never runs. Reduced motion: no opening. Since 1.0.1 the doors open as soon as the first photo has decoded (`img.decode()`, no minimum wait), the loader bar moves with `transform`, and the veil is removed after opening (1.65 s since 1.0.3, when the glass fades out while the doors slide).
- Clips (`video`, mp4/webm) play only for the showing pick, only > 820 px wide, never with reduced motion; loaded when first needed. Keep them small.
- Phones (≤ 820 px): the whole photo at `phone_photo`% of the screen height, centred, masked to fade into `phone_bg` top and bottom; picks become a 2×2 grid; no clips.
- Picks are links to `#<id>-p<n>` (no JS: the first photo shows, a link shows its photo through `:target`); the script makes them `role="tab"` (arrows / Home / End, a keyboard or click choice holds), photos `role="tabpanel"`, inactive ones `aria-hidden`. Auto-advance pauses off screen and in a hidden tab; none with reduced motion.
- For one product turnable in 3D use `model_viewer`; a product line on a coloured stage is `product_stage`; uncovering one product on click is `cover_reveal`.

## Atts
| key | type | default | value shape / choices | what it does |
|---|---|---|---|---|
| `rows` | addable-popup | `[]` | 2–8 of `{ image, image_phone, alt, video, name, note, link }` | `image` / `image_phone` / `video` are upload values `{ attachment_id, url }`; `alt` empty = the image's saved alt; `link` empty = no link. |
| `seconds` | slider | `7` | 3–20 | Per pick (`--shst-t`). |
| `auto` | switch | `yes` | | Move on by itself. |
| `picker` | switch | `yes` | | The frosted bar. |
| `pick_label` | text | `Choose one to see it in the room` | | Bar's `aria-label`. |
| `focus` | slider | `62` | 0–100 | `object-position` y %. |
| `kicker` | text | `The house · open daily` | | Small line; empty = none. |
| `title` | text | `Welcome to the <em>house.</em>` | `em` `br` `strong` `span` allowed | `<em>` = second line (block) in `em_color`. |
| `title_tag` | select | `h1` | `h1` `h2` `p` | |
| `title_size` | slider | `88` | 32–140 px | Max size; `clamp(…, 5.6vw, size)`. |
| `top` | slider | `118` | 24–260 px | Space above the heading (clear an overlay header). |
| `text_color` / `em_color` | color | `#ffffff` / `#f1d7c6` | | Beat theme heading / paragraph / link colours (1.0.2). |
| `shade` | slider | `60` | 0–100 | Top/bottom shade strength (60 = the default gradient). |
| `opening` | select | `settle` | `none` `settle` `doors` | |
| `speed` | select | `normal` | `normal` `quick` | 1.0.5+. `quick` = `sc-shst--quick` + `sc-shst__veil--quick`: doors .75 s, glass fade .7 s, copy by ~1 s, veil removed at 900 ms (1650 normal). Use `quick` on a page tuned for PageSpeed. |
| `brand` | text | `SHOWROOM` | | Doors: loader word, split across the two doors. |
| `loader_bg` / `loader_ink` / `door_tint` | color | `#e7ddcd` / `#141416` / `#1e2428` | | Doors only. |
| `height` | slider | `100` | 50–100 % of the screen | `svh`. |
| `min_height` | slider | `640` | 360–1000 px | |
| `full_width` | switch | `yes` | | Break out to the window edges. |
| `phone_photo` | slider | `50` | 30–80 % | Phone photo height. Also sets the photos' `sizes` on phones (`calc(<n>vh * ratio)`); every photo and phone photo gets a `srcset` from its attachment's sizes (1.0.1+). |
| `phone_bg` | color | `#1d1a17` | | Behind the photo (all sizes; seen on phones). |

## Example
```json
{ "type": "simple", "shortcode": "showroom_stage", "atts": {
  "rows": [
    { "image": { "attachment_id": "473", "url": "…/stage-white.webp" }, "video": { "attachment_id": "480", "url": "…/turn-white.mp4" }, "name": "Lumen GT", "note": "Grand tourer · 680 km", "alt": "A pearl white grand tourer on the turntable" },
    { "image": { "attachment_id": "474", "url": "…/stage-blue.webp" }, "name": "Nocturne", "note": "Sports coupe · 2.9 s", "alt": "A midnight blue coupe on the turntable" }
  ],
  "kicker": "The house · open daily", "title": "Welcome to the <em>house of Aurovane.</em>",
  "opening": "doors", "brand": "AUROVANE", "pick_label": "Choose a car for the turntable" } }
```
