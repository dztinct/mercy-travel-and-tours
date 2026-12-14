# SEO, accessibility and performance

Stage 13, reviewed 2026-12-14. Implementation and automated checks are complete; browser accessibility/visual checks and launch approvals remain outstanding. This is not a WCAG conformance certificate or a production performance report.

## Canonical origin and indexing

The owner confirmed **https://mercytravelsandtours.com** during Stage 13. `APP_URL` in the private local environment and deployment example uses that origin. Other spellings in original flyers/proposal are historical discrepancies; the private originals are unchanged. DNS, ownership, canonical-host redirects, TLS and actual hosting have not been verified or changed.

`config/seo.php` defaults `SEO_INDEXING_ENABLED` to false. Public metadata and HTTP responses remain noindex on local/staging. Production indexing requires all of: explicit `SEO_INDEXING_ENABLED=true`, `APP_ENV=production`, and a configured HTTPS domain. This switch is a release decision after client/legal/content approval, not an automated legal-readiness detector. The current effective environment remains local and indexing is disabled. Robots alone is not access control; keep staging private.

`Seo` centralizes absolute URLs, indexing policy, pagination metadata, social fallback, safe JSON encoding and accurate Organization/breadcrumb data. `LocalizedRoute` still owns bilingual route construction. Absolute SEO URLs use APP_URL, never request Host. Invalid configured origins with credentials/query/fragment are rejected. English paths have no prefix, German paths use `/de`, and each document has reciprocal en/de/x-default alternates. x-default selects English. Unrelated query input and personal details never enter canonical or sharing URLs.

Unfiltered listing pages after page one have self-canonical `?page=N` URLs, localized page-number titles and matching hreflang. Their page numbers follow the listing's bounds. Search/category and contextual enquiry variants are noindex/follow with the main document canonical. All package metadata resolves only after the existing published/date/soft-delete access boundary. No draft metadata is exposed by the public detail controller.

`PreventPrivateIndexing` and the exception response callback add X-Robots-Tag for private/internal/error responses, including admin login/redirects, Livewire updates and missing or unpublished packages. Livewire locale middleware can replay public context; indexing additionally checks the actual document route and GET/HEAD method so updates cannot inherit document indexing permission. Legal drafts always force noindex and remain accessible from both localized footers.

## Sitemap and robots

`/sitemap.xml` is generated with XMLWriter, correct XML escaping/namespaces, reciprocal language alternates and English x-default. It includes both locales of Home, Services, Packages, About, Contact, Enquiry and FAQ, plus **only** packages matching published(), ordered(). Package lastmod is the actual updated_at value; no invented static lastmod dates, priorities or change frequencies. Admin/internal endpoints, search/context variants and unapproved legal drafts are omitted. Queries are fresh on each request, so unpublishing/deleting removes a package without stale sitemap caching.

The sitemap remains reviewable on staging, where it carries noindex and is not advertised by robots. The inspected real database contains no published package, so the actual sitemap has **14 URLs**. Isolated tests exercise published/draft/future/undated/soft-deleted/restored records and reciprocal package entries without publishing the real excursion.

`/robots.txt` is a Laravel route. The old physical public/robots.txt was removed to prevent static-file shadowing. Staging returns `User-agent: *` and `Disallow: /`. Approved production indexing allows public crawling, disallows admin/Livewire/health paths and advertises the APP_URL sitemap. No nonstandard robots noindex directive is used. Legal and error noindex remain response/document controls; do not assume robots alone removes URLs from search results.

## Metadata and structured data

Every static English/German document has a unique title and description. Legal descriptions now distinguish the two review templates without presenting them as approved notices. Public package pages use the current-language CMS SEO fields or localized title/summary. Both contexts have Open Graph title/description/canonical URL/site name/locale/alternate locale and image dimensions/type/alt, plus large-image social card metadata. No social account is invented.

Generic sharing uses the new locally licensed 1200 × 630 WebP crop, 130466 bytes; both alt strings explicitly describe illustrative Positano scenery. Published package pages prefer their validated public-disk cover and localized alt/dimensions. Missing/unsafe covers use the explicitly illustrative social fallback; ordinary package cards keep their neutral fallback. See IMAGE_CREDITS.md and retained notices. No founder portrait or client logo was invented.

Homepage Organization JSON-LD uses supplied trading name, canonical URL and configured primary call/email, with sameAs only for validated configured social profiles. Organization is used rather than promising a LocalBusiness/TravelAgency rich result with a missing legal street address. BreadcrumbList matches visible localized breadcrumbs and their actual route hierarchy. There are no fabricated addresses, reviews, ratings, prices, offers, credentials or logo claims. JSON script data uses hexadecimal escaping against closing-script injection; ordinary metadata and CMS text remain escaped. Structured data does not imply guaranteed rich-result eligibility.

