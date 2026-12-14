# Blender: models and shots for Kinetic Scenes and web pages

`studio-blender.mjs` runs Blender in the background on an agent's bpy script and turns the result into a scene layer.
No window, no add-on, no server to start. (The official Blender connector is the tool for live, hands-on Blender work;
this is the pipeline into Kinetic Scenes.)

| CLI | MCP tool | Output |
|---|---|---|
| `blender model <script.py> [--out x.glb] [--project p] [--name]` | `blender_model` (`script` or `script_path`, `out`, `project`, `name`) | GLB, a `model` layer (`kind: gltf`), stats, a 4-view preview PNG (returned to the agent as an image) |
| `blender render <script.py> [--seconds 4 --fps 30 --width 1080 --height 1080] [--out x.webm] [--project p]` | `blender_render` (same plus `seconds`, `fps`, `width`, `height`) | transparent WebM (VP9, alpha), a `video` layer, a preview of 4 frames |
| `blender import <file> [--objects "A,B"] [--out x.glb] [--project p] [--name]` | `blender_import` (`file`, `objects`, `out`, `project`, `name`) | the same as `blender_model`, from a `.blend` or a GLB, glTF, FBX, OBJ, STL, PLY or USD file |
| `blender still <scene.json> --layer <id> [--project p] [--samples 96]` | `blender_still` (`scene_path`, `layer_id`, `project`, `samples`) | a path-traced still of a 3D layer at the scene's still frame (transparent WebP), saved on the layer as `still` / `stillAt` |
| `blender frames <script.py or model file> [--frames 48 --width 1000 --height 1000 --turn 360 --elevation 14 --margin 1.08 --quality 82 --animation] [--out x.zip]` | `blender_frames` (`script` / `script_path` or `file`, `frames`, `width`, `height`, `turn`, `elevation`, `animation`, `quality`, `out`) | a `.zip` of numbered transparent WebP pictures for the WordPress **Image Sequence** element, and a preview of 4 frames |
| `blender glb <script.py or model file> [--out x.glb] [--max-texture 2048] [--no-draco] [--no-webp] [--cameras] [--objects "A,B"] [--bake --bake-size 2048 --bake-samples 256 --bake-exposure 1 --no-bake "Screen"]` | `blender_glb` (`script` / `script_path` or `file`, `out`, `max_texture`, `draco`, `webp`, `cameras`, `objects`, `bake`, `bake_size`, `bake_samples`, `bake_exposure`, `no_bake`) | a compressed **web GLB** for the WordPress **Model Viewer** element that keeps every object's name (its Parts tab takes it apart), the list of parts, and a preview (assembled, then each part on its own layer). With `--bake`: the lighting baked into one picture and the cameras kept, for the **Explorable Scene** element; the preview is each camera's view |
| `blender loop <script.py or model file> [--seconds 8 --fps 30 --width 1920 --height 1080] [--swing 25] [--animation --crossfade 0.5] [--align left\|center\|right] [--elevation 12 --margin 1.15] [--background "#0d181a"\|picture\|transparent] [--no-webm] [--crf 23] [--out x.mp4]` | `blender_loop` (`script` / `script_path` or `file`, `mode` spin / swing / animation, `swing`, `seconds`, `fps`, `width`, `height`, `elevation`, `margin`, `align`, `background`, `crossfade`, `webm`, `out`) | a seamless **looping hero video**: `x.mp4` (H.264), `x.webm` (VP9) and `x-poster.jpg`, for a WordPress **Section background video**, and a preview of 4 moments |

## Frames for the Image Sequence element

`blender frames` turns a model full circle (or plays its own animation with `--animation`) and zips the pictures. On the
site: Image Sequence, **Frames from: A zip of frames**, **Mode: Drag to turn** (or Autoplay, or a scroll mode).

