# Image credits and asset acquisition register

Status: Stage 5 installed three reviewed photographs and both required fonts on 2026-12-13. Stage 9 added one reviewed Bremen cityscape on the same date. On 2026-12-14 the owner supplied the founder portrait and site icons; the requested portrait placements and icon links are now enabled as recorded below. Actual local files, sources, dimensions and licenses/permission basis are recorded here. Other listed assets remain pending; their earlier candidate selection does not mean they have been downloaded or cleared for use.

## Selected free candidates
All listed specific candidates were identified as free under the Unsplash License. https://unsplash.com/license ; terms: https://unsplash.com/terms . Commercial use is generally permitted under that copyright license, but it does not automatically clear rights in recognizable persons, logos, artwork or property. Do not imply endorsement. Credit photographers as a good practice.

| Local path (planned) | Subject / placement | Photographer | Original page | Status |
|---|---|---|---|---|
| public/images/destinations/amalfi-coast.webp | Positano; shared hero and homepage inspiration card | Chloé Lefleur | https://unsplash.com/photos/a-view-of-a-city-on-the-side-of-a-mountain-JIsu62JQUss | Installed 2026-12-13; four local variants |
| public/images/destinations/swiss-alps.webp | Lauterbrunnen; homepage introduction, inspiration and final CTA | Geon George | https://unsplash.com/photos/a-scenic-village-sits-amidst-towering-mountains-and-waterfalls-Ilt-3n2GPeY | Installed 2026-12-13; two local variants |
| public/images/destinations/santorini.webp | Santorini; homepage inspiration card | mana5280 | https://unsplash.com/photos/beautiful-santorini-architecture-with-blue-domed-churches-EuOWgPL_vRo | Installed 2026-12-13; two local variants |
| public/images/destinations/berlin.webp | Brandenburg Gate; inspiration | Eugenia Pan'kiv | https://unsplash.com/photos/brandenburg-gate-in-berlin-on-a-clear-day-AG1beo31e1M | Reviewed privately 2026-12-13; **not installed** because identifiable passers-by, including children, require further rights review; choose another candidate or confirm rights |
| public/images/destinations/mediterranean-coast.webp | Positano alternative hero / banner | Christopher Pap de Pestény | https://unsplash.com/photos/a-scenic-view-of-a-city-on-the-side-of-a-mountain-K5wuHnrB6R0 | Free candidate; not downloaded |

The Berlin image is illustrative only; do not suggest Germany is the confirmed excursion destination. Prefer an architectural or museum image without identifiable minors for the package cover. If using a destination photo for an unconfirmed trip, visibly label it illustrative. Do not use the previous guide's unverified Paris/Amalfi links as cleared assets; select verified replacements from the collections below.

## Additional assets to source (not yet cleared)
Search pages are discovery links, NOT individual licensed asset records. Choose a specific free asset and record its page, photographer and license before using.

| Planned path | Subject | Discovery URL |
|---|---|---|
| public/images/destinations/paris.webp | Paris landmark daylight | https://unsplash.com/s/photos/paris |
| public/images/services/flights.webp | Airplane without prominent logos | https://www.pexels.com/search/airplane/ |
| public/images/services/hotels.webp | Hotel room or resort | https://www.pexels.com/search/luxury%20hotel/ |
| public/images/services/holidays.webp | Tropical beach | https://www.pexels.com/search/tropical%20beach/ |
| public/images/services/insurance.webp | Luggage / travel preparation | https://www.pexels.com/search/travel%20luggage/ |
| public/images/services/travel-planning.webp | Map and notebook | https://www.pexels.com/search/travel%20planning/ |
| public/images/services/visa-assistance.webp | Generic travel documents without readable personal data | https://www.pexels.com/search/passport/ |
| public/images/about/bremen.webp | Bremen cityscape, not company office | Installed in Stage 9 from the specific Unsplash source recorded below; original Pexels search was discovery only |
| public/images/placeholders/holiday-package.webp | Museum architecture / educational travel | https://www.pexels.com/search/museum/ |

Pexels license: https://www.pexels.com/legal-pages/license . Avoid paid or Unsplash+ assets and images with unclear rights. Do not scrape or bypass download restrictions. If a source cannot be accessed, report it and leave the asset pending.

