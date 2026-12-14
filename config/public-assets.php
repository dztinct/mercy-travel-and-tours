<?php

return [
    // User-supplied founder portrait, authorized for these pages; see docs/IMAGE_CREDITS.md.
    'founder_portrait' => 'images/about/founder.jpeg',

    // Omit photography where no relevant, locally acquired image is available.
    'service_images' => [
        'flight-bookings' => null,
        'hotel-reservations' => null,
        'holiday-packages' => 'amalfi',
        'travel-insurance' => null,
        'travel-planning' => 'swiss-alps',
        'visa-assistance' => null,
    ],

    // Only locally acquired, reviewed photographs. See docs/IMAGE_CREDITS.md.
    'images' => [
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
