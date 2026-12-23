<!-- SPDX-License-Identifier: CC-BY-NC-SA-4.0 -->
# `loose_pieces` — Loose Pieces

Small turning things from one sheet (beans, petals, crisps): a wall of them bursts outwards when the page opens, then a few drift behind the content (small, sharp) and in front of it (large, blurred) and fade near words. Needs Animation Engine 1.6.22+. One per page.

**A download** (Shortcodes Library, Animation Engine group; source `UnysonPlus-Library/shortcodes/loose-pieces/`). On a site without it, install it first: `describe_element` says so. Sites that used it before Animation Engine 1.6.24 keep it.

## Build rules
- Place it anywhere in the page; it takes no room.
- **Sections must have no background colour of their own**, or the pieces behind the content are hidden. Colour the page, and change it with `scroll_color_shift` (scope `page`).
- List the sections with a lot to read in `places` with `front` 0.
- Words the pieces may cross: CSS class `upw-pieces-ok` on their container. The `h1` is not avoided by default.

## Atts
| key | type | default | value shape / choices | what it does |
|---|---|---|---|---|
| `sheet` | upload | — | `{ "attachment_id":"12", "url":"…" }` | See-through WebP/PNG, an even grid read row by row. Required. |
| `columns`, `rows` | slider | `1`, `1` | 1–20 | The grid. |
| `kinds` | slider | `1` | 1–12 | Different pieces, one after the other, each with the same number of cells (90 cells, 3 kinds = 30 turning steps each). |
| `burst` | switch | `yes` | `yes` `no` | |
| `burst_size` | slider | `160` | 40–400 px | |
| `back_count`, `back_min`, `back_max` | slider | `18`, `46`, `108` | 0–60; px | Behind the content. |
| `front_count`, `front_size`, `front_blur` | slider | `6`, `265`, `5` | 0–20; px; % of the piece | In front, near the sides. |
| `speed` | slider | `100` | 0–400 % | |
| `push` | switch | `yes` | `yes` `no` | The mouse pushes them aside. |
| `count_phone`, `size_phone` | slider | `55`, `65` | % of the numbers above | |
| `back`, `front` | slider | `85`, `100` | 0–100 % | Strength on the whole page. |
| `places` | addable-popup | `[]` | `[{ "section":"menu", "back":60, "front":0 }]` | Own strength per section (CSS ID or selector). |
| `avoid` | text | `''` | CSS selectors or `none` | Empty = `h2, h3, h4, p, li, dt, dd, table, form, .btn, button`. |
| `avoid_gap` | slider | `46` | 0–200 px | They fade within this distance of the words. |

## Ready-to-use example
```json
{ "type":"simple", "shortcode":"loose_pieces", "_items":[], "atts":{
  "sheet":{"attachment_id":"14","url":""}, "columns":10, "rows":9, "kinds":3,
  "places":[ { "section":"menu", "back":60, "front":0 }, { "section":"find-us", "back":90, "front":25 } ] } }
```

## Notes
- Reduced motion: no burst, a few still pieces. The burst plays only when the page opens at its top and starts together with a Travelling Picture. Without a burst the sheet loads after the page. From 1.0.1 the burst wall is drawn by a worker on its own canvas (OffscreenCanvas) where the browser allows it, else on the page as before.
- Clicks pass through; hidden from screen readers. Live Editor: still.
