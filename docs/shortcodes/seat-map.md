<!-- SPDX-License-Identifier: CC-BY-NC-SA-4.0 -->
# `seat_map` — Seat Map

A seating plan to book on. Draws a Shop performance's plan (`FW_Shop_Seats::map()`) as an SVG: the stage on top, each section with its rows (row letters both sides), aisles from the plan's gaps, seats as chairs or dots in their price band's colour. Taken (sold or held at checkout) = grey, house seats = pale grey, wheelchair / companion / restricted-view marks, picked = `--seats-pick` with a tick, already in this cart = faded pick colour. Click / tap / keyboard picks; **Best available** finds N free seats together; standing places get a − / + counter; **Add to cart** posts the pick to `fw-shop/v1/seats/add`. The plan re-reads `fw-shop/v1/seats` every `refresh` s (and on tab return) and drops picks someone else bought. With `source: category` a date picker swaps performances. **Since 1.0.1 a 3D room sits above the plan** (`room: yes` default): raked, curved stalls, further sections as balconies, a stage with an arch, parting curtains and a backdrop, the seats as ONE InstancedMesh in band colours; a click picks through the plan and flies the camera to the seat's eye height. **Since 1.0.2, three looks** (`room_look`): theatre (arch, curtains, chandelier, side boxes), cinema (screen, steep straight rows, step lights), hall (flat floor, platform, pendants); velvet seats with a gold light on free ones (`room_seats: velvet`) and a flat painted light (`room_light: flat`). **Since 1.0.5, a Rich finish** (`room_finish: rich`: CC0 photo textures, carved gilt proscenium, follow spot, bloom), a back-of-house first view (`room_view: house`), a curtain that stays closed until a pick (`room_curtain_start: closed`) and the plan folded behind a button (`room_plan: button`); velvet now paints free seats gold. Needs Animation Engine 1.6.24+ and the Shop 1.0.11+.

Since 1.0.7 the cart goes through the Shop's `window.fwShopCart` (Shop 1.0.16+; see `docs/extensions/shop.md`): `cart.post('seats/add')`, then `count` + `bump`; no helper → its own fetch as before.

**A download** (Shortcodes Library, Animation Engine group; source `UnysonPlus-Library/shortcodes/seat-map/`). On a site without it, install it first: `describe_element` says so. Without the Shop 1.0.11 it renders nothing (an editor notice says so). Products without a seating plan are skipped; none left = nothing renders.

## Build rules
- **Seats first, in the Shop:** each performance is an `fw_product` whose **Seating plan** (`_fw_shop` meta `seats`: bands, layout lines, standing, limit, prefix) has been made into variants ("Make seats"). See [the Shop doc](../extensions/shop.md) → Seats and the public page `/extensions/shop/seats`. The element never makes seats.
- A run of dates: one product per date (Copy to another performance), all in one `fw_product_cat`, then `source: category` + `categories`. Order them with the products' menu order (`orderby: menu`).
- Normal-width section; the plan scales to the column (seats capped ~32 px wide, min ~24 px: a wide room scrolls sideways on phones, opening centred).
- Keep `button_style` on a Theme Settings button preset.
- Selling off (`FW_Shop_Settings::selling()` false) → the button is a "See it" link to the performance; price hidden by Catalog Mode → no prices, no total.

