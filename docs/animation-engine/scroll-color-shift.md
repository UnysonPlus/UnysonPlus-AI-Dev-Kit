<!-- SPDX-License-Identifier: CC-BY-NC-SA-4.0 -->
# scroll-color-shift — Scroll Color Shift (Animation Engine)

As each marked **Section** crosses the middle of the viewport, the page (`body`) background — and
optionally text — smoothly morphs to that section's colour (the agency-site "scroll colour shift").
**Section and Flexbox** — injected into that container's Animations tab (not a node `fx` slot; hooked via
`fw_shortcode_get_options` for the tags in `upw_anim_layout_tags()`). Value key **`scroll_color_shift`**, picker key
**`mode`** (off = `off`). Requires the `animation-engine` extension to be **ACTIVE**.

## Effects / styles

Two styles:

- **`shift`**: set a target page colour (and optional text and accent colour) per section. Give
  several sections their own colour for a smooth scroll-driven palette.
- **`chapters`** (scroll-driven theme, roadmap 12g): ONE section carries a list of colour sets
  (background, text, accent), one per **chapter**, and the colours follow the active chapter. The
  chapter is read from what the section holds, in this order: a Scrollytelling Stage scene
  (`.upw-story-scene.is-active`, persistent scenes skipped), a Scrollytelling step
  (`.upw-story-step.is-active`), a Carousel's active slide (Splide `.splide__slide.is-active`; a loop
  clone is read from its "3 of 5" `aria-label`), the active tab (`.nav-link.active`), the Horizontal
  Scroll panel nearest the middle of the screen (`.upw-hs-panel`; with Snap, the one it is gliding to), or, with none of those, an even
  split of the scroll through the section (one part per colour set). With fewer sets than chapters
  the sets repeat. **Scope** `page` recolours the page while the section is the active one (like
  `shift`); `section` recolours only the section itself, whatever the rest of the page does.

## Value shape

```json
"scroll_color_shift": { "mode": "shift", "shift": {
  "bg_color": { "predefined": "", "custom": "#0b1220" },
  "text_color": { "predefined": "", "custom": "" },
  "accent": { "predefined": "", "custom": "" },
  "duration": 0.6 } }
```

```json
"scroll_color_shift": { "mode": "chapters", "chapters": {
  "scope": "page",
  "chapters": [
    { "name": "Night", "bg_color": { "predefined": "", "custom": "#0d181a" },
      "text_color": { "predefined": "", "custom": "#ffffff" }, "accent": { "predefined": "", "custom": "#2ad38b" } },
    { "name": "Mint", "bg_color": { "predefined": "", "custom": "#e9fff6" },
      "text_color": { "predefined": "", "custom": "#1c1e22" }, "accent": { "predefined": "", "custom": "#00b295" } }
  ],
  "duration": 0.6 } }
```

## Params

| Param | Style | Default | Notes |
|---|---|---|---|
| **`bg_color` COLOR** | shift | — | The page background this section morphs to. **Required** — a blank target no-ops the effect |
| `text_color` COLOR | shift | blank | Optional — also shift the text colour to stay readable |
| `accent` COLOR | shift | blank | Optional — also set the site's primary colour (`--color-primary`, so buttons and links that use it re-tint) |
| `scope` | chapters | `page` | `page` / `section` (only this section) |
| **`chapters`** | chapters | 2 sets | addable-popup; each set `{ name, bg_color, text_color, accent }` (name is only an editor label). A set with all three blank is dropped |
| `duration` | both | `0.6` | CSS transition seconds (0.2–2) |

Colors use the compact `{predefined,custom}` shape (`predefined` slug → `var(--color-<slug>)`;
otherwise `custom` hex).

## Notes

- `shift` emits `sc-colorshift` + `data-cs-bg`, `data-cs-text` / `data-cs-accent` (only when set),
  `data-cs-dur`. `chapters` emits `sc-colorshift sc-colorshift--chapters` + `data-cs-chapters` (a
  JSON array of `[bg, text, accent]`), `data-cs-scope`, `data-cs-dur`. Do NOT `esc_attr` the JSON in
  the filter: the section wrapper builder escapes attribute values itself (it double-escaped).
- One runtime on the shared frame scheduler picks the page-scope section crossing the viewport
  middle; it recomputes only on scroll, resize, or a class change inside a chapter section (a
  MutationObserver, so carousel autoplay and tab clicks switch the colour with no scrolling).
- **Where the colour is painted** (each fixed a real "nothing happens" case): body; every
  ancestor of a page-scope section that has its own background colour or image (a theme often
  paints the page on `.site` / `main`, or as a gradient IMAGE on body, which hides body's
  background-color; the image is switched off while a colour is applied); and the marked section
  itself when it has a plain colour of its own (a `upw-band-dark` section style covered the page
  colour on the original demo, so every band showed the same grey). A section with a photo
  background is not painted.
- **Text and accent reach the content**: body `color` alone does not recolour headings (they use
  `--h1-color`…`--h6-color`) or a theme's paragraph and link rules. The runtime sets `--color-text`,
  `--h1..6-color` and `--upw-cs-text`, and CSS applies `--upw-cs-text` to headings, paragraphs,
  list items, `.heading-title` / `.heading-subtitle` inside the marked sections, and `--upw-cs-accent`
  to plain links and overlines there. Content inside a box with its own background (`.tab-content`,
  `.card`, accordions, icon boxes, pricing / comparison tables) keeps the theme's colours.
- The accent sets `--color-primary`, registered as a `<color>` custom property (only when the theme
  already defines it, so a `var()` fallback elsewhere is not changed) so it eases with the
  background; without `CSS.registerProperty` it switches at once.
- After the last page-scope section the page KEEPS its colour (by design, it is a journey). End the
  run with a `shift` section in the page's normal colours to bring it back.
- Honours reduced motion (global `respect_reduced_motion`): nothing changes colour. Global master
  switch: Theme Settings → Animations → Scroll Color Shift (`animation_color_shift`, default on).
