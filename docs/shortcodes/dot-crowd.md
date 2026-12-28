<!-- SPDX-License-Identifier: CC-BY-NC-SA-4.0 -->
# `dot_crowd` — Dot Crowd

A canvas field of dots, one per person, that light up to a percentage (ranked by a seeded order with optional clustering, so the first people light in small groups; lit dots glow). Stages can be alarms (lit dots, state chip and lit step chips turn the alarm colour). An optional dark frame carries a label chip, a state chip, the counting percentage with words after it, and step chips. For rollouts (1% → 10% → 50% → everyone), goals filling, seats sold. Needs Animation Engine 1.6.24+.

**A download** (Shortcodes Library, Animation Engine group; source `UnysonPlus-Library/shortcodes/dot-crowd/`). On a site without it, install it first: `describe_element` says so. Public doc: `/animation-engine/dot-crowd`.

## Build rules
- `mode`: `loop` (through `stages`, paused off screen and in a hidden tab), `view` (ramp 0 → `target` once in `ramp` s), `scroll` (0 → `target` as it crosses the screen, or with `follow: band` across the nearest ancestor taller than 1.5× the viewport: use that inside a pinned scroll story), `manual` (shows `target`, waits for a script).
- `stages`: one per line `percent[!], seconds, words` (up to 12). `!` = alarm stage. Step chips = the distinct non-zero percents, lowest first.
- Drive it from outside: `el.upwDotCrowd.set(pct, alarm, words)` on the `.sc-dcr` element, or `el.dispatchEvent(new CustomEvent('upw:dotcrowd', { detail: { pct, alarm, state } }))`. Use `mode: manual` so it does not also loop.
- Less motion: shows `still` (manual: `target`) at once. No JS and the page builder: the same still frame as a CSS dot pattern, with the chips and number as plain text.
- Full width of its column; `height` (frame included) and `height_phone` (≤ 760 px). Smaller `gap` = a bigger crowd.
- `alt` empty = the dots are `aria-hidden`; with text the field is `role="img"` with that label.
- Colours empty = text-colour tint (dots), `--color-primary` (lit), red (alarm), see-through (bg); frame dark by default.

## Atts
| key | type | default | value shape / choices | what it does |
|---|---|---|---|---|
| `mode` | select | `loop` | `loop` `view` `scroll` `manual` | How it moves. |
| `stages` | textarea | 5 stages (1, 10, 50, 100, 0) | `pct[!], seconds, words` per line | Loop stages + step chips. |
| `target` | slider | `100` | 0–100 | For view / scroll / manual. |
| `ramp` | slider | `2.2` | 0.4–8 s | For view. |
| `follow` | select | `self` | `self` `band` | What scroll follows. |
| `still` | slider | `10` | 0–100 | Reduced-motion / no-JS / editor percent. |
| `cluster` | slider | `40` | 0–100 | 0 = random order. |
| `seed` | slider | `7` | 1–99 | Order pattern. |
| `alt` | text | `''` | | Screen-reader description. |
| `height` | slider | `320` | 100–900 px | |
| `height_phone` | slider | `260` | 100–900 px | |
| `gap` | slider | `13` | 6–40 px | Dot spacing. |
| `size` | slider | `40` | 10–90 % of gap | Dot size. |
| `glow` | slider | `60` | 0–100 | Halo. |
| `dim` `lit` `alarm` `bg` | color | `''` | | Colours. |
| `frame` | switch | `no` | | The panel. |
| `label` | text | `''` | | Top-left chip. |
| `show_state` `show_pct` `show_steps` | switch | `yes` | | Frame parts. |
| `pct_words` | text | `''` | | After the number, e.g. "of users". |
| `frame_bg` `frame_text` `frame_line` | color | `''` | | Frame look. |
| `radius` | slider | `14` | 0–40 | Corner rounding. |
