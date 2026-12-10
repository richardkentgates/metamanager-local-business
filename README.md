# MetaManager Local Business

WordPress plugin — a local business directory add-on for [MetaManager](https://github.com/richardkentgates/metamanager-plugin). Industry CPTs for business listings with Schema.org LocalBusiness markup, per-listing details, and vCard/JSON/CSV downloads. Built for publications that sell business listings and need navigation by industry.

## Requirements

- WordPress 6.0+, PHP 8.0+
- **MetaManager** (active) — the directory extends it. With MetaManager active the plugin reads and obeys its settings: the **Button Styles** page (label + colors, radius, padding, font, border, shadow, hover) and the **MM Archives** archive layout (Menu / Grid / Vertical) per industry, and reuses its schema node builder and sitemap machinery. The directory CPTs are registered into the MetaManager sitemaps (XML + HTML) automatically.

**Fallback mode (MetaManager not active):** the plugin degrades gracefully — listings, CPTs, metaboxes, schema (self-emitted LocalBusiness JSON-LD), downloads and templates keep working. Subtype options fall back to a bundled copy of the LocalBusiness taxonomy; button/archive styling falls back to built-in defaults (saved MetaManager settings are still honored if present). An admin notice names the mode.

## The directory

**Admin:** **Local Business** menu → dashboard listing the 11 industries (schema subtype counts + published listing counts) with View All / Add New per industry. Each industry is its own listing type (CPT):

| Industry (CPT) | Archive URL |
|---|---|
| General (`mmlb_general`) | `/general/` |
| Professional Services (`mmlb_professional`) | `/professional-services/` |
| Medical & Wellness (`mmlb_medical`) | `/medical-wellness/` |
| Home & Construction (`mmlb_construction`) | `/home-construction/` |
| Food & Dining (`mmlb_food`) | `/food-dining/` |
| Retail (`mmlb_retail`) | `/retail/` |
| Automotive (`mmlb_automotive`) | `/automotive/` |
| Beauty & Personal Care (`mmlb_beauty`) | `/beauty-personal-care/` |
| Education & Fitness (`mmlb_fitness`) | `/education-fitness/` |
| Lodging & Travel (`mmlb_lodging`) | `/lodging-travel/` |
| Tourism & Recreation (`mmlb_tourism`) | `/tourism-recreation/` |

**Navigation by industry** falls out of the CPT archives: one listing page per industry (add the archives to the site menu as needed).

**Per listing (Listing Details metabox):** the full LocalBusiness field set — Business Type (Schema.org subtype, options scoped to the industry), contact fields, structured address + geo, Location Type (Brick & Mortar / Service Area / None), website, price range, payment, opening hours (schema.org syntax), service areas, booking link + label, founding date, employees, show toggles (phone/email/vCard/JSON/CSV), social profiles, breadcrumb label. Values are stored in the `mm_schema_fields` post meta — the same convention MetaManager uses.

**Schema:** each listing emits its own LocalBusiness node (`@type` overridden to the selected subtype) under a WebPage container with the `mainEntity` back-link, using MetaManager's node builder when available. Featured image → logo.

**Detail output:** a Details table on the listing page (hidden machine fields excluded; show_* toggles honored) with vCard (.vcf) / JSON / CSV downloads (`?mmlb_vcard=` / `?mmlb_json=` / `?mmlb_csv=`) and Google / Bing / Apple map links.

**Page Builder:** the listing CPTs are enabled for SiteOrigin Page Builder (filter + settings sync), matching the MetaManager CPTs.

**Templates:** plugin-provided single + archive (listing cards, Menu/Grid per the MM Archives setting) — no theme dependency.

**Sitemaps:** the 11 CPTs are registered into MetaManager's XML and HTML sitemap settings on activation (added once per type; later admin exclusions are never overridden).

## Install

Manual install — no apt, no updater. Download the release zip, upload it in Plugins → Add New → Upload Plugin, and activate. MetaManager may be activated before or after; until then the plugin runs in fallback mode.

## License

GPL-2.0-or-later.
