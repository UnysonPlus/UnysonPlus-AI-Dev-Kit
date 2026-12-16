<!-- SPDX-License-Identifier: CC-BY-NC-SA-4.0 -->
# Cinematic 3D shots with three.js (a recommended, optional skill)

For a showpiece hero or a video opener that should look **filmed** (sunrise, mist, sunbeams, lens blur, grain), we
recommend the MIT-licensed
[three.js cinematic skill](https://github.com/michaelheina/threejs-cinematic-skill-for-agents). It is **not bundled**:
the person installs it, and you ask before installing it for them.

```bash
git clone https://github.com/michaelheina/threejs-cinematic-skill-for-agents
cp -r threejs-cinematic-skill-for-agents/skills/threejs-cinematic-scenes ~/.claude/skills/
```

We read it through at commit `97cabb3` (2026-12-16): instructions only, no scripts, asks for no keys. Read a newer version
before trusting it. It suggests sending frames to outside image generators: do that only if the person agrees.

## Presets and native elements first

| The person wants | Use |
|---|---|
| A video, reel or animated hero built from text, pictures and 3D layers | Kinetic Scenes presets (`skills/kinetic-scenes`): they can edit it afterwards |
| A product to turn around, a room to walk through | Model Viewer, Explorable Scene (`docs/blender.md`) |
| A light animated backdrop | WebGL Object, the section backgrounds |
| A path-traced loop | `blender loop` |
| **One filmed-looking landscape or monument shot none of those can do** | **This skill, rendered to a video** |

Say so when you choose it: the result is hand-written code that the Studio cannot open or check.

## Never run it live on a page: render it

The full look (volumetric clouds and light, depth of field, motion blur) took about 0.9 s a frame at 1080p on a GTX
1660 Ti. A live page needs 0.016 s. Render an MP4 and a poster.

1. Make the scene a pure function of time: `window.shot(t, subframes)` draws time `t` and returns the frame. No clock, no
   `Math.random()` without a seed.
2. Open it in headless Chrome with `--use-angle=d3d11 --enable-gpu --ignore-gpu-blocklist --force_high_performance_gpu`.
   Without the last flag a PC with two graphics chips uses the slow one. Print `WEBGL_debug_renderer_info` to be sure.
3. Average **8 sub-frames** across half of each frame's time (motion blur), moving the camera by less than a pixel for
   each with `camera.setViewOffset`: that is also what smooths jagged edges. Pipe the frames to FFmpeg.
4. Look at stills at the start, middle and end **at full size** before rendering it all, then measure the brightness from
   frame to frame for flicker. 9 s at 24 fps, 1920 x 1080, 8 sub-frames: 3 min 21 s on that card.
5. Web copy: `ffmpeg -i master.mp4 -an -vf hqdn3d=2:1.5:4:4 -c:v libx264 -pix_fmt yuv420p -preset slow -crf 25 -movflags
   +faststart hero.mp4` (100 MB became 2.5 MB; film grain is what makes it big, so the light denoise matters). Poster =
   its first frame.

## Put it in the hero

Section or Flexbox `background` (see [`option-types/background-pro.md`](option-types/background-pro.md)):

```json
"video": { "source_mp4": { "attachment_id": 12, "url": "…/hero.mp4" }, "poster": { "attachment_id": 13, "url": "…/hero.jpg" },
           "loop": "no", "loading": "progress", "control_position": "bottom-right" }
```

- `loading: "progress"` = poster, progress ring, then play; `"click"` = the ring becomes a play button.
- `loop: "no"` unless the last frame matches the first. A cross-fade at the join shows words twice.
- Words over the picture need `overlay.gradient` behind them. Check the phone: a wide shot is cropped at the sides.

Person-facing page: `docs.unysonplus.com/animation-engine/cinematic-hero-video`.