Primary references checked during implementation: [localized versions and x-default](https://developers.google.com/search/docs/specialty/international/localized-versions), [Organization](https://developers.google.com/search/docs/appearance/structured-data/organization), [noindex](https://developers.google.com/search/docs/crawling-indexing/block-indexing). Runtime behavior is covered by project tests; external search-engine validation remains a release check.

## Accessibility and asset review

The existing keyboard/no-JavaScript navigation, native modal mobile menu, language links, skip link, native FAQ disclosures and locally prepared enquiry workflow are retained. Twenty automated page cases (all ten page types in both languages, with a disposable published fixture) check one main/H1, sequential main heading levels, unique IDs, labelled controls, resolved ARIA references, labelled navigation, language links, no positive tabindex, alternative-text attributes, image dimensions and loading/priority contracts. Existing JavaScript tests exercise menu focus/scroll/close logic, FAQ state and enquiry validation/handoff. These are code/DOM checks, not browser or assistive-technology certification.

Search and enquiry control borders previously used translucent navy on white. They now use brand-muted, with explicit brand-muted placeholders. The calculated white contrast is **7.18:1**; muted/soft is **6.74:1**. Existing checks give navy/gold **6.54:1**, white/navy **15.15:1**, and white against the brightest allowed hero overlay **5.42:1**. These calculations check selected actual color pairs, not every rendered pixel/state. Three-pixel visible focus, focus color on dark backgrounds and reduced-motion rules are retained. Static compiled-breakpoint/container checks cover 320–1920px contracts without claiming measured physical layouts.

All installed scenic photos are local WebP with responsive variants/intrinsic dimensions. The primary scenic hero is eager/high priority, never lazy; below-fold images are lazy. Existing hero sizes are 328390 bytes desktop and 118500 bytes mobile. Retained font files are local variable Inter (48368 bytes) and Playfair Display (38404 bytes), with matching Vite preload URLs and licenses/font-display swap. No remote font request or new external script/embed/tracker was introduced. The JavaScript bundle retains one Livewire-provided Alpine runtime; Stage 13 adds no JavaScript. Future administrator uploads must still be prepared at suitable dimensions/payloads and have confirmed rights/alt before publication.

Production Vite assets were built and fetched through a temporary loopback router that ignores the development hot file. The user's running development hot-file configuration was preserved. Deployment must ship public/build and omit public/hot; confirm hashed local assets, response compression and appropriate static-asset caching on the actual host. No server/CDN configuration was deployed during this stage.

## Actual measurements

Final build: Vite 8.4.2, seven modules, **381ms** as reported by the build. CSS **56.82 KB** (~12.61 KB gzip), JavaScript **300.05 KB** (~97.24 KB gzip), plus local fonts. These are Vite output/compression estimates, not HTTP transfer sizes or browser load times. Existing JS bundle bytes did not increase.

The following are three sequential requests per localized page on the PHP development server at loopback, with production Vite assets and the actual MySQL database. Time is client-observed latency until response headers; the server was not throttled and no browser rendered the page. HTML bytes are the observed uncompressed body. Random framework identifiers may change later response lengths. These numbers are not Hostinger timings, LCP, CLS, INP, Lighthouse or field Core Web Vitals.

| Page | English HTML bytes | English median headers ms | German HTML bytes | German median headers ms |
|---|---:|---:|---:|---:|
| Home | 64641 | 87.58 | 65591 | 84.44 |
| Services | 62856 | 85.04 | 63823 | 80.61 |
| Packages | 36062 | 83.67 | 36511 | 81.25 |
| About | 54765 | 80.90 | 55619 | 79.79 |
| Contact | 38857 | 78.16 | 39156 | 75.45 |
| Enquiry | 57528 | 77.91 | 58577 | 79.35 |
| FAQ | 43847 | 75.26 | 44419 | 76.91 |
| Impressum draft | 39961 | 74.00 | 40809 | 73.82 |
| Privacy draft | 47323 | 73.63 | 48748 | 73.46 |

The HTTP check passed 115 requests: 18 public documents sampled three times, 14 local resource URLs plus CSS fonts, 32 internal link variants, sitemap/robots/share image/admin and private/unpublished guards. Published details were exercised through isolated application tests because the real excursion must remain draft. No external contact was activated.

No Lighthouse, axe, pa11y or browser automation/audit package was installed in the project or available as the checked command-line tools. None was installed for this stage. The browser skill connection retry failed with `Importing module "node:process" is not allowed in node_repl` before browser discovery. No screenshot, native keyboard/screen-reader result, browser network trace, Lighthouse score or Core Web Vitals measurement is claimed.

## Manual verification before release

1. Check all English/German page types with real keyboard and screen reader, zoom/large text and 320, 375, 430, 768, 1024, 1280, 1440 and 1920px viewports. Check German wrapping/overflow, skip link, visible focus, mobile modal containment/Escape/restore, language labels, FAQ Enter/Space/state announcements, form errors and direct-contact fallback without JavaScript. Use disposable approved fixtures for published media/pricing/gallery states.
2. After hosting/DNS/TLS setup, verify canonical host redirects, HTTPS assets, titles/descriptions, reciprocal hreflang (including page two), image accessibility and social previews. Fetch sitemap/robots and inspect Organization/breadcrumb data with search-engine validation tools. Confirm draft/future/undated/deleted detail 404s and no admin indexing. Never publish the actual excursion just to test.
3. Run browser-based accessibility and mobile performance audits when tools/browser work, record actual results and fix findings. Confirm hero request priority, responsive source selection, lazy below-fold loading, layout stability, local fonts, single Alpine, production manifest, compression/cache policy and real-host response times. The local header measurements above do not establish these outcomes.
4. Complete all client/adviser legal and technology/cookie assessments, approve copy/contact/service claims and authorize release before explicitly enabling SEO_INDEXING_ENABLED on production HTTPS. Legal draft exclusion is deliberate; their substantive completion requires a separately authorized change. No Stage 14/15 work or deployment is performed automatically.
