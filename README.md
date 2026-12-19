# Mercy Travel & Tours

Premium bilingual travel-agency website for Bremen, Germany. English is the default; German uses `/de`. The site is intended to prepare direct enquiries; it does not accept online bookings or payments or store visitor enquiry details. Only holiday packages are CMS-managed. Public pages including FAQs are implemented; Impressum/privacy layouts are clearly marked draft templates awaiting client/legal completion and approval.

## Project documentation

Read [AGENTS.md](AGENTS.md) and all project documents before implementation:

- [Project specification](docs/PROJECT_SPECIFICATION.md)
- [Brand guidelines](docs/BRAND_GUIDELINES.md)
- [Public design system and component API](docs/DESIGN_SYSTEM.md)
- [English content](docs/CONTENT_EN.md) and [German content](docs/CONTENT_DE.md)
- [Initial holiday package](docs/HOLIDAY_PACKAGE_CONTENT.md)
- [Image credits](docs/IMAGE_CREDITS.md)
- [Implementation status and stage order](docs/IMPLEMENTATION_STATUS.md)
- [Deployment and operations](docs/DEPLOYMENT.md)
- [Legal completion and technology/privacy review](docs/LEGAL_READINESS.md)
- [Final production readiness and launch blockers](docs/PRODUCTION_READINESS.md)
- [Security review](docs/SECURITY_REVIEW.md) and [SEO/accessibility/performance evidence](docs/SEO_ACCESSIBILITY_PERFORMANCE.md)

Before a stage, inspect the application and `docs/IMPLEMENTATION_STATUS.md`, identify the last successfully completed stage, and run the working-state baseline checks before the first code edit. Preserve completed functionality and implement only the explicitly requested stage. Laravel 13 is authoritative wherever older version references appear.

## Local requirements

The currently locked application requires PHP **8.4.1 or later**, Composer 2 and the extensions validated by `composer check-platform-reqs`. The root manifest's `^8.3` constraint is not the effective minimum of all locked dependencies. Use Node 24 for the installed Vite 8/Tailwind 4 toolchain. MySQL is the application database; automated tests use an isolated SQLite in-memory database.

See the implementation status for actually installed package versions and executed compatibility checks. Confirm production PHP and extensions separately.

## Local setup

For a new checkout, install the locked dependencies with `composer install` and `npm ci`; avoid dependency updates during setup. Preserve an existing `.env` and `APP_KEY`. For a new installation only, copy `.env.example` to `.env`, fill in the local MySQL database/user credentials and run `php artisan key:generate`.

The example now has production-safe defaults (APP_ENV=production, APP_DEBUG=false, secure session cookies and disabled indexing), with MySQL, file sessions/cache, public media storage and a synchronous queue. For a new **local HTTP** environment override APP_ENV=local, APP_DEBUG=true, APP_URL=http://127.0.0.1:8000, SESSION_SECURE_COOKIE=false and the actual local DB host/credentials before serving. Preserve an existing working private environment; never copy its secrets into the example. The database must already exist; migrations must be reviewed before running against any valuable data. Never run `migrate:fresh` against a working database. `DatabaseSeeder` calls only `HolidayPackageSeeder`; it never creates sample users or administrators.

After reviewed migrations, `php artisan db:seed --class=HolidayPackageSeeder` creates the supplied Secondary School Summer Excursion as a featured bilingual draft with no price/publication date. Repeated runs preserve edits and soft deletions. No runtime dependency on the Markdown content or private references is needed. Factories generate test fixtures only and are not used for production package content.

Run the two development processes in separate terminals:

```bash
php artisan serve --host=127.0.0.1
```

```bash
npm run dev -- --host=127.0.0.1
```

Use the PHP application's URL, normally `http://127.0.0.1:8000`; Vite only serves development assets. Keep both servers local. Stop Vite when verifying production assets so `public/hot` does not select a development server. If a crashed server left a stale hot file, remove it only after confirming that its Vite process has stopped.

```bash
php artisan test
node --test tests/JavaScript/*.test.mjs
vendor/bin/pint --test
composer validate --strict
composer check-platform-reqs
composer audit
npm audit
npm run build
```

