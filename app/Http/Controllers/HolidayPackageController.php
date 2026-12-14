<?php

namespace App\Http\Controllers;

use App\Livewire\HolidayPackageListing;
use App\Models\HolidayPackage;
use App\Support\HolidayPackageImages;
use App\Support\LocalizedRoute;
use App\Support\Seo;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HolidayPackageController extends Controller
{
    public function index(Request $request): View
    {
        $page = $request->query('page', 1);
        $page = filter_var($page, FILTER_VALIDATE_INT) !== false ? max(1, min((int) $page, 10000)) : 1;
        if ($request->query->has('search') || $request->query->has('category')) {
            $page = 1;
        } elseif ($page > 1) {
            $page = min($page, max(1, (int) ceil(HolidayPackage::published()->count() / HolidayPackageListing::PER_PAGE)));
        }
        $request->attributes->set('seo_page', $page);

        return view('pages.packages.index', [
            'title' => __('seo.packages.title'),
            'description' => __('seo.packages.description'),
            'context' => LocalizedRoute::current($request),
        ]);
    }

    public function show(Request $request, string $slug): View
    {
        // This is the public access boundary, independently of links or card visibility.
        $package = HolidayPackage::published()->where('slug', $slug)->firstOrFail();
        $locale = app()->getLocale();
        $text = [];
        foreach (HolidayPackage::TRANSLATED_SCALARS as $field) {
            $value = $package->getTranslation($field, $locale, false);
            $text[$field] = is_string($value) ? trim($value) : '';
        }
        $lists = [];
        foreach (HolidayPackage::TRANSLATED_LISTS as $field) {
            $value = $package->getTranslation($field, $locale, false);
            $lists[$field] = is_array($value)
                ? array_values(array_filter($value, fn ($item) => is_string($item) && trim($item) !== '')) : [];
        }
        $gallery = [];
        foreach (array_slice($package->gallery_images ?? [], 0, 10) as $entry) {
            if (! is_array($entry)) {
                continue;
            }
            $image = HolidayPackageImages::publicImage($entry['path'] ?? null, $entry['alt'][$locale] ?? null);
            if ($image) {
                $gallery[] = $image;
            }
        }

        $cover = HolidayPackageImages::publicImage($package->cover_image, $text['cover_image_alt']);
        $sharingImage = $cover ? [
            // The public disk is local; use the configured website origin rather than its request host.
            'url' => Seo::absolutePath('/storage/'.$package->cover_image), 'alt' => $cover['alt'],
            'width' => $cover['width'], 'height' => $cover['height'],
            'type' => match (strtolower(pathinfo($package->cover_image, PATHINFO_EXTENSION))) {
                'png' => 'image/png', 'webp' => 'image/webp', default => 'image/jpeg',
            },
        ] : Seo::sharingImage();

        return view('pages.packages.show', [
            'package' => $package, 'text' => $text, 'lists' => $lists, 'gallery' => $gallery, 'sharingImage' => $sharingImage,
            'isExcursion' => $package->slug === 'secondary-school-summer-excursion',
            'relatedPackages' => HolidayPackage::published()->category($package->category)
                ->whereKeyNot($package->getKey())->ordered()->limit(3)->get(),
            'title' => $text['seo_title'] ?: $text['title'].' – '.config('mercy-travel.name'),
            'description' => $text['seo_description'] ?: $text['short_description'],
            'context' => LocalizedRoute::current($request),
        ]);
    }
}