## Atts
| key | type | default | value shape / choices | what it does |
|---|---|---|---|---|
| `source` | select | `one` | `one` `category` | One performance, or a category's performances with a picker. |
| `products` | multi-select | `[]` | one `fw_product` id (limit 1) | For `one`. |
| `categories` | multi-select | `[]` | `fw_product_cat` term ids | For `category` (max 60 products, seated only). |
| `orderby` | select | `menu` | `menu` (menu_order, then oldest) `title` `date` (newest) | Picker order. |
| `picker_label` | text | `''` | | Words before the dates; empty = none (group `aria-label` "Choose a performance"). |
| `heading` / `heading_tag` | text / select | `''` / `h2` | `h2` `h3` `p` | Empty heading = the show's name from `FW_Shop_Seats::names()` (Shop 1.0.15+: the seats `show` field, else the single shared category), else the performance's title; it stays when the picker switches. Picker buttons use `names()['label']` (the short label, else the title). Seat Map 1.0.4+. |
| `shape` | select | `chair` | `chair` `round` | Seat drawing. |
| `numbers` | switch | `no` | | Seat numbers on the seats (always in the tooltip / aria-label). |
| `legend` | switch | `yes` | | Price key (bands + prices) + Taken + Your pick. |
| `best` | switch | `yes` | | "Find me N seats together" form (`max` = the seat limit or 10). |
| `no_orphan` | switch | `yes` | | Best available skips a run that leaves one free seat at its side. |
| `refresh` | slider | `20` | 10–120 s | Taken-seat re-read interval. |
| `panel_bg` | color | `''` | | Set → `.sc-seats--boxed` (rounded box). |
| `room` | switch | `yes` | | The 3D room above the plan. |
| `room_look` | select | `theatre` | `theatre` `cinema` `hall` | Room, chair shape, light, default colours. Cinema/hall force straight rows (`room_curve` ignored); hall stalls are flat (no rake). |
| `room_seats` | select | `band` | `band` `velvet` | velvet (1.0.5+): free chairs `room_free` (#e2b04a) with a faint glow; taken = `room_seat` (#8a1424) × 0.55, house × 0.3. (1.0.2–1.0.4: all chairs `room_seat`, free ones lit gold.) The 2D plan keeps band colours. |
| `room_finish` | select | `simple` | `simple` `rich` | rich: photo materials from `static/img/room/` (15 CC0 jpgs, ~0.9 MB, URL derived from the three.js src → `cfg.assets`), MeshPhysical velvet with sheen, extruded gilt proscenium (theatre: `buildTheatreRich`), 4 house PointLights + a shadow-casting wash SpotLight + a follow SpotLight, bloom pass (HalfFloat MSAA target, ACES + sRGB in the composite). `room_light: flat` is ignored. |
| `room_view` | select | `close` | `close` `house` | house: `housePose()` binary-searches the camera distance along a fixed slope (0.72 landscape / 0.95 portrait) until arch top, stage corners and back-row seats (foot and top) fit NDC ±0.94/0.92. |
| `room_curtain_start` | select | `part` | `part` `closed` | closed: stays shut in the overview (follow spot on it, house lights up); `flyTo` raises it (`curtainTo(1, 2200)`), `overview()` lowers it. |
| `room_plan` | select | `below` | `below` `button` | button: `p.sc-seats__fold > button.sc-seats__fold-btn[data-fold][aria-expanded][aria-controls={uid}-plan]`; folded on room ready (`fold(true)`); `fold(false, true)` (plan shown, button hidden) on no WebGL, `room_phone: none`/tap on a phone, or a load error. No "off": the plan is the accessible path. |
| `room_light` | select | `lit` | `lit` `flat` | flat: no environment map, no spot/point lights, `flatShading` + roughness 1, hemisphere ≥ 1.3 + one key light. |
| `room_chandelier` / `room_boxes` | switch | `yes` | | Theatre only. Boxes are scenery (2 tiers × 2 per side, decorative chairs), not seats. The chandelier (and the hall's pendants) are hidden in the overview, shown in seat view. |
| `room_seat` / `room_free` | color | `''` | | Velvet: taken seat colour / free seat colour. |
| `room_phone` | select | `tap` | `tap` `show` `none` | ≤ 760 px: a "See the room in 3D" button / as desktop / no room. |
| `room_height` | slider | `62` | 40–90 % of the viewport | Min 380 px, max 860 px. |
| `room_curve` | slider | `60` | 0–100 | Rows' circle radius 44 m (0 = straight) down to 10 m. |
| `room_backdrop` | upload (image) | — | `{attachment_id,url}` | Stage picture, cover-fitted; empty = a canvas evening sky. |
| `room_curtains` | switch | `yes` | | Part 2.4 s after load (open at once under reduced motion). |
| `room_fly` | switch | `yes` | | Fly on a pick from the room, the plan or Best seats. |
| `room_wall` / `room_curtain` / `room_trim` | color | `''` | | #24161b / #7a0f1a / #c9a24a. |
| `text_colour` / `picked` / `taken` / `stage_colour` | color | `''` | | `--seats-ink` / `--seats-pick` (fallback `var(--color-primary)`) / `--seats-taken` (#c9ced6) / `--seats-stage` (#1c1e22). |
| `button_style` | select | `''` | `btn-<slug>` | No style → `.sc-seats__add--plain` (round, pick colour). |
| `button_label` | text | `''` | | Empty = "Add to cart". |
| + the shared Advanced tab | | | | |

## Behaviour
- Server prints the shell (head + `aria-live` free count, picker `a[data-show]` links, key, empty `[data-plan]` with a `<noscript>` list of performance links, tooltip, bar) and the first performance's map in `data-seats` (shows, map, api, ajax, cart, selling, editor, shape, numbers, best, orphan, refresh, heading, money sample, strings `t`). The plan draws from it at once, then one REST read for the live state + `in_cart`.
- Seats: `<g role="button" aria-pressed aria-disabled>` with a roving `tabindex` (one Tab stop). ←→ along the row, ↑↓ to the nearest x in the next row, Home/End, Enter/Space toggles; tooltip on hover / focus (label, band, price, flags, state).
- Seat limit counts picks + standing + seats already in the cart; the server and the cart (`unysonplus_shop_cart` notice) enforce it too. **No cart holds:** seats are held only at checkout, so the refresh can take a picked or carted seat away (message "Seat X was just taken…").
- Best available: runs of free `kind: seat` seats with consecutive `x` (an aisle breaks a run); score = |row − 35 % depth| × 1.2 + |centre − room middle| × 0.35 + 4 per restricted seat; lowest wins.
- Total: sum of the seats' prices (sale price when a sale runs), formatted from a band's own price text (decimals / separators / symbol position). The cart prices them again.
- Requests are ticketed: only the newest answer applies, so a refresh for a performance just left never redraws it.
- Events: document `fw-shop-cart-changed` `{count}`; root `fw-shop-cart-added` (bubbles) `{line:'', count, variant}`. Counts `[data-fw-shop-count]` get text + `data-n`.
- **3D room:** `seat-map.js` loads `seat-map-3d.js` (`window.UPWSeats3D`) when the room is within 300 px of the viewport (phones: on the button), which loads `static/js/vendor/seat-three.min.js` (three.js r186 subset + RoomEnvironment → `window.UPW_SEATS_THREE`, ~600 KB; rebuild from `vendor/entry.js`, which must import every `T.X` the room uses; URL filter `fw_shortcode_seat_map_three_src`) with a fetch-progress bar; `renderer.compileAsync` before the canvas fades in; renders on demand only (dirty flag, tweens), paused off-screen. Free seats glow via per-instance `aGlow` (float) × `aGlowCol` (vec3) emissive attributes (`onBeforeCompile`), so a pick or a colour mode never recompiles a shader. Looks live in `LOOKS` in `seat-map-3d.js` (`d0`, `rake`, `straight`, colours, light); `buildTheatre` / `buildCinema` / `buildHall`. The plan owns the selection: the room calls `onPick(id)` → `toggle()`, and `paint()` → `room.sync()` (rAF-batched); `draw()` → `room.setMap()`. Raycast on the InstancedMesh; drag = limited look-around (yaw ±0.6, pitch ±0.25). Overview: a cutaway from high behind the room (walls/ceiling face inwards); portrait: closer and higher. No WebGL / `room_phone: none` on a phone → the room hides. Canvas `role=img` with a label; the plan stays the accessible path.
- Editor / Live Editor (`fw_is_editor_context()`): `is-seats-still`, drawn from the inline map, no requests, no picking. Reduced motion: no transitions / animations. Re-boots on `fw-live-editor:render`.
- Classes: `.sc-seats__head` `__title` `__count` `__shows` `__show` `__key` `__plan` `__svg` `__stage` `__sec` `__rowname` `__seat` (`.is-taken` `.is-house` `.is-mine` `.is-picked` `.is-fresh`) `__tip` `__bar` `__best` `__find` `__standing` `__step` `__sum` `__picked` `__total` `__go` `__clear` `__add` `__note`; room: `.sc-seats__room` (`.is-loading` `.is-ready` `.is-failed` `.is-seat-view` `.is-room-closed`) `__room-stage` `__canvas` `__room-load` `__room-tip` `__room-bar` `__room-view` `__room-back` `__room-open` `__room-fail`.

Public page: https://docs.unysonplus.com/animation-engine/seat-map

- **Rich finish rules (1.0.5):** never change the number of lights after start-up (it recompiles every shader): dim intensities and hide meshes instead (the chandelier's PointLight lives outside its group). No frames render while `hold` is true (until every texture in `this.loads` has arrived and `compileAsync` has run). `tiled(m, w, h, size)` clones a material with its own texture repeat; a clone of a not-yet-loaded image goes on `this.pend`, and `pale()` (a grey version of a photo, tinted by the material colour) re-assigns its map to every `m.upwCopies` clone. Materials from `richMats()` carry `userData.keep` so `dispose()` leaves them alone. `stageLights()` ties the curtain (`this.open`, 0..1) to the house lights, halos, the follow spot's target and the stage light.
