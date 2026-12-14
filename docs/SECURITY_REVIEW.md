# Stage 14 testing and security review

Reviewed 2026-12-14. Stage 13 was the last completed stage. This review covers application code/configuration, all existing tests, local serving/file boundaries and the installed dependency audits. It does not certify an uninspected production host, legal compliance, complete code coverage or absence of all vulnerabilities. Stage 15 has not started.

## Data isolation and scope

Before edits, the existing suite passed **257 tests / 8723 assertions** in 38221ms. `phpunit.xml` forces APP_ENV=testing, SQLite :memory:, empty DB_URL and an isolated localhost APP_URL. No testing command was pointed at MySQL or the existing database/database.sqlite file.

`tests/TestCase.php` now checks the effective environment/configuration immediately after application bootstrap, before Laravel's RefreshDatabase/DatabaseMigrations traits can run migrations. It refuses cached configuration, non-testing environment, a non-SQLite connection/driver, a file database or a populated connection URL. Four negative connection cases assert rejection without SQL; two more exercise cached configuration and a non-testing environment, and another verifies the actual SQLite connection has no database file. Laravel's migration/reset operations run only inside this in-memory test database. Do not weaken the guard or run a reset against client data; clear configuration cache before running tests if the guard refuses startup.

The separate HTTP check used a newly created `/tmp/mercy-stage14/security-http.sqlite`, opened with exclusive-create mode. It contained only generated review fixtures: one published featured educational package, four hidden-state fixtures and one dummy administrator. Its session and upload disks were also under `/tmp/mercy-stage14`. Native requests ran outside Laravel's unit-test CSRF shortcut, with debug disabled and built Vite assets. No real account, client MySQL connection, real package publication or external enquiry was used. The temporary server was stopped after verification and its database/session/upload/signature artifacts were removed. Raw nonsecret test summaries/scripts are retained outside the application under `/tmp/mercy-stage14`.

## Confirmed issue and fix

**Fixed: temporary uploads did not recheck current administrator authorization.** The endpoint already required an unexpired relative URL signature, CSRF and raster validation, but possession of a valid signed URL was sufficient to write a temporary file. Three regression cases reproduced HTTP 200 for a guest, non-admin and revoked admin holding such a URL. This was conditional on possessing a valid URL; the review did not establish that guests could mint URLs or upload executable/public files.

`AuthorizeAdminUpload` now resolves the admin panel's actual authentication guard and requires the current user to implement FilamentUser and pass canAccessPanel(). The middleware is registered through Livewire's native temporary-upload middleware configuration, retaining `throttle:60,1`, signature expiry, private temporary storage and all raster/type/extension/size/dimension checks. A valid URL cannot substitute for a current administrator session. Final automated and native HTTP checks show guest/revoked denial 403, administrator upload 200, expired administrator signature 401 and executable-file rejection 422. Files remain private until an authorized valid package save.

Existing Filament authorization was retained. Installed Filament already registers its authentication/session/panel middleware as persistent Livewire middleware; no duplicate custom panel authentication or resource rewrite was needed. Real signed CMS snapshots cannot save after logout, account replacement or administrator revocation. The HTTP check separately confirmed revocation denial across requests.

## Coverage map

All existing PHP and JavaScript tests were reviewed before new cases were added. Existing behavior tests were kept; Stage 14 adds 25 targeted PHP cases in four files rather than rebuilding earlier suites. Counts below are actual suite results, not a percentage of executed application lines.

| Requested area | Coverage reviewed and executed | Result |
|---|---|---|
| Every English/German page, language switching, locale attributes/metadata | LocalizationTest, LivewireLocaleTest, PublicAccessibilityTest, SeoTest and page-specific tests; HTTP checks include published details | Passed |
| Navigation and footer links on every page | New PublicNavigationTest resolves each header/footer link to its expected locale, validates service identifiers and follows distinct links; HTTP follows 36 internal variants | Passed |
| Localized package details and missing package 404 | HolidayPackageDetailsTest, LocalizationTest and new bilingual missing-package cases | Passed |
| Draft/future/undated/soft-deleted restrictions | HolidayPackageTest, listing/details/home/enquiry/SEO suites; HTTP exercises all hidden states | Passed |
| Featured limit/filtering, category, bilingual search and sort order | HomePageTest, HolidayPackageListingTest and model/CMS tests; Livewire update publication guards and literal wildcard/bound SQL input | Passed |
| Scalar/list translations, price formatting, optional sections and image fallback | HolidayPackageTest, HolidayPackageDetailsTest, DesignSystemTest and seeder/CMS suites | Passed |
| Guest/non-admin panel denial, administrator CRUD | AdminAuthorizationTest and HolidayPackageCmsTest | Passed |
| Essential bilingual content/pricing/alt before publishing | HolidayPackageCmsTest and HolidayPackageUploadsTest; both form and publish-action paths | Passed |
| Resource policies and later requests after permission loss | Existing Gate/action/record/bulk/reorder cases plus new signed-snapshot integration cases and native HTTP revocation | Passed |
| Upload types/extensions/MIME/size/dimensions/paths | Existing upload/path-tampering cases plus new actual endpoint authorization, valid/expired signatures and raster checks | Passed |
| Image replacement, shared references, rollback, soft delete/restore | HolidayPackageImageCleanupTest on isolated transactions/disks | Passed |
| Service/package preselection and invalid/private slugs | EnquiryPageTest, LocalizationTest, WhatsAppRoutingTest | Passed |
| Educational fields, active-field bounds, safe WhatsApp/mailto messages | Existing 45 JavaScript tests include both languages/services, URI round trips, encoding, hidden fields and copy fallback | Passed |
| No enquiry persistence/background transmission/false delivery claim | EnquiryPageTest, new read-only SQL/method checks, JS network/storage traps and explicit handoff/copy-state tests | Passed |
| FAQ/legal content, privacy notices and draft/noindex | FaqPageTest, LegalPageTest and related SEO/parity tests | Passed; substantive legal approval remains pending |

