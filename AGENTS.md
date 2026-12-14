# Mercy Travel & Tours — Project Instructions

## Project overview

Build a premium, mobile-responsive, bilingual travel
agency website for Mercy Travel & Tours, a business
based in Bremen, Germany.

The website is enquiry-driven, not an online booking
or payment platform.

## Authoritative documentation

Before implementing any task, read:

- docs/PROJECT_SPECIFICATION.md
- docs/BRAND_GUIDELINES.md
- docs/CONTENT_EN.md
- docs/CONTENT_DE.md
- docs/HOLIDAY_PACKAGE_CONTENT.md
- docs/IMAGE_CREDITS.md
- docs/IMPLEMENTATION_STATUS.md

Reference the supplied client assets where necessary.

## Technology stack

- Laravel
- Livewire
- Alpine.js
- Tailwind CSS
- Filament
- MySQL
- Blade templates
- Blade Heroicons
- Blade Font Awesome
- Spatie Laravel Translatable
- Vite

Inspect composer.json, package.json and installed
versions before implementing version-specific APIs.

## Architecture

Use a single Laravel monolithic application.

Keep the architecture simple, maintainable and suitable
for Hostinger shared hosting.

Use standard Laravel conventions.

Use Blade components for reusable interface elements.

Use Livewire only where meaningful interactivity
is required.

Do not introduce unnecessary service layers,
repositories, microservices or separate APIs.

## Website requirements

The website must contain:

- Home
- Services
- Holiday Packages
- Holiday Package Details
- About
- Contact
- Booking and Enquiry
- FAQ
- Impressum
- Privacy Policy

## Localization

English is the default language.

German is the secondary language.

English public routes have no language prefix.

German public routes use the /de prefix.

Use Laravel translation files for static content.

Use JSON translations for holiday packages.

Every public-facing string must support both languages.

Preserve the current page when switching languages.

Use appropriate HTML lang attributes, canonical URLs
and hreflang tags.

## Branding

Primary navy: #08264A
Deep navy: #041831
Gold: #D4A329
Sky blue: #0EA5E9
Soft background: #F5F8FC
White: #FFFFFF

Use Playfair Display for headings and Inter for body
content, with locally hosted font files.

Use a premium, editorial, image-led travel aesthetic.

Do not imitate the promotional flyer layouts literally.

Use generous whitespace and consistent spacing.

Implement mobile-first responsive design.

## CMS scope

Use Filament at /admin.

Only holiday packages are CMS-managed.

Do not implement a CMS for any other website content.

Use secure administrator authentication.

Do not enable public user registration.

Use native Filament features rather than unnecessary
third-party plugins.

## Booking and enquiries

All bookings are handled directly by the business.

Generate enquiry messages for WhatsApp or email.

Do not store visitor enquiry details in the database.

Do not implement online payments, booking confirmation,
customer accounts or customer dashboards.

Do not collect passports, identity documents, medical
information or children's personal details.

## Holiday packages

Support drafts, publishing, featured packages,
ordering, translations, image uploads and soft deletes.

Only published packages with valid publication dates
may appear publicly.

Do not fabricate prices, destinations or itineraries.

The initial package is the Secondary School Summer
Excursion, based on the supplied client proposal.

## Photography

Use locally stored, commercially permissible stock
photographs and client-authorized assets.

Maintain docs/IMAGE_CREDITS.md.

Never use Google Images as a source of licensing rights.

Never substitute an invented founder photograph.

Do not imply illustrative destinations are confirmed
holiday packages.

## Security and accessibility

Follow Laravel security best practices.

Use CSRF protection, authorization, validation,
escaped output and secure file-upload restrictions.

Use WCAG 2.2 AA as the accessibility target.

Use semantic HTML, keyboard navigation, visible focus
styles, accessible labels and appropriate contrast.

Avoid unnecessary third-party tracking and embeds.

## Implementation workflow

Implement only the requested stage.

Do not automatically proceed to the next stage.

Do not overwrite working functionality unnecessarily.

Do not execute destructive database operations without
explicit approval.

Do not commit secrets or private client documents.

At the end of every stage:

1. Run relevant automated tests.
2. Run formatting and build checks.
3. Report files created and modified.
4. Report tests and their actual results.
5. Report unresolved issues.
6. Provide manual verification steps.
7. Update docs/IMPLEMENTATION_STATUS.md.

Never claim that a test passed unless it was executed.

Stop after completing the requested stage.