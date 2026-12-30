# Quote Estimator (`quote_estimator`)

## What it is
A price guide for a service business. The visitor picks a service (cards, a radio group), a size (range slider: bedrooms, m², hours) and extras (tick boxes). The estimate is a range that counts up to each new figure, with a breakdown, and a button carries the choices and the estimate into the site's own quote form through a `?<field>=` link that Unyson+ Forms pre-fills. Needs Animation Engine 1.6.24+.

**A download** (Shortcodes Library, Animation Engine group; source `UnysonPlus-Library/shortcodes/quote-estimator/`). On a site without it, install it first: `describe_element` says so. Public doc: `/animation-engine/quote-estimator`.

## The sum (PHP `views/view.php` and `static/js/quote-estimator.js` must match)
For the picked service, once with "from" and once with "to" prices: `base + (unit price × size, when the service has a unit) + Σ ticked extras (× size when per_unit)`. Both totals round to the nearest `round` and are floored at `minimum`; `hi = max(lo, hi)`; equal totals show one price. An empty "to" = "from". The card's "From" price is `max(minimum, base_from + unit_from × size_min)`. Breakdown lines keep exact (unrounded) prices.

## Notes / gotchas
- The server renders the starting state (first service, its `size_start`, extras with `ticked` that apply to it): real figures, the button link already filled, no layout shift when JS loads.
- `only` on an extra = service NAMES, comma-separated, matched case-insensitively. Extras that don't apply to the picked service get `[hidden]` and are unticked. Questions renumber (no size question when the service's `unit_one` is empty; no extras question when none apply).
- Each service remembers its own slider value while the visitor switches.
- The button: when `btn_field` is set and `btn_link` doesn't start with `#`, the link gets `?{btn_field}=` + "Service, N units, Extra, Extra. Your estimate: $lo – $hi". Forms pre-fill (`FW_Forms_Prefill`) matches the field's builder name, so tell the user to use the name of a textarea in their quote form (e.g. `message`).
- Count-up: 420 ms ease-out per change; from 0 on arrival only when the estimator starts below the fold (so a real price never visibly turns into 0). `aria-live` gets the final figure 600 ms after the last change.
- Narrow container (< 720 px, any layout): a sticky "peek" bar (`.sc-qe__peek`, a zero-height sticky anchor with `.sc-qe__peek-bar` hanging above it) keeps the estimate at the bottom of the screen while the questions scroll; `is-near` (IntersectionObserver on `.sc-qe__panel`) hides it when the real estimate is visible.
- Classes set by JS (protected for the Asset Optimizer): `is-js`, `is-in` (arrived), `is-tick` (figure pulse), `is-near`.
- Text colours use doubled selectors (`.sc-qe.sc-qe p`…) so theme paragraph/label colours don't reach in. The button is a theme preset (`btn_class`).
- Reduced motion (AE setting respected): no count, no card rise.
- Not a checkout: nothing is stored or paid. For priced products bought on the site, use the Shop / Product Builder.

## Options
| id | type | default | choices | notes |
| --- | --- | --- | --- | --- |
| `heading` | text | `Get an instant estimate` | | Empty = none. |
| `title_tag` | select | `h2` | `h2` `h3` `h4` `div` | |
| `intro` | text | (a line) | | Empty = none. |
| `services` | addable-popup | 3 cleaning services | | Items: `name`, `text`, `base_from`, `base_to`, `unit_one`, `unit_many`, `size_min`, `size_max`, `size_step`, `size_start`, `unit_from`, `unit_to` (all numbers as short text). Empty `unit_one` = no size. First = picked at start. |
| `extras` | addable-popup | 4 extras | | Items: `name`, `from`, `to`, `per_unit` (yes/no), `only` (service names, commas), `ticked` (yes/no). |
| `step1` `step2` `step3` | text | the three questions | | |
| `currency` | short-text | `$` | | |
| `cur_after` | switch | `no` | | `120 €`. |
| `round` | select | `5` | `1` `5` `10` `25` `50` `100` | Nearest step, both ends. |
| `minimum` | short-text | | | Minimum charge; empty/0 = none. |
| `est_label` | text | `Your estimate` | | |
| `breakdown` | switch | `yes` | | Lines under the estimate. |
| `note` | textarea | (guide-price line) | | |
| `btn_label` | text | `Get my exact quote` | | Empty = no button. |
| `btn_link` | text | | | Quote / contact page. |
| `btn_field` | short-text | `message` | | Form field name to pre-fill; empty = plain link. |
| `btn_class` | text | `btn-primary` | | Button preset class. |
| `layout` | select | `side` | `side` `stacked` | Side: sticky estimate panel beside the questions from 720 px. |
| `width` | slider | `1040` | 360–1400 | Max width, px. |
| `count` | switch | `yes` | | Figures count up. |
| `arrive` | switch | `yes` | | Service cards rise in. |
| `accent` | color-picker | | | Empty = theme primary. |
| `card_bg` | color-picker | `#ffffff` | | |
| `panel` | color-picker | | | Empty = accent tint. |
| `text` | color-picker | | | Empty = dark grey. |