## Client assets
- public/images/brand/logo.svg: file now present in the owner's working tree; original logo provenance/final brand approval was not established by this favicon task.
- public/images/brand/logo-white.svg: approved alternate, only if available.
- Supplied ICO/PNG site icons: present and linked; see the user-supplied asset record below.
- public/images/about/founder.jpeg: owner-supplied portrait, enabled on the homepage founder section and About page at the owner's express request, in English and German.
- Client flyers and proposal: private development references only; no public PDF or full flyer reuse without approval.

### Owner-supplied portrait and site icons — 2026-12-14

Source: files supplied locally by the project owner, not downloaded from a stock provider. The owner expressly requested use of `founder.jpeg` for the homepage founder section and About page and verification of the existing site icons. This instruction is the recorded permission basis for these placements; photographer, creator and underlying copyright ownership were not provided, and no stock license or transfer of copyright is claimed. Retain the owner's underlying permission records with the client handoff.

| Actual file | Dimensions | Bytes | Placement |
|---|---|---|---|
| `public/images/about/founder.jpeg` | 1587 × 1600 | 228174 | Homepage founder section and About page, both locales |
| `public/favicon.ico` | 16, 32 and 48 px square | 15406 | Explicit browser icon/fallback |
| `public/images/brand/favicon.ico` | 16, 32 and 48 px square | 15406 | Original supplied copy retained |
| `public/images/brand/favicon-16x16.png` | 16 × 16 | 580 | Browser icon |
| `public/images/brand/favicon-32x32.png` | 32 × 32 | 1478 | Browser icon |
| `public/images/brand/apple-touch-icon.png` | 180 × 180 | 21967 | Apple touch icon |
| `public/images/brand/android-chrome-192x192.png` | 192 × 192 | 24557 | Web manifest icon |
| `public/images/brand/android-chrome-512x512.png` | 512 × 512 | 106262 | Web manifest icon |

The portrait and Apple icon were visually inspected; JPEG/PNG dimensions and MIME signatures and the ICO entries were checked. Original supplied image bytes are unchanged. The existing responsive portrait markup supplies actual dimensions, the founder name as alternative text, a CSS crop and lazy loading; no invented portrait or biography was added. The manifest now resolves its actual local icon files and uses the approved business name and navy theme color. Manifest availability does not establish offline/PWA support. Earlier stage entries below describe the assets available at those historical checkpoints.

## Acquisition and optimization procedure
1. Open original photo page; verify free license and intended use; inspect people, brands and rights concerns.
2. Download through the permitted provider method. Record source, photographer, license URL, actual download date and any restrictions.
3. Convert to WebP (or appropriate alternative), strip unnecessary metadata, preserve quality and aspect ratio. Generate hero desktop/mobile variants where useful.
4. Place under agreed public path. Never hotlink. Reuse existing local images for hero variants rather than duplicating large binaries unnecessarily.
5. Add accurate English and German alt text describing actual content; decorative images use empty alt.
6. Verify image displays, crop, responsive sizes and payload. Ensure no broken references; use text-led or CSS fallback if unavailable.
7. Update this register with actual local path and status. Retain license evidence privately if appropriate.

## Actual acquisition log
| Local filename | Source URL | Photographer/owner | License URL or permission | Download date | Rights notes | Status |
|---|---|---|---|---|---|---|
| Amalfi Coast: four files listed below | https://unsplash.com/photos/a-view-of-a-city-on-the-side-of-a-mountain-JIsu62JQUss | Chloé Lefleur | https://unsplash.com/license | 2026-12-13 | Primary page explicitly marked free under Unsplash License; scenery, distant boats/buildings; no prominent identifiable person selected; no endorsement claim | Installed |
| Swiss Alps: two files listed below | https://unsplash.com/photos/a-scenic-village-sits-amidst-towering-mountains-and-waterfalls-Ilt-3n2GPeY | Geon George | https://unsplash.com/license | 2026-12-13 | Primary page explicitly marked free under Unsplash License; village/landscape, no prominent identifiable person or brand; illustrative only | Installed |
| Santorini: two files listed below | https://unsplash.com/photos/beautiful-santorini-architecture-with-blue-domed-churches-EuOWgPL_vRo | mana5280 | https://unsplash.com/license | 2026-12-13 | Primary page explicitly marked free under Unsplash License; architecture/sea, no prominent identifiable person; no property endorsement or confirmed trip claim | Installed |

The original Unsplash pages, photographer credits and license were checked on the acquisition date. The official Positano download transferred only a partial file before timing out; that partial JPEG was **not used**. Complete WebP originals were downloaded from the image URLs exposed by those same reviewed pages, using the provider's resize/format parameters:

