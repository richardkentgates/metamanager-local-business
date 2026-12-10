# AGENTS.md — MetaManager Local Business

## Purpose

Local business directory add-on for MetaManager. Owns **every listing CPT**:
the 11 industry CPTs (`mmlb_*`, Schema.org LocalBusiness with per-industry
subtype scoping) plus `mm_organization` (Organizations) — moved here from
MetaManager core (2026-12-09; they were wrongly placed in core on
2026-11-12). A former catch-all LocalBusiness CPT was removed: every
LocalBusiness subtype already belongs to an industry group (General is the
catch-all), and the extra type only produced an empty archive. Listing
detail output, vCard/JSON/CSV downloads, and sitemap registration.
MetaManager core keeps only the site-owner profile ("one website, one
business" — MetaManager > Business Profile). Generic product — no site
branding anywhere in the UI.

## Repo & distribution

- Repo: `richardkentgates/metamanager-local-business` (open source)
- **Branches: `dev` → `test` → `main`** with the standard promotion flow
  (`gh workflow run "Promote to Test" --ref dev`, then
  `gh workflow run "Promote to Main" --ref test`) — same rules as the rest of
  the suite (`GITHUB-ACTIONS-RULES.md`; CI auto-bumps the version on every
  dev push; pinned check-ci gates; never merge branches manually).
- **Distribution:** the Promote to Main workflow tags the release and builds
  the install zip (GitHub Releases) — installed manually via Plugins → Add
  New. NOT on apt.
- Depends on **MetaManager** at runtime with an authorized fallback mode
  (below). MetaManager is never required for activation.

## Coding conventions

- PHP: WordPress coding standards (tabs, snake_case functions/variables,
  PascalCase classes, docblocks on public APIs)
- Class prefix `MM_Local_Business_`, constants `MMLB_*`, text domain
  `metamanager-local-business`. Industry CPT slugs are `mmlb_*`; the moved
  listing CPT keeps its existing slug `mm_organization` and rewrite slug
  `organizations` (URLs must never change)
- Security first: sanitize input, escape output, nonces on metabox saves
- No TODO/FIXME/XXX comments in committed code

## Integration contract (MetaManager)

The add-on extends MetaManager through its public surfaces and never patches
it. Keep both sides in sync when this contract changes:

| Concern | Mechanism |
|---|---|
| Schema nodes | `mm_meta_document` filter; listing node additions built by the add-on (`MM_Local_Business_Schema::build_listing_additions()` — the LocalBusiness/Organization branches moved out of core's `MM_Schema_Types::build_node_additions()`) |
| Business type taxonomy | `MM_Mod_Local::get_business_types()` at runtime; bundled snapshot (`MM_Local_Business_Fields::FALLBACK_TYPES`) in fallback mode |
| Button style + label | `MM_Mod_Business_Contact::get_style_settings()` / `MM_Listing_Card_CSS::get_button_text()`; settings live in the `mm_meta_settings` / `mm_meta_contact_style` options (same keys MetaManager reads) |
| Archive layout (Menu/Grid/Vertical) | `MM_Customizer::get_layout()`; same option keys (`mm_meta_settings[schema][archive_layouts][<cpt>]`). Controls join the `mm_archives` Customizer section when MetaManager is active |
| Listings storage | `mm_schema_fields` post meta + `mm_breadcrumb_label` — the same convention as the MetaManager schema CPTs. Field sets: `MM_Local_Business_Fields::listing_fields()` (mm_organization) and the industry GROUPS fields |
| Download URLs | `mmlb_vcard` / `mmlb_json` / `mmlb_csv` query args, plus `mm_vcard` / `mm_json` / `mm_csv` aliases so links generated before the move keep working |
| Sitemaps | `MM_Local_Business_Directory::ensure_sitemap_inclusion()` adds the CPTs to `mm_meta_settings` sitemap settings once per type (`mmlb_sitemap_registered` tracks introduced slugs so admin exclusions are never overridden), then bumps `mm_sitemap_cache_ver` via `MM_Mod_Sitemap_Web::flush_sitemap_cache()` |

## Fallback mode (MetaManager inactive) — authorized exception

The user explicitly authorized fallback logic here (plugin dependency
situation; the workspace no-fallbacks rule is waived for runtime dependency
handling ONLY — never for missing configuration). Without MetaManager the
add-on still registers the CPTs, metaboxes, schema (self-emitted LocalBusiness
JSON-LD via `wp_head`), downloads and templates, using the bundled taxonomy
snapshot and built-in style defaults. Saved MetaManager settings are honored
when present. An admin notice names the mode. No silent fallbacks: the notice
is the fail-loud surface.

## Testing

No test suite yet (manual-install plugin, like the roller). Minimum bar per
change: `php -l` every PHP file, and a live probe listing (create → validate
schema at `POST https://validator.schema.org/validate?url=…` → trash) on a
staging or live site before release.

## Versioning

CI auto-bumps the patch version on every dev push (plugin header +
`MMLB_VERSION` + `CHANGELOG.md`) — never edit versions manually. Never re-tag
broken releases — fix on dev and promote again.
