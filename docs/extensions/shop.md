<!-- SPDX-License-Identifier: CC-BY-NC-SA-4.0 -->
# shop extension

A store built into Unyson+ (version 1.0.1). The catalogue (roadmap Phase 1): products, options and variants,
stock, digital files, extra fields from Custom Fields, Import / Export and catalog mode. **Selling** (Phase 2): a
cart, a one-page checkout paid through the shared `payments` extension, delivery zones, orders with their admin and
emails. A shop starts in catalog mode (products end in an enquiry button); it sells once
`FW_Shop_Checkout::start_selling()` ran (Shop → Settings → "Start selling online"). **How you get it:** not in the core-only plugin zip; download + activate it from
**Unyson+ → Extensions**. Guard calls with `class_exists( 'FW_Shop_Products' )`. Public pages:
https://docs.unysonplus.com/extensions/shop · roadmap `/extensions/shop/roadmap`.

Different from the `woocommerce` extension, which integrates a site that runs WooCommerce. On a site with
WooCommerce active, Shop's addresses default to `catalog` / `catalog-item` / `catalog-category`.

## Provides

- **Post type `fw_product`** (Shop → Products; public, `show_in_rest`, classic editor), taxonomies
  `fw_product_cat` (hierarchical) and `fw_product_tag`. Title = name, content = long description, excerpt = short
  description, featured image = main picture, `menu_order` = order on the shop page. Addresses from settings:
  archive `shop`, product `product`, category `product-category`.
- **Every product has at least one variant.** A product without options has exactly one, with empty `attrs`. Price,
  sale price, SKU, stock and picture are on the variant, never on the product.
- **Product** (`FW_Shop_Products`): `get( $id )` → `{ id, title, slug, url, status, excerpt, content, image_id,
  gallery[], type physical|digital|service, featured, options [ { name, values[], style buttons|swatch|select,
  colors{} } ], variants[], has_options, price_min, price_max, on_sale, in_stock, manage_stock, low_stock,
  backorders no|notify|yes, weight, length, width, height, sale_from, sale_to, price_hidden, files[],
  download_limit, download_days, categories[], tags[] }`; `create( $data )`, `save( $id, $data, $stock_reason )`
  (only the keys given; `price` / `sale_price` / `sku` / `stock` are a shortcut for the one variant of a product
  without options; `variants` replaces them all; `categories` / `tags` take names, slugs or ids), `query( $args )`
  → `WP_Query` (`category`, `tag`, `featured`, `on_sale`, `in_stock`, `ids`, `search`, `orderby`
  menu|date|title|price|price-desc|rand, `per_page`, `page`), `find_by_handle( $slug )`, `default_variant( $p )`,
  `meta( $id )`, `refresh_mirrors( $id )`. Meta `_fw_shop` (array) + mirrors for queries `_fw_shop_price`,
  `_fw_shop_max_price`, `_fw_shop_on_sale` 1|0, `_fw_shop_stock_status` instock|outofstock, `_fw_shop_featured`,
  `_fw_shop_sku`.
- **Variants** (`FW_Shop_Variants`; table `{prefix}fw_shop_variants`): row `{ id, product_id, attrs { Size: 'M' },
  sku, price, sale_price|null, stock, image_id, weight|null, enabled }`, plus on a read product `current`,
  `on_sale`, `available` (null = stock not counted), `status` in|low|out|backorder, `label`.
  `for_product()`, `get()`, `find( $product_id, $attrs )`, `by_sku()`, `combinations( $options )`,
  `sync( $product_id, $rows, $reason )` (makes the rows EXACTLY these), `key( $attrs )`, `label()`.
- **Stock** (`FW_Shop_Stock`; tables `fw_shop_stock_log`, `fw_shop_holds`): `change( $variant_id, $delta, $reason,
  $note, $ref )`, `set( $variant_id, $qty, $reason, $note )`, `available()`, `status()`, `can_buy( $variant, $qty )`,
  `hold( $variant_id, $qty, $token, $minutes? )` / `commit( $token, $ref )` / `release( $token )`, `held()`, `prime_held( $ids )`,
  `history( $args )`, `reasons()` (first, restock, adjust, damaged, returned, sale, refund, import, pos). The ONLY
  place a stock number changes. One email when a variant reaches its low level.
