# Easy Maintenance Mode

WordPress plugin to put a site in maintenance mode, with a maintenance page built from blocks, patterns or plain HTML.

## Features

- **Maintenance Pages** (custom post type, admin menu *Maintenance*). Create as many as you like and pick one in the settings.
  - **Page template** per page: *Canvas* (full width), *Centered* (narrow column) or *Boxed* (card on the primary color).
  - **Content source**: blocks & patterns from the editor, or **plain HTML** (a fragment placed inside the template, or a full `<!DOCTYPE html>` document sent as-is). Plain HTML needs the `unfiltered_html` capability.
  - New pages offer full-page starter patterns: *Coming soon*, *Background media*, *Simple message*.
- **Blocks** in the *Easy Maintenance Mode* inserter category:
  - **Hero — Image**: heading, description, optional button, image left/right.
  - **Hero — Background Media**: heading and description over a background image or video with color overlay.
  - **Content**: optional heading plus any blocks inside.
  - **Subscription Form**: Plain HTML, Contact Form 7 or Brevo. CF7 and Brevo appear only when those plugins are active.
  - **Footer**: two columns, each with an optional image (logo) and text for links or copyright.
- **Patterns** for each block in the *Easy Maintenance Mode* pattern category.
- **Settings › Easy Maintenance Mode**: on/off switch, maintenance page, heading and body Google Fonts, primary/secondary/accent colors, with a live preview.

## Behavior

- Visitors get the selected page with HTTP **503** and `Retry-After`, so search engines don't index the maintenance page.
- Logged-in users who can `edit_posts` see the normal site (filter: `emm_bypass_capability`).
- If no published page is selected, a built-in message is shown.
- An admin bar item and admin notice remind you when maintenance mode is on.

## Development

No build step: blocks are dynamic (`render.php`), and the editor script (`assets/js/blocks.js`) uses `wp.element.createElement` directly.

```
easy-maintainance-mode.php      Plugin header and bootstrap
includes/                       Core classes (post type, front end, blocks, patterns, settings)
blocks/<name>/block.json        Block metadata and attributes
blocks/<name>/render.php        Front-end markup
patterns/                       Block and full-page patterns
templates/maintenance.php       Maintenance page document
assets/                         CSS, JS and placeholder images
```

### Filters

| Filter | Purpose |
| --- | --- |
| `emm_bypass_capability` | Capability that can browse the site during maintenance (default `edit_posts`). |
| `emm_skip_request` | Return `true` to let a request through. |
| `emm_retry_after` | Seconds sent in the `Retry-After` header (default 3600). |
| `emm_google_fonts` | Fonts offered in the settings. |
| `emm_page_templates` | Page template choices. |
| `emm_template_file` | Path to the maintenance document template. |
