# Young Globes — Custom WordPress Theme

A custom, block-first WordPress theme for **Young Globes**, a digital product
studio. Converted from the static marketing site into a fully editable theme
built on **Bootstrap 5**, an **SCSS architecture**, and **native Gutenberg
blocks**, with a **Resources** custom post type and two custom taxonomies.

---

## Highlights

| Requirement | How it's met |
|---|---|
| **Gutenberg editor** | All blocks are native (`block.json` + server render). `theme.json` + editor palette/fonts. |
| **Reusable custom blocks** | 11 blocks under the **Young Globes** category (hero, services grid, stats, logos, case studies, feature split, process steps, CTA band, testimonials, section heading, resource grid). |
| **Resources CPT** | `resource` post type, REST/Gutenberg enabled, with archive + single templates. |
| **Taxonomies** | `resource_type` (hierarchical) and `priority_topic` (tag-like), each with its own template. |
| **Archive & single templates** | `archive-resource.php`, `single-resource.php`, `taxonomy-resource_type.php`, `taxonomy-priority_topic.php`. |
| **WP coding standards + Bootstrap** | Escaped output, text-domain i18n, modular `inc/`. Bootstrap 5 compiled into the theme stylesheet; JS bundle vendored. |
| **SCSS structure** | 7-1-style `assets/scss/` (abstracts, base, layout, components, sections, blocks). |
| **Separate template parts** | `template-parts/{header,footer,content,cards,sections}`. |
| **All PHP/CSS/JS generated** | Templates, compiled `assets/css/`, `assets/js/`. |

---

## Project structure

```
youngglobes/
├── style.css                  Theme header (+ minimal fallback)
├── functions.php              Bootstraps the inc/ modules
├── theme.json                 Gutenberg settings (palette, fonts, layout)
├── front-page.php             Homepage (page blocks, or default block composition)
├── index.php / archive.php / single.php / page.php / search.php / 404.php
├── archive-resource.php       Resources archive
├── single-resource.php        Single resource
├── taxonomy-resource_type.php Resource Type term archive
├── taxonomy-priority_topic.php Priority Topic term archive
├── comments.php / searchform.php / sidebar.php / header.php / footer.php
├── page-templates/
│   ├── page-contact.php       "Contact" template (offices + enquiry form)
│   └── page-careers.php       "Careers" template (perks + roles accordion)
├── inc/
│   ├── setup.php              Supports, menus, image sizes, editor palette
│   ├── enqueue.php            Styles & scripts
│   ├── template-tags.php      Helpers + ported SVG icon set
│   ├── class-bootstrap-nav-walker.php
│   ├── post-types.php         Resources CPT + meta
│   ├── taxonomies.php         Resource Type + Priority Topic
│   ├── blocks.php             Block category, registration, demo data
│   ├── customizer.php         Contact / social / footer settings
│   └── contact.php            Native contact-form handler
├── blocks/                    One folder per block (block.json + render.php)
│   ├── hero/ services-grid/ stats/ logos/ case-studies/ feature-split/
│   ├── process-steps/ cta-band/ testimonials/ section-heading/ resource-grid/
├── template-parts/
│   ├── header/site-header.php  footer/site-footer.php
│   ├── content/                content-{single,page,resource,none}.php
│   ├── cards/                  card-{post,resource}.php
│   └── sections/               page-hero.php
└── assets/
    ├── scss/                  Source SCSS (7-1 architecture)
    ├── css/                   Compiled: theme.css, editor.css
    ├── js/                    theme.js (front-end), blocks-editor.js (editor)
    ├── vendor/bootstrap/      bootstrap.bundle.min.js
    └── images/
```

## Dynamic mega menu

The primary navigation supports a **dynamic, editor-controlled mega menu** (the
wide multi-column panel with an icon + blurb per service). It is driven entirely
by **Appearance → Menus** — nothing is hard-coded:

1. Build a **Primary** menu and add a top-level item (e.g. *Services*) with child
   items nested under it.
2. On the parent item, tick **“Display children as a mega menu”**.
3. On each child item, pick a **Mega-menu icon** and type a one-line blurb in the
   item’s **Description** field (enable *Description* under *Screen Options* if it
   isn’t visible).

The `Youngglobes_Bootstrap_Nav_Walker` then renders that branch as a
`.mega-menu` grid of icon/title/description links; all other items stay as normal
links or Bootstrap dropdowns. On desktop the panel opens on hover (click and
keyboard still work); on mobile it collapses into the offcanvas drawer. Until a
Primary menu is assigned, a ready-made Services mega menu is shown as a fallback
so the feature is visible the moment the theme is activated. The admin controls
live in `inc/mega-menu.php`; the icon set comes from `youngglobes_icon()`.

## Custom blocks

Every block is **server-rendered** (`render.php`) so the front end and the
editor preview share one source of truth. They ship with on-brand demo content,
so they look complete the moment you drop them in, and each exposes inspector
controls for full editing. The **Resource Grid** block queries the Resources CPT
live and can be filtered by Resource Type or Priority Topic.

## Build / development

The theme **ships with compiled CSS**, so it runs as-is. To rebuild styles:

```bash
npm install          # installs sass + bootstrap (dev only)
npm run build        # compile assets/scss → assets/css
npm run dev:css      # watch mode
```

> `node_modules/` is only needed at build time and is git-ignored. The
> compiled `assets/css/*.css` is committed so no build step is required to use
> the theme.

## Installation

1. Copy this folder to `wp-content/themes/youngglobes/`.
2. **Appearance → Themes →** activate **Young Globes**. Activation registers the
   Resources CPT + taxonomies, seeds a few Resource Type terms, and flushes
   rewrite rules.
3. Create a **Primary** menu (Appearance → Menus) — a sensible fallback is shown
   until you do.
4. (Optional) Set a static front page; otherwise the homepage renders the
   default block composition automatically.
5. Create **Contact** / **Careers** pages and assign the matching page templates.
6. Fill in **Appearance → Customize → Young Globes** for phone, email, address
   and social links.

## Requirements

- WordPress 6.4+
- PHP 7.4+

## License

GNU General Public License v2 or later.
