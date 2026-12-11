# SiteFlicker theme

The WordPress block theme behind [siteflicker.com](https://www.siteflicker.com): the portfolio and services site of John Ray Portuguez, a senior front-end and WordPress developer in Metro Manila, Philippines.

The design is "Terminal Glass": dark by default, with an optional light mode, glass cards and terminal-style touches. Everything is built with core Gutenberg blocks, so every page, header and footer can be edited in the Site Editor. No plugins are needed.

## Requirements

- WordPress 6.6 or newer
- PHP 7.4 or newer

## Installing

1. Zip the `siteflicker` folder, leaving out `.git`, `docs` and `README.md`.
2. In WordPress, go to **Appearance → Themes → Add New → Upload Theme**, choose the zip and activate it.
3. When the theme is first activated, it creates starter pages and content (see `inc/seed.php`).

## Settings

**Settings → SiteFlicker** has these options:

- **Google Analytics 4 ID:** analytics loads only for logged-out visitors, once the page is idle.
- **Default color mode:** dark or light. Visitors can still switch.
- **Open to work:** shows or hides the "open to work" badges.
- **Page cache:** saves finished pages as static files. See below.

## Page cache

`inc/page-cache.php` writes each public page to `wp-content/cache/siteflicker/`. It clears automatically when content, menus, settings or theme files change.

To serve those files without starting WordPress, the server also needs the rewrite rules in [`docs/htaccess-cache-rules.txt`](docs/htaccess-cache-rules.txt). Paste them into `.htaccess` above `# BEGIN WordPress`. Change the host name to your own domain first.

## Folder map

| Path | What it does |
|---|---|
| `theme.json` | Colors, fonts, spacing and block defaults |
| `templates/`, `parts/` | Page templates, header and footer |
| `assets/css/site.css` | All front-end styles, including light mode and the mega menu |
| `assets/js/main.js` | Small front-end scripts: color mode switch, menus, effects |
| `inc/setup.php` | Theme supports, assets and performance clean-up |
| `inc/markup.php` | Helpers that write core-block markup |
| `inc/patterns.php` | Block patterns, header (with the services mega menu) and footer |
| `inc/content.php` | Section and page content |
| `inc/landing.php` | Service and location landing pages, from one registry |
| `inc/seo.php` | Meta tags, canonical URLs, Open Graph, JSON-LD and `llms.txt` |
| `inc/post-types.php` | Projects (case studies and apps) |
| `inc/render.php` | Front-end render filters |
| `inc/editor.php` | A tidier block editor |
| `inc/block-styles.php` | Block style variations |
| `inc/analytics.php` | GA4 loader |
| `inc/page-cache.php` | The page cache |
| `inc/settings.php` | Settings → SiteFlicker |
| `inc/seed.php` | One-time starter content |

## License

GPL-2.0-or-later, the same as WordPress. © John Ray Portuguez. Page copy, the logo and portfolio images belong to SiteFlicker and are not covered by the code license.