- **Digital files** (`FW_Shop_Files`; table `fw_shop_downloads`): uploads kept in `uploads/unysonplus/shop-files/`
  (denied by `.htaccess`, random names); `grant( $product_id, { email, user_id, ref } )` → token,
  `links( $token )`, `usable( $grant )`, `revoke( $token )`; served at `?fw_shop_download=TOKEN&f=FILEKEY`. Grants
  are made when an order is paid, and revoked when it is cancelled or refunded in full.
- **Extra fields** (`FW_Shop_Fields`): a Custom Fields group whose location includes `fw_product` shows on the
  product editor (Custom Fields does that); `specs( $product_id )` → `[ { title, rows: [ { name, label, value,
  html, type } ] } ]`, shown as tables on the product page.
- **Catalog mode** (`FW_Shop_Catalog_Mode`; table `fw_shop_enquiries`): `shows_price( $product )`,
  `button( $product )` → `{ type enquiry|link|none, label, url }`, `enquire( { product, variant?, qty?, name,
  email, phone?, message? } )` → id | `WP_Error` (kept, emailed, added to the CRM as a contact + timeline entry
  when the CRM is active), `query()`, `count()`, `set_status( $id, new|answered|closed )`. REST
  `POST /wp-json/fw-shop/v1/enquiry` → `{ ok, message }` (public; trap field, 2-second minimum, 5 per 10 minutes).
- **Settings** (`FW_Shop_Settings`; option `fw_ext_shop`): `currency` (the Payments currency when Payments is
  active), `show_prices` yes|no|members, `button` enquiry|link|none, `button_label`, `button_link`,
  `enquiry_email`, `enquiry_note`, `weight_unit`, `size_unit`, `per_page`, `columns`, `phone_columns` 1|2, `low_stock`,
  `low_stock_email`, `hold_minutes`, `shop_base`, `product_base`, `category_base`, and for selling `selling` 0|1,
  `cart_page`, `checkout_page`, `guest_checkout` yes|no, `order_email`, `order_prefix` (`S-`), `terms_url`.
  `get()`, `save()`, `selling()`, `money( $amount, $currency? )`, `plain()`, `parse()`.
- **Render** (`FW_Shop_Render`): `grid( $args )`, `card( $product, $args )`, `price_html( $product, $variant? )`,
  `single( $product )`, `action( $product, $variant )`, `specs( $product_id )`, `related( $product )`,
  `category_links()`. Views `views/single.php`, `views/archive.php` (theme override:
  `framework-customizations/extensions/shop/views/`); a product built in the page builder uses the theme's own
  template.
- **Elements** `shop_products` ("Products") → [`../shortcodes/shop-products.md`](../shortcodes/shop-products.md);
  `shop_cart` ("Cart") and `shop_checkout` ("Checkout"), no atts of their own →
  [`../shortcodes/shop-cart.md`](../shortcodes/shop-cart.md), [`../shortcodes/shop-checkout.md`](../shortcodes/shop-checkout.md).
  Plain shortcode `[shop_cart_link]` = "Cart" + the item count, linked to the cart.
- **Cart** (`FW_Shop_Cart`; table `fw_shop_carts`, cookie `fw_shop_cart`, merged into the account at login):
  `add( $variant_id, $qty )` / `set()` (0 removes) → true | `WP_Error`, `set_coupon( $code )` (Payments coupons,
  source `shop`), `clear()`, `items()`, `contents()` → `{ lines[ { variant_id, product_id, name, variant, sku, type,
  qty, max, price, total, weight, url, image } ], count, subtotal, weight, needs_shipping, coupon, notices[] }`
  (priced NOW; corrected and explained when stock fell), `totals( $contents, { address, shipping_method, email } )`
  → `{ subtotal, discount, coupon, coupon_label, coupon_error, methods[], shipping, shipping_method,
  shipping_label, shipping_error, tax, tax_label, tax_included, total, currency, coupon_items }`, `url()`,
  `checkout_url()`. Stores no price, ever.