## Security findings by boundary

| Boundary | Finding and evidence |
|---|---|
| XSS / rich text | Package paragraphs/lists/titles/alt, static translations, options and metadata use escaped Blade output. No rich-text editor or arbitrary HTML rendering is enabled. The only intentional raw application output is internally built JSON-LD, encoded with JSON_HEX_* flags. Malicious tags/closing-script fixtures are covered by public/CMS/enquiry/SEO tests. No new unsafe sink found in reviewed code. |
| SQL / filters | Listing columns and locales are fixed/allowlisted; search text is bound and LIKE metacharacters escaped. Category values are enums. Existing injection/wildcard/array-input tests pass. Native MySQL engine behavior was not rerun against development data during Stage 14; the new suite uses dedicated SQLite. Earlier Stage 8 MySQL evidence remains historical, and real-host MySQL smoke checks remain a release requirement. |
| Mass assignment | User fillable attributes exclude is_admin, IDs, remember tokens and verification timestamps; is_admin defaults false. Existing escalation regression passes. HolidayPackage has an explicit fillable list; Filament form mapping allowlists fields and both locales, excludes submitted slug changes and validates candidates before saving. No public write endpoint mass-assigns package/user input. |
| Authentication | Only the native admin login is enabled. FilamentUser checks the admin panel and is_admin. Password hashing/hidden password and remember-token serialization use Laravel native casts/attributes. Existing valid/invalid-password/non-admin tests pass; the new rate-limit test shows only five authentication attempts reach the guard and a later correct password remains throttled. No production/default password was created. |
| Authorization | HolidayPackagePolicy protects resource/record/custom/bulk/reorder actions; explicit Gate checks exist in custom actions and stats. Native strict authorization is retained. Existing access tests and new real signed-request revocation tests pass. Temporary-upload authorization gap was fixed as described above. |
| CSRF | Installed Laravel 13 PreventRequestForgery is active in web/admin middleware, with native same-origin verification and token fallback, no application exclusions. New tests temporarily disable only Laravel's test-environment bypass while retaining the in-memory database: missing/invalid cross-site tokens return 419, valid Livewire token succeeds, admin logout requires a valid token. Native HTTP missing-token request also returns 419. A same-origin browser signal can pass natively; the review does not incorrectly claim every request always requires a token. |
| Uploads | Only JPEG/PNG/WebP, generated final names, allowed owned paths, 5 MB, 8000 × 8000 and ten gallery entries are configured. SVG/executables/spoofed data are rejected; final paths cannot be borrowed by forged form state. Temporary storage is private, signed/short-lived/throttled and now current-admin-only. Public image resolution checks actual raster data/path/size/dimensions and localized alt. Existing cleanup/shared-reference tests pass; actual host upload limits and executable-file handling still need release verification. |
| Secrets / private documents | No private artifacts or copies matching the four available original-reference hashes were found in inspected public roots. The public storage symlink targets only storage/app/public. The actual configured long APP_KEY value was checked against 72 public files without printing it: zero matches. This exact-value check is not an exhaustive secret-detection product. PHP HTTP denied private/source/config/storage paths; Vite denied .env and all four client assets by both direct and @fs paths. |
| Source/deployment exclusions | Git check-ignore was run with a separate temporary repository and the actual project worktree: .env variants, auth.json, all four private references, public/hot and build output are ignored; .env.example remains available. Existing .gitattributes excludes client assets from Git archives. The project directory itself has no Git repository, so no historical commit scan or commit was possible. Ignoring alone does not remove previously published copies. |
| Enquiry/privacy | No enquiry model/table/submission endpoint, localStorage/sessionStorage, analytics or background transport is used by the form. New checks observe SELECT-only SQL and 405 for unsupported submission methods. The UI prepares plain text, explicitly asks the visitor to open a provider and send it themselves, and acknowledges only successful clipboard writes. Real telephone/email/WhatsApp communications and production provider/cookie retention remain legal-review items. |
| Dependencies | Composer validation/platform checks and audits pass. No packages were installed, removed or upgraded. Runtime dependencies match the specified stack; dev tooling stays in dev/optional scopes. No extra CMS/plugin/API/tracking dependency was introduced. Audit output is a point-in-time known-advisory check, not proof of universal security. |