- Positano: `https://images.unsplash.com/photo-1724003751502-88f32de0bad4?fit=max&w=1920&q=78&fm=webp`
- Lauterbrunnen: `https://images.unsplash.com/photo-1747609726301-a2963c8e0aee?fit=max&w=1200&q=78&fm=webp`
- Santorini: `https://images.unsplash.com/photo-1750314851756-aa63e8969fa4?fit=max&w=1200&q=78&fm=webp`

All three complete source images were opened visually before installation. PHP GD produced local WebP derivatives at quality 70, stripping metadata through re-encoding. The hero variants are center crops of the Positano source; card variants preserve the source aspect ratio within integer rounding. No generated scenery, people or logos were added. Originals and temporary inspection scripts remain outside the project under `/tmp/mercy-stage5`; the website uses only local derivatives.

| Actual file | Dimensions | Bytes |
|---|---|---|
| `public/images/hero/amalfi-coast-desktop.webp` | 1920 × 1080 | 328390 |
| `public/images/hero/amalfi-coast-mobile.webp` | 768 × 960 | 118500 |
| `public/images/destinations/amalfi-coast.webp` | 960 × 720 | 134466 |
| `public/images/destinations/amalfi-coast-480.webp` | 480 × 360 | 36474 |
| `public/images/destinations/swiss-alps.webp` | 960 × 640 | 66402 |
| `public/images/destinations/swiss-alps-480.webp` | 480 × 320 | 21914 |
| `public/images/destinations/santorini.webp` | 800 × 1193 | 85888 |
| `public/images/destinations/santorini-480.webp` | 480 × 716 | 39080 |

`config/public-assets.php` records image paths/dimensions and `lang/en/images.php` / `lang/de/images.php` provide descriptions of the actual photographs. Reusable picture markup selects the mobile hero, responsive card widths, intrinsic dimensions, eager/high-priority hero loading and lazy card loading. Destination and photo-backed hero/CTA components visibly label imagery as illustrative. Do not use these files to imply the school excursion has a confirmed destination.

Still missing: a suitable cleared Berlin photograph, Paris, optional service photographs, an educational/museum package fallback and the alternate Mediterranean hero. The Bremen cityscape was acquired in Stage 9 as recorded below; the later supplied portrait/icons are recorded above. None of the missing assets is represented by a broken or invented URL, and package cards use a neutral image placeholder where needed. Do not install the privately reviewed Berlin candidate without resolving its intended use/rights.

Stage 6 reuses these existing local derivatives without acquiring or altering image files. The homepage hero uses the Positano desktop/mobile sources; introduction and final CTA reuse Lauterbrunnen; inspiration shows the three named, credited scenes with visible notices. Missing Paris/Berlin images are omitted. The founder introduction is text-led, with `public-assets.founder_portrait` remaining null. Configure that optional path only after the genuine client's authorized raster portrait is supplied and recorded here; no stock substitute, generated likeness or placeholder portrait has been installed. Generic raster test fixtures remain under isolated temporary test directories and are not business assets.

Stage 7 also reuses the existing local derivatives: Positano for the Services hero and holiday service panel, Lauterbrunnen for travel planning and the final CTA. These photographs are visibly labeled illustrative and do not represent confirmed packages or business affiliations. No image file was downloaded, changed or newly cleared in this stage. Dedicated flight, hotel, insurance and visa photographs remain unavailable; those panels use icons/text rather than invented imagery or broken paths. The separate service-specific photo candidates in the acquisition table remain unacquired. `public-assets.service_images` records the two enabled catalogue keys and null for the other four services.

Stage 8 adds no photograph or font. The package listing uses the existing shared illustrative hero; package covers/gallery use only administrator-supplied public-disk raster images with localized descriptions and the existing upload restrictions. Confirm authorization and record each supplied photograph here before release. Missing covers use a neutral accessible Blade Heroicon photo graphic, not a stock destination or invented excursion location. Invalid/missing gallery entries are omitted. The Heroicons license already recorded below covers the interface graphic; no additional photography license is claimed. The actual excursion still has no cover/gallery and remains draft. Generic raster fixtures used by isolated tests are not deployed client assets.

## Stage 9 Bremen cityscape — 2026-12-13

