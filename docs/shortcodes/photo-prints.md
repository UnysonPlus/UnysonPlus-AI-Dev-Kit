<!-- SPDX-License-Identifier: CC-BY-NC-SA-4.0 -->
# `photo_prints` — Photo Prints

Photos as paper prints scattered over a table, names in two columns beside them (below on phones). Hover / focus lifts one and fades the rest; a click centres it and turns it over (note, two lines, link). Optional pinned opening: the first photo fills the screen and shrinks into its print while the others fly in. Needs Animation Engine 1.6.20+.

**A download** (Shortcodes Library, Animation Engine group; source `UnysonPlus-Library/shortcodes/photo-prints/`). On a site without it, install it first: `describe_element` says so. Sites that used it before Animation Engine 1.6.24 keep it.

## Build rules
- Give it a section of its own. With `opening: "yes"` it breaks out to the full window width (also inside a Flexbox that stacks on phones) and takes the section's top and bottom padding away; with `"no"` it stays inside its container, so put it in a full-width section.
- First print = the opening photo: wide (ratio about 1.33 to 1.5), about 2000 px, calm where the words go (`head_side`, `head_w`, `head_top`).
- The headline is the page's `h1` by default: no other `h1` on that page. Set `head_tag` to `h2` when there is one.
- Leave the places empty for up to twelve prints; set them only to match a given design. Wide and upright photos mixed look best.
- `pen` and `face` only name a font; the site must load it (Theme Settings, Custom Fonts, or the child theme).
- `active` must read on `page` (4.5:1).

## Atts
| key | type | default | value shape / choices | what it does |
|---|---|---|---|---|
| `prints` | addable-popup | `[]` | `[{ "photo":{"attachment_id":"12","url":"…"}, "alt":"", "name":"", "ratio":"", "note":"", "line1":"", "line2":"", "link":"", "link_text":"", "x":"", "y":"", "w":"", "r":"", "mx":"", "my":"", "mw":"", "mr":"" }]` | `ratio` = width / height, empty = the photo's. `x y` = centre of the print in % of the table, `w` = % of its width, `r` = degrees; `m…` = the same at 820 px and below. Each empty value is chosen by itself. |
| `title`, `title_tag`, `subtitle` | text / select / text | sample, `h2`, `''` | `h1` `h2` `h3` `p` | Above the prints. The subtitle is hidden on phones and below 860 px of height. |
| `title_top` | slider | `12.5` | 0–30 % | Room for an overlaid header. |
| `list` | switch | `yes` | `yes` `no` | `no` keeps the names for keyboard and screen readers. |
| `field` | text | `''` | CSS selector | The open print's name is written into that input or select (matching option), with `input` and `change` events. |
| `opening` | switch | `yes` | `yes` `no` | |
| `length` | slider | `2.3` | 1–5 screens | Scroll length of the opening. |
| `head`, `head_tag`, `text` | textarea / select / textarea | `''`, `h1`, `''` | `h1` `h2`; a new line in `head` = a new line above 820 px | Over the photo. |
| `buttons` | addable-popup | `[]` | `[{ "label":"", "link":"", "style":"btn-primary" }]` | |
| `head_side`, `head_w`, `head_top` | select / slider / slider | `right`, `64`, `13` | `left` `right`; % ; % | Place of the words above 820 px. |
| `page`, `ink`, `paper`, `paper_ink`, `active`, `head_ink` | color-preset | empty | `{ "predefined":"", "custom":"#hex" }` | Empty: theme background, theme text, white, same as `ink`, primary, white. |
| `pen`, `face` | text | `''` | font family name(s) | Handwriting; heading font for title, headline and names. |
| `radius` | slider | `0` | 0–24 px | Corners of the photo. |
| `height`, `height_phone` | slider | `100`, `100` | % of the screen | Only with `opening: "no"`. |

## Ready-to-use example
```json
{ "type":"simple", "shortcode":"photo_prints", "_items":[], "atts":{
  "head":"Twelve places. Ten people.\nOne week in the sun.", "text":"Small trips to warm towns by the water.",
  "title":"Pick a photo, any photo", "subtitle":"Turn one over for the dates and the price.",
  "page":{"predefined":"","custom":"#ffcb1f"}, "ink":{"predefined":"","custom":"#0b2a4a"}, "active":{"predefined":"","custom":"#b0240d"},
  "field":"[name=\"place\"]",
  "prints":[
    { "photo":{"attachment_id":"12","url":""}, "name":"The harbour", "note":"We ate figs off the wall and nobody minded.", "line1":"A week in May", "line2":"£940 each", "link":"/harbour/", "link_text":"See the week" },
    { "photo":{"attachment_id":"13","url":""}, "name":"The old town", "note":"Take the tram up. Walk down.", "line1":"A week in October", "line2":"£890 each", "link":"/old-town/", "link_text":"See the week" } ] } }
```

## Notes
- Places are CSS (container units); the script writes transforms only. Low, wide screens draw the prints in.
- Events: `upw:print-open` `{ index, name }`, `upw:print-close`. Reduced motion: opening screen, then the laid-out table. No JavaScript: a grid with the notes below. Live Editor: still, no pinned flight.
