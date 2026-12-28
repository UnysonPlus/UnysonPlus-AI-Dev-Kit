<!-- SPDX-License-Identifier: CC-BY-NC-SA-4.0 -->
# `living_scene` — Living Scene

A photo that comes alive, drawn in one WebGL pass over the real `<img>`: a surface (water, a mirrored lake, heat shimmer or wind sway) bends the picture, caustic light moves on the floor, creatures swim (with shadows on the floor), things float on the surface and things fall in front (rain, snow, petals, leaves). One engine, many designs: **Koi pond** (5 koi: real koi pictures, each on one WebGL triangle strip along a bending 24-point spine; 7 lily pads with water lilies; flee-the-pointer, pebble on click), **Autumn leaves on a pond**, **Cherry blossom over a lake**, **Rainy neon street**, **Snowy cabin**, **Green hill with a tree**, and under the sea (Living Scene 1.0.5+): **a shoal of fish**, **a turtle in the shallows**, **jellyfish**, **manta rays**, **night shore with glowing waves** (light rays from above, rising bubbles, an under-water sway, glowing crests and glowing pointer rings). Needs Animation Engine 1.6.24+; the designs after the koi pond need Living Scene 1.0.2+.

**A download** (Shortcodes Library, Animation Engine group; source `UnysonPlus-Library/shortcodes/living-scene/`). On a site without it, install it first: `describe_element` says so. Public page: `/animation-engine/living-scene`. Plan for the other designs: the AE roadmap, Phase 14.

## Build rules
- One per page, as the hero or one strong section: it draws every frame while on screen.
- As a hero: `placement.mode` `background` inside a full-width section with a Min Height, the heading and buttons in the same section (white text with a soft text-shadow reads on the pond); keep `priority` `yes` (the picture is the LCP image, loaded eagerly with fetchpriority high).
- Pick the `design` that matches the brief (koi pond: spa, garden; blossom lake: Japanese, tea, calm; rainy street: city, nightlife, bar; snowy cabin: winter, holidays, lodge; hill tree: nature, eco, outdoors; autumn pond: seasonal; sea shoal / manta: diving, travel, marine, sustainability; turtle: beach resort, conservation; jellyfish: aquarium, calm, night-time brands; night shore: beach bar, resort at night, events). Its own picture works out of the box.
- A custom `image`: for `water` + koi, a floor seen from straight above (stones, sand, tiles); for `reflection`, a photo from the shore with the horizon across it; for `sway`, a tree or grass against a plain sky; for `field`, a meadow seen from its own height with the line where the field begins (butterflies settle below it); for birds, a sky over water or land with the line on the horizon; for fireflies, a dark picture with `evening` dusk/night; for `underwater`, a photo taken under water (side view) for the shoal, jellyfish and manta, but a floor seen from above for turtles (`water` surface); for `glow`, a night sea from the shore with `surface_line` at the horizon and `glow_shore` where the waves reach the sand. Set `surface_line` to where the water / ground starts in THAT picture (% from its top), and `focus_x`/`focus_y` to what must stay in view on a phone.
- Settings whose first choice is `design` follow the design; set them only to override.
- The lily pads sit round the edges, so the middle stays clear for words. Leave `floater_count` at 7 or fewer under a heading.
- It is decorative (`aria-hidden`): put the meaning in real text.

