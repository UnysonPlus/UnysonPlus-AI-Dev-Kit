<!-- SPDX-License-Identifier: CC-BY-NC-SA-4.0 -->
# `sports_court` — Sports Court

A padel / tennis / pickleball / five-a-side court in CSS 3D, to scale, seen from above. The camera tilts into it, a ball is served, bounces, and lands at the end of the section's heading as its full stop (or on a chosen element, or back on the court). Needs Animation Engine 1.6.24+.

**A download** (Shortcodes Library, Animation Engine group; source `UnysonPlus-Library/shortcodes/sports-court/`). On a site without it, install it first: `describe_element` says so.

## Build rules
- Put it in the hero section next to an H1 (`place` `section`); it moves itself behind the content (`sc-court-host` on the section, content lifted to z1). Give the section a dark background and a min-height (~90vh).
- Leave text on the left: the wide end view sits right of centre (`w_across` 17). On phones the tall end view sits below the words (`t_down` 24).
- `start` `load` for a hero at the top of the page; `view` lower down.
- To bring words or buttons in after it, hook animations on the section classes `is-court-camera` (camera starts) and `is-court-landed` (ball landed).
- Reduced motion and the editors show the end view with the ball already placed. The end view is in the CSS (`.is-end`, `<noscript>`).

## Atts
| key | type | default | value shape / choices | what it does |
|---|---|---|---|---|
| `court` | select | `padel` | `padel` `tennis` `pickleball` `five` | |
| `place` | select | `section` | `section` `block` | Behind its section, or a block of `height`. |
| `height` | slider | `560` | 240–1200 px | Block only. |
| `walls` | switch | `yes` | `yes` `no` | Padel glass/mesh, five-a-side boards + goals. |
| `word` | text | `''` | | Faint word down the middle of the floor. |
| `fill` | slider | `84` | 40–100 % | Size in the top view (by the whole footprint, surround included). |
| `surface` `surround` `lines` `glass` `ball` | color (compact) | empty | `{ "predefined":"", "custom":"#hex" }` | Empty = the court's own colours. |
| `start` | select | `view` | `view` `load` | |
| `speed` | slider | `100` | 40–250 % | |
| `w_tilt` `w_turn` `w_size` `w_across` `w_down` | slider | 60 / 68 / 60 / 17 / 10 | deg / deg / % / % of width / % of height | Wide-stage end view (top view = turn 90). |
| `t_tilt` `t_turn` `t_size` `t_across` `t_down` | slider | 60 / -6 / 80 / 0 / 24 | same | Tall-stage end view (top view = turn 0). |
| `ball_on` | switch | `yes` | | |
| `land` | select | `heading` | `heading` `target` `court` | `heading` = a `span.sc-court__dot` added to the section's first h1 (else h2/h3). |
| `target` | text | `''` | CSS selector | For `land` `target`; the ball takes the target's size. |
| `trail` | switch | `yes` | | |
| `serve` `bounce` `leave` | text | empty | `"x, y, z"` metres (x from the left side line, y from the far end) | Empty = the court's default path. |

## Classes set by the script
`sc-court-host` and `is-court-camera` / `is-court-landed` on the section; `sc-court-ballmark` (+ `--plain` for five-a-side) on the landing target, with `--court-ball` inline.

## Notes
- Also takes the shared **Advanced** tab (`css_class`, `css_id`, `css_style`, position…) on its own outer tag (since 1.0.1).
