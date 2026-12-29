<!-- SPDX-License-Identifier: CC-BY-NC-SA-4.0 -->
# `shade_picker` — Shade Picker

One product photo shown in **every colour it comes in** (nail polish, lipstick, paint, a sofa, a car, trainers). The product, and optionally the backdrop, is recoloured **in the photo itself** on a WebGL canvas laid over the real `<img>`: folds, shadows and shine stay, and the new colour spreads from the spot that was picked. An optional second photo (close-up, in use) is reached by a button, with a cross-fade or a packed clip. Not for products whose *shape* changes between options: use separate photos for those, or `product_builder`. Needs Animation Engine 1.5.97+.

**A download** (Shortcodes Library, Animation Engine group; source `UnysonPlus-Library/shortcodes/shade-picker/`). On a site without it, install it first: `describe_element` says so. Sites that used it before Animation Engine 1.6.24 keep it.

## Make the pictures first
- **Photo:** the product in one clear, even colour. A mid-tone (red, blue, green, mid-grey) has the most range; pure black and pure white have the least. 2000–2560 px wide for the full-screen layout. When shades have a `bg`, shoot on a plain, light, neutral backdrop: a strong red or orange one turns blocky when it is recoloured pale.
- **What to recolour (`mask`)**, same framing and size as the photo, one of:
  - a **cut-out**: the photo with everything but the recoloured part transparent (PNG/WebP). Only the product can change colour. `image_cutout` / `studio-cli cutout` makes one, but **trims it**: paste it back at its `box` position on a transparent canvas the size of the photo;
  - a **mask picture**: **green or white = product**, **black = backdrop** (takes a shade's `bg`), **red = never touched** (skin, legs, floor, the bottles that show the other shades). Soft edges 1–2 px.
- Parts of the product that must keep their colour (a gold case, wooden legs, a logo) go red in the mask, or out of the cut-out.
- **Dark gaps** (between fingers, under legs) are where masks fail: shadow marked red keeps its old colour and shows as a grey patch on every new backdrop. A saturation threshold cannot separate them, because shadow picks up the subject's colour. **Best cut: the same shot on light grey and on a strong red/blue backdrop**: compare `(r-(g+b)/2)/r` of the two, aligned; subject = no difference, backdrop = large difference at any brightness (calibrate the expected difference per brightness level). Then give edge pixels the clean colour of their own side, 2-3 px deep, so no old backdrop is left in the rim. Check the palest and the darkest shade at 100 %.
- **Second photo:** same colour product, **same width-to-height ratio**, its own mask.
- **Packed clip:** three equal pictures stacked top to bottom: the film, the keep mask (white = keep), the product mask (white = product), optionally followed in time by the same move reversed:
  `ffmpeg -i film.mp4 -i keep.mp4 -i product.mp4 -filter_complex "[0][1][2]vstack=inputs=3,split[a][b];[b]reverse[r];[a][r]concat=n=2:v=1" -an -c:v libx264 -crf 22 -pix_fmt yuv420p -movflags +faststart turn.mp4`
  Then `clip_to` = the film's length and `clip_back` = the same (a frame later if the join shows). First frame = photo 1, last frame = photo 2.

## atts
| key | type | default | value shape / choices | what it does |
|---|---|---|---|---|
| `image` / `mask` | upload | — | `{ "attachment_id":"…", "url":"…" }` | The photo and what to recolour in it. No mask → plain photo and list. |
| `first` | upload | — | `{ "attachment_id":"…", "url":"…" }` | Optional starting picture: the photo as the element draws it in the `start` shade (same size and framing, no text over it). Shown over the plain photo until the canvas is live, so the first paint is already the finished view (no backdrop colour change a second later; better Speed Index). Remake it when `image`, `mask`, `start` or that shade's colours change. Animation Engine 1.6.19+. |
| `source` / `source_bg` | color-preset | empty | `{ "predefined":"", "custom":"#hex" }` | The product's / backdrop's colour *in the photo*. Empty = measured. Set only when shades come out too light or dark (a darker value makes them lighter). |
| `layout` | select | `over` | `over` \| `beside` | Full screen with the text on the photo / photo and text side by side. Phones: text always under the photo. |
| `fill` | switch | `yes` | `yes` \| `no` | `over` only: spans the window and zeroes its section's top/bottom padding. Keep it alone in its section. |
| `side` / `valign` | select | `right` / `middle` | `right` `left` / `top` `middle` `bottom` | Where the text sits. |
| `text_w` | slider | `28` | 15–50 % | `over`, wide screens: text width. |
| `height` | slider | `100` | 50–100 % of the screen | `over` only. A site header above the element (when it is the first thing on the page) is subtracted. |
| `focus_x` / `focus_y` | slider | `50` / `50` | 0–100 % | Which part of the photo stays when the screen crops it (like `object-position`). |
| `focus_m` | short-text | `''` | 0–100 % | `over`: `focus_x` for windows between square and 8:5 (small laptop, tablet on its side). Empty = `focus_x`. Check 1006×725: if the text touches the product, move it away here. |
| `phone_w` / `phone_x` | slider | `70` / `50` | 30–100 % / 0–100 % | `over`, tall screens: how much of the photo's width is shown, and the point it is centred on. |
| `shades` | addable-popup | `[]` | `[{ "name":"Cherry", "text":"…", "color":{…}, "bg":{…}, "ink":{…}, "spot":"49.9, 62.2, 9.3, 30.8", "btn_text":"Add to bag, $24", "btn_link":"/cart/?add-to-cart=12" }]` | `color` product colour (empty = the photo's own). `bg` backdrop colour (empty = the photo's own). `ink` text colour on the photo (empty = white or near-black, whichever reads). `spot` = left, top, width, height in % of the photo: that area picks the shade. |
| `start` | short-text | `1` | number | The shade shown first. |
| `name_tag` | select | `h2` | `h1` `h2` `h3` `p` | Tag of the first shown name; the other names are paragraphs with the same lettering. |
| `swatches` | select | `auto` | `auto` \| `always` | `auto` hides the colour buttons on the first photo when any shade has a `spot`. |
| `labels` | switch | `yes` | | Shade names under the spots. |
| `field` | text | `''` | CSS selector | A form field that receives the chosen name (`[name="shade"]`). |
| `image2` / `mask2` | upload | — | as above | The second photo. |
| `go_text` / `back_text` | text | `Try it on` / `Back` | | Its button. |
| `clip` / `clip_to` / `clip_back` | upload / short-text | — | file / seconds | The packed clip, where the move ends, where the way back starts (empty = cross-fade back). |
| `speed` | slider | `850` | 200–2000 ms | How long a colour takes to cross the photo. |

## Ready-to-use example
```json
{ "type":"simple", "shortcode":"shade_picker", "_items":[], "atts":{
  "image":{"url":"https://example.com/sofa.jpg"}, "mask":{"url":"https://example.com/sofa-mask.png"},
  "layout":"over", "valign":"top", "focus_y":80, "phone_w":50, "phone_x":62,
  "shades":[
    {"name":"Original","text":"As it was photographed."},
    {"name":"Sea glass","text":"Teal on a pale mint wall.","color":{"predefined":"","custom":"#1F7A78"},"bg":{"predefined":"","custom":"#CFE6DC"},"btn_text":"Order in teal","btn_link":"#order"},
    {"name":"Ink","text":"Deep navy, the practical one.","color":{"predefined":"","custom":"#1C2B4A"},"bg":{"predefined":"","custom":"#E8D9C5"}} ] } }
```

## Page hooks
- Event `upw:shade-change` on the element (bubbles): `detail = { index, name }`.
- `window.upwShadePicker(scope)` starts any element added later.
- Classes to style: `.sc-shade__name`, `__text`, `__buy`, `__toggle`, `__swatch`, `__spot`, `__info`. Variables: `--shade-bg`, `--shade-ink`, `--shade-on`.

## Notes
- The colour picked is what the product's **lit middle** becomes; shadows are darker and shine is lighter, as in the photo. Check a very light shade on a dark product by eye.
- A grey, white or black product is recoloured by brightness, a coloured one by how much pigment each pixel holds. Both are automatic.
- Pictures and clip must come from the **same domain** as the page (or send CORS headers): the browser refuses to read others, and the element falls back to the plain photo.
- Draws only while something changes. The second photo loads when the element is on screen; the clip on the first pointer, touch or focus inside it, and never with reduced motion.
- **Starting picture (`first`)**: make it from the page itself: open it in a headed browser, wait for `.sc-shade.is-live`, size the window to the photo's own width-to-height ratio, hide everything in the element but `.sc-shade__crop` and `.sc-shade__canvas`, and screenshot the canvas area; convert to WebP and upload. Markup: `<img class="sc-shade__first">` inside `.sc-shade__crop`, hidden once `.is-live`, removed from view in the plain fallback. When the `start` shade's `bg` is a plain colour (hex / `rgb()`), the server also prints `--shade-ink`, `--shade-on` and `is-tinted`, so the text and button have their final colours at first paint.
- **The canvas starts on the visitor's first action (since 1.0.1), not at load.** At load the element fetches and measures the photo and shows the spots / swatches / Try it on button; `getContext('webgl')`, the shader and the texture uploads run on the first `pointermove`, `pointerdown`, `touchstart`, `keydown`, `wheel` or `scroll` on the window, or on a pick / Try it on. A pick made before that is kept and spreads from its spot once the canvas draws. Reason: the first WebGL frame costs a long main-thread task on machines that draw WebGL without a graphics card. Consequence for building: set `first` (the starting picture) whenever the `start` shade is not the photo's own colour, because without it the plain photo shows until the first action. `is-live` on the root still means the canvas is drawing, so do not use it to mean "loaded"; the element is ready (controls shown) before it.
- Fallback (no WebGL, lost context, missing mask): the photo and a plain list of all shades with their text and buttons.
- Public docs: https://docs.unysonplus.com/animation-engine/shade-picker
