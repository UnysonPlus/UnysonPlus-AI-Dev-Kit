<!-- SPDX-License-Identifier: CC-BY-NC-SA-4.0 -->
# `travelling_picture` — Travelling Picture

One see-through picture sequence fixed on screen down the whole page: between stops tied to sections it moves, grows and plays its film with the scroll. Optional entrance and steam. Needs Animation Engine 1.6.22+. One per page. For a film inside one section use `image_sequence`.

**A download** (Shortcodes Library, Animation Engine group; source `UnysonPlus-Library/shortcodes/travelling-picture/`). On a site without it, install it first: `describe_element` says so. Sites that used it before Animation Engine 1.6.24 keep it.

## Build rules
- Place it anywhere in the page; it takes no room and its layer moves into the page's content. Give every section it reacts to a `css_id`.
- Stops go in page order. Between two stops the film runs evenly and the place and size ease. Same `x y size` on two stops = it waits there while the film plays.
- After the last stop's section it scrolls away with the page.
- Leave free room for it in each section at that stop. Phone values apply up to 767 px; check 768–1024 too.
- Depth, back to front: Loose Pieces at the back, the page's content, this picture, `.upw-in-front`, Loose Pieces in front. A pinned section is one layer (all in front or all behind). `upw-in-front` goes on a container without a background colour.
- Page colour changes: `scroll_color_shift` with scope `page`, not section backgrounds, when Loose Pieces are used too.

## Atts
| key | type | default | value shape / choices | what it does |
|---|---|---|---|---|
| `frames_zip` | upload | — | `{ "attachment_id":"12", "url":"…" }` | Zip of see-through WebP/PNG pictures named in order, up to 600. One is allowed. Required. |
| `phone_zip` | upload | — | same | Lighter film for phones (aim for 2 MB or less). |
| `alt` | text | `''` | | Empty = decoration. |
| `arrive_zip`, `arrive_phone_zip` | upload | — | same | Played once on opening; must end where the film begins. |
| `arrive_from` | slider | `100` | 0–100 % | Size it grows from. 100 and no `arrive_zip` = no entrance. |
| `arrive_time` | slider | `1.75` | 0.3–6 s | |
| `stops` | addable-popup | `[]` | `[{ "section":"menu", "at":0, "nudge":0, "picture":"147", "x":79, "y":52, "size":96, "x_phone":"", "y_phone":"", "size_phone":"", "on":"all" }]` | Required. `section` = CSS ID or selector, empty = whole page. `at` = % through it (0 = top at the top of the screen, 100 = bottom at the bottom; the pin's start and end for pinned sections). `nudge` = screens later (negative = earlier). `picture` = number from 1, or `"25%"`. `x y` = centre in % of the screen. `size` 100 = about the screen's height, or its width on a narrow one. `*_phone` text, empty = same. `on`: `all` `desktop` `phone`. |
| `smooth` | switch | `yes` | `yes` `no` | Catches up softly with the scroll. |
| `bob` | slider | `6` | 0–40 px | Idle float; settles at the last stop. |
| `steam` | switch | `no` | `yes` `no` | |
| `steam_until` | text | `''` | picture number or % | Thins out before it. |
| `steam_color` | color-picker | `#fff4e6` | hex | |
| `steam_y`, `steam_width` | slider | `20`, `26` | -50–60 % above the middle; 4–90 % of the picture | |

## Ready-to-use example
```json
{ "type":"simple", "shortcode":"travelling_picture", "_items":[], "atts":{
  "frames_zip":{"attachment_id":"12","url":""}, "phone_zip":{"attachment_id":"13","url":""}, "alt":"A pale blue coffee cup",
  "arrive_from":12, "steam":"yes", "steam_until":"60%",
  "stops":[
    { "section":"", "at":0, "nudge":0, "picture":"1", "x":50, "y":57, "size":98, "x_phone":"53", "y_phone":"62", "size_phone":"128", "on":"all" },
    { "section":"menu", "at":0, "nudge":0, "picture":"50%", "x":79, "y":52, "size":96, "x_phone":"62", "y_phone":"27", "size_phone":"115", "on":"all" },
    { "section":"find-us", "at":60, "nudge":0, "picture":"100%", "x":50, "y":49, "size":150, "x_phone":"50", "y_phone":"47", "size_phone":"172", "on":"all" } ] } }
```

## Notes
- Reduced motion and no JavaScript: one still picture at the first stop that scrolls away with the page; the rest of the film is not loaded.
- The entrance plays only when the page opens at its top. It starts together with the Loose Pieces burst. `<html>` has `upw-arriving`, then `upw-arrived`; scripts use `window.upwArrival.go( fn )`.
- Clicks pass through. Live Editor: no entrance, no float.
