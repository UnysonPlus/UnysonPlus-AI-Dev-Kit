<!-- SPDX-License-Identifier: CC-BY-NC-SA-4.0 -->
# `hanging_badge` + `hanging_passes` — Hanging Badge, Passes on a Strap

`hanging_badge`: a two-sided pass on a printed strap; drops in, swings on scroll, can be pulled and thrown, turns over (tap, button, throw, optionally by scroll). `hanging_passes`: a printed strap across the page with small cards clipped to it, each a pendulum. Needs Animation Engine 1.6.17+.

**A download** (Shortcodes Library, Animation Engine group; source `UnysonPlus-Library/shortcodes/hanging-badge/`). On a site without it, install it first: `describe_element` says so. Sites that used it before Animation Engine 1.6.24 keep it.

## Build rules
- Badge: one per page, in the empty half of the opening. Leave `height` at `0` so it fills its box; the box must be full width (in a column-direction flexbox, `align-self: start` shrinks it to nothing).
- Badge beside scrolling text: column `position: sticky; top: 0; height: 100svh; display: flex; flex-direction: column`, two 100svh screens of text beside it, `scroll_turn: "yes"`.
- Passes: full-width `flexbox`, no side padding, or the strap ends at the padding.
- Set `hole_color` to the section's background colour. Give each card an `ink` that reads on its `color` (4.5:1).
- Names short. The heading font (`--h2-font-family`) is used for names and titles.

## `hanging_badge` atts
| key | type | default | value shape / choices | what it does |
|---|---|---|---|---|
| `photo`, `photo_bg_image`, `front_image`, `back_image` | upload | empty | `{ "attachment_id":"12", "url":"…" }` | Portrait (cut-out); tiling pictures behind it and on the two sides. |
| `photo_bg`, `front_color`, `front_ink`, `back_color`, `back_ink`, `strap_color`, `strap_ink`, `hole_color` | color-preset | empty | `{ "predefined":"", "custom":"#hex" }` | Empty: primary (photo, strap), white cards, near-black text, white strap text, dark slot. |
| `front_blend`, `back_blend` | select | `overlay` | `normal` `overlay` `multiply` | How the surface picture sits on the colour. |
| `name`, `left`, `right` | text / textarea | sample | text; a new line is kept in `left` / `right` | Front. |
| `back_name`, `back_line` | text | `''` / sample | text | Back. Empty `back_name` = `name`. |
| `rows` | addable-popup | `[]` | `[{ "label":"Write", "value":"hello@…" }]` | Details on the back, up to four. |
| `strap_text` | text | `ALL AREAS` | text; `•` between parts | Repeated along the strap. |
| `width` / `width_tablet` / `width_phone` | slider | `350` / `300` / `236` | px | ≥1200 / 768–1199 / ≤767; shrinks to fit the box. Card ratio 1 : 1.45. |
| `name_size` | slider | `0` | 0–60, % of the card's width | 0 = as large as fits; always capped to fit. |
| `place` | slider | `50` | 10–90 % | Horizontal place, not on phones. |
| `height` / `height_phone` | slider | `0` | px | 0 = fills its box, at least the card + 200 px (never over one screen). |
| `turn_label` / `back_label` | text | sample | text | The button's two labels. |
| `button_pos` | select | `center` | `left` `center` `right` | Phones: always centre. |
| `button_pos_tablet` | select | `''` | `''` `left` `center` `right` | 768 to 1199 px. Empty = same as `button_pos`. |
| `scroll_turn` | switch | `no` | `yes` `no` | Turns over by itself. |
| `scroll_at` / `scroll_min` | slider | `50` / `861` | % of a screen / px | When, and from which window width. Counted from the top of the sticky column's parent, else from where the badge enters the screen. |

## `hanging_passes` atts
| key | type | default | value shape / choices | what it does |
|---|---|---|---|---|
| `items` | addable-popup | 3 samples | `[{ "title", "text", "small", "color", "ink" }]` (colours as above) | The cards. |
| `heading` | select | `h3` | `h2` `h3` `h4` `p` | Title tag. |
| `strap_text`, `strap_color`, `strap_ink`, `hole_color` | | | as above | |
| `texture` / `texture_blend` | upload / select | empty / `overlay` | as above | Surface of every card. |
| `cols` / `cols_tablet` / `cols_phone` | slider | `6` / `3` / `2` | count | Passes on one strap; the rest go to a strap below. |
| `card_width` / `card_height` / `card_width_phone` / `card_height_phone` | slider | `184` / `250` / `156` / `220` | px | Height is a minimum. |

## Ready-to-use example
```json
{ "type":"flexbox", "atts":{ "html_tag":"section", "full_width":"yes", "display":"block" }, "_items":[
  { "type":"simple", "shortcode":"hanging_passes", "_items":[], "atts":{
    "strap_text":"TALKS • 2026", "strap_color":{"predefined":"","custom":"#8c1035"},
    "items":[
      { "title":"Design Week", "text":"What a form should never ask", "small":"Leeds", "color":{"predefined":"","custom":"#8c1035"}, "ink":{"predefined":"","custom":"#ffffff"} },
      { "title":"Front Desk", "text":"Sit with the people who answer the phone", "small":"Porto" } ] } } ] }
```

## Notes
- Reduced motion: hangs still, turns at once. Live Editor: still, front showing. No JavaScript: both sides next to each other; plain rows of cards.
- The hidden side is `inert`. Shared runtime `hanging-badge.js`; the full-width block around the badge gets `overflow-x: clip`.
