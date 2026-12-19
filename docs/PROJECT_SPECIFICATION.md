# Mercy Travel & Tours — Project specification

Status: implementation baseline; client approval pending for items explicitly marked pending. Read this file with BRAND_GUIDELINES.md, CONTENT_EN.md, CONTENT_DE.md, HOLIDAY_PACKAGE_CONTENT.md, IMAGE_CREDITS.md, IMPLEMENTATION_STATUS.md and DEPLOYMENT.md.

## Purpose and scope
Build a premium, mobile-first, bilingual, enquiry-driven website for Mercy Travel & Tours in Bremen, Germany. English is default; Deutsch is secondary. The only CMS-managed content is holiday packages. All bookings and quotations are handled directly by the business. No checkout, payments, customer accounts, booking engine, CRM, flight/hotel API, enquiry database, blog or other CMS resources.

## Architecture
Laravel 13 is the authoritative target. Per the project owner's instruction on 2026-12-13, interpret any older Laravel major-version target in project materials as Laravel 13; do not downgrade based on stale references.

Single Laravel monolith; target Laravel 13, Livewire 4, Filament 5, MySQL, Tailwind CSS, Alpine.js, Blade, Vite, Blade Heroicons and Blade Font Awesome, Spatie Laravel Translatable. Inspect installed versions and composer.lock; confirm host compatibility before pinning dependencies. Use Blade for static pages, Livewire for package filtering, Alpine for menus and client-side enquiry preparation. Avoid duplicate Alpine instances. Standard Laravel conventions; no unnecessary repository or API layers.

## Routes
English routes below; German equivalents prepend /de (including /de for home). Use named routes with locale groups and a localized route helper. Shared slug across languages. Admin remains independent.

| Path | Page |
|---|---|
| / | Home |
| /services | Services |
| /holiday-packages | Package listing |
| /holiday-packages/{slug} | Package details |
| /about | About |
| /contact | Contact |
| /booking-enquiry | Booking and enquiry |
| /faq | FAQ |
| /impressum | Legal notice |
| /privacy-policy | Privacy policy |
| /admin | Filament dashboard |

Language switch preserves page, slug and allowlisted service/package query parameters. Explicit URL locale, not session alone; persist correct locale on Livewire updates. Set html lang, canonical and hreflang en/de/x-default. Unknown locale and unpublished package URLs must not expose content. Static strings in lang/en and lang/de, matching keys: navigation, common, home, services, about, contact, packages, enquiry, faq, legal, seo.

## Public page acceptance criteria
- Home: scenic hero, trust strip, introduction, six services, up to three published featured packages (hide or show appropriate CTA if empty), destination inspiration, values, four-step process, founder introduction, FAQs, final CTA, footer.
- Services: six static services with icon, copy, optional image and localized enquiry CTA. Stable IDs: flight-bookings, hotel-reservations, holiday-packages, travel-insurance, travel-planning, visa-assistance.
- Packages: searchable, category-filtered, paginated published list; deterministic ordering; reset and empty states. Cards show title, description, cover, category and optional destination/period/duration/pricing. Details show overview, highlights, activities, participation, inclusions/exclusions, itinerary, pricing, important information, gallery, related published packages and enquiry CTA. Hide empty optional sections. Use escaped plain text or sanitized rich text; no arbitrary HTML.
- About: full supplied founder biography, company introduction, mission, vision, values, CTA. Use genuine portrait only; text layout if absent.
- Contact: verified telephone, email, city, social links, conditional WhatsApp, enquiry CTA. No invented hours/address/map.
- Enquiry: client-side preparation of localized message; email, copy, call and verified WhatsApp. No transmission to application server or persistence. Explain that customer must send message and that nothing is booked. No JS fallback: direct phone/email links. School fields are school name, representative, approximate student count, preferred period and general needs; never collect children's individual details, passports or medical data. Validate length and number bounds; encode external message URLs; allowlist service IDs; resolve package slug against published records only.
- FAQ: all nine approved static bilingual questions, native keyboard/no-JavaScript disclosure behavior and synchronized expanded state when enhanced. Legal pages: distinct localized Impressum/privacy review templates with prominent missing-information notices and explicit noindex. Client-approved legal information is required before release; templates must not be deployed as finished legal notices. See LEGAL_READINESS.md for missing identity/address/registration/tax/provider/processing/retention/rights/authority information and actual cookie/device-storage review. A cookie/banner decision must follow deployed technology/necessity assessment, not assumption.

