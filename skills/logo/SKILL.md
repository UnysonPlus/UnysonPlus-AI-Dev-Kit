---
name: logo
description: Design a logo for a Unyson+ site — three concepts as clean SVG, checked at 16 px, in one colour, reversed and in the real header, then installed as the site's header logo, dark-header logo and favicon. Use when asked to make, design, redesign or improve a logo, wordmark, brand mark or favicon for a site, when a site you are building has no logo (only its name as text), or when create-site reaches the identity step.
---

<!-- SPDX-License-Identifier: CC-BY-NC-SA-4.0 -->

# Logo

A logo is an **identifier, not an explanation**: one clear idea, drawn simply, that still works at 16 px in a
browser tab, in one colour, and in reverse on a dark header. This skill makes one for a Unyson+ site from the site
itself (its name, its business, its Theme Settings colours and fonts), shows three concepts, and installs the chosen
one. Reference: [docs/logo.md](../../docs/logo.md).

Two tools, both in this folder:

| Tool | Does |
|---|---|
| `outline-text.py` | Turns text into SVG outlines (any Google Font by name, or a local font file), with the font's own kerning. A logo must never contain live `<text>`: it would change with the visitor's installed fonts. |
| `logo-kit.mjs` | `lint` (what breaks a logo), `sheet` (the test sheet you look at), `export` (SVGs, PNGs, site icon, favicon). |

Needs Python with `fontTools` (`pip install fonttools`) and Node with the kit's `playwright-core` + Chrome.

## 1. Brief — from the site, not a questionnaire

Read before asking: the site name and tagline (`site_info`), what the business does (its pages), the palette and the
heading / body fonts (`describe_theme_settings` or the rendered page's computed styles), and the current logo (look at
the header). Ask only what the site cannot tell you, at most three questions in one message, or state your assumptions
and go straight to concepts. Write the brief in two lines: who it is for, and the one feeling it must give.
When the logo is part of a new site (`create-site`), also follow the design-system rules in
[docs/site-creator/recipes/logo.md](../../docs/site-creator/recipes/logo.md): the heading font, a colour already in
`theme_colors`, the style's shape language, and a mark scoped to the brief's theatre level.

## 2. Three concepts, three different ideas

Not three colourways of one idea. Cover different mark types, for example:

- **Wordmark** — the name alone, made distinctive by one move: a contrasting ampersand or letter, a ligature, a cut,
  colour on one glyph. Cheapest to use everywhere; the default for a name that is short and pronounceable.
- **Symbol + wordmark** — a pictorial or abstract mark beside the name. The symbol should come from the business's
  own world (the oven, the tool, the material), not from a clip-art category (a fork-and-knife for every restaurant).
- **Monogram or emblem** — initials or a contained shape, strong at favicon size.

How to draw them:

- Write each concept as a small script (Python or Node) that writes the SVGs, so a change is a re-run, not a redraw.
  Keep it in the project's working folder (for a Library template: `test-sites/<slug>/logo/`), never in the kit.
- **Lettering:** `python outline-text.py --family "<Google font>" --wght 900 --text "NAME" --tracking 0.03` gives the
  path `d`, its width and cap height (origin = top-left of the capitals). Start from the site's heading font so the
  logo belongs to the site; add a second face only for one contrasting glyph.
- **Shapes:** simple geometry on a round-number grid — `path` with few points, `ellipse`, `rect`, arcs; `fill-rule=
  "evenodd"` for cut-outs. Never an auto-traced bitmap (hundreds of 3-decimal points render fuzzy and cannot be
  edited). No `<text>`, `<image>`, `<style>`, classes or scripts.
- **Colour:** the site's own palette. The main lockup uses the dark text colour plus at most one accent; the
  reverse version swaps the text colour for the light one. One accent, used on the idea (the flame, the ampersand),
  not spread around.
- **Files per concept** (in one folder): `<id>.svg` (for light backgrounds), `<id>-reverse.svg` (for dark),
  `<id>-mark.svg` (the symbol alone, for the favicon). Give the SVG root `viewBox`, `width` and `height`.

