<!-- SPDX-License-Identifier: CC-BY-NC-SA-4.0 -->
# `product_wall` — Product Wall

A wall of Shop product pictures (a grid of links, one per product, with name + price tags, an optional centred mark and a hint). A click flies the product's big picture from its tile up close: a FLIP of a box in the picture's aspect ratio from the tile's cover rect to a framed spot, while a `clip-path: inset()` on the stage opens from the tile's rect to the full window (1100 ms, `cubic-bezier(.76,0,.24,1)`). Then the panel fades in beside it with kind (first category), name, the Shop's price HTML, the short description, the option buttons/swatches and Add to cart. Arrows / ←→ change product inside the stage (crossfade + panel swap); Back / Esc flies it home and returns the focus to its tile. Cart: `fw-shop/v1/cart/add`, then the picture (or an uploaded icon that rides up) flies to the header cart and the count bumps. Needs Animation Engine 1.6.24+ and the Shop 1.0.1+.

Since 1.0.4 the cart goes through the Shop's `window.fwShopCart` (Shop 1.0.16+; see `docs/extensions/shop.md`): no helper → "See the product" instead of the add button.

**A download** (Shortcodes Library, Animation Engine group; source `UnysonPlus-Library/shortcodes/product-wall/`). On a site without it, install it first: `describe_element` says so. Without the Shop it renders nothing (an editor notice says so).

## Build rules
- Put it first on the page in a **full-width** flexbox / section with **no padding**; `overlay` (if set) is the page's H1 (`overlay_tag: h1`, default).
- Products come from the Shop: give each a wall picture (its product picture) and a **large same-view version (≥ 2000 px) as gallery picture 1**, then `stage_image: gallery`. All shot alike (background, light, angle, framing); 16:9 suits the stage. Leave room on the panel's side.
- Sizes / colours are Shop product **options + variants** (not element atts). A colour option with `style: swatch` and `colors` shows round swatches.
- Six products at 3 columns fill a 3 × 2 screen wall; on phones 2 columns.
- Keep `button_style` on a Theme Settings preset (the site default is preselected).

## Atts
| key | type | default | value shape / choices | what it does |
|---|---|---|---|---|
| `source` | select | `featured` | `featured` `category` `picked` `all` | Which products (`FW_Shop_Products::query`). |
| `categories` | multi-select | `[]` | `fw_product_cat` term ids | For `category`. |
| `products` | multi-select | `[]` | `fw_product` ids | For `picked`, in this order. |
| `count` | slider | `6` | 2–24 | Max on the wall. |
| `orderby` | select | `menu` | `menu` `date` `title` `price` `price-desc` | Ignored for `picked`. |
| `wall_image` | select | `featured` | `featured` `gallery` | Tile picture (`large` size, srcset; the first row eager + `fetchpriority=high`). |
| `stage_image` | select | `featured` | `featured` `gallery` `second` | Up-close picture (full + srcset, `sizes=100vw`); falls back to the product picture. |
| `columns` / `columns_phone` | slider | `3` / `2` | 1–6 / 1–3 | ≤ 860 px uses `columns_phone`. |
| `height` | select | `screen` | `screen` `auto` | `screen` = 100svh (min 560), rows share it; `auto` = 16:10 tiles. |
| `gap` | slider | `3` | 0–24 px | Seams. |
| `seam_colour` | color | `#050506` | | Seams + stage background. |
| `focus` | text | `''` | `50% 60%` | `object-position` of the tiles. |
| `tags` | select | `always` | `always` `hover` `none` | 1.0.3+: the tag spans the tile's foot with its own dark gradient + text-shadow, so it reads on light pictures and fades with the tag. `hover` shows always on `hover:none` devices. A tag colliding with the mark or hint gets `is-under` (shown on its tile's hover/focus). |
| `dim` | switch | `yes` | | Others at `brightness(.62)` on hover (hover devices). |
| `overlay` / `overlay_logo` / `overlay_tag` | text / upload / select | `''` / — / `h1` | `h1` `h2` `p` | Centred mark; visually hidden ≤ 860 px (still read). |
| `hint` | text | `''` | | Small line at the bottom. |
| `stage_x` / `stage_y` | slider | `33` / `50` | 20–80 / 30–70 % | Picture centre up close (desktop). Past 50 the panel moves to the left; the picture grows (up to 1.3×) to reach both screen edges. |
| `stage_zoom` / `phone_zoom` | slider | `106` / `80` | 90–160 / 60–140 % | Of a cover box of the stage (desktop) / of the top 62 % (phone, centred at 50 % / 29 %). |
| `kind` | select | `category` | `category` `none` | Small line above the name. |
| `name_tag` | select | `h2` | `h2` `h3` `p` | |
| `spec` | switch | `yes` | | Excerpt, `nl2br`, `br`/`em`/`strong` kept. |
| `details` | text | `''` | | Link words to the product page; empty = none. |
| `button_label` | text | `''` | | Empty = "Add to cart". Not selling / price hidden → "See it" link. Sold-out variant → its stock label, disabled. |
| `button_style` | button-style-picker | site default | `btn-<slug>` | No style at all → `.sc-pwall__add--plain`. |
| `back_label` | text | `''` | | Empty = "Back to the wall". |
| `counter` | switch | `yes` | | "01 / 06" (hidden ≤ 860 px). |
| `over_header` | switch | `no` | | No: under a fixed/sticky header (stage `z-index` = header − 1) or below a static one (stage `top` = its bottom). Yes: `z-index` 100050. |
| `panel_bg` | color | `''` | | Set → boxed panel (`.sc-pwall__stage--boxed`). |
| `text_colour` / `accent` | color | `''` | | `--pwl-ink` (#efe9df) / `--pwl-accent` (fallback `var(--color-primary)`): price, kind, focus ring. |
| `flight` | slider | `1100` | 500–2000 ms | Back = 82 % after 150 ms. |
| `entrance` | switch | `yes` | | Tiles + mark from 0.1 opacity when in view. |
| `fly` / `fly_icon` | select / upload | `picture` / — | `picture` `icon` `none` | `icon` with no upload falls back to `picture`. |
| + the shared Advanced tab | | | | |

## Behaviour
- Server prints the wall (tile `<a href>` with `aria-label` "Name, price. See it up close") and an empty stage shell (`role=dialog aria-modal`, `hidden`); every product's data in `data-pwl` (items: id, name, url, kind, spec, price, options, first, vars [id, attrs, price, out, stock], buy, alt, stage {src, srcset, w, h}). Inline script adds `is-pwl-js` (+ `is-pwl-still` under reduced motion).
- JS moves the stage to `<body>` (a transformed ancestor would trap `position: fixed`), locks scroll on `<html>` (`sc-pwall-locked`, scrollbar gap padded).
- Modifier / middle clicks keep the link. Focus trap inside the stage; ←→ ignored inside a radio row; keys handled on the document while open (a disabled busy button drops focus).
- Events: document `fw-shop-cart-changed` `{count}`; stage `fw-shop-cart-added` (bubbles) `{line, count, variant}`. Counts `[data-fw-shop-count]` get text + `data-n`; the visible cart link gets `fw-shop-bump` (from the Shop).
- Editor / Live Editor: wall only, no stage, no script.
- Classes: `.sc-pwall__tile` `__tag` `__mark` `__hint` `__stage` `__box` `__shade` `__panel` `__kind` `__name` `__price` `__spec` `__opts` `__choice` `__add` `__see` `__details` `__note` `__nav` `__back` `__count` `__prev` `__next` `__fly`.

Public page: https://docs.unysonplus.com/animation-engine/product-wall
