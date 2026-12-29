<!-- SPDX-License-Identifier: CC-BY-NC-SA-4.0 -->
# `weigh_scale` — Weigh Scale

Shop products as buttons beside an enamel kitchen scale (an inline SVG). Each tap drops the product's featured image onto the plate (the dishes heap in rows), the scale thuds, the needle swings on a damped spring (about 4% overshoot) to the new total and the grams and price count up. One button adds the whole pile to the cart (Shop REST `fw-shop/v1/cart/add`, one call per variant with its quantity). Needs Animation Engine 1.6.24+ and Shop 1.0.8+.

Since 1.0.4 the cart goes through the Shop's `window.fwShopCart` (Shop 1.0.16+; see `docs/extensions/shop.md`): no helper → the failed text.

**A download** (Shortcodes Library, Animation Engine group; source `UnysonPlus-Library/shortcodes/weigh-scale/`). On a site without it, install it first: `describe_element` says so. Public doc: `/animation-engine/weigh-scale`.

## Build rules
- Give every product a **Weight** (Shop › Products › Shipping). The unit in Shop › Settings (g, kg, lb, oz) is turned into grams. A variant's own weight wins over the product's.
- Products with no weight are left out by default (`no_weight: hide`), and so are products whose add-on groups have a minimum (they need the Product Form or their own page). The page builder shows a note naming both.
- Use see-through product pictures (PNG/WebP without background). The size drawn grows with weight (by area), keeping each picture's shape.
- Prices are not worked out in the page beyond a display sum of the buttons' prices; the cart prices the lines when they are added.
- While the shop is not selling online (`FW_Shop_Settings::selling()` false) the Add button is not printed; the scale still weighs.
- Put `[shop_cart_link]` or the header Shop Cart in the header: `after_add: stay` bumps it and opens it when it can be seen.
- One per section; it takes the width it is given. From 820 px wide (the element's own width, a container query) the buttons sit left, lined up with the scale's body, and the scale right; narrower, they stack (buttons, then the scale), so it also works in a narrow column. The scale shrinks to 280 px at a 760 px screen.

## Atts
| key | type | default | value shape / choices | what it does |
|---|---|---|---|---|
| `source` | select | `all` | `all` `category` `picked` | Which products. |
| `categories` | multi-select | `[]` | `fw_product_cat` term ids | For `category`. |
| `products` | multi-select | `[]` | `fw_product` post ids, in order | For `picked`. |
| `count` | slider | `8` | 1–16 | At most this many buttons. |
| `orderby` | select | `menu` | `menu` `title` `price` `price-desc` | |
| `no_weight` | select | `hide` | `hide` `zero` | Products without a weight. |
| `top` | slider | `2500` | 500–10000 g, step 100 | Top of the dial (needle stops there). Marked in kg from 1000 up. |
| `body_colour` | color | `''` | | Scale body + needle; empty = `#c8361d`. |
| `dial_label` | text | `''` | | Name on the dial; empty = site name; `-` = none. |
| `show_price` | switch | `yes` | | Prices on buttons and the running total. |
| `add_label` | text | `''` | | Empty = "Add the pile to the cart"; `-` = no button. |
| `after_add` | select | `stay` | `stay` `cart` | Stay (scale empties, "View cart" link, header cart opens) or go to the cart page. |
| `undo_label` | text | `''` | | Empty = "Take the last one off"; `-` hides it. |
| `clear_label` | text | `''` | | Empty = "Clear the scale"; `-` hides it. |
| `empty_text` | text | `''` | | Empty = "The scale is waiting." |

## Ready-to-use example
```json
{ "type":"simple", "shortcode":"weigh_scale", "_items":[], "atts":{
  "source":"category", "categories":[3,4], "count":8, "orderby":"menu", "no_weight":"hide",
  "top":2500, "body_colour":"", "dial_label":"", "show_price":"yes",
  "add_label":"", "after_add":"stay" } }
```

## Notes
- Also takes the shared **Advanced** tab (`css_class`, `css_id`, `css_style`, position…) on its own outer tag.
- Markup: `.sc-wsc > .sc-wsc__controls (ul.sc-wsc__picker > li > button.sc-wsc__pick[data-i][aria-label], .sc-wsc__tools > button.sc-wsc__add / .sc-wsc__undo / .sc-wsc__clear, p.sc-wsc__result[role=status])` + `.sc-wsc__stage (.sc-wsc__pile > .sc-wsc__pile-in > img.sc-wsc__dish, .sc-wsc__scale > svg, .sc-wsc__readout[aria-hidden])`. Item data in `script.sc-wsc__data` (JSON: variant, name, g, price, money, img).
- CSS variables on `.sc-wsc`: `--wsc-body`, `--wsc-dark` (default: body mixed 32% black), `--wsc-face`, `--wsc-ink`, `--wsc-scale` (420px / 280px on phones), `--wsc-pile-w`, `--wsc-pile-min` (the empty room above the plate, 130px / 100px) and `--wsc-pile-h` (the most it grows to, 440px / 300px).
- The pile's room grows with the heap (1.0.2+). Side by side, the script scrolls the page by the same amount while the scale is on screen, so the scale and buttons stay put (`overflow-anchor: none` on `.sc-wsc`); stacked, it leaves the scroll alone so the buttons stay under the thumb. A product with no image gets a text-only button (`.sc-wsc__pick--text`).
- Events: `upw-weigh-change` on document, `detail { grams, total, count, items[variant ids], scale }`; fills `[data-upw-weigh-grams]` ("1,250 g"), `[data-upw-weigh-total]`, `[data-upw-weigh-count]`. After adding: `fw-shop-cart-added` (bubbles) and `fw-shop-cart-changed` on document; every `[data-fw-shop-count]` gets the count.
- A failed add stops there: the variants already added come off the scale, the error shows in `.sc-wsc__result`.
- Reduced motion: no fall, no thud, needle and numbers jump. Nothing runs until a button is pressed; dish pictures load when they land.
- Static template preview: works with `tools/shop-shim.js` (it answers `cart/add` with `{ variant, qty }`).