## 3. Check — look at the sheet, then fix

```
node logo-kit.mjs lint  <folder>
node logo-kit.mjs sheet <folder> --name "Site Name" --light "#F5EFE8" --dark "#110E0C" --accent "#FF5B1F"
```

Open `sheet.png` and judge each concept, in writing, on: **16 px** (does the mark survive, or is it a blob?),
**one colour** (does the idea still read without the accent?), **reverse** (does it hold on the dark header?),
**the header at real size** (is the symbol big enough beside the name; does it fight the menu?), **distinctiveness**
(could it be any other business in the category?). Fix what fails and re-run before showing anyone: the first pass
usually draws the symbol too small for its wordmark.

## 4. Show the concepts and STOP

Show the sheet, one line per concept (the idea and where it is strongest or weak), and your recommendation. Do not
install anything until the person picks one; then refine the pick (spacing, weight, the accent) if they ask.

## 5. Export and install

```
node logo-kit.mjs export <folder> <id> --icon-bg "#110E0C"
```

writes `export/<id>/`: `logo.svg`, `logo-reverse.svg`, `mark.svg`, `logo@2x.png`, `logo-reverse@2x.png`,
`site-icon-512.png`, `apple-touch-icon-180.png`, `favicon-32.png`. `--icon-bg` puts the mark on a rounded tile, which
keeps it visible on both light and dark browser tabs (leave it out for a transparent icon).

Install on the site (MCP tools of the site's AI Assistant):

1. `upload_media` the SVGs and `site-icon-512.png` — into the **site's own** Media Library, so each has a real
   `attachment_id` there (Theme Settings re-resolves logos from the attachment id; a URL from another site falls back
   to the text logo). SVG uploads are allowed for administrators only (`wp media import` needs `--user=<admin>`).
2. `update_theme_settings` → `header_logo`: `logo_type.logo_type = "simple"`, and under `logo_type.simple`:
   - `image` = the version that suits the header's normal background (`logo-reverse.svg` on a dark header);
   - `transparent_image` / `sticky_image` / `mobile_image` **only when they really differ** from `image` (a light
     header that turns transparent over a dark hero needs `transparent_image` = the reverse logo). Leave them empty
     otherwise: each one is another `<img>` in the header, and a variant that is just a copy of `image` has nothing
     to switch to.
   - `width` = **a pixel width, always**: about 3.5-4.5 x the header's menu text height for a horizontal lockup
     (200-240 px is typical). Left empty, the logo scales to the header's height and a wide lockup comes out far too
     big (Ember & Rye: 316 px wide, crowding the phone menu button, against 220 px set).
   - `alt` = the business name; `logo_tagline_show = "no"` when the logo carries the name.
   - `header_logo.favicon` = `site-icon-512.png` (PNG, not SVG); it is synced with the WordPress Site Icon.
   Full option reference: [docs/theme-settings/header.md](../../docs/theme-settings/header.md). The width reaches the
   page through the generated stylesheet (`--logo-width`); if you set the option outside Theme Settings / the MCP tool,
   rebuild it (`unysonplus_hf_regenerate_css()`), or the `<img>` gets its width while the CSS keeps the old size.
3. A footer that shows the name: use the **Footer Logo** element with the reverse or main SVG, not a text element.
4. `render_check`, then screenshot the header at 1440 px and 390 px, at the top of the page **and scrolled** (the
   sticky header), on every page, and look at them: one logo, at the width you set, clear of the menu button on the
   phone. Say that `undo_theme_settings` reverts the change.

For a **Library template**, also copy `export/<id>/` into the template's source folder, so the export and every
starter-site package carries the logo files.

## Going further

For a full identity (brand guidelines, sub-brands, patterns, motion logos, a presentation board), the third-party
**`logo-design`** skill (installed separately in `~/.claude/skills`) goes deeper. It is not bundled in the kit: it
carries a library of other companies' logos for reference, which the kit does not redistribute. This skill is enough
for a site's logo and favicon.
