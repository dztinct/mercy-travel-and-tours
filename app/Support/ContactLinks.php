<?php

namespace App\Support;

class ContactLinks
{
    public static function telephone(mixed $number): ?string
    {
        if (! is_string($number)) {
            return null;
        }

        // Remove presentation separators, without guessing a country or accepting URI parameters.
        $number = preg_replace('/[\s().-]+/u', '', $number);
        if (is_string($number) && str_starts_with($number, '00')) {
            $number = '+'.substr($number, 2);
        }

        return is_string($number) && preg_match('/^\+[1-9][0-9]{7,14}$/D', $number)
            ? 'tel:'.$number : null;
    }

    public static function whatsapp(): ?string
    {
        $number = config('mercy-travel.whatsapp.number');

        return is_string($number) && preg_match('/^\+[1-9][0-9]{7,14}$/D', $number)
            ? 'https://wa.me/'.substr($number, 1)
            : null;
    }

    public static function whatsappDisplay(): ?string
    {
        if (static::whatsapp() === null) {
            return null;
        }

        $number = config('mercy-travel.whatsapp.number');
        $display = config('mercy-travel.whatsapp.display');

        // A deployment override must never retain another number's display text.
        return is_string($display) && static::telephone($display) === 'tel:'.$number ? $display : $number;
    }

    public static function socials(): array
    {
        $links = [];

        foreach (['instagram', 'tiktok'] as $platform) {
            $profile = config('mercy-travel.social.'.$platform);
            $url = $profile['url'] ?? null;

            if (is_string($url) && filter_var($url, FILTER_VALIDATE_URL)
                && parse_url($url, PHP_URL_SCHEME) === 'https'
                && in_array(parse_url($url, PHP_URL_HOST), [$platform.'.com', 'www.'.$platform.'.com'], true)
                && parse_url($url, PHP_URL_USER) === null && parse_url($url, PHP_URL_PASS) === null) {
                $links[$platform] = ['url' => $url, 'handle' => $profile['handle']];
            }
        }

        return $links;
    }

    public static function socialProfiles(): array
    {
        $profiles = [];
        $links = static::socials();

        foreach (['instagram', 'tiktok'] as $platform) {
            $handle = config('mercy-travel.social.'.$platform.'.handle');

            if (is_string($handle) && trim($handle) !== '') {
                $profiles[$platform] = ['handle' => $handle, 'url' => $links[$platform]['url'] ?? null];
            }
        }

        return $profiles;
    }
}
