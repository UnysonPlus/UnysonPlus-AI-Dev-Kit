<!-- SPDX-License-Identifier: CC-BY-NC-SA-4.0 -->
# scrollytelling — Scrollytelling (Animation Engine)

Two layouts, one module. **Media Panel + Steps** (classic): pins one column as a **media panel**
while the other column's steps scroll past — the pinned media swaps to match the active step
(pinned-media narrative). **Full-screen Stage** (Scroll Story): EVERY column becomes a
full-viewport **scene** played in order as the visitor scrolls, over an optional **backdrop**
(numbered image-sequence pattern / scrubbed video / fixed image) driven by story progress — the
cinematic "camera-ride" launch-page model. Rides the Section's **`fx.scrollytelling`** slot (picker
key **`mode`**; "off" value `off`). **Section and Flexbox** — injected into that container's Animations tab,
not offered on grid collections. Requires the **animation-engine extension ACTIVE**; global on/off
in Theme Settings → Animations → Effects.

## Effects / styles

30 `mode` keys (transition between media states):
`crossfade` · `slide` · `zoom` · `clip_wipe` · `blur` · `ken_burns` · `parallax` · `pixelate` ·
`push` · `cover` · `curtain` · `split` · `flip` · `cube` · `tilt` · `iris` · `barn` · `blinds` ·
`dissolve` · `glitch` · `flash` · `duotone` · `zoom_blur` · `page_turn` · `scan` · `color_shift` ·
`frame_sequence` · `horizontal_track` · `liquid` · `mist` (1.6.33+) · `pixel_wipe` (1.6.35+).

**Directional styles** (`slide` · `push` · `cover` · `clip_wipe` · `curtain` · `pixel_wipe`) add a `direction`
sub-option; `mist` and `pixel_wipe` add their own fields (below); all others use the shared group only.

## Value shape

```json
"scrollytelling": { "mode": "crossfade", "crossfade": {
  "layout": "panel",
  "scene_length": 1,
  "backdrop": { "source": "none" },
  "pin_side": "left",
  "media_height": 100,
  "pin_offset": 0,
  "activate_at": 50,
  "transition": 0.6,
  "intensity": 0.5,
  "progress": "dots"
} }
```

Directional styles prepend `"direction": "auto"`.

**Full-screen Stage** (a Scroll Story with a scrubbed frame-sequence camera ride behind the scenes):

```json
"scrollytelling": { "mode": "crossfade", "crossfade": {
  "layout": "stage",
  "scene_length": 1.5,
  "exit": "fade",           // "hold" (hard cut) | "fade" (dissolve into the Section bg near the end)
  "exit_at": 78,            // fade only: % of the story where the fade begins
  "backdrop": { "source": "sequence", "sequence": {
    "url_pattern": "/wp-content/uploads/ride/%d.webp",
    "count": "180", "start": "0", "pad": "0", "fit": "cover"
  } },
  "pin_side": "left", "media_height": 100, "pin_offset": 0,
  "activate_at": 50, "transition": 0.6, "intensity": 0.5, "progress": "none"
} }
```

## Params

