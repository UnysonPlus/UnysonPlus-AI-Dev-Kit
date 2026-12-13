<!-- SPDX-License-Identifier: CC-BY-NC-SA-4.0 -->
# `hover_image_list` — Hover Image List

A list of big names; pointing at one brings its picture in beside the pointer (or at the right of the list). On touch screens each picture sits beside its name. **Requires the `animation-engine` extension (1.5.79+).** Leaf node: `{ type:'simple', shortcode:'hover_image_list', _items:[], atts:{…} }` — plus the shared wrapper blocks documented in `README.md`.

## atts
| key | type | default | value shape / choices | what it does |
|---|---|---|---|---|
| `source` | multi-picker | `{"from":"items"}` | see below | Where the names come from. |
| `tag` | select | `h3` | `h2` `h3` `h4` `p` | The tag of each name. |
| `numbers` | switch | `no` | `yes` \| `no` | 01, 02, 03. |
| `change` | image-picker | `slide` | `slide` `fade` `wipe` `zoom` | How pictures change. |
| `position` | multi-picker | `{"mode":"pointer"}` | `{"mode":"pointer","pointer":{"lean":8,"follow":0.5}}` or `{"mode":"side"}` | Where the picture is. |
| `width` / `shape` / `radius` | slider / select / slider | `300` / `portrait` / `8` | 140–560 px / `portrait` `square` `landscape` / 0–60 px | The picture. |
| `phone` | select | `thumb` | `thumb` `none` | Touch: picture beside the name, or names only. |
| `name_size` / `row_space` | slider | `48` / `22` | 18–120 px / 4–70 px | Size of the names, space above and below. |
| `lines` `dim` `nudge` | switch | `yes` | `yes` \| `no` | Lines between; dim the others; step the name right. |
| `name_color` `hover_color` `detail_color` | color-preset | empty | `{ "predefined":"", "custom":"#hex" }` | Colors. |

### `source`
| `from` | options |
|---|---|
| `items` | `"items": { "items": [ { "name", "detail", "image": { "attachment_id": "12", "url": "https://…/a.jpg" }, "link", "new_tab": "no" } ] }` (the key is nested twice) |
| `posts` | `"posts": { "post_type": "post", "count": 6, "detail": "category" }` — `detail`: `category` `year` `date` `none` |
| `menu` | `"menu": { "menu": "<menu term id>" }` — top-level items, featured images |

## Ready-to-use example
```json
{ "source": { "from": "items", "items": { "items": [
    { "name": "Old Town", "detail": "The coast", "image": { "attachment_id": "12", "url": "https://…/a.jpg" }, "link": "/old-town/", "new_tab": "no" },
    { "name": "Mist Bridge", "detail": "The river", "image": { "attachment_id": "12", "url": "https://…/a.jpg" }, "link": "/mist-bridge/", "new_tab": "no" } ] } },
  "change": "slide", "name_size": 56 }
```

## Notes
- Four to eight names read best. Give each a `link` so keyboard users reach the pictures too.
- `position.mode: "side"` reserves the picture's width at the right; use it when the names are short.
- Not this element: pictures trailing the pointer → `image_trail`.