Primary references checked alongside installed vendor source: [Laravel 13 CSRF](https://laravel.com/php/docs/13.x/csrf), [Laravel 13 HTTP testing](https://laravel.com/php/docs/13.x/http-tests), and installed Filament authentication/persistent middleware, Livewire temporary upload controller/configuration/signatures and Laravel test lifecycle. Installed Filament auth pages already restrict uploads to actual schema components; no unrelated dependency downgrade/upgrade or vendor patch was applied.

## Actual check results

| Executed check | Actual result |
|---|---|
| Pre-edit Laravel suite | 257 tests / 8723 assertions, exit 0, 38221ms |
| Final `php artisan test` | **282 tests / 10809 assertions**, exit 0, 39148ms |
| Randomized full suite | **282 tests / 10809 assertions**, exit 0, 39726ms; seed 14122026 |
| `node --test tests/JavaScript/*.test.mjs` | **45 tests**, zero failures, exit 0 |
| Changed-file Pint / final `vendor/bin/pint --test` | Passed, exit 0 |
| PHP syntax scan | Passed for 129 application/config/route/database/translation/test PHP files |
| Composer strict validation/platform checks | Passed, exit 0 |
| `composer audit --locked --format=json` | Exit 0; zero advisories/abandoned packages |
| `npm audit --json` | Exit 0; zero vulnerabilities |
| `npm run build` | Exit 0, Vite 8.4.2, seven modules, 298ms; CSS 56.82 KB / 12.61 KB gzip, JS 300.05 KB / 97.24 KB gzip, local fonts retained |
| Route inventory | Generated successfully; native admin/public/Livewire routes remain separate and no registration/enquiry POST route was added |
| Fixture-only native HTTP security check | **108 requests passed**, all 20 localized page types, nine local asset URLs, 36 internal link variants, 16 sitemap fixture URLs, hidden-state/private guards, native CSRF/login/upload/revocation |
| Existing Vite private-path check | **11 requests passed**: client script 200, .env and all four documents through direct/@fs paths 403 |
| Filesystem/configured-key/ignore checks | Passed, no exposed checked artifacts/value matches; original private references and existing database file unchanged |

**Final failing checks: none among executed automated/local checks.** The initial targeted run intentionally exposed the upload authorization failure; subsequent test harness corrections accounted for Livewire's test disk, private metadata sidecar, native class snapshot names, database-hydrated attributes and legitimate 403/404 private-path denials. The first HTTP script concatenated an already absolute Livewire endpoint; it was corrected to validate and use its loopback path, then all native HTTP cases passed. These corrections did not relax administrator/CSRF/publication assertions. The added cache-file fixture initially encountered Laravel 13's memoized cache-state result; the fixture now resets/restores that memo only for its temporary bootstrap directory and never touches the real cache. Both added guard cases and the final normal/randomized suites pass. Raw pre-fix/final logs are retained separately; no failed run is labelled passed.

No Xdebug/PCOV module is available, so no code-coverage percentage is claimed. No browser/screen-reader/physical viewport audit was rerun; the Stage 13 browser initialization limitation remains recorded. No real-host penetration test, DNS/TLS/Hostinger smoke test, successful operator login, real message delivery or production measurement is claimed.

## Files and manual handoff

Created: `app/Http/Middleware/AuthorizeAdminUpload.php`, `tests/Feature/{SecurityBoundaryTest,PublicNavigationTest,PrivateFilesTest,TestDatabaseSafetyTest}.php`, this report. Modified: `config/livewire.php`, `tests/TestCase.php`, README, DEPLOYMENT and IMPLEMENTATION_STATUS. No public page/model/schema/translation/booking workflow was rewritten, and dependency manifests/locks are unchanged. Ignored build/test artifacts were regenerated by required checks.

Before release:

1. In a functioning private staging browser, use a disposable administrator and packages to check native login/logout, failed-login throttling, both locales/navigation, image upload/replace, draft/publish/unpublish, permission revocation, policy denials and explicit enquiry handoff/copy. Do not publish the real excursion or send unsolicited messages. Complete the existing keyboard/screen-reader/responsive checklist.
2. On the actual host, verify public-only document root, private temp storage, package storage link, TLS, APP_DEBUG=false, secure session cookies, trusted proxy/canonical-host behavior, upload/PHP execution limits, server/header policy and denied secret/source/client-document paths. Do not deploy public/hot, node_modules or client references; use built assets and locked compatible packages.
3. Complete approved legal/privacy/cookie/provider/retention/service-role content and client package/copy approvals. The canonical spelling is confirmed as https://mercytravelsandtours.com, but DNS/SSL/hosting and launch authorization remain pending. Keep indexing disabled and the real excursion draft. Follow DEPLOYMENT.md only when Stage 15/release is explicitly requested.
