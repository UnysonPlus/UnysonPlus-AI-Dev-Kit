# Command Palette (`command_palette`)

## What it is
A ⌘K-style quick-search window: a search box over a grouped list of results (icon, name, keyboard keys). While on screen it types its own queries in turn (letters-in-order match, matched letters marked, results slide in one by one, the chosen row steps down twice, then clears). The first visitor focus / pointerdown / key press stops the autoplay for good and hands it over: type to filter, ↑/↓, Enter opens the chosen result's link, Esc clears. Needs Animation Engine 1.6.24+.

**A download** (Shortcodes Library, Animation Engine group; source `UnysonPlus-Library/shortcodes/command-palette/`). On a site without it, install it first: `describe_element` says so. Public doc: `/animation-engine/command-palette`.

## Notes / gotchas
- Markup is complete without JS: `input.sc-cmdk__in[role=combobox][aria-controls]` + `ul.sc-cmdk__list[role=listbox] > li.sc-cmdk__group | li.sc-cmdk__item[role=option] > a|span.sc-cmdk__row`. JS sets `aria-activedescendant`, `aria-selected`, `hidden` on non-matches.
- Autoplay shows the typed text in `.sc-cmdk__echo` (with a drawn caret) while the real input text is transparent (`.is-auto`), so it never takes focus.
- The list has a fixed height (`rows` × 42 px + 40 px) so filtering never shifts the page; it scrolls inside (scrollTop only, never `scrollIntoView`).
- Groups are keyed by the group text; a group heading hides when none of its results match.
- Result link clicks `stopPropagation()` (the theme hijacks `#` links). `interact: no` → input `readonly tabindex=-1`, no handlers.
- Reduced motion (AE setting respected) → no autoplay, no slide-in. Pauses off screen (IntersectionObserver, threshold .35).

## Options
| id | type | default | choices | notes |
| --- | --- | --- | --- | --- |
| `placeholder` | text | `Search or jump to…` | | Also the input's aria-label. |
| `items` | addable-popup | 10 sample results | | Items: `label`, `group`, `keys` (space-separated), `icon` (`none` `home` `file` `user` `chart` `plus` `mail` `download` `card` `bell` `key` `gear` `search` `bolt`), `url`, `new_tab`. 30 max. |
| `queries` | textarea | `inv` / `settings` / `new` | | One per line, 8 max, 40 chars each. |
| `empty` | text | `No results` | | |
| `auto` | switch | `yes` | | Types by itself. |
| `speed` | slider | `9` | 3–20 | Letters per second. |
| `hold` | slider | `2.2` | 0.8–6 | Seconds on each query's results. |
| `interact` | switch | `yes` | | Visitors can type. |
| `look` | select | `light` | `light` `dark` | |
| `width` | slider | `620` | 320–900 | Max width, px. |
| `rows` | slider | `7` | 4–12 | List height in rows. |
| `footer` | switch | `yes` | | Key hints line. |
| `accent` | color-picker | `#6d5efc` | | Chosen row, matched letters, caret. |
