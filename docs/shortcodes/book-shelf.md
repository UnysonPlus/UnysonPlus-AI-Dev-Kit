<!-- SPDX-License-Identifier: CC-BY-NC-SA-4.0 -->
# `book_shelf` — Book Shelf

A full-width bookcase of Shop products: one shelf per `fw_product_cat` term (brass label), one book per product, each a small CSS 3D book turned `angle_min`–`angle_max` degrees so cover and spine show (hover/focus turns it face out and lifts it 8 px). `+` adds the default variant through `fw-shop/v1/cart/add` (as Product Wall; updates `[data-fw-shop-count]`, fires `fw-shop-cart-changed` / `fw-shop-cart-added`) while the book slides toward the reader, opens to its first line (cover with a back face = endpaper + bookplate), closes and drops onto the pile: one fixed tray per page stacking a spine per book, with count, total and the cart link. Needs Animation Engine 1.6.24+ and Shop 1.0.1+.

Since 1.0.3 the cart goes through the Shop's `window.fwShopCart` (Shop 1.0.16+; see `docs/extensions/shop.md`): no helper → `+` goes to the book's link.

**A download** (Shortcodes Library, Animation Engine group; source `UnysonPlus-Library/shortcodes/book-shelf/`). On a site without it, install it first: `describe_element` says so. Public doc: `/animation-engine/book-shelf`.

## Build rules
- Data per product: cover = featured image (products without one are left out; the editor names them), title = name (links to the product), author = excerpt, first line = first paragraph of the content (≤ ~240 chars), spine colour = canvas average of the cover's left 10% (fallback `spine`; ink black/white by contrast; covers from another origin without CORS use the fallback).
- No `+` for: required add-on groups, out of stock, price hidden / catalogue mode, or the shop not selling. Products with options add their default variant.
- `categories` are term ids in shelf order; a Starter Site maps them (Shop 1.0.14+ parts map lists `book_shelf`).
- Put it in a full-width section. Books are sized by a container query to fill `across` per row (70–150 px); ≤ 760 px they are 96 px and each shelf scrolls sideways (30 px headroom above for the lift, no scroll-snap).
- The pile is a page singleton built by the first instance with `pile: yes`; it counts books added from shelves this visit (sessionStorage), not the whole cart. `pile_show: first` keeps it hidden until the first `+`.
- Reduced motion: no flight, the spine appears on the pile. First shelf's images eager, the rest lazy. aria-live message on add.

## Atts
| key | type | default | value shape / choices | what it does |
|---|---|---|---|---|
| `source` | select | `category` | `category` `all` | Picked categories in order, or every non-empty one by name. |
| `categories` | multi-select | `[]` | `fw_product_cat` term ids | One shelf each. |
| `shelves` | slider | `4` | 1–12 | Max shelves. |
| `per_shelf` | slider | `12` | 2–30 | Max books per shelf. |
| `orderby` | select | `menu` | `menu` `date` `title` `price` `price-desc` | |
| `look` | select | `painted` | `painted` `walnut` `black` | Cabinet. |
| `labels` | switch | `yes` | | Brass shelf labels. |
| `lights` | switch | `yes` | | Three picture lights. |
| `radius` | slider | `14` | 0–40 px | Bookcase corner rounding (the case clips to it; its shadow stays). 0 for a case that runs to the screen edges. |
| `across` | slider | `12` | 5–18 | Books filling the width. |
| `angle_min` / `angle_max` | slider | `36` / `46` | 10–60° | Per-book turn range. |
| `spine` | color | `''` | | Fallback spine colour (empty = dark green). |
| `entrance` | switch | `yes` | | Books rise in per shelf. |
| `pile` | switch | `yes` | | The pile tray. |
| `pile_show` | select | `first` | `first` `always` | When the tray appears. |
| `pile_title` `pile_empty` `pile_hint` `pile_link` `pile_note` | text | `''` | | Pile words (empty = defaults; `pile_note` after the total on wide screens). |
| `open` | switch | `yes` | | Open to the first line before the drop. |
| `first_label` | text | `''` | | First page heading ("Chapter one"). |
| `bookplate` / `bookplate_2` | text | `''` | | Bookplate (site name) + small line. |