- The model turns about its middle under a still camera and lights, sized so it never leaves the picture. A bpy script
  adds no camera (it is ignored) and can add its own lights (then the kit's are left out).
- It turns clockwise seen from above, so on the page the front follows a drag to the right. A full turn has no repeated frame at the join.
- 36-72 frames suit a turn; 60 frames at 1000 x 900 of a simple product came to 1 MB and took about 4 minutes (Eevee,
  GTX 1660 Ti). Try `--frames 8` first and look at the preview.
- Pictures are see-through: the element's Background colour shows behind them.

## A web GLB for Model Viewer (and its Parts tab)

`blender glb` exports a model for a web page, not for a Kinetic Scene (a 3D layer still comes from `blender model` /
`blender import`, which centre and size it and do not compress it, because the Kinetic Scenes player does not decode
Draco). What it does:

- **Names and hierarchy stay.** Every object keeps its name and parent, so Model Viewer's Parts tab can move the
  top-level objects (skipping a single wrapper empty, the same rule the element uses) and its glass setting can find
  the glass by name. Its real size is kept: AR shows it life-size.
- **Modifiers are applied** (bevels, mirrors, arrays), animations are kept, lights are dropped, cameras are dropped
  unless `--cameras` (named cameras are the camera stops of an explorable scene, roadmap 12l).
- **Compressed:** Draco geometry (level 6; positions 14 bits, normals 10, UVs 12) and WebP textures, every texture
  scaled to at most `--max-texture` px (2048; 1024 for a lighter file; 0 keeps them). Model Viewer decodes Draco with a
  copy of the decoder shipped in the plugin (Animation Engine 1.5.86+), so the page never calls a third party for it.
  `--no-draco` for a viewer that cannot decode it.
- **Parts report:** the parts it found (name, triangles), with warnings for Blender's default names (`Cube.001`:
  rename them for what they are), a model that is one part (keep the pieces as separate objects; don't join them),
  more than 150,000 triangles, or a file over 5 MB.
- **Preview:** the model assembled, then each part lifted onto its own layer, which is how the Parts tab takes it
  apart when no rows are set. Transmission glass is drawn see-through, as Model Viewer shows it.

Measured: the 16-part watch made in Sculta went from 285 KB to 54 KB with every part and name kept (about 35 s).
On the site: upload the GLB to the Media Library (Animation Engine allows `.glb`), add a Model Viewer, then its
**Parts** tab (rows of part names and levels; the names come from this report).

## A baked scene for the Explorable Scene element

`blender glb --bake` makes a room or a place that visitors move through on a page (the **Explorable Scene** element,
[`shortcodes/explore-scene.md`](shortcodes/explore-scene.md)): its Blender cameras become the element's stops, and its
named objects become clickable.

- **What the bake does:** every light (lamps, the world, glowing materials, bounced light) is rendered by Cycles into
  ONE picture spread over all the solid objects (a shared Smart UV layout, `BakeUV`), and every baked object gets one
  material showing it, flagged `upw_baked` (a glTF extra). The page draws those unlit: rich light at no cost on a
  phone. The lights are then removed; the cameras are kept (`--bake` implies `--cameras`).
- **Not baked:** objects named in `--no-bake` (a list; `*` ends a prefix) keep their own material, for a screen that
  will play a video or a TV; see-through materials (transmission, alpha under 1, Blended) are skipped by themselves.
- **Before the bake** each baked object is made single-user (a linked copy needs its own light, so hundreds of
  Alt+D copies make a bigger file), converted to a mesh with its modifiers applied, and its scale applied.
- **Speed:** all baked objects are joined into one stand-in for a single Cycles pass (Cycles otherwise starts over for
  every object: 102 objects took 9 minutes one by one and 10 seconds joined), on the graphics card when there is one
  (OptiX, CUDA, HIP, Metal, oneAPI). The demo cinema: 1024 px at 64 samples in 10 s, 2048 px at 256 samples in 50 s
  on a GTX 1660 Ti.
- **Options:** `--bake-size` 512 / 1024 / 2048 (default) / 4096; `--bake-samples` (256); `--bake-exposure` (default
  automatic: exposure 1, as lit in Blender, unless the scene's average lit brightness is far too dark to read, then it
  is lifted up to 4×). The light is rolled off rather than clipped, and encoded for the screen.
- **The script:** one camera per stop, named for the place (`Overview`, `Front row`); every clickable thing its own
  object, named so one wildcard covers a set (`Seat-A1`… → `Seat-*`); a video surface with UVs that run left→right,
  bottom→top; the lights in the scene. Worked example: `test-sites/blender-12l/cinema.py` in the workspace (a 48-seat
  cinema with a screen, wall lights and four cameras).
- **Phones:** make a second file with `--bake-size 1024` for the element's *Lighter file for phones*.

## A looping hero video for a Section background

`blender loop` renders the model on a transparent film, lays it on the background and encodes a loop:

- **Modes:** `spin` (default) turns it full circle in exactly the video's length, so the last frame leads into the
  first with no jump. `--swing 25` sways it 25 degrees each way on a sine (also seamless); the picture is fitted to the
  sway, not a full turn, so a long model (a watch with its strap) can fill far more of the frame. `--animation` plays the
  script's or file's own animation over the video's length; add `--crossfade 0.5` when it does not end where it starts
  (its last half second is blended into its first, and the video is that much shorter).
- **Placement:** `--align right` puts the object's middle at 70% of the width (`left`: 30%) and fits it in the room
  left, so the hero's heading and button sit on the other side. `--elevation` is the camera's height in degrees (12;
  30-40 shows the top of a flat object such as a watch face), `--margin` the room around it (1.15).
- **Background:** a colour (`#0d181a`, default), a picture file (scaled to fill and cropped: the site's own wall or
  photo), or `transparent` (a WebM with alpha only; no MP4, which cannot carry alpha).
- **Files:** `x.mp4` (H.264, `--crf 23`, faststart, no sound), `x.webm` (VP9, CRF + 10) unless `--no-webm`, and
  `x-poster.jpg` (the first frame). Warns over 8 MB.
- **Time:** Eevee at 1920 x 1080 took about 0.6 s a frame on a GTX 1660 Ti (8 s at 30 fps: 2.5 minutes; the MP4
  was under 1 MB for the watch). Try `--seconds 2 --fps 12 --width 960 --height 540` first and look at the preview.

On the site: a Section's **Background > Video**: the MP4, the WebM and the poster. The video always plays muted, inline
and looping; visitors who ask for less motion see the poster instead (shortcodes 1.16.66+), so always upload it.

## Finding Blender

`BLENDER` env, then the newest 4.x (else the newest) `Blender Foundation/Blender */blender.exe` (Windows), `/Applications/Blender*.app` (macOS),
`/opt` or `/usr/local` (Linux), then `blender` on the PATH. Blender 4.2+ (Eevee Next). Runs
`blender -b --factory-startup --python-exit-code 4 --python <wrapper>`.

## The wrapper

1. Deletes every object of the factory scene.
2. Defines `REPORT = {}` and `hex_color('#RRGGBB', alpha=1)` (sRGB hex to linear RGBA).
3. `exec`s the agent's script from a string (indentation-safe). A Python exception prints `UPW_SCRIPT_ERROR` with the
   traceback's last 3,000 characters; the tool throws it, so the agent sees the line and the error.
4. **Model:** gathers mesh-like objects (mesh, curve, surface, metaball, text) and empties; fails if there is no mesh.
   Parents the top-level ones to an empty "Model" that centres the evaluated world bounds and scales the largest side to 2.
   Counts evaluated triangles. Exports GLB (`export_apply`, `export_yup`, no cameras or lights, animations kept).
   Renders 4 views at 512 px (front 0°/12°, three-quarter 40°/22°, side 90°/10°, above 200°/48°, distance 4.3) with
   Eevee, a transparent film, Standard view transform, world strength 0.3, and a 3-light area rig (key 500, fill 150,
   rim 350) unless the script added lights. Warnings: more than 150,000 triangles, more than 6 MB.
5. **Render:** fps and frames (seconds x fps from frame 1, unless the script sets `REPORT['keep_frames'] = True` and its
   own range); Eevee, transparent film, Standard view; adds a camera framing the bounds (2.2 x size back, 0.6 x up) if
   there is none, a world at 0.3, the light rig. PNG frames go to ffmpeg:
   `libvpx-vp9 -pix_fmt yuva420p -crf 30 -b:v 0` (alpha kept; ffprobe shows `alpha_mode=1`).

Previews are 2-column contact sheets on #3a3f47, 480 px per tile.

## Path-traced stills

`studio-still.mjs` (`pathTracedStill`, endpoint `POST /studio/still`, MCP `blender_still`, CLI `blender still`): a glTF
3D layer rendered in Cycles at the scene's still frame (`playback.posterTime`), lined up with the live layer.

1. The scene opens in the kit's player (`pageHtml`, the first breakpoint at 1,920 px); at the still frame it reads the
   layer's 3D state (`P.modelState(id)`, player 0.0.75+) and the size of its box.
2. `blenderStill` imports the GLB and rebuilds the player's transform chain in Blender (normalise: largest side 1,
   centred; the resting pose; the 3D state, three.js Euler order YXZ), converting three.js's y-up axes to Blender's
   z-up (`C = (x, -z, y)`). The camera is the player's: 22° vertical lens, the same fitting distance (the posed object's
   half extents measured as three's `Box3.setFromObject`, 80% of the box, the 35% canvas bleed), the orbit, tilt and
   dolly. Lights: a soft grey world plus key, fill and rim area lights, Standard view transform.
