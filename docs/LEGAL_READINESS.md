# Legal readiness and technology review

Reviewed during Stage 12 on 2026-12-14. **Launch blocked:** the templates are not approved legal notices. This file records implementation facts and the information to obtain from the client/qualified legal adviser; it is not a declaration of legal compliance. No business identity, address, registration, tax identifier, authority, provider contract or retention practice has been inferred.

## Client/adviser completion checklist

For Impressum, supply and approve:

- Exact legal operator name and legal form, plus a serviceable full address. The trading name and Bremen city label alone are insufficient.
- Authorized representative/capacity where applicable. The approved founder biography must not be treated as proof of legal representation.
- Required contact information, applicable register/court/number and VAT/economic identification disclosures. Determine applicability rather than inventing identifiers or publishing unrelated private tax details.
- Actual travel organizer/intermediary, insurance and visa-assistance roles; applicable regulatory/professional/consumer-information/dispute-resolution disclosures. Do not add unconfirmed authorizations or obsolete boilerplate.

For the privacy policy, supply and approve:

- Controller identity/address/contact, representative and data protection officer where applicable.
- Contracted hosting entity, locations, processors/subprocessors, agreements, recipients and any relevant international-transfer arrangements. Hostinger is only a deployment candidate, not a confirmed contract.
- Actual purposes and lawful bases per activity, and any required additional processing information.
- Actual access/error log fields, access controls, periods/criteria for retention and deletion, backups and operational responsibility.
- Deployed cookies/device storage, purposes, lifetimes, scopes/flags, necessity/exemption or consent assessment, and the resulting implementation decision.
- How incoming calls, emails and WhatsApp conversations are handled, including providers, recipients, retention/deletion and transfers. A local-only web form does not mean the business never retains received communications.
- External WhatsApp/social provider identities, roles, current privacy information and transfer assessment. The owner supplied the Instagram/TikTok profile URLs on 2026-12-19; plain links are enabled and no social embed is installed.
- Applicable data subject rights/conditions, request procedure and confirmed supervisory authority/contact information. Do not select a regulator solely from the displayed city.
- Final English/German copy, approval evidence, publication/review date and a deployment review after all real providers/settings are known.

The website's contact channels remain centrally configured. Owner-confirmed WhatsApp +49 15566 947249 uses icon-labelled WhatsApp links; calls use primary +49 1521 1587700 and secondary +49 1521 0734045. These known contact channels do not establish the missing legal operator/controller or address.

## What was actually reviewed

Read `config/session.php`, active middleware, public layout/components and runtime entry, enquiry module, admin provider/local avatar configuration, installed Filament font/theme/sidebar/login code, Laravel CSRF/session/authentication code, generated markup and same-origin resource references. Loopback requests inspected the six English/German FAQ/legal pages and guest `/admin/login`. No real login, private browser profile, session-store contents, cookie values or external contact service was accessed.

### Cookies: actual local HTTP observations

| Cookie | Observed purpose/source | Local response attributes |
|---|---|---|
| `mercy-travel-tours-session` | Laravel session middleware; supports session/authentication/security state | Host-only, path `/`, SameSite=Lax, HttpOnly=true, Max-Age=7200; Secure=false on the inspected loopback HTTP server |
| `XSRF-TOKEN` | Laravel CSRF middleware | Host-only, path `/`, SameSite=Lax, HttpOnly=false so client code can read the token, Max-Age=7200; Secure=false on loopback HTTP |

Effective local config: file sessions, 120-minute lifetime, expire-on-close=false, session HttpOnly=true, SameSite=Lax, secure setting unset. These are local technical observations, **not approved business retention periods or production settings**. File garbage collection, logs, mailboxes and backups have separate retention/deletion questions. Production HTTPS/cookie flags and all deployment overrides must be checked on the real host as already required by DEPLOYMENT.md.

Filament's administrator login supports an optional “remember me” choice. Laravel can issue a `remember_web_*` authentication cookie when selected. Installed `SessionGuard` uses a 576000-minute default duration (400 days), but an authenticated cookie was **not observed** and no actual operator account was used. Confirm enabled behavior, deployed lifetime, security flags and legal assessment before describing it in the final policy.

### Device storage and active resources

