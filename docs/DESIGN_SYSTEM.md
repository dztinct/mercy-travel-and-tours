# Public design system — Stage 5

This is the shared public foundation. Stages 6–12 compose the public pages, full FAQs and legal draft layouts. Legal identity/content approval remains a launch blocker. Existing bilingual routes and package publication rules remain authoritative. The shared `noindex, nofollow` default remains until release review; unapproved legal pages explicitly retain noindex. No logo, founder portrait, business details or package arrangements have been invented.

## Assets and styling

`resources/css/app.css` uses Tailwind 4's CSS-first `@theme`. Public tokens are `brand-navy` #08264A, `brand-deep` #041831, `brand-gold` #D4A329, `brand-sky` #0EA5E9, `brand-soft` #F5F8FC, white, plus accessible muted text #465970 and light gold #EBC76A. Sky is decorative; gold small text is not used on white. Gold buttons use deep navy text. The public stylesheet/runtime are loaded only by the public layout, never Filament.

`font-sans` is local Inter; `font-serif` is local Playfair Display. Normal variable WOFF2 files, full SIL licenses, upstream icon licenses and photo attributions are retained under `public/fonts` and `public/licenses`. Vite builds hashed font copies; layout preloads use the same built URLs. The starter Bunny font plugin was removed without adding packages. Photography paths, sizes and source/rights records are in [IMAGE_CREDITS.md](IMAGE_CREDITS.md); `config/public-assets.php` is the local image catalogue and `lang/{en,de}/images.php` holds accurate alt descriptions.

`.page-container` / `<x-ui.container>` constrain the outer width to 80rem (~1280px), with 16px mobile, 24px from 640px and 32px from 1024px horizontal padding. `.section-space` uses `clamp(3rem, 7vw, 6rem)` vertical spacing. Card radius is 1rem; buttons are at least 48px high. Content wraps naturally, including long German words. Avoid fixed text heights. Use a mobile-first grid when composing later pages, for example `grid gap-6 sm:grid-cols-2 lg:grid-cols-3`.

## Layout and metadata

Extend `resources/views/layouts/public.blade.php`, supplying `title`, `description` and the existing locale route `context`. Optional `robots` overrides the safe placeholder default; indexing must be reviewed deliberately. Head/scripts stacks allow page-specific additions. `<x-seo.meta>` retains configured-origin canonical and en/de/x-default alternates. The HTML language follows `SetLocale`; both supported languages use `dir="ltr"`.

The shared layout includes skip link, contact bar, text wordmark, desktop navigation, English/Deutsch links, mobile menu, focusable main landmark and complete footer with supplied contacts and legal links. Contact values come only from `config/mercy-travel.php`. Unverified WhatsApp/social URLs are hidden; `ContactLinks` also rejects malformed numbers, non-HTTPS social URLs, wrong domains and embedded credentials. There are no public accounts, payments or additional CMS resources. The Stage 11 form prepares enquiries locally without a submission endpoint.

`resources/js/app.js` imports **Livewire's own ESM exports**, registers `mobileNavigation` with its bundled Alpine and calls `Livewire.start()` once. The layout uses `@livewireScriptConfig`, not an additional `@livewireScripts` or Alpine CDN. Keep this ownership when adding later components. Filament retains its independent native assets.

## Component API