3. Cycles on the graphics card (OptiX, CUDA, HIP, Metal or oneAPI; the processor otherwise), denoised, 96 samples, a
   transparent film the size of the layer's 3D canvas (twice its on-screen size, no side over 1,600 px), then WebP with
   alpha through ffmpeg (about 20-100 KB).
4. The layer gets `still` (a data: URL, or `media/<layer>-still.webp` with a project; beside the scene file from the
   CLI / MCP without one) and `stillAt`.

The player shows `still` instead of the live 3D when stills are on (`P.showStills(true)`, which the cover image step of
a video export and the Studio's Chrome export call) and for reduced motion. Tested: the live layer and the still at
the same moment match in outline and position (a mug on a coaster with a resting pose and an orbit); 10-40 s on a
GTX 1660 Ti. glTF only (3D text, shapes, logos and devices are built by the player).

## Working in a live Blender window

For hands-on work (the person watches the model take shape in an open Blender and adjusts it), use **Blender's own MCP
connector** (`projects.blender.org/lab/blender_mcp`, GPL-3.0; an add-on inside Blender plus a small server the AI client
starts; tools such as `execute_blender_code`, `get_screenshot_of_window_as_image`, `render_viewport_to_path`,
`search_api_docs`). The person installs it; the kit does not bundle it. The hand-off into a scene:

1. In the live session, save the file: `bpy.ops.wm.save_as_mainfile(filepath="…/lamp.blend")` (or export a GLB).
2. `blender_import` with that path (and `objects` to take only some, e.g. `["Lamp"]`). The kit opens it in a background
   Blender (the live window is untouched), leaves out objects hidden from render, cameras and lights, runs the model
   checks, exports the web GLB with four views and returns the 3D layer (into the project's `media/` with `project`).
3. Fix what the checks report in the live session, save, import again.

For an animated shot made live, render it with `blender_render` from a script, or render it in the live session to a
video and bring that in as footage.

`blender_import` also takes models from other tools and sites (GLB, glTF, FBX, OBJ, STL, PLY, USD): the same checks
apply. On import, the check welds duplicate vertices first (glTF splits them along seams, which would otherwise count
as holes), and skips the bevel note (an imported mesh has its bevels baked in). Tested with a saved .blend (a mug with
a hidden floor, a camera and a light: the mug and handle only), the same file with `--objects Handle`, and a GLB.

## Project option

`project` puts the file in the workspace project's `media/` (`addMedia`) and returns `media/<file>`; a project that
doesn't exist is created with an empty 16:9 scene. Without it, the absolute path is returned.

## Making good models (the checklist)

The model ends up as a GLB in a web 3D layer, lit by the player's studio light and turned by presets. Work in passes and
run the tool after the first one: a blockout that reads wrong is cheaper to fix than a detailed one.

1. **Real proportions.** Build at real size in metres (a mug 0.095 m tall, a phone 0.15, a chair seat 0.45, a door 2.05):
   the kit normalises the size, but proportions come from real measurements, not guesses.
2. **Silhouette first.** Primary forms (the body), then secondary ones (handles, buttons, panels), then edge detail. Run
   the tool after the primary pass and check the silhouette in all four views before adding detail.
3. **Modifier order:** Mirror, Array, Solidify, Boolean (exact solver; apply scale on both objects first), Bevel,
   Weighted Normal, Subdivision (only on topology that supports it, level 1-2). The kit applies the stack at export.
4. **Bevel every hard edge that would catch light.** A product with no bevels reads as computer-made. Bevel width about
   1% of the object's size for the main edges and 0.2-0.5% for panel lines, 2-3 segments, `limit_method = 'ANGLE'`
   (30°), and a Weighted Normal modifier (keep sharp) after it.
5. **Shading:** `shade_smooth()` for curved parts; for hard surfaces smooth by angle at 30-40°
   (`bpy.ops.object.shade_smooth_by_angle(angle=0.6)` in Blender 4.1+). Flat shading only for a low-poly look.
6. **Clean geometry:** merge by distance (0.0001), delete loose vertices and inside faces, recalculate normals outside.
   Closed parts stay closed: on the web faces are one-sided, so a hole shows an empty inside. A thin sheet gets Solidify.
   A hollow vessel (a mug, a bowl): delete the top face, then Solidify.
7. **Materials the web can carry.** The GLB keeps a Principled BSDF's plain values: Base Color, Metallic, Roughness,
   Alpha, Emission, Transmission, Clearcoat, Sheen, IOR, and image textures (with UVs). **Procedural textures (Noise,
   Voronoi, Wave, Brick, Checker, Color Ramp, Bevel and AO nodes) are dropped**: the web gets the plain value. Make
   variation with separate parts or material slots, vertex colours, or an image texture. Starting values:

   | Surface | Metallic | Roughness | Notes |
   |---|---|---|---|
   | Polished metal, chrome | 1 | 0.05-0.25 | |
   | Brushed metal, aluminium | 1 | 0.35-0.55 | |
   | Painted metal, plastic | 0 | 0.3-0.55 | the paint is the Base Color |
   | Glossy ceramic, lacquer | 0 | 0.1-0.25 | add Clearcoat for a deep shine |
   | Rubber, matte plastic | 0 | 0.7-0.9 | |
   | Wood | 0 | 0.5-0.7 | |
   | Fabric | 0 | 0.75-0.95 | Sheen 0.3-0.5 |
   | Glass | 0 | 0-0.05 | Transmission 1, IOR 1.45-1.5 |

   Avoid pure black and pure white base colours (they read flat): about `#111` and `#f2f2f2`. Neighbouring parts should
   differ in brightness, not only hue, so the object reads in greyscale. One or two materials for a simple prop, three to
   five for a hero object; name them `MAT_<surface>`.
8. **Web budget.** Under 100,000 triangles (the kit warns above 150,000); a product is usually 2,000-20,000. Bevel 2-3
   segments, not 8; Subdivision 1-2; textures 1,024 px or less; Decimate (planar for flat parts, collapse for organic
   ones) when it is heavy, then check the silhouette again.
9. **Look, then fix one thing at a time.** In the four views check: the silhouette reads from each angle, edges catch the
   light, nothing floats or pokes through, parts touch where they should, nothing flickers where two faces overlap, no
   dark inside-out patches, the proportions are right. Change one thing (shape, material or bevel) per run; three to
   five runs is normal.
10. **Animation** for a model: keyframe the objects (30 fps); for a loop, make the last key equal the first and set the
    F-curves cyclic. It plays on the scene's clock (player 0.0.51+) through `animation: { clip?, speed?, loop? }`.

Build in an empty scene; no camera or lights for a model; don't save or export (the kit does).

## The model checks

After export the kit checks the model and adds what it finds to the tool's warnings, next to the four views:

- **open edges** on a part with depth (a hole: its inside is invisible on the web);
- **inside-out parts** (a closed part whose normals point inwards: dark or see-through);
- **loose vertices** and **faces with no area**;
- **parts with no material** (plain white);
- **procedural texture nodes** in a material (dropped from the GLB);
- notes: **no Bevel modifier** on any part, **every face flat-shaded**.

Fix them in the script and run it again. Checked on a deliberately broken model (a box with a missing face, an inside-out
sphere with no material, a noise texture, nothing bevelled or smoothed: every check fired) and a clean bevelled mug (no
warnings), on Blender 4.2 and 5.3.

## Blender versions

The kit prefers the newest **4.x** when several Blender versions are installed: Blender 5's Eevee renders about three
times slower in the background (measured on a GTX 1660 Ti: 3.5 s a frame against 1.3 s on 4.2). Set `BLENDER` to use
a particular one. Both work: the kit picks Eevee's name for the version (`BLENDER_EEVEE_NEXT` in 4.2-4.x,
`BLENDER_EEVEE` from 5.0).

More Blender know-how: the open, MIT-licensed blender-skills pack (github.com/arjun988/blender-skills) has 94 skills
for live Blender work; it is an optional extra, not part of the kit.

Tested 2026-10-28 with Blender 4.2.3: a lamp (3 objects, 1,904 triangles, 115 KB) plays in a model layer with
`orbit-3d`; a 2 s bouncing-balls shot renders in 14 s and overlays a scene with true transparency.

Public page: docs.unysonplus.com/kinetic-scenes/blender. Roadmap: Phase 6, `p6-blender`.
