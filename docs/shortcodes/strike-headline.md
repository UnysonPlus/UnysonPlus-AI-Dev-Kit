<!-- SPDX-License-Identifier: CC-BY-NC-SA-4.0 -->
# `strike_headline` — Strike to Headline

A dense passage fills a pinned screen; on scroll a pen line strikes it out word by word, the struck words fade, and the kept words move together and grow into a real heading. Driven by scroll position, so scrolling back undoes it. For highlighting words of a passage that stays, use the Scroll Text Highlight module; for phrases that fly in and out, `text_scroll_choreography`. Needs Animation Engine 1.6.14+.

**A download** (Shortcodes Library, Animation Engine group; source `UnysonPlus-Library/shortcodes/strike-headline/`). On a site without it, install it first: `describe_element` says so. Sites that used it before Animation Engine 1.6.24 keep it.

## Content rules
- Mark the kept words in the passage: `[[Before]]`. In reading order they ARE the heading. Keep their punctuation inside the brackets (`[[sign,]]`), and capitalise the first. 3–7 kept words, spread through the passage; 60–120 words in all.
- `lines` / `lines_phone`: the heading typed with a newline at each break. Only the number of words per line is used. On phones break into 3–4 short lines. Without them the heading wraps by itself.
- Parent: a full-width `flexbox` with no top/bottom padding and no `overflow: hidden` (it would stop the pinning). Side padding belongs to the parent.

## atts
| key | type | default | value shape / choices | what it does |
|---|---|---|---|---|
| `passage` | textarea | sample | text with `[[kept]]` words | Newlines become line breaks. Other markup is removed. |
| `heading` | select | `h2` | `h1` `h2` `h3` | Tag of the heading. |
| `lines` / `lines_phone` | textarea | `''` | text with newlines | Line breaks (phones ≤ 767px; empty = same as `lines`). |
| `text` | textarea | `''` | text / basic HTML | Stays at the bottom of the screen. |
| `btn_text` / `btn_link` / `btn_style` | text / text / select | — / — / first preset | `btn-primary` … | Its button. |
| `passage_size` | slider | `0` | 0–80 px | 0 = as large as fits (max 64). Always shrunk to fit. |
| `heading_size` / `heading_tablet` / `heading_phone` | slider | `0` | px | 0 = as large as fits (max 30% of the free height). ≥1200 / 768–1199 / ≤767. |
| `top_space` | slider | `32` | 0–200 px | Room for an overlaid header. |
| `passage_color` `struck_color` `pen_color` `heading_color` `marker_color` | color-preset | empty | `{ "predefined":"", "custom":"#hex" }` | Empty follows the text colour; struck = 45% of it; marker = yellow. |
| `pen_width` | slider | `9` | 3–25 % of the letter size | |
| `marker` / `swipe` | switch | `yes` | `yes` `no` | Highlighter behind the kept words / drawn in when first seen. |
| `length` | slider | `3` | 2–8 screens | Total height; pinned for `length - 1` screens of scroll. |

## Ready-to-use example
```json
{ "type":"simple", "shortcode":"strike_headline", "_items":[], "atts":{
  "passage":"14.3 The definitions in Schedule 1 shall apply hereto. [[Before]] the expiry of the Consideration Period, and notwithstanding any provision to the contrary, [[you]] shall be deemed to have had sufficient opportunity to review, and shall thereupon [[sign,]] seal and deliver the Instrument, and shall not thereafter [[ask]] or otherwise seek any explanation whatsoever from [[us.]] This clause shall survive termination hereof.",
  "heading":"h1", "lines":"Before you\nsign, ask us.", "lines_phone":"Before\nyou\nsign,\nask us.",
  "text":"We read the small print and tell you what it means.", "btn_text":"Send us your document", "btn_link":"#ask" } }
```

## Notes
- Reduced motion, no JavaScript, the Live Editor and the builder preview show the finished heading, unpinned.
- Sizes are fitted again after the fonts load and on resize (not when a phone's address bar slides away).
- Classes to style: `.sc-strike__passage`, `__heading`, `__word`, `__mark::before`, `__more`, `__text`. Variables: `--st-text`, `--st-struck`, `--st-pen`, `--st-head`, `--st-mark`.
- Public docs: https://docs.unysonplus.com/animation-engine/strike-headline