| Component | Inputs / behavior |
|---|---|
| `layout.header`, `layout.contact-bar`, `layout.footer` | Central contacts, named localized links, current-page indication and text wordmark |
| `layout.language-switcher` | Existing page/slug and safe service/package query preservation; plain anchors, independent of JavaScript |
| `layout.mobile-menu` | Internal header component; receives `navigation` and `current-page` |
| `ui.container` | Slot plus ordinary HTML attributes/classes; consistent page gutters/max width |
| `ui.button` | `href` optional, `variant` primary/secondary/outline/inverse, `type` defaults button, `disabled`, `arrow`; disabled links render an inert span |
| `ui.section-heading` | `heading`, optional `eyebrow`, `description`, `centered`, `level` 2 or 3 |
| `ui.page-hero` | `heading`, optional `description`, `eyebrow`, `image` catalogue key (default amalfi-hero; null for plain navy), `large` boolean for homepage height, optional action slot; one h1, high-priority image and visible illustration notice |
| `ui.breadcrumb` | `items`: arrays with `label` and optional `href`; home link added, final item marked current |
| `ui.picture` | `image` catalogue key, optional `alt` (empty for deliberately decorative use), `loading`, `sizes`; responsive local sources/intrinsic sizes; neutral fallback if absent |
| `ui.service-card` | Stable `service` ID from approved six; optional local `image`; `detailed` defaults false for compact homepage cards. Expanded mode adds labeled h2, benefits, notices and specific enquiry button; pass a unique stable `id` for in-page navigation |
| `ui.package-card` | `package` retrieved using `published()`; additional in-memory visibility guard; translated text, safe stored cover or neutral fallback, actual stored price/currency or quotation label, details/enquiry links |
| `ui.package-image` | `package`, optional `loading` (lazy/eager); safe raster storage cover with current-language alt text or accessible neutral graphic |
| `ui.package-price` | `package`; localized on-request, fixed or from pricing, shared by cards and details |
| `ui.founder-identity` | Configured genuine local raster portrait, founder name, translated role and city; attractive text identity card when portrait is missing/unsafe |
| `ui.destination-card` | `name`, `image` catalogue key; visible inspiration disclaimer, no implied package availability |
| `ui.contact-card` | `label`, `value`, optional `href`, `icon` (installed component alias), extra slot |
| `ui.empty-state` | Optional `heading`, `description`, action slot |
| `sections.cta-banner` | Optional `heading`, `description`, `image` (default swiss-alps); approved default text, localized enquiry CTA, illustration notice |
| `sections.trust-strip` | Four approved qualitative trust labels, no invented counts/reviews/awards |
| `sections.contact-actions` | Call/email and verified WhatsApp only; `inverse` for dark backgrounds |
| `ui.whatsapp-link` | Inline WhatsApp icon, matching configured display and guarded chat URL; optional label and ordinary classes |
| `ui.accordion` | Unique `id`, `question`, `answer`; native details/summary plus expanded-state synchronization |
| `sections.legal-template` | `page` (impressum/privacy), `heading`; draft banner, contents, structured translation sections and configured contact |
| `forms.enquiry` | Public configuration and optional unique id prefix; local-only message preparation, preview/handoff and fallback |
| `forms.enquiry-field` | Internal labelled field with limits/errors; no native submission name |

All text props and package content are escaped. Pass trusted, application-generated links to link/button/breadcrumb/contact props; they are not visitor-controlled redirect targets. Package callers must still use the model's `published()` scope. Cards do not infer a price basis such as per-person. Missing package photography uses an icon/text fallback rather than an invented destination. Public package filtering/list/detail behavior is documented in the Stage 8 section below.

Use installed `heroicon-o-*` interface icons and `fas-*` travel / `fab-*` brand aliases. Referenced names were verified on disk and rendered in tests. Decorative SVGs are `aria-hidden`; icon-only buttons have translated labels. Keep Font Awesome's attribution comments.

## Menu and accessibility

Desktop navigation begins at 80rem (1280px), leaving room for German labels. Below that, an Alpine-controlled **native modal dialog** provides browser focus containment and background inertness. Opening focuses Close, sets `aria-expanded`, and locks document scrolling. Escape/cancel, close button and backdrop clicks restore prior scrolling and trigger focus; clicking content/padding does not close it. Resizing to desktop closes the menu and focuses the visible wordmark. Cleanup removes the listener/restores state. No unnecessary animations are introduced; CSS disables transitions/animations for reduced-motion preference.

Without JavaScript, the menu button remains cloaked and a native `<details>` navigation/language menu is available. All language switches and enquiry/navigation links remain ordinary anchors. Focus outlines are navy on light surfaces and light gold on dark surfaces; selected desktop navigation uses a navy border and weight, not a low-contrast gold-only indicator.

Executed numeric checks give deep navy/gold 7.69:1, navy/gold 6.54:1, muted/white 7.18:1, muted/soft 6.74:1, white/navy 15.15:1 and light gold/navy 9.31:1. White over the hero overlay is at least 5.42:1 even over a white photograph pixel. These are palette/component checks, not a complete WCAG audit.

## Verification and manual handoff

Automated checks cover both localized shells/landmarks, unique IDs, current-page links, no-JavaScript fallback markup, one public ESM runtime, admin asset separation, all components/icons, escaped text, package visibility/pricing/media, verified-channel restrictions, font licenses and photo dimensions/variants. Node's native test runner covers menu state, focus targets, backdrop geometry, desktop resize, scroll restoration and cleanup; these tests use a controlled environment, not a real browser.

The available browser skill could not initialize because its runtime imports `node:process`, which the session disallows. **No screenshots, real browser layout measurements, native Tab/focus-trap interaction, screen-reader or visual mobile verification are claimed.** Compiled CSS/breakpoint checks and container calculations cover 320, 375, 430, 768, 1024, 1280, 1440 and 1920px; visual verification remains required:

