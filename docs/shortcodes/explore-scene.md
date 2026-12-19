<!-- SPDX-License-Identifier: CC-BY-NC-SA-4.0 -->
# `explore_scene` — Explorable Scene

A room or place modelled in Blender that visitors move through: the camera flies between the model's **named cameras** (stops), named objects are **clickable** (look from here, fly to a stop, card, link, event), and a **video plays on a named surface**. Lighting baked by the kit (`blender glb --bake`) is drawn unlit, so a rich room runs on a phone. **Requires the `animation-engine` extension (1.5.88+).** Leaf node: `{ type:'simple', shortcode:'explore_scene', _items:[], atts:{…} }` — plus the shared wrapper blocks documented in `README.md`.

**A download** (Shortcodes Library, Animation Engine group; source `UnysonPlus-Library/shortcodes/explore-scene/`). On a site without it, install it first: `describe_element` says so. Sites that used it before Animation Engine 1.6.24 keep it.

## Make the file first
`studio-cli blender glb <script.py|.blend> --bake --no-bake "Screen"` (MCP `blender_glb` with `bake: true`): one Cycles bake of every light into one 2048 px picture over all solid objects, cameras and names kept, Draco + WebP. `--bake-size 1024` for the phone file. In the script: **one camera per stop, named for the place**; **every clickable thing its own object**, named so one wildcard covers a set (`Seat-A1` … → `Seat-*`); a video surface needs UVs left→right, bottom→top; keep the lights (the bake uses, then removes them). Look at the preview (each camera as the page draws it). Guide: [`../blender.md`](../blender.md).

## atts
| key | type | default | value shape / choices | what it does |
|---|---|---|---|---|
| `model_url` / `model_file` | text / upload | `''` | URL, or `{ "attachment_id":"14371", "url":"https://…/scene.glb" }` (wins) | The scene GLB. Nothing renders without it (editors see a notice). |
| `phone_model` | text | `''` | URL | Lighter GLB under 768 px wide; same camera/object names. |
| `alt` | textarea | `''` | text | Description: `aria-label` of the canvas, and written into the page (hidden text, shown when 3D can't run). |
| `poster` | upload | — | image | Shown while loading and when 3D can't run. |
| `height` / `phone_height` | slider | `620` / `480` | 280–1200 / 240–900 px | Stage height (buttons mode; scroll mode is 100vh). |
| `stops` | addable-popup | `[]` | `[{ "camera":"Overview", "label":"The room", "caption":"…" }]` | Stops in order, first = start. `camera` = the Blender camera name (spaces/`_`/`-`/case ignored). Empty → an automatic overview. |
| `drive` | select | `buttons` | `buttons` `scroll` | Scroll: the stage sticks for `100vh + (stops-1) × travel × 100vh` and the scroll flies it (holds at each stop). Reduced motion → buttons. |
| `travel` | slider | `1` | 0.5–3 screens | Scroll per stop. |
| `flight` | slider | `1.6` | 0–4 s | Flight time across the scene (short hops scale down to 45%); 0 = cut. |
| `buttons` | select | `bottom` | `bottom` `top` `hidden` | Stop buttons (shown when 2+ stops). |
| `look_around` | slider | `20` | 0–60 ° | Drag to turn the view at a stop. |
| `parts` | addable-popup | `[]` | see below | Clickable objects. |
| `hover` | color-preset | `#ffd27a` | `{ "predefined":"", "custom":"#hex" }` | Highlight tint. |
| `list` | switch | `yes` | `yes` \| `no` | Keyboard buttons for parts named in full (hidden until focused). |
| `screens` | addable-popup | `[]` | `[{ "name":"Screen", "video_url":"https://…/film.mp4", "video_file":{…}, "loop":"yes", "click":"yes" }]` | Muted video on a named mesh, playing while on screen; `click` toggles pause. |
| `lighting` | select | `auto` | `auto` `baked` `studio` | `auto`: materials flagged by the bake (`upw_baked` extra) drawn unlit, the rest with a studio environment. `baked`: everything unlit (a GLB baked elsewhere). |
| `light` / `exposure` | slider | `1` / `1` | 0–3 / 0.3–2.5 | Studio light (unbaked objects). |
| `bg` / `text_color` | color-preset | `#0b0d12` / `#ffffff` | color | Background; caption + button text. |
| `rounded` | slider | `12` | 0–40 px | Corner radius. |
| `debug` | switch | `no` | `yes` \| `no` | Logs the cameras and object names to the console. |

### `parts` rows
`{ "name":"Seat-*", "label":"Seat {name}", "action":"view", "look":"Screen", "eye":1.15, "stop":"", "title":"", "text":"", "img":{…}, "url":"", "blank":"no", "event":"" }`
- `name`: object name; trailing `*` = prefix as written (`Seat-*` ≠ `Seats`). The OUTERMOST matching ancestor of the hit mesh is the part (a seat with its arms is one seat).
- `action`: `view` (camera to the part's centre at `eye` m above its bottom, facing `look`'s centre, or the scene's centre), `stop` (`stop` = camera name), `card` (`title`, `text` rich text, `img`), `link` (`url`, `blank`), `event` (`event` key), `none` (label only).
- `{name}` in `label`, `title`, `text` → the clicked object's name (`_` shown as spaces).

## Ready-to-use example
```json
{ "model_url": "https://…/cinema.web.glb", "phone_model": "https://…/cinema-phone.web.glb", "alt": "A 48-seat cinema with six rows facing a large screen.",
  "poster": { "attachment_id": "14373", "url": "https://…/poster.jpg" }, "height": 640,
  "stops": [ { "camera": "Overview", "label": "The room", "caption": "Click a seat to see the screen from it." },
             { "camera": "Front row" }, { "camera": "Back row" } ],
  "parts": [ { "name": "Seat-*", "label": "{name}", "action": "view", "look": "Screen", "eye": 1.15 },
             { "name": "Screen frame", "label": "About the screen", "action": "card", "title": "The screen", "text": "11 metres wide." } ],
  "screens": [ { "name": "Screen", "video_url": "https://…/film.mp4", "loop": "yes", "click": "yes" } ] }
```

## Page hooks
- Go to a stop: a link `#scene-stop:<camera or label>`, any element with `data-scene-stop="<name>"` (+ `data-scene="<element id>"` with several scenes), or `window.upwExploreScene.go(name[, el|id])`.
- Every stop and click dispatches `upw:explore-scene` on `window`, `detail: { scene, type: 'stop'|'click'|'event', name, part }`.

## Notes
- three.js r186 (`static/js/vendor/explore-three.min.js`, ~200 KB gzipped) is injected only when a scene nears the viewport; Draco uses Model Viewer's local decoder (`fw_shortcode_explore_scene_three_src` / `fw_shortcode_explore_scene_draco_location` filters).
- A 16:9 camera keeps its horizontal view on narrow screens (the vertical FOV widens up to 100°).
- Reduced motion: cuts instead of flights, videos show their first frame until clicked, scroll mode becomes buttons. No WebGL2: poster + the description and captions as text.
- The scene is one section of a page, never the site. No booking logic: listen for the events.
- Not this element: a single product to turn → `model_viewer`; a product turning on scroll from frames → `image_sequence`; an animated 3D hero video → `blender loop` + a Section background.
