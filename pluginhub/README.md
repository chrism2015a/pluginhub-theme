# PluginHub — WordPress Theme

A modern WordPress theme for sites that sell **WordPress and WooCommerce plugins**: plugin directory, product-style landing pages, category filters, and full WooCommerce integration.

## Version

**1.1.0** — keep these three in sync on every release:

| Location | Where |
|---|---|
| `style.css` | `Version:` header |
| `functions.php` | `PLUGINHUB_VERSION` constant |
| `README.md` | this line |

### Versioning scheme

| Segment | Meaning |
|---|---|
| `1.x.x` (major) | breaking changes — removed templates/functions, incompatible markup |
| `x.1.x` (minor) | new features — new templates, theme options, integrations |
| `x.x.1` (patch) | minor changes and bug fixes |

## Features

- **Plugin directory** — custom post type `plugin` with `plugin_category` taxonomy, meta box for price/rating/installs/docs URL
- **Front page** — hero (Customizer-editable), featured plugins grid, category grid, CTA section
- **Plugin cards** — star ratings, free/freemium/paid/subscription price labels
- **WooCommerce support** — shop wrapper, gallery zoom/lightbox/slider, product grid
- **Sticky header** with cart badge and responsive mobile nav
- **Footer widget areas**, blog cards, comments styling, 404 page
- Translation-ready (text domain `pluginhub`), accessible markup

## Installation

1. Zip the theme folder (or upload via Appearance → Themes → Add New → Upload).
2. Activate **PluginHub**.
3. (Recommended) Install and activate WooCommerce.
4. Add plugins under **Plugins → Add New** and assign categories.
5. Set a static front page under Settings → Reading, or let WordPress use `front-page.php` automatically.
6. Customize the hero under **Appearance → Customize → Homepage Hero**.

## Template map

```
style.css               Theme header (version lives here)
functions.php           Setup, assets, WooCommerce support
front-page.php          Homepage: hero, featured, categories, CTA
index.php               Blog fallback
single.php              Blog post
page.php                Static page
single-plugin.php       Plugin product page
archive-plugin.php      Plugin directory + category filters
taxonomy-plugin_category.php
search.php              Search results
404.php                 Not found
comments.php            Comment list + form
woocommerce.php         WooCommerce catalog wrapper
header.php / footer.php Chrome + nav + footer widgets
inc/template-tags.php   Ratings, price labels, meta rows
inc/plugin-cpt.php      Plugin CPT, taxonomy, meta box
inc/customizer.php      Hero options
assets/css/main.css     All styles
assets/js/main.js       Mobile nav toggle
screenshot.png          Theme screenshot (1200x800)
```

## Releasing

1. Bump the version in all three locations per the scheme above.
2. Commit, tag `vX.Y.Z`, push.
3. Publish a GitHub Release from the tag with release notes.