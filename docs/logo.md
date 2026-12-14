<!-- SPDX-License-Identifier: CC-BY-NC-SA-4.0 -->

# Logo tools — reference

The kit's **`logo`** skill ([skills/logo/SKILL.md](../skills/logo/SKILL.md)) designs a site's logo: three concepts
as clean SVG, a test sheet, then the chosen one installed as the header logo, the dark-header logo and the favicon.
This page is the reference for its two tools. Public guide: docs.unysonplus.com/ai-dev-kit/logo.

## `outline-text.py` — text to SVG outlines

```
python skills/logo/outline-text.py --text "EMBER & RYE" (--family "Big Shoulders" | --font file.ttf)
       [--wght 900] [--italic] [--size 100] [--tracking 0.03] [--svg out.svg] [--fill "#111"]
```

| Option | Meaning |
|---|---|
| `--family` | A Google Fonts family name. The static TTF for `--wght` (and `--italic`) is downloaded once and cached in the system temp folder (`unysonplus-logo-fonts/`). |
| `--font` | A local `.ttf` / `.otf` instead (a client's licensed font). |
| `--size` | Font size in SVG units (default 100). |
| `--tracking` | Letter-spacing in em added after each letter (0.03 = 3% of the size). |
| `--svg` | Also write a standalone SVG of the text. |

Prints JSON: `d` (the path, coordinates rounded to 2 decimals), `width`, `height` / `capHeight`, `ascent`,
`descent`, `size`, `font`. The origin is the **top-left of the capitals**, so a script places it with
`translate(x y)`. Kerning comes from the font's GPOS pair tables (formats 1 and 2) or its old `kern` table; there is
no shaping, so scripts that need it (Arabic, Devanagari) are out of scope. Use it from Python by loading the file
with `importlib` and calling `fetch_google(family, wght, italic)` and `outline(font_path, text, size, tracking)`.

Licensing: Google Fonts are under the OFL or Apache licence, both of which allow their use in a logo. A local font's
licence must allow logo use (many desktop licences do; check webfont-only ones).

## `logo-kit.mjs` — lint, sheet, export

A concept is a set of files in one folder named by its id: `<id>.svg` (light backgrounds, required),
`<id>-reverse.svg` (dark backgrounds), `<id>-mark.svg` (the symbol alone), `<id>-mark-reverse.svg` (the symbol for a dark
icon tile). The optional ones fall back to `<id>.svg` (and `-mark-reverse` to `-mark`).

| Command | Does |
|---|---|
| `lint <folder or files>` | Flags: no `viewBox`; live `<text>`; raster `<image>`; `<style>` or `class=`; scripts or `on*=` handlers; more than 40 coordinates with 3+ decimals (auto-traced); files over 40 KB. Exit code 1 when anything needs fixing. |
| `sheet <folder> [--name] [--light] [--dark] [--accent]` | Writes `<folder>/sheet.png`: per concept, the lockup on light and dark, as one-colour black and white silhouettes (a CSS mask of the SVG, so any accent colour is ignored), in a mock header at 40 px and 32 px tall with the accent as the button colour, the mark at 64 / 32 / 16 px, and a browser tab at 16 px. Missing `-mark` / `-reverse` files are noted in the row title. |
| `export <folder> <id> [--icon-bg] [--icon-pad 0.16]` | Lints first (refuses on any issue), then writes `<folder>/export/<id>/`: `logo.svg`, `logo-reverse.svg`, `mark.svg`, `logo@2x.png` and `logo-reverse@2x.png` (160 px tall, transparent), `site-icon-512.png`, `apple-touch-icon-180.png`, `favicon-32.png` (the mark scaled to fill the tile less `--icon-pad` per side; on a rounded `--icon-bg` tile when given, using `-mark-reverse.svg` there when it exists, else transparent). Also copies `mark-reverse.svg` when present. |

`playwright-core` is resolved from the kit's `tools/measure` install, the capture service's install, or `KIT_MODS`;
it launches the system Chrome and falls back to Playwright's own Chromium.

## Where the result goes on a site

| File | Theme Settings option (`header_logo`) |
|---|---|
| `logo.svg` or `logo-reverse.svg` | `logo_type.simple.image` (with `logo_type.logo_type = "simple"`): the one that suits the header's background |
| the other one | `logo_type.simple.transparent_image` / `sticky_image` **only** when the header changes background (leave them empty otherwise) |
| (a number) | `logo_type.simple.width` in px, always (200-240 px for a horizontal lockup); empty scales the logo to the header height, too big for a wide lockup |
| `site-icon-512.png` | `favicon` (synced with the WordPress Site Icon) |
| `logo.svg` / `logo-reverse.svg` | the footer's **Footer Logo** element |

Upload each file to the site's own Media Library first (`upload_media`): logos are re-resolved from their
`attachment_id` on render, see [theme-settings/header.md](theme-settings/header.md).

## Limits

- It draws what the agent writes: the quality of the idea is the agent's. The sheet is there to catch a weak one.
- Not a full identity system (guidelines, patterns, motion). The third-party `logo-design` skill covers that and is
  recommended, not bundled: it ships other companies' logos as references.
- Letters only from fonts; hand-drawn lettering means drawing paths.
