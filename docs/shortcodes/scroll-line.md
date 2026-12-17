<!-- SPDX-License-Identifier: CC-BY-NC-SA-4.0 -->
# `scroll_line` + `line_stop` — Scroll Line, Line Stop

One unbroken line drawn down the page by scrolling, through every `line_stop` in page order. `scroll_line` (one per page, takes no room) holds look and motion; each `line_stop` is a drawing or a line across. The route between stops is worked out at run time and again on resize. For one drawing in its own box use `svg_draw`. Needs Animation Engine 1.6.17+.

## Build rules
- Exactly one `scroll_line`, anywhere on the page. Without it the stops show as still drawings.
- A shape stop goes in the empty half of a two-column row (`flexbox`), one per section, sides alternating. Two shapes in one row make a tight route.
- Leave free side room: section side padding ≥ 30 px on phones, more on desktop; gap between columns ≥ 48 px.
- On phones put the drawing above its text: `"order":{"base":"first","md":"","lg":"0"}` on its column.
- End with `line_stop` `shape:"line"` + `target:"#id"` to underline an existing element.
- It is decoration (`aria-hidden`): the text must say everything by itself.

## `line_stop` atts
| key | type | default | value shape / choices | what it does |
|---|---|---|---|---|
| `shape` | image-picker | `heart` | `line` `pulse` `heart` `tooth` `leg` `star` `house` `cup` `bulb` `cloud` `mountain` `loop` `custom` | `line` / `pulse` run across the stop's full width. |
| `path` | textarea | `''` | SVG path data | For `custom`: one unbroken stroke, any commands, any coordinates (fitted to the stop). Start and end at its left or right side. |
| `flip` | switch | `no` | `yes` `no` | Mirrors it: the line enters from the other side. Heart and tooth enter right, leave left; leg enters and leaves left; star, house, cup, bulb, cloud enter and leave right; the others left to right. |
| `target` | text | `''` | CSS selector | Draw on that element instead (underline, or a shape over it). The stop takes no room. |
| `size` | slider | `0` | 0–1200 px | Width; 0 = the whole column. |
| `size_phone` | slider | `80` | 20–100 % | Width of a shape on phones. |
| `align` | select | `center` | `left` `center` `right` | |
| `enter` / `leave` | select | `auto` | `auto` `edge` | `edge` = along the side of the page instead of the free space beside the stop. |

## `scroll_line` atts
| key | type | default | value shape / choices | what it does |
|---|---|---|---|---|
| `color` | color-preset | empty | `{ "predefined":"", "custom":"#hex" }` | Empty = `--color-primary`. |
| `width` / `width_tablet` / `width_phone` | slider | `8` / `0` / `5` | px | ≥1200 / 768–1199 (0 = as desktop) / ≤767. |
| `dot` | switch | `no` | `yes` `no` | Round tip. |
| `begin` | select | `edge` | `edge` `stop` | Starts at the screen's edge or at the first stop. |
| `corner` / `corner_phone` | slider | `90` / `32` | px | Corner radius. |
| `edge` / `edge_phone` | slider | `0` | px | Distance of the side lane from the screen's edge; 0 = halfway to the content. |
| `intro` | switch | `yes` | `yes` `no` | First stop draws itself on load when it is on the first screen. |
| `pen` | slider | `56` | 20–90 % | Where on the screen the tip is. |

## Ready-to-use example
```json
[
 { "type":"flexbox", "atts":{ "html_tag":"section", "full_width":"yes", "display":"block" }, "_items":[
   { "type":"simple", "shortcode":"scroll_line", "_items":[], "atts":{ "dot":"yes" } },
   { "type":"simple", "shortcode":"special_heading", "_items":[], "atts":{ "title":"We look after hearts", "heading":"h1" } },
   { "type":"simple", "shortcode":"line_stop", "_items":[], "atts":{ "shape":"pulse", "leave":"edge" } } ] },
 { "type":"flexbox", "atts":{ "html_tag":"section", "full_width":"yes", "display":"block" }, "_items":[
   { "type":"flexbox", "atts":{ "display":"flex", "wrap":{"base":"yes","lg":"no"}, "gap":{"base":"5"} }, "_items":[
     { "type":"flexbox", "atts":{ "display":"block", "width":{"base":{"preset":"12"},"lg":{"preset":"6"}} }, "_items":[
       { "type":"simple", "shortcode":"special_heading", "_items":[], "atts":{ "title":"Heart check", "heading":"h2" } } ] },
     { "type":"flexbox", "atts":{ "display":"block", "width":{"base":{"preset":"12"},"lg":{"preset":"6"}}, "order":{"base":"first","md":"","lg":"0"} }, "_items":[
       { "type":"simple", "shortcode":"line_stop", "_items":[], "atts":{ "shape":"heart", "size":540 } } ] } ] } ] },
 { "type":"flexbox", "atts":{ "html_tag":"section", "full_width":"yes", "display":"block" }, "_items":[
   { "type":"simple", "shortcode":"special_heading", "_items":[], "atts":{ "title":"Book a time", "heading":"h2", "css_id":"book" } },
   { "type":"simple", "shortcode":"line_stop", "_items":[], "atts":{ "shape":"line", "target":"#book" } } ] }
]
```

## Notes
- Reduced motion and the Live Editor: the whole line drawn. No JavaScript: the shapes in place, no line between them.
- The line is one `<svg class="sc-sline__svg">` (z-index 3, no pointer events) in the widest block that holds every stop; that block gets `position: relative`.
- Filter `upw_line_stop_shapes` adds shapes: `id => array( label, height, path )`, 400 units wide, absolute `M` / `L` / `C` only, one stroke.
- Public docs: https://docs.unysonplus.com/animation-engine/scroll-line
