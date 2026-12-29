<!-- SPDX-License-Identifier: CC-BY-NC-SA-4.0 -->
# asset-optimizer extension

Combines enqueued frontend CSS and JavaScript into single minified, cached files to cut HTTP requests and payload. **How you get it:** not in the core-only plugin zip; it is in the parent theme's recommended set (offered on the *Install Compatible Extensions* screen when the plugin is activated with `unysonplus-theme` active), otherwise download it from **Unyson+ → Extensions**.

## Settings screen layout (1.1.87)

Six tabs, each with titled boxes (all open; the page script un-collapses them). Values are stored flat by option id,
so moving an option between tabs or boxes never changes where it is saved or read (`general_setting( $key )`).

- **General:** Combining (`combine_css`, `combine_js`) · Where it runs (`logged_out_only`, `exclude_urls`)
- **CSS:** Delivery (`css_scope`, `css_delivery`, `critical_css`, `inline_small_css`, `hoist_late_styles`, `local_fonts`, `async_font_css`, `font_display_swap`, `lazy_render`, `drop_admin_assets`) · Unused CSS (`purge_css`, `purge_safelist`) · CSS Files (`css_handles`)
- **JavaScript:** Combined script (`js_defer`, `js_minify`, `js_source_map`) · JavaScript Files (`js_handles`)
- **Images:** Modern formats (`webp_images`, `webp_quality`, `avif_images`, `avif_quality`) · Sizes and quality (`image_quality`, `generate_image_sizes`) · Loading (`preload_lcp_image`, `warm_images`)
- **Caching:** Browser cache (`static_cache_headers`) · Cloudflare page cache (`edge_cache`, `edge_cache_ttl`, `edge_cache_token`, `edge_cache_zone`, `edge_cache_warm`, `edge_cache_warm_urls`)
- **Navigation:** Instant navigation (`speculative_mode`, `speculative_eagerness`, `page_transitions`, `speculative_skip_sensitive`, `speculative_exclude`)

A new option goes in the box for its kind of work, not on General.

## Provides