## Atts
| key | type | default | value shape / choices | what it does |
|---|---|---|---|---|
| `design` | select | `koi_pond` | `koi_pond` `autumn_pond` `blossom_lake` `rainy_street` `snowy_cabin` `hill_tree` `sea_shoal` `sea_turtle` `sea_jelly` `sea_manta` `night_shore` `sunset_birds` `meadow` `lily_dusk` `gold_face` `gull_beach` | The ready-made layer set (picture, surface + line, light, creatures, floaters, falling, flyers, evening light, tint). 1.0.6 adds `sunset_birds` (birds over a lake, water below line 52), `meadow` (field surface, line 46, butterflies) and `lily_dusk` (koi + pads + fireflies, dusk 0.6). 1.0.7 adds `gold_face` (dark backdrop `gold-dark.webp`, no surface, falling `gold` gathering into `shape-face.webp`; its `<img>` is the prerendered still `gold-face.webp` while neither `image` nor `gold_picture` is set). 1.0.8 adds `gull_beach` (`beach-above.webp`, water below line 49, flyers `glider` wearing `gull.webp`). |
| `image` | upload | — | `{ "attachment_id":"12", "url":"…" }` | Empty = the design's own picture. |
| `focus_x` / `focus_y` | slider | `50` / `50` | 0–100 % | Focal point (object-position for the img and the scene). |
| `placement` | multi-picker | `{ "mode":"inline" }` | `{ "mode":"inline", "inline":{ "height":"560" } }` or `{ "mode":"background" }` | Inline block with a height (px), or fill the parent section behind its content. |
| `surface` | select | `design` | `design` `water` `reflection` `shimmer` `sway` `underwater` `field` `none` | Water bends the picture below the line; reflection mirrors the picture above the line into a rippling lake below it; shimmer = heat haze, strongest below the line; sway = what is above the line bends in the wind, more the higher; underwater (1.0.5) = the whole picture sways slowly (no ripples, no glint); field (1.0.6) = what is BELOW the line waves in the wind, more towards the bottom (a meadow seen from its own height). Pages saved before 1.0.2 carry `water` `yes`/`no` instead (still read: `no` = none). |
| `surface_line` | text | `''` | `0`–`95` | Where the surface starts, % of the PICTURE's height from its top (follows any crop). `0` = whole picture. Empty = the design's line. |
| `waves` | slider | `18` | 4–30 | Number of summed waves. |
| `wave_speed` / `wave_strength` / `refraction` | slider | `1` / `1` / `1` | 0.1–3 / 0–2 / 0–2 | |
| `caustics` | select | `design` | `design` `yes` `no` | Light lines on the floor. |
| `caustic_power` / `caustic_scale` | slider | `1` / `1` | 0–2 / 0.4–3 | |
| `rays` | select | `design` | `design` `yes` `no` | 1.0.5. Slow bands of light fanning down from above the top (drawn over the creatures, fading downwards; `wind` leans the source). |
| `ray_power` | slider | `1` | 0–2 | |
| `glow` | select | `design` | `design` `yes` `no` | 1.0.5. Night sea: crests of light roll from the surface line to `glow_shore`, a glowing wash at the shore, and the pointer's rings glow. Needs a wet surface (`water` or `reflection`) with a `surface_line`; it also dims the surface glint to a quarter. |
| `glow_shore` | text | `''` | `0`–`100` | Where the waves reach the sand, % of the picture from its top; the glow fades out below it. Empty = the design's (`night_shore` 80) or the picture's bottom. |
| `glow_power` / `glow_colour` | slider / color-picker | `1` / `#38e8ff` | 0–2 / `#rrggbb` | |
| `tint` | color-picker | `''` | `#rrggbb` | Empty = the design's tint (koi pond `#1e5b57`). Also tints the koi (20%) and a lake's reflection. |
| `creatures` | select | `design` | `design` `koi` `shoal` `turtle` `jellyfish` `manta` `own` `none` | Koi swim in WebGL; the sea creatures (1.0.5, `ls-sea.js`) are drawn in code into the bent under-layer. Shoal = small silver fish seen from the side, flocking (separation / alignment / cohesion + a wandering target); turtle = from above, rowing strokes and glides, shadow on the floor; jellyfish = pulsing see-through bells with verlet tentacles, rising on each pulse; manta = seen from a little below, gliding across with wing beats, coming back from the other side. 1.0.8 `own` = the koi module wearing `koi_picture` (no picture → koi). |
| `count` | slider | `5` | 1–12 | Koi: the number. Sea creatures: 5 = their usual number (shoal 70, turtle 2, jellyfish 7, manta 2), scaled linearly. Phones: koi ~60%, shoal ~55%, jellyfish ~60%; turtles and mantas keep their number. |
| `creature_colour` | color-picker | `''` | `#rrggbb` | 1.0.5. The shoal's backs, the turtles' shells, the jellyfish, the mantas. Empty = their own. |
| `size` / `speed` | slider | `1` / `1` | 0.4–2.5 / 0.2–3 | |
| `koi_colours` | select | `mixed` | `mixed` `red` `gold` `white` | |
| `koi_picture` | upload | — | `{ "attachment_id":"12", "url":"…" }` | Your own creature (1.0.8 label; was "own fish"): top-down, transparent. Used by `own` and by `koi`. It is turned head-right and trimmed first by `upwLiving.upright` (see `creature_head`). Cross-site URLs need CORS (the layer goes to WebGL). |
| `creature_head` | select | `auto` | `auto` `right` `left` `up` `down` | 1.0.8. Which way the head points in `koi_picture`. `auto`: long axis from the visible pixels' spread, head = the fuller end. When the att is absent (pages saved before 1.0.8) the view sends `right`, the old rule. |
| `depth` / `shadow` | slider | `0.4` / `0.6` | 0–1 | Deeper = paler, shadow further off. |
| `floaters` | select | `design` | `design` `lily_pads` `none` | |
| `floater_count` / `floater_size` | slider | `7` / `1` | 1–16 / 0.4–2.5 | |
| `flowers` | switch | `yes` | | A water lily on some pads. |
| `flower_colour` | color-picker | `#f6b8cf` | `#rrggbb` | |
| `falling` | select | `design` | `design` `rain` `snow` `petals` `leaves` `bubbles` `gold` `none` | Drawn in front of everything. `gold` (1.0.7, module `ls-gold`): golden dots drift, gather into `gold_picture`, hold, let go (loop ~13.7 s at speed 1) — 2400 dots × `fall_amount` (phones ×0.6), drawn as WebGL points on their own canvas (`.sc-living__dots`) over the top layer, plus a soft tinted glow of the picture while held; `fall_colour` default `#f2c46b`; pointer `flee` parts them, `follow` draws the drifting dust, a pebble blows a hole. Bubbles (1.0.5) rise from the bottom, mostly in three streams, wobbling; the pointer pushes them aside. Rain splashes below the surface line; petals and leaves land on water (ring, float, fade). The pointer pushes snow, petals and leaves. |
| `fall_amount` / `fall_size` / `fall_speed` | slider | `1` / `1` / `1` | 0.2–3 / 0.4–2.5 / 0.2–3 | Amount 1 = the design's density (scaled by scene area; phones ~60%). |
| `wind` | slider | `0.3` | −1–1 | Leans the fall and the sway (below 0 = left). |
| `fall_colour` | color-picker | `''` | `#rrggbb` | Rain / petals / leaves colour. Empty = their own (mixed autumn leaves, pink petals). |
| `fall_land` | switch | `yes` | | Petals and leaves land on water. |
| `gold_picture` | upload | — | image | 1.0.7. What the golden dots gather into: a cut-out face or a logo on a see-through/black background. Empty = the design's `shape` (`shape-face.webp`). Read once into a 240-px-tall grid. |
| `gold_cycle` | select | `loop` | `loop` `once` | `once` = gather after the first drift and keep the picture. |
| `gold_read` | select | `auto` | `auto` `light` `shape` | `light`: weight = brightness^0.9 × opacity (shading shows). `shape`: every visible pixel (any colour). `auto` = `shape` when >5% of the picture is see-through and its visible part averages under 0.35 brightness (a dark logo), else `light`. |
| `gold_x` / `gold_y` / `gold_height` | slider | `62` / `50` / `86` | 0–100 / 0–100 / 20–100 | The picture's centre (% of the scene) and height (% of the scene's height, kept inside 92% of the width). Centred across when the picture is wider than 70% of the scene. |
| `flying` | select | `design` | `design` `birds` `butterflies` `fireflies` `glider` `none` | 1.0.6, the flyers slot (top layer, under the falling; module `ls-air`). Birds: a boids flock kept above `surface_line`, beat-and-glide. Butterflies: hops, wind drift, settle below the line for 2.5-6.5 s. Fireflies: drift and blink on their own rhythm (additive glow, a faint pool of light under each). Reaction `flee` splits / startles / scatters; `follow` gathers birds and fireflies; a pebble scares all. 1.0.8 `glider` (module `ls-glide`): your own flyer, `fly_picture` turned head-right by `upwLiving.upright(img, fly_head)`, drawn whole and turned to its heading in two halves (beat folds both, the inner wing shortens through a turn), beat/glide bursts, black-silhouette shadow offset (0.33, 0.55)×unit; count = round(fly_count × 0.6), 1–8. |
| `evening` | select | `design` | `design` `day` `dusk` `night` | 1.0.6. Darkens the creatures (shader) and the floaters (top layer, source-atop) by 0 / 0.5 / 0.7; flyers keep their light. Pair with a dark picture. |
| `fly_count` | slider | `5` | 1–12 | 5 = ~46 birds, 7 butterflies, 34 fireflies; phones ×0.6 for birds and fireflies. |
| `fly_size` / `fly_speed` | slider | `1` / `1` | 0.4–2.5 / 0.2–3 | |
| `fly_colour` | color-picker | `''` | `#rrggbb` | Birds, all butterflies' wings, or the fireflies' light. Empty = their own (dark, mixed wings, yellow-green). |
| `fly_picture` | upload | — | image | 1.0.8. The `glider` picture: seen from above/below, wings spread, transparent. Empty = the design's (`gull.webp`). |
| `fly_head` | select | `up` | `auto` `right` `left` `up` `down` | 1.0.8. Head direction in `fly_picture` (a wingspan is longer than the body, so `auto` is unreliable for birds). |
| `ripples` | switch | `yes` | | Pointer rings; they push what floats. Only on water, never above a lake's shore line; flat ovals on a lake. |
| `reaction` | select | `flee` | `flee` `follow` `ignore` | What the creatures do with the pointer. |
| `pebble` | switch | `yes` | | Click / tap drops a big ring that scatters them. |
| `parallax` | slider | `0.3` | 0–1 | Floor shifts against the surface with the pointer (not on touch). |
| `quality` | select | `auto` | `auto` `high` `medium` `low` | Drawing-size cap (2 / 1.5 / 1 × pixel ratio); auto = low on phones and weak devices. Also drops by itself when frames are slow. |
| `priority` | switch | `yes` | | Eager + fetchpriority high on the picture. `no` below the fold. |

