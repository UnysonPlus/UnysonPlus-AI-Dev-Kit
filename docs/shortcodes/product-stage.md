<!-- SPDX-License-Identifier: CC-BY-NC-SA-4.0 -->
# `product_stage` — Product Stage

A first screen for a product line: one big cut-out product in the middle, a radial glow in its colour, a huge faint word sliding behind it (marquee), up to eight garnish cut-outs floating round it, and a pick per product. A pick swaps together: the product (tips out left, swings in from the right), the glow colour, the word, the copy (overline, name + italic second line, text, price, button; blur-fade) and the garnish (flies out radially, the new set flies in staggered; bobs; drifts with the pointer by depth). Auto-advance with a progress bar until the first user pick. Works with the Shop (cart/add + fly to the header cart). Needs Animation Engine 1.6.24+; the Shop is optional.

Since 1.0.3 the cart goes through the Shop's `window.fwShopCart` (Shop 1.0.16+; see `docs/extensions/shop.md`): no helper → the button follows its product link.

**A download** (Shortcodes Library, Animation Engine group; source `UnysonPlus-Library/shortcodes/product-stage/`). On a site without it, install it first: `describe_element` says so.

## Build rules
- Put it first on the page in a **full-width** flexbox / section with **no padding**; it holds the page's H1 (`name_tag: h1`, default).
- Every `image` is a cut-out on transparency (PNG/WebP), all the same way up and framing, ≥ 900 px tall. The first is the LCP (eager, `fetchpriority=high`).
- Garnish: small cut-outs (fruit slices, leaves, beans), ~400-800 px; four per product, each reused in two slots.
- Sell through the Shop with `shop` = the variant's **SKU** (survives import; ids do not). Leave `price` and `btn_link` empty so the Shop's price and the cart are used.
- Set `top` to the height of a header that floats over the page (default 100).
- `accent: yes` when the rest of the page should follow the product colour: style elsewhere with `var(--stage-tint)` / `var(--stage-tint-deep)` (set on `:root`, first product's value printed server-side).
- Dark `bg` (default `#14100d`) with light `ink` reads best; a light bg works with dark ink.

## Atts
| key | type | default | value shape / choices | what it does |
|---|---|---|---|---|
| `items` | addable-popup | `[]` | rows below | One pick each, in order; the first opens. |
| `items[].image` | upload | — | `{ "attachment_id":"12", "url":"…" }` | Required (rows without it are skipped). |
| `items[].alt` | text | `''` | | Empty = Media Library alt, else the name. |
| `items[].shop` | text | `''` | SKU or product id | Variant by SKU (`FW_Shop_Variants::by_sku`), else product id → default variant. Published products only. |
| `items[].overline` | text | `''` | | Empty = the global `overline`. |
| `items[].name` / `items[].name_2` | text | `''` | | Empty name + shop = the product title. `name_2` in italic on its own line. |
| `items[].pick_label` / `items[].pick_note` | text | `''` | | Pick words (empty = name + name_2) and small line (empty = price). |
| `items[].text` | textarea | `''` | | |
| `items[].price` | text | `''` | | Empty = `FW_Shop_Render::price_html` of the variant (sale shown), or none. |
| `items[].btn_text` / `items[].btn_link` | text | `''` | URL or `#id` | Empty text: "Add to cart" (buyable shop product) / "See it" (not buyable: product page) / no button. A link wins over the cart. |
| `items[].colour` / `items[].deep` | color | `#e2621b` / `''` | | Glow, pick, dot. Deep empty = `color-mix(colour 32%, #000)`. |
| `items[].word` | text | `''` | | Word behind; empty = name. |
| `items[].garnish_1`…`garnish_4` | upload | — | | Garnish cut-outs (`medium_large` size used). |
| `overline` | text | `''` | | Global overline. |
| `name_tag` | select | `h1` | `h1` `h2` `h3` `p` | |
| `more_text` / `more_link` | text | `''` | | Optional link under the copy. |
| `picks_label` | text | `''` | | Tablist / region aria-label; empty = "Choose a product". |
| `layout` | select | `right` | `right` `left` `under` | Picks right of the product / left (copy right) / in a row under the copy (product right). ≤ 1180 px: copy + product, picks row under; ≤ 760 px: product, picks grid, copy. |
| `height` | select | `screen` | `screen` `auto` | `screen` = 100svh, 640–1000 px. |
| `top` | slider | `100` | 0–200 px | Top padding (floating header). |
| `size` | slider | `76` | 40–90 | Product height: `min(size vh, size × 9.2 px)`; box aspect from the image. |
| `label_text` / `label_y` | text / slider | `''` / `55` | 5–95 % | Brand printed over a blank label + "No. n" (multiply blend), centred at `label_y`. |
| `counter` | switch | `yes` | | "01 / 04". |
| `button_style` / `button_size` | button-style-picker | `''` | `btn-<slug>` | Empty style = the stage's own light pill (`.sc-pst__btn--own`). |
| `auto` | slider | `7` | 0–20 s | 0 = off. Stops on first user pick; pauses < 35 % in view and in hidden tabs. |
| `slots` | select | `around` | `around` (8) `few` (4) `custom` `none` | Garnish places. |
| `slots_custom` | textarea | `''` | lines `x, y, size, garnish, depth, front, blur` | In product heights from its centre; x/y −1–1, size 0.05–0.4, garnish 1–4, depth 0–1, front/blur 0/1. Max 8. Invalid/empty → `around`. |
| `garnish_size` | slider | `100` | 50–150 % | |
| `drift` / `bob` | switch | `yes` | | Pointer drift (fine pointers only; product leans ±3°) / slow bob. |
| `word_on` / `word_speed` / `word_font` | switch / slider / select | `yes` / `40` / `heading` | 0–120 s; `heading` `serif` `same` | Marquee; 0 = still; font = the name's (italic) / Georgia italic / the name's upright. |
| `accent` | switch | `no` | | `--stage-tint`, `--stage-tint-deep` on `:root`. |
| `entrance` | switch | `yes` | | CSS rise from 0.1 opacity. |
| `bg` / `ink` | color | `#14100d` / `#f4ecdd` | | |
| `glow` | slider | `55` | 0–100 % | Glow opacity. |
| `word_alpha` | slider | `7.5` | 2–30 % | Word opacity (colour-mixed from `ink`). |
| + the shared Advanced tab | | | | |

## Behaviour
- Server prints the first product whole (LCP image, copy, word, glow vars); every product's data in `data-pst` (JSON). An inline script adds `is-pst-js` (and `is-pst-still` under reduced motion).
- Garnish placement uses the picture's **drawn** rect (object-fit contain): unit `u = max(h, 0.75w)`; slots clamp away from the picks and the copy (free side) and above a picks row underneath.
- Garnish avoidance (1.0.2+): each piece's box (plus 10 px + depth × 22 px for bob/drift) is tested against the picks' and the copy's layout boxes (offset-based, so the entrance's rise does not skew it); a hit moves to the nearest clear spot on the stage (≤ max(3 × width, 260 px) away), else the piece is skipped.
- Swap: 420 ms out (`is-pst-out`, `is-leave`, garnish `is-off`), fill, wait for the new image (≤ 600 ms), enter; busy 500 ms. Keyboard: tablist, arrows/Home/End.
- Shop: `fw_shop_nonce` (admin-ajax) → POST `fw-shop/v1/cart/add` `{variant, qty:1}`; updates every `[data-fw-shop-count]`, fires `fw-shop-cart-changed` (document) and `fw-shop-cart-added` (bubbling, `{line,count,variant}`); the picture flies to the first visible cart count (WAAPI); a polite status line gets the Shop's message.
- Reduced motion (engine setting respected): instant swap, no bob/drift/marquee/auto/fly. Editor / Live Editor / no JS: first product, still.
- Classes set by script: `is-pst-js`, `is-pst-still`, `is-pst-out`, `is-pst-auto`, `is-swap`, `is-leave`, `is-enter`, `is-off`, `is-front`, `is-blur`, `sc-pst__gar`, `sc-pst__fly`, `is-pst-bump` (all protected from the Asset Optimizer).