- **Shortcodes:** none.
- **Settings/options:** its own settings page under Extensions, three native `tab` containers:
  - **General** — `combine_css`, `combine_js` (master switches), `css_scope` (`site` shared bundle, DEFAULT since 1.1.76, vs `per_page`; per-page scores better only because a one-page audit cannot observe a shared bundle's cross-page cache win - prefer per-page only for single-landing-page sites), `css_delivery` (`file` linked stylesheet, default; `inline` = print the bundle in a head style tag when it is ≤ 50 KB gzipped), `webp_images` (off by default: WebP copy of every uploaded JPG/PNG, its sizes and `fw_image_tag` crops, swapped in on the front end when the copy exists and is smaller; existing images convert a few per page view; `.nowebp` marker for a copy that came out larger), `avif_images` (off by default: AVIF copies, offered via `<picture>`; converts on cron, NEVER during a request - see **AVIF**), `logged_out_only`, `exclude_urls` (one path/line, `*` wildcard).
  - **General** also carries `purge_css` + `purge_safelist` (see **Unused-CSS purging**), `preload_lcp_image` (see **Hero-image preload**) and `image_quality` (see **Image quality**). The first two are off by default; `image_quality` defaults to 82.
  - **General** also carries `drop_admin_assets` (off by default; see **Drop admin-only stylesheets**).
  - **General** also carries `critical_css` and `js_source_map` (both off by default; see **Critical CSS** and **Combined-JS offset map**).
  - **General** also carries `inline_small_css` (off by default; see **Inlining leftover stylesheets**).
  - **General** also carries `webp_quality` (slider, default 80; see **WebP quality**) and `avif_quality` (slider, default 60; see **AVIF**).
  - **General** also carries `warm_images` (off by default; see **Below-the-fold image warming**).
  - **General** also carries `speculative_mode`, `speculative_eagerness`, `speculative_skip_sensitive` and `speculative_exclude` (see **Instant navigation**). Both selects default to `auto`, which leaves WP core's own behaviour untouched.
  - **CSS** — `css_handles` (checkboxes; every discovered stylesheet, all checked by default).
  - **JavaScript** — `js_handles` (checkboxes; only first-party checked by default), `js_defer`, `js_minify`.
  - Both handle lists render as **collapsible groups** with a tri-state parent checkbox, per-group counts, Check all / Uncheck all, a filter box and an "Only unchecked" toggle. The group comes from `fw_ao_asset_group( $handle, $src )` in `settings-options.php`, which keys off the asset's **path** (never the handle name) and is emitted onto each input as `data-ao-group` / `data-ao-group-label`; the grouped UI itself is progressive enhancement built in `render_settings_page()`'s inline CSS+JS over the stock `checkboxes` option type, so the inputs, their names and the stored value are unchanged and the list degrades to a flat one with JS off. Rows are moved into groups but **never re-sorted** — the server emits them in `prioritize_css_handles()` cascade order and that order is information. The Animation Engine's effect partials (`/css/animate/`, *not* a path containing `animation-engine`) form their own group, since their classes are applied by JS after load.
- **Public hooks/filters:**
  - `fw:ext:asset-optimizer:css_exclude_handles` / `:js_exclude_handles` — force-exclude handles from combining (passed the handle→src map).
  - `fw_image_crop_quality` — core filter on the crop encoder quality (default 82); the extension hooks it with the `image_quality` setting.
  - `fw:ext:asset-optimizer:purge_safelist` — the purge safelist (full preg patterns; defaults from `FW_AO_Purger::default_safelist()`).
  - `fw_ao_inline_small_css_max_bytes` / `fw_ao_inline_small_css_budget` — per-file cap (4096) and per-page budget (20480) for `inline_small_css`.
  - `fw_ao_critical_css_elements` — how many elements count as the first screen for `critical_css` (default 200). Counted from `<main>`; the header before it is always included and does not use up the number (1.2.14). A page without a `<main>` is counted from `<body>`.
  - `fw:ext:asset-optimizer:protected_classes` — plain class names/prefixes to keep through the purge; each is `preg_quote`d and anchored with ``, so `sc-toc` covers `sc-toc__num` and the rest. The ergonomic form of the safelist, for elements that generate their own markup — see **Protecting JS-generated markup**.
  - `fw:ext:asset-optimizer:css_inline_max_bytes` — gzipped-size cap for `css_delivery: inline` (default 51200); a larger bundle stays a linked file.
  - `fw:ext:asset-optimizer:webp_quality` — WebP quality for `webp_images` (default 80).
  - `fw:ext:asset-optimizer:avif_quality` — AVIF quality for `avif_images` (default 60).
  - `fw:ext:asset-optimizer:avif_budget_seconds` — seconds one AVIF cron run may spend encoding (default 12).
  - `fw:ext:asset-optimizer:warm_images_max` — how many below-the-fold images `warm_images` fetches (default 24).
  - `fw:ext:asset-optimizer:speculation_sensitive_paths` — this extension's speculative-loading exclusion list, before it is merged into core's. Use it to REMOVE a built-in commerce exclusion; core's own `wp_speculation_rules_href_exclude_paths` can only add.
  - `fw_image_src_url` — core filter on each `fw_image_tag()` crop URL; `webp_images` hooks it to swap in the WebP.
  - `fw:ext:asset-optimizer:preset_css_handles` — the preset-CSS handle list (cascade ordering).
  - `fw:ext:asset-optimizer:settings-options:before` / `:after` — inject settings.
  - Public methods `is_combine_enabled('css'|'js')` and `combine_files($ordered,'css'|'js')` let cooperating extensions fold their own per-page assets into the cached bundle. The Animation Engine uses both: its used-only module scripts, and since Animation Engine 1.6.17 its used-only module stylesheets too (`includes/asset-loader.php`: two or more module CSS files on a page become one `combine_files()` file with the handle `upw-anim-css-combined`; a single file stays as it is; every `upw-anim-css-*` handle is kept out of the main bundle through `css_exclude_handles`).

## Unused-CSS purging (`purge_css`, opt-in)

`FW_AO_Purger` (`includes/class-fw-ao-purger.php`) strips rules nothing on the page can match. Measured like-for-like on a real homepage: **256,591 → 85,422 raw, 39.3 → 16.3 KiB gzipped (59%)**, with **0** computed-style differences across six interaction states.

**Where it runs, and why there.** The combined file is built at `wp_enqueue_scripts:99999`, long before the body renders, so there is no DOM to scan at that point. Purging therefore happens on the FINISHED page: `start_purge_buffer()` (on `template_redirect`) buffers the response, `purge_buffer()` scans the HTML for its classes/ids, writes `purged-<key>.css` keyed by (bundle basename + token fingerprint + safelist), and rewrites the `<link>` href. First view of a page shape generates; later views are cache hits.

**The key must never include the bundle's mtime (fixed in 1.1.84).** A combined file is named after a hash of its content, and every page view `touch()`es it so the age-based GC sees it in use. With the mtime in the key every view was a miss: the whole bundle was purged again on each request (8 s per page on a site with a 1.8 MB bundle) and each view got a new `purged-*.css` name, which no browser or CDN could reuse. `file_key()` uses the name alone for `combined-*` files (name + mtime for anything else), `tokens_key()` sorts the tokens so their order cannot change the key, and `collect_tokens()` skips ten-character hex strings that contain a digit (WordPress nonces, which change twice a day). The same applies to the critical-CSS key. A purged file in use is `touch()`ed at most once a day so the GC keeps it. The purger's scanners (`find_top_level()`, `match_brace()`) jump between significant characters with `strcspn()`: the same bytes out, about ten times faster (14.5 s to 1.4 s for that bundle). To check a change to the purger, compare the md5 of its output for a real bundle and page before and after.

**Gates.** `purge_enabled()` requires `purge_css` on, `combine_css` on, and `css_delivery: file` — with `inline` the bundle is already in the head before the buffer is seen. Admin/AJAX/REST are excluded, as is the discovery crawl (it must see the UNPURGED page or it would learn a handle list derived from an already-purged bundle).

**Matching is token-based**, not a selector engine: a rule is dropped only when a class or id it names is absent from the document. It over-keeps by design (`.a .b` survives when both exist but never nest). A browser-accurate engine measured ~51-55%; this trades a few points for not needing a selector→XPath layer that could disagree with the browser on `:has()` / `:where()`.

**Always kept:** selectors with no class and no id (`body`, `:root`, `a:hover`), every `@font-face` that loads a file, every `@keyframes` still in use (see below; attribute selectors and embedded fonts are judged since 1.1.97) (an animation can be started from JS or an inline style), and any at-rule not fully understood. Every failure path in `purge_buffer()` returns the HTML unchanged, and a purge that removed >98% of the bundle is discarded as a failed scan.

**What decides a selector (1.1.97).** `selector_survives()` no longer keeps a selector because one safelist pattern matches it. The BUILT-IN patterns (`default_safelist()`) are applied per class: a class they match is "assumed present" (`assumed()`), and the selector is kept only if its other classes and ids are on the page, so `.card.is-open` needs a `card` and `.wp-editor .active` is dropped on a page with no `wp-editor`. Entries the user added (`purge_safelist`, `protected_classes`) still keep the whole selector. Attribute selectors are no longer kept outright: a test on the class attribute (`[class^=…]`, `*=`, `|=`, `$=`, `~=`) is judged by `class_test_can_match()` against the page's classes, a selector containing `[data-icon` is dropped when the page has no `data-icon`, and other `[...]` parts are stripped and the remaining classes judged. `collect_tokens()` also returns `fonts` (the values of `font` / `font-family` declarations found in the HTML) and `attrs`; `tokens_key()` hashes all four buckets. `prune_font_faces()` drops an `@font-face` block only when it embeds its font (`url(data:`) and its family is named neither in the rest of the purged sheet nor in `tokens['fonts']`; font-faces that load a file are always kept. `purge_buffer()` returns the page untouched on WooCommerce cart, checkout and account pages (their fragments are redrawn after load) and when the `fw_ao_skip_purge` filter returns true. Measured on a real home page: 755,409 to 219,141 bytes (150 to about 40 KB gzipped), which also brought it under the inline cap, so the purged CSS is inlined and no critical-CSS split is needed. Checked with Playwright CSS coverage on 8 pages x desktop/mobile (every rule the browser used is still present) and full-page screenshot diffs.

**A handle's live address wins over the remembered one (1.1.98).** `enqueue_combined_css()` builds from a handle => src map (site-wide: `get_known_css_handles()`; per-page: the live queue plus `late_page_css_handles()`). The site-wide map keeps ONE address per handle, but `unysonplus-dynamic` (the per-page stylesheet, `page-<id>-<hash>.css`) points at a different file on every page, so the map held whichever page rendered last: the bundle was built with another page's file, this page's own tag was suppressed as absorbed, and the page lost its section rules until its next view (and a CDN could store that copy). Now any handle registered on the current request uses its current `src`, and the per-page remembered list stores handle => src (lists saved by older versions are ignored and relearned). To reproduce the old fault: request page A, then page B, uncached, and compare B's first and second responses.

**Safelist — `FW_AO_Purger::default_safelist()` is the single source of truth.** The extension imports it; so do the tests. Do NOT copy it: a duplicated copy in the test file drifted, lost its word boundaries and still reported PASS. Patterns use `#` delimiters because the first one contains `~` in its combinator class — with `~` as delimiter PCRE rejects it, and `selector_survives()` suppresses preg errors, so an invalid pattern does not warn, it silently protects nothing. `tests/test-purger.php` asserts every default pattern compiles, for exactly that reason.

Why a safelist at all: purging without one destroyed 111 of 120 hover rules, every `[aria-expanded]` rule and 78 of 79 `.is-`/`.has-` state rules on one page — while a screenshot still looked perfect. Users add entries via `purge_safelist` (substring per line, or `/regex/`).

**Verifying — always run the control.** `verify-purge-live.mjs --control` captures twice with NOTHING changed; a result is only meaningful net of it. On this corpus the control reported 156 of card-stack's 160 differences (3D gallery JS rewrites transforms every frame) and, on one run of the scrollytelling page, reproduced all 10 of its differences with no purge applied at all. Run the control TWICE before believing it: a single clean control there would have convicted a page that is fine.

**Debugging:** `?fw_ao_nopurge=1` serves the full bundle for one request — the way to tell whether a rendering bug is the purge. Verify with `pw-screens/verify-purge-live.mjs`, which swaps the stylesheet INSIDE one page load; comparing two separate loads is invalid (a control with identical settings on both sides reported 1,950 phantom differences).

**Tests:** `php tests/test-purger.php` — 85 assertions, no WordPress needed. A new token bucket must also go in `tokens_key()`, and a change in what is kept raises `RULES_VERSION`, or old trimmed files stay in use.

### Also purged: WordPress's INLINE core CSS

`global-styles-inline-css` and `wp-block-library-inline-css` are printed as `<style>` blocks, not handles with a src, so neither the combiner nor the file pass can reach them. `purge_inline_styles()` runs them through the same purger in the same buffer: measured **28,632 → 10,164 bytes (65%)**, with global-styles alone **23,883 → 7,080 (71%)**. Only WordPress's own ids are touched (`purgeable_inline_style_ids()`, filterable) — the plugin's and theme's inline CSS is generated from the site's own settings and measured 0% unused.

Two fixes were needed to get there, both counter-intuitive:

1. **WordPress wraps global styles in `:root :where(...)`.** Stripping pseudo-class arguments left a bare `:root`, which carries no class, counts as "not judgeable" and is always kept — so the whole sheet survived and the pass saved **1%**. `selector_survives()` now looks INSIDE `:is()`/`:where()`, treating commas as OR. `:not()` and `:has()` are still stripped, because `:not(.x)` does not require `.x` to exist.

   **The trap this creates — `:not(:is(...))`.** `:not()` must be stripped WITH its nested parentheses, BEFORE `:is()` requirements are read, and a `[^()]*` regex cannot do that. The theme ships `.entry-content a:not(.btn):not(:is(.posts *))`, meaning "a link NOT inside `.posts`". Reading the `:is()` out of the `:not()` demanded `.posts` exist and dropped the rule on exactly the pages where it applies — every link on the gallery pages rendered teal instead of blue. `strip_pseudo()` does the balanced-paren removal; three regression tests cover it, including that exact selector. 57 unit tests did not catch this: they covered `:is()` and `:not()` separately, never nested. Only running the purge against a real page did.
2. **The `(is|has)-` state safelist was swallowing 16.6 KB.** It protects JS state classes like `.is-open`, but it also matched WordPress's `.has-vivid-red-background`, `.is-layout-flow` and friends — static CONTENT classes, which ordinary token matching judges correctly on its own. The pattern now carves those families out with lookaheads. 4% → 71%.

Verification must restore BOTH halves. `verify-purge-live.mjs` swaps the linked bundle *and* re-injects the original inline `<style>` contents; an earlier version swapped only the file, so the inline CSS was identical on both sides and 65% of it was being removed with nothing checking the result.

## Hero-image preload (`preload_lcp_image`, opt-in)

`preload_lcp_image()` emits `<link rel=preload as=image fetchpriority=high>` for the page's likely LCP element, adds `fetchpriority="high"` to the tag, and **removes its `loading="lazy"`**.

That last part is the point. The page builder marks every image lazy, **including the one in the hero**, so the browser was deliberately deferring the exact element that defines the LCP. A preload alone would have fought the lazy attribute; the two directives contradict each other and Chrome warns about it.

Selection, first rule (1.1.85): when the first `<section>` after `</header>` carries an inline `style` with `background-image: … url(<jpg|png|webp|avif>)`, that photo is the hero: one `<link rel=preload as=image fetchpriority=high>` for it is added before `</head>` (the AVIF twin with `type="image/avif"` when `avif_images` is on and `FW_AO_Avif::existing_url()` finds it) and no `<img>` is touched. Without it, a hero made of a background photo plus text or a Kinetic Scene got the first `<img>` of a LATER section preloaded at high priority. Otherwise: the first `<img>` after `</header>`, among the first three, that is not tiny (`width`/`height` < 150) and is not a logo/icon/avatar/badge/pixel/spinner by class or id. A first version used "first non-lazy image" and selected the 40px site logo.

Measured at 1.6 Mbps / 150 ms RTT / 4× CPU: LCP **3,208 → 2,320 ms (28% faster)**. The same change on localhost measures **4 ms** — latency is ~0 there, so discovery order cannot matter and the local number is meaningless for this feature. Always throttle.

## Cache headers for generated files (automatic)

`ensure_cache_headers()` drops an `.htaccess` into the cache dir setting `Cache-Control: public, max-age=31536000, immutable` on `.css`/`.js`. Measured before: the combined files came back with **no cache header at all**, so every repeat visit revalidated them. Caching them forever is safe by construction — each filename contains a hash of its contents, so a rebuild is a different URL. Written whenever the cache dir is created (both combine writers and the purge writer). Apache only; inert on nginx, where the same policy belongs in the server config.

## Image quality (`image_quality`, default 82)

The crop pipeline is CORE - `framework/includes/image-crops.php` - and this setting only surfaces its knob. Core applies the `fw_image_crop_quality` filter (default **82**, WordPress's own default) and calls `set_quality()` after `crop()` and before `save()`; the extension hooks that filter with `_filter_image_crop_quality()`. With the extension inactive the core default still applies.

Until this existed, `$editor->save()` was called with no quality set at all, so crops took whatever the editor defaulted to. Measured on a real site that was roughly **q88 - 0.167 bytes per pixel**, about double what a well-tuned WebP needs. Re-encoding the same pixels: q82 ~12% smaller, q80 ~18%, q75 ~33%. A real crop regenerated from the same source measured **37.8 KiB at q82 vs 31.5 KiB at q75 (-17%)**.

**WebP quality tracks it.** `fw:ext:asset-optimizer:webp_quality` was hard-coded to 80 while a crop could be written at any quality, so the two fought: at Image quality 90 the WebP copy was LOWER fidelity than the JPEG it replaced. The extension now hooks that filter with the same `image_quality` value.

What this does NOT do is force WebP to win. `FW_AO_Webp::make()` discards a copy that comes out larger than its source and writes a `.nowebp` marker, and at low quality the JPEG genuinely is smaller - measured on one image: q55 jpg 23.1 KiB (webp larger, jpg served), q70 27.0 KiB webp, q80 26.9 KiB webp, q90 26.9 KiB webp. Two things follow: serving the JPEG at low quality is the pipeline working, not failing; and **quality above 80 is wasted**, because the WebP flattens at 26.9 KiB while the JPEG balloons to 51 KiB and is never downloaded.

**Quality is part of the crop signature**, and it has to be. The signature is `ratio|crop|filesize|filemtime|q<quality>`; without the quality term every crop would still be found on disk under its old name and the setting would silently do nothing. Because the term is new, the first render after upgrading re-encodes each crop once, on demand - the saving appears gradually rather than all at once, and old files are left behind until the crops directory is cleared.

PNG sources are lossless, so quality is a no-op there. When testing this, note two traps that produced a false negative: pick a JPEG/WebP rather than a PNG, and use a FRESH PHP process per value, because `general_setting()` caches the settings store at bootstrap and an `update_option()` in the same process will not be seen.

## Crop width ladder

`fw_image_crop_widths` (core, `image-crops.php`) offers 320 / 400 / 480 / 560 / 640 / 736 / 768 / 900 / 1024 / 1280 / 1600, filtered to those below 90% of the crop's own width plus the crop width itself.

The ladder is dense at the small/middle end on purpose. `srcset` makes the browser take the first candidate at or above the slot it needs, so the wasted bytes are the gap to the next rung - on the old 320/480/640/768 ladder a 540px slot pulled the 640 file and threw ~12 KiB away, because 480 to 640 is a 1.33x step. No step now exceeds ~1.25x below 1024. Measured: a 540px slot picks 560w (13.3 KiB) instead of 640w (15.5 KiB), 14% less. Renditions are written on demand, so a width nothing asks for costs nothing; a typical crop gains about two extra files.

## Per-page memory of late-enqueued stylesheets (`css_scope = per_page`)

With per-page scope the bundle is built from the LIVE `$wp_styles` queue at `wp_enqueue_scripts:99999`. Anything enqueued *after* that point - a shortcode registering its stylesheet while the content renders, a plugin enqueuing during `the_content` - is never in it. Per-page scope had no memory, so the same handles were missed again on every request, forever. Measured on a converted site: **7 shortcode stylesheets, ~35 KB, render-blocking, on every page view.**

Site-wide scope never had this problem (it builds from the persisted map), but switching scope to dodge it is a bad trade - on the same site, site-wide + purge measured **112.0 KiB gzipped against per-page's 27.8**, because the bundle then carries CSS for every page and the safelist protects much of it from the purge. So per-page keeps its small bundle and gains the memory it was missing.

**How it works.** At `shutdown` the extension records which `all`-media handles the page actually used, in a transient keyed by `md5(path)` (`fw_ao_pg_<16 hex>`, `WEEK_IN_SECONDS`, max `PAGE_HANDLES_MAX` = 120 handles). On the next view of that same path, `late_page_css_handles()` returns the remembered handles that are *not* in the live queue and folds them into the bundle.

Guards worth knowing:

- **Keyed by PATH only** - the query string is dropped, so `?utm_source=…` and pagination args do not each mint a row.
- **No row is minted** for admin, AJAX, REST, non-GET/POST requests, or 404s (every typo'd URL is a different path).
- **Only `all` media** is recorded; a print- or query-scoped sheet must stay its own tag and the remembered list carries no media information.
- **Sources resolve through the site-wide map**, which is already filtered for dead files and backend-only assets - so a handle since removed, or one that turns out to be admin-only, cannot come back through this door.
- **The transient is only written when the set changes**, so a page with a stable handle list does not re-write on every view.
- Rows are dropped by `forget_page_css_handles()` on the same events that purge the bundles (theme switch, plugin activate/deactivate, upgrade, settings save).

**Behaviour to expect:** the first view of a path still links the late stylesheets separately; the second and every later view absorbs them. Verified on the converter test site - view 1: 7 stylesheets outside the bundle, views 2 and 3: **0**.

**Verifying a change here - read this first.** Comparing two captures by *hashing* `getComputedStyle` output is wrong: `JSON.stringify` of the property map is **order-sensitive**, and the enumeration order of custom properties shifts when stylesheet order changes, while every resolved value stays identical. That reported `754/754 elements differ` on a change with **zero** real differences - proved by an order-insensitive comparison over 668,703 property values (`0` diffs, and `0` elements differing in property *membership*; all 754 differed in property *order* alone). Compare property-by-property, as `pw-screens/verify-purge-live.mjs` does; never by serialised hash.

## Static-asset cache headers (`static_cache_headers`, opt-in)

Two separate mechanisms, deliberately different:

| | `ensure_cache_headers()` (automatic) | `sync_static_cache_htaccess()` (opt-in) |
|---|---|---|
| Covers | `uploads/unysonplus/asset-optimizer/` only | everything under `wp-content` |
| Policy | `max-age=31536000, immutable` | `max-age=31536000`, **no** `immutable` |
| Why safe | filenames are content hashes | `?ver=` on plugin/theme assets; WP never reuses an upload filename |

`immutable` is withheld from the general rule on purpose: it tells the browser not to revalidate even on an explicit reload, so a file replaced in place (FTP, a "replace media" plugin) would be unfixable for a year. Without it a hard refresh still picks up the replacement.

Measured on a live site before this existed - the extension's own files came back `max-age=31536000, immutable`, while uploads and theme fonts got the host default of `604800` (7 days) and plugin static JS came back with **no `Cache-Control` at all**. Lighthouse estimated 20 KiB, repeat-visit only.

**Why opt-in** rather than automatic like the folder rule: it writes outside the extension's own directory, it can interact with host rules and caching plugins, and the replace-in-place caveat is real. The folder rule is risk-free by construction; this one is a judgement call, so it belongs to the user.

**Implementation.** Written via `insert_with_markers()` under the marker `UnysonPlus Asset Optimizer`, so other rules in `wp-content/.htaccess` survive. Since 1.1.96 the same block is also written to `wp-includes/.htaccess` (`sync_static_cache_file()` per file; core scripts otherwise get the host/CDN default, 4 h measured); written on settings save. Switching the option off calls `remove_static_cache_rules()`, which strips the block *and its markers* and deletes the file when nothing else was in it - `insert_with_markers( …, array() )` is the obvious way to do that but leaves an empty BEGIN/END pair behind for good. Every directive is wrapped in `IfModule`, so a server without `mod_headers` ignores it rather than 500ing. Synced from both save paths (`_maybe_save_settings` and `_after_manager_settings_saved`).

`server_reads_htaccess()` checks `SERVER_SOFTWARE` for apache/litespeed (unknown = assume yes). On nginx the settings description swaps to the equivalent `location` block from `static_cache_nginx_snippet()` instead of offering a switch that would silently do nothing.

Filters: `fw_ao_static_cache_extensions` (default css/js/mjs/woff2/woff/ttf/otf/eot/svg/png/jpe?g/gif/webp/avif/ico/mp4/webm), `fw_ao_static_cache_max_age` (default `YEAR_IN_SECONDS`, floored at a minute).

**Gotcha when editing the rule string:** the `FilesMatch` line is assembled from mixed single/double-quoted PHP and a stray `\"` lands a literal backslash before the closing quote, which is an Apache syntax error - i.e. a 500 on every page, not a silent no-op. Print the generated block (reflection on `static_cache_rules()`) and read it before trusting a change.

## Front-end editors are exempt (automatic)

`request_is_editor()` stands the whole optimizer down - combining **and** purging - for a request carrying a front-end editor's query var. Checked in `should_combine()`, which `purge_enabled()` and the public `is_combine_enabled()` both route through, so one check covers every path.

**Why it is needed.** The Live Editor draws its entire interface with JavaScript after the document loads, so none of the class names it styles exist in the HTML the purger scans. Every rule styling the editor reads as unused and is removed, and the editor comes up as an unstyled stack of links. Reproduced and confirmed by control: with the bypass disabled the editor rendered as a bare list (`liveEditorSheets: 0`, its CSS folded into the purged bundle and stripped); with it enabled, 128 individual stylesheets, no bundle, editor correct.

The safelist cannot solve this - the markup does not exist at scan time, and hand-listing an entire extension's CSS is a list nobody maintains.

**Why combining is disabled too**, though combining is not what broke it: the editor then sees exactly the stylesheets it enqueued in the order it enqueued them, which is the state it was built against. Nothing is lost - a logged-in authoring screen has no visitor performance to win.

Two seams, both public:

- `fw_ao_editor_query_vars` - the query vars that mark an editing context (default `fw-live-editor`, `fw-live-editor-frame`). An extension rendering its own editor through the theme adds its own here.
- `fw_ao_skip_request` - a bool to skip all optimization for this request. The Live Editor hooks this itself (`_filter_asset_optimizer_skip`, registered in its `_init`) so the two stay in step if its query vars are ever renamed; the defaults above are the belt to that braces.

Verified scoped: a plain visitor request to the same URL still receives the purged bundle.

## Protecting JS-generated markup (`protected_classes`)

`collect_tokens()` scans the **rendered HTML**. A class that only ever appears in an external `.js` file is therefore never seen, every rule naming it reads as unused, and the purge removes it. The failure is **silent** - no warning, no error; the rule is simply absent from the served file, and the symptom is an element that loads unstyled.

Confirmed from a live site: the **TOC** element builds its `<li>`/`<a>`/number spans in `scripts.js`, so `sc-toc__num`, `sc-toc__item`, `sc-toc__link` and `sc-toc__sublist` exist nowhere in `views/view.php`. The served `purged-*.css` contained no `sc-toc__num` at all and had lost `.sc-toc__link{display:inline-flex}`, so the links rendered as plain inline text 21px tall and failed Lighthouse's 24px tap-target audit, with the numbers running into the titles. Reproduced against the real stylesheet: with the defaults only, 4 of those 5 classes were purged; with the prefix registered, all of them survive.

**The fix.** Register the class names from the element's own `static.php`:

```php
add_filter( 'fw:ext:asset-optimizer:protected_classes', function ( $classes ) {
	$classes[] = 'sc-toc';   // plain prefix - no delimiters, no regex
	return $classes;
} );
```

Each entry is `preg_quote`d and anchored on a word boundary, so one prefix covers the whole family. Note `preg_quote` escapes the hyphen, so the stored pattern reads `~\bsc\-toc~` - a `strpos( $pattern, 'sc-toc' )` check against the assembled safelist will not find it, though the pattern matches correctly. Use `fw:ext:asset-optimizer:purge_safelist` instead when a genuine pattern is needed.

**Register from `static.php`, not globally.** `static.php` runs only when the element is actually on the page, so the protection is scoped to those pages and the purge stays fully effective everywhere else. It runs at `wp_enqueue_scripts`, comfortably before the purge reads the safelist in the output-buffer pass.

**Scale matters when choosing this vs. the stand-down.** One element's class family → register the prefix. An entire extension's interface drawn by JS (the Live Editor) → stand the optimizer down instead, per **Front-end editors are exempt**; hand-listing a whole extension's CSS is a list nobody maintains.

### Safelist patterns are validated (and failures reported)

`selector_survives()` matches with `@preg_match()`, which treats a malformed pattern as "no match". That is correct there - one bad entry must not warn on every selector of every page - but it meant a typo in `purge_safelist` protected **nothing at all**, with no indication why. That cost real debugging time on a live site.

`validate_safelist()` now compiles each pattern once (memoized per request, keyed by the list's own hash), drops the ones PCRE refuses, records them in a static, and `error_log`s them under `WP_DEBUG`. `_safelist_error_notice()` reports them in wp-admin on every screen - not only the extension's settings page, because the symptom is missing CSS on the **front end** and whoever is chasing that will not think to open the page where the pattern was typed. `FW_Extension_Asset_Optimizer::get_safelist_errors()` exposes the list.

## Drop admin-only stylesheets (`drop_admin_assets`, opt-in)

`is_backend_css_handle()` already recognised `dashicons`, `admin-bar`, `wp-pointer`, `/wp-admin/`, `/includes/option-types/` and the dashicons **path** regardless of registering handle. But it was only ever consulted while **building the combined file**, and excluding a handle from the bundle leaves its own `<link>` in place - so the browser still fetched it as a separate render-blocking request. Measured on a real site: `dashicons.min.css`, 35.6 KB, **100% unused**, downloaded by every logged-out visitor for an icon font only wp-admin draws. Excluding it from the bundle never addressed that; only dequeuing does.

`dequeue_admin_assets()` runs on `wp_enqueue_scripts` at **99998** - deliberately before the combiner at 99999, so the capture sees the list as it will actually be printed.

Two details that matter:

- **It resolves the dependency closure first** (`$styles->all_deps( $styles->queue )`, then walks `$styles->to_do`). `dashicons` normally arrives as a **dependency** of another handle rather than queued directly, so walking `$styles->queue` alone misses it. Verified: the reproduction enqueued it exactly that way and it was still dequeued.
- **It clears `$styles->to_do` afterwards**, since `all_deps()` populated it as a side effect; the normal print pass then recomputes against the changed queue.

Three stand-downs: the **admin toolbar** showing (it draws its own glyphs from dashicons, and logged-in users are not whose page weight this is about), `request_is_editor()`, and `request_is_excluded()`.

Opt-in because "admin-only" is a judgement about intent - a theme may legitimately use a dashicon on the public site, and this would take those glyphs away. Verified on a staged reproduction: logged out, 1 dashicons `<link>` → 0 with the switch on, page still 200 with its other stylesheets intact and no PHP notices; logged in with the toolbar showing, the font is kept.

## Generate missing image sizes (`generate_image_sizes`, opt-in)

`FW_AO_Subsizes` (includes/class-fw-ao-subsizes.php) fills in intermediate sizes an import never produced, so a `srcset` has something between the smallest file and the full original.

**The problem.** A srcset can only offer sizes that exist on disk. The Site Converter imported with `thumbnail` + `medium` only (resizing is the bulk of its media phase), so the browser was handed a 300w file and the original and nothing between, and took the original at every slot. Measured on a converted page: a **1024x434 slot pulled the 1440w file at 91.9 KiB**; with the sizes present it took the **1024w file at 67.7 KiB — 26% less for identical rendered pixels**.

**The hook matters.** `wp_calculate_image_srcset_meta` runs *before* the candidate list is built and returns the metadata used to build it, so generating there corrects the srcset **on the request that triggered the work**, not the next one. Verified: the repair and the smaller download both happened on view 1.

**Budget.** One attachment per request (`fw_ao_subsizes_per_request`), against WebP's eight, because this runs while a visitor waits — measured **~154 ms** to generate 3 sizes from a 1440x611 original. Only images actually rendered on a page are ever touched.

**The bug this nearly shipped with.** Judging success by `is_wp_error()` is not enough: given a **corrupt original, `wp_update_image_subsizes()` returns an ordinary array**, having generated nothing, in ~7 ms. The sizes stay missing, the attachment is picked again next view, and since the budget is 1, that one unfixable image would consume the whole allowance **on every view, blocking every other image on the page forever**. Success is therefore judged by whether the missing-size count actually fell; if not, `_fw_ao_subsizes_failed` is set and the attachment is skipped (cleared on `attachment_updated`). Verified: marker sets on view 1, view 2 moves on.

**Front-end gotcha.** `wp_get_missing_image_subsizes()` and `wp_update_image_subsizes()` live in `wp-admin/includes/image.php`, which is **not loaded on the front end**. Gating registration on `function_exists()` for either is always false exactly where the feature must work, and the filter is never registered — this cost a debugging round. The file is required on demand inside `maybe_fill()`.

**Converter side.** As of site-converter 1.11.25 the import default is `thumbnail, medium, medium_large, large` (filter `fw_sc_media_image_sizes`), measured at **61 ms -> 162 ms per image, about +5 s on a 50-image conversion**. 1536/2048 are still skipped - rarely chosen, most expensive. This option remains the repair path for libraries imported before that change, and for any non-converter site with incomplete metadata.

## Responsive sizes for hand-written images (`responsive_content_images`, default on; 1.2.1)

`FW_AO_Srcset::filter_buffer()` (`includes/class-fw-ao-srcset.php`) runs in the shared output buffer,
just before the AVIF pass. For each `<img>` that has `loading="lazy"`, has no `srcset`, and whose `src`
is the full-size original of a Media Library attachment (absolute, protocol-relative or root-relative
address; a `.webp` / `.avif` copy of a JPG / PNG original is traced back to it), it adds
`wp_calculate_image_srcset()`'s result and `sizes="auto, (max-width: Wpx) 100vw, Wpx"`.

- WordPress core only does this for tags carrying `wp-image-<id>`, so raw HTML in a `code_block` or a
  template never got a srcset. When writing such markup, add `loading="lazy"`, `width` and `height`,
  and point `src` at the original: the pass does the rest. Do not hand-write a srcset.
- Non-lazy images (the hero) are skipped on purpose: `sizes="auto"` is defined only for lazy images,
  and the hero's preload must keep matching its tag.
- The src to attachment-id lookups are kept in the transient `fw_ao_srcset_ids` (a day, 600 entries).
- The AVIF pass copies the srcset and sizes into its `<source>`, so both formats offer the same widths.
- Browsers without `sizes="auto"` use the fallback and load the full file, as before.
- It does not reach images inside a Kinetic Scene (the player draws those).
- Measured on a live page, 1x desktop: seven screenshots 388 KB to 222 KB; one 1600px image at 570px
  went 68 KB to 14 KB.

## Reserve space for images without a size (`image_dimensions`, default on; 1.2.2)

`FW_AO_Srcset::filter_dimensions()` runs right after the srcset pass. Every `<img>` with no `height`
attribute and no `aspect-ratio`, whose `src` is a file on this site (uploads, theme or plugin folder;
resolved from the URL path under `ABSPATH`, other hosts and `..` refused), gets
`--fw-ao-aspect-ratio:W/H` appended to its inline style, from `wp_getimagesize()` (cached in the same
`fw_ao_srcset_ids` transient under `size:<path>`). One rule at the very top of `<head>`
(`<style id="fw-ao-image-ratio">`, printed by `add_ratio_rule()`) turns it into an `aspect-ratio`.

- **The ratio is a default and loses to every stylesheet** (1.2.13): the rule sits in a cascade layer
  declared before all other CSS, so any `aspect-ratio` from an element, preset or custom CSS wins, whatever
  its selector. Until 1.2.12 it was an inline `aspect-ratio`, which overrode a shape the design had set
  (a 3:4 thumbnail came out 4:5). Never write it inline again. Test: `tests/test-srcset.php`.

- An aspect-ratio, not a `height` attribute, on purpose: it cannot stretch an image on a theme
  without `img{height:auto}`.
- **Gotcha that caused a live regression in 1.2.1:** a lazy image with `sizes="auto"` and no height
  gets the UA style `contain-intrinsic-size: 300px 150px` and is laid out from that placeholder, so
  it renders at the wrong height on narrow screens. The srcset pass therefore adds the same
  proportions itself whenever the tag has no height, even with this switch off. Never add
  `sizes="auto"` to an image that carries neither a height nor an aspect-ratio.
- Still write `width` and `height` on hand-written images; this is the safety net.

## Move late CSS into the head (`hoist_late_styles`, opt-in)

`hoist_late_styles()` moves `<style id="...">` blocks printed in the BODY up to the end of `<head>`, inside the existing output buffer (which this option now also triggers on its own).

**Why.** The flexbox shortcode collects each instance's rules while the content renders and prints one consolidated block on `wp_footer` — [class-fw-shortcode-flexbox.php](../../../unysonplus/framework/extensions/shortcodes/shortcodes/flexbox/class-fw-shortcode-flexbox.php) calls it *"Phase 4 of the clean-output plan"*. Consolidating is right; the problem is that those rules include `max-width` and `margin:auto`, i.e. they decide where an element **sits**. The browser lays the element out without them, paints, then re-lays out when the block lands at the bottom of the document.

Measured on a converted page: the hero painted left-aligned at **x=24** and jumped to its centred **x=384** when the footer block arrived (byte 52,223 of 53,437) — a 360px *horizontal* move.

```
hoist OFF   CLS: 0.1468  0.1468  0.1468
hoist ON    CLS: 0       0       0
```

Zero computed-style differences across 249 elements: the page renders identically, it just stops moving.

**⚠ Lighthouse blames the wrong thing.** It attributes this shift to **"Web font"** and names the woff2. It is not the font: blocking every font outright still measured **0.1451**. Earlier work in this repo chased the font on that basis and produced a metric-override fix that is correct in isolation and changes nothing on the real page (the converter's font preload already lands the font before first paint). If a layout shift here is *horizontal*, it is not a font.

**Cascade safety.** Blocks keep their relative order and are inserted at the very end of `<head>`, after every stylesheet already there, so each rule keeps the priority it had; nothing else in a normal document sits between them and the body. Only `id`'d blocks move (an anonymous `<style>` may be hand-placed in content), `<noscript>` blocks are left alone, and `fw_ao_hoist_styles_skip` exempts an id. Skipped in admin/AJAX/REST and in the Live Editor.

**Gotcha for anyone editing the regex:** the pattern was first written through a Python heredoc, which turned `` and `` into literal control bytes (0x08, 0x01) in the PHP source. It compiled, matched nothing, and failed silently — the feature appeared to do nothing while every step passed when tested in isolation. `sed -n 'Np' file | cat -A` is what found it. Verify any regex written by tooling with `cat -A` before trusting it.

## Critical CSS (`critical_css`, opt-in)

Runs as a `filter_buffer()` pass **after** the purge pass, so the `<link>` it splits is already the purged copy. Gated off for `css_delivery: inline` (the sheet is already in the page — there is no blocking request left to remove), the front-end editor and excluded URLs.

**The gap it fills.** A linked sheet blocks first paint. `css_delivery: inline` removes the block only by moving the whole sheet into every HTML response, and `inline_purged_css()` refuses past `css_inline_max_bytes` (**50 KiB GZIPPED** — note `:1281` measures `gzencode($purged, 6)`, not raw bytes). Reported from a live site: 338 KiB raw / **91 KiB gzipped**, nearly 2× the cap, so inlining was refused and was right to be — it would have added 91 KiB to every navigation to save one blocking request on the first. Per-page purging makes that trade *worse*, because each template's sheet differs so nothing is reused across pages.

**How the subset is chosen.** `FW_AO_Purger::collect_tokens_above_fold( $html, $n )` collects tokens from the `<html>` tag plus the first `$n` opening tags of `<body>` (`PREG_OFFSET_CAPTURE` so the slice lands on a tag boundary), then the ordinary purger runs against those tokens **with an empty safelist**. Empty is deliberate: the safelist protects rules for moments a static scan cannot see (hover, open, in-view), and those are by definition not the first paint — they are in the deferred sheet. Safelisting here would defeat the size reduction that is the whole point.

Document order stands in for viewport position. That is the approximation, and its failure mode is named in the docblock: a layout whose hero sits late in the source (placed by grid/`order`) gets a subset that misses it and flashes for a frame. It errs toward *too little* critical CSS, which costs a flash; the opposite error costs the feature's purpose. Hence a generous default `$n` and the `fw_ao_critical_css_elements` filter.

**Delivery of the remainder:** `media="print"` plus `onload="this.media='all';this.onload=null"`, with a `<noscript>` copy of the original tag. Not `rel=preload`: that needs a polyfill to actually apply the sheet and can double-fetch.

**Bails, leaving the page untouched,** when there is no combined/purged `<link>`, when the scan learned nothing, or when the subset is `< 1%` (scan failed) or `> 60%` (no blocking request worth saving) of the source. The 60% guard is why it correctly does **nothing** on a short page: if the document has fewer elements than the window, the "above the fold" tokens are the whole document, the subset equals the source, and there is no split to make. A short page is not a bug report.

**Verified:** 36 KiB inlined of an 87 KiB purged sheet; the deferred link's `media` confirmed flipping to `all` after load; and **0 differing computed styles across 289 elements × 16 properties** against a control run with the option off (the only DOM delta is the added `<style>` and `<noscript>`, which is why a naive positional diff reports 2 extra elements — filter those two tags before comparing). Zero page errors.

## Combined-JS offset map (`js_source_map`, opt-in)

**Why.** A long-task or forced-reflow report against a combined bundle is unactionable: the line number belongs to a file nobody wrote. `build_combined_js_file()` always wrote a `/* ==== handle ==== *` marker before each source, but `$minify` ran `FW_AO_Minifier::js()` over the **whole concatenation** and strips comments — so the markers disappeared in exactly the case that needed them. Worse, the documented workaround (turn `js_minify` off and re-measure) changes the artifact being measured and means touching a production setting on a live site, which is often simply not available.

**How.** With the flag on, each source is minified **separately**, the marker is added *after* minifying so it survives, and the line count is taken as the bundle is assembled. A sidecar `combined-<hash>.js.offsets.json` records `handle`, `source` (via `path_to_relative()`, so the server layout is not leaked) and inclusive 1-based `first_line`/`last_line`.

Per-source minification is equivalent in effect — the minifier removes comments and whitespace, it does not rename or reorder. Verified by rebuilding both ways and comparing: **identical ignoring whitespace**, the difference being line-break placement plus the markers (41,460 vs 41,162 bytes). The map flag therefore joins the bundle hash signature, since it changes where line breaks fall.

**Not a `.map`.** The combiner concatenates whole files, so a line range per source is all there is to say, it needs no tooling to read, and a real source map would promise column-level mappings into originals we do not have — most sources here are already-minified vendor files carrying maps of their own.

**Verified** against a real bundle: 8 sources; ranges contiguous with no gaps; final `last_line` equal to the bundle's own line count; every `first_line` landing on its handle marker; bundle line 354 resolving to `navigation.js`.

## Host web fonts on this site (`local_fonts`, opt-in; 1.2.11)

`FW_AO_Fonts` (`includes/class-fw-ao-fonts.php`), run in the output buffer just before `async_font_css` (`local_fonts_enabled()`: not in admin, AJAX, REST, the editor or on excluded URLs).

- **`FW_AO_Fonts::filter( $html, $dir, $url )`** finds every `<link rel="stylesheet">` to a host in `fw_ao_local_font_services` (default `fonts.googleapis.com` → files from `fonts.gstatic.com`; `fonts.bunny.net` → `fonts.bunny.net`). The local copy is `<cache dir>/fonts/<first 16 of md5( normalised URL )>.css` (`uploads/unysonplus/asset-optimizer/fonts/`).
  - **Copy exists:** the link becomes `<style id="fw-ao-fonts-<key>">` holding the localised `@font-face` rules, or a `<link>` to the local `.css` when it is over `INLINE_MAX` (12 KB). Up to `fw_ao_local_fonts_preload_max` (default 2) `<link rel="preload" as="font" type="font/woff2" crossorigin>` tags go before the head's first stylesheet or `<style>`: per family, in stylesheet order, the upright (`font-style: normal`) file whose subset comment matches `fw_ao_local_fonts_subset` (default from `get_locale()`: `subset_for_locale()`), the weight nearest 400 when weights are separate files. A duplicate link to the same list is dropped, `<noscript>` copies of a localised link are removed, and when no font link is left un-localised the `preconnect` / `dns-prefetch` links to those hosts are removed.
  - **No copy yet:** the page is left unchanged and the URL is queued: `register_shutdown_function( FW_AO_Fonts::run_queue )` fetches after `fastcgi_finish_request()` where available, and a single cron event `fw_ao_fetch_fonts` (30 s later, handled by `_fetch_local_fonts()`) is the safety net. So the FIRST view of a page still uses the service; load a page twice to see it (and before a static export).
- **`FW_AO_Fonts::fetch()`** downloads the stylesheet with a current-browser user agent (so the service answers with woff2 split by `unicode-range`), then each font file (only `.woff2/.woff/.ttf/.otf` from the service's file hosts, under 3 MB, a `.woff2` must start with `wOF2`; at most 400 files), and writes the `.css` LAST so a half-made copy is never served. Where a `src` offers woff2 and an older format, only woff2 is kept. A lock transient (`fw_ao_fonts_lock_<key>`, 5 min) stops two fetches at once; a failure sets `fw_ao_fonts_fail_<key>` for an hour.
- **Only the site's alphabets are kept (1.2.15):** before the addresses are rewritten, `trim_css( $css, keep_subsets() )` drops `@font-face` rules for other scripts. `keep_subsets()` = `latin`, `latin-ext` plus the site locale's script and its `-ext` (`subset_for_locale()`), or `array( '*' )` for `ja` / `zh` / `ko`; filter `fw_ao_local_fonts_keep_subsets`. A rule the service names (the comment above it) is judged by that name; an unnamed rule with a `unicode-range` is a numbered piece of a CJK face when its family also has named rules, and goes (otherwise it stays if the range holds a letter of a kept script); a rule with neither stays; if nothing would be left the list is kept whole. The stored `.css` starts with `marker()` (`/*fw-ao-fonts <FORMAT> <subsets>*/`): a copy without the current marker is re-fetched in the background, so a locale or filter change, or an older untrimmed copy, corrects itself. After a fetch, `prune()` deletes font files no stored list names (older than an hour). `pick_preloads()` skips those unnamed pieces too (it used to preload the first one). A Japanese display face: 127 KB / ~120 files → 2 KB / 2 files, Latin file preloaded.
- **Embedded fonts become files (1.2.16):** when Combine CSS writes its file, `FW_AO_Fonts::unembed()` moves every `@font-face` `url(data:…;base64,…)` of 4 KB or more (WOFF2 or WOFF, told by its first bytes) into `uploads/unysonplus/asset-optimizer/fonts/emb-<hash>.<ext>` and points the rule at it; every other descriptor is kept. `preload_embedded()` then preloads the upright faces whose family the stylesheet or page still names, inside the shared limit (`fw_ao_local_fonts_preload_max`, default 2). It runs without the Local fonts switch. Filters: `fw_ao_unembed_fonts` (bool) and `fw_ao_unembed_fonts_min` (bytes). So do NOT move a template's embedded fonts into its uploads by hand to make a page lighter: the template package leaves uploaded fonts out, and the optimizer already does it on every site. The `emb-` files are kept by the font clean-up and removed only by Clear cache.
- **Lifetime:** a copy older than 90 days is re-fetched in the background while still served. The **Clear cache** button (`handle_clear_cache()`) calls `FW_AO_Fonts::clear()`; `purge_all()` (theme switch, plugin changes, updates) keeps the fonts.
- **`@import` (1.2.20):** after the links, `filter()` reads `find_imports()` (plain `@import url(...)` / `@import "..."` whose host is a font service) in (a) every `<style>` block of the page and (b) the first 8 KB of each linked stylesheet of the optimizer's own (`combined-<hash>.css`, `purged-<hash>.css` under the cache URL, as a stylesheet or a `rel="preload" as="style"` link). With a local copy, the import is removed and the list is put in the page just before the block or link (same `<style id="fw-ao-fonts-<key>">` / preload logic, one list once per page). For a file, the page links `<name>-lf.css`: the file minus its font imports, written once next to the original (which is never changed) and removed with the other cache files. A file is swapped only when EVERY font list it imports is local; until then the page is unchanged and the missing lists are queued. Its `<noscript>` copy is renamed too. Filter `fw_ao_local_fonts_imports` (bool).
- **Not covered:** an `@import` with a media, layer or supports condition, an `@import` inside a stylesheet the optimizer does not combine or trim (an excluded or external file), fonts loaded by a script, and services not in the list (Adobe Fonts: its licence does not allow a copy).
- **Gotcha:** a family embedded in the site's CSS AND linked from a service is declared twice, and the browser downloads both. Remove one.
- **Tests:** `php tests/test-fonts.php` (71 checks, no WordPress or network: addresses, parsing, rewriting, preload choice, the page pass against a pre-made copy, imports in style blocks and in the optimizer's stylesheets).
- **Measured:** local test site, before/after in a browser: 4 requests to the font service → 0; 3 local woff2 files requested, both preloads used, no console warnings. Its Lighthouse phone score did not change (78 → 77-78): the theme's link was already non-blocking and the first screen is a picture. The gain is where a heading in a web font is the largest element.

## Web fonts (`async_font_css`, `font_display_swap`, both opt-in; 1.1.89)

- **`async_font_css`** ("Load web-font stylesheets without blocking"): `async_font_css( $html )` runs in the output buffer after the LCP preload. Every `<link rel="stylesheet">` whose host is in `fw_ao_font_css_hosts` (default `fonts.googleapis.com`, `fonts.bunny.net`, `use.typekit.net`, `fonts.cdnfonts.com`) becomes `media="print" onload="this.media='all'"` plus a `<noscript>` copy; `display=swap` is appended to the href when missing. Links inside `<noscript>`, or already carrying `onload` / `media="print"`, are left alone. Skipped in admin, AJAX, REST, the editor and excluded URLs.
- **`font_display_swap`** ("Show text while fonts load"): `FW_Extension_Asset_Optimizer::add_font_display( $css )` adds `font-display:swap` to each `@font-face` in the COMBINED stylesheet that has no `font-display`, before the bundle is hashed (so toggling it makes a new bundle file). Needs `combine_css`.
- **Critical CSS changes in the same version:** it now also runs with `css_delivery = inline` when a bundle `<link>` is still in the page (a bundle over the inline cap stays a linked file); the critical block drops any `@font-face` whose `src` is a `data:` URI (one embedded icon font was 148 KB of a 276 KB block); the cache key is salted `|v2|`.
- **LCP preload (1.1.90):** `preload_lcp_image()` bails for an existing image preload only when it is in the `<head>`. A preload printed in the body by an element (a Kinetic Scene's opening picture, see `studio-scene`) no longer stops a first section's background photo from being preloaded.

**Button names (1.1.93):** when `edge_cache` is on and `can_purge()`, the Clear cache button is labelled **Clear all caches** (it clears the combined files and Cloudflare) and the help text explains both buttons; otherwise it stays **Clear cache**. No cooldown or disabled state, by decision.

**Clear Cloudflare cache button (1.1.92):** in `.fw-ao-maintenance`, shown when `edge_cache` is on and `FW_AO_Edge_Cache::can_purge()`. `admin-post.php?action=fw_asset_optimizer_clear_edge` (`handle_clear_edge()`, same capability and nonce as Clear cache) calls `FW_AO_Edge_Cache::purge( 'cleared by hand' )` immediately (not the shutdown flag, not held by the 10 s lock) and redirects with `fw-ao-notice=edge-cleared` or `edge-failed`. For changes WordPress cannot see (FTP uploads, imports).

## Render off-screen sections later (`lazy_render`, opt-in; 1.1.91)

`print_lazy_render_css()` (wp_head:99) prints `<style id="fw-ao-lazy-render">` giving `content-visibility:auto; contain-intrinsic-size:auto 800px` to `.fw-page-builder-content > section:nth-of-type(n+3):not(.no-lazy-render)` (not the footer since 1.1.95: accessibility checkers read a skipped element's background as white and report a false contrast failure) (reset to `visible` for print). Filters: `fw_ao_lazy_render_selector`, `fw_ao_lazy_render_size` (px). Skipped in admin, AJAX, REST, the editor, previews and excluded URLs. Such a section has paint and layout containment: anything overflowing its box is clipped, so a section with an overlap, a pin or a sticky part takes the class `no-lazy-render`. Measured on a 14-section page at 4x CPU slowdown: layout while loading 1778 ms to 949 ms, blocked time about 2000 ms to 1200 ms; section heights and layout shift after a full scroll unchanged.

## Inlining leftover stylesheets (`inline_small_css`, opt-in)

**The gap.** The combiner cannot reach every stylesheet, and some it is *forbidden* to touch. The worked example is the Animation Engine: `includes/asset-loader.php` registers `fw:ext:asset-optimizer:css_exclude_handles` to keep every `upw-<module>-*` handle out of the **site-wide** bundle. That is correct, not a workaround — the site-wide bundle is built from every handle ever discovered, so folding in on-demand per-style partials would ship every effect's CSS on every page, the exact bloat its on-demand loader exists to prevent. It then folds the partials a page actually used into its own per-page file via AO's public `combine_files()`.

Right in principle, and still a round trip per leftover. Measured on a real page: four blocking sheets of 1.0, 1.0, 0.8 and 1.1 KiB, estimated 380 ms of render-blocking between them, sitting at the end of `<head>` outside an already-inlined main bundle. **At that size the round trips are the cost, not the bytes** — the exact inverse of the full-bundle case `css_inline_max_bytes` exists to refuse, which is why this is a separate switch rather than a bigger cap.

**Where it runs, and why there.** Last among the `filter_buffer()` passes, on the finished HTML. That is deliberate: it therefore does not care which hook enqueued a sheet or how late, which is precisely what put these beyond the combiner's `wp_enqueue_scripts:99999` capture to begin with.

**Refusals**, each for a reason:

- over `fw_ao_inline_small_css_max_bytes` (4096) per file, or past `fw_ao_inline_small_css_budget` (20480) per page;
- a media-scoped sheet (`print`, a media query) — not blocking paint, and the condition would be silently lost once the rules are inline;
- a `<link>` inside `<noscript>` — it would otherwise swallow the fallback copy that critical-CSS delivery puts there, applying it to everyone. Noscript ranges are collected with `PREG_OFFSET_CAPTURE` and matched by offset;
- anything `url_to_path()` cannot resolve to a readable local file.

Relative `url()` paths go through the existing `rewrite_urls( $css, $source_url )`, since the CSS no longer lives at that path. Edits are applied **from the end backwards** with `substr_replace` so earlier offsets stay valid.

**Does it undo the exclusion it works around?** No. The exclusion protects against *site-wide* bloat; this inlines per page, so a page carries only what that page already linked.

**Verified:** two small sheets inlined and their links gone; a `print`-scoped sheet and an over-cap sheet left as links; `url(dot.png)` rewritten absolute; with `critical_css` also on, the deferred `media="print"` link and its `<noscript>` copy both untouched and the purged CSS not wrongly inlined; stylesheet links 8 → 6; and **0 differing computed styles across 276 elements** against a control with the switch off, no page errors.

## WebP quality (`webp_quality`, default 80)

**The bug this fixes, because it is a trap worth knowing generally.** `FW_AO_Webp::make()` called `$editor->set_quality( $q )` and then `$editor->save( $out, 'image/webp' )`. `WP_Image_Editor::save()` re-derives the quality whenever the **output** format differs from the **source's** — which it always does here, JPEG/PNG in and WebP out — so the value set beforehand was discarded and WordPress's own WebP default of **86** used instead.

Measured on a real 768×512 photo from a live site: **75,944 bytes at every requested quality from 80 down to 60**, with `get_quality()` reporting 86 each time. So `fw:ext:asset-optimizer:webp_quality` had never affected a single image since it was introduced. It failed silently and plausibly: the copies were still smaller than the JPEGs, so the "only keep it if it is smaller" guard passed and nothing looked wrong — they were just 7–19% smaller instead of the 25–40% WebP should manage.

**The fix:** set it through `wp_editor_set_quality`, added immediately before the save and removed immediately after, scoped to `image/webp` so nothing else on the request is affected. Same photo: **59,398 at a genuine 80 (−22%), 46,362 at 70, 41,260 at 60.**

Verify a quality change the way it actually happens — **save the setting in one request and encode in another.** `general_setting()` memoizes the settings store per request, so a script that calls `update_option()` and then `make()` in the same process re-encodes at the *previous* value and looks like an off-by-one bug. It is not; it is the memo.

**Staleness.** A twin is out of date when its mtime is older than `max( source mtime, quality_changed_at )`. `quality_changed_at()` keeps `{quality, changed_at}` in the `fw_ao_webp_quality_state` option and stamps a new time whenever the effective quality differs from the stored one, so copies written at the old quality are redone under the existing `MAX_PER_REQUEST` throttle instead of sitting stale forever. Without this, changing the setting would do nothing to the images already on disk — a silent no-op of exactly the kind this extension keeps producing.

`FW_AO_Webp::quality()` resolves the setting, falls back to 80, then applies the `fw:ext:asset-optimizer:webp_quality` filter (so the filter still wins over the UI) and clamps to 1–100.

## AVIF (`avif_images`, opt-in; `avif_quality`, default 60)

`FW_AO_Avif`, in `includes/class-fw-ao-avif.php`. Reads like a sibling of `FW_AO_Webp` and is **architecturally the opposite of it** in two ways, both forced by measurement. Don't "simplify" it into the WebP shape.

**1. It never encodes during a request.** Measured on one 1024×683 photo with GD on PHP 8.2:

| | file | encode |
|---|---|---|
| JPEG q82 | 100.8 KB | 4.0 ms |
| WebP q80 | 61.0 KB | 64.7 ms |
| **AVIF q60** | **43.9 KB** | **1,786.9 ms** |

AVIF is **27.6× WebP's encode cost**. `FW_AO_Webp` converts up to `MAX_PER_REQUEST = 8` images inside a page render because 8 × 65 ms is tolerable; 8 × 1,787 ms is fourteen seconds. So every write path here only **enqueues**:

- `wp_generate_attachment_metadata` → `enqueue( $id )` (uploads stay fast)
- `fw_image_rendition_saved` → `enqueue_path( $path )`
- cron `fw_ao_avif_tick`, every five minutes → `run_cron()` → `run_queue()`, default budget **12 s** (`fw:ext:asset-optimizer:avif_budget_seconds`)
- `wp fw-ao avif` (`--status`, `--limit`, `--restart`) for a library you want done now

`run_cron()` returns unless `wp_doing_cron()` or WP-CLI, so the encoder cannot run from a page view even if something else fires the hook. `init()` only calls `wp_schedule_event()` from admin/cron/CLI, so a front-end request never writes an option to arm the timer.

**Queue order matters and is not obvious:** path queue → attachment queue → **crops sweep** → library walk. The theme's responsive crops live in `uploads/unysonplus/image-crops/`, belong to **no attachment**, and on a builder-built page are most of what is on screen — the first version walked attachments only and produced a page with zero `<picture>` elements despite converting 56 files. The sweep uses a filename cursor (`fw_ao_avif_sweep`) and resets when it reaches the end.

**2. It serves through `<picture>`, not by swapping the URL.** WebP support is universal so `FW_AO_Webp::url()` can rewrite `photo.jpg` → `photo.webp` in place. AVIF is not — Safari only added it in 16.4 — so a swapped URL would hand an AVIF to a browser that cannot decode it. `filter_buffer()` runs last in the extension's existing output buffer and wraps each eligible `<img>`:

```html
<picture><source type="image/avif" srcset="…" sizes="…"><img …></picture>
```

The regex alternates `<picture>…</picture>|<img …>` so a block the author wrote is consumed whole and left alone. **Partial sets (1.2.21):** `avif_srcset()` (shared by `wrap_img()` and `picture_sources()`) leaves out a candidate that has no twin and offers the rest, as long as the **largest** candidate (highest `w` or `x`) has one; otherwise it returns false and the tag is untouched. The browser chooses from the AVIF source alone, so a missing middle width costs only the next larger AVIF, while a missing largest width would stretch a smaller picture on a wide screen. Before 1.2.21 any missing twin dropped AVIF for the whole image, which happened whenever one width's AVIF came out no smaller than its WebP (a `.noavif` tie). Checks: `tests/test-avif.php`.

**Queue fixes (1.2.21):** a `.noavif` marker older than the source file or than the last quality change is removed and the file is tried again (before, lowering `avif_quality` never retried a marked file); `convert_attachment()` reports through `&$complete` whether it finished, and `run_queue()` keeps an unfinished attachment at the front of the queue / does not move the library cursor past it (before, an attachment with more files than one pass could encode was dropped half done); `run_queue()` returns `checked`, and `wp fw-ao avif` stops only when a pass checked nothing.

**Why not the `Accept` header.** Deciding server-side from `Accept: image/avif` would let the URL swap stay, but it produces **different HTML for different browsers** — which a page cache or CDN in front of the site will happily serve to the wrong one. `<picture>` is identical for everyone and so stays cacheable. Measured cost of the buffer pass: **+17 ms** per render (1,291 → 1,308 ms median of 5).

**Quality.** `avif_quality` defaults to **60**, deliberately lower than WebP's 80 — AVIF numbers are not WebP numbers, and 60 is roughly WebP 80 to look at. Set through `wp_editor_set_quality` scoped to `image/avif`, for exactly the reason documented under **WebP quality** above: `save()` re-derives quality when the output format differs from the source's, so `set_quality()` beforehand is discarded. Staleness works as WebP's does, via `fw_ao_avif_quality_state`.

**The "keep only if smaller" test compares against what would otherwise be served** — with `webp_images` also on that is the WebP copy, not the original, so `make()` takes `min(source, webp)` as the bar. A loser gets a `.noavif` marker.

Measured end to end on a real builder page: six images, **737 KB → 355 KB (52% smaller)**, render +17 ms.

**Inline background photos (1.1.85).** `FW_AO_Avif::filter_backgrounds()` runs right after `filter_buffer()` and handles `style="…background-image:…url(x.jpg)…"` (how the builder writes a section background): when the twin exists it appends a second declaration, `background-image:<same value with url(x.jpg) replaced by image-set(url('x.avif') type('image/avif'), url('x.jpg') type('image/jpeg'))>`. Same HTML for everyone; a browser without `image-set()`/`type()` keeps the first declaration (checked: Chromium and Firefox fetch the AVIF, an engine without AVIF fetches the JPG). Gradients and other layers in the value are kept. It never encodes, skips a style that already has `image-set(`, and does not touch backgrounds declared in stylesheets.

## Below-the-fold image warming (`warm_images`, opt-in)

After `load`, fetch the remaining lazy images into cache so a scroll finds them already there.
`print_image_warmer()` on `wp_footer:99`, front end only; emits a ~1.3 KB inline script
(`id="fw-ao-warm-images"`), no extra request.

**The problem it solves is request TIMING, not image size.** Measured on a real page, throttled
and scrolled at reading pace: the first content image was not REQUESTED until 13.9 s, and then
took 175 ms to arrive. Four content images, 9-36 KB each, under 200 ms apiece. The reader was
never waiting on bytes; nothing had asked for them yet.

**Do NOT "fix" this by flipping the images to `loading="eager"`.** WP emits `sizes="auto"`, which
is only valid alongside `loading="lazy"`. Drop the lazy and `sizes` becomes invalid -> the browser
falls back to `100vw` and fetches the LARGEST srcset candidate for what may be a 240px slot.
Strictly worse than doing nothing. The warmer therefore touches no attributes: it re-implements
the candidate pick (smallest `w` >= `getBoundingClientRect().width * devicePixelRatio`, else the
largest; a DPR-descriptor srcset falls back to the first candidate) and fetches that URL via
`new Image()`. The element is untouched and resolves from cache later.

**Trigger:** `load` OR a `setTimeout` of `fw:ext:asset-optimizer:warm_images_delay` (2500 ms),
whichever fires first, then one `requestIdleCallback`. **Do not gate this on `load` alone** - that
was the original implementation and it effectively disabled the feature on exactly the pages that
need it: measured on a real site `load` did not fire until **12.6 s**, because a hero carousel kept
fetching 2048px slides, so warming started after the reader had already scrolled.

**Guards** (it is spending bandwidth nobody asked for): every warm request sets
`fetchPriority = 'low'`, which is what keeps it from competing now that it can start before `load`;
returns early on `navigator.connection.saveData` or an `effectiveType` matching `/(^|-)2g$/`;
**4 lanes** (`fw:ext:asset-optimizer:warm_images_concurrency`), each lane chaining off its
previous load/error - NOT strictly serial, which was the pre-`fetchPriority` design and only made
warming finish after the reader had scrolled; caps at `fw:ext:asset-optimizer:warm_images_max`
(24); skips `img.complete`. Trigger delay is now 1200 ms, not 2500.

Verified against a page whose `load` was held open indefinitely: all images warmed by 3.9 s, a
scroll at 6 s triggered 0 requests, every image painted in 27 ms.

**Tuning is the whole game here, so measure it the same way.** On a real 11-image page, median
on-demand requests caused by scrolling (3 runs each): scroll at 2 s = 11 serial/2500 vs 3 for
4-lane/1200; scroll at 3 s = 10 vs 0. Variant selection is exact and was re-verified: 11/11 warmed
URLs matched the file the element went on to use, so a miss here is a timing problem, never a
wrong-URL problem. Known floor: a scroll inside the first second beats any warming.

**It LOWERS Lighthouse slightly and is not meant to raise it.** Lighthouse never scrolls, but that
does not keep these images out of the audit: warming starts from the `load` event regardless of
scrolling, so the audit downloads them inside its own measurement window. Measured on a live site it
took a phone page load from ~0.7 MB to ~2 MB. Field CWV (LCP/INP/CLS) is unaffected either way. This
is a reader-experience feature - say so when recommending it, never sell it as a score win, and
advise against it on pages whose images are large. (An earlier version of this doc and of the
setting's own description claimed the images "do not load during an audit either way"; that was
wrong.)

## Instant navigation (`speculative_mode`, default `auto`)

Speculative loading via the browser's Speculation Rules API: the browser prefetches, or fully
prerenders, a likely next page so a click lands on something already in memory. `FW_AO_Speculation`
(`includes/class-fw-ao-speculation.php`), registered from `_init()` in every context.

**In view (`speculative_eagerness: viewport`, 1.1.99).** Not a browser value: `init()` maps it to `moderate` for core's document rule and hooks `print_in_view_script()` on `wp_footer:30`. That inline script (`#fw-ao-in-view`, printed only when `wp_get_speculation_rules_configuration()` is not null, so never for logged-in users or with the mode off) observes every `a[href]` with an IntersectionObserver whose bottom `rootMargin` is 100% (one screen ahead), ranks them (0 = inside `nav` / `header` / `[role=navigation]`, 1 = on screen, 2 = below), and on idle appends `<script type="speculationrules">{"prefetch":[{"source":"list","urls":[...]}]}</script>` to the head. A LIST rule defaults to `immediate`, which is the only eagerness that keeps up to 50 prefetches (document rules at eager / moderate keep 2 on desktop, 6 on mobile; core refuses `immediate` for its own rule). Always prefetch, never prerender. Skipped: other origins, the current path, URLs with a query string, `download`, `rel~=nofollow`, anything inside `.no-prefetch`, `/wp-admin`, `wp-*.php`, the content directory, file extensions other than `.html`, every pattern from `wp_speculation_rules_href_exclude_paths`, and the whole feature on `saveData` or 2g. Limit: `fw:ext:asset-optimizer:in_view_prefetch_limit` (default and maximum 50). A MutationObserver picks up links added later. To verify: load a page logged out in Chromium and count requests carrying `Sec-Purpose: prefetch`; after a click, `performance.getEntriesByType('navigation')[0].deliveryType` is `navigational-prefetch`. Recommend it only with a page cache in front of the site.

**Page transition (`page_transitions`, default off, 1.1.99).** `print_transition_css()` on `wp_head:3` prints `<style id="fw-ao-page-transition">` with `@view-transition{navigation:auto}` inside `@media (prefers-reduced-motion:no-preference)` and a root animation length from `fw:ext:asset-optimizer:page_transition_ms` (180). CSS only, for every visitor, independent of the Speculation Rules API. No element is given a `view-transition-name`: a duplicate name cancels the transition, and the default root cross-fade already makes identical parts of two pages look still. Do not turn it on together with the Animation Engine's Page Transitions module.

**Why not a client-side router.** Swapping the page with a script (as JS frameworks and page-swap libraries do) stops every script that starts on page load and re-runs inline ones; see the Design Decision "instant-navigation-without-a-client-router".

**WP core owns the mechanism** (6.8+, `wp-includes/speculative-loading.php`) and this class does not
reimplement any of it. Core already:

- returns `null` from `wp_get_speculation_rules_configuration()` for **logged-in users** and for
  sites with no `permalink_structure`, disabling the feature outright;
- excludes `/wp-*.php`, `/wp-admin/*`, uploads, `wp-content`, plugins, template and stylesheet dirs,
  and — under pretty permalinks — **every URL with a query string** (`/*\?(.+)`);
- excludes `a[rel~="nofollow"]` and `.no-prefetch` / `.no-prerender` (plus their descendants);
- resolves `auto` to `prefetch` / `conservative`, overridable by the host via
  `WP_SPECULATIVE_LOADING_DEFAULT_MODE` / `_EAGERNESS`.

**What the extension adds:**

| Setting | Values | Effect |
|---|---|---|
| `speculative_mode` | `auto` \| `prefetch` \| `prerender` \| `off` | `auto` skips the config filter entirely; `off` returns `null` |
| `speculative_eagerness` | `auto` \| `conservative` \| `moderate` \| `eager` | core refuses `immediate` for document rules |
| `speculative_skip_sensitive` | bool, default **true** | adds the commerce/account exclusions below |
| `speculative_exclude` | one path per line | `#` comments; a pasted full URL is reduced to its path |

Hooks used: `wp_speculation_rules_configuration` (only registered when either select is not `auto`)
and `wp_speculation_rules_href_exclude_paths`.

**Why `speculative_skip_sensitive` exists.** Core's query-string exclusion covers `?add-to-cart=`
and nonce'd action links, but **not** a pretty permalink like `/cart/` or `/my-account/orders/` — and
**WooCommerce registers no exclusions of its own** (verified against the bundled WooCommerce: no
`wp_speculation_rules*` hook anywhere in it). A prefetch is a real request, so it starts a WC session
for a visitor who never went there; a prerender also executes the page's JS. The paths are resolved
from `wc_get_page_id( 'cart' | 'checkout' | 'myaccount' )` and `edd_get_checkout_uri()`, so a renamed
or translated page is still covered; the hard-coded slugs (`/cart/`, `/checkout/`, `/my-account/`,
`/account/`) are a fallback used only when neither plugin answers.

**Gotchas:**

- `filter_configuration()` **returns `null` unchanged** when core passes `null`. Forcing a mode there
  would re-enable speculative loading for logged-in users, which core deliberately disabled.
- Paths are emitted **site-root-relative**. Core's `WP_URL_Pattern_Prefixer::prefix_path_pattern()`
  prefixes the site's subdirectory and strips an already-present one, so `/cart/` and
  `/subdir/cart/` both end up as `/subdir/cart/` — but `relative_path()` normalises anyway so the
  list is uniform.
- **Prerender executes the page.** Scroll-triggered motion can run to completion unseen, and
  analytics can log a phantom view unless the script waits for `prerenderingchange`. Prefetch is the
  safe default to recommend.
- **Chromium-only** today. Other browsers ignore the rules; nothing degrades.
- Verify with DevTools → Application → **Speculative loads**, or over CDP with the `Preload` domain
  (`Preload.ruleSetUpdated` reports `accepted` or an `errorType` — the authoritative validity check;
  note that Playwright's bundled Chromium accepts the rule set but does **not** appear to issue the
  prefetch requests, so a `Sec-Purpose` header count of 0 under automation is not a failure signal).

## CDN page cache with automatic clear (`edge_cache`, opt-in; 1.1.86)

`includes/class-fw-ao-edge-cache.php` (`FW_AO_Edge_Cache`). The fix for a slow server response (TTFB): the CDN
(built against Cloudflare's purge API) keeps whole HTML pages; this class marks which pages it may keep and clears
them when content changes. Public guide: docs site `extensions/asset-optimizer/cdn-page-cache`.

- **Settings (Caching tab, box "Cloudflare page cache"; the box opens with the numbered set-up and direct links):** `edge_cache` (switch), `edge_cache_ttl` (`1800` / `3600` / `14400` default / `28800`;
  clamped to 60..28800 because anonymous nonces last 12-24 h), `edge_cache_zone`, `edge_cache_token` (password
  field). `wp-config.php` constants `FW_AO_CDN_ZONE` / `FW_AO_CDN_TOKEN` win over the settings.
- **Mark (`template_redirect:0`):** a cacheable page gets `Cache-Control: public, max-age=0, s-maxage=<ttl>` +
  `CDN-Cache-Control: max-age=<ttl>`; every other front-end response `Cache-Control: private, no-cache, max-age=0`.
  Cacheable = GET/HEAD, no query string, logged out, no personal cookie (`wordpress_logged_in`, `wordpress_sec`,
  `wp-postpass`, `comment_author`, `woocommerce_items_in_cart`, `woocommerce_cart_hash`, `wp_woocommerce_session`),
  not 404 / search / preview / feed / password-protected, not Woo cart / checkout / account, not an editor request or
  an Exclude-URLs path, no `Set-Cookie` already queued, `DONOTCACHEPAGE` not set.
- **`FW_AO_Edge_Cache::skip()`** takes the mark back before output starts. The optimizer calls it on the view where
  a page's remembered stylesheet list changes (the learning render), so the CDN only keeps the settled page. Expect
  one private view per page after each cache clear.
- **Clear:** hooks only raise a flag (`flag( $why )`); one request goes out at `shutdown:5` (after
  `fastcgi_finish_request()` where available). Triggers: `transition_post_status` (either side `publish`, post type
  viewable or one of `nav_menu_item`, `wp_block`, `wp_template*`, `custom_css`, `up_header`, `up_footer`, `up_body`),
  `before_delete_post`, post meta add/update/delete on a published post (underscore keys ignored except a short
  content list; **only when the current user can edit the post**, so a front-end view counter never clears),
  term create/edit/delete (public taxonomies, `nav_menu`), nav-menu update/delete, `updated_option`/`added_option`
  for `fw_theme_settings_options:*`, `fw_ext_settings_options:*`, `theme_mods_*`, `widget_*` and a list of core
  options, theme switch, customizer save, upgrades, plugin and extension (de)activation, comment approval changes,
  Woo stock, and the optimizer's own `purge_all()` / Clear cache / Re-scan.
- **Bursts:** a 10 s transient lock; a change inside the lock queues one cron follow-up (`fw_ao_edge_cache_deferred_purge`, +20 s).
- **The request:** `POST /client/v4/zones/<zone>/purge_cache`, first `{"hosts":[<home host>]}`, then
  `{"purge_everything":true}` if that is refused (a 401 stops at once). Result stored in option
  `fw_ao_edge_cache_status` (`ok`, `message`, `scope` = `site` | `everything`, `time`, `why`) and shown under the
  settings form; a failure is shown in red.
- **Zone ID must be 32 characters** or `can_purge()` is false (guards against a browser autofilling a user name; the fields carry `autocomplete` off / `new-password`).
- **Token:** needs Zone > Cache Purge > Purge on that zone, nothing else. A token with only zone-settings
  permissions answers 401 "Authentication error" to the purge call.
- **CDN side (not done by the plugin):** one Cache Rule making HTML eligible, Edge TTL "use cache-control header if
  present, bypass cache if not", Browser TTL "respect origin", with the login / cart cookies, `/wp-admin`, `/wp-json`,
  `/wp-login` and query strings excluded. The exact expression is in the public guide. Order: token first, rule last.
- **Hooks:** filters `fw_ao_edge_cache_cacheable`, `fw_ao_edge_cache_personal_cookies`,
  `fw_ao_edge_cache_post_type_matters`, `fw_ao_edge_cache_option_matters`, `fw_ao_edge_cache_purge_request`
  (url + args, to point at another service), `fw_ao_edge_cache_pre_purge` (replace the call); action
  `fw_ao_edge_cache_purge` (ask for a clear from other code).
- **Gotchas:** changes made outside WordPress (FTP, database) are not seen: press Clear cache. PHP-side counters
  miss cached views (Visitor Insights tracks in the browser, so only its bot count drops). Testing over PHP CLI
  shows no headers: test over HTTP, and view a page twice (the first view after a clear is private by design).

## Deferring (`js_defer`) covers the leftovers too

`js_defer` marks the combined bundle AND every script the combiner refused. The refusals are the
point: `can_absorb_js()` rejects anything with inline/localized data, so without this a page keeps a
pile of render-blocking leftovers around one deferred bundle (measured: 8/11 deferred before,
11/11 after).

**Marking is `wp_script_add_data( $handle, 'strategy', 'defer' )`, never a string injection into the
tag.** WP then arbitrates per handle. Measured truth table for what WP will and will not defer —
useful, because the obvious guess is wrong:

| inline on the handle | result |
|---|---|
| none | defers |
| `before` inline (e.g. a `window.upw*Cfg` config) | **defers** |
| `wp_localize_script` | **defers** |
| `after` inline | blocking — AND its dependencies are held blocking too |

So a `before` config does NOT prevent deferring. (A refactor to move the Animation Engine's
`before` configs out of their handles was built on the opposite assumption, measured, and reverted —
don't repeat it.) Only an `after` inline script blocks, and it poisons the chain below it because a
dependency may not be delayed past its dependents.

Implementation: `_defer_leftover_js()` on `wp_print_footer_scripts:0`, registered from
`enqueue_combined_js()` before its early returns. **It must run that late** — scripts a shortcode
enqueues during content rendering do not exist at `wp_enqueue_scripts:99999`, and those are exactly
the leftovers worth deferring (two shortcode scripts on a test page were invisible to an earlier
pass). Scope: footer group, local `url_to_path()`, not `is_backend_js_handle()`, no existing
strategy. Opt out per handle with `fw:ext:asset-optimizer:js_no_defer_handles`.

## Keyframe pruning in the purge

`FW_AO_Purger::prune_keyframes()` runs after `purge_block()`. Keeps a name if a surviving
declaration references it, if it is in `$tokens` (classes/ids/tags — `fa-beat` stays when a
`.fa-beat` element exists), if the page's own markup names it in an `animation` / `animation-name`
value (a style attribute or `<style>` block; `$tokens['animations']`, since 1.2.17), or if the safelist
matches. Drops the rest. Measured on a real page:
16 of 40 blocks, 1.9 KB. Off switch: `fw:ext:asset-optimizer:prune_keyframes`.

Two traps that cost a test cycle each: the early-exit needle must be `keyframes`, not `@keyframes`,
or `@-webkit-keyframes` is silently skipped; and the name-usage scan runs against the sheet with all
keyframes blocks blanked, so a name is not counted as "used" by its own prelude.

## Warm pages after a clear (`edge_cache_warm`, opt-in; 1.2.5)

`includes/class-fw-ao-warm.php` (`FW_AO_Warm`). After each successful CDN clear the site fetches its own main
pages in the background, so the first visitor does not pay for the rebuild. Needs `edge_cache` on; initialised
only when both switches are on (`FW_AO_Warm::init( $extra )`), otherwise `deactivate()` (admin) drops the cron
event and the queue.

- **Settings (Caching tab, Cloudflare page cache box, under the zone ID):** `edge_cache_warm` (switch, off),
  `edge_cache_warm_urls` (textarea "Also warm": one path or same-site address per line).
- **Trigger:** `FW_AO_Edge_Cache::purge()` fires the new action `fw_ao_edge_cache_purged( $status )` when a clear
  succeeded (also on the `fw_ao_edge_cache_pre_purge` path). `FW_AO_Warm::schedule()` writes the queue (option
  `fw_ao_warm_queue`, not autoloaded), clears any pending event and schedules `fw_ao_warm_pages` at +30 s, so a
  burst of clears warms once.
- **List (`FW_AO_Warm::urls()`):** `home_url('/')`, then every item URL of each menu assigned to a location
  (`get_nav_menu_locations()`), then the extra lines. Kept only when the host is this site's and there is no
  query string; fragments stripped; de-duplicated ignoring case and a trailing slash; cut to 30.
- **Run (`run()`, WP-Cron):** `wp_remote_get` per page (timeout 15 s, no cookies, user agent
  `Mozilla/5.0 (compatible; UnysonPlus-Cache-Warmer)`). A 2xx answer without `s-maxage` in `Cache-Control` is
  the learning copy (`FW_AO_Edge_Cache::skip()`), so the page is fetched once more. The queue is saved after
  every page; a run spends at most 20 s (`BUDGET`) and reschedules the rest at +1 s.
- **Status:** option `fw_ao_warm_status` (`time`, `total`, `ok`, `failed`, `left`, `error`), shown as the
  "Page warm-up" line under the Cloudflare status line; `FW_AO_Warm::queued()` gives the count still waiting.
- **Hooks:** action `fw_ao_edge_cache_purged`; filters `fw_ao_warm_urls` (string[]), `fw_ao_warm_max` (int, 30),
  `fw_ao_warm_request_args` (`$args`, `$url`).
- **Limits to tell a user:** the request reaches the CDN location nearest the web server, so the stored copy is
  filled there (everywhere when the CDN's tiered caching is on); the origin-side work (combined files, per-page
  purged stylesheet) is done for all. WP-Cron must run (it starts on a visit) and the host must allow a request
  to its own public address; failures show in the status line.
- Public guide: `docs.unysonplus.com/extensions/asset-optimizer/cdn-page-cache#warm-pages-after-a-clear`.

## Drop the emoji script (`drop_emoji`, opt-in; 1.2.4)

CSS tab switch, default `false`. On the `wp` hook (front end only) it unhooks WordPress's emoji
detection script (`print_emoji_detection_script`), the emoji stylesheet (`wp_enqueue_emoji_styles`,
`print_emoji_styles`), the feed and email conversions (`wp_staticize_emoji`,
`wp_staticize_emoji_for_email`), and drops the emoji `dns-prefetch` hint. Emoji in content still
show, drawn by the device. Check: no `wpemoji` in a signed-out page's source.

## AVIF inside an authored `<picture>` (1.2.4)

`FW_AO_Avif::filter_buffer()` used to skip any existing `<picture>`. Now `picture_sources()` keeps
the author's sources and order, and puts `<source type="image/avif">` (same `media` / `sizes`) in
front of each `<source>` that names no `type`, and in front of the `<img>`, when every candidate in
that srcset has an AVIF twin. A `<picture>` that already mentions `image/avif` is left alone. This
is what serves a phone-only hero picture as AVIF.

## Delay scripts (`delay_js`, opt-in; 1.2.3)

Holds chosen scripts out of the first load and starts them on the visitor's first scroll, wheel,
pointer down, touch or key press, or `delay_js_seconds` after `load`, whichever comes first. For
scripts the page works without: visitor counters, analytics, chat, ads, social embeds. Class
`FW_AO_Delay` (`includes/class-fw-ao-delay.php`); it is the last pass of the shared output buffer.

| Setting | Type / default | Meaning |
| --- | --- | --- |
| `delay_js` | switch, `false` | Main switch. |
| `delay_js_seconds` | select `2,3,4,5,8,10,0`; default `4` | Seconds after `load`; `0` = only on interaction. |
| `delay_js_scripts` | checkboxes `{ id: true }` | Ticked scripts. The id is `FW_AO_Delay::id( $key )` = `'s' . substr( md5( $key ), 0, 12 )`. |
| `delay_js_extra` | textarea | One substring per line, matched against a script's `src` or inline code. |

- **Detection is from the finished HTML**, so it sees every source: Theme Settings Custom Scripts,
  other plugins, the theme, page content. `remember()` runs on front-end views (not admin, not the
  editor) and stores up to 150 scripts in the option `fw_ao_seen_scripts` as
  `key => [ label, kind, seen ]`. A cached page records nothing until it is rebuilt.
- **Keys:** a file on this site = its path (the combined bundle is normalised to
  `/asset-optimizer/combined-*.js`); a file elsewhere = `host/path`; an inline snippet =
  `inline:<host>` for each outside host named in its code (up to 4; schema and namespace hosts are
  ignored; bodies over 60,000 bytes are skipped). Kinds: `other`, `inline`, `site`.
- **Never touched:** non-JavaScript types (JSON-LD, import maps, templates), scripts with
  `data-no-delay`, and the optimizer's own `fw-ao-*` scripts.
- **Output:** a held script becomes `<script type="text/fw-ao-delayed" data-fw-ao-src="…">` (its
  original type in `data-fw-ao-type`), and `<script id="fw-ao-delay">` is added before `</body>`.
  The loader runs held scripts one at a time in page order (so dependencies hold), shims
  `document.write`, calls `DOMContentLoaded` / `load` listeners added after those events have passed,
  and on a prerendered page waits for `prerenderingchange`.
- **To set it for a user:** make sure the script is in `fw_ao_seen_scripts` (view the page once),
  then save its id under `delay_js_scripts` with `delay_js` on; or put a substring in
  `delay_js_extra`, which needs no detection.
- **Do not delay** a consent banner, a form's spam check, anything on the first screen, or the
  combined bundle. A script merged into the bundle has no tag of its own: untick it under the
  combine list first.
- **Cost to tell the user:** a visit that ends before the scripts start is not counted by a delayed
  counter. Public docs: `/extensions/asset-optimizer/javascript#delay-scripts`.

## Keeping the first paint whole (automatic; 1.2.19)

`FW_AO_First_Paint::filter()` (`includes/class-fw-ao-first-paint.php`, run from `filter_buffer()`): when a
parser-blocking script sits in the body before the first `<h1>` (an inline classic script, or a linked one without
`async` / `defer`), the head gets `<link rel="expect" href="#<h1 id>" blocking="render">` and an `<h1>` without an id
gets `id="fw-ao-first"`. Why: such a script waits for the stylesheet, the browser can paint the header alone, the
headline lands a frame or more later, and a lab test then reports a late LCP on some runs only (1.1 s against
2.6-2.9 s on the same page).

- Skipped: no `<h1>`; the `<h1>` is more than 64 KB into the body (`fw_ao_first_paint_max_bytes`); the page already
  has a `rel="expect"` link; the headline's id is not a plain token; `id="fw-ao-first"` is already used; editors and
  excluded addresses.
- Not counted as blocking: `type` other than JavaScript (JSON-LD, templates), `type="module"`, linked scripts with
  `async` / `defer`, anything inside a comment, `<noscript>` or `<template>`.
- Off switch: `add_filter( 'fw_ao_first_paint', '__return_false' )`.
- When writing an element: an early inline script before the hero headline is fine with this in place; without the
  Asset Optimizer the two-step paint is back, so prefer putting such a script after the first headline when you can.
- Tests: `php tests/test-first-paint.php`. Measure only under throttling (1.6 Mbps, 150 ms, 4x CPU): compare the
  times of `first-contentful-paint` and the last `largest-contentful-paint` entry over 8 or more loads.

## Notes / gotchas

- **Handle discovery** is done by a one-shot internal homepage fetch; to force a fresh scan (behind a full-page cache, or after a theme/plugin change) use **Re-scan the frontend** on the settings page — `handle_rescan()` drops the known-handle maps, their last-seen stamps, the per-page transients and the cached bundles, then re-crawls. The `?fw_asset_optimizer_discover=1` query arg does NOT trigger a scan: its value must be a single-use token minted by `discover_handles()`, and all it does is set `DONOTCACHEPAGE` for the loopback crawl (ungated, it would be a free cache-buster for any visitor).
- **Discovered handles age out.** The map used to be append-only, pruned only for admin-only handles and `src_is_dead()` (the FILE is gone). An asset a theme stops enqueueing — `wp_dequeue_style()` on a parent theme's stylesheet — keeps its file, so it was resurrected into every bundle forever and could outrank the theme that dropped it. Since AO 1.1.81 each handle carries a day stamp (`SEEN_CSS_OPTION` / `SEEN_JS_OPTION`), refreshed by any page view that enqueues it; `prune_stale_handles()` drops one unseen for `HANDLE_STALE_DAYS` (14). Pruning is safe by construction: `suppress_absorbed_css_tag()` only blanks handles actually absorbed, so a pruned handle prints its own tag and the shutdown sweep restores it — an over-eager prune costs one uncombined request. Existing installs are seeded on first run, so an upgrade never evicts a handle it has not had a chance to see.
- **Cascade-aware CSS order:** everything in print order, then parent theme, then `unysonplus-presets`, then the child theme LAST (so the theme keeps override authority). The combine pass runs at `wp_enqueue_scripts:99999` (after the theme's stylesheet orderer).
- **JS combining is conservative** — only local footer scripts with no async/defer and no inline/localized data are merged; core/CDN and per-request-data scripts are always left alone even if ticked. JS is always per-page.
- Cached bundles auto-purge on theme switch, plugin activate/deactivate, or any upgrade.

## What this extension can and cannot fix (2026-10-01)

A Lighthouse run against a converted site put three of its complaints here, and only two belonged here. The
split is worth stating, because reaching for an optimizer setting to paper over wrong markup wastes the
setting and leaves the markup wrong.

- **Unused CSS is a symptom; an enqueue is the cause.** A converted page shipped Font Awesome's 24 KB
  stylesheet with **zero** elements using it, because three shortcodes named `font-awesome` as a hard CSS
  *dependency*. `purge_css` would have stripped most of its rules and still left the five `@font-face`
  declarations and the font requests — and those faces declare `font-display: block`, which withholds text
  paint until they resolve. Purging a stylesheet that should never have been enqueued treats the wrong layer.
  The fix was in the shortcodes (enqueue FA only where a font icon actually renders); the purger is for CSS
  that is legitimately loaded and only partly used.
- **`preload_lcp_image` and the converter's `fetchpriority` are complementary, not alternatives.** The
  extension can preload the hero; it cannot undo an `<img loading="lazy">` on it. The Site Converter now marks
  a page's first image `fetchpriority: high` (which the media-image view renders as eager) — turn
  `preload_lcp_image` on as well and the two reinforce each other. Measured on a conversion before the fix:
  the above-the-fold hero carried `loading="lazy"` while its source *preloaded* the same image.
- **No setting here can supply a missing `width`/`height`.** Layout shift from an image with no stated box is
  a markup defect; the optimizer only rewrites delivery. (Fixed converter-side — see
  [site-converter.md](site-converter.md) → "A conversion's Lighthouse score is a converter measurement".)

**Reading a conversion's Lighthouse report**: always run the SOURCE too and compare. Its complaints sort into
three piles — ours, the source's (faithfully reproduced), and the host's — and only the first is worth acting
on here. On one real pair the contrast failures and the oversized-image waste were both *inherited*, with the
source wasting more than the conversion.
