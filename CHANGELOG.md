# Changelog

All notable changes to MetaManager Local Business are documented here.

Format follows [Keep a Changelog](https://keepachangelog.com/en/1.0.0/).
Versioning follows [Semantic Versioning](https://semver.org/).

---











## [1.0.16] - 2026-12-10

### Changed
- Auto-incremented version from 1.0.15 to 1.0.16
## [1.0.15] - 2026-12-10

### Changed
- Auto-incremented version from 1.0.14 to 1.0.15
## [1.0.14] - 2026-12-10

### Changed
- Auto-incremented version from 1.0.13 to 1.0.14
## [1.0.13] - 2026-12-09

### Changed
- Auto-incremented version from 1.0.12 to 1.0.13
## [1.0.12] - 2026-12-09

### Changed
- Auto-incremented version from 1.0.11 to 1.0.12
## [1.0.11] - 2026-12-09

### Changed
- Auto-incremented version from 1.0.10 to 1.0.11
## [1.0.10] - 2026-12-09

### Changed
- Auto-incremented version from 1.0.9 to 1.0.10
## [1.0.9] - 2026-12-09

### Changed
- Auto-incremented version from 1.0.8 to 1.0.9
## [1.0.8] - 2026-12-09

### Changed
- Auto-incremented version from 1.0.7 to 1.0.8
## [1.0.7] - 2026-12-09

### Changed
- Auto-incremented version from 1.0.6 to 1.0.7
## [Unreleased]

### Fixed
- Button Styles: hover color no longer paints every button in its regular
  state — the `:hover` suffix now lands on every selector of the comma
  list, not just the last one (same for `:focus`).

### Added
- Third archive layout **Vertical** in the Customizer (MM Archives section):
  the Menu card stacked — image on top, then details, description, and
  button below. Choices, sanitizers, and both CSS files (MetaManager active
  and fallback) cover `vertical`.
- Tag support on every listing CPT (the 11 industries + Organizations):
  `tags` in `supports` plus `register_taxonomy_for_object_type( 'post_tag',
  ... )` — per WordPress core source the taxonomy attachment is what powers
  the Tags UI (core's own `post` type does not declare a `tags` support
  flag); tagged posts appear in that tag's archive.

### Removed
- The catch-all LocalBusiness listing CPT (formerly `mm_business`, renamed
  `mm_localbusiness`). Every LocalBusiness subtype already belongs to one of
  the 11 industry groups — General is the catch-all — so the extra type was
  a duplicate that only produced an empty archive and collided with pages at
  the `businesses` URL slug. `mm_organization` and the 11 industry CPTs are
  unaffected. On sites that ran it, clean the stale option keys
  (`mm_meta_settings` sitemap/archive_layouts, `mmlb_sitemap_registered`,
  `siteorigin_panels_settings` post-types) and trash orphan draft posts.

### Added
- **`mm_organization` listing CPT moved here from MetaManager
  core** (added to core 2026-11-12; the add-on is the exclusive owner of
  listings). Identical registration (rewrite slug `organizations` — URL
  unchanged), field set, metabox, schema output
  (`build_listing_additions()` — core's former Organization branch;
  LocalBusiness branch serves the industries), downloads (`mm_vcard`/
  `mm_json`/`mm_csv` aliases keep old links working), and templates route
  to the generic listing templates. The Directory screen, Directory page,
  Customizer layouts, sitemap registration, and SiteOrigin enablement cover
  all listing CPTs.
- Automated Directory page (`templates/page-mmlb-directory.php`): links to
  every industry CPT archive in Directory-screen order with full archive
  URLs. Registered as a page template (`theme_page_templates`) and routed
  via `template_include`; `ensure_directory_page()` keeps it present on
  activation using MetaManager's non-duplicating page-generator pattern.





## [1.0.6] - 2026-12-09

### Changed
- Auto-incremented version from 1.0.5 to 1.0.6
## [1.0.5] - 2026-12-08

### Changed
- Auto-incremented version from 1.0.4 to 1.0.5
## [1.0.4] - 2026-12-08

### Changed
- Auto-incremented version from 1.0.3 to 1.0.4
## [1.0.3] - 2026-12-08

### Changed
- Auto-incremented version from 1.0.2 to 1.0.3
## [1.0.2] - 2026-12-08

### Fixed
- Menu and dashboard titles use the plugin name (MetaManager Local Business / Local Business), not site branding

## [1.0.1] - 2026-12-08

### Fixed
- Legacy/mixed `sitemap.post_types` shapes are normalized before the directory CPTs are added, preserving previously selected MetaManager types

## [1.0.0] - 2026-12-08

### Added
- Initial release: 11 industry listing CPTs (`mmlb_*`) with group-scoped Business Type subtypes
- Listing Details metabox stored in `mm_schema_fields` (MetaManager convention)
- LocalBusiness schema via MetaManager's node builder (`mm_meta_document`), self-emitted fallback without MetaManager
- Details table with show toggles, vCard/JSON/CSV downloads, map links
- Plugin templates: single + Menu/Grid archive cards (MM Archives setting), SiteOrigin enabled
- MetaManager Button Styles / MM Archives settings integration with fallback defaults
- Sitemap registration (XML + HTML) with admin-exclusion-safe tracking
- Customizer archive-layout controls for the 11 industries
