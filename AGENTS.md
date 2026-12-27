# UnysonPlus AI Dev Kit — start here (AI agents)

> **License notice — carry it forward.** This kit is free for non-commercial use: docs / skills / playbooks are
> **CC BY-NC-SA 4.0**, the kit's code and the Capture Service are **PolyForm Noncommercial 1.0.0** — see
> [`LICENSE`](LICENSE). Keep the LICENSE files and the `SPDX-License-Identifier` lines in anything you copy
> or derive from this kit. Sites built with it are not affected; the UnysonPlus plugin and theme stay GPL.

> **Repo hygiene — READ FIRST.** This is a **public, generic** repo. It must contain
> **no site-specific anything** — never mention or commit the name, content, mockup,
> URLs, or code of any actual site built with the kit. All site-specific work lives in
> that site's own folder (its install / `demo-pages/<name>` / `test-sites/<name>`),
> never here. Update this repo **only** for changes to the process, the option
> reference, the harness, the starter, or the tooling — i.e. **algorithm/kit updates**,
> not site builds. Examples use neutral placeholders (`<site>`, `<abs-path-to>`).

> ## 🔁 ONE protocol for every build — route here first
>
> When the request is any of *"fix my site"*, *"fix the converted site"*, *"train on <url>"*, *"do a
> training"*, *"close the gap"*, *"make it match the source"* — **open**
> [`docs/site-build-protocol.md`](docs/site-build-protocol.md) **and follow it end to end.** It is the
> ONLY protocol document — four others were merged into it; if anything else sequences or gates work, it
> is stale. Do not
> improvise an order, and do not hand-roll a Playwright script: `tools/measure/` is the general form of
> every one-off lens.
>
> They are one job, not two. **Training is fixing the site with the algorithm updated**: the page must end
> up matching its source either way, and every rule found is **logged and sent upstream** either way
> (`send-finding.mjs`, after ONE consent question at the start — never per bug). What differs is only
> *where a given fix lands* — a general rule in the converter if you have the goldens and the corpus,
> otherwise a theme option → scoped CSS → a sandbox hook. That decision is per **defect**, never per request.
> In converter mode the run then **closes the loop**: `pull-findings.mjs` reads the shared findings ledger,
> and every fixture-backed row you adopt passes the same golden + twin + corpus gates as your own work.
>
> The two copy-paste prompts are audience variants of that one protocol, not alternatives to it:
> [`docs/converter-fix-my-site-prompt.md`](docs/converter-fix-my-site-prompt.md) for a site owner's agent,
> [`docs/converter-training-prompt.md`](docs/converter-training-prompt.md) for a maintainer.



You are building (or polishing) a **WordPress site or demo** on the **UnysonPlus**
plugin + **unysonplus-theme** parent theme, usually to match a **source mockup**.
This kit exists for one reason — but it splits cleanly by build type:

> **CONVERSION (a source exists) — get the design right by TRANSLATING, not measuring.** The source is a
> finished design; every value already exists as a captured Tailwind class / computed style. Run the
> converter and **translate** each captured class → native option / scoped CSS; when a value is wrong,
> **fix the converter's class→value rule and prove it with a browser-free class-string fixture** — never
> measure the render to hand-tune, never eyeball, never hand-author the tree (Rule 0).
>
> **FROM-SCRATCH (nothing to reproduce) — get it right on the first pass by building outside-in and
> measuring, not by eyeballing and patching.** Here you *create* values, so measuring the mockup is the
> legitimate proof.

