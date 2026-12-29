<!-- SPDX-License-Identifier: CC-BY-NC-SA-4.0 -->
# `chart` — Chart

A line, area, bar (side by side or stacked) or donut chart typed in as a small table, drawn in when it comes into view (the line traces left to right, bars grow one group after another, the donut sweeps), with the values in a tip on hover / tap. SVG + positioned HTML, so sharp at any size and in the site's colours. Needs Animation Engine 1.6.24+.

**A download** (Shortcodes Library, Animation Engine group; source `UnysonPlus-Library/shortcodes/chart/`). On a site without it, install it first: `describe_element` says so. Public doc: `/animation-engine/chart`.

## Build rules
- `data`: one row a line, `label | n | n | n`; up to 3 series (named in `series`, comma-separated) and 24 rows. Decimals are kept as written; `4,200` is read as 4200; negatives become 0 (no negative axis). `donut` uses the first number of each row, one slice a row.
- Keep labels short (a month, a word): bar labels are cut with "…", and with more than 8 rows every second bar label hides on phones. Line / area labels are measured by the script (1.0.1+): it shows every 1st / 2nd / 3rd… label so none overlap (`is-fit` + `is-skip`). The screen-reader table sits in a clipped `.sc-chart__sr` wrapper (1.0.0 clipped the table itself, which grew to its contents and widened the page).
- The scale is 0 to the next round number above the highest value (stacked: the highest sum), in at most 5 steps (steps of 1, 2, 2.5, 5 × 10ⁿ). Don't fake a zoomed axis with it.
- The view renders the **finished** chart; the script resets it at once and draws it on view (30% visible). No JS, the page builder, the Live Editor and reduced motion show the finished chart.
- Screen readers get `alt` (or the title) as the caption of a visually hidden table of all values; the drawing is `aria-hidden`. Write `alt` as the takeaway, not a description of the shapes.
- One number counting up = `scroll_counter`; a percentage as dots = `dot_crowd`. Don't build those with a one-row chart.

## Atts
| key | type | default | value shape / choices | what it does |
|---|---|---|---|---|
| `type` | select | `line` | `line` `area` `bars` `stacked` `donut` | Kind of chart. |
| `series` | text | `Last year, This year` | ≤ 3 names, commas | Column names and the key. |
| `data` | textarea | six months, two series | `label \| n \| n` lines, ≤ 24 | The table. |
| `before` / `after` | text | `''` | e.g. `$` / `k` | Around every number (scale, tips, table). |
| `alt` | text | `''` | | Screen-reader summary; empty = the title. |
| `title` | text | `Sign-ups by month` | | Above the chart; empty = none. |
| `title_tag` | select | `h3` | `h2` `h3` `h4` `p` | |
| `note` | text | `''` | | Small line under the chart (a source). |
| `center_value` | text | `''` | empty = total, `-` = none | Donut: the number in the middle (shown when `hole` ≥ 40). |
| `center_words` | text | `in total` | | Donut: under that number. |
| `height` | slider | `300` | 160–600 px | Drawing height; a donut is this wide too (max 100%). |
| `color_1` / `color_2` / `color_3` | color | site accent / `#8da2bb` / `#e9a23b` | | Series colours. |
| `color_4` / `color_5` | color | `#8b7fd6` / `#d9798a` | | Donut only (1.0.1+): slices 4 and 5. Slices cycle the five colours, lighter each round. |
| `text` | color | `''` | | Labels, key, title, note; set = beats theme heading colours. |
| `smooth` | switch | `yes` | | Line/area: monotone curves (no overshoot). |
| `dots` | switch | `yes` | | Line/area: a dot on each point. |
| `grid` | switch | `yes` | | Line/bars: grid lines and the scale. |
| `legend` | switch | `yes` | | The key, when > 1 series (donut: > 1 slice). |
| `values` | switch | `no` | | `bars`: the value above each bar (hidden by itself when bars are < 26 px wide). |
| `radius` | slider | `4` | 0–16 px | Top corners of bars. |
| `hole` | slider | `62` | 0–85 % | Donut hole; 0 = pie. |
| `replay` | switch | `no` | | Draw again on each view. |

## Ready-to-use example
```json
{ "type": "simple", "shortcode": "chart", "atts": {
  "type": "stacked", "title": "Plans sold", "series": "Free, Pro, Team",
  "data": "Jan | 120 | 40 | 10\nFeb | 140 | 52 | 14\nMar | 160 | 66 | 21\nApr | 150 | 81 | 30",
  "alt": "Paid plans grew from 50 to 111 a month between January and April." } }
```

## Notes
- JS API: `el.upwChart` (`play()`, `reset()`, `show(i)`), `window.UPWChart.boot()` for charts added later.
- Classes set by the script (`is-js`, `is-play`, `is-tip`, `is-hot`, `is-tight`, `is-instant`) are protected from the Asset Optimizer.
