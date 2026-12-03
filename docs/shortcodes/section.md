<!-- SPDX-License-Identifier: CC-BY-NC-SA-4.0 -->
# `section` — page band

One per band of the page — the **classic** Bootstrap section. Node:
`{ type:'section', _items:[…columns], atts:{…} }`. Carries the shared `common` + `fx` blocks (see
`README.md`); its atts below. Section spacing/background are **options** here — don't reach for CSS for
them.

> **Modern default:** a section's children are **flexbox Divs** now, not grid columns. New pages build a
> band with a **flexbox `<section>` Div** (`html_tag:section`) holding nested Divs — see
> [`flexbox.md`](flexbox.md); the "Section" tile in the palette is that flexbox Div, not this classic
> `section` shortcode. This classic `section` (with grid `column`s) remains fully supported for existing
> pages.

## atts (section-specific)

| key | type | default | notes |
|---|---|---|---|
| `variant` | string | `''` | reserved |
| `is_fullwidth` | bool | `false` | `true` = edge-to-edge; container caps content otherwise |
| `container_width` | multi-picker | `{preset:'inherit'}` | preset: `inherit` (Inherit / global width) `narrow` (Narrow 768px) `medium` (Medium 896px) `wide` (Wide 1024px) `custom` (Custom…) — `{preset:'custom',custom:{custom_width:{value,unit}}}` for Custom |
| `bg_color` | compact color | `{predefined:'',custom:''}` | quick solid background (prefer `background` for full control) |
| `background` | background-pro | see below | color / gradient / image / **video** layers — see `../option-types/background-pro.md` |
| `backdrop_blur` | unit-input | `{value:'',unit:'px'}` | **Glass band.** `backdrop-filter:blur()` (+ `-webkit-`) on the whole section — needs a translucent `background` color to reveal what's behind (e.g. an overlapping/sticky band over an image). Empty/0 = off. Site-wide default = theme `--glass-*` token. |
| `padding_top` / `padding_bottom` | spacing-scale | `''` | e.g. `'pt-section'`, `'pb-sectionlarge'`, or responsive `{base,md,lg}` |
| `min_height` | multi-picker | `{preset:'auto',custom:{custom_height:{value:'',unit:'px'}}}` | preset: `auto` (Auto / fit content) `40vh` (40% of viewport) `60vh` (60% of viewport) `80vh` (80% of viewport) `100vh` (Full viewport / 100vh) `custom` (Custom…) |
| `content_valign` | select | `'top'` | columns vertical align (option id `column_valign`): `stretch` (Default / Stretched) `top` `center` `bottom` |
| `column_halign` | select | `'default'` | columns horizontal align: `default` (Left / Default) `center` `right` `between` (Space Between) `around` (Space Around) `evenly` (Space Evenly) |
| `gap` / `gap_x` / `gap_y` | string | `''` | column gap overrides |
| `background_color` / `background_image` / `video` / `bleed_illustration` | legacy | `''` / bgImage / `''` | keep present (empty) for validation |
| `bleed_layout` | object | `{bleed_enabled:'no',yes:{}}` | edge-bleed illustration |

`background_image` empty shape: `{type:'custom',custom:'',predefined:'',data:{icon:'',css:[]}}`.

## Ready-to-use example (dark section with a background VIDEO)

```json
{ "type":"section", "_items":[ /* columns */ ], "atts":{
  "variant":"", "is_fullwidth":false, "container_width":{"preset":"inherit"},
  "bg_color":{"predefined":"","custom":""}, "background_color":"",
  "background_image":{"type":"custom","custom":"","predefined":"","data":{"icon":"","css":[]}},
  "video":"", "bleed_illustration":"", "bleed_layout":{"bleed_enabled":"no","yes":{}},
  "padding_top":"", "padding_bottom":"", "gap":"", "gap_x":"", "gap_y":"",
  "min_height":{"preset":"auto","custom":{"custom_height":{"value":"","unit":"px"}}},
  "content_valign":"top", "column_halign":"default",
  "background":{
    "color":{"value":{"predefined":"","custom":"#000000"}},
    "gradient":{"data":{"type":"linear","angle":90,"stops":[]}},
    "image":{"src":[],"position":"center center","size":{"selected":"cover","custom":""},"repeat":"no-repeat","attachment":"scroll"},
    "video":{"enabled":"yes","external_url":"","source_mp4":{"attachment_id":"","url":"<mp4-url>"},"source_webm":[],"poster":{"attachment_id":"","url":"<poster-url>"},"fallback":[],"loop":"yes","autoplay":"yes","mute":"yes","playsinline":"yes","allow_interaction":"no"},
    "advanced":[]
  },
  "animation":{"enable":"no","yes":{"effect":"","speed_preset":"","advanced_tweaks_heading":"","delay":0,"custom_duration":0,"repeat_count":1,"loop_forever":"no","replay_on_scroll":"no","easing":""}},
  "unique_id":"<32-hex>","css_id":"","css_class":"my-hero","custom_css":"","element_position":"","element_overflow":"","responsive_hide":[],"dc_logged":"","dc_roles":[],"dc_start":"","dc_end":"","custom_attrs":[]
}}
```

## Notes / gotchas
- **Background video needs a POSTER.** With `video.enabled:'yes'` you MUST also set `poster` (an
  image) — the formstone bg-video JS builds the `<video>` from `source:{mp4,poster}` and **won't
  inject it if `poster` is missing** (the band renders black). The video also renders via JS on
  load; the section just carries the class + `data-background-options`.
- A section over a bg video is **transparent by default** — don't fill `bg_color`/`background.color`
  with black if you want the video visible (or you'll cover it).
- Section **padding uses the spacing scale**, not px. For exact px matches, that's a case for
  Custom CSS (Misc → Custom CSS), scoped by `css_class`.
- `custom_css` with the `selector` keyword targets the section's `.u{hash}` wrapper (e.g. the
  bg-video overlay tint: `selector .fs-background-container::after{…}`).

- **`color_mode`** (Styling tab, select; 8d): `""` = same as the page, or a Colour Mode slug from Theme Settings `color_modes` → class `fw-mode-{slug}`; the element and everything inside take that mode's palette, text and background. See `theme-settings/colors.md` → Colour Modes.
