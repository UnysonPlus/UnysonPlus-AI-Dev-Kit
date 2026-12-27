<!-- SPDX-License-Identifier: CC-BY-NC-SA-4.0 -->
# `webgl_object` — WebGL Object

A real-time WebGL element (Three.js) — a refractive 3D object or a full-screen shader, reacting to the pointer and (optionally) scroll. **Requires the `animation-engine` extension active** (without it the tag is unregistered and saved instances render empty). Leaf node: `{ type:'simple', shortcode:'webgl_object', _items:[], atts:{…} }` — plus the shared wrapper blocks (`common`, `fx`, `spacing`) documented in `README.md`. This file lists only the **shortcode-specific** atts.

## atts
| key | type | default | value shape / choices | what it does |
|---|---|---|---|---|
| `style_preset` | multi-picker | `{preset:'glass'}` | see Notes | The look (a 3D object or a full-screen shader) + that preset's controls. |
| `scale` | slider | `1` | 0.5–1.6 | Object size. |
| `placement` | multi-picker | `{mode:'inline'}` | see Notes | Inline element (reveals `height`) vs Section background. |
| `color_a` | color-preset | `{predefined:'',custom:'#6aa6ff'}` | compact color object | Primary color / object tint (`kind: bg`). |
| `color_b` | color-preset | `{predefined:'',custom:'#b388ff'}` | compact color object | Secondary color — reflections + gradient background (`kind: bg`). |
| `background` | select | `'gradient'` | `transparent` `solid` `gradient` | Canvas background. |
| `bg_color` | color-preset | `{predefined:'',custom:'#0b0f1a'}` | compact color object | Solid background color (`kind: bg`), used when `background: solid`. |
| `auto_rotate` | slider | `0.3` | 0–1 | Auto-rotate speed. |
| `noise_amount` | slider | `0.45` | 0–1 | Surface wobble / deform amount. |
| `noise_speed` | slider | `0.5` | 0–1 | Wobble speed. |
| `scroll_link` | switch | `'yes'` | `'yes'` \| `'no'` | Rotate / scale as the page scrolls. |
| `pointer_follow` | switch | `'yes'` | `'yes'` \| `'no'` | Follow the pointer. |
| `pointer_strength` | slider | `0.5` | 0–1 | Pointer influence. |
| `parallax` | slider | `0.3` | 0–1 | Parallax amount. |
| `quality` | select | `'auto'` | `auto` `high` `low` | Render quality (auto drops to low on weak GPUs). |
| `dpr_cap` | select | `'2'` | `1` `1.5` `2` | Pixel-ratio cap on high-DPI screens. |
| `poster` | upload | `''` | media object | Fallback image (no-WebGL / reduced-motion). |

## Ready-to-use example (the atts object)
```json
{
  "style_preset": {
    "preset": "glass",
    "glass": { "ior": 1.45, "iridescence": 0.3 }
  },
  "scale": 1,
  "placement": { "mode": "inline", "inline": { "height": "520" } },
  "color_a": { "predefined": "", "custom": "#6aa6ff" },
  "color_b": { "predefined": "", "custom": "#b388ff" },
  "background": "gradient",
  "bg_color": { "predefined": "", "custom": "#0b0f1a" },
  "auto_rotate": 0.3,
  "noise_amount": 0.45,
  "noise_speed": 0.5,
  "scroll_link": "yes",
  "pointer_follow": "yes",
  "pointer_strength": 0.5,
  "parallax": 0.3,
  "quality": "auto",
  "dpr_cap": "2",
  "poster": ""
}
```

