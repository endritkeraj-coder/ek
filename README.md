# CNVP Foundation WordPress Redesign Blueprint

This repository contains a starter implementation to migrate CNVP Foundation from a legacy PHP website to WordPress with:

- A **custom responsive theme** (`wp-content/themes/cnvp-foundation`)
- A **core content plugin** for NGO-specific data modeling (`wp-content/plugins/cnvp-core`)
- A structure oriented around storytelling, donor visibility, multilingual expansion, publication workflows, and a clean newsroom.

## Included architecture

### Theme: `cnvp-foundation`

- Nature-centered visual system (green palette, soft cards, high contrast)
- Mobile-first responsive layout
- Front page sections for:
  - Hero narrative
  - Featured projects
  - Impact metrics
  - Newsroom highlights
- Archive and single templates for scalable content browsing
- Accessible semantic structure and keyboard-friendly navigation

### Plugin: `cnvp-core`

Custom post types:

1. `project`
2. `news`
3. `publication`
4. `vacancy`
5. `team_member`
6. `country_page`

Taxonomies:

- `project_theme` (hierarchical)
- `country` (hierarchical)
- `donor` (flat)

Admin/editor support:

- REST-enabled content model (Gutenberg/Headless ready)
- Example custom metadata (`project_status`, publication file URL, vacancy deadline)
- Extra admin columns for country visibility on key content lists

## How this addresses the brief

- **Impact storytelling:** purpose-built homepage narrative and metric band.
- **Project discoverability:** dedicated `project` CPT + archives + thematic/country taxonomies.
- **Multilingual-ready structure:** content split by durable post types/taxonomies; can be paired with Polylang or WPML.
- **Donor visibility:** donor taxonomy attached to projects.
- **Publication management:** dedicated publication CPT with file URL metadata.
- **Clean newsroom:** standalone `news` post type and newsroom section.
- **Non-technical editing:** Gutenberg-compatible post types and simplified admin lists.
- **Performance and SEO foundation:** lightweight CSS/JS, semantic templates, mobile responsive defaults.

## Local setup

1. Copy this repository into your WordPress root.
2. Activate theme: **Appearance → Themes → CNVP Foundation**.
3. Activate plugin: **Plugins → CNVP Core Content Model**.
4. Configure menus in **Appearance → Menus**.
5. Create sample entries for each content type.
6. Visit **Settings → Permalinks** and save once to flush rewrites.

## Recommended next implementation phase

- Add multilingual plugin integration (Polylang/WPML field mapping).
- Add Advanced Custom Fields or native block patterns for richer editorial blocks.
- Implement country landing templates and donor logo components.
- Add newsroom filters (country/theme/year) and publication download tracking.
- Add SEO plugin presets and schema for organization/project/publication entities.
