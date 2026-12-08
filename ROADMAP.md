# Roadmap — MetaManager Local Business

**No history here.** Shipped work is in the repo commits; the contract with MetaManager lives in `AGENTS.md`.

## Shipped (v1.0.2)

- 11 industry CPTs (`mmlb_*`) with group-scoped Business Type subtypes
- Listing Details metabox → `mm_schema_fields` (MetaManager convention)
- LocalBusiness schema via MetaManager's node builder (`mm_meta_document`), self-emitted fallback without it
- Details table + vCard/JSON/CSV downloads + map links
- Plugin templates (single + Menu/Grid archive cards), SiteOrigin enabled
- MetaManager settings obedience: Button Styles, MM Archives layout
- Sitemap registration (XML + HTML) with admin-exclusion-safe tracking
- Customizer archive-layout controls for the 11 industries

## Open

- **Test suite** — lint + live probe is the current bar; add integration tests if the plugin gains install-time complexity (mirror `metamanager-plugin/tests` harness)
- **Archive search / filters** — front-end search and price/type filters per industry archive, if listings volume justifies it
- **Geocoding assist** — paste an address → fill lat/lng (the field set already carries both; a lookup helper is a UX convenience)
- **Bulk import** — CSV import for initial listing batches (funnel is manual per listing today)

## Explicitly not doing

- Contact forms on listings (privacy liability; the funnel handles contact)
- Ecommerce / payments (invoice flow is out-of-band)
- Automatic attribution or license fields (human-in-the-loop per workspace rule 21)
