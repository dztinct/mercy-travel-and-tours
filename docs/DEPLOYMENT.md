# Hostinger deployment and operations guide

Stage 15 preparation, 2026-12-14. **Prepared, not deployed; public launch is blocked.** The owner confirmed `https://mercytravelsandtours.com`. No hosting credentials or deployment authorization have been supplied. The client plan, actual server/DB, DNS ownership, TLS, paths, shell access and storage capabilities remain unverified. Complete [PRODUCTION_READINESS.md](PRODUCTION_READINESS.md), [LEGAL_READINESS.md](LEGAL_READINESS.md) and the release smoke checklist before launch.

This is one Laravel 13 application with MySQL, native Filament 5 administration, Blade/Livewire/Alpine and local media. It needs no online booking/payment service, customer accounts, persistent queue worker, Redis, Node server or separate API. Command examples below are a future operator runbook, **not commands already executed on Hostinger**. Replace capitalized placeholders with verified values; never paste them blindly. Do not use an existing client database for automated tests.

## 1. Hostinger hosting compatibility checklist

Record the actual plan and each answer from hPanel/support. Account features vary; general provider documentation is not proof of this client's entitlement. See Hostinger's [server/file-access capabilities](https://www.hostinger.com/support/which-file-transfer-and-server-access-options-are-supported-at-hostinger/).

| Confirm before transfer | Required evidence / secure alternative |
|---|---|
| Hosting product supports this PHP application | A PHP-capable plan, not a static/site-builder-only product; actual resource and inode limits |
| Web and CLI PHP | Matching compatible versions/extensions; confirm the exact CLI binary rather than assuming `php` matches the website |
| SSH / secure transfer / Composer | Confirm availability individually. If unavailable, use authenticated HTTPS File Manager or verified SFTP where supported, a compatible clean build artifact and host-assisted private commands |
| Document root | Ability to expose only Laravel public/, or the verified split layout in section 4; never serve the full application |
| Private directories / open_basedir | PHP can read the private application and write approved storage/cache paths, with no public alias to them |
| MySQL service | Assigned host/port/database/user, actual engine/version, JSON support, UTF-8 and backup/import access |
| Rewrite support | Apache/LiteSpeed .htaccess/front-controller behavior, or provider-managed equivalent; nested /de/admin/media behavior tested |
| Public media | Symlink creation/following allowed, or the explicitly reviewed final-media-only alternative in section 9 |
| TLS / DNS | Domain control, certificate renewal and canonical HTTPS redirect capability without disrupting mail records |
| Limits / backups / restore | Upload/post/file-count/time/memory/disk quotas sufficient; agreed backup ownership and a tested restoration route |
| Operational commands | Secure supported way to run Composer/Artisan, migrations, administrator provisioning and cache rebuilds |

If the host cannot provide a secure private root and operational route, stop and obtain a compatible plan/host. Do not compensate with public Artisan/setup routes, executable browser scripts, exposed SQL dumps or an entire application inside public_html. No claim that SSH, Composer, symlinks or custom roots are included in the current plan is made.

## 2. PHP and extension requirements

**Effective locked minimum: PHP 8.4.1.** The root composer.json says ^8.3, but the production lock contains Symfony components requiring >=8.4.1 and Spatie Translatable requiring ^8.4. Composer's generated platform check also enforces >=8.4.1. Use a security-maintained compatible PHP 8.4/8.5 release and verify the complete lock on the real host; do not downgrade packages, fake a PHP platform or ignore requirements to fit a plan. Local verification uses PHP 8.5.13, Laravel 13.46.0, Livewire 4.4.12 and Filament 5.12.5.

Confirm native extensions: **ctype, curl, dom, fileinfo, filter, hash, iconv, intl, json, libxml, mbstring, openssl, pcre, PDO, pdo_mysql, session, tokenizer, xml, xmlreader, xmlwriter, zip**. Several are PHP built-ins, but they still must be available. XMLWriter is used by the sitemap; PDO MySQL by the application; intl by localized currencies/Filament. Locked dependency checks alone do not prove every selected optional DB driver is enabled. GD with JPEG/PNG/WebP is used for local image generation/test fixtures; retain it where media transformation is performed. Enable suitable OPcache for web PHP when supported. Development tests also need SQLite PDO and their dev dependencies; run them in the isolated build/test environment, not against production.

With a verified CLI binary:

```bash
php -v
php -m
composer --version
composer check-platform-reqs --lock --no-dev
```

After production installation also run `composer check-platform-reqs --no-dev`. Verify the **web SAPI** through the authenticated hosting panel as well. Do not publish phpinfo or configuration dumps. Hostinger documents [version selection](https://www.hostinger.com/support/1575755-how-to-change-the-php-version-of-your-hostinger-hosting-plan/) and [extensions/options](https://www.hostinger.com/support/which-php-extensions-and-configuration-options-are-supported-at-hostinger/); check account-specific availability and exact patches.

Uploads permit 5 MB per raster, up to 8000 × 8000 pixels and ten gallery entries. Set upload_max_filesize at least 5M, post_max_size larger with overhead, and verify real multi-file/time/memory/file-count quotas. The test suite's 256 MB setting is a local test-process limit, not a measured production RAM guarantee. Use display_errors=Off, private error logs and appropriate ownership; no blanket chmod 777.

## 3. MySQL database creation

1. In hPanel create a **separate production database and assigned application user**, with a strong unique password. Record actual prefixed names, host and port privately. Do not assume root, localhost or the local development credentials.
2. Grant only the required application-database privileges supported by the panel. Installation/migration needs schema privileges; avoid server-wide administration grants. Confirm the supported engine/version using a private `SELECT VERSION()` and test JSON_EXTRACT/JSON_UNQUOTE, UTF-8 search, decimal/date behavior and migrations on a separate matching staging DB. A panel labelled “MySQL” is not evidence that an underlying MariaDB service has been validated for this project; verify/approve any engine difference explicitly.
3. Use utf8mb4 and a compatible collation. Configure the private environment, then check the selected connection/target without displaying credentials. Keep any unneeded DB_URL empty so it cannot override the assigned DB settings.
4. Import no development/test database into production. If there is existing valuable data, back it up and restore-test it separately before any migration. SQL import via authenticated phpMyAdmin may be a host-approved route for a **reviewed fresh schema** on an empty DB; it is not permission to replace an existing database or bypass migration history/review.

Local MySQL 8.0.33 was checked in earlier stages; Stage 15's local read-only inventory does not certify Hostinger's engine, version or configuration. Hosting credentials remain unprovided.

## 4. Secure Laravel document-root configuration

**Preferred layout:** keep the application in a private account directory and point the domain's document root directly at its public/ directory. Only index.php, .htaccess, compiled assets, licensed images/fonts and narrowly scoped final public media belong in the served tree. `.env`, app/, bootstrap/, config/, database/, docs/, resources/, routes/, vendor/, private storage, logs and backups stay outside it. A front-controller deny rule is not a substitute for a safe root. Laravel's [deployment guide](https://laravel.com/php/docs/13.x/deployment) describes the public-only boundary.

**If public_html is fixed:** first verify that the account permits a private sibling directory and cross-directory PHP access. Put the core in `PRIVATE_APP_ROOT` outside **every** served domain/alias, and copy only public/ contents (including dotfiles) to `PUBLIC_WEB_ROOT`. Do not delete or overwrite an unrelated existing site without a backup and explicit approval. The following illustrates deployment-specific path adaptation; it has **not** been applied to this repository or tested on Hostinger:

```php
// PUBLIC_WEB_ROOT/index.php: substitute the verified absolute private core path.
define('LARAVEL_START', microtime(true));
$core = '/ABSOLUTE/PRIVATE_APP_ROOT';
if (file_exists($maintenance = $core.'/storage/framework/maintenance.php')) {
    require $maintenance;
}
require $core.'/vendor/autoload.php';
$app = require $core.'/bootstrap/app.php';
$app->handleRequest(\Illuminate\Http\Request::capture());
```

Also preserve **all** existing routing/middleware/exception configuration in private bootstrap/app.php, assign the configured application to `$app` instead of immediately returning it, bind the verified public path, then return it:

```php
// After the existing Application::configure(...)->...->create() chain:
$app->usePublicPath('/ABSOLUTE/PUBLIC_WEB_ROOT');
return $app;
```

That binding must apply to **HTTP and CLI**, before assets/storage configuration is loaded: setting it only in public index.php leaves Artisan, Vite/Filament assets and storage links pointing at the wrong directory. Verify real public_path(), storage_path(), manifest, font/image URLs and maintenance handling privately. Record/review the host-specific patch in the release artifact. No PUBLIC_PATH environment toggle is implemented by this application.

Retain the existing public .htaccess for Apache/LiteSpeed or obtain an equivalent provider-managed configuration. Robots and sitemap are Laravel routes: do not restore a physical robots.txt or a static-only server location that bypasses their controller. Do not rely on rewriting an exposed core folder to /public. If private placement/binding is impossible, do not deploy on that arrangement.

## 5. Environment configuration

Copy `.env.example` only for a **new** private deployment. It is a production-safe, credential-free template: APP_ENV=production, APP_DEBUG=false, canonical APP_URL, secure/HttpOnly/Lax session cookies, file sessions/cache, synchronous queue, public final media, no server enquiry mail transport and **SEO_INDEXING_ENABLED=false**. Fill assigned DB values and create/protect the APP_KEY before serving the application. Existing private environments/keys must be preserved and reviewed, not overwritten from the example.

```dotenv
APP_NAME="Mercy Travel & Tours"
APP_ENV=production
APP_KEY=
APP_DEBUG=false
APP_URL=https://mercytravelsandtours.com
SEO_INDEXING_ENABLED=false
APP_LOCALE=en
APP_FALLBACK_LOCALE=en
DB_CONNECTION=mysql
DB_HOST=
DB_PORT=3306
DB_DATABASE=
DB_USERNAME=
DB_PASSWORD=
DB_URL=
SESSION_DRIVER=file
SESSION_SECURE_COOKIE=true
SESSION_HTTP_ONLY=true
SESSION_SAME_SITE=lax
SESSION_DOMAIN=null
CACHE_STORE=file
QUEUE_CONNECTION=sync
FILESYSTEM_DISK=public
MAIL_MAILER=log
```

Blank secrets here are intentional; this is not an executable ready-made deployment configuration. Use correctly quoted values for passwords containing spaces/#/$, and validate parsing privately. Never expose `.env`, cached config, auth.json, passwords, session values or key material in screenshots, browser diagnostics, terminal command arguments or logs. Keep secrets outside release archives/version control with least-privilege file access and secure backup. Do not add secrets to VITE_* variables, which may be compiled into browser assets.

All company/contact/channel values resolve through config/mercy-travel.php. Public confirmed WhatsApp is +49 15566 947249, enabled by the owner, with its native icon and wa.me link; primary calls are +49 1521 1587700, secondary +49 1521 0734045. The contact email is supplied in config/example. These are public business values, not login credentials. A replacement WhatsApp number needs confirmation; explicit VERIFIED=false disables it. The owner supplied the official Instagram/TikTok profile URLs on 2026-12-19; config and .env.example contain the clean URLs. Existing explicit empty social URL overrides disable links and should be replaced with the confirmed URLs when enabling them. No office street address/hours or legal identity has been invented.

Historical source-domain spellings were resolved by the owner's explicit confirmation of **https://mercytravelsandtours.com**; DNS/SSL ownership is still a deployment check. For private staging use its own approved origin, credentials, nonproduction environment and noindex/access protection. For local HTTP development override the example's production settings as described in README, including SESSION_SECURE_COOKIE=false; this does not change production requirements.

On a genuinely new deployment with no existing key, run `php artisan key:generate` in the private core through a trusted command route. Back up that key securely. **Never regenerate it on updates or during rollback.** No public registration, payment, mail-sending enquiry API or customer-account feature is enabled by environment settings.

## 6. Composer installation and access alternatives

Use Composer 2 with the verified PHP binary and the committed/reviewed lock. From the private application root after the correct public-path binding:

```bash
composer install --no-dev --prefer-dist --optimize-autoloader --no-interaction
composer check-platform-reqs --no-dev
```

Do not run composer update, composer setup/dev, Laravel installers or --ignore-platform-reqs on production. Root install hooks perform package discovery and native `filament:upgrade`; in the installed version that command publishes assets/clears caches and does **not** resolve newer Composer packages. Confirm scripts complete and the correct public assets are generated. Do not copy development-generated bootstrap caches that reference dev-only providers or local paths.

If Composer/SSH is unavailable, prepare vendor/ in a **clean private release copy** on a compatible PHP platform using the same lock and --no-dev, then transfer it securely with the application. Do not remove dev tools from the working developer checkout to build the release. PHP web compatibility must still be verified by the host; a local install is not proof of remote extensions. If host disabled functions affect Composer/processes, have support verify the supported route rather than suppressing failures blindly.

If no SSH exists, ask about an authenticated control-panel deployment task, a temporary approved **private CLI** job or host-assisted command execution for discovery, migrations, key/admin setup and caches. Capture output privately and remove one-off jobs afterward. No browser-accessible Artisan/PHP installer or persistent arbitrary-command endpoint is acceptable. If no secure supported operational path exists, hosting compatibility is a blocker.

## 7. Production asset deployment and release inventory

Build on the workstation/CI; Node need not exist on the PHP host. Installed Vite 8.4.2 declares Node ^20.19.0 or >=22.12.0; the checked builder is Node 24.19.0. Use a maintained compatible builder and the npm lock, not an assumed host Node version:

```bash
npm ci
npm run build
```

`npm ci` is for a clean build copy/CI when dependencies need installation; no install/upgrade was performed during Stage 15. Ship public/build **including manifest.json and every referenced hashed asset**, public/images, local font/license folders, public/licenses, index.php and .htaccess. Publish/include the native Filament CSS/JS/fonts produced by the locked package's asset command. Existing Composer scripts normally publish these; `php artisan filament:assets` is available if a separately built artifact needs publication after correct path binding. Never run a Vite dev server on production.

| Include in private release | Include in served tree | Exclude from transfer / artifact |
|---|---|---|
| app, bootstrap source, config, database migrations/approved seeder, lang, resources, routes, artisan, Composer files, locked production vendor | Only public entry/rewrite files, complete production build, authorized local images/fonts/licenses, native Filament assets and final public media | Private client references, .env/auth secrets from checkout, node_modules, development vendor/cache/test data, public/hot, local DB files, logs/sessions/private temp uploads, unreviewed archives/backups |

Source docs/tests may remain in the private repository/build environment; they are not runtime requirements and must never become downloadable. Copy exclusions apply even to manual File Manager uploads; Git ignore/export-ignore do not sanitize arbitrary ZIPs or previously deployed copies. This directory currently has no Git history; use a private versioned release artifact/checksum inventory until source control is deliberately established. Keep the prior complete code/vendor/assets artifact for rollback.

All eleven installed scenic WebP files, both public font files/licenses and image credits are inventoried in IMAGE_CREDITS.md. Unacquired candidates and private flyers must not be copied as substitutes. No genuine logo/portrait has been supplied; text/neutral fallbacks remain approved. Credit any later administrator-provided photograph before publishing it.

## 8. Database migration procedure

**Before any real migration:** verify the exact target privately, obtain deployment authorization, preserve an offsite backup and tested restore, protect staging and pause administrator writes as required. The present migrations create Laravel support/user/package tables and add is_admin=false; they do not publish packages or create administrators. Review every new migration rather than assuming all future changes are additive. Current down() methods remove tables/admin flags and are destructive.

For an approved update window, `php artisan down` (or the verified host/private-access equivalent) can pause traffic/writes; keep a fresh backup first and validate maintenance handling for the selected root. Run `php artisan up` only after the release smoke checks pass. These commands are not run during preparation.

Using the verified private CLI and environment:

```bash
php artisan migrate:status
php artisan migrate --pretend --force
# After SQL/target/backup review and authorization:
php artisan migrate --force
php artisan migrate:status
```

`--pretend` still connects to the selected database and may inspect migration state; run it only against the intended authorized target. For an already populated service use a matching isolated staging clone to rehearse the forward change first. MySQL DDL may not roll back atomically; stop and inspect a partial failure rather than resetting the database. Never use migrate:fresh, migrate:refresh, migrate:reset, automatic down migrations or development SQL imports against valuable data.

Optional **initial content only**, after migrations:

```bash
php artisan db:seed --class=HolidayPackageSeeder --force
```

This idempotent seeder creates only the bilingual featured **draft** Secondary School Summer Excursion and preserves existing edits/soft deletion. It does not create users, prices, confirmed dates/destinations/itinerary or publish the excursion. No broad demo/factory seed is authorized. If secure command execution is unavailable, use the host-assisted approach in section 6; do not deploy an unreviewed browser migration script.

## 9. Storage configuration

Default public media is private-core `storage/app/public`, exposed only through `PUBLIC_WEB_ROOT/storage`.

The public disk's `FILESYSTEM_PUBLIC_URL` defaults to `/storage`. This keeps uploaded-image previews on the same origin in local and production environments, independently of the canonical `APP_URL`. Leave the same-origin default unless a real alternative media origin and required CORS headers have been configured and tested. This URL option does not change the physical storage root or expose private temporary uploads. Confirm an existing package image loads from the admin site's origin before testing replacement uploads.

If supported, run:

```bash
php artisan storage:link
```

Verify the actual target contains only intended final media; no link may expose storage/app/private, storage/framework, logs, backups or docs/client-assets. Package paths stay holiday-packages/covers and holiday-packages/gallery. Livewire temporary files stay on the **private local disk**, with current-admin authorization, CSRF/signature/throttling and raster restrictions. Keep both private temp and final media writable to PHP, with minimal ownership/permissions. Test actual MIME serving and prohibit executable processing in uploaded-media directories through supported host configuration.

**If symlinks are unavailable:** first prefer host-assisted supported linking. An alternative requires a deliberately reviewed host-specific config change, not a magic environment setting: the existing `public` disk can use `public_path('storage')` as its physical root, with URL APP_URL/storage, and only approved final raster files copied there. The local/private disk and all sessions/logs/temp files stay outside the web root. This one-line root adaptation has **not** been applied in Stage 15. Merely changing FILESYSTEM_DISK does not alter the explicitly named public disk. Avoid alternate URL prefixes without reviewing existing public/SEO media consumers. If the safe final-media-only arrangement cannot be achieved/tested, do not deploy uploads on that host.

Persist the actual configured public-media root across code releases, including the no-symlink variant; back it up separately from replaceable build files. Native cleanup preserves soft-deleted/shared references and deletes replaced orphans only after a committed update. `php artisan mercy:prune-package-images` is report-only; do not use --delete without a reviewed backed-up orphan decision. Do not clear private storage wholesale to solve permission errors.

## 10. Administrator setup

Provision only a client-authorized operator, using a trusted terminal/host-assisted private command and a strong unique password entered interactively:

```bash
php artisan make:filament-user
php artisan mercy:authorize-admin CONFIRMED_ADMIN_EMAIL
```

The command promotes only an existing selected user. Do not assume the contact email/founder is the administrator or legal representative. No production/default password or administrator is provided by the seed/template. Do not pass passwords in shell arguments or copy local test users into production. Store/share access through the client's approved secure route.

Verify /admin/login, guest redirects, non-admin denial even with a correct password, authorized package-only management, login throttling, logout and subsequent-request role revocation. Include current-admin temporary-upload denial after permission loss, even with a still-valid signed URL. Public registration/customer accounts remain disabled. Discuss native MFA only if the client separately approves/configures it; it is not asserted to be enabled here.

## 11. HTTPS, canonical domain and indexing

Verify domain ownership/DNS with the client, preserve MX/TXT/mail records, provision a certificate and confirm renewal. Enforce the selected HTTPS apex host only after correct routing/certificate setup; test www/HTTP variants and redirect loops. Configure trusted proxy handling only for the actual hosting/CDN topology, not arbitrary forwarded headers. Confirm no mixed content and correct secure/HttpOnly/SameSite cookie attributes in a real browser. Host PHP should not display errors; APP_DEBUG must remain false.

Keep private staging access-controlled; robots/noindex is not privacy protection. `SEO_INDEXING_ENABLED=false` remains the release default. Enabling additionally requires production environment and a valid HTTPS domain, and is allowed only after **substantive legal/content completion and explicit launch approval**. Legal templates force their own noindex and sitemap exclusion until a separately reviewed completion change; no environment flag approves a missing policy. Obtain bilingual approved Impressum/privacy/controller/address/processing facts and the actual deployed cookie/provider/retention assessment from the client/adviser first.

Confirm robots.txt/sitemap.xml execute Laravel, metadata uses the confirmed APP_URL, hreflang en/de/x-default is reciprocal and draft/future/undated/trashed packages/admin remain excluded. Unapproved social links stay hidden. Do not activate marketing/analytics/CDN script injection or third-party embeds as a hosting default without review and approval.

## 12. Laravel and Filament optimization commands

After final private environment, correct paths, production dependencies/assets, migrations and administrator setup, clear stale caches **in the authorized release window**, then build the installed native caches:

```bash
php artisan optimize:clear
php artisan filament:optimize-clear
php artisan filament:optimize
php artisan optimize
```

The installed Laravel also provides config:cache, event:cache, route:cache and view:cache individually; `optimize` is the aggregate. Filament's [deployment documentation](https://filamentphp.com/docs/5.x/deployment) describes its component/icon caches. Run caches on the target release/path; do not ship cached .env values/local paths/dev providers. Configuration cache contains secrets and stays private. Rebuild after environment changes. No application code reads env() outside config, so cached configuration retains the centralized contact/locale/security settings.

These commands were inventoried/source-reviewed locally, **not executed against a hosting account or used to alter the working development caches in Stage 15**. Clear/rebuild after any path-specific split-root/storage adaptation. If a command fails, stop and resolve it before bringing traffic up. `/up` is a basic framework health route; it does not prove database, uploads or client enquiry apps work.

Do not enable unreviewed full-page caching of session/CSRF-bearing responses. Admin, Livewire and the no-store enquiry page require correct private/no-cache behavior. Cache hashed static assets appropriately and verify compression/OPcache through supported host settings. No persistent worker, queue service or Node process is required for current functionality; no new scheduled application job is introduced.

## 13. Backup and restoration procedure

Agree operational ownership, frequency, retention, recovery-point/time goals and offsite protection with the client; none is invented here. Confirm what the actual Hostinger plan backs up, how a restore is requested and whether on-demand copies are available. Keep independent verified copies where required, outside all public roots.

Back up together: the MySQL schema/data, **actual final-media root**, approved private environment/APP_KEY through secure encrypted handling, complete versioned code/vendor/build artifact, and host-specific entry/root/storage configuration. Session/log/temp retention is a separate approved privacy/operations decision. Never place dumps, ZIPs or environment backups in public_html or a public storage disk.

Use authenticated hosting export/backup tools, or compatible CLI tools if available. A private mysqldump export can prompt for the password rather than putting it in command history; choose host-approved consistent options and a private destination. Do not claim an export succeeded without verifying it. Restore rehearsal is into a **separate empty isolated DB and media location**, checking tables/migration ledger, package translations/publication flags, authorized users, media references, paths and asset manifest. Ensure the retained original APP_KEY is available. A backup without a successful restore rehearsal is not a completed recovery check.

For an approved actual restore, freeze writes, take a fresh safety copy, confirm target/data-loss implications and authorization, restore the matching DB/media/config/code set, rebuild caches, verify access/publication/security and only then reopen. Never casually replace current data with an older dump.

## 14. Deployment smoke tests and sign-off

Perform against an access-controlled staging instance with its own DB/operators first, then the authorized real release. Record tester/date/origin/PHP/DB/release ID and actual outcomes; local stage evidence is not a host smoke result.

| Area | Required manual/HTTP checks |
|---|---|
| Public pages/locales | Home, Services, Packages, published Details fixture, About, Contact, Enquiry, FAQ, Impressum and Privacy in en and /de; header/footer/language/page-slug-safe query links; unknown URLs 404 |
| Publication/data | Draft/future/undated/trashed 404 even when URL is known; featured/order/search/category/pagination in both languages; real excursion stays draft until approved |
| Enquiry/contact | All plan/package/service buttons open locale-aware direct enquiries; published-only preselection; normal/school fields, validation, encoded email/WhatsApp, explicit handoff/copy/no-JS fallback; no online checkout/storage/confirmation claim. Activate a real contact provider/send only with the client's consent |
| Admin/security | Guest/non-admin denial, authorized CRUD/view/publish validation, draft/unpublish/restore/reorder, signed snapshot and upload revocation, rate limit/logout/CSRF, safe raster uploads/replacement/shared-reference cleanup using disposable data |
| Files/assets | Images/fonts/Filament CSS/JS load locally, WebP/alt/dimensions/hero priority/lazy below-fold; no Vite hot/CDN font/duplicate Alpine or broken manifest. Preserve licenses |
| Secrets/references | .env variants, .git/config, composer files, source/config, DB files, logs/private temp and all four docs/client-assets URLs denied; document-root and public-storage targets correct |
| HTTPS/cookies/cache | Canonical redirects, no mixed content, secure session flags, production debug disabled, trusted proxies and header/asset caching reviewed; no private/full-page-cache leakage |
| SEO/legal | Correct titles/descriptions/canonical/OG/hreflang, current sitemap published-only, staged robots; approved real legal content replaces drafts before release, indexing only after explicit approval |
| Accessibility/performance | Native keyboard/screen reader/menu/FAQ/errors/focus/no-JS, both languages/zoom at 320–1920px; actual host/device performance tools and measurements, no assumed scores |
| Recovery | Private backup and isolated restore rehearsal recorded; operator knows rollback artifact and authorization route |

No actual Hostinger check, browser/device result, legal approval or deployment has been completed by this guide. Current missing items are listed in PRODUCTION_READINESS.md. Do not publish the real excursion or create fictitious offers merely to fill an empty launch listing.

## 15. Rollback procedure

1. Pause writes/traffic using the verified maintenance/private-access route and capture failure evidence without exposing secrets. Record current and previous release IDs. Preserve a fresh copy of current DB/media before any restore.
2. If the schema remains backward-compatible, restore the prior **complete matching** code/vendor/assets/path configuration while preserving the original APP_KEY and persistent media. Use host-supported release switching if available; otherwise perform a backed-up controlled File Manager/SFTP replacement. Do not assume atomic symlink switching is permitted or delete the whole account/public_html.
3. Do not run migration down()/migrate:rollback automatically: current down methods drop business/user tables or the administrator flag. For incompatible/partial DDL, choose a reviewed forward fix or an explicitly authorized matched DB/media backup restoration after assessing intervening administrator edits/uploads and data loss. MySQL DDL is not a guaranteed transaction rollback.
4. Rebuild native caches for the restored release and real paths, check platform/secret boundaries, guest/admin authorization, package visibility, asset/media links, locales and enquiry behavior. Open traffic only when the checklist passes; retain noindex/access restrictions until approved.
5. Record actual rollback/restore outcome and follow-up. Keep prior assets/backups for the agreed retention and permissions; never regenerate APP_KEY or overwrite administrator changes through repeat seeding as a rollback shortcut.

The guide and credential-free template complete deployment **preparation**. Legal/content/provider facts, verified hosting/paths/DB/TLS/backups/operator credentials, browser acceptance and explicit release authorization are still required. No live action is authorized by the mere completion of Stage 15.