1. In both languages, inspect those widths for wrapping, card grids, hero crop, footer/email layout and horizontal overflow. Test large text/zoom and long German legal/package headings.
2. Keyboard through skip link/header/footer. Open mobile navigation; confirm focus moves to Close, Tab/Shift+Tab remain inside, Escape closes, focus returns and background scrolling stays locked only while open. Click backdrop versus content; resize an open menu past 1280px.
3. Disable JavaScript: native details navigation and language switching must still work. Check a supported service/package context survives language changes.
4. Confirm local fonts/photos load, no remote fonts/stock hotlinks occur, reduced-motion works and Filament's appearance remains independent. Check missing/unverified channels do not appear.
5. Review component grids with disposable published package fixtures; do not publish the real excursion to test styling. Legal content, domain/hosting, client assets and copy approvals remain release prerequisites.

## Stage 6 composition

`pages/home.blade.php` uses the shared layout, large scenic hero, trust strip, service/package/destination cards, section headings, buttons and final CTA. The homepage-specific hero minimums are 38rem mobile, 42rem from the small breakpoint and 44rem desktop; content can expand naturally. The default hero sizing on other pages is retained. Service/destination/package grids use one column initially, two from 640px and three from 1024px; steps use one/two/four columns. Long German text still wraps with the existing typography rules.

`HomeController` uses existing featured/publication/order scopes and limits retrieval to three packages. No published packages produces the approved static contact invitation, never draft previews. The first three native FAQ disclosures work without additional JavaScript. The founder uses approved text/mission copy until a genuine authorized local raster portrait is configured; image dimensions are read from the actual file. Tests use only a generic raster fixture under an isolated temporary public root to exercise that branch, never an invented founder photograph in deployed assets.

Stage 6 added the homepage content. The browser startup limitation and manual viewport/keyboard checks above remain outstanding; do not mark those checks passed without running them.

## Stage 7 Services composition

`pages/services.blade.php` now adds the static Services page, using the existing public controller/layout, hero, breadcrumb, section heading, expanded service cards, buttons and final CTA. The homepage composition is retained. Content and the three-step consultation process are translation-driven; there is no service database or additional CMS resource/detail route.

Expanded service cards stack on mobile and split into 0.9fr/1.1fr panels from 1024px. The left panel identifies each service with its own icon and h2; where a cleared photograph is available it receives the existing high-contrast overlay and visible illustration notice. The right panel contains the description, three benefits, relevant flight/insurance/visa notice and a localized enquiry button with a stable service query identifier. The holiday service also links to packages. A configured local image is optional; four panels deliberately use solid navy/icon styling because dedicated photographs are unavailable.

`public-assets.service_images` maps stable service identifiers to existing photo catalogue keys or null. New photographs must follow IMAGE_CREDITS before enabling a key. In-page links target focusable service articles (`tabindex="-1"`) with unique heading labels. The consultation grid becomes three columns from 768px and text can expand naturally. No extra JavaScript or stylesheet startup is introduced. Existing compact service cards keep their previous presentation.

Automated rendering, link, copy, query-free static-page and compiled breakpoint checks passed for English/German. Real visual/keyboard verification remains blocked by the browser startup limitation. Include all six panels and long German labels in the manual viewport checks above.

## Stage 8 public package composition

`pages/packages/index.blade.php` uses the public layout, existing scenic page hero, breadcrumbs and Livewire listing. The GET filter form stacks on mobile and becomes three columns at 768px. Results use one/two/three columns at the existing 640px and 1024px breakpoints. Labels, a polite result-count status, loading status, a visually hidden results heading, empty state, reset link and localized pagination labels support keyboard and non-JavaScript use. Search/category/page are URL-backed; switching site language starts a fresh listing in the target locale.

`pages/packages/show.blade.php` uses a two-column introduction from 1024px, with a 4:3 cover, category, title, summary, optional destination/period/duration/audience, localized price and enquiry button. Below it, populated plain-text/list sections use a readable maximum width; gallery and related cards use responsive grids. The excursion has an explicit proposed-arrangements notice and a potential-services heading. Every package enquiry includes the immutable slug and holiday service identifier. The shared footer and locale metadata are retained.

- `<x-ui.package-image :package="$package" loading="lazy" />`: verified public-disk raster image and strict current-language alt text. Use `loading="eager"` for the primary detail cover. Returns an accessible neutral photo-icon graphic when missing/unsafe; no illustrative destination is substituted. Gallery entries use the same media resolver and omit invalid items.
- `<x-ui.package-price :package="$package" />`: shared on-request/fixed/from formatting with English/German currency conventions; no inferred per-person basis.
- `<x-ui.package-card :package="$package" />`: retains its existing visibility guard, localized content and locale-aware actions, reusing both components above. Its cover ratio is now consistently 4:3 in listing, related and homepage cards.

