# Brand and interface guidelines

## Identity
Mercy Travel & Tours — Discover. Explore. Experience. / Entdecken. Erkunden. Erleben. Primary message: We make your journey memorable. / Wir machen Ihre Reise unvergesslich. The flyers are the visual reference, not a layout to copy. Design a spacious, polished, editorial travel website with strong photography, navy and gold accents.

## Proposed web palette (not official sampled values)
| Token | Hex | Usage |
|---|---|---|
| brand-navy | #08264A | Navigation, headings, primary dark surfaces |
| brand-deep | #041831 | Footer, dark text on gold |
| brand-gold | #D4A329 | Primary CTA background, accents |
| brand-sky | #0EA5E9 | Limited decorative accent |
| brand-soft | #F5F8FC | Alternating section backgrounds |
| white | #FFFFFF | Main canvas and text on navy |

Use navy text on gold buttons; avoid gold or sky-blue small text on white without verified contrast. Configure Tailwind tokens for installed version. Test normal/hover/focus/disabled/error states against WCAG AA. Keep Filament styles separate.

## Typography and spacing
Playfair Display headings, Inter body and interface. Self-host licensed WOFF2 files with license records; fallback Georgia and system sans-serif. Body 16px minimum typical; responsive headings using clamp or breakpoints. Comfortable 1.5–1.7 line height; avoid overly long text lines. Container max-width ~1280px, horizontal padding 16px mobile / 24px tablet / 32px desktop. Sections roughly 48–80px mobile, 72–112px desktop as appropriate. Cards restrained 12–16px radius, subtle borders/shadows. Buttons clear, touch targets ideally >=44px. Keep German text wrapping naturally, no fixed-height text boxes.

## Layout
Header: optional compact contact strip, logo, navigation, EN/DE switch, gold Plan Your Trip CTA. Mobile: accessible menu, escape close, focus management, aria-expanded and scroll handling. Footer: navy, logo/name, navigation, service links, verified contacts, legal links. Hero: one strong scenic image, responsive crop, readable overlay, clear headline and CTA; no autoplay carousel. Cards: consistent image ratios, useful text and actions. Destination inspiration labelled illustrative. No generic fake testimonials, awards or customer counts.

## Components
resources/views/layouts/public.blade.php; components/layout/{header,footer,mobile-menu,language-switcher}.blade.php; components/ui/{button,container,section-heading,page-hero,breadcrumb,service-card,package-card,destination-card,contact-card,empty-state}.blade.php; components/sections/{cta-banner,trust-strip,contact-actions}.blade.php.

## Icons
Use installed Blade Heroicons for interface (globe-alt, shield-check, identification, clipboard-document-list, map-pin, phone, envelope, calendar-days, users, chevron, menu). Blade Font Awesome for plane, hotel, WhatsApp, Instagram, TikTok. Confirm actual component aliases with installed libraries; decorative icons aria-hidden, meaningful icon-only buttons accessible name. No emoji as primary navigation icons.

## Photography and assets
Follow IMAGE_CREDITS.md. Public paths: images/brand, hero, destinations, services, about, placeholders; fonts/. Use only licensed local files. Original authorized logo and founder portrait pending. Use text wordmark and text-led biography until supplied. No fake founder or office photos. Hero ~1920px desktop and 768px mobile, cover ~1200px, cards ~640–800px; WebP preferred, responsive srcset where useful. Aim for hero 200–400KB, cards 60–150KB; preserve visual quality. Set dimensions, lazy-load non-hero imagery, prioritize LCP hero. Avoid unnecessary animations; respect reduced motion.

## Responsive review
Check 320, 375, 430, 768, 1024, 1440, 1920px in both languages. No horizontal overflow, clipped labels, obscured controls or low contrast. Keyboard navigation, skip link, focus indicators, semantic landmarks, accessible forms and meaningful alt text required.
