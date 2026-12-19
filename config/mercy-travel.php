<?php

$confirmedWhatsAppNumber = '+4915566947249';
$whatsAppNumber = env('MERCY_WHATSAPP_NUMBER', $confirmedWhatsAppNumber);
$whatsAppVerified = env('MERCY_WHATSAPP_VERIFIED', $whatsAppNumber === $confirmedWhatsAppNumber);

return [
    'name' => 'Mercy Travel & Tours',
    'founder' => 'Mercy Abumhenre',
    'city' => 'Bremen',
    'country_code' => 'DE',
    'location' => [
        'en' => 'Bremen, Germany',
        'de' => 'Bremen, Deutschland',
    ],
    'phones' => [
        'primary' => [
            'display' => '+49 1521 1587700',
            'e164' => '+4915211587700',
        ],
        'secondary' => [
            [
                'display' => '+49 1521 0734045',
                'e164' => '+4915210734045',
            ],
        ],
    ],
    'email' => env('MERCY_CONTACT_EMAIL', 'mercytravelandtours1@gmail.com'),
    // Official profiles supplied by the project owner on 2026-12-19, without sharing parameters.
    'social' => [
        'instagram' => [
            'handle' => 'mercytravelandtours1',
            'url' => env('MERCY_INSTAGRAM_URL', 'https://www.instagram.com/mercytravelandtours1'),
        ],
        'tiktok' => [
            'handle' => 'mercytravelandtours1980',
            'url' => env('MERCY_TIKTOK_URL', 'https://www.tiktok.com/@mercytravelandtours1980'),
        ],
    ],
    // Confirmed by the project owner on 2026-12-14; keep this line separate from call numbers.
    'whatsapp' => [
        'number' => $whatsAppVerified ? $whatsAppNumber : null,
        'display' => env('MERCY_WHATSAPP_DISPLAY', '+49 15566 947249'),
    ],
];
