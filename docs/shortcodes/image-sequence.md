<!-- SPDX-License-Identifier: CC-BY-NC-SA-4.0 -->
# `image_sequence` — Image Sequence

A scroll-scrubbed image sequence (frame-by-frame "video from stills") — pins full-screen and plays with scroll, or scrubs as it passes the viewport. **Requires the `animation-engine` extension active** (without it the tag is unregistered and saved instances render empty). Leaf node: `{ type:'simple', shortcode:'image_sequence', _items:[], atts:{…} }` — plus the shared wrapper blocks (`common`, `fx`, `spacing`) documented in `README.md`. This file lists only the **shortcode-specific** atts.

## atts
| key | type | default | value shape / choices | what it does |
|---|---|---|---|---|
| `frames_source` | multi-picker | `{source:'upload'}` | see Notes | Where the frames come from (uploaded set, one zip, or numbered URL pattern). |
| `mode` | select | `'pin'` | `pin` `inview` `auto` `drag` | `pin` holds full-screen while scrubbing; `inview` scrubs as the element passes the viewport; `auto` plays on its own in a loop; `drag` lets visitors drag / swipe / arrow-key through the frames (360° viewer). |
| `fps` | slider | `24` | 4–60 | `auto` only: playback speed. |
| `loop` | select | `'loop'` | `loop` `pingpong` | `auto` only: restart at frame 1, or play back and forth. |
| `wrap` | switch | `'yes'` | `yes` `no` | `drag` only: `yes` joins the last frame to the first (full turn); `no` stops at both ends. |
| `pin_length` | slider | `2` | 1–6 (screens) | How much scrolling the sequence spans while pinned (higher = slower scrub). |
| `smooth` | switch | `'no'` | `yes` `no` | `pin` / `inview` only (AE 1.6.8+): glides to the scroll position and blends neighbouring frames; always rests on one whole frame. |
| `phone_frames` | upload | `''` | `{attachment_id, url}` of a `.zip` | Optional lighter set for screens up to 767 px (AE 1.6.8+); same rules as the `zip` branch. May hold fewer frames than the main set. |
| `still_frame` | select | `''` | `''` (automatic) `first` `middle` `last` | The one frame shown under reduced motion and without JavaScript (AE 1.6.8+). |
| `direction` | select | `'forward'` | `forward` `reverse` | Playback direction. |
| `fit` | select | `'cover'` | `cover` `contain` | Cover (fill, crop) vs contain (letterbox). |
| `height` | number | `520` | px (min 160) | Element height in every mode except `pin` (always full-screen). |
| `bg` | color-preset | `{predefined:'',custom:'#0b0f1a'}` | compact color object | Background color (`kind: bg`). |

## Ready-to-use example (the atts object)
```json
{
  "frames_source": {
    "source": "upload",
    "upload": {
      "frames": [
        { "attachment_id": "", "url": "https://example.com/frame_1.jpg" },
        { "attachment_id": "", "url": "https://example.com/frame_2.jpg" },
        { "attachment_id": "", "url": "https://example.com/frame_3.jpg" }
      ]
    },
    "pattern": { "url_pattern": "", "count": 60, "start": 1, "pad": 0 }
  },
  "mode": "pin",
  "pin_length": 2,
  "smooth": "no",
  "phone_frames": "",
  "still_frame": "",
  "direction": "forward",
  "fit": "cover",
  "height": 520,
  "bg": { "predefined": "", "custom": "#0b0f1a" }
}
```

## Notes
- Advanced tab (AE 1.6.8+): `css_id`, `css_class`, `custom_css` (`selector` = this element) and `element_position`, plus the Effects tab, all applied to the outermost element.
- Loading is automatic and gradual: the frame in view first, then, once the element is within about two screens, a spread over the sequence and the gaps after it. Nothing to set. For a film-like pour or spin set `smooth: "yes"`, give `phone_frames` about half the frames at about 540 px wide, and set `still_frame` to the frame that tells the story alone (often `last`).
- `auto` pauses off screen / on a hidden tab and shows a still frame under reduced motion. `drag`: one full-width drag = one pass through the frames, with a momentum glide; keys ← → (Shift = 10 frames), Home, End; it is focusable (`tabindex=0`, `role=img`). For a 360° product spin render frames around a full circle and keep `wrap: yes`.
- `frames_source` is a **multi-picker**: `{ "source": "upload"|"zip"|"pattern", "upload": {…}, "zip": {…}, "pattern": {…} }`. The safe generator emits both branches (defaulted) plus the active `source`.
  - `upload` branch → `frames` (multi-upload array of `{ attachment_id, url }`, in order — use evenly-sized images).
  - `zip` branch → `file` = `{ attachment_id, url }` of one `.zip` in the Media Library (the `attachment_id` is required). Its WebP / JPG / PNG / AVIF pictures play in natural order of their names; up to 600 frames, 8 MB each, 250 MB unpacked (filter `upw_frame_zip_limits`). Unpacked once into `uploads/unysonplus/sequences/<id>/`, again when the zip is replaced, and removed with the attachment. Make one from a model with the kit's `blender frames` / `blender_frames` (see `docs/blender.md`).
  - `pattern` branch → `url_pattern` (use `%d` where the frame number goes, e.g. `https://site.com/seq/frame_%d.jpg`), `count` (default `60`), `start` (first frame number, default `1`), `pad` (zero-pad digits, `0` = none; `4` → `frame_0007.jpg`). A URL pattern is best for long (100+) sequences.
- `bg` uses the **compact color-preset** shape `{ predefined, custom }`, NOT a raw hex string. See `README.md`.
