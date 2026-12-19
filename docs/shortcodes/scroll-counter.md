<!-- SPDX-License-Identifier: CC-BY-NC-SA-4.0 -->
# `scroll_counter` — Scroll Counter

A number or a clock that counts as the visitor scrolls, in step with an Image Sequence, a Scrollytelling Stage, its section or the page: "12 of 57 facets" while a stone is cut, the time of day while a story moves through a day. Needs Animation Engine 1.6.20+. Leaf node: `{ type:'simple', shortcode:'scroll_counter', _items:[], atts:{…} }` plus the shared Advanced tab (`css_id`, `css_class`, `custom_css`, `element_position`).

**A download** (Shortcodes Library, Animation Engine group; source `UnysonPlus-Library/shortcodes/scroll-counter/`). On a site without it, install it first: `describe_element` says so. Sites that used it before Animation Engine 1.6.24 keep it.

## Build rules
- Put it in the same section as what it follows. `sequence` uses the nearest Image Sequence that shares an ancestor with it (normally the one in its section) and counts with the picture actually shown, smoothing included; `story` needs it inside a Scrollytelling Stage (put it in a scene that stays on screen).
- Placing it over the pictures is the page's job (Custom CSS: `position: absolute` / `sticky` in the section). It sits where it is placed; nothing moves it.
- Points are % of the progress, so they still fit a phone set with fewer pictures.
- Keep `hidden: "yes"` when the text around it says the same thing; a changing number read aloud is noise.

## atts
| key | type | default | value | what it does |
|---|---|---|---|---|
| `follow` | select | `'section'` | `sequence` `story` `section` `page` | What moves it from 0 to 100%. `section`: its section passing through the screen (enters at the bottom → leaves at the top). |
| `format` | select | `'number'` | `number` `time` | `time`: values written `05:50`, shown as 24-hour `HH:MM`. |
| `points` | addable-popup | `[{at:0,value:"0"},{at:100,value:"100"}]` | `[{ at: 0–100, value: "57" \| "05:50" }]` | What it shows at each point. Unreadable values are skipped. Numbers keep as many decimals as written (up to 3). |
| `between` | select | `'count'` | `count` `step` | `count`: counts evenly from one point to the next, reaching each value exactly at its point. `step`: keeps the earlier value until the next point. |
| `prefix`, `suffix` | text | `''` | | Shown before / after the number (`.sc-count__pre`, `.sc-count__suf`). |
| `show_from`, `show_to` | slider | `0`, `100` | 0–100 (%) | Fades in over the 4% before `show_from`, out over the 4% after `show_to`. 0 and 100 = always shown. With a fade it is hidden without JavaScript. |
| `hidden` | switch | `'yes'` | `yes` `no` | `aria-hidden` on the element. |
| `tag` | select | `'div'` | `div` `p` `h2` `h3` | |
| `size`, `size_phone` | slider | `0`, `0` | px | The number's size at 1440 px wide (scales with the window, never below 36% of it) / on phones at 390 px (scales down below that). 0 = inherit. Prefix and suffix keep the text size. |
| `even_digits` | switch | `'yes'` | `yes` `no` | Tabular figures plus a box per digit as wide as the font's widest digit (measured once the font has loaded; `--count-dw` on `.sc-count`), so it does not shake and keeps the font's own spacing. |
| `color` | color-preset | `''` | compact color object | |

## Output
`.sc-count` (`--count-progress` 0–1 on it, `opacity` set when it fades) > `.sc-count__pre`, `.sc-count__num` (one `.sc-count__d` / `.sc-count__c` span per character once the script runs), `.sc-count__suf`. The first value is in the page as written, so a crawler or a visitor without JavaScript reads it.

## Example (a facet counter over a pinned Image Sequence)
```json
{ "follow": "sequence", "format": "number", "between": "count",
  "points": [ {"at":0,"value":"0"}, {"at":19,"value":"0"}, {"at":20,"value":"1"}, {"at":29,"value":"9"}, {"at":62,"value":"57"}, {"at":100,"value":"57"} ],
  "suffix": "of 57 facets", "show_from": 10, "show_to": 66, "size": 250, "size_phone": 86, "hidden": "yes" }
```
A clock for a Scrollytelling Stage: `{ "follow": "story", "format": "time", "points": [ {"at":0,"value":"05:50"}, {"at":100,"value":"22:40"} ] }`.