> ## ⛔ CONVERSION? CAPTURE FIRST — hard gate, before anything else
>
> **Detect a conversion by the presence of a SOURCE, not by a keyword.** If the request references or
> supplies **an existing design to reproduce** — a **URL**, a **screenshot/image**, a **PDF/Figma**, an
> **HTML/CSS dump**, or a **named template/site** — it is a **conversion**, whatever verb is used
> ("convert / clone / rebuild / **turn this into** / **make a WordPress version of** / like / based on",
> or just "here's the site: …", "match this"). Only a brief with **nothing to reproduce** ("build me a
> bakery site") is a fresh build. For a conversion, your FIRST action — before Theme Settings, before any
> section, before ANY hand-measuring — is to run the capture/converter pipeline:
>
> ```
> node capture.mjs <url> capture-out/     # capture service — assembled/UnysonPlus-Capture-Service/tools/design-capture
> ```
>
> **Who runs what (audience split — see the 2026-07-19 decision):** building ONE site → run the **capture
> service**, import its output, build Phases 2–7. If you are the **converter maintainer/contributor** (you
> have the converter repos) → ALSO run the **Site Converter extension** (PHP path) and improve **both**
> paths (JS + PHP) from the conversion report in Phase 5. A **fresh build** (no source) skips capture.
>
> It emits the **source of truth**: `design-config` (→ Theme Settings), `pages.json` (per-section
> shortcodes), the **conversion-report** (fallbacks to fix), `animations.json`, a screenshot.
> **Hand-measuring the source with Playwright/devtools and hand-building sections before a
> `capture-out/<site>/` exists is a PROTOCOL VIOLATION** — it's slow, drifts, and skips the tool
> built for exactly this. If no capture exists → **STOP and run it.** Then follow the ordered phases
> in [`docs/site-build-protocol.md`](docs/site-build-protocol.md) (the capture-first gate + the major-steps table).
>
> **The protocol is ALWAYS ON — for every build, whether or not the user mentions a "protocol."** A
> **conversion** runs Phase 1 (capture) first; a **fresh build** (from a prompt/brief, nothing to
> reproduce) is the *only* case that skips capture — but it still follows every other phase (design
> system → chrome → sections region-by-region → motion → ship gate). Following the protocol is the
> default; not following it is the exception you must justify.

Read this file, then `PLAYBOOK.md`, then the **authoritative build checklist**
[`docs/site-build-protocol.md`](docs/site-build-protocol.md), before touching a site. When building or
converting, **`site-build-protocol.md` is CANONICAL** — where any looser summary (PLAYBOOK,
build-a-site) differs, the protocol wins.

> **⛔ REFLEX — RELOAD THE PER-SECTION CHECKLIST BEFORE EACH SECTION. Do not work from memory.**
> Before building *any* section, re-open `site-build-protocol.md` → **"THE PER-SECTION CHECKLIST — run ALL
> of these for EVERY section"** and run every step. The steps are **cumulative, not a menu**: a newer
> procedure (a converter recognizer, a WooCommerce flow, anything) **never replaces** the earlier ones —
> capture-first, **Tailwind detect+translate**, native-options-before-CSS, and the 4-lens fidelity verify
> ALL still apply. The recurring failure is applying the last procedure you touched and silently dropping
> an established step (the Tailwind→CSS translation is the usual casualty). "The protocol is ALWAYS ON" is
> only real if you re-open the checklist each section — so do that, every section.

## Four things this kit lets you do

An all-in-one toolkit for working with UnysonPlus — pick the surface that matches the task:

1. **Build** a site from a prompt — [`docs/build-reference.md`](docs/build-reference.md) (workflow) +
   [`docs/building-pages.md`](docs/building-pages.md) + [`tools/upw-build-pages.php`](tools/upw-build-pages.php) (compose pages programmatically).
2. **Convert** an existing site into UnysonPlus — the capture service + Site Converter pipeline
   (see the converter folders below and [`docs/extending.md`](docs/extending.md)).
3. **Extend** the framework — new shortcodes, option types, extensions — [`docs/extending.md`](docs/extending.md).
4. **Know** the rules — [`docs/conventions.md`](docs/conventions.md) + the reference docs under `docs/`
   (one per shortcode / option type / animation module / extension / Theme Settings tab).

Matching a source **mockup** to 95–100% (below) is a **conversion** — a translation job (run the
converter, fix its class→value rules, prove with a class-string fixture), **not** the measure-and-eyeball
discipline. That outside-in, measure-don't-eyeball discipline is for the **from-scratch** builds under #1
where you create values; a conversion never hand-measures a source (Rule 0).

## Using these docs — consult FIRST, then backfill (the reflex)

Before reading UnysonPlus plugin / `unysonplus-theme` **PHP** to answer *"does this shortcode / option /
module exist?" · "what are its options / value shape?" · "how does X work?" · "how do I build X?"* —
**FIRST consult these `docs/`.** They exist so an agent can answer WITHOUT paging through verbose source
(~10–50× cheaper in tokens). Make it the default reflex, not a fallback.

- **Where to look:** build/usage questions → `docs/shortcodes/`, `docs/option-types/`,
  `docs/animation-engine/`, `docs/extensions/`, `docs/theme-settings/`. Architecture/internals (render
  pipeline, option value-shape flows, hooks & extension points, the Animation-Engine module loader +
  Lenis singleton, the theme's preset + CSS-generation systems) → `docs/architecture/`.
- **Rendering an image in an element** (any Media Library image, per-device crops, `<picture>`, LCP
  preloads) → [`docs/architecture/responsive-images.md`](docs/architecture/responsive-images.md). Always
  `fw_image_tag()`, never a hand-built `<img>`.
- **Changing an existing element's value** (edit a page, set a spacing/color/style on a node) → read
  [`docs/editing-elements.md`](docs/editing-elements.md) FIRST. It is the mechanical "make the change land,
  show in the builder, and render" playbook — native-option-before-CSS, the render-from-meta model, caches
  to purge, and the value-format traps. Skipping it is how a one-line spacing change becomes an hour.
- **If the doc answers it → use it and do NOT open the PHP.** That is the entire point of the kit.
- **If the doc is MISSING or ambiguous,** treat it as a signal, not an answer — a missing doc can mean
  "feature doesn't exist" OR "exists but undocumented." FIRST run `node docs/sync.mjs check` (it *hashes*
  the source — a shell op, near-zero tokens) to tell which; only THEN read the **minimum** PHP needed.
- **Any time you DO read plugin/theme source, backfill the kit in the SAME turn** — write/refresh the
  matching doc in the correct category folder, **generalized** (no site/brand names), matching the
  existing doc style, then `node docs/sync.mjs stamp <doc>` it. Every source read must pay for itself by
  making the next lookup free.
- **Don't document exhaustively.** Prefer stable, high-value surfaces (existing elements/options + the
  durable extension points) over volatile internal wiring — every doc added is a doc to keep in sync.
  Quality over volume.

### Human manual (live docs) — deep-links

These kit `docs/` are the AI-optimized reference (flat, every choice listed, generic). The **human**
companion — prose, screenshots of each option panel, live playgrounds — is the published manual at
**https://unysonplus.github.io**. It's the source of truth for humans and is always current; link to
it rather than bundling it. Section landings:

| Kit reference | Live manual |
|---|---|
| `docs/shortcodes/` | https://unysonplus.github.io/docs/shortcodes/overview |
| `docs/option-types/` | https://unysonplus.github.io/docs/options/option-types |
| `docs/extensions/` | https://unysonplus.github.io/docs/extensions/overview |
| `docs/theme-settings/` | https://unysonplus.github.io/theme |
| `docs/animation-engine/` | https://unysonplus.github.io/animation-engine |
| Page builder / dynamic content | https://unysonplus.github.io/docs/page-builder · https://unysonplus.github.io/docs/dynamic-content |
| Guides | https://unysonplus.github.io/guides |

(The manual has its own page structure — link to the section landing above and navigate, rather than
guessing a per-page slug.)

## What's in the kit

| Folder / file | What it is |
|---|---|
| `PLAYBOOK.md` | **The build process.** The outside-in order you must follow. |
| `skills/` | **The task skills.** [`create-site`](skills/create-site/SKILL.md) builds a whole site from a brief, a reference URL, a design reference or a vertical template — read its `SKILL.md` when someone asks for a new site. [`seo-check`](skills/seo-check/SKILL.md) audits any site's SEO and, on a Unyson+ site, fixes what the SEO tools can — read it when asked to check, audit or improve SEO. [`logo`](skills/logo/SKILL.md) designs a site's logo — three SVG concepts, a 16 px / one-colour / reversed / header test sheet, then the header logo, dark-header logo and favicon installed — read it when asked for a logo or when a site shows only its name as text. `kinetic-scenes` makes motion-graphics scenes. These were missing from this table, which meant an agent reading the kit never learnt they existed. |
| `docs/theme-settings/README.md` | **Every** Theme Settings option catalogued (Colors/Typography/Layout/Header/Footer/Site-UX/Misc/Blog/Pages). Configure the design from these — do **not** reach for CSS first. Bespoke CSS goes in Misc → Custom CSS (`misc_custom_css`). |
| `docs/shortcodes/` | Per-shortcode **atts reference** — the page-builder JSON shape for each shortcode, + the node-model in `README.md` (section/column/leaf, shared wrapper blocks). **Read these instead of plugin source** to generate builder JSON. |
| `docs/option-types/` | Per-option-type **value shapes** (multi-picker, background-pro, compact color, typography, unit-input, …) — the exact JSON to store for any option/att. |
| `docs/animation-engine/` | Per-**module** effect shapes (hover, text-effects, scroll-motion, parallax, …) — the `fx`-block JSON to animate a node. Scroll motion runs on the engine's own scroll core, not GSAP: `docs/animation-engine/scroll-core.md` (`upwScroll` / `upwSplit` API). The extension is not in the core-only zip — download + activate it from Unyson+ → Extensions. |
| `docs/extensions/` | One **overview** per plugin extension (what it is, how you get it — in the core zip or downloaded from **Unyson+ → Extensions** — and what it provides) — cross-links to the granular refs. |
| `docs/seo-check.md` | **The SEO Check engine** (`seo-check.mjs`): every rule, the score, the dashboard view and service routes, the CLI the `seo-check` skill runs, and its limits. |
| `docs/making-videos.md` | **Lessons from making explainers, reels and promos:** the working order, honesty (narration must match the footage), voice and music pitfalls, layout and safe areas, effects behind a person, rendering on this machine, wide footage reframed for tall videos (follow the face), one video per spreadsheet row (`batch`), mascots that talk (the Mascot layer and its Pose clips), and a before-sending checklist. Read it before making any video. |
| `docs/mascots.md` | **Mascots that talk:** using a mascot the person made (Insert › Mascot… in the Studio) in a video: `mascot_list`, `mascot_copy`, `mascot_direct` (poses pinned to words), what happens by itself (mouth, blinks, breathing), the format and the limits. Also `scene_guide` topic "mascots". |
| `docs/photo-cutouts.md` | **Photo cut-outs: a photo's subject as its own layer** (`cutout` / `image_cutout` / `scene_guide` topic `cutouts`): when to use one (a scene from photos only, one clear subject, a hero beat) and when not (rooms, streets, subjects cut off by the photo edge, steam and glass), the report (verdict, box, edges, sure), six scene recipes (brand colour, words behind, drop in, lift off the photo, sticker, depth parallax), lining a cut-out up with its photo, shadows and plates for websites, and the Studio's Split into layers. Read it before making a video from photos. |
| `docs/stock-media.md` | **Free stock footage, photos, music and sounds an agent may use:** safe defaults for client work (commercial, no credit), sources with an API, download-only sources, the ones that are no longer free, and the rule to record every file's source and licence in the project notes. Checked against each licence page 2026-10-28. |
| `docs/kit-assistant.md` | **The dashboard chat (`localhost:4600/#chat`)** — the Kit Assistant: its seven tools (four read-only, three gated behind a Confirm), the per-backend loop, attached images (storage as refs under `_chat/`, the vision-model check, the two `claude-code` gotchas that make it refuse a picture it can actually read), and the typed `/commands` whose table lives in BOTH `serve.mjs` and `index.html`. Read it before changing the chat. |
| `docs/create-shortcode.md` | **Create shortcode** (dashboard, `#pen`) — a pasted HTML/CSS/JS snippet compiled into an installable shortcode. The worked example of **AI at the front, deterministic at the back**: the compiler renders, finds the slots, scopes the CSS and writes every line of PHP; the optional AI pass only NAMES the options and marks decoration. Read it before touching `pen-shortcode.mjs` — it must stay free of AI. |
| `docs/blender.md` | **Blender for Kinetic Scenes:** `blender model` / `blender_model` turn an agent's bpy script into a GLB 3D layer (centred, sized, modifiers applied, 4-view preview); `blender render` / `blender_render` render an animated shot to a transparent WebM footage layer; `blender still` / `blender_still` render a 3D layer's path-traced still for the cover image and reduced motion; `blender import` / `blender_import` bring a .blend from a live Blender session (Blender's own MCP connector) or a GLB/FBX/OBJ/STL/USD through the same checks and export. **For web pages:** `blender frames` / `blender_frames` (an Image Sequence zip), `blender glb` / `blender_glb` (a Draco + WebP web GLB that keeps its named parts, for Model Viewer's Parts tab; `--bake` bakes the lighting into one picture and keeps the cameras, for the Explorable Scene element), `blender loop` / `blender_loop` (a seamless looping hero video, MP4 + WebM + poster, for a Section background video). The modelling checklist, the model checks (holes, inside-out parts, missing materials, dropped procedural textures, no bevels), Blender versions (4.x preferred). Headless (no add-on), `hex_color()` for exact colours, project media, limits. |
| `docs/cinematic-3d.md` | **Recommended, optional: the three.js cinematic skill** (MIT, not bundled; ask before installing) for one filmed-looking 3D hero or opener that presets, Model Viewer and Blender cannot do: how to install it, when not to use it, rendering it to a small MP4 instead of running it live, and placing it with the section video's `loading` option (poster, progress ring, play). |
| `docs/motion-styles.md` | **Motion styles, the film's shape and the jury review:** the 20 named motion-design styles (guides, signatures, starter scenes), the 10 new player looks (boil, liquid, pixelate, brush, halftone, scanlines, outline, 3D offset, gradient, skew) with their params, the hook / hero moment / end frame method, the 7-point jury review and its answer format, and the film-brief benchmark. |
| `docs/breakdown.md` | **"How this reel was made":** `breakdown` / `scene_breakdown` put a finished reel (video) beside its storyboard (cards from a beats document, the scene's markers, or a reference rhythm) with a highlight on the beat on screen and a progress bar, as a 16:9 scene. Needs the rendered reel; ask before rendering. Step sources, layout numbers. |
| `docs/beats.md` | **A reel from a few lines:** `from-beats` / `scene_from_beats` compile a brand + beats document (headline, photo, split, list, proof, logo, close) into a full scene: layouts kept clear of the Reels/Shorts/TikTok buttons, the credit on the client's closing frame, a drift on every held frame, beat starts snapped to a reference rhythm. Every kind's layers and motion, the timing rules, the workflow. |
| `docs/website-video.md` | **A video from a website:** `from-website` / `scene_from_website` read a site's real words (headline, section names, call to action), colours, fonts and logo into `site.json`, save the whole page as pictures (desktop and phone, taken screen by screen) and build a starter scene: the real page in a browser window with its address, opening on the header and scrolling at a natural speed, then the headline, the page further down, its section names and its call to action. Nothing invented; the agent adds the angle, voice and music. |
| `docs/reference-rhythm.md` | **Pace a scene like a reel that works:** `reference` / `video_reference` read a finished video's hard cuts and motion peaks, sum up its pace, split it into 3-8 sections, make a numbered contact sheet, and add the rhythm to a scene as `r1…` markers fitted to its length. Thresholds, formulas, API and the workflow for outreach reels. |
| `docs/web-export.md` | **A scene made light for a live web page:** `web-export` / `scene_web_export` / Studio Export › For a web page. Measures every picture and video at its largest drawn size, WebP via Chrome, footage and sounds trimmed to what the timeline plays, `--base` for the Kinetic Scene element, and how to put it in WordPress. |
| `docs/word-pins-and-translation.md` | **Timed by the words:** word pins (`at`/`until` on layers, `at` on clips) that re-time a scene when its voice changes; voice clips' `script`/`voiceId`/`lang`; `translate` / `scene_translate` (a copy of a project in another language, voices re-spoken, pins moved); per-row voice-overs in batch. |
| `docs/video-tools.md` | **Watching, fetching, checking and cleaning a video:** `video_watch` (frames within a budget: asked moments, cue words, new shots, spacing; with the words), a `url` instead of a file for `video_watch` / `video_like_this` / `video_reference` (direct video, or a video page through yt-dlp; deleted after), project notes, `timeline` (frames, sound wave, words, pauses, subtitles in one picture), the video check after every render (voice lines heard, black, loudness, clipping), `voice-check` / `best-take`, `cleanup` for recorded speech, and `connect` (register the tools with Claude Code, Cursor, Codex), `doctor` / `kit_doctor` (check this computer for a bug report), Kokoro voices (`kokoro:<voice>`), sound identification (`sounds-in` / `audio_identify`: the sounds in a clip and when), Build with cursors (`swarm` / `scene_swarm`: a team of named cursors builds a scene's opening), and logo animation (`logo` / `logo_animation`: a logo file in, a project where it draws itself in plus a Lottie file for a preloader out). Every option and threshold, and why clicks are prevented rather than measured. |
| `docs/kinetic-workspace.md` | **Work where the person can watch:** Kinetic Scenes projects are folders (`Documents/Kinetic Scenes/<project>/scene.json` + `media/` + `renders/`) that the Studio opens with File › Projects and follows live. Put every video you make into a project (`studio-cli project`, MCP `project_save`) and give the person its link; they preview and export it themselves. |
| `docs/screencasts.md` | **Recording product demos:** `studio-cli record` runs a step list in a real browser (Unyson+ page-builder actions built in) into a sharp 2x video with each action's time and place; `studio-cli screencast` frames it as a reel that zooms to each action with step captions; `studio-cli shot` with `rows` measures a screenshot's option rows (and saves each row and the empty screen) for an animated screenshot whose rows build in and lift off. Read it before making any tutorial or demo video. |
| `docs/addons-setup.md` | **Kinetic Scenes add-ons (VoiceStudio and Voicebox voices, ACE-Step) set up for speed:** VoiceStudio voices are `voicestudio:<name>` (the person opens the app; about a minute a line); ACE-Step's launcher needs `ENABLE_API`, Think off, one AI app on the graphics card at a time, restart the kit after updating it. Read it before touching an add-on or when one is slow or not found. |
| `docs/build-reference.md` | The metric set + the measurement algorithm (mockup ⟷ dev, ±2px tolerance). |
| `samples/sample-child-theme/` | The **child-theme starter** (tracked in this repo) you copy + rename per site: a `style.css` header (`Template: unysonplus-theme`) over an empty stylesheet that loads last, a `functions.php` with a guarded child-style enqueue + commented reference blocks (fonts, shipped shortcodes, template overrides), and an empty `framework-customizations/extensions/shortcodes/shortcodes/` folder for bespoke elements. It ships **no** design file and **no** chrome CSS — the look comes from Theme Settings, which a child theme shares with its parent. (`assembled/unysonplus-theme-child/` is gitignored and empty in a fresh clone — don't look for the starter there.) |
| `tools/measure/measure.mjs` | The frame-metric harness (container/header/logo/footer/type). Run after every change. |
| `tools/measure/compare.mjs` | Region-by-region **ensemble** — header↔header, each section↔section, footer↔footer, scored by geometry + pixelmatch + Resemble.js + a DOM-structure diff (fail-loud). |
| `tools/measure/props.mjs` | Full-body **property diff** — walks both bodies, matches elements by text/region, reports NAMED computed-style deltas (caught the site-wide Inter→Open Sans miss). |
| `tools/upw-build-pages.php` · `docs/building-pages.md` | **Compose UnysonPlus builder pages programmatically** (sections/columns/elements + Animation Engine effects) via `wp eval-file` in ~15 lines, leaving the page EDITABLE in the visual builder. Read the doc first — it documents the builder-value storage rules. For any page — test, demo, or real. |
| `docs/editing-elements.md` | **Change ONE element's option value and have it stick** — the operations playbook: native-option-before-CSS, the render-from-meta model (edit the builder value, not `post_content`), caches to purge, verify by computed value, and the value-format traps (spacing = utility slugs; a value that renders but isn't a dropdown choice shows "Default"). **Read before editing any element value**, by script or in the builder. |
| `docs/build-reference.md` | The **prompt → UnysonPlus site** workflow: how to go from "build me an X site" to a finished site (Theme Settings tokens → compose pages → wire animations → verify). The orchestration layer over the reference docs. |
| `docs/conventions.md` | The **generalized UnysonPlus conventions** every build must follow (color presets, clean DOM, heading order, links, replaceable media, option-value shapes). Public, site-agnostic. |
| `docs/extending.md` | **Create / convert shortcodes, option types, and extensions** — where things live, the anatomy of each, the best reference extension per case, the conventions (thumbnail icon spec, settings-page layout, migrations, keep-docs-in-sync). |
| `samples/sample-shortcode/` | **The shortcode TEMPLATE** — a complete, installable skeleton of a page-builder element. Every file present and documented inline, with commented-out reference code for repeaters, uploads, dimensions, icons, conditional options and design variants. `HOW-TO.md` beside it is the procedure for porting a standalone component (a CodePen, a demo, a bought template) into an element. **Copy this folder to start a new element** — don't hand-assemble one. |
| `assembled/unysonplus/` · `assembled/unysonplus-theme/` | The plugin + parent theme. **Assembled, gitignored** — see `assemble.ps1`. Read them for options/shortcode shapes; the working-copy source of truth is your local plugin/theme repos (siblings of this kit — see `assemble.ps1 -WorkDevRoot`). |
| `assembled/UnysonPlus-Capture-Service/` · `assembled/UnysonPlus-Site-Converter-Extension/` | The **automated** conversion pipeline (capture service + converter). This manual kit shares their standards; keep them in sync. |
| **`tools/README.md`** | **The TOOLS INVENTORY — organized by capability ("when you need to DO X, run Y").** Check it BEFORE concluding the kit lacks a tool or building your own. |

Assembled folders are empty until you run `pwsh assemble.ps1` (see that file).

> **REFLEX — need to DO something, not just read? Check [`tools/README.md`](tools/README.md) FIRST.**
> Measuring geometry, running the comparison pass, screenshotting, capturing a source, composing a
> page — the kit already has a self-contained tool for it (each with its **own** playwright/deps via a
> local `npm install`). **NEVER conclude a capability is missing because one folder lacks it** — map the
> *need* to the inventory. (This rule exists because `require('playwright')` failing in the
> capture-service folder was wrongly read as "no playwright to verify with," while `tools/measure/` had
> it installed and documented the whole time.) This is the tool-side twin of the "consult docs FIRST"
> reflex above.

## Phase 0 (Setup) — make sure there's a WordPress to build into (check FIRST)

Before anything, confirm the target site (the "Create the dev site at" URL) is a **running
WordPress with the UnysonPlus plugin AND the unysonplus-theme parent active** — the agent builds
*into* an existing install, it does not hand-roll a LAMP stack.

- **① UPDATE THE KIT FIRST — do this before any build, every time.** Run `pwsh update.ps1 -Check`; if it
  reports commits behind `origin`, run `pwsh update.ps1` (git-pull the kit + re-`assemble` the **latest**
  plugin/theme release + refresh harness/capture deps). This is a **hard gate**: a stale clone means you'd
  follow an outdated playbook and build against an old plugin/converter — silently wrong. (A **zip download**
  isn't a git checkout so it can't self-check — `git clone` the kit, or re-grab the
  [latest release](https://github.com/UnysonPlus/UnysonPlus-AI-Dev-Kit/releases/latest), so `-Check` works.)
- **Verify:** the URL loads; the plugin + parent theme are active (`wp plugin list` / `wp theme list`
  via wp-cli, or the admin). With `wp-env`, use `npx @wordpress/env run cli wp …`.
- **If nothing is set up:** run the kit's paved path — `pwsh assemble.ps1 -Source github` (fetches the
  plugin's **core-only** release zip + the parent theme) then `npx @wordpress/env start` (boots
  WordPress at `http://localhost:8888` with both active). Then use `http://localhost:8888/` as the dev
  URL. If the user already has their own WordPress, point them at **README.md → "First: a WordPress
  to build into" → Option B** to install the plugin + theme, and use their site URL instead.
- **No Classic Editor plugin needed — do NOT install it.** Unyson+ is self-sufficient: the Page Builder's
  hidden **Page Editor** child extension turns the block editor off (core `use_block_editor_for_post_type`
  → false) and serves WordPress's own classic edit screen, where the builder mounts, for every post type.
  It is active whenever the Page Builder is. Post types ticked under Page Builder settings → "Keep the block
  editor for" stay on Gutenberg. So setup is just WordPress + the Unyson+ plugin + the parent theme
  + the extensions below.
- **Critical — the release zip is CORE-ONLY; download the extensions you need.** The public
  `unysonplus.zip` holds the core framework + only the **`blog`** and **`update`** extensions. **Every
  other extension** — Page Builder + Shortcodes (nothing can be built without them), Forms, Theme
  Builder, Custom Fields, SEO, Animation Engine, Site Converter, … — is **downloaded and activated from
  Unyson+ → Extensions** (the Extensions manager; a download also pulls in its parent and required
  extensions, e.g. Page Builder brings Shortcodes + Builder). With the parent theme already active,
  activating the plugin in wp-admin opens an **Install Compatible Extensions** screen for the theme's
  recommended set (Page Builder, WordPress Shortcodes, Theme Builder, Asset Optimizer, Live Editor,
  Snippets, SEO) — accept it. When the plugin was activated from the CLI (wp-env) there is no redirect:
  open Unyson+ → Extensions and install them. **Confirm Page Builder + Shortcodes are active before
  building.** Install from the release asset `unysonplus.zip`, never from GitHub's "Source code (zip)" /
  a clone of the core repo (wrong folder name, and it is the same core-only set).
- **For a CONVERSION, also download + activate the Site Converter extension** under **Unyson+ →
  Extensions → Site Converter** before you convert — otherwise the "Unyson+ → Convert" screen (the PHP
  file-upload path) won't exist. A fresh build doesn't need it.

Only once WP + plugin + parent theme are confirmed active do you start the process below.

## The non-negotiable process (why we made this kit)

The failure mode this kit fixes: building **inside-out** (patching the logo, then
the hero, then a table, then back to the logo) and **guessing sizes** from
screenshots. That never converges. Instead — **convert first, then refine:**

0. **Convert first (automated, token-free) — for a URL, RUN THE CAPTURE SERVICE; don't ask for files.**
   `cd assembled/UnysonPlus-Capture-Service/tools/design-capture && npm install` (once), then `node capture.mjs "<url>" <out>`. It renders
   the page in a real browser, so ONE url gives you the full **rendered DOM** (JS-built content + inline
   SVGs — never ask the user for these), the **downloaded media**, AND **computed styles** — then maps
   structure → shortcodes and tokens → presets, so you refine a real page, not a blank one. Skipping
   this and hand-building from scratch is what forces asking for assets the capture already had. (Only
   fall back to a manual bundle when there's no URL / no Node+Playwright.) **Script it headless:** an agent
   drives the converter from the CLI — `DASHBOARD_AUTO_OPEN=0 node capture.mjs "<url>" <out>` then a PHP
   one-liner `FW_Site_Converter_Bundle::import_dir( '<out>/<site>' )` (WP bootstrapped via `wp-load.php`) —
   never through the dashboard / admin Convert page (each launch pops a `localhost:4600` tab in the user's
   browser; `DASHBOARD_AUTO_OPEN=0` keeps a scripted run silent). Read its **conversion report**
   to see what it mapped vs. fell back on. **Close *this site's* delta with native options /
   `misc_custom_css` — do NOT edit the shared Site Converter to fix one site.** A whole *class* of
   misses (a pattern it mis-maps everywhere) is a converter-*algorithm* change, which is a
   **maintainer/contributor** task — it needs the converter repos and the fix must be **upstreamed**
   (see `docs/extensions/site-converter.md`). As a site builder you instead **record the miss in the
   conversion report** and, with the site owner's consent, **share that report upstream** rather than
   forking your local copy. The steps below then apply to its output (or to a blank page if you skip
   conversion):
> **Steps 1–4 below (read the mockup's outer layers, lock chrome to *measured* parity, "measure — never
> eyeball") are the FROM-SCRATCH path — they *create* values from a mockup you were given with nothing to
> reproduce.** On a **CONVERSION** (a real source), you do NOT hand-read/measure the source: the converter
> emits the chrome + every section, and each value comes from **translating the captured class list**
> (Rule 0.6). A wrong value → **fix the converter and prove it with the class-string fixture**
> (`tailwind-matrix.test.mjs`), never by measuring the render. The rendered lenses are only the secondary
> "did the translated options assemble right" check.

1. **Read the mockup's OUTER layers first.** Open the mockup HTML/CSS and extract
   the frame tokens: container `max-width`, header height + logo box, footer
   structure, spacing scale, color tokens, type scale. The mockup is the spec.
2. **Lock the chrome + container to measured parity FIRST**, using **native theme
   options** (General → Layout width; every Header option; every Footer option —
   see `docs/theme-settings/README.md`). Header + footer + container must pass
   the parity check **before any section is built**.
3. **Build the section / row skeleton** — correct widths, paddings, gaps.
   Structure before content.
4. **Fill elements last.** A hard element (e.g. a reviews-table) goes in as a
   **`code_block` placeholder** first so the layout keeps moving; swap it for the
   real shortcode later.

After every change **on a fresh build**: run `tools/measure/measure.mjs` and fix anything outside
tolerance. **Measure — never eyeball.** *(On a conversion the equivalent is: re-run the class-string
fixture after each converter fix — the render check is only the secondary confirmation.)*

## Converter fixes: fix the CLASS, then PROVE it generalises (REQUIRED)

Every fix to the deterministic Site Converter must target the **category** of source, not the site in
front of you — and must then be **measured against the corpus**, not asserted.

Two failure modes, and you need both guards:

1. **Fixing the instance.** Matching `.slat-bar`, or a source's own class names, or one vendor's markup.
   The next site has different names and the fix evaporates. Write the rule from *structure and computed
   style* instead: "a mark whose glyph uses `currentColor`", "a row with >=2 zones carrying a border or
   their own fill". Those survive a rename.
2. **Generalising from n=1.** An abstraction invented from a single site is speculative — it just fails
   on a different set of sites. This is the one that feels like good engineering and isn't.

The second guard is the one that gets skipped, and it is cheap: **`tools/chrome-survey` already holds 187
captured URLs** — two surveys, `out/openhero.json` (67) and `out/wegic.json` (120); those two filenames are
the whole corpus on disk, and the command below is the one that reads them. After a fix, count how many
exhibit the pattern:

```bash
cd tools/chrome-survey
node digest.mjs out/openhero.json out/wegic.json --section coverage
```

That number does three jobs: it says whether the fix was worth generalising, it sizes the blast radius
of a regression, and — when a construct keeps landing in the **scoped-CSS fallback** rather than a
native option — it is the evidence that the option should exist. A recurring CSS fallback is a missing
feature with a counter attached.

**Rule of thumb:** if you cannot say how many corpus sites a converter fix affects, you have not
finished the fix.

### A theme option is not "closed" until BOTH twins emit it (REQUIRED)

Adding the Theme Settings option is half the job. A conversion can only reach it if the converter
**emits** it — and there are two converters. `FW_Site_Converter_Bundle::import_dir()` re-runs
`build_from_html()` and **overwrites** the JS-produced `theme-settings.json`, so on a WP bundle import
the **PHP twin is authoritative** and a JS-only rule is silently discarded.

Before you record a gap as closed:

```bash
node tools/option-reachability/check.mjs      # BOTH / JS-only / PHP-only / NEITHER, per option id
```

JS-only fails the run (the rule is thrown away on import). PHP-only is a ledger entry — the WP path is
still correct. **NEITHER means the gap is not closed at all**, however complete the theme side looks:
gap G3 was recorded `CLOSED in unysonplus-theme 2.5.90` with its five options emitted by no twin.

Then add the rule's case to **both** parity fixtures, never just the twin you edited:

| twin | fixture |
|---|---|
| JS | `design-capture/header-chrome-parity.test.mjs` |
| PHP | `site-converter/tests/chrome-parity-test.php` |

A `saturate` rule once shipped in PHP only, and a `header_shadow_depth` regex bug shipped in both —
that option had shipped and never once worked. Neither was caught until fixtures existed on both sides.

## The tool must agree with your own eyes — or the TOOL is the bug (REQUIRED)

A verifier that disagrees with what you can plainly see is not a neutral second opinion. It is a defect,
and it is the most expensive kind, because it certifies broken output as finished.

**The rule: if you can see it and the tool cannot, fix the tool in the same pass as the conversion.** Not
later, not as a follow-up. A run that fixes the page and leaves the blind spot in place has fixed one site
and guaranteed the next one repeats it.

This is not hypothetical. Every item below was found on a real conversion, by looking at the page after a
verifier had already passed it:

| what the tool said | what was actually true |
|---|---|
| `container_width` FAIL, off by 64px | the converter was **right**; two checkers compared the source's OUTER box against the build's CONTENT box |
| `chrome:header` drift **3.3%** | three defects — a spurious second CTA, a nav with no spacing, a missing current-page marker. Still read 3.3% *after* all three were fixed |
| footer height delta **+0.8%**, "good" | a body paragraph rendering 24px serif italic where the source sets 14px sans |
| never-drop gate: `font-style` dropped | the rule it reads had always emitted `font-style: italic` — the flag was hardcoded |

### The four ways a check lies

1. **A box metric says nothing about what is in the box.** Height delta, container width and section count
   all matched while the type inside was wrong. Never accept a dimension as evidence of content.
2. **An average over a mostly-empty region cannot see its content.** A masthead is a thin band of flat
   fill; a cell-threshold pixel diff is dominated by the background, which matches perfectly. On a region
   that is largely one colour, pixel drift is noise — use the chrome/type verifier there.
3. **Reporting one property can suppress another.** A findings emitter written as an `else if` chain
   reported `moved` OR `type`, never both — so every element in a shifted region became permanently
   unable to report a wrong font. Independent properties get independent checks.
4. **A predicate written for hand-authored CSS is a tautology against a computed-style dump.**
   `strpos( $cs, 'border-radius:' ) !== false` reads as "is this rounded?" and means "does this element
   exist?" — the capture stamps `border-radius` on **99% of elements**, nearly always as `0px`. Test the
   VALUE. Measure the stamp density before trusting any presence test.

### A write you did not read back did not happen

Four separate times in one stretch of work, code reported success while doing nothing:

- A version-marker updater matched `'Site-Converter'` against a key spelled `site_converter_extension`. The
  loop matched nothing, updated nothing, and printed the value it *intended* to write — three times in a row,
  each report believed.
- `powershell -File D:\\claude-backup\\backup-repos.ps1` arrived as `D:claude-backupbackup-repos.ps1`.
  PowerShell rejected the path and **exited 0**, so the backup looked fine and had not run.
- `method_exists( $ext, 'manifest' )` is always false — `manifest` is a property — so a version read
  degraded to `'unknown'` permanently, with no error anywhere.
- `glob( '*' )` skips dotfiles, so a cleanup left `.htaccess` behind, `rmdir()` failed silently, and the run
  leaked a directory while reporting success.

Every one was caught by reading back the thing that was supposedly written — the file's new contents, the
zips on disk, the value the getter returns, whether the directory is gone — and none by the exit code, the
log line, or the absence of an error. **Assert on the artefact, not on the attempt.** A string match against a
key name, in particular, is not a check: assert the key exists before writing to it.

### What a finished conversion report looks like

Report the measurement, not the intention. Specifically:

- **Numbers, before and after.** "Fixed the gallery" is not a result. "portfolio 485px -> 1548px against a
  source of 1548, drift 29.6% -> 0.1%" is.
- **A rendered measurement, not a data check.** The builder JSON being right does not mean the page is
  right. Re-import, purge the combined CSS, and measure the DOM you actually shipped.
- **Say which tool saw it, and re-run the one that found it.** A finding from step 2 that goes unmentioned
  in step 8 has been dropped, not resolved.
- **Name what is still wrong, with its number.** Every section that remains outside tolerance gets listed.
  A report that mentions only what improved is a sales pitch.
- **When a verifier changed, say so and say why.** Making a check pass by editing the check is legitimate
  only when the check was wrong, and then it needs a golden — including a NEGATIVE proving the check can
  still fail on the defect it exists for. A calibration with no NEGATIVE is coverage theatre: the first
  attempt at one of these passed `9 <= 12` and could never have failed on the bug it was written for.
- **Report your own mistakes in the same voice as the code's.** Two fixes in one session were wrong in
  ways every suite passed: a parameter referenced that the function never took, and a literal NUL byte
  written into a PHP source. PHP parsed both. Only measuring the page, and checking file integrity,
  surfaced them.

**Rule of thumb:** if the only evidence that something is fixed is that a number went green, you have not
finished — open the page and look at the thing you changed.

## Hard rules

- **Import never ships without Export (and the other way round).** Any feature that brings data IN (bookings,
  contacts, entries, settings, presets…) also takes the same data OUT, on ONE screen called **Import / Export**, and
  what it exports imports back in unchanged (same columns / same package shape). Offer a spreadsheet (CSV) for people and
  a full file (JSON, with every setting) for moving a set-up between sites. Example: Bookings → Import / Export
  (`docs/extensions/bookings.md`).
- **Taking money goes through Payments, never a new gateway.** A feature that charges a customer calls the shared
  `payments` extension (`FW_Payments::charge()`, then the `unysonplus_payments_paid` hook) and switches it on with
  `fw_ext_ensure_active( 'payments' )` from the admin action that turns the feature on. Do not add Stripe / PayPal code
  to another extension, and do not list `payments` under `requirements` (`docs/extensions/payments.md`). Discount
  codes, tax rates and invoices come from it too (`FW_Payments_Coupons`, `FW_Payments_Tax`, `FW_Payments_Invoices`):
  do not add another coupon list, tax table or invoice numbering.
- **Products for sale or for show go in the `shop` extension, never a hand-made post type.** A catalogue, a price list with
  enquiries, a product range: `FW_Shop_Products::create()`, the `shop_products` element and catalog mode
  (`docs/extensions/shop.md`). To sell online: `FW_Shop_Checkout::start_selling()`, then a cart, a one-page
  checkout and orders, paid through `payments` (no payment code in the shop). Stock changes only through
  `FW_Shop_Stock`, an order's status only through `FW_Shop_Orders::move()`.
- **Native options before CSS.** If a look is achievable via a Theme Settings
  option, use it. Only fall back to CSS — Theme Settings → Misc → Custom CSS (`misc_custom_css`) or
  the child theme's `style.css` — for things no option covers, and record those as enhancement candidates.
- **Don't hand-edit the assembled folders** (`assembled/unysonplus/`, `assembled/unysonplus-theme/`).
  Edit the working-copy sources (the plugin/theme repos, siblings of this kit — see
  `assemble.ps1 -WorkDevRoot`) and re-`assemble`.
- **Keep the kit current.** Run `pwsh update.ps1` (pull kit + re-assemble sources +
  refresh harness deps) so you build against the latest plugin/theme/playbook, not a
  stale snapshot; `pwsh update.ps1 -Check` reports whether updates exist without changing
  anything.
- **Per-site work happens in a copy of `samples/sample-child-theme/`**, renamed to the
  site slug (procedure in its `README.md`).
- Keep this kit's docs and the two conversion repos **in sync** — a standard added
  here should be reflected there and vice-versa.
- **A converter finding is a MEASURED TUPLE, never a free-text note (ENFORCED).** When the built page
  differs from the source, report it with `send-finding.mjs` carrying `region` · `property` · `got` ·
  `expected` · `construct` · `path` · `twin` · `loss` (+ `recurs`, `note`) — the sender refuses anything
  less (exit 2, printing the shape). `got` / `expected` are `getComputedStyle` / bounding-box values read
  on the BUILT page (the WordPress import = `twin: php`) and the SOURCE at the same viewport; `construct`
  is the source class / rule / tag that carries the value; `path` is the `capture-out/<site>` folder. The
  full contract: `docs/site-build-protocol.md` → "stream each one" and `docs/extensions/site-converter.md`
  → "How to report a discrepancy". A symptom ("headings look wrong") without those cannot be reproduced
  and is dropped at triage.
- **Prove a converter miss in a SANDBOX, then report the repro — never the site patch.** When the built page
  differs from the source: (1) fix the LOOK for the client in your site copy's child theme (its `style.css`)
  — that is where a per-site fix belongs and it is never reported; (2) in a scratch folder OUTSIDE this kit
  (the assembled folders are overwritten by `update.ps1`), cut the failing construct out of the capture with
  `node make-fixture.mjs capture-out/<site> "<selector>"` (a stamped, brand-scrubbed `fixture.html`), run it
  through the PHP twin (`FW_Site_Converter_Sources::build_from_html` on the WP install — the admin import's
  engine) and measure what comes out; (3) send the finding with `"fixture": "@…/fixture.html"` and a
  `solution` phrased as the GENERAL rule ("a `display:block` span inside a heading is a line, not a split
  word") — the sender refuses an unstamped fixture and a `#id{…}` per-site patch. The fixture is what turns
  one page's bug into a golden check; the patch would teach the converter nothing.
- **The report must be RANKED, PROVEN and never a positive (ENFORCED).** `severity` = `layout` ·
  `content-loss` · `style` · `cosmetic` (the maintainer orders the batch by it); a `fixture` carries
  `twin_shows` = the PHP twin's output for it — if that is not the page's miss the fixture reproduces a
  different construct (a one-tile cut of a grid is the lone-card path; a grid needs ≥ 3 repeats) and must be
  re-cut; an `overridden` loss carries `computed` (what `getComputedStyle` returned on the built page and
  which rule won); a note that says "fixed per-site / in chrome.css" must carry the general `solution` (the
  patch you wrote IS the finding); what the converter got RIGHT is one line in the site summary
  (`--summary --positives="…"`), never a POSITIVE finding row. The sender refuses each of these.
- **Before you call it dropped: resolve the presets, read the source's computed value, check the fixture carries the
  property, check the converter version.** A skin on the column's Box Preset / a button's Button Preset is carried —
  `twin_shows` must read the builder node's preset references, not only `custom_css`; `expected` is the source's
  computed value at the same viewport, never an inference from a class; a fixture whose stamp lacks the property in
  `expected` proves a *capture* gap, not a converter drop — say which; compare the service `/health` version with
  `kit-manifest.json` before filing so a batch does not re-report the rules that shipped that morning; and a
  `systematic` finding always ships a fixture. (Items 15–19 of the contract in `docs/extensions/site-converter.md`.)

## Keeping the docs (and the published manual) current when options change

- **Kit docs (`docs/`).** These are the reference base — one markdown per shortcode / option type /
  animation module / extension / Theme Settings tab. When you change a documented surface (a shortcode's
  atts, an option type's value shape, an AE module's effect options, a Theme Settings option), **update
  the matching doc in the SAME turn**, then re-record it: `node docs/sync.mjs check` (lists only docs
  whose *source hash* changed — near-zero tokens), `node docs/sync.mjs stamp <doc.md> …` (re-record
  hash+date after regenerating), `node docs/sync.mjs build` (rebuild the whole manifest baseline). Keep
  docs **generic/public** (no site/brand names). A NEW shortcode/option-type/module/extension → write its
  doc, then `build` (or `stamp`).
- **Published-manual screenshots.** The human manual's shortcode/element pages carry screenshots of each
  element's **options panel** (one per builder-modal tab, except Animations/Advanced) + its backend
  builder canvas. When a shortcode's options change (add/remove/rename an option, change a type, change an
  `image-picker`'s choices), **the affected screenshots must be regenerated** so the manual matches the
  live UI, using the project's screenshot tooling against a running local WP with the plugin+theme active.
  If that WP isn't reachable, say so and list which screenshots are now stale — don't silently skip.
