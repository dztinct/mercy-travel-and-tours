<?php

namespace App\Support;

use Illuminate\Http\Request;
use InvalidArgumentException;

class Seo
{
    public const array SITEMAP_PAGES = ['home', 'services', 'packages.index', 'about', 'contact', 'enquiry', 'faq'];

    /** Absolute public URLs must use deployment configuration, never request Host or query input. */
    public static function absolutePath(string $path): string
    {
        $origin = rtrim(config('app.url'), '/');
        $parts = parse_url($origin);
        if (! filter_var($origin, FILTER_VALIDATE_URL) || ! in_array($parts['scheme'] ?? '', ['https', 'http'], true)
            || isset($parts['user']) || isset($parts['pass']) || isset($parts['query']) || isset($parts['fragment'])
            || ! str_starts_with($path, '/') || str_starts_with($path, '//')) {
            throw new InvalidArgumentException('Configure APP_URL as an HTTP(S) base URL without credentials, query or fragment.');
        }

        return $origin.$path;
    }

    public static function indexingEnabled(): bool
    {
        $url = config('app.url');
        $host = parse_url($url, PHP_URL_HOST) ?: '';

        return config('seo.indexing_enabled') === true && config('app.env') === 'production'
            && filter_var($url, FILTER_VALIDATE_URL) && parse_url($url, PHP_URL_SCHEME) === 'https'
            && str_contains($host, '.') && $host !== 'localhost' && ! str_ends_with($host, '.localhost')
            && ! filter_var($host, FILTER_VALIDATE_IP)
            && parse_url($url, PHP_URL_USER) === null && parse_url($url, PHP_URL_PASS) === null
            && parse_url($url, PHP_URL_QUERY) === null && parse_url($url, PHP_URL_FRAGMENT) === null;
    }

    public static function robots(?Request $request = null): string
    {
        $request ??= request();
        $context = LocalizedRoute::current($request);
        $route = (string) $request->route()?->getName();
        $isPublicDocument = in_array($request->method(), ['GET', 'HEAD'], true)
            && (str_starts_with($route, 'en.') || str_starts_with($route, 'de.'));
        if (! static::indexingEnabled() || ! $isPublicDocument || $context === null
            || in_array($context['name'], ['impressum', 'privacy'], true)) {
            return 'noindex, nofollow';
        }

        // Filter and enquiry variants are useful navigation, not separate search landing pages.
        if (array_intersect(['search', 'category', 'service', 'package'], array_keys($request->query()))) {
            return 'noindex, follow';
        }

        return 'index, follow';
    }

    public static function parameters(array $context): array
    {
        $parameters = $context['parameters'];
        $page = request()->attributes->get('seo_page', 1);
        if ($context['name'] === 'packages.index' && $page > 1) {
            $parameters['page'] = $page;
        }

        return $parameters;
    }

    public static function title(string $title): string
    {
        $page = request()->attributes->get('seo_page', 1);

        return $page > 1 ? $title.' – '.__('seo.page', ['number' => $page]) : $title;
    }

    public static function sharingImage(): array
    {
        return [
            'url' => static::absolutePath('/images/social/travel-inspiration.webp'),
            'width' => 1200, 'height' => 630, 'type' => 'image/webp', 'alt' => __('seo.sharing_image_alt'),
        ];
    }

    public static function organization(): array
    {
        $data = [
            '@context' => 'https://schema.org', '@type' => 'Organization',
            '@id' => LocalizedRoute::absoluteUrl('home', [], 'en').'#organization',
            'name' => config('mercy-travel.name'), 'url' => LocalizedRoute::absoluteUrl('home', [], 'en'),
        ];
        $phone = ContactLinks::telephone(config('mercy-travel.phones.primary.e164'));
        if ($phone) {
            $data['telephone'] = substr($phone, 4);
        }
        if (filter_var(config('mercy-travel.email'), FILTER_VALIDATE_EMAIL)) {
            $data['email'] = config('mercy-travel.email');
        }
        $socials = array_column(ContactLinks::socials(), 'url');
        if ($socials) {
            $data['sameAs'] = $socials;
        }

        // No legal address, logo, ratings, offers or professional credentials have been supplied.
        return $data;
    }

    public static function breadcrumbs(array $items): array
    {
        $context = LocalizedRoute::current();
        $list = [['@type' => 'ListItem', 'position' => 1, 'name' => __('navigation.home'), 'item' => LocalizedRoute::absoluteUrl('home')]];
        foreach ($items as $index => $item) {
            $url = $index === array_key_last($items)
                ? LocalizedRoute::absoluteUrl($context['name'], static::parameters($context))
                : static::absolutePath($item['href']);
            $list[] = ['@type' => 'ListItem', 'position' => count($list) + 1, 'name' => $item['label'], 'item' => $url];
        }

        return ['@context' => 'https://schema.org', '@type' => 'BreadcrumbList', 'itemListElement' => $list];
    }

    /** Only internally built data goes here; hex escaping prevents script-element injection. */
    public static function json(array $data): string
    {
        return json_encode($data, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE);
    }
}