## Notes
- `style_preset` is a **multi-picker**: `{ "preset": "<slug>", "<slug>": { …that preset's controls… } }`. Saved shape stores every preset's sub-group (`preset` selects the active one); the safe generator emits all branches defaulted plus the active one.
  - **3D Objects:** `glass` (`ior` 1.45, `iridescence` 0.3), `metal` (`metalness` 1, `roughness` 0.15), `sphere` (`roughness` 0.6), `particles` (`particle_count` 4000, `particle_size` 0.02; shape change on scroll: `morph` yes/no (no), `morph_to` a formation (galaxy), `morph_then` none or a formation (none), `morph_start` 0-95 (25) and `morph_end` 5-100 (75) as % of the element's travel up the screen, `morph_scatter` 0-2 (0.6); reduced motion keeps the first shape), `image_particles` (`image`, `grid_density` 120, `point_size` 6, `repel` 0.5, `radius` 0.35, `drift` 0.4, `jitter` 0.015).
  - **Shaders (full-screen):** `gradient_mesh` (`blend_speed` 0.4, `grain` 0.15), `plasma` (`scale` 3, `flow_speed` 0.5, `contrast` 0.6), `aurora` (`band_count` 3, `drift_speed` 0.4, `softness` 0.5), `fluid` (`viscosity` 0.5, `splat_strength` 0.6), `dots` (`dot_style` `dot`/`halftone`, `grid_density` 40, `dot_size` 0.5), `image_distort` (`image`, `strength` 0.3, `hover_only` `'yes'`), `image_transition` (`images` multi-upload → `imageUrls`, `transition` fade/ripple/liquid/displace/wave, `interval` 3.5, `duration` 1.2, `strength` 0.6), and since Animation Engine 1.5.80 `pixel_glow` (`cell_size` 22 px, `glow` 0.6, `speed` 0.4: a square pixel grid lit by rolling waves, twinkles and a pointer halo; Colour A the dark grid, B the glow), `black_hole` (`hole_size` 0.16, `spin_speed` 0.4, `disc_glow` 0.7: a dark core with a tilted spinning disc, a photon ring and lensed stars; A the hot inner disc, B the outer) and `clouds` (`coverage` 0.5, `drift_speed` 0.3, `softness` 0.5: three drifting cloud layers with pointer parallax; A the sky, B the shadow tint).
  - **Image effects (your photo or video)**, since 1.5.80. Each has `image` (upload, the picture; also the poster and, through its alt text, the element's `aria-label`) and `video` (upload, `.mp4`/`.webm`, optional: plays muted and looping in place of the picture once it has data, pauses off screen). The picture is fitted like `object-fit: cover`.
    - `image_fluid` — `strength` 0.5, `brush` 0.5, `linger` 0.5 (how long swirls take to settle), `auto` `'yes'` (a slow figure-of-eight stroke when nobody is pointing, which is what phones see). The pointer's movement pushes a small velocity field that carries the picture's pixels.
    - `image_smear` (since 1.6.39) — `strength` 0.6, `width` 0.5, `settle` 0.5 (higher = sharp again sooner), `auto` `'no'` (only the string `'yes'` turns on the idle stroke). Same velocity field as Fluid but barely carried along, so it streaks rather than swirls; each pixel is averaged (24 jittered samples) along the field's direction. Inline image effects set `touch-action: pan-y`, so a sideways finger drag works Fluid/Smear while vertical swipes still scroll.
    - `image_ripple` — `strength` 0.6, `ring_size` 0.5, `speed` 0.5, `rain` `idle` (drops by themselves when nobody is pointing) / `always` / `off`. Rings follow the pointer's path; a press or tap makes a bigger one. Up to 12 run at once.
    - `image_halftone` — `dot_size` 10 px, `ink` `photo` (dots in the picture's colours on black, big where bright) / `ink` (Colour A dots on Colour B paper, big where dark), `lens` 140 px (the real photo shows in a circle under the pointer; 0 = off), `motion` 0.3 (a gentle dot pulse).
    - Reduced motion: one still frame (the plain picture for Fluid, Smear and Ripple, the dots for Halftone); a video shows its first frame.
  - **3D Scenes (scroll-driven):** Phase 2 scroll-scrubbed camera scenes. Each `images` multi-upload → the view resolves to `imageUrls`. All three are unlit `THREE.Group`s of `MeshBasicMaterial` planes (not shader presets, not GSAP triggers) sharing one path: `isScenePreset()` makes `initOne` skip the env/lights; each build returns a **`scene3d`** `{ fog:{near,far}|null, initCamera(cam), frame(cam,prog,t,px,py) }`; `initOne` calls `initCamera` + adds `THREE.Fog`, and the generic `renderFrame` scene branch computes `prog` from the shared scroll-progress (`scrollLink`) and calls `frame()`. Disposed via `built.cleanup`.
    - `image_tunnel` — `arrangement` `corridor`/`spiral`/`center`, `density` 14, `spacing` 3.2, `spread` 1.7, `plane_size` 1.5, `fog` 0.6. Planes recede on −Z; camera dollies forward (`startZ → startZ−travel`).
    - `gallery_dolly` — `count` 8, `rows` `'1'`/`'2'`, `spacing` 2.6, `depth` 3 (wall distance), `curve` 0.35 (concave arc), `plane_size` 1.6, `fog` 0.35. Planes on a curved wall; camera glides along `x` panning in the travel direction.
    - `product_orbit` — `radius` 1.4 (ring), `distance` 3.8 (camera outside the ring), `sweep` 300° (orbit over scroll), `tilt` 0.15, `plane_size` 1.6, `fog` 0.3. Planes face outward on a ring; camera orbits the centre looking at origin. **3D model (optional):** `model` (upload, `.glb`/`.gltf`, Draco ok) puts a model at the centre: centred and scaled so its longest side = `model_size` (slider 0.5–4, default 1.8), lit by a RoomEnvironment (PMREM) + hemisphere + key light + a rim light in the secondary colour; `model_spin` (0–2, default 0) adds a slow turn on top of the scroll orbit (none under reduced motion). With a model, `images` is optional (they ring the model; leave empty for the model alone). The loader (`static/js/vendor/webgl-gltf.min.js`, ~50 KB: three r149 GLTFLoader + DRACOLoader + RoomEnvironment on the same global `THREE`) loads only when a model is set; the Draco decoder is Model Viewer's copy (filter `fw_shortcode_webgl_draco_location`). For the model alone, lower `distance` (camera sits at `radius + distance`) and set `fog` 0. Use Model Viewer instead for drag-to-turn or exploded parts.
  - Reuse the per-page WebGL budget (`MAX_LIVE` 8), mobile/low-power throttle and poster/CSS fallback.
- `placement` is a **multi-picker**: `{ "mode": "inline"|"background", "inline": { "height": "520" } }`. `inline` reveals a `height` (px) field; `background` reveals nothing — the parent Section's Min Height sizes the canvas.
- Switch atts store the string `'yes'`/`'no'`, not booleans.
- Colors use the **compact color-preset** shape `{ predefined, custom }`, NOT a raw hex string (the view resolves the preset/custom value to a real hex for Three.js). See `README.md`.
