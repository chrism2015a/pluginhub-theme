# PluginHub — WordPress Theme

A modern WordPress theme for sites that sell **WordPress and WooCommerce plugins**. Products are managed with **WooCommerce** (no separate post type): the shop is the plugin directory, with product-style landing pages and category filters.

## Version

**1.2.0** — keep these three in sync on every release:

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

- **WooCommerce-powered directory** — plugins are WooCommerce products in the `product_cat` taxonomy; optional `featured` product category drives the home page grid
- **Front page** — hero (Customizer-editable), featured plugins grid, category grid, CTA section
- **Plugin cards** — star ratings, free/freemium/paid/subscription price labels
- **WooCommerce support** — shop wrapper, single-product template with add-to-cart, gallery zoom/lightbox/slider, product grid
- **Sticky header** with cart badge and responsive mobile nav
- **Footer widget areas**, blog cards, comments styling, 404 page
- Translation-ready (text domain `pluginhub`), accessible markup

## Installation

1. Zip the theme folder (or upload via Appearance → Themes → Add New → Upload).
2. Activate **PluginHub**.
3. (Recommended) Install and activate WooCommerce.
4. Install and activate **WooCommerce**, then add plugins under **Products → Add Product** and assign a **Product category** (create a `featured` category to control the home page grid).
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
single-product.php      Product landing page (add-to-cart)
archive-product.php     Plugin directory + category filters
taxonomy-product_cat.php
search.php              Search results
404.php                 Not found
comments.php            Comment list + form
woocommerce.php         WooCommerce catalog wrapper
header.php / footer.php Chrome + nav + footer widgets
inc/template-tags.php   Ratings, icon fallback helpers
inc/woocommerce.php     Shop URL helper, product card, admin notice
inc/customizer.php      Hero options
assets/css/main.css     All styles
assets/js/main.js       Mobile nav toggle
screenshot.png          Theme screenshot (1200x800)
```

## Releasing

1. Bump the version in all three locations per the scheme above.
2. Commit, tag `vX.Y.Z`, push.
3. Publish a GitHub Release from the tag with release notes.