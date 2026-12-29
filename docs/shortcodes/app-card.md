<!-- SPDX-License-Identifier: CC-BY-NC-SA-4.0 -->
# `app_card` — App Card

A feature card for app / SaaS pages whose picture is a small working piece of the product, played once when the card comes into view: an **A/B test** (bars grow, the result counts up), **settings** (a switch flips on, a note appears), a **week grid** (busy / quiet slots, one slot lights up) or an **activity log** (dated lines arrive at the bottom, the oldest leave). Built from text and shapes (no images). Put 3–4 in a row for a feature grid. Needs Animation Engine 1.6.24+.

**A download** (Shortcodes Library, Animation Engine group; source `UnysonPlus-Library/shortcodes/app-card/`). On a site without it, install it first: `describe_element` says so. Public doc: `/animation-engine/app-card`.

## Build rules
- `picture` picks one of `ab` `switch` `grid` `log`; only that picture's group is used. Keep rows and log lines short (one line each; longer text is cut with "…").
- The view renders each picture's **finished** state (full bars, switch on, slot lit, the first `log_show` lines). The script resets it to the start and plays it on view (35% visible). So no JS, the page builder, the Live Editor and reduced motion all show the finished state. The card never changes size while playing.
- `replay: yes` resets when it leaves the screen and plays again on return. The log loops while on screen (pauses off screen) and stops when it has no more lines than `log_show`.
- `alt` filled = the picture is `role="img"` with that label; empty = `aria-hidden`. Title and text always read.
- The card fills its column (`height: 100%`); give cards in a row the same `pic_h`.
- Pinned story ("life of a release") = `scrollytelling`; a closing line whose words fill on scroll = Scroll Text Highlight (`fill` / `sweep`). Don't build those with App Cards.

## Atts
| key | type | default | value shape / choices | what it does |
|---|---|---|---|---|
| `picture` | select | `ab` | `ab` `switch` `grid` `log` | Which picture. |
| `title` | text | `Test before you ship` | | Heading. |
| `title_tag` | select | `h3` | `h2` `h3` `h4` `p` | |
| `text` | textarea | (a sentence) | | Under the title; empty = none. |
| `order` | select | `top` | `top` `bottom` | Picture above / below the words. |
| `alt` | text | `''` | | Screen-reader description of the picture. |
| `replay` | switch | `no` | | Play again on each view. |
| `ab_values` | textarea | `34, 40, 30, 52, 38, 61, 44, 58, 41, 70, 46, 76` | % heights in A,B pairs, ≤ 24 | A grey, B accent. |
| `ab_a` / `ab_b` | text | `A · current` / `B · new` | | Key. |
| `ab_number` | text | `12.4` | number (keeps its decimals) | Counts up from 0; empty = none. |
| `ab_before` / `ab_after` | text | `+` / `%` | | Around the number. |
| `ab_words` | text | `sign-ups, B over A` | | Under the number. |
| `sw_rows` | textarea | 3 rows | `words \| on\|off\|flip` a line, ≤ 6 | `flip` = turns on as it plays. |
| `sw_note` | text | `Approved by Maya · 2 min ago` | | Appears once flipped; empty = none. |
| `grid_rows` | text | `Mon, Tue, Wed, Thu, Fri` | 2–7, commas | Row names. |
| `grid_cols` | slider | `12` | 4–24 | Slots a row. |
| `grid_busy` | text | `4-9` | `from-to` | Busy middle of each row (loose pattern). |
| `grid_quiet` | text | `5:8-12` | `row:from-to`, commas | Dashed slots. |
| `grid_go` | text | `2:2` | `row:slot` | Lights up in the accent. |
| `grid_keys` | text | `busy, quiet hours, goes out` | 3 words, commas | Key; empty = none. |
| `log_lines` | textarea | 6 lines | `time \| words` a line | In order, loops. |
| `log_show` | slider | `4` | 2–8 | Lines on screen; newest outlined. |
| `log_every` | slider | `1.8` | 0.6–6 s | Between lines. |
| `look` | select | `light` | `light` `dark` `plain` | Card style (`plain` = no card). |
| `pic_h` | slider | `170` | 110–320 px | Picture panel min height; the `switch` picture is exactly this tall (1.0.1+: `.sc-apc__pic:has(> .sc-apc__sw)` fixed height, rows `flex: 1 1 38px`, 22–38 px). `grid` needs ~150 px, `log` ~180 px. The A/B number is `clamp(18px, 11.5cqi, 34px)` of the panel (`container-type: inline-size`). |
| `radius` | slider | `16` | 0–32 px | Card corners (panel 6 px less). |
| `accent` | color | `''` | | Empty = `--color-primary`. |
| `card_bg` / `card_text` | color | `''` | | Override the look's colours. |

Atts may be sent flat (`ab_values`) or inside their group (`ab_group: { ab_values }`); both are read.

## Example
```json
{ "type": "simple", "shortcode": "app_card", "atts": {
  "picture": "switch", "title": "Approvals that fit your team",
  "text": "Ask for a sign-off before anything reaches production.",
  "sw_rows": "Require approval for production | flip\nTell the team in chat | on\nAllow releases at weekends | off",
  "sw_note": "Approved by Maya · 2 min ago", "alt": "The approval switch turns on." } }
```
