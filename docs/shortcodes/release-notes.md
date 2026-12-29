# Release Notes Feed (`release_notes`)

## What it is
A short list of recent releases (version, date, tag New / Improved / Fixed / Security, title, text, optional link), newest first. When it comes into view the newest slides in at the top: the older entries start translated up into its place and slide down while it fades in; the newest gets a pulsing dot. Styles: timeline, cards, compact. Needs Animation Engine 1.6.24+.

**A download** (Shortcodes Library, Animation Engine group; source `UnysonPlus-Library/shortcodes/release-notes/`). On a site without it, install it first: `describe_element` says so. Public doc: `/animation-engine/release-notes`.

## Notes / gotchas
- Markup is complete without JS: `div.sc-rnf.sc-rnf--{style}` > optional `p.sc-rnf__heading`, `ol.sc-rnf__list > li.sc-rnf__entry[--first] > div.sc-rnf__clip > a|div.sc-rnf__card` (`.sc-rnf__meta` with `.sc-rnf__tag--{tag}`, `.sc-rnf__ver`, `.sc-rnf__date`; `.sc-rnf__title`; `.sc-rnf__text`, omitted in compact), optional `a.sc-rnf__all`.
- Only the first `count` entries are rendered. Version and date are free text (no date parsing).
- The arrival uses transforms only (JS sets `--rnf-shift` = second entry's offsetTop − first's), so there is no layout shift. Classes: `is-js` (armed), `is-in` (played). Runs once (IntersectionObserver, threshold .5). Needs `slide: yes` and 2+ entries.
- Reduced motion (AE setting respected) or no IntersectionObserver → no `is-js`, list shown at rest; pulse off.
- Card links: whole card is the link; hover shows " →" after the title.

## Options
| id | type | default | choices | notes |
| --- | --- | --- | --- | --- |
| `heading` | text | `What’s new` | | Empty = none. |
| `entries` | addable-popup | 5 sample releases | | Items: `version`, `date`, `tag` (`new` `improved` `fixed` `security` `none`), `title`, `text` (textarea), `url`, `new_tab`. Newest first. |
| `count` | slider | `4` | 2–10 | Releases shown. |
| `all_label` | text | `All releases` | | Link under the list; empty = none. |
| `all_url` | text | | | Its address. |
| `style` | select | `timeline` | `timeline` `cards` `compact` | |
| `width` | slider | `560` | 280–900 | Max width, px. |
| `slide` | switch | `yes` | | Newest slides in. |
| `live` | switch | `yes` | | Pulsing dot on the newest. |
| `accent` | color-picker | `#2563eb` | | New tag, newest dot / outline, heading, links. |
| `card_bg` | color-picker | `#ffffff` | | Cards style (and timeline dot fill). |
| `text` | color-picker | | | Empty = page text colour. |
