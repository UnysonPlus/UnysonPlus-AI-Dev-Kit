<!-- SPDX-License-Identifier: CC-BY-NC-SA-4.0 -->
# Animation Engine — effects by module

> 📖 **Human manual (live, always current):** [Animation Engine on the UnysonPlus docs](https://unysonplus.github.io/animation-engine) — module pages with live playgrounds. These kit files are the AI-optimized reference; the live manual is the human companion.

The `animation-engine` extension adds motion to elements/sections/site. **It is not in the core-only
plugin zip** — download + activate it in Unyson+ → Extensions before any of this renders. One file per module here; open the
one you need.

Most effects ride the shared **`fx` block** on a page-builder node (see `../shortcodes/README.md`):
a slot goes from `{effect:'none'}` to `{ <pickerKey>:'<name>', '<name>':{…params…} }`. The picker
key is usually `effect`, but some modules use `mode` or `role` (noted per file).

> **Nothing here fits the motion you are reproducing?** That is a *gap*, and it has a procedure:
> write a scoped, labelled child-theme effect ([`child-theme-fallback-effect.md`](child-theme-fallback-effect.md))
> and report it ([`motion-gap-findings.md`](motion-gap-findings.md)). Reported frequency is what decides
> which effects get promoted into the engine - an absorbed gap teaches it nothing. Check this map first:
> hand-rolling an effect that already exists is the motion version of hand-building a converted section.

## fx-slot → module map (node-level)

| fx slot | picker key | module(s) |
|---|---|---|
| `gsap_motion` | `effect` | `scroll-motion.md` (runtime: `scroll-core.md`) |
| `interaction`, `interaction__2..4` | `effect` | `hover.md` (spotlight/lift/shine/glow/tilt/magnet/border) |
| `text_effect` | `effect` | `text-effects.md` (shimmer/gradient/typewriter/scramble/wave/split/reveal/glitch) |
| `parallax` | `role` | `parallax.md` |
| `physics` | `effect` | `physics.md` |
| `marquee` | `effect` | `marquee.md` |
| `motion_path` | — | `motion-path.md` |
| `flip_card` | — | `flip-card.md` |
| `upw_interactions`, `upw_interactions__2` | `mode` | `interactions.md` (a trigger animates this node AND other nodes: hover / click / load / view / past, 3 steps with targets) |
| `upw_states` | `mode` | `interactions.md` → States (named looks on a target, switched by Interactions steps; groups for tabs) |
| `upw_layout` | `mode` | `layout-animation.md` (items glide to their new places when the layout changes; own height glide) |
| `scroll_reveal` | `mode` | `scroll-reveal.md` |
| `scroll_text_highlight` | `mode` | `scroll-text-highlight.md` |
| `painted` | `mode` | `painted.md` (wash / frame / highlight / underline / circle / hatch, real brushes) |
| `scrollytelling` / `sticky_stack` / `motion_sequence` | `mode` | `scrollytelling.md`, `sticky-stack.md`, `motion-sequence.md` (Section and Flexbox) |

## Not on the fx block (configured elsewhere — see each file)

| module | where |
|---|---|
| `backgrounds.md` | element **Styling tab** → `bg_effect` |
| `confetti.md` | Section/element **Animations tab** → `confetti` |
| `kinetic-preset.md` | element **Animations tab** → `kinetic_preset` (the Kinetic Scenes Studio's presets) |
| `horizontal-scroll.md`, `scroll-color-shift.md`, `scroll-loop.md` | **Section / Flexbox** options (Animations) |
| `cursor.md`, `page-transitions.md`, `preloader.md`, `scroll-progress.md` | **Theme Settings** (Site-wide UX / Animations) |

## All modules
`backgrounds` · `confetti` · `cursor` · `flip-card` · `horizontal-scroll` · `hover` · `interactions` · `kinetic-preset` · `layout-animation` · `marquee` ·
`motion-path` · `motion-sequence` · `page-timelines` (saved per page as post meta, runtime on pages that have one; authored in Kinetic Scenes page mode: `../extensions/live-editor.md` → Page timelines) · `page-transitions` · `painted` · `parallax` · `physics` · `preloader` · `scroll-color-shift` ·
`scroll-keyframes` · `scroll-loop` · `scroll-motion` · `scroll-progress` · `scroll-reveal` · `scroll-text-highlight` ·
`scroll-var` · `scrollytelling` · `smooth-scroll` · `sticky-stack` · `text-effects` · `viewport-units`

Extension overview: `../extensions/animation-engine.md`. AE shortcodes (gallery-3d, image-sequence,
model-viewer, svg-draw, svg-morph, particle-effects, image-trail, hover-image-list, webgl-object) live in `../shortcodes/`.
