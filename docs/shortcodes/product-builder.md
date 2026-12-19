<!-- SPDX-License-Identifier: CC-BY-NC-SA-4.0 -->
# `product_builder` — Product Builder

Visitors build a product by clicking its parts: each part is a see-through cut-out picture that **drops onto a stack** (group order bottom→top, whatever the click order; the layers above lift to make room) or **lines up on a side spot**, an order list keeps the total, and the finish button **drops a lid** and sends the build to the **WooCommerce cart** (one line of a stand-in product priced at the total, the parts as line meta), a **form field**, a **link** (`{order}` / `{total}`), a message, or only an event. Not 3D. **Requires the `animation-engine` extension (1.5.90+).** Leaf node: `{ type:'simple', shortcode:'product_builder', _items:[], atts:{…} }` — plus the shared wrapper blocks documented in `README.md`.

**A download** (Shortcodes Library, Animation Engine group; source `UnysonPlus-Library/shortcodes/product-builder/`). On a site without it, install it first: `describe_element` says so. Sites that used it before Animation Engine 1.6.24 keep it.

## Make the pictures first
Every part from **one camera / one angle and scale**, see-through PNG/WebP. Box pictures (`base` behind, `front` over the parts, `lid`) are the whole stage (same shape as `ratio`). A stack part's picture is **centred on the stack axis** with its **bottom edge where it rests**: pad a part that sits further back down to the common front edge, and give a part that hangs lower (cheese corners, a wide leaf) a `sink`. Best made in Blender with one orthographic camera: render each part alone on a transparent film, crop symmetric about the axis, and compute per part `width` = crop width / stage width × 100, `height` = thickness × cos(elevation) × px-per-unit / crop height × 100, `sink` = (crop bottom − reference front edge) / crop height × 100. Worked example: the demo burger (bun, patty, cheese, toppings, sauces, fries, a drink, a takeaway tray and its lid) was made this way, one Cycles render per part.

## atts
| key | type | default | value shape / choices | what it does |
|---|---|---|---|---|
| `title` | text | `Your burger` | text | Above the order list; the product name in the form text, link and event. |
| `base` / `front` / `lid` | upload | — | `{ "attachment_id":"…", "url":"…" }` | Box behind the parts / front wall over them / lid dropped on finish. All optional. |
| `ratio` | slider | `75` | 40–140 | Stage height as % of width. |
| `stack_x` / `stack_y` | slider | `40` / `22` | 0–100 / 0–90 % | Stack axis from the left; floor from the bottom. |
| `side_x` / `side_y` / `side_gap` | slider | `78` / `22` / `2` | % ; gap −20–20 % | Side spot centre, floor, gap between side parts. |
| `groups` | addable-popup | `[]` | `[{ "name":"Patty", "pick":"one\|many", "max":"0", "repeat":"no\|yes", "required":"no\|yes", "place":"stack\|side\|list" }]` | Listed **bottom of the stack first**. `pick:one` replaces (re-click removes unless required); `many` toggles, or adds again with `repeat:yes`; `max` 0 = no limit; `place:list` = in the order only. |
| `parts` | addable-popup | `[]` | `[{ "group":"Patty", "name":"Beef patty", "image":{…}, "thumb":{…}, "price":"3.50", "width":40, "height":"70", "sink":"0", "arrive":"drop", "selected":"no" }]` | `group` = a group's name (unknown → its own add-several stack group). `width` % of stage; `height` = % of its own picture height the next part lands higher; `sink` = % it hangs below its place; `arrive`: `drop` `float` `squeeze` `pour` `slide` `fade`; `selected:yes` = in place at the start (the demo starts with both buns). |
| `base_price` | short-text | `0` | number | Added before any part. |
| `currency` | short-text | `''` | ISO code | Blank = WooCommerce's currency, else USD. Shown with `Intl.NumberFormat` in the page locale. |
| `show_total` | switch | `yes` | `yes` \| `no` | Prices and total on/off. |
| `finish` | multi-picker | `cart` with Woo, else `message` | `{ "mode":"cart", "cart":{ "product":"123", "after":"stay\|cart\|checkout" } }` · `{ "mode":"form", "form":{ "field":"#order textarea" } }` · `{ "mode":"link", "link":{ "url":"https://wa.me/1555?text={order}" } }` · `{ "mode":"message" }` · `{ "mode":"event" }` | What finishing does after the lid drops. `cart` without Woo falls back to `message`. |
| `button` / `done` / `again` | text / textarea / text | `Close the box` / `Your order is ready.` / `Build another` | text; `{total}` in `done` | Finish button, message, start-again button (blank hides it). |
| `layout` | select | `right` | `right` `left` `below` | Panel position; under 780 px container width always below, with the stage sticky at the top. |
| `stage_bg` / `panel_bg` / `accent` / `text` | color-preset | `#f4efe6` / `#fff` / `#e0572b` / `#1c1e22` | `{ "predefined":"", "custom":"#hex" }` | Colours. |
| `rounded` | slider | `16` | 0–40 px | Stage and panel corners. |
| `shadow` | switch | `yes` | | Drop shadow under each part. |
| `bounce` | slider | `50` | 0–100 | Landing squash + bounce; 0 just lands. |
| `speed` | slider | `1` | 0.5–2 | Animation speed. |