`phpunit.xml` sets a 256 MB memory limit for the test process only. The expanded suite exceeds the local CLI's default 128 MB during existing image-upload tests; application/hosting PHP settings are unchanged. Tests remain forced onto the isolated in-memory SQLite database. Stage 14 adds a startup guard before migration traits: cached configuration, a non-testing environment, any non-memory/non-SQLite target or DB_URL stops the suite. If configuration is cached, run `php artisan config:clear` locally before testing; never reset a real database to get tests working. An optional order-isolation check is `php artisan test --order-by=random --random-order-seed=14122026`.

The [Stage 14 security review](docs/SECURITY_REVIEW.md) records existing/new coverage, actual passed/failed checks, isolation and remaining manual/release checks. Temporary Livewire uploads now require a current authorized admin through the panel guard even when a valid signed URL is supplied; native signatures, throttling and private raster validation are retained. No package/dependency upgrade was needed.

Public assets now use Tailwind 4 CSS theme tokens, licensed local Inter/Playfair Display and reviewed local stock photographs. The Bunny/Instrument Sans Vite font integration has been removed; the old unused welcome template remains on disk. See [DESIGN_SYSTEM.md](docs/DESIGN_SYSTEM.md) for component contracts, runtime ownership, accessibility behavior and manual viewport checks, and [IMAGE_CREDITS.md](docs/IMAGE_CREDITS.md) for exact sources/licenses/files.

## Public localization

`routes/web.php` declares explicit `en.` and `de.` named groups, sharing `routes/public.php`. English has no prefix; German uses `/de`, including its homepage. Logical names are `home`, `services`, `packages.index`, `packages.show`, `about`, `contact`, `enquiry`, `faq`, `impressum` and `privacy`. Filament's `/admin` routes remain independent. There is no `/en` group or arbitrary locale parameter.

Use `App\Support\LocalizedRoute::url($name, $parameters = [], $locale = null)` for public links. It returns a relative internal path, defaults to the active locale and rejects unknown locales/nonpublic names:

```php
LocalizedRoute::url('about'); // /about or /de/about
LocalizedRoute::url('packages.show', ['slug' => $package->slug], 'de');
LocalizedRoute::url('enquiry', ['service' => 'flight-bookings'], 'en');
```

`SetLocale`, aliased in Laravel 13's `bootstrap/app.php`, derives the locale from the matched route name. Query values, browser preferences and session language do not override a public URL. Static text lives in matching PHP groups under `lang/en` and `lang/de`, including framework validation/auth/pagination messages. Existing package CMS keys remain intact. The complete source English founder biography is preserved as seven paragraphs; business contact values remain in configuration. German uses formal Sie/Ihre. Copy still needs the documented client/native-language approval before launch.

`<x-layout.language-switcher />` uses plain links, preserving the current logical page and shared slug. It carries only a recognized `service` ID (the six documented service IDs or `general`) and a valid `package` slug that resolves through `published()`. Unknown/array values, unpublished package slugs, personal data, return URLs and arbitrary query keys are discarded. It renders nothing outside the public route context. No redirect endpoint or JavaScript is required.

