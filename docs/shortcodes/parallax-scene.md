<!-- SPDX-License-Identifier: CC-BY-NC-SA-4.0 -->
# `parallax_scene` — Parallax Scene

A layered diorama: picture layers and **words** layers stacked back to front, each moving at its own depth on scroll and/or pointer, with entrance, exit and idle sway. In flow, fixed to the viewport bottom, or pinned. Bundled with the Animation Engine.

## Build rules
- Order `layers` back to front, and also set `z` (higher = in front).
- **Words between pictures** (headline behind a person, in front of the scenery): one photo used twice: back layer = the photo with the person painted out (`image_cutout` with `fill`, the "plate"), then a `kind:"text"` layer, then the cut-out PNG placed exactly where the person stood: `h_anchor:"left"`, `v_anchor:"top"`, `offset_x` / `offset_y` / `width` = the cut-out's box x / y / w × 100 when the back layer is `stretch` + top-anchored and the scene's height equals the photo's (height = width ÷ aspect). Give the depths in order (e.g. 8 / 30 / 60).
- Words layers are real text: the scene drops `aria-hidden` when it has one (picture layers stay hidden on their own). Use `text_tag:"h1"` only when it is the page title.
- `text_size` is % of the scene's width (container units), so words keep their place over the pictures at every width.
- Picture layers are decorative (`alt=""`).
- With JavaScript off, the entrance starting states don't apply (`@media (scripting: enabled)`), so every layer shows. Reduced motion: no parallax, no sway, no entrance.

## Atts — scene
| key | type | default | choices | what it does |
|---|---|---|---|---|
| `layers` | addable-box | `[]` | see below | Back to front. |
| `placement` | select | `in_flow` | `in_flow` `fixed_bottom` `sticky` | `sticky` = pinned full-screen, then dissolves. |
| `height` | text | `60vh` | CSS length | Pinned: the held height (`100vh`). Phones: capped at 64vw (not pinned/fixed). |
| `hold` | select | `2.5` | `1.5` `2` `2.5` `3.5` `5` | Pinned runway, × height. |
| `source` | select | `scroll` | `scroll` `pointer` `both` `none` | |
| `intensity` | slider | `60` | 0–240 px | |
| `pass_clicks` | switch | `yes` | | `pointer-events:none` on the scene. |

## Atts — each layer
| key | type | default | choices | what it does |
|---|---|---|---|---|
| `kind` | select | `image` | `image` `text` | |
| `image` | upload | — | `{ "attachment_id":"12", "url":"…" }` | `kind:"image"`. Transparent PNG/WebP. |
| `text` | textarea | `''` | | `kind:"text"`. Newlines = line breaks. |
| `text_tag` | select | `h2` | `h1` `h2` `h3` `p` | |
| `text_size` | slider | `12` | 2–40 % of scene width | |
| `text_font` | select | `heading` | `heading` `body` | `var(--font-heading)` / `var(--font-body)`. |
| `text_weight` | select | `800` | `300`…`900` | |
| `text_case` | select | `none` | `none` `uppercase` | |
| `text_spacing` | slider | `0` | −10–30 (hundredths of an em) | |
| `text_align` | select | `center` | `left` `center` `right` | Within the layer width. |
| `text_color` | color (compact) | empty | `{ "predefined":"", "custom":"#hex" }` | Empty = white. |
| `h_anchor` | select | `center` | `left` `center` `right` `stretch` | `stretch` = full width. |
| `offset_x` | slider | `0` | −50–50 % | |
| `v_anchor` | select | `bottom` | `bottom` `center` `top` | |
| `offset_y` | slider | `0` | −50–50 % | |
| `width` | slider | `40` | 5–140 % | Ignored for `stretch`. |
| `z` | slider | `1` | 0–20 | |
| `flip` | switch | `no` | | Pictures only. |
| `opacity` | slider | `100` | 0–100 | |
| `depth` | slider | `30` | 0–100 | Parallax travel. |
| `entrance` | select | `up` | `none` `up` `down` `left` `right` `fade` `scale` | |
| `exit` | select | `auto` | `auto` `none` `up` `down` `left` `right` `fade` `scale` | `auto` = reverse of the entrance. |
| `delay` | slider | `0` | 0–1200 ms | |
| `sway` | select | `none` | `none` `sway` `bob` `drift` | |
| `sway_amt` | slider | `3` | 0–12 | |