## Central contact configuration
Use config/mercy-travel.php for name, founder, city, phones (display and E.164), email, verified social URLs and WhatsApp. On 2026-12-14 the project owner confirmed **+49 15566 947249 (+4915566947249) as the WhatsApp line** and requested another number for calls. Primary call number is now **+49 1521 1587700 (+4915211587700)**; secondary +49 1521 0734045 (+4915210734045). The WhatsApp line must use `https://wa.me/4915566947249`, with an adjacent WhatsApp icon wherever displayed, and must not appear as a telephone action. This instruction supersedes the channel assignments in the original flyers without modifying those private references. Email mercytravelandtours1@gmail.com. Instagram handle mercytravelandtours1; TikTok handle mercytravelandtours1980. On 2026-12-19 the owner supplied and authorized the official profiles: **https://www.instagram.com/mercytravelandtours1** and **https://www.tiktok.com/@mercytravelandtours1980**. Use these clean profile URLs without sharing parameters in the footer, Contact page and Organization structured data. The confirmed WhatsApp defaults are enabled; explicit environment verification=false can disable the channel, and any replacement number must be client-confirmed. The supplied materials contain three spellings: mercytravelsandtour.com, mercytravelandtour.com, mercytravelsandtours.com. On 2026-12-14 the owner confirmed **https://mercytravelsandtours.com** as the production APP_URL. The other spellings are historical source discrepancies, not canonical alternatives. DNS ownership, SSL and hosting still require deployment verification.

Social display update, 2026-12-18; links confirmed 2026-12-19: show the flyer-confirmed Instagram and TikTok handles with their brand icons and the owner-supplied profile links in the shared footer and localized Contact pages. Unconfirmed URLs must not become links or structured-data social URLs. Use matching gold, size and spacing for footer contact icons, including WhatsApp.

## Data model
Use users with is_admin boolean default false and holiday_packages. Standard Laravel supporting tables permitted. No other business tables.

| Field | Type / rules |
|---|---|
| id | bigint PK |
| slug | unique string; stable after creation; derive from English title |
| category | string enum |
| title, short_description, overview | JSON translations; essential for publishing |
| destination, travel_period, duration, target_audience | nullable JSON translations |
| highlights, activities, inclusions, exclusions, itinerary | nullable JSON translations of lists; itinerary entries may be plain text, consistent across layers |
| participation_details, important_information, pricing_information | nullable JSON translations |
| price_type | string enum, default on_request |
| price_amount | nullable decimal(12,2), positive when fixed/from |
| currency | nullable 3-letter ISO code, required for fixed/from |
| cover_image | nullable string storage path |
| cover_image_alt | nullable JSON translations |
| gallery_images | nullable JSON array of objects {path, alt: {en,de}} |
| status | string enum, default draft |
| is_featured | boolean default false |
| published_at | nullable timestamp |
| sort_order | unsigned integer default 0 |
| seo_title, seo_description | nullable JSON translations |
| created_at, updated_at, deleted_at | timestamps; soft deletes |

JSON scalar example: {"en":"Title","de":"Titel"}. List example: {"en":["One"],"de":["Eins"]}. Verify Spatie translation handling for lists; explicitly map Filament state and do not double-cast translated attributes. Cast enums, decimals, timestamps, bool and gallery appropriately. Use indexes for publication/filter/order queries as appropriate.

Enums: HolidayPackageCategory = educational_travel, family_holiday, leisure_travel, group_travel, cultural_tour, adventure_travel, romantic_getaway, business_travel, other. HolidayPackageStatus = draft, published. HolidayPackagePriceType = on_request, from, fixed. Translate all labels.

Scopes: published() = status published AND published_at non-null and <= now; soft deleted excluded. featured() adds is_featured; ordered() sort_order then id; category() accepts valid enum. Public queries always apply published(). Publish action sets published_at when absent, supports scheduling, validates both languages. Drafts can be incomplete. Never invent prices, dates or destinations. Initial seeder creates excursion once by slug without overwriting administrator edits; draft and featured, pending approval.

## Filament CMS
/admin/login; no public registration. User implements FilamentUser::canAccessPanel and is_admin; enforce HolidayPackagePolicy for resource actions. Create authorized admin using CLI only. Resource list/create/edit/view, publish/unpublish, feature, reorder, soft delete/restore, search, category/status/trash filters. Form tabs General, English, Deutsch, Media, Pricing, Publication, SEO. Dashboard counts total, published, draft, featured published. No extra resources or RBAC plugin needed.

Images: public disk, holiday-packages/covers and holiday-packages/gallery. Restrict to verified raster MIME/size; generated filenames; no untrusted SVG/executable. Preserve on soft deletion; clean unused replaced/deleted files only after successful database change and checking shared references. Use Storage URLs; fallback image if unavailable. Enforce alt text for published meaningful imagery.

## Engineering and release criteria
Semantic accessible markup (WCAG 2.2 AA target), keyboard controls, contrast, responsive at 320–1920px, reduced motion. Local fonts and licensed images. SEO metadata per locale, sitemap only public pages and published packages, noindex admin; robots not a security boundary. No fabricated claims or ratings. Protect credentials and private references. Use dedicated test DB, never migrate:fresh valuable data. Tests for auth, policies, translations, publication visibility, filtering, enquiry behavior, upload validation. Run artisan test, Pint, composer audit, npm audit, npm run build. Report real outcomes only. Follow stages in IMPLEMENTATION_STATUS.md and do not proceed automatically.
