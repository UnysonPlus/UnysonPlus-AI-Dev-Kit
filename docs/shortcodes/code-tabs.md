<!-- SPDX-License-Identifier: CC-BY-NC-SA-4.0 -->
# `code_tabs` — Code Tabs

A code window with a tab per language (or per set-up step) where the code types itself with a caret when it comes into view or when a tab is picked. Light syntax colours (keywords = accent, strings green, comments grey italic, numbers amber, calls blue), a copy button, an optional cycle through the tabs. For SDK / API / install sections and developer-facing heroes. Needs Animation Engine 1.6.24+.

**A download** (Shortcodes Library, Animation Engine group; source `UnysonPlus-Library/shortcodes/code-tabs/`). On a site without it, install it first: `describe_element` says so. Public doc: `/animation-engine/code-tabs`.

## Build rules
- `tabs` is an addable list of `{ label, lang, file, code }`. Same task in each language tab, 4–15 lines each. `code` is text, shown as written (tabs → 4 spaces), never run. Empty `code` = the tab is skipped; one tab = no tab row.
- `lang`: `js` `ts` `python` `go` `ruby` `php` `java` `csharp` `rust` `swift` `kotlin` `bash` `json` `yaml` `html` `css` `sql` `plain`. `bash`: a leading `$ ` is a grey prompt, the next word is the command (blue), `--flags` pink.
- The code is in the HTML twice: a visible `<pre aria-hidden>` the script colours and types, and a visually hidden copy for screen readers and the copy button. Panels share one grid cell, so the window is as tall as its longest tab (or `min_lines`) and never jumps.
- `typing`: `view` (first tab types on view, each picked tab types), `tabs` (first shown at once, picked tabs type), `off`. `cycle: yes` moves through the tabs after each is typed + `hold` s; rests on hover / focus, pauses off screen, stops for good when a visitor picks a tab.
- Tabs are a WAI-ARIA tab list (arrows / Home / End, automatic activation). `aria` names it (default "Language").
- Reduced motion: shown at once, no cycle. No JS, page builder, Live Editor: the first tab in plain colours.
- Phones (≤ 760 px): file name and the word Copy hidden, code 1 px smaller, tab row and long lines scroll sideways (the code follows the caret while typing).
- Colours: `theme` dark / light sets bg, ink and token colours; `bg` `text` `accent` override (accent = open tab underline, caret, keywords; empty = `--color-primary`).

## Atts
| key | type | default | value shape / choices | what it does |
|---|---|---|---|---|
| `tabs` | addable-popup | 3 example tabs (JS, Python, Go) | `[{label, lang, file, code}]` | The tabs. |
| `typing` | select | `view` | `view` `tabs` `off` | When it types. |
| `speed` | slider | `90` | 20–400 chars/s | Typing speed. |
| `cycle` | switch | `no` | | Move through the tabs by itself. |
| `hold` | slider | `3` | 1–12 s | With the cycle. |
| `copy` | switch | `yes` | | Copy button. |
| `copied` | text | `Copied` | | Message after copying. |
| `aria` | text | `''` | | Tab row name for screen readers. |
| `theme` | select | `dark` | `dark` `light` | |
| `chrome` | select | `dots` | `dots` `plain` `none` | Title bar (none = tabs on top, no file name). 1.0.1+: `none` with one tab adds `.sc-ctb--bare`: no bar, the copy button absolute top-right, the name visually hidden. |
| `numbers` | switch | `no` | | Line numbers. |
| `caret` | switch | `yes` | | Keep the caret blinking once typed. |
| `font_size` | slider | `14` | 11–22 px | |
| `radius` | slider | `12` | 0–32 px | |
| `min_lines` | slider | `4` | 1–40 | Least height. |
| `max_height` | slider | `0` | 0–1200 px | 0 = no limit; longer code scrolls. |
| `bg` `text` `accent` | color | `''` | | Colours. |
| `shadow` | switch | `yes` | | |

## Script hook
`el.upwCodeTabs` on the `.sc-ctb` element: `.select(i, typeIt)`, `.type(i)`. `window.UPWCodeTabs.boot()` starts any new windows (e.g. after an AJAX insert).
