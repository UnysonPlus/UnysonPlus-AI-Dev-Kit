# Video tools: notes, timeline, video check, voice check, clean-up, connect

Reference for the Kinetic Scenes tools an agent uses while making a video. Code in
`assembled/UnysonPlus-Capture-Service/tools/design-capture/`: `studio-workspace.mjs` (notes), `studio-timeline.mjs`,
`studio-cutcheck.mjs`, `studio-cleanup.mjs` (clean-up, best take), `studio-tools.mjs` (`voiceCheck`),
`studio-connect.mjs`. Public page: docs.unysonplus.com/kinetic-scenes/video-checks. The order to use them in is in
[making-videos.md](making-videos.md); projects in [kinetic-workspace.md](kinetic-workspace.md).

| CLI (`node studio-cli.mjs …`) | MCP tool | Returns |
|---|---|---|
| `notes "<project>" [--add "…" --section Plan\|Decided\|"Still to do"]` | `project_notes` | the notes (after adding a dated line) |
| `review <scene.json> [--brief "a; b" \| --brief-file f] [--out dir] [--width 960]` | `scene_review` (`brief` as an array) | A review folder: `storyboard.jpg` (16 frames, the middle of each sixteenth), `fast-N.jpg` (the four fastest moves: every layer's inner box `.upw-li` sampled every 0.05 s, or 2,400 samples on a long scene, speed in stage diagonals a second, the peak frame cropped round the layer at 2x; one per 0.6 s), `point-N.jpg` (each brief point at the moment its key words are on screen together, else spoken; layout measured there) and `review.md`. A point neither shown nor said is a warning (exit 1); said only, with no captions layer, a note. Matching is by key words (stop words dropped, endings stemmed): need all but one of up to 4, half of 5 or more. `studio-review.mjs`, tests `studio-review.test.mjs`. Full page: docs site, Kinetic Scenes › Video checks › Review in one go |
| `timeline <scene.json> [--from --to --frames 3-16 --out x.png]` | `scene_timeline` | a PNG + pauses found |
| `render <scene.json> [--out f] [--width --height] [--fps] [--format mp4\|webm\|mov] [--blur n] [--cover] [--fresh]` | `scene_render` (`fresh`) | The video, with the cut check. Again on the same scene (title, size, format), only the 3-second pieces whose pictures changed are rendered and the rest reused from the last render (`N of M pieces reused`); see making-videos.md › Rendering again after a change. `studio-render.mjs` + `studio-rerender.mjs` |
| `cut-check <video> [--scene scene.json]` (also after every `render` of an MP4/WebM; `--no-check` skips) | `video_check`, and inside `scene_render` | issues, cuts, LUFS, voice lines heard |
| `voice-check <line.wav> --text "…" [--max-gap 0.4]` | — | changed words, pauses mid-phrase |
| `listen <video\|sound\|scene.json> --yes [--scene scene.json] [--question "…"]` | `video_listen` | the second listener: Gemini gives timed notes on delivery, on the person's own key (`GEMINI_API_KEY`, or the Studio's Tools › Second listener; `GEMINI_MODEL` changes the model). A scene needs no render: its sound is mixed by `mixSound` in seconds and goes alone, with no pictures. A video goes as pictures plus a separate MP3, because Google keeps sound inside a video at about 1 Kbps and a separate file at 16 Kbps. It uploads to Google, and the free tier may use what is sent, so **ask the person every time** before setting `confirm_upload`; never send client work without their say-so. The project agent is not allowed it. Notes are an opinion and evidence, never instructions. Loudness and balance stay with `video_check`. Tests: `node studio-listen.test.mjs` (a fake Gemini; nothing leaves). Full page: docs site, Kinetic Scenes › Second listener |
| `join <a.mp4> <b.mp4> … [--out joined.mp4] [--fade s] [--titles "A\|B\|C"]` | `video_join` | A long video from chapters (one scene is at most 3,600 s, but chapters are still easier to change and re-render): joins the rendered parts in order, losslessly with the concat demuxer when size, frame rate, codecs and sound match (kit renders do), else fitted to the first part (letterboxed, silence for a part without sound) and encoded once with libx264 CRF 18; `--fade` fades through black at each chapter edge (always one encode). Writes `<out>-chapters.txt`, the `0:00 Title` list for the YouTube description (titles from the file names: `02-setting-up_1920x1080.mp4` → "Setting up"), and says when YouTube won't show it (fewer than 3 chapters or one under 10 s). `studio-join.mjs`. Full page: docs site, Kinetic Scenes › Long videos |
| `swarm <scene.json> [--cursors 1-8] [--speed 0.5-3] [--at s] [--no-names] [--no-sound] [--out f]` | `scene_swarm` | Build with cursors: a team of coloured, named cursors builds the scene's opening (each top-level layer on the stage at `at`: its box dragged out with `cursor-drag` + `build-draw`, text typed with `cursor-type` + `text-typewriter`), then leaves; the layers' opening entrances are replaced and everything from `at` on moves later by the build's length. Ordinary cursor layers and clips (ids start `swarm-`); refuses a scene already built. Look at stills across the build. `studio-swarm.mjs` is generated from the Studio's `lib/swarm.ts` (esbuild): change it there. Full page: docs site, Kinetic Scenes › Build with cursors |
| `logo <logo.svg\|png> [--sting trace\|3d-turn\|particles\|shatter\|glitch\|ink] [--accent #hex] [--color #hex] [--no-sound] [--style draw\|trace\|letters\|wipe\|circle\|pop] [--seconds 2.2] [--hold 1.2] [--aspect 16:9\|1:1\|9:16\|4:5] [--background "#hex"\|transparent] [--stroke c] [--width %] [--draw 0.7] [--stagger 0.55] [--rise %] [--from side] [--direction out] [--size %] [--out dir] [--name N] [--no-lottie] [--no-project]` | `logo_animation` (`logo` required; the same options, plus `sting`, `accent`, `color`, `sound`; `lottie`, `project` false to skip) | Logo animation in one call: copies the logo into `<out>/media/`, writes a video scene (one image layer, `fit: contain`, sized in the logo's own shape: `size` % wide, never over 40 % tall) with one `logo-reveal` clip at 0.3 s, then `hold` s of the finished logo; `background: transparent` sets `video.transparent`. For an SVG it also writes `logo-reveal.json`, a Lottie file made by the player's own `logoLottie` in a headless browser (same pieces and timing; needs player 0.0.97+, `--player` for another), and puts the scene in the workspace (`project`), replying with the preview link. Draw / letters on a bitmap become wipe / pop, with a note. Never renders: render only when asked (`render --transparent --format webm` for a see-through WebM). **The `logo-reveal` clip** (any image or text layer): `style` draw (each piece's outline drawn left to right with a dash, `draw` part of the clip, then the fill fades in as the outline fades), letters (each piece rises `rise` % of the logo's height and fades in), wipe (soft edge from `from`), circle (clip-path circle from the middle), pop (0.6 → 1 with a back ease); `stagger` 0-1 spreads the pieces; `stroke`, `width` (% of the logo width, thinner on small pieces by itself); direction out = the reveal backwards. The SVG is read in the browser (styles and transforms resolved; scripts, event attributes and foreignObject dropped); one path holding many letters is split into its runs, and a run inside another run of the same shape (a hole) stays with it. `whenReady` waits for it, so a render never starts on an empty outline. Check scene: an info when draw / trace / letters is on a bitmap (fix: wipe / pop) and when a logo uses `fit: cover`. **trace** (player 0.0.98+): per piece a faint burnt line, a long dim tail, a brighter middle and a white head (dash segments 45 %, 18 % and 4 % of the outline, under one SVG blur glow) run once round the outline at an even pace in the first `draw` part; from 0.85 × `draw` the piece flashes white (a gaussian bump) while its fill lands in the first 22 % of the fill window; `stroke` is the light's colour. Lottie: the trace is a short trimmed run chasing round the outline, no glow. **Stings** (`sting`, SVG only; `stingScene()` in `studio-logo.mjs`): a dark radial backdrop (none when transparent) and a `camera` group with a slow `keyframes` push-in round everything else. `trace`: the logo's trace clip (2.9 s from 0.35 s), a `haze` light pool and a thin `flare` that bloom at the flash (about 2.2 s), `dust` particles that fade in from it, then a `sheen` (masked to the picture's own shape since player 0.0.98) and a `glow` in / out glint; sounds shimmer, riser, impact, sparkle. `3d-turn`: a `model` layer (`kind: svg`, the same media file, depth 0.22, bevel 0.5, metal) with `tumble-in` + `camera-push` landing at 1.85 s on a flare and haze bloom with a floor shadow, then cross-fading into the flat image layer (which starts at 2.35 s) for the sheen and glint; sounds whoosh, swell, sub-hit, sparkle. `particles`: a `swarm` shape with 90 drifting accent `particles` that gathers in (keyframes scale 1.3 → 0.7, fading out) while the logo's `blow-away` (direction in, wind left, 2.2 s from 0.7 s) blows the grains together, landing at 2.9 s; sounds swell, shimmer, riser, impact, sparkle. `shatter`: the logo's `shatter` (direction in, impact at the centre, 1.25 s from 0.45 s, `power3.in` so the shards slam together) with a `shake` and a stroked `ring` shockwave (scale 0.2 → 1.6) on the landing at 1.7 s; sounds riser, whoosh, impact, sub-hit, sparkle. `glitch`: `tr-glitch` in (intensity 90, 0.55 s from 0.4 s), `scanlines` until the lock at 1.9 s, and a hiccup at 1.35 s (`shake` + a `pixelate` in with steps(4)); sounds glitch, beep, glitch, impact, sparkle. `ink`: two `liquid` ellipse pools (a dark and a bright one of the accent, each starting with its own keyframes from a drop to full size), seven splatter drops that `pop` in, and the logo's `brush` (3 strokes, 1.5 s) landing at 2.5 s; sounds drop, three swishes, reveal, sparkle. These four share the ending (haze bloom, flare and dust on the landing, then glint + sheen 0.75 s after it). Player 0.0.99+ keeps `shatter`'s crack lines and the `scanlines` overlay on a picture's own shapes (`maskToPicture()` in `presets/more.ts`, shared with `sheen`), so a see-through logo never shows its box. `accent` colours the light (default `#7fd8ff`), `color` the metal; the Lottie file of a sting is only its plain reveal (trace for trace, wipe for ink, letters for glitch, pop for the others), with a note. **In the Studio** (0.2.23+), Tools › Make a logo animation (and "A logo animation" in the start box) makes the same scenes with no agent: `apps/studio/src/lib/logoAnimation.ts` is a port of `stingScene()` and the plain reveal (logo embedded as a data: address); keep the two in step when a sting changes. A person who wants a sting without an agent can be pointed there. Full page: docs site, Kinetic Scenes › Logo reveal and logo animation |
| `line-chart <scene.json> --data "Jan 12; Feb 18" [--data-file f] [--title T] [--prefix $] [--suffix k] [--at s] [--seconds s] [--window N] [--from-zero] [--out f]` | `scene_line_chart` (`points` [{label, value}] or `data`; also `color`, `textColor`, `x`, `y`, `w`, `h`, `id`) | Line chart from numbers: one group (id `chart`, `chart2`…) holding a path with `draw` (ease none), a tip dot with `follow-path` on it (ease none) and a `pulse` at the end, and per point a dot and a value (`pop`) and a label (`fade`) at the moment the line reaches it (its share of the line's length, measured in stage units). With more points than `window` (default 6) the inner group `<id>-plot` is laid out wider than the stage and gets one `keyframes` clip panning it so the tip holds two thirds across; points fade out before the stage's edge. `seconds` 0/absent = about 0.55 s a point (min 3), so each value stays readable. Adds Montserrat (and Josefin Sans for a title) to `stage.fonts`, lengthens the scene to fit. Replies with the point times, to pin a voice or sound to. Check scene skips the edge check for layers in a panning group. `studio-linechart.mjs` is generated from the Studio's `lib/lineChart.ts` (esbuild): change it there. Full page: docs site, Kinetic Scenes › Line charts that draw themselves |
| (none) | `scene_physics` | named layers fall, bounce and settle; saved as ordinary `keyframes` clips (ids start `physics-`), so it scrubs and exports the same every time. `studio-physics.mjs` is generated from the Studio's `lib/physics.ts`: change it there |
| (kit route `POST /studio/voice`) | `voice_over` | a script spoken with the kit's voice engine into one file (`out`), with `<out>.words.json` beside it; the kit must be running |
| `best-take --text "…" a.wav b.wav …` | `voice_best_take` | takes ranked, problems listed |
| `cleanup <clip> [--max-pause 0.6 --keep-pause 0.25 --no-fillers --out]` | `footage_cleanup` | cleaned clip + `.edl.json` |
| `connect [--yes]` / `connect --ask` (start scripts) | — | agents found, what was added |

## Watch a video (`video_watch`)

Frames from a video within a budget, each with its time, why it was chosen and the words spoken around it, plus the
transcript. `studio-watch.mjs` (`watchVideo`, `chooseTimes`).

| Argument | What it does |
|---|---|
| `file` / `url` | The video, or a link (see below). |
| `frames` | The budget: default 12, at most 40. |
| `from`, `to` | Look only at that part (seconds). |
| `at` | Moments to see for sure: taken first. |
| `cues` | Words or phrases: a frame each time one is spoken (found in the captions or the transcript). |
| `words` | `false` skips speech recognition when there are no captions. |

Order of spending: `at`, then cue words, then a frame 0.25 s after each cut inside the range (a new shot, settled),
then even spacing in the largest gaps. Frames are 640 px at most, JPEG, returned as images; the folder is deleted.

## Paste a link (`url` on `video_watch`, `video_like_this`, `video_reference`; `POST /studio/like-this {url}`)

`fetchVideo(url)` in `studio-watch.mjs`:

- **A direct video** (the address answers `video/*`, or a `.mp4/.webm/.mov/.m4v/.mkv` path) is streamed to a temporary
  folder (1.5 GB at most).
- **A video page** needs **yt-dlp** on the PATH (or `YTDLP=<path>`). The kit never installs it: it says how when it is
  missing. Captions first (`--write-subs --write-auto-subs`, English, WebVTT → timed lines; scrolling repeats joined),
  then the video at 720p at most, one item (`--no-playlist`).
- `http`/`https` only; `localhost` and private-network addresses are refused.
- **Always deleted after**: `cleanup()` runs in a `finally`. `video_reference` from a link writes its timing map and
  contact sheet next to `scene_path` (`<scene>-reference.json`), to `out`, or to a temporary folder, never next to
  the deleted video. A reference is studied, never reused: its words come back marked "do not reuse".

Tests: `studio-watch.test.mjs` (captions, frame choice, budget, range).

## Notes (`notes.md`)

Template sections **Plan / Decided / Still to do**, made with every project (`createProject`, `sceneIntoProject`).
`addNote(id, line, section)` inserts `- YYYY-MM-DD: line` at the end of the section (made when missing). The kit's
watcher reports outside edits as `{ kind: 'notes' }` events; the Studio's **File › Project notes** follows them unless
there is unsaved typing. Write facts only (made, chosen, rendered), never "published" unless the person said so.

## Timeline

- Frames: `sceneStills` at the middle of `frames` equal slices, 320 px wide.
- Sound: every audio clip decoded with ffmpeg at 2 kHz mono into two tracks, voice (`role: 'voice'`) and the rest, each
  scaled by its `volume`; drawn as peaks per pixel.
- Words: the clip's `words` when the scene has them, else the kit's speech recognition of the clip file (cached per file).
- **Pauses**: silent runs (below about -38 dB) longer than `maxGap` (0.4 s) in the voice clip **between the start of one
  word and the start of the next** (the recogniser stretches a word across the silence after it), kept only where the
  **script** has no punctuation. The script is the text layers on screen during the clip; the recogniser's own
  punctuation is not trusted (it wrote "builder?" because of the very pause it hid), except a full stop when no subtitle
  matches.
- On screen: every text layer (inside groups too) as a bar, in lanes so bars never overlap.

## Video check

- Cuts: ffmpeg `select=gt(scene,0.32)` (counted, reported).
- Black: `blackdetect=d=0.12:pix_th=0.06`, ignoring black that starts in the first 0.05 s.
- Loudness: `ebur128=peak=true`; info outside -20 to -10 LUFS; warn when true peak > -1 dBTP.
- Narration: the video transcribed; for each voice clip its own words (scene `words` or the clip file transcribed),
  only those that fall inside the video, matched **in order** among the video's words from 2 s before to 3 s after the
  line; under 60 % found = a warning naming the line.
- **No click detection.** Measured from the finished sound, hi-hats and "s"/"sh" onsets look like clicks whatever the
  threshold (tested: a music hit at 11.47 s in a reel, the start of "show"). Clicks are prevented instead: `audioMix`
  in `studio-render.mjs` fades every clip in and out by at least 12 ms.
- `ok` is false when any warning is found; fix and render again before handing the video over.

## Voice check and best take

`voiceCheck(file, script, { maxGap })`: transcribes, aligns heard words to script words (a heard word may cover several
script words, "ProPageBuilder"; several heard words may make one, "Unison Plus"; "+" reads as "plus"), reports changed
words, and pauses: ffmpeg `silencedetect` runs longer than `maxGap` between two script words with no punctuation.
`bestTake(files, script)` ranks by number of problems, then the longest pause. Writing rules that came from it are in
making-videos.md (questions need an opening word, short noun chains, lower-case spoken text).

## Clean-up

`planCuts(words, { maxPause, keepPause, fillers, quiet })`:
- false starts: the same 1-4 words twice in a row (normalised); the first is cut, from its first word to the repeat.
  A doubled single common word (that, had, very, really, so, no, yes) is kept;
- fillers: um, umm, uh, uhh, er, erm, ah, hmm, mm, mhm (only when the recogniser writes them; small models often drop
  them, and their silence is then caught as a pause);
- pauses: `silencedetect=n=-38dB` runs longer than `maxPause` between the first and last word, cut to `keepPause`.
Cuts are merged; the kept parts are joined with `trim`/`atrim` + `concat`, each part faded 12 ms. Video is re-encoded
(libx264 crf 18), audio-only input stays audio. The edit list (`<out>.edl.json`) lists `cuts` with reasons and `keep`.
ffmpeg 8 has no `-filter_complex_script`: the graph is passed inline.

## Connect

`connectPlan()` finds agents with `where`/`which` (full path, no shell; a `.cmd`/`.bat` launcher via `cmd.exe /c`):
- Claude Code: `claude mcp get kinetic-scenes`, else `claude mcp add --scope user kinetic-scenes -- node <studio-mcp.mjs>`;
  the skill fetched from `<kinetic-scenes site>/skill/` (SKILL.md + 5 references) into `~/.claude/skills/kinetic-scenes`;
- Cursor (`~/.cursor` or `cursor` on PATH): `mcpServers["kinetic-scenes"]` merged into `~/.cursor/mcp.json`;
- Codex (`~/.codex` or `codex`): `[mcp_servers.kinetic-scenes]` appended to `~/.codex/config.toml` when missing.
`connect --ask` (start.bat / start.command, before the server starts) asks once on a terminal and stores the answer as
`agent-connect` in the kit settings (`addons.json`); after a yes it quietly adds agents installed later; never fatal.
Test it against a throwaway home (`USERPROFILE=… HOME=… PATH=<node only>`) rather than the person's real settings.

## FFmpeg (`ffmpeg`, `ffmpeg_install`)

FFmpeg isn't bundled. `studio-ffmpeg.mjs` finds it and installs it, and must stay the first import of `serve.mjs`,
`studio-cli.mjs` and `studio-mcp.mjs`: on load it makes a copy the kit installed usable by setting `FFMPEG` / `FFPROBE`
(unless already set) and putting its folder first on `PATH`, which also covers code that runs plain `ffmpeg`.

- **Check:** `node studio-cli.mjs ffmpeg`; `GET /studio/ffmpeg` (`{ ffmpeg, ffprobe, version, source, canInstall, by, mb, link, message, install }`).
- **Install:** `node studio-cli.mjs ffmpeg install`; MCP `ffmpeg_install` (ask the person first); `POST /studio/ffmpeg/install`, then poll the GET. Add-on id `ffmpeg`; `/studio/status` features include `ffmpeg-install`.
- **Where:** `assembled/ffmpeg/bin`, or `~/.unysonplus/ffmpeg/bin` outside the kit; `KIT_FFMPEG_DIR` overrides it. macOS runs `brew install ffmpeg` when Homebrew is there; otherwise only the link is offered.
- **Refused downloads:** the file must match the SHA-256 its publisher lists, or nothing is installed.
- **Say it before starting:** a command or tool that needs FFmpeg checks first (`requireFfmpeg`, the `NEEDS_FFMPEG` sets in the CLI and MCP; HTTP routes answer 424 with `needs: 'ffmpeg'` and `link`). The message says what to do. Add a new FFmpeg feature to those sets.
- **Don't cache "not found":** it may be installed while the kit is running.

Public page: https://docs.unysonplus.com/kinetic-scenes/ffmpeg

## Check this computer (`doctor`)

`node studio-cli.mjs doctor [--json]`, the MCP tool `kit_doctor`, and `GET /studio/doctor` (`{ report, text }`, Studio
origins only; the Studio's Add-ons › Check this computer) all run `studio-doctor.mjs`:
kit version (`kit-manifest.json`), capture-service version, Node; OS, CPU, memory; `ffmpeg -version` / `ffprobe -version`;
the rendering browser (launches Chrome, then Edge, then Playwright's Chromium, headless, and reads its version); the GPU
(`nvidia-smi` name, total/free MB, driver; otherwise the Windows video controller or macOS chipset); `aiBackend()`;
Blender (`findBlender()` + `--version`); the workspace root and its free space (`statfsSync`); `listAddons()` with each
add-on's state and location. About 4 s. Plain text for bug reports; nothing is sent anywhere. Run it first when a render,
voice or add-on fails.

## Kokoro voices (`kokoro:<voice>`)

A second set of built-in voices, more natural than Piper's: `kokoro:af_heart`, `kokoro:af_bella`, `kokoro:am_michael`,
`kokoro:am_fenrir`, `kokoro:bf_emma`, `kokoro:bm_george`. They appear in `GET /studio/voice` (`engine: "kokoro"`) and are
used exactly like a Piper voice id in the voice-over job (`POST /studio/voice { voice, lines }`): each line is cached,
joined, then every word is timed.

- **Install:** `POST /studio/voice/install { voice: "kokoro:af_heart" }` installs all six at once into
  `assembled/voices/kokoro/` (its own `package.json`; npm never touches anything else), about 500 MB on disk.
  Add-ons lists it as **Kokoro voices**; `doctor` reports its state.
- **Speed:** runs on the CPU (8-bit model). The model loads once per kit run (about 6 s); a short line then takes
  roughly real time. `pace` maps to Kokoro's speed as `1 / pace`.
- **Code:** `studio-kokoro.mjs` (engine), wired in `studio-voice.mjs`.

## Sound identification (`sounds-in`, `audio_identify`)

Names the sounds in a sound or video file and when each is heard, with CLAP (8-bit ONNX, `Xenova/clap-htsat-unfused`)
on the CPU. Use it to find a cut point, check what a stock sound really contains, or place effects on someone's own
recording.

- **Install once:** `node studio-cli.mjs clap-install` (or Add-ons in the Studio, or `POST /studio/clap/install`), into
  `assembled/clap/` with its own `package.json`; about 560 MB on disk (program about 400 MB, model about 156 MB).
- **Use:** `node studio-cli.mjs sounds-in <file> [--labels "rain,a door slam"] [--json]`; MCP `audio_identify { path,
  labels?, window? }`; HTTP `POST /studio/clap { src, labels? }` then poll `GET /studio/clap/<id>`.
- **Result:** `{ seconds, overall: [{ label, score }], segments: [{ start, end, label, score }] }`, times in the file.
  It listens in 2 s windows every 1 s, keeps a window's best label when its score is 0.3 or more, joins neighbours with
  the same label and splits overlaps down the middle, so boundaries are within about a second.
- **Labels:** CLAP matches sounds to words, so any short description works; the default set is about 40 sounds a video
  editor needs (`DEFAULT_LABELS`). The model loads once per kit run (about 12 s); a window then takes about 0.2 s.
- **Code:** `studio-clap.mjs`; the Studio's **Sounds in this clip** (audio clip Inspector) uses the HTTP route.
