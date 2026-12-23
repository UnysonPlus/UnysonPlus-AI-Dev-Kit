<!-- SPDX-License-Identifier: CC-BY-NC-SA-4.0 -->
# `hold_spray` — Hold to spray

A button the visitor holds to try a product: each press puffs mist from a nozzle point in the picture towards the viewer, the picture shows the button going down (pressed pictures), a big number counts the presses down with a changing line under it, and an optional glass empties (level pictures laid over one area of the photo). Over the **last picture of a Scrollytelling Stage film** (image-sequence or image backdrop), or over the element's own **still picture**. Needs Animation Engine 1.6.34+ (the Stage publishes `__storyFilm`).

**A download** (Shortcodes Library, Animation Engine group; source `UnysonPlus-Library/shortcodes/hold-spray/`). On a site without it, install it first: `describe_element` says so.

## Build rules
- In a Stage: put it in the **last** scene, leave `picture` empty, and end the backdrop film on the product. The pressed pictures continue that film (same size, same camera).
- Alone: set `picture` (+ `picture_phone`); the controls sit on the picture (under it on phones).
- Nozzle and glass positions are in the picture, not the screen: `nozzle_*` in %, `glass_x/y` in the photo's own pixels (full-size film frame). Give phone values when the phone film / still differs.
- `empty_at` < `full` when part of the glass is hidden (the last visible level comes early).
- Lines: `from | text` per row; `{left}`, `{used}`, `{ml}` (left × `ml`, 1 decimal).

## Atts
| key | type | default | value shape / choices | what it does |
|---|---|---|---|---|
| `label` | text | `Hold to spray` | | Button. One press at once, then every 0.42 s while held; Space/Enter too. |
| `button_preset` | button-style-picker | `''` | Theme button preset class(es), e.g. `btn-silk btn-lg` | None = plain `.btn` (`sc-hspray__hold--plain`, dark text in a Stage scene). |
| `full` | slider | `90` | 1–500 | Counts down from this. |
| `ml` | text | `0.1` | number | For `{ml}`. |
| `lines` | textarea | 8 rows (perfume) | `N \| text` per line | Line under the number. |
| `again` | text | `Fill it up again` | | Refill button (after the first press); empty = none. Refills in ~1 s. |
| `shop_text` / `shop_url` | text | `''` | | Optional link, shown at zero. |
| `layout` | select | `split` | `split` `stack` | Split = button left, number right, gap in the middle. Phones stack. |
| `gap` | slider | `34` | 0–70 % | Split gap for the product. |
| `picture` / `picture_phone` | upload | | image | Still picture (not in a Stage). |
| `alt` | text | `''` | | Empty = Media Library alt. |
| `ratio` | select | `own` | `own` `screen` `fill` | Still only. |
| `pressed` / `pressed_phone` | multi-upload | `[]` | images | Pictures after the last one (usually 3). |
| `pressed_zip` / `pressed_phone_zip` | upload | | `.zip` | Used when the list is empty (name order, via the engine's frame-zip helper). |
| `nozzle_x` / `nozzle_y` | slider | `50` / `20` | 0–100 % of the picture | Mist origin. |
| `nozzle_x_phone` / `nozzle_y_phone` | slider | `50` / `30` | | Phone pictures. |
| `mist_colour` | rgba-color-picker | `rgba(255,255,255,1)` | | |
| `mist_amount` | slider | `1` | 0.2–3 | Particles per press. |
| `mist_size` | slider | `1` | 0.3–2 | Cloud reach. |
| `glass_zip` / `glass_phone_zip` | upload | | `.zip` | Level pictures, full → empty, same size. Optional. |
| `glass_x` / `glass_y` (+ `_phone`) | text | `0` | photo px | Top-left of the level area. |
| `empty_at` | slider | `31` | 1–500 | Presses until the last level picture. |

## Ready-to-use example
```json
{ "type":"simple", "shortcode":"hold_spray", "_items":[], "atts":{
  "label":"Hold to spray", "full":90, "ml":"0.1", "layout":"split", "gap":34,
  "pressed_zip":{"attachment_id":"768","url":"…/pressed.zip"},
  "pressed_phone_zip":{"attachment_id":"769","url":"…/pressed-phone.zip"},
  "nozzle_x":49.8, "nozzle_y":19.9, "nozzle_x_phone":49.6, "nozzle_y_phone":31.6,
  "glass_zip":{"attachment_id":"770","url":"…/levels.zip"}, "glass_x":"690", "glass_y":"340",
  "glass_phone_zip":{"attachment_id":"771","url":"…/levels-phone.zip"}, "glass_x_phone":"330", "glass_y_phone":"650",
  "empty_at":31, "shop_text":"Buy a refill", "shop_url":"/shop/refills/" } }
```
Place it as the last scene's only item in a Stage section: `"scrollytelling":{"mode":"crossfade","crossfade":{"layout":"stage","backdrop":{"source":"sequence","sequence":{"url_pattern":"…/%d.webp","count":"48","pad":"3","fit":"cover","phone_frames":{…zip…}}}}}`.

## Notes
- Also takes the shared **Advanced** tab (`css_class`, `css_id`, `css_style`, position…) on its own outer tag.
- Markup: `.sc-hspray[data-hspray=base64 JSON]` > (`.sc-hspray__stage > picture > img.sc-hspray__img` when still) + `.sc-hspray__ui` > `.sc-hspray__press > button.sc-hspray__hold` and `.sc-hspray__count[aria-live]` > `.sc-hspray__left`, `p.sc-hspray__line`, `button.sc-hspray__again`, `a.sc-hspray__shop`. Canvases `canvas.sc-hspray__layer` (pressed + level) and `canvas.sc-hspray__mist` go into the Stage's `.upw-story-backdrop` (or the still's stage).
- States: `is-hs-ready`, `is-hs-film`, `is-hs-down`, `is-hs-used`, `is-hs-empty`. Event `upw:hold-spray` (bubbles) `detail { used, left }`.
- Stage link (AE 1.6.34): reads `section.__storyFilm` `{wrap, fit, count, index, size, atEnd, hold, repaint()}` and listens for `upw:story-frame`. Button works from `restFrom` (the first of any trailing copies of the last picture) to the end; scrolling back fills the glass first while `hold` keeps the film on its last picture. Pressed + level pictures load once the film is half way.
- Reduced motion: no mist / pressed pictures; number, line and level change at once. A Stage under reduced motion is plain (no film) → it just counts. No JS / builder / Live Editor: still picture + number, no button.
- A still with no phone version keeps the wide pressed / level sets on phones (`stillP`).
