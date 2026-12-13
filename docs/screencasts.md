# Screencasts: recording Unyson+ demos for reels and tutorials

Real screen footage of the product working reads as genuine in a way generated graphics alone do not. Two kit
commands turn a short step list into a framed, captioned reel. Code: `assembled/UnysonPlus-Capture-Service/tools/
design-capture/studio-record.mjs` and `studio-screencast.mjs`. Lessons from making real videos with them: [making-videos.md](making-videos.md).

```
node studio-cli.mjs record steps.json --out rec            # rec/video.mp4 (2x) + rec/actions.json
node studio-cli.mjs screencast rec --format 9x16 --title "Build a page in a minute" --end "Unyson+" --cta "Free · link in bio" --music rec/music.mp3
node studio-cli.mjs render rec/screencast-9x16.json --out demo.mp4 --width 1080 --height 1920
```

## 1. Record (`record`)

A real Chrome, logged in off camera, runs the steps the way a person would: a visible cursor with click ripples, curved
eased mouse moves, letter-by-letter typing, real jQuery-UI drags. It records Chrome's own frame stream at **2x**
(`--force-device-scale-factor=2`: without the flag the stream is CSS-pixel size even with `deviceScaleFactor: 2`),
restarts the stream after each page load (the stream stops on navigation), and **cuts the loading out** (a WordPress
preview can take minutes to reach "network idle"; the recorder waits for `load` and drops the wait from the video).
Admin notices and the footer are hidden.

`steps.json`:

```json
{ "site": "http://localhost/sshots", "login": { "user": "admin", "pass": "admin" },
  "start": "/wp-admin/post-new.php?post_type=page", "viewport": [1600, 900], "scale": 2,
  "steps": [
    { "do": "wp.title", "text": "Summer Launch", "label": "Name your page" },
    { "do": "pb.addSection", "label": "Add a section" },
    { "do": "pb.add", "tab": "Content Elements", "element": "special_heading", "label": "Drag in a heading" },
    { "do": "pb.edit", "item": "Special Heading" },
    { "do": "pb.set", "field": "title", "text": "Summer is here", "label": "Type your words" },
    { "do": "pb.save" },
    { "do": "wp.saveDraft", "label": "Save the page" },
    { "do": "wp.preview", "label": "See it live" }
  ] }
```

- **Cursor:** `"cursor": { "style": "hand", "size": 3 }` in the spec draws an open hand that closes into a fist while the
  button is down (a drag reads as grabbing); `size` scales it (or the default arrow) for a phone-sized video.
- **Plain steps:** `click`, `dblclick`, `hover` (`target`), `type` (`text`, optional `target`, `clear`), `select` (`target`
  plus `option`, the visible text, or `value`: the cursor goes to the dropdown and the choice is made; a native list does
  not show in a recording), `press` (`key`),
  `drag` (`from`, then `to` a target or `by: [dx, dy]` pixels from the middle of `from`: a 3D ring, a slider, a map), `scroll` (`by` pixels, or `to` a target that ends `offset` px from the top of the screen, default 80, re-measured until it lands: stop on a section heading this way, since fixed jumps drift; `step`: pixels per wheel tick, default 6 = a slow read; 30-40 = a quick flick that drives a scroll-scrubbed section at a natural pace without speeding the footage up), `wait` (`ms`), `goto` (`path`, loading cut), `mark` (a labelled moment),
  `waitFor` (`target`, `state` visible|hidden|attached|detached, `keep` s kept on screen (default 2), `timeout` ms
  (default 600000): something slow, such as the AI panel building a page (`.upw-aip__undo` appears when it is done),
  shown for `keep` seconds and the rest cut), `upload` (`target` file input, default `input[type=file]`, `file` a path
  on this computer, optional `click` for the visible button the cursor goes to: a system file dialog never shows in a
  recording, so the file is set directly).
- **Targets:** a Playwright selector string, `{ "text" }`, `{ "role", "name" }`, `{ "label" }`, or a page-builder target
  `{ "pb": "tile" | "tab" | "item" | "field" | "save" | "first-field", … }`.
