<!-- SPDX-License-Identifier: CC-BY-NC-SA-4.0 -->
# `product_arc` — Product Arc

Shop products on a big turning board: the middle one large, the others smaller along an arc to each side. Turned with the arrows, a drag, the arrow keys or a click on a side item. The panel under it shows the middle product's name, short description, option buttons (from its variants), the price for those options and Add to cart (Shop REST `fw-shop/v1/cart/add`); the picture can fly into the header's cart count. Needs Animation Engine 1.6.24+ and Shop 1.0.1+.

Since 1.0.5 the cart goes through the Shop's `window.fwShopCart` (Shop 1.0.16+; see `docs/extensions/shop.md`): no helper → "See the product" instead of the add button.

**A download** (Shortcodes Library, Animation Engine group; source `UnysonPlus-Library/shortcodes/product-arc/`). On a site without it, install it first: `describe_element` says so. The products must exist in Shop › Products.

## Build rules
- Use see-through, top-down product pictures of a similar size (pizzas, plates, records). For upright things set `roll: no`.
- Put `[shop_cart_link]` (or anything with `data-fw-shop-count`) in the header so `fly` has a target and the count updates.
- Prices are never worked out in the page: the view prints the Shop's own price HTML per variant, so sale prices and hidden prices are respected.
- While the shop is not selling online (`FW_Shop_Settings::selling()` false) the button becomes "See it" (link to the product).
- On a dark band set `--parc-pick` / `--parc-pick-text` for the chosen option pill.
- One board per section; give it room (it takes the section's width).

## Atts
| key | type | default | value shape / choices | what it does |
|---|---|---|---|---|
| `source` | select | `featured` | `featured` `category` `picked` `all` | Which products. |
| `categories` | multi-select | `[]` | `fw_product_cat` term ids | For `category`. |
| `products` | multi-select | `[]` | `fw_product` post ids, in order | For `picked`. |
| `count` | slider | `7` | 3–24 | At most this many. |
| `orderby` | select | `menu` | `menu` `date` `title` `price` `price-desc` | |
| `in_stock` | switch | `no` | `yes` `no` | Leave out what is out of stock. |
| `start` | select | `middle` | `middle` `first` | Which product starts in the middle. |
| `size` | slider | `320` | 160–520 px | Middle item, computer (shrinks to fit). |
| `size_phone` | slider | `230` | 120–340 px | Middle item, phone (shrinks so sides fit). |
| `side_scale` | slider | `62` | 30–100 % | Side items vs the middle one. |
| `curve` | slider | `60` | 0–100 | 0 = nearly straight row. |
| `sides` / `sides_tablet` / `sides_phone` | slider | `2` / `2` / `1` | 0–4 (phone 0–3) | Items each side; ones that don't fit whole are left out. |
| `roll` | switch | `yes` | | Items turn slowly and roll with the board. |
| `path` | switch | `yes` | | Faint circle line. |
| `shadow` | switch | `yes` | | Shadow under each item. |
| `intro` | select | `burst` | `burst` `rise` `none` | Once, on first view. |
| `ball_colour` | color | `''` | | For `burst`; empty = dough. |
| `heading_tag` | select | `h2` | `h2` `h3` `h4` `p` | Product name. |
| `show_text` | switch | `yes` | | Short description. |
| `show_options` | switch | `yes` | | Option pills / colour swatches. |
| `show_price` | switch | `yes` | | Price for the chosen options. |
| `button_label` | text | `''` | | Empty = "Add to cart". |
| `fly` | switch | `yes` | | Picture flies to the first visible `[data-fw-shop-count]`. |
| `prev_label` / `next_label` | text | `''` | | Screen-reader labels of the arrows. |

## Ready-to-use example
```json
{ "type":"simple", "shortcode":"product_arc", "_items":[], "atts":{
  "source":"featured", "count":7, "start":"middle",
  "size":320, "size_phone":230, "side_scale":62, "curve":60,
  "sides":2, "sides_tablet":2, "sides_phone":1,
  "roll":"yes", "path":"yes", "intro":"burst",
  "show_text":"yes", "show_options":"yes", "show_price":"yes", "fly":"yes" } }
```

## Notes
- Also takes the shared **Advanced** tab (`css_class`, `css_id`, `css_style`, position…) on its own outer tag (since its 1.0.1 / first release).
- Markup: `.sc-parc > .sc-parc__board[tabindex=0] > (.sc-parc__path, .sc-parc__ball, ul.sc-parc__items > li.sc-parc__item > a > img.sc-parc__img)`, then `.sc-parc__panel` (`.sc-parc__nav--prev/--next`, `.sc-parc__info[aria-live]` with `.sc-parc__name a` + `.sc-parc__text`, `.sc-parc__buy` with `.sc-parc__options`, `.sc-parc__price`, `button.sc-parc__add`, `a.sc-parc__see`, `.sc-parc__result`). Item data in `script.sc-parc__data` (JSON).
- States: `is-parc-live`, `is-parc-ready`, `sc-parc--stacked` (panel under the board instead of between the sides), `is-current` on the middle item, `is-drag`, `is-swap`.
- Event: `upw:product-arc-change` (bubbles) with `detail { index, id, name, url }`.
- Reduced motion: no intro, no roll, instant jumps. No JS / builder / Live Editor: a row of linked pictures + the first product's panel (no add button).
- Add to cart: nonce from `admin-ajax.php?action=fw_shop_nonce`, POST `{ variant, qty }`; on success every `[data-fw-shop-count]` gets the new count.
