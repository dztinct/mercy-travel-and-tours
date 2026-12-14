<?php

namespace App\Http\Controllers;

use App\Models\HolidayPackage;
use App\Support\LocalizedRoute;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(Request $request): View
    {
        return view('pages.home', [
            'title' => __('seo.home.title'),
            'description' => __('seo.home.description'),
            'context' => LocalizedRoute::current($request),
            'featuredPackages' => HolidayPackage::featured()->ordered()->limit(3)->get(),
            'founderPortrait' => $this->founderPortrait(),
        ]);
    }

    private function founderPortrait(): ?array
    {
        $path = config('public-assets.founder_portrait');

        if (! is_string($path) || ! preg_match('~\Aimages/about/[a-zA-Z0-9_-]+\.(webp|jpg|jpeg|png)\z~', $path)
            || ! is_file(public_path($path))) {
            return null;
        }

        $dimensions = @getimagesize(public_path($path));

        if ($dimensions === false || ! in_array($dimensions['mime'], ['image/webp', 'image/jpeg', 'image/png'], true)) {
            return null;
        }

        return ['src' => $path, 'width' => $dimensions[0], 'height' => $dimensions[1]];
    }
}