- **Unyson+ actions:** `wp.title`, `wp.saveDraft`, `wp.preview` (a draft's preview; admin bar hidden), `wp.publish` (publishes and waits for the confirmation), `wp.view` (the published page through its real link). Say "live" only after `wp.publish`: a draft preview is not live; `pb.tab` (`name`),
  `pb.addSection` (`kind`: Section, Bleed Section…), `pb.add` (`element`: the shortcode slug, e.g. `special_heading`,
  `button`; optional `tab`; drops into the last section), `pb.edit` (`item`: its name in the builder; one click opens its settings), `pb.set`
  (`field`: the option id, e.g. `title`, `overline`; without it, the first text field of the open settings), `pb.save`.
- **Builder facts these rely on:** tiles are `.builder-item-type` (jQuery UI draggables, so drags must be real mouse
  moves) holding `.fw-page-builder-thumb-shortcode--<slug>` (layout tiles have none: match their title); a section's drop
  zone is its inner `.builder-items` ("Drop elements here" is CSS, not text); an element's settings open on double-click
  in an `.fw-modal` with fields named `fw_edit_options_modal[<id>]`; its Save is `button.media-button.button-primary`
  (`.fw-modal` itself has no box, so `:visible` on it never matches).
- **Live Editor actions:** the page sits in a frame; a target with `"frame": true` (plus `text`, `css`, `role` or `label`)
  is looked for inside it. `le.select` (`text`: click an element on the page), `le.edit` (its toolbar's edit button: the
  same settings as the builder, then `pb.set` / `pb.save`), `le.device` (`name`: Desktop, Tablet, Mobile; the switch gets no
  caption), `le.save` (the editor's Save). Start at `/?page_id=<id>&fw-live-editor=1`.
- `label` names the step in the reel's captions; `about` (a sentence on what it does and why) is carried into
  `actions.json` for `narrate`. Each step can set `pause` (ms after it).
- **Timing:** Chrome's screencast sends no frames while the screen is still; each frame is held until the next (no cap:
  a 2 s cap once made the video seconds shorter than `actions.json`, every later zoom late), and the encode is cut at the
  true length with `-t` (the concat list repeats the last image, which otherwise took the previous duration again).
  `wp.publish` waits for its confirmation off camera.
- **Errors name the step** (`Step 15 (waitFor "They install"): …`), and a target that cannot be shown says why (its
  size, display, visibility). A page with a running animation never "holds still" for Playwright's scroll-into-view:
  after 4 s the recorder scrolls the target to the middle itself.
- **Pages that talk to the kit on this computer** (a Kinetic Scenes project, `?project=<name>`; the AI Assistant's
  local connection) work in a recording: a person's browser asks once to reach programs on the computer, the
  recording browser has no one to ask, so it is started with that check off. Without it the Studio fell back to its
  demo scene ("plays from the AI Dev Kit, which is not running"). In the Studio, target the transport's Play button as
  `button[title="Play (Space)"]`: a role-and-name "Play" also matches a preset tile.
- **Confirm and alert boxes are answered OK** ("Apply this preset?", "Are you sure?"), as the person in the demo would;
  `"dialogs": "dismiss"` in the steps file cancels them instead. They are the browser's own boxes, so they never show in
  the recording: say what was confirmed in the voice-over if it matters.
- **A settings field's id is its option id** (`pb.set` `field: "title"`, `"label"`), not the label shown. In the Live
  Editor, an element's settings can take several seconds to load on a busy server: put a `waitFor` on
  `[name="fw_edit_options_modal[<id>]"]` with `timeout: 60000` before `pb.set`. A picture field opens WordPress's
  media window on its **Upload files** tab: click `{ role: "tab", name: "Media Library" }` before picking.
- **Admin notices are hidden** (`HIDE`); to keep one on camera, out-rank it in `hide`:
  `.notice:has(#unysonplus-theme-btn){display:block!important}`.
- **A fresh-install demo** (plugin upload, theme, extensions): a click that loads a new page is followed by a `waitFor`
  on something of the next page (it restarts the frame stream). Extensions download from GitHub; when GitHub is slow,
  a test-only mu-plugin answering `pre_http_request` for `github.com/UnysonPlus/<repo>/archive/…` with a zip of the
  working copy keeps the take short. Several takes join into one recording folder (videos end to end, later actions
  shifted); look at Claude's reply in the AI panel before publishing: it can contain the account's email.

`actions.json`: `{ video, width, height, seconds, actions: [{ kind, label, t, end, rect }] }`, with times in the video
and `rect` in video pixels (where the click, typing or drag happened).

## 2. Frame it (`screencast`)

Writes `screencast-<format>.json` next to the recording (it refers to `video.mp4` and the music by file name; the
renderer serves local files itself). The camera arrives at each place a little before the action, holds through it,
and pulls back to the whole screen when the next action is more than about two seconds away; a click and the typing that
follows are one stop. Zoom: 1.5-3.4 in 9:16 (the screen is a band across the middle), 1-2.4 in 16:9; the view never
leaves the video. Each step label becomes a numbered caption pinned to the stage (once, in order; tab clicks, Save and
"Open its settings" are left out). Optional `--title` (2.6 s before, `--intro` to change), `--end` and `--cta` (3 s after), `--music`; brand: `--accent` (caption colour), `--bg` (an image behind the screencast), `--title-bg` / `--end-bg` (images for the opener and end card); `--voice voice.json` ([{ at: seconds in the recording or "intro", file, seconds, text }]: each line as a voice clip with a subtitle placed clear of the action).

- **Do not pin the background.** Pinned layers are drawn above the camera's layers, so a pinned full-stage background
  hides the screencast (this cost an evening). It is a large unpinned shape instead.
- `stills` can show a blank stage for a big screencast: it may take the picture before the video has loaded. Check
  with a short `render`.

## 2b. Voice-over and a written guide (`narrate`, `voice`, `guide`)

Code: `studio-narrate.mjs`. MCP: `screencast_narrate`, `screencast_voice`, `screencast_guide`.

```
node studio-cli.mjs narrate rec [--lang es] [--audience "…"] [--context "…"] [--intro "…"] [--outro "…"] [--out f.json] [--no-ai]
node studio-cli.mjs voice rec [--voice <id>] [--file narration.json]
node studio-cli.mjs guide rec [--title "…"] [--file narration.json] [--accent #00B295]
```

- **Steps** (`recordingSteps`): each labelled action once, in order (the caption skip list: tabs, Save, devices…), each
  with its window until the next step. **Budget** = floor((window − 0.4 s) × 2.5) words, minimum 3.
- **narrate:** frames at each step's moment (end + 0.4 s, before the next) with the target ringed → `askWithImages`
  (Claude Code reads them; the API inlines them) → `{ lines: [{ step, text }] }`; a second `askText` pass shortens lines
  over budget; any still over get `long: true` (the CLI says shorten it or lengthen that step's `pause`). Output
  `narration.json` (`narration.<lang>.json` with `--lang`): `{ lang, by, looked, lines: [{ step, label, at, until, text,
  say, words, budget }] }`; `at` = seconds in the recording, `"intro"`, or `"end"`; `say` = `spoken(text)` (Unyson+ →
  "Unisonplus"). No AI → the labels / `about` notes. **Hand the file to the person before voicing.** For a reel, rewrite
  it as the reel script (hook, brand only at the end) in the same shape.
- **voice:** each line through the running kit's `/studio/voice` alone (cached by text: unchanged lines are instant),
  `voiceCheck` on each (English only), writes `voice/line-NN.mp3` + `voice.json` (`[{ at, file, seconds, text }]`, the
  shape `screencast --voice` takes; `"end"` → the recording's length). `overruns` = lines past the next line's `at` (the
  last step's line: past the recording + 3 s, the screencast end card; the `"end"` line is not limited). Exit 1 on a
  failed check or an overrun. The recogniser transcribes "Claude" as "cloud" (respellings too): a name-only mismatch, so
  listen rather than reword.
- **guide:** `guide/step-NN.jpg` (1600 wide, ringed) + `guide.md` + `guide.html` (self-contained, light/dark, accent
  numbers); the narration's lines as step text. Frames are taken at least 0.5 s before the video's end (a seek into the
  last fraction returns no frame and no error); a missing frame is an error.
- Public page: `/kinetic-scenes/screencasts` (section "The voice-over and a written guide").

## 3. Screenshots (`shot`)

`node studio-cli.mjs shot shots.json --out shots`: sharp 2x PNGs of a page (or `full` page) or one `element` with `pad`,
logged in the same way as `record`. Annotations are drawn on the page itself: `highlight` (a ring), `callout`
(`{ target, text, side }`), `arrow` (`{ to, from: left|right|top|bottom|top-left… }`, ending just outside the target's
nearest edge) and `blur` (a list of targets). An element crop widens to take in its annotations. Optional `steps` (click,
type, hover, wait) set the page up first.

### Animated screenshots (`rows`)

To make a screenshot come alive (its option rows build in one after another, the one being talked about lifts off the
screen), give the shot a `rows` selector that matches every row:

```json
{ "site": "http://localhost/reels-demo", "login": { "user": "admin", "pass": "admin" }, "viewport": [1280, 1700],
  "shots": [{ "name": "panel", "path": "/wp-admin/themes.php?page=fw-settings",
              "element": ".postbox:has(.fw-backend-option):visible", "pad": 0,
              "rows": ".fw-backend-option:not(.fw-backend-option-type-hidden)" }] }
```

Beside `panel.png` it writes:

- `panel.rows.json`: `{ width, height, empty, rows: [{ x, y, w, h, label, file }] }`, each row's place **in % of the
  picture** and its label (the option's name). A row that holds other rows (a group) is replaced by its rows; a row
  mostly outside the picture is left out.
- `panel.row-N.png`: each row as its own picture.
- `panel.empty.png`: the same screen with the rows hidden, the real empty panel the rows build onto.

Build the scene from them: the empty panel as an image layer, then each row as an image layer placed by its % inside
the panel's box (`x = panel.left + row.x/100 × panel.w`, the same for y with the panel's height; `anchor: "top-left"`).
The panel's height in % of the stage is its width × (stage width ÷ stage height) ÷ (picture width ÷ picture height): on a 9:16
stage, a panel 92 wide of a 1588×3336 picture is 92 × 0.5625 ÷ 0.476 ≈ 109 tall.
Then animate:

- **Build in:** `slide` (`from: "bottom"`, `distance: 40`) on each row, 0.12–0.15 s apart; or `stack-in`.
- **Focus one row:** `spotlight` (dims the rest), `lift` (**Magnify**: it comes forward, larger, on a shadow, with an
  optional `ring` colour; keep `scale` near 1.08 for a full-width row, up to 1.25 for a small one) and `callout` (a
  labelled pill). Each stays until its Out clip; give the Out of `lift` the same `scale`.
- On a phone (9:16), make the panel nearly full width and let it run off the bottom: small rows are unreadable.

The Studio does the same in an image layer's **Animate this screenshot** settings (paste `rows.json` there, or let it
find the rows in the picture itself).

## 4. Into a project

`node studio-cli.mjs project rec/screencast-9x16.json --name "Product tour"` copies the scene and every file it uses
(video, voice, music, pictures) into the workspace project and prints the link that opens it in the Studio, where the
person previews and exports it. See [kinetic-workspace.md](kinetic-workspace.md).

## 5. In the Studio (without a project)

File > **New from a screencast…**: pick the recording's `video.mp4` and `actions.json` together; the Studio builds the
same scene (same rules, `apps/studio/src/lib/screencast.ts`, kept in step with `studio-screencast.mjs`), with the
camera keys editable on the Camera row.

## Framing rules

Close-ups 2.2-4x (9:16) or 1.2-2.6x (16:9); pull-backs between steps 1.6x; page changes show the whole screen. A target
wider than the view (a long text field) is framed on its left part, where the typing is. `--intro` sets the title's
length (to fit a first voice line under it).

## Renderer: local files

`render`, `stills` and `check` serve footage, pictures and sound given as file paths (relative to the scene file) from a
small built-in server that allows seeking and answers Chrome's private-network preflight
(`Access-Control-Allow-Private-Network`); a page from the web is otherwise refused files on this computer.

## A styled demo site

End demos on a real, designed site, not a bare theme. Recipe (the kit's own reels use it): clone a designed site to a
demo-only install (copy the files; dump and import the database into a new one; `wp search-replace` the old address
everywhere, **twice**: plain `http://old` and the page builder's escaped `http:\/\/old`, with `--all-tables-with-prefix`;
then once more including `guid`; delete `uploads/unysonplus/css/*.css` and `asset-optimizer/combined-*.css` so the
generated CSS rebuilds with the new address; check the rendered HTML has no old address left). Snapshot its database
and uploads, and reset to the snapshot before each recording: recordings publish and edit pages. Keep plugin and theme
files out of the snapshot so a reset never rolls back code.

## For good-looking demos

Use a styled demo site for anything that ends on the front end (the screenshots site has a bare theme). Keep a reel
to one task; give steps short, verb-first labels ("Drag in a heading"); for 9:16, act on things near each other so the
camera does not travel far.

## Voice-overs

Write the brand as **"Unisonplus"** in any text a voice speaks (Voicebox, Piper): spelled "Unyson+" or "Unyson Plus" it is
read wrongly. On screen it stays "Unyson+". Generate voice lines when nothing heavy is running: Voicebox's model needs
several GB, and running it beside a render has failed with Windows' "paging file is too small" and taken its server down.

### Stopping on a section (scroll tours)

Stop each `scroll` on the section's **overline** (the small kicker above the heading), not the heading, with
`offset: 48`, so the frame shows a little space, the overline, the heading, its text and its ring, and never the
previous section's ring:
`{"do":"scroll","to":"xpath=//h3[contains(normalize-space(.),\"Edge-on\")]/preceding::p[contains(@class,\"heading-overline\")][1]","offset":48,"step":40}`.
The recorder re-measures until the page has stopped moving (up to `passes`, default 5), so stops land exactly even
while rings load. For a vertical reel record the page at its phone layout (`viewport [432,768]`, `scale 2.5` =
1080x1920) rather than cropping the desktop. `actions.json` times run ~3.5 s ahead of the video (the page load is
trimmed): subtract it before cutting.