- **Delivery** (`FW_Shop_Shipping`; option `fw_ext_shop_shipping`): zones `{ name, countries[] | ['*'],
  postcodes "1000-1999\nSW*", methods[ { id, type flat|weight|free|pickup, label, cost, per_unit, min_order } ] }`,
  first zone that fits wins; no zones = free everywhere; an address in no zone cannot order. `zones()`,
  `save( $zones )` (countries may be text "PH, SG"), `methods_for( $address, $contents )` → `[ { id
  "<zone>-<method>", label, cost } ]` cheapest first | `WP_Error`, `countries()` (what the checkout offers),
  `all_countries()`.
- **Checkout** (`FW_Shop_Checkout`): `place( { email, name, phone?, address{ line1, line2, city, state, postcode,
  country }, shipping_method, payment "gateway:method", note?, create_account?, terms? } )` → `WP_Error` (code =
  the field) | `{ order, status redirect|on_hold|paid, redirect?, instructions? }`. Re-reads and re-prices the
  cart, holds stock (token = order key), calls `FW_Payments::charge()` (source `shop`, source_id = order id,
  reference = order number). `payment_methods( $total, $country )`, `start_selling()` / `stop_selling()`,
  `mark_paid( $order_id )`, hourly `cleanup()` (pending checkouts past the hold time → cancelled).
- **Orders** (`FW_Shop_Orders`; tables `fw_shop_orders`, `fw_shop_order_items` (a COPY of each line),
  `fw_shop_order_events`): statuses pending · on_hold · paid · packed · shipped · completed · cancelled · refunded.
  `get( $id )` (with `items`, `needs_ship`), `get_by_number()`, `find_by_key( $number, $key )`, `query( { status
  ('open' = paid+packed+on_hold), user_id, email, search, with_pending, per_page, page } )`, `count()`,
  `update( $id, { tracking, note, meta… } )`, `move( $id, $from[], $to, $note )` (the ONLY status change; true
  for the call that made it), `log()`, `events()`, `url( $order )` (buyer's page `?fw_order=&key=` on the checkout
  page), `admin_url( $id )`.
- **Emails** (`FW_Shop_Emails`, through `wp_mail`): how_to_pay, receipt, shipped, cancelled, refunded to the
  buyer; new_order to the shop once per order. Filter `unysonplus_shop_email( $mail|false, $type, $order )`.
- **Add-ons** (`FW_Shop_Addons`, Shop 1.0.4+; editor tab **Add-ons**): groups of extras sold with a product as ONE
  cart line. Meta `addons` = `[ { key, name, min, max (0 = no limit; = min for "exactly N"), free (picks included,
  the dearest ones), repeat 0|1 (a choice picked more than once, e.g. a box of 6), choices: [ { key, label, price,
  image_id, variant_id (stock drawn from that variant, e.g. the single bun), off ("Not today") } ] } ]`; write it
  with `FW_Shop_Products::save( $id, [ 'addons' => $groups ] )` (cleaned; keys kept or made). Picks =
  `{ group: { choice: n } }`. `FW_Shop_Cart::add( $vid, $qty, $picks )`, `quote( $vid, $picks, $qty )` →
  `{ price, total, addons }`, `FW_Shop_Addons::price( $product, $picks, $qty )` (the only pricing; WP_Error for
  sold out / not today / rule not met). Cart line key = `vid` or `vid~fingerprint`; lines and order items carry
  `addons { text, picks: [ { group, label, qty, price, variant_id } ] }` (column `order_items.addons`, DB v3).
  Holds and stock use `FW_Shop_Addons::stock_needs( $items )`. The product page picker is rendered inside the Add
  to cart form (`FW_Shop_Addons::picker()`); it fires `fw-shop-addons-full` and sets `is-full` on a filled group.
  Carried by the Shop JSON (stock links as `{ product handle, sku, attrs }`), not the CSV.