| Param | Type | Default | Notes |
|---|---|---|---|
| `layout` | select | `'panel'` | `panel` (media + steps columns) / `stage` (every column = a full-viewport scene). |
| `scene_length` | slider | `1` (0.5–3) | **Stage only** — screens of scroll each scene owns (higher = slower pacing). |
| `exit` | select | `'hold'` | **Stage only** — `hold` (last frame stays until the pin releases) / `fade` (the pinned stage fades to 0 near the end, revealing the Section background — set that bg to the next section's colour for a seamless hand-off). |
| `exit_at` | slider | `78` (50–95) | **Stage + `exit:fade` only** — % of the story where the fade begins. |
| `backdrop` | multi-picker | `{source:'none'}` | **Stage only** — `source`: `none` / `frames` / `sequence` / `video` / `image`. `frames` → `{frames (multi-upload, in order), fit, phone_frames}` — the **Media-Library, user-replaceable default**; `sequence` → `{url_pattern (%d), count, start, pad, fit, phone_frames}` (advanced, best for 100+ frames); both scrub frame-by-frame with story progress. **`phone_frames`** (1.6.20+) = `{attachment_id, url}` of a `.zip` with the same film in smaller pictures, used at 767 px and below. Either way only the first picture loads with the page; every 16th follows 2 s later, the rest once the visitor scrolls, touches or types. `video` → `{video_file (upload), video_url, fit}` (paused + scrubbed); `image` → `{image (upload), fit}` (fixed). |
| `backdrop_motion` | select | `'none'` | **Stage + a set backdrop only** — the "camera glide" illusion (moving the backdrop, not a real camera): `none` / `pan` (backdrop slides sideways/up as the story scrubs) / `dolly` (backdrop scales in) / `pan_dolly` (both — a cinematic desk drift). Best on a fixed `image` (or `video`) backdrop; leave `none` for a `frames`/`sequence` backdrop that is already animating. |
| `motion_direction` | select | `'left'` | **`backdrop_motion` pan only** — which way the backdrop travels: `left` / `right` / `up` / `down`. Ignored for a pure `dolly`. |
| `motion_intensity` | slider | `50` (0–100) | **`backdrop_motion` only** — strength of the glide (pan travel + dolly zoom). ~40–50 reads as a gentle cinematic drift; 100 is a strong sweep. |
| `pin_side` | select | `'left'` | **Panel only** — `left` / `right` / `top` (stacked). Which column is the pinned media. |
| `media_height` | slider | `100` (60–100) | Pinned panel height (vh). |
| `pin_offset` | slider | `0` (0–160) | Top gap where the panel pins (clear a sticky header). |
| `activate_at` | slider | `50` (20–80) | Viewport % where a step becomes active. |
| `transition` | slider | `0.6` (0.2–1.2) | Crossfade / transition seconds. |
| `intensity` | slider | `0.5` (0–1) | Style strength (zoom / parallax / blur / drift). |
| `progress` | select | `'dots'` | `dots` / `bar` / `menu` (**Stage only**, 1.6.9+: the scene names with a progress line; on a Panel it falls back to `dots`) / `none`. |
| `scene_names` | textarea | `''` | **`progress:menu` only** — one name per line, in scene order. An empty line uses the scene's first heading, then "Scene N". |
| `menu_colour` | rgba-color-picker | `''` | **`progress:menu` only** — colour of the current name and the progress line. Empty = the text colour. |
| `menu_phone_all` | switch | `'no'` | **`progress:menu` only** (1.6.33+) — `yes` keeps every name on phones (a row of buttons; long names wrap) instead of only the current one. |
| `direction` | select | `'auto'` | Directional styles only: `auto` / `up` / `down` / `left` / `right`. |
| `mist_pictures` | multi-upload | `[]` | **`mist` only** — one picture per scene/step, in order, shown "cover" behind the Stage scenes (or over a Panel's media). Empty = each scene's / layer's first `<img>` at the largest size its srcset offers. |
| `mist_pictures_phone` | multi-upload | `[]` | **`mist` only** — the same list for ≤ 767 px (with its own point). |
| `mist_x` / `mist_y` | slider | `50` / `50` (0–100) | **`mist` only** — where the cloud starts, in % of the picture (kept on that spot of the picture at every size). |
| `mist_x_phone` / `mist_y_phone` | slider | `50` / `50` | **`mist` only** — the point on the phone pictures. |
| `mist_colour` | rgba-color-picker | `''` | **`mist` only** — cloud colour; empty = warm white. |
| `mist_duration` | slider | `1.7` (0.6–3) | **`mist` only** — seconds; time-based, started when the scene changes (not scrubbed). |
| `pxw_size` | slider | `32` (8–120) | **`pixel_wipe` only** — square size px. |
| `pxw_colour` | rgba-color-picker | `''` | **`pixel_wipe` only** — empty = the text colour. |
| `pxw_ragged` | slider | `50` (0–100) | **`pixel_wipe` only** — how scattered the wave front is. |

## Notes
- **Drawing over the film (1.6.34+):** a Stage with an image-sequence or image backdrop sets `section.__storyFilm = {wrap, canvas|img, fit, count, restFrom, index, size:[w,h], atEnd, hold, repaint()}` (`restFrom` = first of the trailing copies of the last picture: same URL in the list, or identical files in a phone zip, found by md5 server-side → `cfg.phoneRest`; `atEnd` = index ≥ restFrom) and dispatches `upw:story-frame` `{index, count, atEnd}` on the section when a different picture is drawn. Put overlay canvases in `wrap` (they ride Backdrop Motion). `hold = true` keeps the film on its last picture while scrolling back; set it false and call `repaint()`. Used by [`hold_spray`](../shortcodes/hold-spray.md).
- **Pixel Wipe (1.6.35+):** `data-story-pxw-size/-rag/-colour` + `data-story-dir` (the way the wave travels; default `right` = from the left edge). `static/js/effects/pixel_wipe.js` (`onActivate`) lays a `.upw-story-pxw` canvas over the layers' container, holds the old scene visible and the new one hidden (inline `!important`) while the squares cover, swaps at half time, then clears. Duration = 2 × `transition`. No wipe for the first scene, for a stacked layer (position not absolute/fixed: a Media Panel on phones) or under reduced motion. Example: `"scrollytelling":{"mode":"pixel_wipe","pixel_wipe":{"layout":"stage","pxw_size":24,"pxw_ragged":80,"pxw_colour":"#00B295","direction":"up","transition":0.7}}`.
- **Mist (1.6.33+):** `data-story-mist` (base64 JSON `{pics, phone, x, y, px, py, colour, dur}`); `static/js/effects/mist.js` draws a WebGL layer `.upw-story-backdrop.upw-story-mist` (a still `<img>` + canvas) behind the scenes; the Stage gets `upw-story--has-backdrop` (light text). Pictures load within 250% of the viewport. No WebGL / a CORS-tainted picture / a lost context → a plain swap. Reduced motion → the core's new `FX[style].onPlain(section, scenes)` hook gives each plain scene its picture (`upw-story--mist-plain`, full-width centred scenes). Example: `"scrollytelling":{"mode":"mist","mist":{"layout":"stage","progress":"menu","scene_names":"Salt\nFig\nCedar","menu_phone_all":"yes","mist_pictures":[{"attachment_id":"12","url":"…"},…],"mist_x":50,"mist_y":18}}`.

- **Panel layout:** build the Section with **two columns**: one stacks N media layers, the other
  holds N step blocks. Media layers map to steps by index (step 1 → media 1, …).
- **Flexbox host (1.5.99+):** the same att on a `flexbox` (any `display` / `html_tag`). Its DIRECT items stand in for the
  columns: Panel = two items (media, steps; unsized items share the row evenly), Stage = one item per scene (a scene keeps
  its own background, direction and grid; the host's gap, padding and content width are dropped). When the host holds
  only one inner Flexbox, that one's items are used. **A Stage with a single scene** (1.6.0+) therefore needs
  one wrapper: host > wrapper > scene (without it the scene's own elements would each become a scene). Put the att on the OUTER container, never on the items.
- **Stage layout:** build the Section with **one `1_1` column per scene** — each column's elements
  are that scene's content (headings, text, buttons; no wrappers needed). Scenes transition with the
  picked `mode` style; the runtime auto-groups 2+ consecutive buttons into a side-by-side CTA row
  and pins the stage full-bleed for `scenes × scene_length` screens of scroll. The backdrop scrubs
  with total story progress (a `sequence` backdrop = the Apple-style product camera ride). When a
  backdrop is set, scene copy defaults to a **legible light treatment** (white + soft shadow + a low
  top/bottom scrim) since photographic backdrops are almost always dark — any explicit per-element
  colour option still wins, so a light backdrop can be paired with dark scene text as usual.
- **Scene menu (`progress: "menu"`, 1.6.9+):** real buttons in a `<nav class="upw-story-menu">` at the bottom of the stage; a click
  goes to that scene and the current one has `aria-current`. Below 768px, or when the names do not fit, only the current name shows
  (`is-compact`); when the scenes are stacked instead of pinned the menu sticks to the bottom of the screen on its own background
  (`is-stacked`). Scenes get `--story-menu-h` (64px) of bottom padding so their content stays clear of it. Do not hand-build a scene
  rail with a code block: use this. Example: `"layout":"stage","progress":"menu","scene_names":"Dawn\nBreakfast\nTrail"`.
- **Persistent layer (a scene that never fades):** give a scene column the CSS class
  **`upw-story-persist`** (Advanced → CSS Class) and it stays on screen the WHOLE ride while the
  remaining "beat" scenes cross-fade over it — put it **first** so it sits behind the beats. Use it
  for a device mockup or a gallery that morphs with scroll while the copy changes above it (e.g. a
  `gallery_3d` **photo_scatter** in `cycle: scroll` mode, which organizes the pile as the story
  progresses). Persistent scenes don't own scroll time — the pin length is `beats × scene_length`. **Ranged persist:** add `upw-persist-to-N` (and/or `upw-persist-from-N`) to the persist column and it stays only while the active beat is in `[from,to]`, cross-fading out after — so one Stage can hand a persistent element off to different content a few beats later (e.g. a scatter gallery for beats 0–1, then film-strip / chat beats). A ranged-persist `gallery_3d` in `cycle: scroll` remaps its morph to its own beat slice (via the published `el.__storyBeats`), so it completes within its range rather than over the whole ride.
- **Backdrop Motion (the "camera glide"):** set `backdrop_motion` to `pan` / `dolly` / `pan_dolly` and
  the backdrop is driven by story progress as a real **3D camera move** — not a flat parallax slide.
  The backdrop is treated as a plane the camera glides across: it **pans** (translate), **yaws through
  a perspective** (a subtle `rotateY`/`rotateX` keystone so the near edge sweeps faster than the far
  edge — depth *within* the single image, which is what reads as a camera physically turning rather
  than a layer sliding), arcs gently on the cross axis, and **dollies in** (scale). So a *static* photo
  backdrop reads as a slow cinematic camera move (how a reference site's rendered "camera" is faithfully faked with
  one still image). It transforms the backdrop **container**, so it composes with any per-image CSS
  (e.g. a blur) without fighting it — do **not** hand-write a `transform` on the backdrop `<img>` too,
  or the two stack. Use `motion_direction` for the pan axis and `motion_intensity` (~50–60 reads as a
  present-but-cinematic move; lower for a gentle drift).
- **Published progress:** the Stage writes its 0→1 scroll progress to the section every frame as the
  CSS var **`--story-progress`** and the JS property **`el.__storyProgress`**, so child elements
  (galleries, scroll-driven group moves) can scrub in perfect sync with the scene — the mechanism the
  photo_scatter organize-on-scroll uses when nested in a Stage.
- Pure CSS sticky + IntersectionObserver (+ one rAF loop for stage/scrub); honours "reduce motion"
  (panel: media shows statically above each step; stage: scenes flow as a normal stack) and loads
  only on pages that use it.

## The Stage is set up before the first paint (1.6.25)

`includes/scrollytelling-render.php` appends an inline script (`static/js/stage-early.min.js`, about 2.8 KB) right after every Stage host, through the `do_shortcode_tag` filter. It does the layout part of `setupStage()` at once: builds the `.upw-story-stage` wrapper for a Flexbox host, adds `upw-story--stage`, the scene classes and `is-active` on the first beat, and sets the variables and the host height. `rowOf()` in the core reuses a wrapper that is already there. Reason: re-parenting the scenes after the first paint gave the first scene's headline or picture a second, later Largest Contentful Paint.

- Keep `stage-early.js` in step with the core when the item test (`DECOR`), the persist test or the reduced-motion / phone conditions change.
- It does not run in wp-admin, AJAX, REST or feeds. Filter `upw_scrollytelling_early_stage` (bool) turns it off.
- Do not move a Stage's scenes with a script of your own after load: the same late paint comes back.
