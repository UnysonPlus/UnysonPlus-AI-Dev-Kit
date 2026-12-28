<!-- SPDX-License-Identifier: CC-BY-NC-SA-4.0 -->
# `light_sweep` — Light Sweep

A full-screen before-and-after hero. A tilted bar of light sweeps across the before picture on load (to `start` %), and scrolling through the tall box (`length` vh, sticky stage) carries it on to 110 %, leaving the after picture behind it (a soft CSS mask at the bar's tilt, worked out in the zoomed picture's box). Heading, lead and two theme-preset buttons over it; After / Before corner labels; optional readout. Needs Animation Engine 1.6.24+; waits for the AE preloader (`upw:preloader-done`, 1.6.43+, or `.upw-preloader.is-done` on older engines).

**A download** (Shortcodes Library, Animation Engine group; source `UnysonPlus-Library/shortcodes/light-sweep/`). On a site without it, install it first: `describe_element` says so.

## Build rules
- Put it first on the page in a **full-width** flexbox / section with **no padding**; it is the hero and holds the page's H1 (`heading_tag: h1`, the default).
- `after` and `before` must be the same view, size and framing (only the finish differs), at least 1920 px wide, WebP. The after one is the LCP (`fetchpriority=high`, eager): don't add another high-priority image above it.
- Set `focus` (and `focus_phone`) to keep the subject in view when the screen crops the pictures, e.g. `62% 60%` / `58% 55%`.
- Highlight one heading word with `<em>…</em>` (accent colour). Buttons use the site's button presets (`btn-primary`, `btn-outline-primary`, …), never colours of their own.
- When the theme's header overlays the hero, set `top` to its height so the labels clear it.
- No children: the words are the element's own fields.

## Atts
| key | type | default | value shape / choices | what it does |
|---|---|---|---|---|
| `after` | upload | — | `{ "attachment_id":"12", "url":"…" }` | Required. The result, shown behind the light. |
| `before` | upload | — | same | Required. The same view before. |
| `alt` | text | `''` | | Alt of the after picture; empty = Media Library alt. Before is decorative. |
| `focus` | text | `50% 50%` | `<x>% <y>%` | `object-position` of both pictures. |
| `focus_phone` | text | `''` | same | ≤ 860 px wide. Empty = `focus`. |
| `zoom` | switch | `yes` | `yes` / `no` | Pictures settle from 1.08 to 1 as the light crosses. |
| `overline` | text | `''` | | Small capitals above the heading (accent colour). |
| `heading` | textarea | `''` | HTML: `em` `strong` `br` `span` | `<em>` = accent colour. |
| `heading_tag` | select | `h1` | `h1` `h2` `p` | |
| `heading_size` | select | `large` | `large` `theme` | `large` = clamp(2.6rem, 1.2rem + 6.4vw, 6rem). |
| `lead` | textarea | `''` | | Words under the heading. |
| `button1_label` / `button2_label` | text | `Book now` / `''` | | Empty = no button. |
| `button1_link` / `button2_link` | text | `''` | URL or `#id` | |
| `button1_style` / `button2_style` | button-style-picker | first preset / first outline preset | `btn-<slug>` `btn-outline-<slug>` | Theme Settings → Buttons. |
| `button1_size` / `button2_size` | button-style-picker | `''` | `btn-<size slug>` | |
| `start` | slider | `30` | 0–90 % | Sweep on load to. 0 = only with scrolling. |
| `length` | slider | `250` | 100–500 vh | Height of the box (scroll hold). 100 = no hold (progress = the hero scrolling away). |
| `tilt` | slider | `9` | −30–30 deg | Bar rotation; the mask uses `90 + tilt` deg. |
| `width` | slider | `11` | 4–20 vw | Bar width, clamped 90–180 px. |
| `colour_1` | color | `#f06a1f` | | Leading fringe (right of the bar). |
| `colour_2` | color | `#5fd4e6` | | Trailing fringe (left). |
| `text_colour` | color | `#f4f6f8` | | |
| `accent` | color | `#5fd4e6` | | `<em>`, overline, After label. |
| `shade` | switch | `yes` | | Top/bottom darkening gradient. |
| `top` | slider | `0` | 0–200 px | Room for an overlaying header (labels start below it). |
| `labels` | switch | `yes` | | After (hides while p ≤ 14) / Before (hides while p ≥ 86). |
| `label_after` / `label_before` | text | `''` | | Empty = "After" / "Before". |
| `readout` | switch | `no` | | Bottom-right `NN%`, hidden ≤ 860 px and from screen readers. |
| `readout_words` | text | `''` | | Empty = "Revealed". |
| + the shared Advanced tab | | | | |

## Behaviour
- Progress `p = ease(intro)·start + s·(110 − start)`; `s` = scroll through the box. The bar fades out past 104 %; past 100 % the mask edge is carried off the far corner so the end shows the after picture whole.
- The sweep on load starts after the preloader ends and when the stage is ≥ 25 % in view (so lower down a page it waits).
- An inline script right after the markup adds `is-lsw-js`, so the first paint shows the before picture (no flash of the after one).
- Reduced motion (and the engine's "respect reduced motion" setting): `is-lsw-still`, one screen high, the after picture whole, no bar, no Before label, readout 100 %.
- No JavaScript, page builder, Live Editor: the after picture whole.
- Classes set by script: `is-lsw-js`, `is-lsw-live`, `is-lsw-zoom`, `is-lsw-still`, `is-off` (labels). CSS variables on the element: `--p`, `--k`, `--ma`, `--mb`, `--bo`.