No extra JavaScript runtime, public stylesheet startup, CMS resource, asset download or dependency was added. Build, markup, media, translation and static breakpoint/contrast checks passed. Inspect both empty and disposable published states at all documented widths; verify German wrapping, focus, live search/reset/page announcements, gallery crop and no horizontal overflow. Browser measurements and native keyboard/screen-reader interaction remain manual checks, not executed results.

## Stage 9 About composition

`pages/about.blade.php` shares the public layout and existing static page controller. Sections follow the requested order: premium scenic hero, company introduction, Meet Mercy Abumhenre, mission, vision, core values, six-service overview and travel consultation CTA. Full English/German founder paragraphs come directly from the existing translations and are tested against the source documents verbatim, including the closing tagline. The biography is neither summarized nor rewritten.

The founder section stacks on mobile and splits into 0.8fr/1.2fr columns from 1024px. A navy/gold identity panel sits beside a readable, naturally expanding biography. `ui.founder-identity` reads the same `public-assets.founder_portrait` setting established for the homepage; only a genuine authorized/credited local JPEG/PNG/WebP should be configured. It checks local path, existence and actual raster content/dimensions before rendering. Otherwise the panel shows founder name, role and the verified city without an empty portrait box or invented likeness. The homepage implementation remains intact.

Company introduction stacks at small widths and uses two columns from 1024px, with the newly reviewed Bremen river/sunset image. Responsive 600/1200px sources, intrinsic dimensions, localized alt text, lazy loading and a clear non-office caption are included. Missing optional city imagery is omitted gracefully. Hero/CTA reuse the existing cleared illustrative travel scenes. Mission/vision become two columns from 768px; values become two/four columns at 640/1024px; compact service cards reuse the one/two/three-column pattern. All CTAs use existing locale-aware routes; the hero fragment targets the focusable founder section.

No new JavaScript, stylesheet startup, database content or CMS resource was introduced. Real visual/keyboard verification remains pending because the browser connection cannot initialize. Include both About pages, all seven biography paragraphs, text-led/authorized-portrait branches, city caption, values and service cards in the manual 320–1920px/zoom/keyboard checks above.

## Stage 10 Contact composition

`pages/contact.blade.php` shares the public layout, static public controller, premium page hero, breadcrumb, section heading, contact cards and final consultation CTA. The Contact hero/introduction, primary/numbered secondary phones, email, city and optional channels are fully localized. Contact values come exclusively from `config/mercy-travel.php`; company name is interpolated into the intro. Location is plain city/country text, without a map link, embed, street address or opening-hours claim.

Call-number cards stack on mobile and use two columns from 768px after the WhatsApp line was separated. Email/location cards use two columns from 768px; configured verified social cards follow the same pattern. The existing card's wrapping/minimum link height and semantic headings are retained. Icons use installed Heroicons phone/envelope/map-pin and Font Awesome WhatsApp/Instagram/TikTok aliases. No new photograph, font or JavaScript was added; hero/CTA reuse cleared local illustrative scenery.

`ContactLinks::telephone()` normalizes configured international numbers by removing whitespace, parentheses, dots and hyphens, converting a leading `00` to `+`, then requiring a bounded international digit string. It rejects local/ambiguous numbers, extensions, arbitrary URI schemes and non-text values. Contact cards and the existing contact bar, mobile menu, footer and contact-actions component use the same normalizer. Invalid values do not become dial actions; displayed configuration text remains escaped. No country is inferred.

Social/WhatsApp use the established guarded helpers. Only configured HTTPS Instagram/TikTok URLs on supported hosts appear; unverified handles alone never create links. Set profile URLs only after client confirmation. The owner confirmed the WhatsApp line on 2026-12-14, so the default verification gate is now enabled; it must also pass strict international-number validation. Empty/invalid optional channels have no section/action. No contact form, enquiry persistence or database/CMS resource is introduced. Booking/enquiry CTAs retain the current locale and open the implemented Stage 11 workflow below.

Automated/HTTP link checks validate configured targets without placing calls or sending messages. Real browser visual/keyboard checks remain pending; inspect phone/email wrapping, German labels, conditional channels, focus, native menu and no-JavaScript language switching at the established viewport sizes.


## Stage 11 enquiry composition and confirmed channels

