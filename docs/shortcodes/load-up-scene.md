<!-- SPDX-License-Identifier: CC-BY-NC-SA-4.0 -->
# `load_up_scene` — Load-up Scene

A 3D driveway as the page's backdrop: visitors click or throw things into a trailer and the price adds up; scrolling loads the rest, drives past the towns, and ends on an empty driveway with painted words. For junk removal, moving, storage, hire. One per page.

**A download** (Shortcodes Library, Animation Engine group, about 5 MB; source `UnysonPlus-Library/shortcodes/load-up-scene/`). Needs Animation Engine 1.6.24+.

## Build rules
- Place it anywhere in the page; it takes no room. It follows sections by **CSS ID**, in this order: `grab_section` (one screen, top of the page), `climb_section`, `drive_section`, ordinary sections **with** a background, `end_section`.
- The four followed sections have **no background of their own** and hold their content in **one Flexbox**. Don't set their height: the `*_length` options do.
- An empty ID leaves that part out.
- Room at the top of a followed part comes from its **section padding** (moved onto the content that stays on screen while the 3D runs, 1.0.6). Don't add padding to the inner Flexbox for the header; if the Flexbox has its own padding, that wins.
- Keep the words over the wall readable on `color_wall`: it is behind the page while the 3D loads.

## Words that follow the visitor
- `{total}`, `{things}`, `{last thing}`, `{load}` anywhere in the page's text become live values. Written as-is: `\{total}` (backslash), inside `code`/`kbd`/`pre`/`samp`, or inside `.no-loadup` (1.0.2+).
- Links to `#load-all` / `#load-none` take everything / put it all back.
- CSS classes `upw-when-picked` / `upw-when-empty` show an element only after / before the first pick.
- Page builder previews and Live Editor (1.0.1+): tokens display as their first-view words (`data-loadup-word` spans, on screen only; saved text keeps the braces). Live Editor only: `upw-when-picked` items are faint, and the fallback buttons are hidden.

## Atts
| key | type | default | value shape / choices | what it does |
|---|---|---|---|---|
| `things` | addable-popup | 13 supplied | `[{ "name":"Sofa", "price":"75", "model":"sofa", "file":[], "height":"", "place":"", "place_phone":"" }]` | 5 to 15. Order = loading order. |
| ↳ `model` | select | `boxes` | `sofa armchair chair mattress cabinet bookshelf fridge stove washer tv boxes bags tyres own` | `own` uses `file`. |
| ↳ `file`, `height` | upload, text | — | a `.glb` under 500 KB; metres | Kept within 3.4 × 1.4 m. |
| ↳ `place`, `place_phone` | text | `''` | `"-3.1, -2.3, 5"` = metres right, metres forward, degrees | Empty = placed automatically. |
| `base` | text | `60` | number | Starting price, added with the first thing. |
| `currency`, `currency_pos` | text, select | `$`, `before` | `before` `after` | |
| `grab_section`, `climb_section`, `drive_section`, `end_section` | text | `''` | a CSS ID without `#` | |
| `climb_length`, `drive_length`, `end_length` | slider | `4.3`, `6.2`, `2.8` | screens | Scroll length of that part. |
| `text_none`, `text_some`, `text_every` | text | English | `{list}` in `text_some` | What `{things}` says. |
| `text_load0` … `text_load3` | text | English | | What `{load}` says: empty to full. |
| `text_last0`, `text_picked`, `text_all` | text | English | | What `{last thing}` says before loading. |
| `towns` | textarea | `''` | one per line, up to 24 | 3D letters in the heading font. |
| `paint`, `door_text` | textarea | `''` | 1–2 lines | Painted on the last driveway; on the truck's door. |
| `door_image` | upload | — | `{ "attachment_id":"12", "url":"…" }` | A logo on the white door. |
| `color_wall`, `color_door`, `color_trailer`, `color_stripe`, `color_sky` | color-compact | — | `{ "predefined":"", "custom":"#0f6b5c" }` | |
| `start` | select | `load` | `load` `action` | `action` = a still picture until the visitor's first move, tap or scroll: no blocking time and nothing 3D downloaded before it. Use it where the speed score matters. Turns `opening` off. With other `things` or colours, set matching `poster` pictures. |
| `opening` | switch | `yes` | `yes` `no` | The garage opens and everything tumbles out. |
| `poster`, `poster_phone` | upload | supplied | | Still picture without 3D, in the editors, and before the scene with `start: action`. 1920 × 2133 and 900 × 2250 match the scene's camera at every screen size (wide: bottom edge fixed; phones: 63.5% down). |

## Ready-to-use example
```json
{ "type":"simple", "shortcode":"load_up_scene", "_items":[], "atts":{
  "grab_section":"top", "climb_section":"price", "drive_section":"towns", "end_section":"call",
  "towns":"Northfield\nEaston\nMillbrook", "paint":"(555) 010-0100", "door_text":"Your name" } }
```

## Notes
- Without 3D: the still picture, with the things as buttons under it; the price still works. Reduced motion: no opening, nothing flies.
- The price is a guide only; nothing is sent. Say on the page when the final price is agreed.
- Filter `fw_shortcode_load_up_scene_models`: the folder (ending in `/`) its models come from.
