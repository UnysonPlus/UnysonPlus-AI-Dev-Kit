<!-- SPDX-License-Identifier: CC-BY-NC-SA-4.0 -->
# `image_trail` — Image Trail

Moving the pointer (or a finger) leaves a trail of pictures. In its own area, or over its whole Section. **Requires the `animation-engine` extension (1.5.79+).** Leaf node: `{ type:'simple', shortcode:'image_trail', _items:[], atts:{…} }` — plus the shared wrapper blocks documented in `README.md`.

## atts
| key | type | default | value shape / choices | what it does |
|---|---|---|---|---|
| `images` | multi-upload | `[]` | `[{ "attachment_id": "12", "url": "https://…/a.jpg" }]`, 6–12 (30 max) | The pictures, in order. Empty shows plain cards. |
| `img_size` | slider | `200` | 60–420 px | Picture width (phones: at most 34% of the screen). |
| `shape` | select | `original` | `original` `square` `portrait` `landscape` `circle` | Crop. |
| `radius` | slider | `10` | 0–60 px | Rounded corners. |
| `text` / `tag` | textarea / select | `''` / `h2` | `tag`: `h1` `h2` `h3` `p` | Words in the middle (inline placement only). |
| `style` | image-picker | `pop` | `pop` `fade` `drift` `fall` `spin` `wipe` | How each picture comes and goes. |
| `spacing_px` | slider | `90` | 30–300 px | Pointer travel per picture. |
| `stay` | slider | `1.2` | 0.4–4 s | How long each stays. |
| `lean` | slider | `8` | 0–30 ° | Random lean. |
| `auto` | select | `touch` | `touch` `always` `never` | Plays by itself when nobody moves. |
| `placement` | multi-picker | `{"mode":"inline"}` | `{"mode":"inline","inline":{"height":520,"rounded":0}}` or `{"mode":"section"}` | Own area, or the closest Section. |
| `layer` | select | `behind` | `behind` `front` | Behind or in front of the text. |
| `opacity` | slider | `100` | 10–100 % | Picture strength. |
| `background` | multi-picker | `{"mode":"none"}` | `{"mode":"none"}` or `{"mode":"color","color":{"color":{"predefined":"","custom":"#hex"}}}` | Background. |
| `text_color` | color-preset | empty | `{ "predefined":"", "custom":"#hex" }` | Words color. |
| `shadow` | switch | `yes` | `yes` \| `no` | Shadow under the pictures. |

## Ready-to-use example
```json
{ "images": [{ "attachment_id": "12", "url": "https://…/a.jpg" }], "style": "pop", "shape": "portrait", "img_size": 190, "text": "Move\naround",
  "text_color": { "predefined": "", "custom": "#ffffff" },
  "placement": { "mode": "inline", "inline": { "height": 600, "rounded": 14 } },
  "background": { "mode": "color", "color": { "color": { "predefined": "", "custom": "#0f1a17" } } } }
```

## Notes
- **Over a section:** put it first in any column and give the Section `opacity` 40–50 and a dark background so the text stays readable.
- The gap option is `spacing_px`; `spacing` is the shared margin/padding block.
- The pictures are decoration (hidden from screen readers). Reduced motion shows up to five still ones.
- Not this element: a trail of dots or shapes → the Cursor module; a picture per list item → `hover_image_list`.
