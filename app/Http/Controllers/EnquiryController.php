<?php

namespace App\Http\Controllers;

use App\Enums\HolidayPackageCategory;
use App\Models\HolidayPackage;
use App\Support\ContactLinks;
use App\Support\LocalizedRoute;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class EnquiryController extends Controller
{
    public function __invoke(Request $request): Response
    {
        $locale = app()->getLocale();
        $services = array_map(fn ($id) => [
            'id' => $id,
            'label' => $id === 'general' ? __('enquiry.options.general') : __('services.items.'.$id.'.title'),
        ], LocalizedRoute::SERVICES);
        $packages = HolidayPackage::published()->ordered()->get(['id', 'slug', 'category', 'title'])
            ->map(fn (HolidayPackage $package) => [
                'slug' => $package->slug,
                'title' => $package->getTranslation('title', $locale, false),
                'educational' => $package->category === HolidayPackageCategory::EducationalTravel,
            ])->values()->all();

        // Ignore every query parameter except these two public, allowlisted identifiers.
        $service = $request->query('service');
        $service = is_string($service) && in_array($service, LocalizedRoute::SERVICES, true) ? $service : '';
        $slug = $request->query('package');
        $slug = is_string($slug) && in_array($slug, array_column($packages, 'slug'), true) ? $slug : '';
        if ($slug !== '') {
            $service = 'holiday-packages';
        }
        $email = config('mercy-travel.email');

        return response()->view('pages.booking-enquiry', [
            'title' => __('seo.enquiry.title'),
            'description' => __('seo.enquiry.description'),
            'context' => LocalizedRoute::current($request),
            'formConfiguration' => [
                'company' => config('mercy-travel.name'),
                'services' => $services,
                'packages' => $packages,
                'initialService' => $service,
                'initialPackage' => $slug,
                'email' => is_string($email) && filter_var($email, FILTER_VALIDATE_EMAIL) ? $email : null,
                'telephone' => ContactLinks::telephone(config('mercy-travel.phones.primary.e164')),
                'whatsapp' => ContactLinks::whatsapp(),
                'limits' => [
                    'name' => 100, 'destination' => 150, 'period' => 120, 'message' => 1500,
                    'school' => 150, 'representative' => 100, 'school_period' => 120, 'school_requirements' => 1500,
                ],
                'maxPeople' => 10000,
                'labels' => __('enquiry.fields'),
                'validation' => __('enquiry.validation'),
                'messageTemplate' => __('enquiry.message_template'),
                'subjectTemplate' => __('enquiry.email_subject'),
                'copied' => __('enquiry.copied'),
                'copyFailed' => __('enquiry.copy_failed'),
                'linkFailed' => __('enquiry.link_failed'),
            ],
        ])->header('Cache-Control', 'no-store, private')->header('Referrer-Policy', 'no-referrer');
    }
}
