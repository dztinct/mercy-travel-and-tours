<?php

namespace App\Support;

use App\Models\HolidayPackage;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use InvalidArgumentException;

class LocalizedRoute
{
    public const array LOCALES = ['en' => 'English', 'de' => 'Deutsch'];

    public const array NAMES = [
        'home', 'services', 'packages.index', 'packages.show', 'about',
        'contact', 'enquiry', 'faq', 'impressum', 'privacy',
    ];

    public const array SERVICES = [
        'general', 'flight-bookings', 'hotel-reservations', 'holiday-packages',
        'travel-insurance', 'travel-planning', 'visa-assistance',
    ];

    /** Generate a same-origin path from a logical public route name. */
    public static function url(string $name, array $parameters = [], ?string $locale = null): string
    {
        $locale ??= app()->getLocale();

        if (! array_key_exists($locale, self::LOCALES) || ! in_array($name, self::NAMES, true)) {
            throw new InvalidArgumentException('Unknown public locale or route.');
        }

        return route($locale.'.'.$name, $parameters, absolute: false);
    }

    /** Canonical/alternate URLs use the configured origin, never a visitor-supplied host. */
    public static function absoluteUrl(string $name, array $parameters = [], ?string $locale = null): string
    {
        return Seo::absolutePath(self::url($name, $parameters, $locale));
    }

    /** @return array{name: string, parameters: array}|null */
    public static function current(?Request $request = null): ?array
    {
        $request ??= request();
        $context = $request->attributes->get('public_route');

        if (! is_array($context) || ! in_array($context['name'] ?? null, self::NAMES, true)) {
            return null;
        }

        return [
            'name' => $context['name'],
            'parameters' => Arr::only($context['parameters'], ['slug']),
        ];
    }

    /** Plain links need no redirect endpoint, session locale or JavaScript. */
    public static function switchUrl(Request $request, string $locale): ?string
    {
        $context = self::current($request);

        if ($context === null) {
            return null;
        }

        $parameters = $context['parameters'];
        $service = $request->query('service');
        $package = $request->query('package');

        if (is_string($service) && in_array($service, self::SERVICES, true)) {
            $parameters['service'] = $service;
        }

        if (is_string($package) && strlen($package) <= 255
            && preg_match('/^[a-z0-9]+(?:-[a-z0-9]+)*$/D', $package)
            && HolidayPackage::published()->where('slug', $package)->exists()) {
            $parameters['package'] = $package;
        }

        return self::url($context['name'], $parameters, $locale);
    }
}
