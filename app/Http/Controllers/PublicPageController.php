<?php

namespace App\Http\Controllers;

use App\Support\LocalizedRoute;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PublicPageController extends Controller
{
    public function __invoke(Request $request): View
    {
        $context = LocalizedRoute::current($request);
        $page = $context['name'];
        $headingKey = match ($page) {
            'impressum', 'privacy' => 'legal.'.$page,
            default => $page.'.heading',
        };

        $view = match ($page) {
            'services' => 'pages.services',
            'about' => 'pages.about',
            'contact' => 'pages.contact',
            'faq' => 'pages.faq',
            'impressum' => 'pages.legal.impressum',
            'privacy' => 'pages.legal.privacy-policy',
            default => 'pages.placeholder',
        };

        return view($view, [
            'heading' => __($headingKey),
            'title' => __('seo.'.$page.'.title'),
            'description' => __('seo.'.$page.'.description'),
            'context' => $context,
            'legal' => in_array($page, ['impressum', 'privacy'], true),
        ]);
    }
}
