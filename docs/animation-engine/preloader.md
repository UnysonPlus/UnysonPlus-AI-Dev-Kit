<!-- SPDX-License-Identifier: CC-BY-NC-SA-4.0 -->
# preloader — Preloader (Animation Engine)

A full-screen loading screen shown until the page is ready, then faded away. **Site-wide** —
configured in Theme Settings → Animations → Preloader (not a node `fx` slot). Front end only.
Requires the `animation-engine` extension to be **ACTIVE**.

## Effects / styles

The `preloader_style` picker (key **`style`**, default `spinner`): `spinner` · `dual_ring` ·
`gradient` (ring) · `dots` (bouncing) · `dots_fade` · `orbit` · `bars` (equalizer) · `grid`
(pulsing) · `pulse` · `ripple` · `square` (flip) · `bar` (progress) · `progress_ring` (%) ·
`counter` (%) · `curtain` · `logo` (logo pulse — needs a logo set) · **`custom`** (code).

### Custom (code) style

`custom` reveals three `code-editor` fields in the picker (stored under `preloader_style.custom`):
`html` (`htmlmixed`), `css`, `js`. The admin HTML becomes the overlay's content (output verbatim
inside `.upw-preloader`); the CSS is injected via `wp_add_inline_style`; the JS via
`wp_add_inline_script` **after** `preloader.js`. The overlay still auto-dismisses on load (honouring
`preloader_min` / `preloader_fade`); custom JS may call **`window.upwPreloaderDone()`** to finish
early. Admin-only (raw code); reproduces art-directed loaders the built-in styles can't.

## Value shape

Theme Settings options (enable lives in the `animation_preloader` multi; the rest are sibling options):

```json
"animation_preloader": { "enable": "no" },
"preloader_style": { "style": "spinner" },
// custom style: "preloader_style": { "style": "custom", "custom": { "html": "…", "css": "…", "js": "…" } }
"preloader_bg": { "predefined": "", "custom": "#0b1220" },
"preloader_accent": { "predefined": "", "custom": "#2f74e6" },
"preloader_logo": [],
"preloader_min": 0.4,
"preloader_fade": 0.5
```

## Params

| Param | Default | Notes |
|---|---|---|
| `enable` | `no` | Master switch (`yes`/`no`) |
| `preloader_style` | `spinner` | Loader style (multi-picker, key `style`) |
| **`preloader_bg` COLOR** | `#0b1220` | Background (compact `{predefined,custom}`) |
| **`preloader_accent` COLOR** | `#2f74e6` | Spinner / bar / dots / counter colour |
| `preloader_logo` | `[]` | Optional logo (upload); centred for the `logo` style |
| `preloader_min` | `0.4` | Minimum display seconds so it never just flashes (0–4) |
| `preloader_fade` | `0.5` | Fade-out seconds (0.2–1.5) |
| `preloader_handoff` | `no` | `yes` = the logo flies to the header logo and lands on it as the screen fades (not with `custom`; skipped under reduced motion or when no visible header logo is found) |
| `preloader_handoff_dur` | `0.9` | Flight seconds (0.3–2); the overlay stays until it lands |
| `preloader_handoff_target` | `''` | CSS selector of the header logo; empty = auto (`header img.site-logo`, `.custom-logo`, `.site-logo__mark`, `.site-title-text`, `.navbar-brand`) |

## Notes

- **Logo flight (`preloader_handoff`).** With no `preloader_logo`, the runtime puts a styled copy of the header logo (image or text) on the loading screen so there is something to fly. The flying copy is built at the header logo's own box and animated from the loader logo's box back to identity, so it lands pixel-true; uniform scale by height. Public docs: Animation Engine › Preloader › Logo flight into the header.

- Ships disabled by default; front end only. `logo` style requires `preloader_logo` to be set.
- All colours use the compact color-preset shape, staying live-linked to Theme Settings → Colors.
- The Preloader tab is surfaced **right after the Animation Engine tab** in Site-wide UX (reordered in `theme-settings.php`).
- **Site Converter:** `detect_preloader()` (stitch) finds a source loading overlay and fills the `custom` style — HTML (cleaned) + scoped CSS (+ `@keyframes`) + self-contained JS when present. When the source JS is intertwined with the app (can't be sliced out), it's left empty and the AI tier (`/ai-preloader-js` → `synthesizePreloaderJs`) synthesizes a cosmetic loader script. See `extensions/site-converter.md`.