## Ready-to-use example
```json
{ "type":"simple", "shortcode":"product_builder", "_items":[], "atts":{
  "title":"Your burger", "base":{"url":"https://example.com/box-base.webp"}, "front":{"url":"https://example.com/box-front.webp"}, "lid":{"url":"https://example.com/box-lid.webp"},
  "stack_x":29.5, "stack_y":17.1, "side_x":72.3, "side_y":25.9, "side_gap":2.4,
  "groups":[ {"name":"Bun","pick":"one","required":"yes"}, {"name":"Patty","pick":"many","max":"3","repeat":"yes","required":"yes"},
             {"name":"Toppings","pick":"many"}, {"name":"Top","pick":"one","required":"yes"}, {"name":"Sides","pick":"many","place":"side"} ],
  "parts":[ {"group":"Bun","name":"Brioche bun","image":{"url":"https://example.com/bun-bottom.webp"},"price":"2.00","width":36.1,"height":"31.1","selected":"yes"},
            {"group":"Patty","name":"Beef patty","image":{"url":"https://example.com/patty.webp"},"price":"3.50","width":37.8,"height":"20.7"},
            {"group":"Toppings","name":"Lettuce","image":{"url":"https://example.com/lettuce.webp"},"price":"0.40","width":43.2,"height":"3.7","sink":"18.3","arrive":"float"},
            {"group":"Top","name":"Sesame top","image":{"url":"https://example.com/bun-top.webp"},"width":36.9,"height":"48.8","selected":"yes"},
            {"group":"Sides","name":"Fries","image":{"url":"https://example.com/fries.webp"},"price":"2.50","width":14.4,"arrive":"slide"} ],
  "finish":{"mode":"cart","cart":{"product":"123","after":"stay"}} } }
```

## Page hooks
- Event `upw:product-builder` (bubbles) on finish: `detail = { title, lines:[{group,name,qty,price}], total, currency, text }`.
- `window.upwProductBuilder.choose(rootOrSelector, partName)` picks a part from other code; `.builders`, `.init(scope)`.
- PHP: `upw_product_builder_sign($json)`, `upw_product_builder_check($json, $sig, $picks)`; filter `upw_product_builder_add_to_cart` (`null`, `$build`) → return an array to answer the browser, or `WP_Error`. Woo hooks set the line price (`woocommerce_before_calculate_totals`), show the parts (`woocommerce_get_item_data`) and save them on the order line (`woocommerce_checkout_create_order_line_item`). AJAX action `upw_product_builder` (logged-in and guest).

## Notes
- Advanced tab (AE 1.6.8+): `css_id`, `css_class`, `custom_css` (`selector` = this element) and `element_position`, plus the Effects tab, all applied to the outermost element.
- Prices travel as a **signed** JSON copy (HMAC of `wp_salt('auth')`); the cart call re-checks the signature, the group rules and recomputes the total. A tampered price → 400 "This page has changed…". So never trust or recompute prices in client code.
- Reduced motion: parts placed with no animation, no lid fall. Every choice is a `<button aria-pressed>`, the order list is text, changes are announced in a polite live region.
- The stand-in Woo product should be a simple, purchasable product; stock counts against it, not the parts. The Unyson+ Shop extension's cart is not supported (use the filter).
- `--pb-top` / `--pb-top-narrow` (CSS variables, default 90px / 72px) leave room for a sticky site header.
- Public docs: https://docs.unysonplus.com/animation-engine/product-builder
