# A video from a website

`studio-website.mjs` reads a website the way the Studio's **A website** start does (that one runs only from the Studio's
own AI assist), and gives an agent the same start: the site's real words, colours, fonts and pictures in a folder, and a
starter scene built from them. No AI runs inside the tool; the agent that calls it writes the rest.

| CLI | MCP tool | Output |
|---|---|---|
| `from-website <https://…> [--format 9x16\|1x1\|4x5\|16x9] [--out folder] [--read-only] [--player url]` | `scene_from_website` (`url`, `format`, `out`, `scene`) | a folder with `site.json`, four pictures and `scene.json`, then Check scene; the MCP tool also returns the top of the page as an image |

The default folder is `website-<host>` where the kit runs. About a minute (the page is opened twice, desktop and
phone).

## What it saves

| File | What it is |
|---|---|
| `site.json` | `facts`: `title`, `description`, `siteName` (og:site_name), `headline` (the h1), `subheads` (up to 8 visible h2/h3), `paragraphs` (up to 5, 40-280 characters), `buttons`, `cta` (the call to action: the first link drawn as a button after the headline, outside the header, nav and footer), `colors` (page, text, headline, button), `heroBackground` (the colour behind the headline, or `image`), `accent` (the first painted button's colour that is not white or black), `fonts` (headline, body), `logo` (the header image's address), `url`, `host`. `files`: each picture's path and size. |
| `page.jpg` | The whole page, 1440 wide, at most 7200 tall (`cut: true` when the page is longer). |
| `phone.jpg` | The whole page on a phone (390 wide at 2x, so 780 pixels), at most 6400 page pixels tall. |
| `top.jpg`, `next.jpg` | The first two screens at 1440 x 900. |

**How the long pictures are taken:** the page is reloaded (so a scroll-driven hero shows its first state), then
photographed one screen at a time, each screen given up to about 4 seconds to load its pictures, and joined in the
browser's canvas. A single full-page screenshot
makes the window as tall as the page, which stretches every section sized to the screen (`100vh`) and breaks scroll
animations: the result has blank bands. Fixed and sticky parts (the header, a chat button) appear on the first screen
only. Before that the page is scrolled to the bottom and back once, so late pictures start loading. A screenshot kept
waiting (a web font that never finishes) is tried three times.

Text is read as displayed (`innerText`), with `*asterisks*` removed.

## The starter scene

Every word in it comes from the page; nothing is invented.

1. **The page in a browser window** (0 to about 7.5 s): our own plain bar (three dots and the address field with the
   site's host, in the site's font) and the page under it with the `scroll` preset. The address sets the bar's size:
   at least 2.1 % of the stage's width on 16:9 and 3.3 % on the other shapes (watched on a phone), which Check scene
   reads as big enough; the bar is 2.4 times that. It opens on the header, holds it half a second, then the scroll
   eases in and runs at about 620 px a second on a 1920 px wide stage. 16:9 and 1:1 show `page.jpg`; 9:16 and 4:5 show
   `phone.jpg`. The window's layers fade out together as the headline arrives.
2. **The headline** (a `headline` beat: the h1, with the description or first paragraph under it).
3. **The page again, further down** (3.4 s, continuing the scroll), so the picture changes between the words. Left out
   when the page is too short to scroll.
4. **The site's own section names** (a `list` beat titled with the site's name, from 3-4 subheads of three or more
   words), only when there are enough of them.
5. **The close**: the site's name, its call-to-action label and its host, with the usual Kinetic Scenes credit.

Colours: the hero's colour behind the headline (a dark `#111418` when the hero is a photo with light words, the page
colour otherwise), the headline's colour for the words, the painted button's colour as the accent. Font: the headline's
first font (the player loads it from Google Fonts when it is there). Beats 2, 4 and 5 are an ordinary outline
([beats.md](beats.md)); the browser windows are added round it, and every marker is kept (`0 website`, `1 headline`,
`website, further down`, `2 list`, `3 close`). The cover frame (`posterTime`) is 1.2 s into the headline.

## What the agent does next

- **Look first:** the MCP tool returns `top.jpg`; open `page.jpg` / `phone.jpg` too before choosing what to show.
- **Make it the person's video:** their angle, a voice-over (`voice_over`), music, more beats from `site.json`'s words.
  Never add claims, prices, numbers or names the page does not say.
- **A website must look like a website:** open on the header, keep the bar with the address on screen while the page
  scrolls, scroll at a lively speed, and put captions over the page as plain film subtitles (small white words on a
  see-through black box at the bottom), never as coloured pills that read like part of the site.
- More scrolling shots: copy a browser window's layers (the background, the page, the bar, the dots, the field, the
  address) and change the page clip's `from` / `to`; they are separate layers placed to line up, so move them together.
- Check scene notes to expect: "the picture stands still" on long headline or list beats (add a picture, a cut-out or a
  move), and the outline's "no weight 800" note for some fonts.
- Hand it over with `project_save` (the pictures are copied into the project's `media/`); do not render until asked.

## Limits

- Pages behind a sign-in, a cookie wall that covers the page, or a bot check are read as they show to a new visitor.
- A page longer than 7200 desktop (6400 phone) pixels is cut there; the scroll shows its top part.
- Scroll-pinned sections (a hero that stays while its content changes) are photographed in the state each screen shows.
- `cta` falls back to the first button near the headline when no link drawn as a button follows it; check it in
  `site.json`. Menus, sliders and sound buttons are skipped when a real link is there.
- No logo picture is downloaded; `facts.logo` is its address.

**Source:** `studio-website.mjs` (reader and starter), the `scene_from_website` tool in `studio-mcp.mjs`, the
`from-website` command in `studio-cli.mjs`. The Studio's own quick scene is `studioQuick` in `studio-director.mjs`.
