<!-- SPDX-License-Identifier: CC-BY-NC-SA-4.0 -->
# `brush_stroke` — Brush Stroke

A brush travels along a path and leaves bristle ink behind it: a circle round the words, an underline, a signature flourish or a shape of your own. The ink presses and lifts, and can run dry in streaks. Painted once on arrival or with the scroll. Needs Animation Engine 1.6.24+.

**A download** (Shortcodes Library, Animation Engine group; source `UnysonPlus-Library/shortcodes/brush-stroke/`). On a site without it, install it first: `describe_element` says so.

## Build rules
- The words are real text (`tag` H1–H4 or p) and take the theme's font for that tag. Don't also put the same heading in a `special_heading`.
- Circle suits a short heading (1–4 words); underline a long one; signature a closing line or a name.
- Ink colour empty = the text colour around it (fine on dark sections). Set a theme colour for an accent.
- Own shape: `path` `own` + `shape` (SVG markup). Only the first `<path>`/`<line>`/`<polyline>`/`<circle>`/`<ellipse>` is followed, from its start. With words it is stretched round them.

## Atts
| key | type | default | value shape / choices | what it does |
|---|---|---|---|---|
| `words` | text | `Made by hand` | | Empty = the stroke on its own (`width` sets its size). |
| `tag` | select | `h2` | `h1` `h2` `h3` `h4` `p` | |
| `align` | select | `center` | `left` `center` `right` | |
| `path` | select | `circle` | `circle` `underline` `signature` `own` | |
| `shape` | vector-svg | `''` | SVG markup | Used by `own`; sanitised on save. |
| `width` | slider | `420` | 120–1200 px | Size with no words. |
| `ink` | color (compact) | empty | `{ "predefined":"theme-primary", "custom":"" }` or `{ "predefined":"", "custom":"#c0392b" }` | Empty = the text colour. |
| `thickness` | slider | `18` | 2–80 px | Where it presses hardest; ×0.6 for the signature, smaller below 900 px. |
| `dryness` | slider | `35` | 0–100 | 0 wet; higher = streaks, more towards the end. |
| `brush` | switch | `yes` | `yes` `no` | Show the brush. |
| `brush_image` | upload | — | `{ "attachment_id":"12", "url":"…" }` | Empty = the built-in ink brush. See-through PNG/WebP/SVG. |
| `tip_x`, `tip_y` | slider | `12`, `96` | 0–100 % | The tip in your picture (not used by the built-in brush). |
| `brush_size` | slider | `150` | 40–400 px | Brush height. |
| `trigger` | select | `arrival` | `arrival` `scroll` | `scroll` = grows as the element rises through the screen; reverses. |
| `duration` | slider | `1.6` | 0.4–6 s | Arrival only. |
| `delay` | slider | `0.2` | 0–3 s | |

## Ready-to-use example
```json
{ "type":"simple", "shortcode":"brush_stroke", "_items":[], "atts":{
  "words":"Slow food, every day", "tag":"h2", "align":"center", "path":"underline",
  "ink":{"predefined":"","custom":"#c0392b"}, "thickness":18, "dryness":60, "trigger":"arrival" } }
```

## Notes
- Also takes the shared **Advanced** tab (`css_class`, `css_id`, `css_style`, position…) on its own outer tag (since its 1.0.1 / first release).
- Reduced motion: the finished stroke at once, no brush. No JavaScript: the words without ink. Live Editor: painted at load.
- The ink is a canvas behind the words (never over them), fitted to the words' text box, and redrawn when fonts load or the size changes.
- Its own bristle renderer, not the Painted module's paint engine (much lighter, ~11 KB minified).
