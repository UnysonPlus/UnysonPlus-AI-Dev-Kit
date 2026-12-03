<!-- SPDX-License-Identifier: CC-BY-NC-SA-4.0 -->
# blog extension

Adds Blog Posts functionality (post listing / blog page plumbing) to the framework, relabels the core `post` type to "Blog Posts", and lets a site hide or fully disable the blog when it doesn't run one. **How you get it:** ships **in the core-only plugin zip** (one of only two extensions that do, with `update`); `display => false`, so it is hidden from the Extensions UI. Version: 1.0.4.

## Provides

- **Shortcodes:** none.
- **Settings/options:** a **Blog** panel on **Settings → Writing** (standard WordPress Settings API, registered on the `writing` page — the extension has no card of its own because `display => false`). Two controls:
  - **Rename "Posts"** — option `upw_blog_rename` (`'1'`/`'0'`, default `'1'`). When on, the core `post` type is relabelled to "Blog Posts" across admin + front end (the original Unyson behaviour). Off → WordPress's plain "Posts".
  - **Blog visibility** — option `upw_blog_mode`, one of `on` | `admin` | `full_live` | `off` (default `on`):
    - `on` — show the blog everywhere.
    - `admin` — `remove_menu_page('edit.php')` (hide the Blog Posts admin menu only).
    - `full_live` — the above **plus** remove the `new-post` admin-bar node and the `dashboard_quick_press` / `dashboard_activity` widgets; the front-end blog still works.
    - `off` — the above **plus** a `template_redirect` handler that 404s every blog front-end request (`is_singular('post')`, `is_home()`, `is_post_type_archive('post')`, `is_category/tag/date/author`, and the feed). Guards `is_front_page()`, so a blog-as-homepage site is never 404'd; pages and CPTs are untouched.
- **Public hooks/filters:**
  - `apply_filters('upw_blog_rename', bool)` — override the relabel toggle.
  - `apply_filters('upw_blog_mode', string)` — override the visibility mode (validated against the four allowed values; unknown → `on`).
  - Constant `UPW_BLOG_MODE` — when defined to a valid mode, wins over the option and the filter, and renders the dropdown read-only.

## Notes / gotchas

- **Hidden extension** (`display => false`): it does not appear as a togglable card under Extensions; it loads as core blog support. Its settings live on **Settings → Writing**, not an extension page.
- **Checkbox save gotcha:** `wp-admin/options.php` skips a registered option that is absent from `$_POST`, so an unticked checkbox would never save "off". The rename field renders a hidden `<input name="upw_blog_rename" value="0">` **before** the checkbox so the key is always submitted; the checkbox (`value="1"`) wins when ticked.
- **Non-destructive:** every disabled mode only hides/404s — no posts are deleted. Switching back to `on` restores the blog unchanged.
- Repo: `UnysonPlus-Blog-Extension` (its own extension repo, but bundled `blog`/`update` ride inside the core `UnysonPlus` release).