- Photographer: **Jahanzeb Ahsan** (@jahan_photobox).
- Original photo: https://unsplash.com/photos/sunset-over-a-river-with-city-silhouette-ARNqEPofiJM . The primary page identifies Bremen, Germany and explicitly states free use under the Unsplash License. Published by the photographer on July 19, 2025.
- License checked on acquisition: https://unsplash.com/license . Commercial use and resizing are permitted under the copyright license; no endorsement, affiliation or office claim is made. No prominent identifiable individual is the subject of the selected panorama.
- Actual downloaded source, exposed by the reviewed primary page: `https://images.unsplash.com/photo-1752946668156-518bd3dc4a76?fit=max&w=1920&q=80&fm=webp`. Complete 1920 × 898 WebP source visually inspected before installation; depicts a river, bridge, sunset, city skyline and distant boats/buildings. Source and temporary checks remain under `/tmp/mercy-stage9`, outside the public directory.
- PHP GD resized/re-encoded local WebP variants at quality 75, preserving the aspect ratio within pixel rounding and stripping metadata. No generated people, scenery or other AI alteration. Display uses a modest 16:9 crop through CSS `object-fit`; original full-width derivatives remain available.

| Actual local file | Dimensions | Bytes |
|---|---|---|
| `public/images/about/bremen.webp` | 1200 × 561 | 41790 |
| `public/images/about/bremen-600.webp` | 600 × 281 | 11924 |

Placement: About-page company introduction only, through the existing responsive `ui.picture` component/catalogue, with localized alt text and a visible caption explicitly stating that the buildings are not the company's office. Hero/final CTA reuse the existing cleared scenic photographs and existing illustrative labels. English and German metadata, source and file dimensions are registered in `config/public-assets.php`, `lang/en/images.php`, `lang/de/images.php` and public third-party notices. The real founder portrait remains unavailable; the About page uses a text-led identity card and the complete source biography. Do not substitute any cityscape, stock person or generated likeness for Mercy's portrait.

## Fonts
Inter: https://github.com/rsms/inter ; Playfair Display: https://fonts.google.com/specimen/Playfair+Display . Confirm license files for actual downloaded versions; self-host WOFF2 and retain license text. Do not download from unverified mirrors.

### Installed fonts — 2026-12-13

| Local source file | Source | License retained | Bytes |
|---|---|---|---|
| `public/fonts/inter/inter-latin-variable.woff2` | https://fonts.gstatic.com/s/inter/v21/UcC73FwrK3iLTeHuS_nVMrMxCp50SjIa1ZL7.woff2 | `public/fonts/inter/OFL.txt`, https://raw.githubusercontent.com/google/fonts/main/ofl/inter/OFL.txt | 48368 |
| `public/fonts/playfair-display/playfair-display-latin-variable.woff2` | https://fonts.gstatic.com/s/playfairdisplay/v40/nuFiD-vYSZviVYUb_rj3ij__anPXDTzYgA.woff2 | `public/fonts/playfair-display/OFL.txt`, https://raw.githubusercontent.com/google/fonts/main/ofl/playfairdisplay/OFL.txt | 38404 |

Both are unmodified normal-style variable Latin WOFF2 files delivered by the official Google Fonts CSS API, requested with `family=Inter:wght@100..900&family=Playfair+Display:wght@400..900&display=swap`. Latin covers the site's English/German text, including umlauts and ß. Inter supports weights 100–900; Playfair Display 400–900. Copyright notices and SIL Open Font License 1.1 are retained next to each font. Playfair's Reserved Font Name is unchanged. Vite emits hashed copies and the public layout preloads those same built URLs; fonts use `font-display: swap`. There are no Google/Bunny font requests at runtime.

`public/licenses/THIRD-PARTY-NOTICES.txt` includes photo/font/icon attribution. Full Heroicons and adapter MIT licenses are retained in `public/licenses`. Font Awesome's embedded SVG attribution comments remain intact; SVG icons use CC BY 4.0 as documented at https://fontawesome.com/license/free . Installed Font Awesome SVG headers identify Free 7.3.1; the Blade package remains 3.3.1. Brand icons identify their respective services only.

## Stage 13 social sharing derivative — 2026-12-14

`public/images/social/travel-inspiration.webp` is a 1200 × 630, 130466-byte center crop of the existing licensed Positano desktop hero by Chloé Lefleur (source/license/acquisition evidence above). PHP GD resampled the installed 1920 × 1080 derivative using a 1920 × 1008 crop starting at y=36, WebP quality 72. No new photograph, logo, person or licensing claim was introduced. It is used for generic Open Graph/social previews; both language alt strings explicitly describe illustrative scenery, not a confirmed package destination. Published package pages use their validated, localized uploaded cover where available, otherwise this explicitly illustrative fallback. Existing photography/font licenses and notices are retained.
