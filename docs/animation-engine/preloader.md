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

**End signal (1.6.43+):** at the moment the overlay gets `is-done`, `preloader.js` sets
`window.upwPreloaderEnded = true` and dispatches `upw:preloader-done` on `document`. Entrance elements wait for it
(Light Sweep does: no `.upw-preloader` → start at once; else the event, or a MutationObserver on `.is-done` for older
engines, with a 10 s fallback).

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
| `preloader_logo` | `[]` | Optional logo (upload); centred for the `logo` style. Accepts jpg/png/webp/gif/svg, and animated: svg (CSS/SMIL; detected by reading the file, a still SVG stays a picture), `json` (Lottie), `riv` (Rive), `mp4`/`webm`. Kind by extension. |
| `preloader_logo_play` | `once` | `once` (holds the last frame) / `loop`. Lottie, Rive, video |
| `preloader_logo_wait` | `no` | `yes` = keep the overlay until the animated logo has played once (Lottie `complete`/`loopComplete`, Rive `onStop`/`onLoop`, video `ended`/wrap, SVG after `preloader_logo_length`), capped at max(3 s, `preloader_min`) from start |
| `preloader_logo_length` | `1.2` | Seconds the logo reveal runs, or an animated SVG runs (0.3–3) |
| `preloader_logo_reveal` | `none` | Plain-logo reveal, Kinetic Scenes ids: `draw`, `letters`, `wipe`, `circle` (`iris` accepted), `pop`. Ignored for an animated logo |
| `preloader_logo_reveal_from` | `left` | `wipe` side: `left` / `right` / `up` (from the bottom) / `down` (from the top) |
| `preloader_logo_still` | `[]` | Picture of the final frame: shown at once, and instead of the animation on phones (≤767px), Save-Data/2g and reduced motion (player not loaded). No still on a phone = the header-logo copy |
| `preloader_min` | `0.4` | Minimum display seconds so it never just flashes (0–4) |
| `preloader_fade` | `0.5` | Fade-out seconds (0.2–1.5) |
| `preloader_handoff` | `no` | `yes` = the logo flies to the header logo and lands on it as the screen fades (not with `custom`; skipped under reduced motion or when no visible header logo is found) |
| `preloader_handoff_dur` | `0.9` | Flight seconds (0.3–2); the overlay stays until it lands |
| `preloader_handoff_target` | `''` | CSS selector of the header logo; empty = auto (`header img.site-logo`, `.custom-logo`, `.site-logo__mark`, `.site-title-text`, `.navbar-brand`) |

## Notes

- **Animated logo.** Markup: `img.upw-pl-logo.upw-pl-logo--anim[data-kind=svg]`, or `span.upw-pl-logo.upw-pl-logo--anim.upw-pl-logo--box[data-kind=video|lottie|rive]` (220×120, `--pl-logo-w`/`--pl-logo-h`) holding `img.upw-pl-still` and the player (`video.upw-pl-player`, Lottie's `svg`, Rive's `canvas`); `.is-playing` hides the still, `.is-still` hides the player. `window.upwPreloaderCfg.logo` = `{kind, loop, wait, len, still, player, wasm}`; the runtime injects only that player (`framework/static/libs/lottie/lottie.min.js` or `rive/rive.js` + `rive.wasm`). The flight moves the live node (not a copy) and lands its drawn rect (aspect from Lottie `animationData`, video `videoWidth/Height`, Rive bounds) on the header logo. The logo-pulse keyframes skip `--anim`. Lighthouse (local, mobile): SVG/video/Lottie = the plain-picture baseline; Rive costs ~25 desktop points.
- **Lottie uploads** (`includes/lottie-upload.php`): `.json` for `manage_options` users only, and only a real Lottie (`v`, `layers`, `w`, `h`, ≤ 8 MB); other JSON refused.
- The overlay is `aria-hidden="true"` (was `role=status`), no focus handling.

- **Logo flight (`preloader_handoff`).** With no `preloader_logo`, the runtime puts a styled copy of the header logo (image or text) on the loading screen so there is something to fly. The flying copy is built at the header logo's own box and animated from the loader logo's box back to identity, so it lands pixel-true; uniform scale by height. Public docs: Animation Engine › Preloader › Logo flight into the header.

- Ships disabled by default; front end only. `logo` style requires `preloader_logo` to be set.
- All colours use the compact color-preset shape, staying live-linked to Theme Settings → Colors.
- The Preloader tab is surfaced **right after the Animation Engine tab** in Site-wide UX (reordered in `theme-settings.php`).
- **Site Converter:** `detect_preloader()` (stitch) finds a source loading overlay and fills the `custom` style — HTML (cleaned) + scoped CSS (+ `@keyframes`) + self-contained JS when present. When the source JS is intertwined with the app (can't be sliced out), it's left empty and the AI tier (`/ai-preloader-js` → `synthesizePreloaderJs`) synthesizes a cosmetic loader script. See `extensions/site-converter.md`.
- Logo reveal (1.6.41): pure CSS from the first paint, the length in `--pl-rev` on `.upw-preloader`. `wipe` / `circle` / `pop` animate the `<img class="upw-pl-logo" data-reveal>` (clip-path inset / circle, scale .6 with a back ease). `draw` / `letters` need the shapes in the page: `upw_preloader_inline_svg()` (`includes/preloader-svg.php`) reads the local SVG (≤300 KB, no DOCTYPE/ENTITY), keeps an allowlist of elements, drops `on*`, outside `href`/`url()`, scripts, images, foreignObject and SMIL, prefixes ids (`upwpl-`) and their references, scopes `<style>` rules under `.upw-pl-svg`, and marks each drawable shape `.upw-pl-l.upw-pl-sh` + `pathLength="1"` + `--i`; the `<svg>` gets `--n1` and `--pl-sw` (1.5 screen px in viewBox units: `vector-effect: non-scaling-stroke` makes Chrome ignore `pathLength`). Cached in a transient per file + mtime. A shape with its own `stroke` (`.upw-pl-sh--own`) keeps it. A bitmap (or an unreadable SVG) gets `data-reveal="fade"`.
- The runtime sets `animDone=false` while `cfg.reveal` is set (not under reduced motion), resolves it from `getAnimations({subtree:true})` on the `upw-pl-rev*` animations (timer fallback), within the same cap as `preloader_logo_wait`. With no logo and the flight on, the header-logo copy gets `data-reveal`; `letters` splits its text into `.upw-pl-ch` spans (`--i`, `--n1`).
- An SVG logo shown in the `<img>` with a viewBox but no width/height gets an inline width/height from `upw_preloader_svg_img_size()` (it collapsed to 0 before).
