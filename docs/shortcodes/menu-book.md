<!-- SPDX-License-Identifier: CC-BY-NC-SA-4.0 -->
# `menu_book` — Menu Book

Shop products as an open menu book. The product categories are tabs (a real ARIA tab list); choosing one turns the page (a CSS 3D leaf, .8 s). The left page lists the category's products (name, short description, weight in grams, price, a **+** button); the right page shows the featured image of the line pointed at (mouse) or focused, captioned "Name · 412 g of it". **+** adds qty 1 through Shop REST `fw-shop/v1/cart/add` and stamps the line "ADDED" ("ADDED ×2" on a second add). Needs Animation Engine 1.6.24+ and Shop 1.0.8+.

Since 1.0.4 the cart goes through the Shop's `window.fwShopCart` (Shop 1.0.16+; see `docs/extensions/shop.md`): no Shop helper → `+` goes to the line's link.

**A download** (Shortcodes Library, Animation Engine group; source `UnysonPlus-Library/shortcodes/menu-book/`). On a site without it, install it first: `describe_element` says so. Public doc: `/animation-engine/menu-book`.

## Build rules
- Put the products in `fw_product_cat` categories: one tab per category. Empty `categories` = the top-level categories that have products, ordered by term id, at most 8.
- Each product's short description is the line under it, its Weight (Shipping) is converted to grams, its featured image is the photo. Use see-through photos (PNG/WebP without background).
- Products are queried in menu order (Shop › Products order), `per_page` per category.
- A product whose add-on groups have a minimum gets a "Choose" link to its own page instead of **+**. An out-of-stock product is faded (`.is-out`) with no button. While the shop is not selling online (`FW_Shop_Settings::selling()` false) no buttons are printed.
- Put `[shop_cart_link]` or the header Shop Cart in the header: every add bumps it; `after_add: open` also opens it when visible.
- One per section; it takes the section's width. At 760 px and below it is one column (tabs scroll sideways, list, then photo) and fades instead of turning.

## Atts
| key | type | default | value shape / choices | what it does |
|---|---|---|---|---|
| `categories` | multi-select | `[]` | `fw_product_cat` term ids, in order | One tab each. |
| `per_page` | slider | `6` | 1–12 | Products per category. |
| `start` | select | `first` | `first` `last` | Which tab is open at load. |
| `title_tag` | select | `h3` | `h2` `h3` `h4` `p` | The category title on the page. |
| `show_text` | switch | `yes` | | Short description under each name. |
| `show_weight` | switch | `yes` | | Weight in grams (and in the photo caption). |
| `show_price` | switch | `yes` | | Price of the default variant. |
| `turn` | switch | `yes` | | Page turn; `no` = fade. Phones and reduced motion always fade. |
| `paper_colour` | color | `''` | | Empty = `#f7f3ec`. |
| `ink_colour` | color | `''` | | Empty = near-black. |
| `accent` | color | `''` | | Titles, pointed-at line, stamp. Empty = `#c8361d`. |
| `tab_colour` | color | `''` | | Chosen tab. Empty = the accent. |
| `stamp_text` | text | `''` | | Empty = "ADDED". |
| `after_add` | select | `bump` | `bump` `open` | Bump the header cart, or also open it. |
| `choose_label` | text | `''` | | Link text for products that need choices. Empty = "Choose". |

## Ready-to-use example
```json
{ "type":"simple", "shortcode":"menu_book", "_items":[], "atts":{
  "categories":[3,4,5,6], "per_page":6, "start":"first", "title_tag":"h3",
  "show_text":"yes", "show_weight":"yes", "show_price":"yes",
  "turn":"yes", "paper_colour":"", "accent":"", "after_add":"bump" } }
```

## Notes
- Also takes the shared **Advanced** tab (`css_class`, `css_id`, `css_style`, position…) on its own outer tag.
- Markup: `.sc-mbk > .sc-mbk__tabs[role=tablist] > button.sc-mbk__tab[role=tab][aria-controls]` + `.sc-mbk__book > .sc-mbk__page--l (.sc-mbk__panel[role=tabpanel] > title, p description, ul > li.sc-mbk__item[data-line] > .sc-mbk__name (a.sc-mbk__link > b, span text, span.sc-mbk__stamp) + .sc-mbk__gp (weight, em price) + button.sc-mbk__add[data-variant] | a.sc-mbk__choose; p.sc-mbk__result[role=status]) + i.sc-mbk__spine + .sc-mbk__page--r[aria-hidden] (figure > img.sc-mbk__photo + figcaption.sc-mbk__caption) + .sc-mbk__leaf`. The name link carries a class so the theme's `a:not([class])` underline rule does not reach it.
- The stamp sits in `.sc-mbk__name`, at the top-right of the name's row (1.0.1+), so it never covers the description, the weight, the price or the button.
- CSS variables on `.sc-mbk`: `--mbk-paper`, `--mbk-ink`, `--mbk-accent`, `--mbk-tab`.
- Events after an add: `fw-shop-cart-added` (bubbles) and `fw-shop-cart-changed` on document; every `[data-fw-shop-count]` gets the count. A refused add shows its message in `.sc-mbk__result.is-error`.
- Without JavaScript every panel is shown one under the other and the tabs and leaf are hidden. Re-init after AJAX: `window.upwMenuBookInit(scope)` (also runs on `fw:shortcode:render`).
- Static template preview: works with `tools/shop-shim.js` (it answers `cart/add`).