- **REST** `fw-shop/v1` (403 in catalog mode): `GET cart`, `POST cart/add` (`variant, qty, addons`),
  `POST cart/price` (same body; the line's price, adds nothing; `partial: 1` prices unfinished picks without the
  "choose at least" check and adds `receipt: [ { label, qty, price_html } ]`), `cart/add` answers with `line` (the key), `POST cart/set` (`line` key or `variant`, `qty`),
  `POST cart/coupon`, `POST checkout/quote`, `POST checkout`. The checkout script calls `checkout/quote` on change of any `[data-fw-shop-requote]` field and, debounced 600 ms, on input (the postcode); a submit while the address is unpriced or a quote is in flight waits for it and, when the choices or summary HTML changed, shows `fwShop.requoted` instead of placing (the server still refuses a stale `shipping_method`). Answers carry the pages' own HTML (`FW_Shop_Pages`). Logged-in browsers
  send `X-WP-Nonce` from `admin-ajax.php?action=fw_shop_nonce`.
- **Products element: Add to cart on cards** (1.0.7): `add_button` (`yes`/`no`, default `no`), `add_label`, `options_label`.
  `FW_Shop_Render::card( $p, [ 'add_button' => true ] )` / `card_button( $p )`: a product with no options and no
  add-ons gets `button[data-fw-shop-card-add=<variant id>]` (shop.js posts `cart/add` qty 1, updates
  `[data-fw-shop-count]`, fires `fw-shop-cart-added`), the rest a "Choose options" link; nothing when not selling,
  the price is hidden or it is out of stock.
- **Seats** (1.0.11, `FW_Shop_Seats`; product meta key `seats`; public page `/extensions/shop/seats`): a product
  sold seat by seat, one product per performance. Settings `{ on, layout (text), bands [{ key, name, price, color }],
  stage, limit, standing { name, count, price }, prefix, built }`. Layout: one row per line, `A 1-14` / `14-1` /
  `1-6,9-14`, then `band Name [numbers]`, `gap 7`, `offset 1`, `restricted`, `wheelchair`, `companion`, `house`
  (enabled 0, never sold); `section Name` (labels become "Name A7"), `space`. `parse( $text, $bands )` →
  `{ sections, seats, errors }`; `plan( $id )`; `generate( $id, $confirm )` makes one variant per seat (option
  "Seat", stock 1 when new, existing keep stock) + one standing variant (count delta from `built.standing`), sets
  `manage_stock` 1 / `backorders` no; refuses with `WP_Error fw_shop_seats_sold` (data = labels) to delete sold
  seats unless `$confirm`; `copy( $from, $to )`; `map( $id )` → `{ bands, sections [{ name, rows [{ name, offset,
  seats [{ id, label, n, x, band, kind seat|wheelchair|companion, restricted, state free|taken|house, price }] }] }],
  standing, free, total, limit, stage }` (taken = stock − holds ≤ 0; never buyer data); `add( $id, $seat_ids,
  $standing )` → `{ ok, added, taken, message }` within `limit`. REST `GET seats?product=ID` (public, no-store, + 
  `in_cart`, `selling`), `POST seats/add` (`product, seats[], standing`). No cart holds (checkout holds only); the
  limit is enforced on add and as a cart notice (filter `unysonplus_shop_cart`) that blocks checkout; no low-stock
  mail for seated products. Admin box "Seating plan"; a seated product (or one with > 200 variants) is saved
  without touching its variants. `FW_Shop_Stock::prime_held( $ids )` reads holds for many variants in one query
  (used by `FW_Shop_Products::get()`). JSON import/export carry `seats`; CSV does not.