- The admin guest markup reads `filament:theme:mode`. Installed Filament code supports that localStorage preference and sidebar preferences `filament:sidebar:open`, `filament:sidebar:desktop_open`, `filament:sidebar:collapsed_groups`. Sidebar storage is source-supported for the authenticated interface; no stored values or successful login were inspected. These are interface preferences, not enquiry fields, and they still belong in the device-storage assessment.
- The public enquiry factory uses component memory only. Its controls have no successful submission names or Livewire bindings. It uses no localStorage/sessionStorage, analytics or background request carrying entries. Clipboard writes and external message handoff require visitor actions. The actual provider may receive prefilled content/request data upon opening a link, before the visitor sends the message.
- Public fonts/photos/scripts/styles are locally hosted. The six inspected public pages reference six unique same-origin asset URLs. Guest admin markup references eleven same-origin asset URLs; installed Filament 5 defaults to its local font provider, and the configured avatar provider is local. No third-party font, analytics, marketing pixel, map/social embed or tracking script was added or found in the inspected active markup/source. An unused legacy welcome view is not routed and is not evidence of active requests.
- WhatsApp/social links are ordinary external anchors, not embedded widgets. No external link was activated. Official Instagram/TikTok profile URLs were supplied by the owner on 2026-12-19 and are now configured. Review any future provider/CDN/host-added injection before activation.
- Application logging uses the local stack/single channel in this environment. Host/server log fields, production processors and actual retention/deletion remain unconfirmed; no log contents were read.

## Cookie/banner decision and release gate

**No blanket consent conclusion is made.** Framework security/session purposes do not, by themselves, prove that every cookie is strictly necessary on every public route. Review whether public static pages need the emitted cookies, whether administrator “remember me” and display preferences qualify for an exception in their actual context, and whether non-exempt access must be removed/deferred or gated by valid consent. Verify a clean deployed browser session and authenticated administration, including all storage/resources and host/CDN behavior. No consent banner/consent storage is added merely as a cosmetic checkbox, and no “banner unnecessary” assurance is given.

No analytics, marketing cookies or external trackers were installed. Any separately approved new technology needs its own purpose/necessity/consent and privacy review before activation. The final assessment and approved policies remain explicit launch blockers. Keep these draft pages in private/staging review and retain their noindex markers; noindex is not access control or permission to launch.

## Sources and implementation evidence

- [DDG §5](https://www.gesetze-im-internet.de/ddg/__5.html): baseline legal information duties, with conditional register/tax/regulatory items.
- [GDPR official text](https://eur-lex.europa.eu/eli/reg/2016/679/oj/eng): review Articles 13–14, applicable rights and complaint provisions, rather than assigning unconfirmed legal bases or retention periods.
- [TDDDG §25](https://www.gesetze-im-internet.de/ttdsg/__25.html): device storage/access consent and the limited exceptions. The official URL retains the historical `ttdsg` path while the statute is titled TDDDG.
- [Bremen supervisory authority](https://www.datenschutz.bremen.de/): possible jurisdictional starting point for adviser verification, **not inserted as a confirmed competent authority**.
- Source evidence: `config/session.php`, `bootstrap/app.php`, `app/Providers/Filament/AdminPanelProvider.php`, `app/Filament/AvatarProviders/LocalAvatarProvider.php`, `resources/js/{app,enquiry-form}.js`, `resources/views/layouts/public.blade.php`; installed Laravel `PreventRequestForgery`/`SessionGuard` and Filament font/theme/sidebar/login implementations.
- Executed reports, outside the project: `/tmp/mercy-stage12/technology-config.json`, `technology-inventory.json`, `http-smoke.json` and local rendered HTML. Reports record cookie names/attributes only, never cookie contents. Browser runtime initialization failed, so there is no physical viewport, native keyboard, storage-value or browser-network trace claim.

## Replacing the templates after approval

The static legal section keys live in matching `lang/en/legal.php` and `lang/de/legal.php`. Populate only with supplied/verified facts and adviser-approved text. Update the section headings/structure if final processing requires more detail. Remove the draft banner and explicit noindex only after substantive completion, approval evidence, deployed technology/consent review and release authorization. There is no environment toggle that makes missing legal content approved. Keep both locale footer links reachable throughout; no legal CMS resource is introduced.