`pages/booking-enquiry.blade.php` uses the existing public layout, scenic hero, breadcrumbs and reusable `forms.enquiry`/`forms.enquiry-field` components. `EnquiryController` supplies public package/service choices and safe initial identifiers. All interactive controls are local Alpine state under the existing bundled runtime; there is no new Livewire form component or persisted enquiry resource.

Fields stack on mobile and use two columns from 768px. General travel and school-group fieldsets are conditional; the inactive fieldset is disabled and its values omitted from the message. An educational package or explicit school-group choice activates school/adult representative/count/period/general-needs fields. Error summaries receive focus and link to labelled controls; errors are associated through aria-describedby/aria-invalid. Required/length/integer limits are explicit. The preview is a labelled readonly textarea, using plain text rather than rich HTML. Each reusable instance needs a distinct id prefix.

Flow is prepare → inspect preview → select channel → read the handoff explanation → explicitly open the contact service. Message/subject components are URI-encoded. No success/delivery/booking claim follows opening a link. Copy reports success only after the requested clipboard operation succeeds; absent/denied clipboard access selects the preview for manual copying. Direct call/email/WhatsApp options are always available, including without JavaScript. The interactive form is cloaked before initialization, has no successful named personal controls, and never serializes data into the website URL. No web storage, analytics or personal-data network calls are used by the component.

The owner confirmed WhatsApp **+49 15566 947249** on 2026-12-14. `ui.whatsapp-link` puts the native icon beside its displayed number in the top bar, mobile menu, footer, Contact page, shared actions and enquiry fallback. Primary calls use **+49 1521 1587700** and secondary calls **+49 1521 0734045**. The WhatsApp number is absent from call links. Matching display validation prevents a deployment override from showing a different number. Social URLs stay hidden until confirmed. Native browser/device, viewport and screen-reader checks remain manual; no real messages were sent during verification.

## Stage 12 FAQ and legal composition

`pages/faq.blade.php` renders all nine approved questions and answers without rewriting them. It reuses the scenic hero, breadcrumbs, contact actions and localized enquiry CTA. `ui.accordion` is a native details/summary disclosure: ordinary pointer/Enter/Space behavior and visibility remain browser-managed. No JavaScript is needed to read the answers. `faqAccordion` only reads the actual native `open` property on initialization/toggle and binds it to aria-expanded; it never changes focus or overrides native toggling. No hardcoded aria-expanded is emitted that could become stale without JavaScript. Controls/panels have unique ids and aria-controls/labelledby relationships; decorative chevrons follow the native open state. The existing homepage teaser remains intact.

`pages/legal/impressum.blade.php` and `pages/legal/privacy-policy.blade.php` use `sections.legal-template`: a plain navy hero, breadcrumb, prominent draft/launch-blocker notice, two-column contents links from 640px, readable-width completion sections and centrally configured business contact. Contents anchors target focusable sections. Matching English/German legal arrays contain five Impressum and eleven privacy topics. Contact channels do not substitute for missing operator/controller identity or address. Both legal pages force noindex even if the shared layout defaults change later. Footer links retain the correct locale.

No additional CMS resources, database content, analytics, marketing cookies, third-party embeds or consent UI were added. Actual session/CSRF cookies and existing admin preference storage were reviewed; their deployed necessity/consent assessment and final policies are launch blockers documented in LEGAL_READINESS.md. Do not remove draft/noindex treatment until substantive client/adviser completion and release approval. Native browser keyboard/expanded-state announcements, screen readers, German wrapping and 320–1920px/zoom layouts still need manual verification because the browser connection cannot initialize.

## Stage 13 SEO, accessibility and assets

Public metadata now includes localized Open Graph/social cards and safe Organization/visible-breadcrumb JSON-LD, canonical en/de/x-default URLs and pagination context. The owner-confirmed canonical origin is https://mercytravelsandtours.com. Generic sharing uses a credited illustrative 1200 × 630 WebP; published details prefer their validated uploaded cover. Search/enquiry borders and placeholders use brand-muted for stronger contrast. Existing local WebP sources, hero priority, lazy below-fold imagery, intrinsic sizes, local licensed fonts, single Alpine runtime and reduced-motion/focus/menu behavior are retained.

See [SEO_ACCESSIBILITY_PERFORMANCE.md](SEO_ACCESSIBILITY_PERFORMANCE.md) for indexing policy, actual measurements and the browser/manual checklist. Twenty DOM page cases passed, but physical viewport/keyboard/screen-reader checks remain unverified because browser setup failed. No Lighthouse or field performance score is claimed.
