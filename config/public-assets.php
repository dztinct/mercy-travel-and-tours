<?php

return [
    // User-supplied founder portrait, authorized for these pages; see docs/IMAGE_CREDITS.md.
    'founder_portrait' => 'images/about/founder.jpeg',

    // Omit photography where no relevant, locally acquired image is available.
    'service_images' => [
        'flight-bookings' => 'service-flights',
        'hotel-reservations' => 'service-hotels',
        'holiday-packages' => 'service-holidays',
        'travel-insurance' => 'service-insurance',
        'travel-planning' => 'service-travel-planning',
        'visa-assistance' => 'service-visa-assistance',
    ],

    // Only locally acquired, reviewed photographs. See docs/IMAGE_CREDITS.md.
    'images' => [
        'paris' => [
            'src' => 'images/destinations/paris.webp', 'width' => 1200, 'height' => 802,
            'alt' => 'images.paris',
        ],
        'berlin' => [
            'src' => 'images/destinations/berlin.webp', 'width' => 1200, 'height' => 930,
            'alt' => 'images.berlin',
        ],
        'mediterranean-coast' => [
            'src' => 'images/destinations/mediterranean-coast.webp', 'width' => 1200, 'height' => 900,
            'alt' => 'images.mediterranean_coast',
        ],
        'service-flights' => [
            'src' => 'images/services/flights.webp', 'width' => 1200, 'height' => 711,
            'alt' => 'images.flights',
        ],
        'service-hotels' => [
            'src' => 'images/services/hotels.webp', 'width' => 1200, 'height' => 800,
            'alt' => 'images.hotels',
        ],
        'service-holidays' => [
            'src' => 'images/services/holidays.webp', 'width' => 801, 'height' => 1200,
            'alt' => 'images.holidays',
        ],
        'service-insurance' => [
            'src' => 'images/services/insurance.webp', 'width' => 800, 'height' => 1200,
            'alt' => 'images.insurance',
        ],
        'service-travel-planning' => [
            'src' => 'images/services/travel-planning.webp', 'width' => 1200, 'height' => 800,
            'alt' => 'images.travel_planning',
        ],
        'service-visa-assistance' => [
            'src' => 'images/services/visa-assistance.webp', 'width' => 1200, 'height' => 800,
            'alt' => 'images.visa_assistance',
        ],
        'package-placeholder' => [
            'src' => 'images/placeholders/holiday-package.webp', 'width' => 1200, 'height' => 900,
            'alt' => 'images.package_placeholder',
        ],
        'bremen' => [
            'src' => 'images/about/bremen.webp', 'width' => 1200, 'height' => 561,
            'small' => ['src' => 'images/about/bremen-600.webp', 'width' => 600],
            'alt' => 'images.bremen',
        ],
        'amalfi-hero' => [
            'src' => 'images/hero/amalfi-coast-desktop.webp', 'width' => 1920, 'height' => 1080,
            'mobile' => ['src' => 'images/hero/amalfi-coast-mobile.webp', 'width' => 768, 'height' => 960],
            'alt' => 'images.amalfi',
        ],
        'amalfi' => [
            'src' => 'images/destinations/amalfi-coast.webp', 'width' => 960, 'height' => 720,
            'small' => ['src' => 'images/destinations/amalfi-coast-480.webp', 'width' => 480],
            'alt' => 'images.amalfi',
        ],
        'swiss-alps' => [
            'src' => 'images/destinations/swiss-alps.webp', 'width' => 960, 'height' => 640,
            'small' => ['src' => 'images/destinations/swiss-alps-480.webp', 'width' => 480],
            'alt' => 'images.swiss_alps',
        ],
        'santorini' => [
            'src' => 'images/destinations/santorini.webp', 'width' => 800, 'height' => 1193,
            'small' => ['src' => 'images/destinations/santorini-480.webp', 'width' => 480],
            'alt' => 'images.santorini',
        ],
    ],
];