- **The shop's own words and named performances** (1.0.15): settings `shop_title` (shop page heading via `get_the_archive_title` + `post_type_archive_title`, so the document / SEO title follows; category pages head with the plain term name) and `add_label` (the product page's Add to cart text and `data-label`). Seated products take `seats.label` ("Thu 8 Jan, 7.30pm"; empty: title) and `seats.show` (empty: the one category); `FW_Shop_Seats::names()` returns { show, label, name }, `map()` and `GET fw-shop/v1/seats` carry `label` and `show` (a Seat Map picker shows `label`), and the cart line name is `names()['name']` ("Show, label"), copied to the order. `copy()` keeps the target's own label.
- **Packing slips and invoices** (1.0.13): `FW_Shop_Documents`. `slip_url( $ids )` (signed `admin-post.php?action=fw_shop_slips&orders=…`, up to 100, shop capability), `slip_lines( $order )` (physical items less refunded qty, add-ons without prices), `slips_html( $orders )` (one `.sheet` per order, oldest first, page break when printed). Settings `slip_address` (empty: the Payments seller address) and `slip_note`; filters `unysonplus_shop_packing_slip_items`, `unysonplus_shop_packing_slip_html`. Invoices are Payments' (`FW_Payments_Invoices`, one numbered sequence for the site): `invoices( $order )` lists the order's invoice and credit notes, `can_make_invoice` / `make_invoice` give an order paid before invoices were switched on its invoice (logged as `invoice` in the history). Never number a document in the Shop. Admin: the order's Papers panel; the Orders list ticks orders and prints their slips. Docs: `/extensions/shop/orders#packing-slips-and-invoices`.
- **Addresses and Starter Site maps** (1.0.12): the shop rebuilds its rewrite rules once whenever its version or the shop / product / category bases change (option `fw_ext_shop_rewrite_sig`), so product pages never 404 after an install, an update or WooCommerce being switched; no Permalinks re-save. The Starter Site part maps `products` (ids) on `shop_product_form`, `product_wall`, `product_arc`, `weigh_scale`, `product` on `shop_product_builder` (1.0.17) and `categories` (ids) on those plus `shop_products`, `menu_book`; add a new id-picking element to these lists in `FW_Shop_Starter_Site::_part` (an element's own `fw_starter_site_parts` filter may not be loaded at export time, because shortcode configs load lazily).
- **Product Form box** (1.0.10): the items in the box stand `--fw-shop-pf-lift` (default `12px`, set on `.fw-shop-pf__box`) above the floor via the `translate` property, and settle to the floor when `.is-closed`; the landing squash animates `scale` only, so a theme may change the item's resting `transform`. Do not add a second lift in a theme (it would replace this one).
- **Refunds from the order** (1.0.9): `FW_Shop_Refunds::make( $order_id, { items: { item_id: qty }, shipping: bool|amount,
  amount: null|float, restock, reason, online } )` → true|WP_Error; `suggest()` (item share after discount + delivery +
  added tax, capped at `left()`), `shipping_left()`, `refunded_qty()`, `restocked_qty()`. Money through
  `FW_Payments::refund( charge, amount, { online, note } )`; no charge → `applied()` directly. Meta `refunds[]`
  { at, by, amount, items, shipping, restock, reason, how online|recorded } and `restocked` { item_id: qty };
  `give_back_stock()` skips restocked qty. `FW_Shop_Refunds::$current` is set during `unysonplus_shop_order_refund`
  (the email adds "For:" and "Reason:"). Admin: Refund panel on the order screen, `do=refund`.
- **Products in a row on phones** (1.0.8): element att `phone_columns` and setting `phone_columns` (1|2, default 1, capped at
  `columns`). `FW_Shop_Render::grid_open( $columns, $phone = 1 )` adds `fw-shop-grid--phone-2`, which keeps two columns at
  480px and narrower (smaller titles, the card button wraps). `grid()` takes `phone_columns` too.
- **Add-on cut-outs** (1.0.7): each choice may carry `heap_id`, a see-through cut-out for elements that draw picks
  onto the product (the Product Builder); 0 = none, fall back to `image_id`. Edited in the product's Add-ons table
  ("Cut-out (optional)"), carried by the Shop JSON / Starter Sites as `heap` (an address).
- **Product Form element** (1.0.6, `shop_product_form`, `shortcodes/shop-product-form/`): a product's order form on
  any page, "fill a box". Atts: `products` (array of `fw_product` ids in tab order, up to 8; several = size tabs),
  `start` (`first`/`last`), `tab_label` (`size` = the first fixed group's max / `title`), `show_excerpt`,
  `heading_tag`, `button_label`, `reset_label` (empty = no button), `after_add` (`open` = open the header Shop Cart
  when its icon is visible / `message`), `columns` (2-6), `show_box`, `lid_label`, `lid_sublabel`, `box_color`,
  `band_color`, `show_receipt`, `receipt_title`. Each add-on group renders as photo cards with -/+ steppers; the
  receipt is drawn and summed from the cards at once (`data-price`, group `data-free`, wrapper `data-money`), then the server's `cart/price` with `partial` replaces the sum; `FW_Shop_Render::assets()` registers `fw-shop` with `fw:ext:asset-optimizer:protected_classes` so the purge keeps the JS-only rules (mini cart lines, box states); the box view uses the first
  repeatable group with a fixed max (1-24). Sells the default variant, qty 1. Events (bubbling):
  `fw-shop-addons-change` {group, count, max, picks}, `fw-shop-addons-full`, `fw-shop-cart-added` {line, count,
  variant, picks}. Assets `static/js/product-form.js` + `static/css/product-form.css`, loaded by the element's
  `static.php` (all shop assets go through `FW_Shop_Render::uri( '/static/…' )`, which serves the `.min` copy unless `SCRIPT_DEBUG`; card images use `wp_get_attachment_image` with `sizes` following the columns). Starter Sites carry its product ids as `{{upk:post:fw_product.<handle>}}` (the shop part declares
  `posts`; a renamed product is mapped through the part's `map`). Full contract: the element's `AGENTS.md`.
- **Product Builder element** (1.0.7, `shop_product_builder`, `shortcodes/shop-product-builder/`): the same product
  filled in a drawn container (a bowl, a box, a cup) instead of a card grid: each pick drops into the picture (the first
  group fills it, others sit round the rim or in the middle), with a lid, a tray of picks, drag and Undo, and a phone bar.
  Atts: `product`, `fill_group`, `middle_group`, `auto_next`, `container_image`, `heap_size`, `show_lid`, `lid_*`,
  `accent_color`, `after_add`, `mobile_bar`. Full reference: [shop-product-builder.md](shop-product-builder.md).
- **Header Cart element** (1.0.6, `FW_Shop_Header_Cart`): `shop_header_cart` through the theme's
  `unysonplus_hf_elements` (header and footer). Settings `cart_icon` (icon, default lucide shopping-bag), `cart_label`
  (text; empty = icon only with a screen-reader "Cart"), `cart_count` (`items` default / `always` / `never`),
  `cart_open` (`panel` default / `link`), `cart_title`. Renders `.fw-shop-hcart` > `a.fw-shop-hcart__btn` (href = the
  cart page, `aria-expanded`) + `.fw-shop-hcart__count[data-fw-shop-count][data-n]` + `.fw-shop-hcart__panel[hidden]`
  > `.fw-shop-mini[data-fw-shop-mini]`. The panel is `FW_Shop_Pages::mini_cart_inner()` from `GET cart?mini=1`
  (and `cart/set` with `mini` → `{ mini }`), so page caches are safe. Script: `setCount()` writes every count and
  fires `fw-shop-cart-changed` on `document`; an open panel re-reads. Nothing renders unless selling. CSS exempts it
  from the theme's narrow-header shrink (`overflow: hidden` + ellipsis clipped the icon to 3px); phone panel is
  fixed under the header row (`--fw-shop-hcart-top`).
- **`window.fwShopCart`** (shop.js, Shop 1.0.16+; the one cart every selling element uses): `add(lines, opts)` →
  Promise (never rejects) of the last `cart/add` answer + `results[]`; `lines` = variant id | `{variant, qty, addons…}` |
  array (sequential, stops at the first failure; `ok` only if all went in). On ok: `setCount`, bubbling
  `fw-shop-cart-added` from `opts.from` (detail `line`, `count`, `variant` (array when several), `picks`), then
  `opts.icon`+`opts.from` → `flyIcon`, else `opts.fly` (an img) → `fly(img, opts.flyOpts)` (`max` 220, `part` 1, `x` .5,
  `turn`, `cut` (see-through: contain, drop-shadow), `cls`), else just `bump()`; `opts.open` → `open()` the header
  cart after. Also `post(path, body)` (any REST call with the nonce), `count(n)`, `fly`, `flyIcon`, `bump` (class
  `fw-shop-bump` on the visible count's a/button), `target()`, `open()`, `version: 1`. Reduced motion: no flight.
  Fly CSS `.fw-shop-fly` (`--icon`, `--cut`), z-index 100100. Elements check `window.fwShopCart` and fall back to
  the product link (older Shop).
- **Import / Export** (`FW_Shop_Import_Export`; Shop → Import / Export): `export()` → the Shop file
  `{ format: 'unysonplus-shop', version, settings, categories, products }`; `csv_rows()` (one row per variant;
  columns `COLUMNS`); `from_csv( $rows )`; `import( $package, $dry )` → `{ created, updated, variants, categories,
  settings, errors[] }`. A product is recognised by its handle (slug), so an import is safe to run twice.
- **Starter Sites** (1.0.5, `FW_Shop_Starter_Site`): the `shop` part of `fw_starter_site_parts` (see
  `template-library.md`). Export = the Shop file minus `order_email` / `enquiry_email` / `low_stock_email`, with the
  Cart / Checkout ids as page keys, each product's `order` = its place in the shop sort (copies are all new, so "newest
  first" would reverse them), `selling` (→ needs `payments`), the delivery zones and `payments` (`fw_ext_payments` currency + the offline method's
  label / instructions when on; no keys); only when the site has products.
  Import renames a product whose handle is taken here (`-2`, `-3`…; add-on stock links follow), because `import()`
  would update it and a Starter Site only adds; keeps the site's own settings when it already has products; saves zones
  only when there are none; on a site with no products sets the currency, and the offline method when no method is on; `start_selling()` when the template sold (with a "set up Payments" warning). The
  `shop_products` element's `categories` travel as `{{upk:term:fw_product_cat.<slug>}}`. Undo removes the new products
  and categories and restores `fw_ext_shop` / `fw_ext_shop_shipping` / `fw_ext_payments`.
- **Admin:** menu **Shop** (`fw-shop`): Products, Categories, Tags, **Stock** (`fw-shop-stock`; type `+5`, `-2`
  or a count, with a reason; a history per variant), **Enquiries** (`fw-shop-enquiries`), **Import / Export**
  (`fw-shop-import-export`), **Settings** (`fw-shop-settings`; the selling switch), and once selling **Orders**
  (`fw-shop-orders`, `&order=ID`) and **Delivery** (`fw-shop-delivery`).
- **Hooks:** actions `unysonplus_shop_product_saved`, `unysonplus_shop_stock_changed`, `unysonplus_shop_low_stock`,
  `unysonplus_shop_enquiry`, `unysonplus_shop_downloaded`, `unysonplus_shop_imported`,
  `unysonplus_shop_before_single`, `unysonplus_shop_after_single`, `unysonplus_shop_order_{status}( $order )`,
  `unysonplus_shop_order_status( $order, $old )`, `unysonplus_shop_order_refund( $order, $amount )`; filters `unysonplus_shop_product`,
  `unysonplus_shop_products_query`, `unysonplus_shop_price_html`, `unysonplus_shop_shows_price`,
  `unysonplus_shop_catalog_button`, `unysonplus_shop_product_action`, `unysonplus_shop_card`,
  `unysonplus_shop_single`, `unysonplus_shop_specs`, `unysonplus_shop_enquiry_mail`,
  `unysonplus_shop_low_stock_mail`, `unysonplus_shop_enquiry_to_crm`, `unysonplus_shop_setting`,
  `unysonplus_shop_selling`, `unysonplus_shop_capability`, `unysonplus_shop_cart`,
  `unysonplus_shop_shipping_methods`, `unysonplus_shop_countries`, `unysonplus_shop_email`,
  `unysonplus_shop_customer_role`.

## Building a catalogue (recipe)

1. Activate `shop`. Set **Shop → Settings**: currency, who sees prices, the button, the enquiry address.
2. Add products with `FW_Shop_Products::create()` (or the editor, or a spreadsheet through Import / Export). Give
   each a main picture; use options + variants for sizes and colours.
3. Link `/<shop_base>/` in the menu, and place the **Products** element on the home page
   (`show: 'featured'`).
4. For specifications, add a Custom Fields group located on `fw_product`.

## Selling (recipe)

1. `FW_Shop_Checkout::start_selling()` (activates `payments`, makes the Cart + Checkout builder pages, sets
   `selling`). Re-running it reuses existing pages.
2. Turn on at least one provider in Payments (`offline` = bank transfer needs no account). Currency, coupons, tax
   and invoices are set in Payments, not here.
3. Delivery: `FW_Shop_Shipping::save( [ … ] )`, or leave empty for free delivery everywhere.
4. Put the **Shop Cart** header element in the header (1.0.6+): in `header_main` (or `header_topbar`), add
   `[ 'element_type' => [ 'element' => 'shop_header_cart', 'shop_header_cart' => [ 'cart_icon' =>
   FW_Shop_Header_Cart::default_icon(), 'cart_label' => '', 'cart_count' => 'items', 'cart_open' => 'panel',
   'cart_title' => '' ] ] ]` to the right column, after the menu. Elsewhere (a menu, a sidebar) use
   `[shop_cart_link]` (or a menu link to `FW_Shop_Cart::url()`). Don't use the WooCommerce `mini_cart` element for
   the Shop: it reads WooCommerce's cart.
5. To sell a build-a-box product from the home page (or any page), add the **Product Form** element with the
   size products in tab order: `[ 'type' => 'simple', 'shortcode' => 'shop_product_form', 'atts' => [ 'products' =>
   [ '34', '36', '38' ], 'start' => 'last', 'lid_label' => 'Shop name' ] ]`.

## Notes / gotchas

- **Never write a stock number, a variant row or `_fw_shop` meta directly.** Use the classes: they keep the
  history, the mirrors and the caches right.
- `FW_Shop_Variants::sync()` and `save( …, [ 'variants' => … ] )` DELETE variants that are not in the list.
- The page works no price out: each variant reaches the browser with its finished price HTML and stock line.
- Sort and filter products on the `_fw_shop_*` mirrors, never on `_fw_shop`.
- A sale price counts only when lower than the price and inside `sale_from` … `sale_to`; the mirrors of dated
  sales refresh daily.
- **No payment code in the shop.** The checkout calls `FW_Payments::charge()` and listens to
  `unysonplus_payments_{waiting|paid|failed|cancelled|refunded}`. Never add a gateway, coupon list, tax table or
  invoice numbering here.
- **Never change an order's status with SQL**; `FW_Shop_Orders::move()` fires the hooks that send emails, put
  stock back and revoke downloads. Stock is taken once (`stock_taken` flag) on paid / waiting, given back once on
  cancel; a refund alone returns no stock.
- **Never price anything in the browser.** Totals come from `FW_Shop_Cart::totals()`; `place()` re-prices.
- A page made in code must be a builder page (`fw:opt:ext:pb:page-builder:json` + `builder_active`): the theme
  renders pages through the builder, so a shortcode only in `post_content` shows nothing.
- A product with "Price on request" keeps its enquiry button while the shop sells.
- Working rules for editing it: the extension's own `AGENTS.md`.