## Behaviour
- The `<img class="sc-living__img">` is the picture first (LCP, SEO, no-JS, no WebGL, reduced motion, context loss). The canvases fade in over it (`.is-living-live`); `.is-living-still` = staying on the picture.
- Layer modules load on demand from the element's `static/js/`: `ls-koi.js`, `ls-pads.js`, `ls-fall.js`, `ls-sea.js` (registered with `window.upwLiving.define(name, factory)`; a factory returns `{ update(dt), draw(ctx), shadow(ctx), resize() }`, or for a creature drawn in WebGL `drawGL(gl, isShadow)`, which renders into the scene's body / shadow targets that the water then bends). A scene starts when it is within 300 px of the screen, pauses off screen and when the tab is hidden.
- `window.upwLivingScan(ctx)` starts scenes added later (AJAX, builder preview).
- Page speed (1.0.3): boot waits for `load` + `requestIdleCallback` (timeout 2.5 s); the main picture is fetched as a Blob and decoded with `createImageBitmap` (`imageOrientation:'flipY'`, capped at 1280 px wide on low quality / 2560 on high) because a bitmap or upload from an `<img>` decodes on the main thread (~400 ms on a throttled phone). Koi photos are `img.decode()`d first; one texture per photo per WebGL context, at most one built per 50 ms; the pad shades bake one per task. Low quality (Auto on phones / weak devices) starts at `scaleDown 0.75` and draws every other frame (30 fps). Measured on a koi-pond hero: mobile TBT with the scene = TBT with it blocked (~100 ms).
- 1.0.4: before a scene is built, a blob Worker asks an `OffscreenCanvas` WebGL context for its renderer (once per page; `null` when it cannot tell → `start()` checks on the page). A software renderer (`/swiftshader|llvmpipe|softpipe|software|basic render/i`, which is what PageSpeed's lab uses) leaves the scene on its picture (`.is-living-still`), with no WebGL context made on the main thread. In `frame()`, two frames over 50 ms drop to `scaleDown 0.5`; two more → `giveUp()` (stop, `is-living-still`, lose the context).

## Ready-to-use example
```json
{ "type":"simple", "shortcode":"living_scene", "_items":[], "atts":{
  "design":"koi_pond", "placement":{ "mode":"background" },
  "count":5, "koi_colours":"mixed", "floater_count":7, "reaction":"flee" } }
```
A dive-centre hero: `{ "design":"sea_shoal", "placement":{ "mode":"background" }, "count":7 }`. A resort at night: `{ "design":"night_shore", "placement":{ "mode":"background" }, "glow_colour":"#5cf2ff" }`. A winter hero for a lodge: `{ "design":"snowy_cabin", "placement":{ "mode":"background" }, "fall_amount":1.3, "wind":0.2 }`. Your own lake photo: `{ "design":"blossom_lake", "image":{…}, "surface_line":"55" }`. A logo made of light: `{ "design":"gold_face", "gold_picture":{…logo…}, "gold_cycle":"once", "gold_x":50, "gold_height":45 }`.