Livewire 4 retains locale in its signed snapshot. `AppServiceProvider` also registers `SetLocale` as persistent middleware so verified subsequent requests reapply their original named route and make that public context available to link helpers. Keep this integration when adding later public Livewire components; do not infer locale from the unprefixed update endpoint or add another Alpine instance. See [Laravel 13 localization](https://laravel.com/docs/13.x/localization), [middleware registration](https://laravel.com/docs/13.x/middleware) and [Livewire persistent middleware](https://livewire.laravel.com/docs/4.x/security#middleware).

`layouts/public.blade.php` and `<x-seo.meta />` set HTML language and canonical/hreflang `en`, `de` and `x-default` links. SEO URLs use the owner-confirmed `APP_URL=https://mercytravelsandtours.com`; search/enquiry query context is omitted, while unfiltered package pagination has a self-canonical page parameter. Local environments stay noindex. Production indexing requires the explicit release switch described in [SEO/accessibility/performance](docs/SEO_ACCESSIBILITY_PERFORMANCE.md). Legal drafts explicitly force noindex even if the shared layout changes later. Client/legal completion and release review are required before indexing. Package detail URLs query `published()` and return localized 404s for draft, scheduled, undated or deleted records; no real package was published for testing.

## Public design and runtime

The public layout includes contact bar, responsive navigation, text wordmark, plain language links, skip link, focusable main area and contact/legal footer. Reusable Blade components cover buttons, headings, containers, heroes, breadcrumbs, service/package/destination/contact cards, empty states, trust strip and enquiry/contact CTAs. The homepage uses these components. Other page implementations follow their separately requested stages.

`resources/js/app.js` imports Livewire's ESM exports and registers the menu with its bundled Alpine before a single `Livewire.start()`. The public layout uses `@livewireScriptConfig`; do not add a separate Alpine package/CDN or `@livewireScripts`. Filament keeps its native independent assets. Below 1280px, a native modal dialog provides focus containment, Escape/backdrop closing, focus return and scroll locking. A native details/navigation fallback works without JavaScript. Reduced-motion preferences and visible focus styles are included.

Photography is illustrative, never evidence of a confirmed destination/package. Four reviewed stock scenes have ten optimized local variants; two locally hosted variable fonts retain their full licenses. The real logo, portrait, cleared Berlin/Paris imagery and other optional photos remain pending. Browser startup failed in this session, so automated/HTTP/contrast/breakpoint checks passed but real mobile/desktop visual and keyboard-browser verification remains on the manual checklist. This is not a full accessibility or performance audit.

## Homepage

`HomeController` serves `/` and `/de` through one `pages/home.blade.php` implementation and the existing locale middleware/layout. Sections follow the requested sequence: scenic hero, trust strip, company introduction, six services, featured packages/empty contact CTA, destination inspiration, reasons, four steps, founder, three FAQs, final enquiry CTA and shared footer. Copy comes from matching English/German translation files. FAQ disclosure controls use native details/summary without additional JavaScript.

The controller retrieves `HolidayPackage::featured()->ordered()->limit(3)->get()`. Existing scopes exclude drafts, future/missing publication dates and deleted records; ties use ID. No homepage cache was introduced, so publication visibility is evaluated per request. The real excursion remains draft, with a friendly contact CTA shown when no eligible package exists. Details/enquiry CTAs use stable shared slugs and localized routes.

Inspiration displays only the three acquired/credited local scenes: Amalfi Coast, Swiss Alps and Santorini. Clear names and illustration notices do not imply active packages. The founder currently uses a text-led introduction. When the genuine authorized portrait is supplied and recorded in IMAGE_CREDITS, set `public-assets.founder_portrait` to its local `images/about/NAME.webp` (or jpg/jpeg/png) path. The controller validates the local path/raster MIME and reads actual dimensions; null, missing or invalid media retains the text layout. No portrait was created or installed by implementation.

Homepage automation is in `tests/Feature/HomePageTest.php`; it covers both languages, section order, localized CTAs, publication/order/limit behavior, draft-only empty state, safe content and portrait fallback. Viewport/browser visual verification remains pending because browser startup is unavailable. Indexing remains disabled by the shared release-safe default while other pages/legal content are unfinished.

## Services page

`/services` and `/de/services` use `pages/services.blade.php` through the existing public page controller. Six static translated service panels include icons, descriptions, three benefits each and service-specific enquiry buttons. The identifiers are `flight-bookings`, `hotel-reservations`, `holiday-packages`, `travel-insurance`, `travel-planning` and `visa-assistance`; buttons link to the localized `booking-enquiry` route with `?service=ID`. A holiday panel also links to the package listing. There are no service detail routes, service tables or CMS resources.

`<x-ui.service-card :detailed="true">` adds the expanded presentation while the homepage keeps its compact cards. Services has keyboard-focusable in-page anchors, a premium hero, introductory content, a three-step consultation process and a final enquiry CTA. Copy is translation-driven; flight availability, insurance policy terms and visa approval limitations are visible. No certification or affiliation is claimed. Final client/legal review of actual business roles is still a release prerequisite.

The local photo catalogue's `service_images` mapping uses existing illustrative scenery for holidays and travel planning. Dedicated images for flights, hotels, insurance and visa assistance are unavailable; those panels use icon/text branding without invented photography or broken image URLs. No new asset was downloaded. The Services tests cover both languages, stable enquiry identifiers, notices/benefits, safe text, anchors and standard requests without database queries. Compiled responsive checks passed; visual browser/mobile review remains pending.

## About

`/about` and `/de/about` use one `pages/about.blade.php` implementation selected by the existing static public controller. The page includes a premium hero, company introduction, complete founder biography, mission, vision, core values, six-service overview and final consultation CTA. The seven English paragraphs retain the exact wording of `docs/CONTENT_EN.md`; German uses `docs/CONTENT_DE.md`. Automated tests compare both documents, translation arrays and rendered paragraphs directly.

The founder section stacks on mobile and has two editorial columns on desktop. The actual portrait remains unavailable, so `ui.founder-identity` shows a navy/gold text identity card. When the genuine portrait is supplied and credited, the existing `public-assets.founder_portrait` setting enables a validated local raster image on the About page as well as the homepage. No substitute founder image is installed. A licensed local Bremen sunset cityscape illustrates the company introduction, with an explicit caption stating that the buildings are not the company's office. Credits and responsive derivatives are recorded in IMAGE_CREDITS. All links preserve locale and existing service enquiry identifiers; the implemented enquiry workflow is described below. The About page is static and makes no ordinary database queries. Browser visual/keyboard review remains pending.

## Contact

`/contact` and `/de/contact` use `pages/contact.blade.php` through the existing static public controller. All phone numbers, email, city, profile handles/URLs and effective WhatsApp number are read from `config/mercy-travel.php`; the intro also interpolates its company name. Shared contact cards display the primary and secondary phones, direct email and localized city, followed by optional verified channels and a locale-aware booking/enquiry CTA. There is no message form/table, map embed, invented office address or opening-hours claim.

`ContactLinks::telephone()` produces international call targets without guessing a country. It is shared by the contact bar, mobile menu, footer and call actions. The owner confirmed the WhatsApp assignment on 2026-12-14: **+49 15566 947249** opens WhatsApp, with an adjacent native brand icon; **+49 1521 1587700** is primary for calls and **+49 1521 0734045** is secondary. The shared `ui.whatsapp-link` keeps display and destination consistent. The owner supplied the official Instagram and TikTok profile URLs on 2026-12-19; their clean URLs are configured defaults for the footer, Contact page and Organization structured data. No message or call is sent automatically or by verification scripts. Browser/device app-launch and visual/keyboard review remain pending.

## Booking and enquiry

`EnquiryController` serves `/booking-enquiry` and `/de/booking-enquiry` through `pages/booking-enquiry.blade.php` and reusable `forms.enquiry` / `forms.enquiry-field` components. It reads only supported service IDs and slugs in an ordered, published-only package catalogue. A valid package takes precedence over a conflicting service and selects holiday packages. Unknown/array/malformed queries are ignored, never used to populate private fields. Only public title/slug/category context is embedded; the real draft excursion stays excluded.

The single existing Alpine runtime registers `resources/js/enquiry-form.js`. An educational package, or an explicit school-group checkbox, enables school/representative/count/period/general-needs fields. Full name/service are required, with school/adult representative additionally required in school mode. Field lengths and whole-number bounds are shown and validated locally. Inactive fields are omitted. Prepared messages use localized plain text, a labelled readonly preview and accessible error/focus/status feedback. Editing invalidates the previous preview/handoff.

Flow: prepare → review → choose email/WhatsApp → read the handoff notice → explicitly open the selected service and send the message yourself. URLs use `encodeURIComponent`; the website never reports delivery or booking confirmation. Clipboard copying is explicit and falls back to manual preview selection. Direct phone/email/WhatsApp links remain available without JavaScript. No personal fields have native submission names, no Livewire form binding or POST route exists, and no personal details are written to own-site query strings, browser storage, analytics or background requests. Values live only in component memory; visitor-requested clipboard copying and external handoff are intentional actions. The page has `no-store, private` and `no-referrer` headers.

Tests: `php artisan test --filter='EnquiryPageTest|WhatsAppRoutingTest'` and `node --test tests/JavaScript/*.test.mjs`. Native browser/device and screen-reader review remains required; tests verify logic, generated markup/configuration, URI round trips and privacy boundaries. Actual app handling of long messages depends on the device; copy/manual contact remains available. No test sends real enquiries.

## Public holiday packages

`HolidayPackageController` serves `/holiday-packages` and `/holiday-packages/{slug}`, with equivalent `/de` routes. The shared listing embeds `App\Livewire\HolidayPackageListing`: nine cards per page, enum category selection, search, reset and previous/next pagination. Its GET form and pagination anchors also work without JavaScript. Search trims and limits input to 100 characters and searches only the current locale's title, short description and destination. Laravel's SQL grammar compiles supported JSON selectors; values are bound, `%`/`_`/`!` are escaped as literals, and category/locale identifiers are allowlisted. Invalid or array-shaped filters are discarded. Ordering uses the existing `sort_order`, then `id`. A page beyond the available results returns the last valid page. Listing filter URLs are shareable; the existing language switch preserves the page/shared slug and supported enquiry context, and resets listing search/category/page when switching language.

Details render localized plain text and lists with Blade escaping, optional sections only when populated, localized prices, safe local covers/gallery, up to three related published packages in the same category, and an enquiry link carrying `service=holiday-packages&package=SLUG`. No rich HTML is accepted for public rendering. Both routes query `published()` on every request, including Livewire updates. There is no public preview of drafts, future publications, missing publication dates or soft-deleted records. The excursion remains draft; its source wording and explicit proposed-activity/potential-service notice remain intact when eventually approved.

`HolidayPackageImages::publicImage()` reads safe generated raster paths from the public disk and verifies existence, actual raster content, size, dimensions and localized alt text before returning a storage URL. Invalid gallery entries are omitted. Missing covers show a neutral accessible Heroicon graphic, avoiding an invented destination or photo-license claim. `package-image` and `package-price` components are shared with existing homepage cards. Uploaded photos still need client authorization/credits and the existing public storage link. No assets, migrations or dependencies were added in Stage 8.

Run `php artisan test --filter='HolidayPackageListingTest|HolidayPackageDetailsTest'` for the dedicated isolated tests; `php artisan test` runs the full suite. Livewire updates, both locales, filtering/search, pagination, safe rendering/media, pricing, publication guards, related results and excursion qualifications are covered. Real MySQL JSON behavior was separately checked using disposable connection-local temporary data; permanent packages remained unchanged. Browser visual/keyboard review remains pending; see implementation status and the design-system checklist. Package enquiry links now open the implemented workflow above.

## FAQs and legal templates

`/faq` and `/de/faq` render all nine approved questions/answers through `ui.accordion`. Native details/summary handles mouse, Enter/Space and no-JavaScript use. The small `faqAccordion` factory mirrors the actual native `open` property into `aria-expanded`; it does not override native toggling. Without JavaScript, the browser supplies disclosure semantics and there is no stale hardcoded ARIA state. The homepage's existing three-question teaser is unchanged.

`/impressum`, `/privacy-policy` and their German equivalents render distinct pages using `sections.legal-template` and matching legal translation arrays. They include a conspicuous incomplete-draft/launch-blocker notice, contents links, completion sections, known business contact and explicit noindex. No founder/controller/representative, street address, registration/tax number, provider contract, retention duration or authority is invented. Fill and approve the missing legal facts before release; these are not completed compliant policies. Footer links remain available in both languages.

The actual source/loopback review identified session/CSRF cookies, optional admin remember-me authentication and Filament admin theme/sidebar storage. The inspected active public/admin resource references are same-origin; no analytics/marketing/map/social embed was added. A final consent/banner decision requires assessing actual necessity and all production/hosting technologies, including admin storage. Framework naming alone is not an exemption determination. See [LEGAL_READINESS.md](docs/LEGAL_READINESS.md) for observed cookie attributes, source-supported storage, approval checklist and legal reference links. Real browser/device, authenticated storage and production review remain pending.

Run `php artisan test --filter='FaqPageTest|LegalPageTest'` and `node --test tests/JavaScript/*.test.mjs` for route/content/native-state tests. These do not substitute for native keyboard/screen-reader checks or legal approval.

## Contact configuration

Use `config('mercy-travel.*')` for company/contact data; use `env()` only in configuration files. The configuration contains the supplied company/founder, bilingual city/country display, phone display/E.164 values, email and social handles.

| Setting | Meaning |
|---|---|
| `APP_URL` | Confirmed canonical origin: `https://mercytravelsandtours.com`; tests explicitly isolate their local origin |
| `SEO_INDEXING_ENABLED` | Default false; enable only after legal/content/release approval on production HTTPS |
| `MERCY_CONTACT_EMAIL` | Contact email; defaults to the client-supplied address |
| `MERCY_INSTAGRAM_URL`, `MERCY_TIKTOK_URL` | Optional overrides for the owner-confirmed HTTPS profiles; explicit empty values disable profile links |
| `MERCY_WHATSAPP_NUMBER` | Confirmed E.164 WhatsApp line; defaults to `+4915566947249` |
| `MERCY_WHATSAPP_VERIFIED` | Defaults to true only for the owner-confirmed number; a replacement requires explicit true; false disables the channel |
| `MERCY_WHATSAPP_DISPLAY` | Defaults to `+49 15566 947249`; used only if it matches the effective number |

The three source domains disagree: `mercytravelsandtour.com` (English flyers), `mercytravelandtour.com` (German flyer), and `mercytravelsandtours.com` (proposal). The owner confirmed **https://mercytravelsandtours.com** on 2026-12-14; other spellings are historical source discrepancies. DNS/SSL/host verification remains pending. The WhatsApp assignment and official Instagram/TikTok profile URLs are confirmed by the owner. Invalid/disabled contact settings produce hidden actions. Final call/email details and launch checks remain with the client.

## Structure and administration

Keep standard Laravel directories: configuration in `config/`, routes in `routes/`, models in `app/Models`, providers in `app/Providers`, and migrations/seeders/factories in `database/`. Public Blade layouts/components belong in `resources/views`, static bilingual translations in `lang/en` and `lang/de`, and interactive components in `app/Livewire` only when needed. The sole Filament package resource lives in `app/Filament/Resources/HolidayPackages`. Create directories when they contain real stage work; no service/repository/API layer is needed.

Filament 5 is registered at `/admin`, with `/admin/login`; guests are redirected to login. Public registration is disabled. `User::canAccessPanel()` requires `is_admin` for the admin panel in every environment; the administrator flag is protected from mass assignment. `HolidayPackagePolicy` authorizes resource CRUD, publishing, featuring, ordering, soft deletion/restoration and permanent deletion. Permanent deletion is available only for already-trashed records and requires native confirmation. No real administrator account has been created by implementation or seeding.

For the client-authorized operator, use `php artisan make:filament-user` in a trusted terminal to enter the chosen name, email and strong unique password. Then run `php artisan mercy:authorize-admin CONFIRMED_ADMIN_EMAIL` to authorize that existing account. The command does not create users or choose passwords. Never use test fixture credentials for a real account.

The sole resource is Holiday Packages. Native forms have General, English, Deutsch, Media, Pricing, Publication and SEO tabs. English/German scalar fields and repeatable list rows are explicitly mapped to the model JSON structures on hydration/save. Drafts may be incomplete. Publication requires title, summary and overview in both languages and bilingual descriptions for every uploaded meaningful image. Fixed/from pricing requires a positive amount and uppercase three-letter currency; switching to on-request clears numeric price/currency. Publication date is shown in the configured application timezone (currently UTC); a blank date publishes immediately and a future date schedules visibility. Returning to draft clears its publication date. Four non-polling statistics count active total, currently published, draft and featured-published packages; scheduled/trashed records are excluded from published counts.

`HolidayPackage` uses Spatie translations: scalar fields store `{"en":"Text","de":"Text"}` and list fields store `{"en":["Item"],"de":["Eintrag"]}`. List items are plain strings, including itinerary entries; the CMS maps its repeatable `{text: ...}` rows to these flat lists and back. Optional unknown sections can remain SQL null. Slugs are generated from the English title only on creation, kept unique across soft-deleted records and immutable through normal model updates. An incomplete draft without an English title uses a technical `holiday-package` slug, without inventing content. Database uniqueness remains the final guard against concurrent duplicate inserts.

Public code must query `published()` (published status, non-null due publication date, not deleted). `featured()` also applies publication visibility. `ordered()` uses sort order then ID; `category()` accepts a category enum or valid backing string. CMS saves and publication actions use shared publication/pricing/media validation; these scopes are visibility filters, not substitutes for validation. Deliberate raw SQL/bulk writes bypass model validation/events and must not be used to publish content or replace media.

## Package images

Uploads accept only verified JPEG/PNG/WebP MIME types and `.jpg`, `.jpeg`, `.png`, `.webp` extensions, up to 5 MB per image and 8000 × 8000 pixels. A gallery holds up to ten images. Filament generates storage filenames. `config/livewire.php` keeps temporary uploads on the private `local` disk under `storage/app/private/livewire-tmp`, enforces image rules at the temporary endpoint, and limits preview formats; do not move this buffer onto public storage. Accepted final files use the public disk under `holiday-packages/covers` and `holiday-packages/gallery`.

Saved files physically live under `storage/app/public/holiday-packages/covers` and `storage/app/public/holiday-packages/gallery`. The public disk defaults to `FILESYSTEM_PUBLIC_URL=/storage`, so Filament previews and public images load from the same origin as the current website, including localhost/Herd. `APP_URL` can retain the confirmed production canonical origin without sending local preview requests to that domain. Keep the existing public/storage link correctly targeted; `FILESYSTEM_PUBLIC_URL` is a media URL setting, not a filesystem root or an alternative to safe storage exposure. Only use an explicit external media URL with the corresponding real hosting/CORS setup. If an already-uploaded image keeps loading, verify this URL setting and reload the admin page; do not disable upload authorization or expose private temporary files.

PHP's actual web-server limits must also permit the application limit: for example `upload_max_filesize=5M` and `post_max_size=16M`, followed by a PHP/web-server restart and verification of that SAPI's effective settings. The PHP multipart parser runs before Laravel; passing simulated upload tests does not bypass a smaller server limit. The 2026-12-14 local CLI inspection found 2M/2M defaults, but the owner reported that their JPEG size was not the cause of the continuously loading preview. No global PHP settings were changed by that diagnosis.

After a successful database commit, replaced/removed images are deleted only if no active or soft-deleted package references the path. Soft deletion preserves all files. Permanent deletion checks shared references again after commit. A failed/rolled-back save preserves original files; a newly stored but unreferenced upload may remain pending cleanup. Cleanup is restricted to the owned package directories and safe image extensions.

`php artisan mercy:prune-package-images` reports unreferenced images older than 24 hours; it changes nothing. Add `--delete` only for an intentional cleanup after reviewing the report. Recent uploads and every active/trashed reference are retained. Native Livewire temporary-file cleanup remains enabled. Back up uploads and database together before release/maintenance.

## Private references and deployment

`docs/client-assets/` contains private development references. Keep originals there, outside `public/` and `storage/app/public`; never import them into frontend assets, copy them into public media or link them from the website. `.gitignore` excludes the directory and private environment variants; `.gitattributes` excludes references from Git archives as an additional safeguard. Do not force-add ignored files. There is currently no Git repository in this working directory, so no existing commit history has been verified.

Vite denies HTTP access to `docs/`, alongside its usual credential/key protections. The PHP server must serve only `public/`; no application route exposes references. Exclude private client assets from all deployment uploads, including manual SFTP. Ignoring files does not remove copies that were previously committed or deployed.

Follow [DEPLOYMENT.md](docs/DEPLOYMENT.md) for Hostinger verification and release procedures. DNS/SSL verification for the confirmed domain, hosting capabilities, approved legal content, verified contacts and authorized administrator setup remain release prerequisites. No secrets or private client references belong in source control or public release artifacts.

## Final deployment-preparation status

Stage 15 completes the specification review, credential-free production template and fifteen-part Hostinger runbook, with no new application functionality or live action. See [PRODUCTION_READINESS.md](docs/PRODUCTION_READINESS.md) for the final local evidence and unresolved legal/content/host/DNS/browser/backup/operator/authorization gates. The confirmed canonical spelling is https://mercytravelsandtours.com; actual hosting compatibility, credentials and launch approval are still unprovided. Keep the legal drafts and excursion unpublished as applicable and release indexing disabled. Follow [DEPLOYMENT.md](docs/DEPLOYMENT.md) only through an explicitly authorized operator after those gates are resolved.
