<?php

namespace Tests\Feature;

use App\Enums\HolidayPackageCategory;
use App\Models\HolidayPackage;
use App\Support\LocalizedRoute;
use Database\Seeders\HolidayPackageSeeder;
use DOMDocument;
use DOMXPath;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Blade;
use Livewire\Livewire;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class EnquiryPageTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Livewire::flushState();
        $this->withoutVite();
        config(['mercy-travel.whatsapp.number' => null]);
    }

    public static function locales(): array
    {
        return [['en', '/booking-enquiry', ''], ['de', '/de/booking-enquiry', '/de']];
    }

    #[DataProvider('locales')]
    public function test_localized_page_has_accessible_fields_notices_review_and_direct_contact(string $locale, string $path, string $prefix): void
    {
        $response = $this->get($path)->assertOk()->assertViewIs('pages.booking-enquiry')->assertHeader('Content-Language', $locale)
            ->assertSee(__('enquiry.intro', ['company' => config('mercy-travel.name')], $locale))
            ->assertHeader('Referrer-Policy', 'no-referrer')->assertSee(__('enquiry.privacy_notice', [], $locale))
            ->assertSee(__('enquiry.confirmation_notice', ['company' => config('mercy-travel.name')], $locale))
            ->assertSee(__('enquiry.handoff.email', [], $locale))->assertSee(__('enquiry.no_javascript', [], $locale))
            ->assertDontSee('https://wa.me/');
        $this->assertStringContainsString('no-store', $response->headers->get('Cache-Control'));
        $xpath = $this->xpath($response->getContent());
        $this->assertSame(1, $xpath->query('//h1')->length);
        $this->assertSame(__('enquiry.heading', [], $locale), trim($xpath->evaluate('string(//h1)')));
        foreach (array_keys(__('enquiry.fields', [], $locale)) as $field) {
            $this->assertSame(1, $xpath->query('//*[@id="travel-enquiry-'.$field.'"]')->length);
            $this->assertSame(1, $xpath->query('//label[@for="travel-enquiry-'.$field.'"]')->length);
            $this->assertSame(1, $xpath->query('//*[@id="travel-enquiry-'.$field.'-error"]')->length);
        }
        $this->assertSame(0, $xpath->query('//form//*[@name]|//input[@type="file"]')->length, 'Personal fields must not be native successful controls.');
        $this->assertSame(1, $xpath->query('//form[@autocomplete="off"]')->length);
        $this->assertSame(1, $xpath->query('//textarea[@id="travel-enquiry-preview" and @readonly]')->length);
        $this->assertSame(1, $xpath->query('//*[@data-enquiry-client]')->length);
        $this->assertSame(1, $xpath->query('//main//a[@href="tel:'.config('mercy-travel.phones.primary.e164').'"]')->length);
        $this->assertSame(1, $xpath->query('//main//a[@href="mailto:'.rawurlencode(config('mercy-travel.email')).'"]')->length);
        $this->assertSame(1, $xpath->query('//main//a[@href="'.$prefix.'/privacy-policy"]')->length);
        $this->assertSame(0, $xpath->query('//form//input[@type="email" or @type="date" or @type="password"]')->length);
    }

    #[DataProvider('locales')]
    public function test_catalogue_contains_only_ordered_published_packages_and_localized_titles(string $locale, string $path, string $prefix): void
    {
        $later = HolidayPackage::factory()->published()->create(['sort_order' => 5]);
        $school = HolidayPackage::factory()->published()->create(['category' => HolidayPackageCategory::EducationalTravel, 'title' => ['en' => 'School discovery', 'de' => 'Schulentdeckung']]);
        $hidden = [
            HolidayPackage::factory()->create(),
            HolidayPackage::factory()->published()->create(['published_at' => null]),
            HolidayPackage::factory()->published()->create(['published_at' => now()->addDay()]),
            HolidayPackage::factory()->published()->create(),
        ];
        $hidden[3]->delete();
        $response = $this->get($path)->assertOk();
        $configuration = $response->viewData('formConfiguration');
        $this->assertSame([$school->slug, $later->slug], array_column($configuration['packages'], 'slug'));
        $this->assertTrue($configuration['packages'][0]['educational']);
        $this->assertSame($school->getTranslation('title', $locale), $configuration['packages'][0]['title']);
        foreach ($hidden as $package) {
            $response->assertDontSee($package->slug);
        }
    }

    public function test_all_stable_service_identifiers_can_be_safely_preselected(): void
    {
        foreach (LocalizedRoute::SERVICES as $service) {
            foreach (['/booking-enquiry', '/de/booking-enquiry'] as $path) {
                Livewire::flushState();
                $response = $this->get($path.'?service='.$service)->assertOk();
                $this->assertSame($service, $response->viewData('formConfiguration')['initialService']);
                $this->assertSame('', $response->viewData('formConfiguration')['initialPackage']);
            }
        }
    }

    #[DataProvider('locales')]
    public function test_a_valid_package_selects_the_holiday_service_and_preserves_safe_language_context(string $locale, string $path, string $prefix): void
    {
        $package = HolidayPackage::factory()->published()->create(['category' => HolidayPackageCategory::EducationalTravel]);
        $response = $this->get($path.'?service=visa-assistance&package='.$package->slug)->assertOk();
        $configuration = $response->viewData('formConfiguration');
        $this->assertSame('holiday-packages', $configuration['initialService']);
        $this->assertSame($package->slug, $configuration['initialPackage']);
        $this->assertSame(1, $this->xpath($response->getContent())->query('//select[@id="travel-enquiry-package"]/option[@selected and @value="'.$package->slug.'"]')->length);
        $response->assertSee('package='.$package->slug);
    }

    public function test_unknown_malformed_and_private_query_parameters_are_not_prefilled_or_reflected(): void
    {
        foreach ([
            '?service=unknown&package=unknown',
            '?service[]=flight-bookings&package[]=private',
            '?service=%22%3E%3Cscript%3Ebad%3C/script%3E&package=../private',
            '?name=private-person&school=private-school&message=private-message&redirect=https://untrusted.example',
        ] as $query) {
            $response = $this->get('/booking-enquiry'.$query)->assertOk()
                ->assertDontSee('private-person')->assertDontSee('private-school')->assertDontSee('private-message')->assertDontSee('untrusted.example');
            $configuration = $response->viewData('formConfiguration');
            $this->assertSame('', $configuration['initialService']);
            $this->assertSame('', $configuration['initialPackage']);
            $this->assertArrayNotHasKey('name', $configuration);
        }
    }

    public function test_the_real_seed_content_stays_draft_and_is_not_selectable(): void
    {
        $this->seed(HolidayPackageSeeder::class);
        foreach (['/booking-enquiry', '/de/booking-enquiry'] as $path) {
            $response = $this->get($path.'?package=secondary-school-summer-excursion')->assertOk()->assertDontSee('secondary-school-summer-excursion');
            $this->assertSame([], $response->viewData('formConfiguration')['packages']);
            $this->assertSame('', $response->viewData('formConfiguration')['initialPackage']);
        }
    }

    public function test_titles_and_company_values_are_safe_in_options_and_embedded_alpine_configuration(): void
    {
        $unsafe = '</script><img src=x onerror=alert(1)>';
        HolidayPackage::factory()->published()->create(['title' => ['en' => $unsafe, 'de' => $unsafe], 'slug' => 'safe-fixture']);
        config(['mercy-travel.name' => $unsafe]);
        $this->get('/booking-enquiry')->assertOk()->assertSee(e($unsafe), false)->assertDontSee($unsafe, false);
    }

    public function test_configured_contact_channels_and_field_bounds_are_passed_without_private_package_data(): void
    {
        config(['mercy-travel.whatsapp.number' => '+491234567890']);
        $response = $this->get('/booking-enquiry')->assertOk()->assertSee('https://wa.me/491234567890');
        $configuration = $response->viewData('formConfiguration');
        $this->assertSame(config('mercy-travel.email'), $configuration['email']);
        $this->assertSame(10000, $configuration['maxPeople']);
        $this->assertSame(100, $configuration['limits']['name']);
        $this->assertSame(1500, $configuration['limits']['school_requirements']);
        $this->assertSame(1500, $configuration['limits']['message']);
        $this->assertSame('tel:'.config('mercy-travel.phones.primary.e164'), $configuration['telephone']);
        $this->assertSame(array_keys(__('enquiry.fields')), array_keys($configuration['labels']));
        config(['mercy-travel.email' => 'not-an-email', 'mercy-travel.whatsapp.number' => 'javascript:alert(1)']);
        $response = $this->get('/booking-enquiry')->assertOk();
        $this->assertNull($response->viewData('formConfiguration')['email']);
        $this->assertNull($response->viewData('formConfiguration')['whatsapp']);
    }

    public function test_enquiry_has_no_submission_endpoint_and_does_not_change_package_or_user_data(): void
    {
        $this->post('/booking-enquiry', ['name' => 'Isolated test person', 'message' => 'Test only'])->assertStatus(405);
        $this->post('/de/booking-enquiry', ['name' => 'Isolated test person'])->assertStatus(405);
        $this->assertDatabaseCount('holiday_packages', 0);
        $this->assertDatabaseCount('users', 0);
    }

    public function test_form_component_accepts_a_distinct_id_prefix_and_has_no_transport_or_storage_directives(): void
    {
        $configuration = $this->get('/booking-enquiry')->assertOk()->viewData('formConfiguration');
        $html = Blade::render('<x-forms.enquiry :configuration="$configuration" id="second-enquiry" />', compact('configuration'));
        $this->assertStringContainsString('id="second-enquiry-name"', $html);
        $this->assertStringNotContainsString('id="travel-enquiry-name"', $html);
        foreach (['wire:model', '$persist', 'localStorage', 'sessionStorage', 'x-html'] as $prohibited) {
            $this->assertStringNotContainsString($prohibited, $html);
        }
        $this->assertSame(0, $this->xpath($html)->query('//input[@name]|//select[@name]|//textarea[@name]')->length);
    }

    private function xpath(string $html): DOMXPath
    {
        $document = new DOMDocument;
        $document->loadHTML('<?xml encoding="UTF-8">'.$html, LIBXML_NOERROR | LIBXML_NOWARNING);

        return new DOMXPath($document);
    }
}
