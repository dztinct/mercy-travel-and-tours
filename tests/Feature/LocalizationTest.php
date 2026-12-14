<?php

namespace Tests\Feature;

use App\Enums\HolidayPackageStatus;
use App\Models\HolidayPackage;
use App\Support\LocalizedRoute;
use DOMDocument;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Blade;
use Illuminate\Testing\TestResponse;
use InvalidArgumentException;
use Livewire\Livewire;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class LocalizationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Livewire::flushState();
    }

    public static function publicPages(): array
    {
        $pages = [
            'home' => ['/', 'home.hero.heading', 'home'],
            'services' => ['/services', 'services.heading', 'services'],
            'packages.index' => ['/holiday-packages', 'packages.heading', 'packages'],
            'about' => ['/about', 'about.heading', 'about'],
            'contact' => ['/contact', 'contact.heading', 'contact'],
            'enquiry' => ['/booking-enquiry', 'enquiry.heading', 'enquiry'],
            'faq' => ['/faq', 'faq.heading', 'faq'],
            'impressum' => ['/impressum', 'legal.impressum', 'impressum'],
            'privacy' => ['/privacy-policy', 'legal.privacy', 'privacy'],
        ];
        $cases = [];

        foreach (['en', 'de'] as $locale) {
            foreach ($pages as $name => [$path, $heading, $seo]) {
                $cases[$locale.'.'.$name] = [$locale, $name, $path, $heading, $seo];
            }
        }

        return $cases;
    }

    #[DataProvider('publicPages')]
    public function test_public_pages_have_explicit_locale_routes_and_metadata(
        string $locale, string $name, string $path, string $heading, string $seo,
    ): void {
        config(['app.url' => 'https://configured.example']);
        $url = $locale === 'de' ? '/de'.rtrim($path, '/') : $path;
        $response = $this->withSession(['locale' => $locale === 'de' ? 'en' : 'de'])
            ->get($url.'?locale=fr&utm_source=discard');

        $response->assertOk()->assertHeader('Content-Language', $locale)
            ->assertSee('<html lang="'.$locale.'"', false)
            ->assertSee('<title>'.e(__('seo.'.$seo.'.title', [], $locale)).'</title>', false)
            ->assertSee('name="description" content="'.e(__('seo.'.$seo.'.description', [], $locale)).'"', false)
            ->assertSee('rel="canonical" href="https://configured.example'.$url.'"', false)
            ->assertSee('hreflang="en" href="https://configured.example'.$path.'"', false)
            ->assertSee('hreflang="de" href="https://configured.example/de'.rtrim($path, '/').'"', false)
            ->assertSee('hreflang="x-default" href="https://configured.example'.$path.'"', false)
            ->assertSee('name="robots" content="noindex, nofollow"', false)
            ->assertSee('href="'.$path.'"', false)
            ->assertSee('href="/de'.rtrim($path, '/').'"', false)
            ->assertDontSee('utm_source')->assertDontSee('locale=fr');

        $this->assertSame($url, LocalizedRoute::url($name, [], $locale));
        $this->assertHeading($response, __($heading, [], $locale));
        $this->assertSame($locale.'.'.$name, request()->route()->getName());
    }

    public function test_url_wins_over_session_query_and_browser_preferences_on_each_request(): void
    {
        $this->withSession(['locale' => 'en'])->get('/de/contact?locale=en')
            ->assertSee('<html lang="de"', false)->assertSee('Sprechen wir über Ihre nächste Reise.');
        $this->withSession(['locale' => 'de'])->withHeader('Accept-Language', 'de-DE,de;q=0.9')
            ->get('/contact?locale=de')->assertSee('<html lang="en"', false)
            ->assertSee("Let's talk about your next journey.");
        $this->get('/de')->assertSee('<html lang="de"', false);
        $this->get('/')->assertSee('<html lang="en"', false);
        $this->assertSame('de', session('locale'));
    }

    public function test_only_en_and_de_public_urls_exist_and_admin_is_separate(): void
    {
        foreach (['/en', '/en/about', '/fr', '/fr/contact', '/de/de', '/de/admin', '/de/admin/login', '/de/register'] as $url) {
            $this->get($url)->assertNotFound();
        }

        $this->get('/admin/login')->assertOk()->assertDontSee('data-language-switcher', false)
            ->assertDontSee('hreflang=', false);
        $this->assertNull(LocalizedRoute::current());
        $this->assertNull(LocalizedRoute::switchUrl(request(), 'de'));
        $this->assertSame('', trim(Blade::render('<x-layout.language-switcher />')));
        $this->get('/admin')->assertRedirect('/admin/login');
    }

    public function test_helper_supports_route_parameters_and_optional_target_locale(): void
    {
        app()->setLocale('de');

        $this->assertSame('/de/about', LocalizedRoute::url('about'));
        $this->assertSame('/about', LocalizedRoute::url('about', locale: 'en'));
        $this->assertSame('/de/holiday-packages/school-trip', LocalizedRoute::url('packages.show', ['slug' => 'school-trip']));
        $this->assertSame('/booking-enquiry?service=flight-bookings', LocalizedRoute::url('enquiry', ['service' => 'flight-bookings'], 'en'));
    }

    public static function invalidRouteRequests(): array
    {
        return [
            ['about', 'fr'], ['about', 'EN'], ['about', ''], ['filament.admin.pages.dashboard', 'en'],
            ['en.home', 'en'], ['https://untrusted.example', 'de'], ['//untrusted.example', 'en'],
        ];
    }

    #[DataProvider('invalidRouteRequests')]
    public function test_helper_rejects_unknown_locales_and_nonpublic_routes(string $name, string $locale): void
    {
        $this->expectException(InvalidArgumentException::class);
        LocalizedRoute::url($name, locale: $locale);
    }

    public function test_switching_preserves_page_slug_and_valid_enquiry_context_without_javascript(): void
    {
        $package = HolidayPackage::factory()->published()->create([
            'title' => ['en' => 'School & Culture', 'de' => 'Schule & Kultur'],
        ]);
        $path = '/holiday-packages/'.$package->slug;
        $query = '?service=holiday-packages&package='.$package->slug;

        $response = $this->get($path.$query.'&name=private-person&redirect=https://untrusted.example');
        $response->assertOk()
            ->assertSee('href="'.e('/de'.$path.$query).'"', false)
            ->assertDontSee('javascript:', false)->assertDontSee('private-person')->assertDontSee('untrusted.example');
        $this->assertHeading($response, 'School & Culture');
        $switch = LocalizedRoute::switchUrl(request(), 'de');
        $this->assertSame('/de'.$path.$query, $switch);

        $german = $this->get($switch)->assertOk()
            ->assertSee('href="'.e($path.$query).'"', false);
        $this->assertHeading($german, 'Schule & Kultur');
        $this->assertSame($path.$query, LocalizedRoute::switchUrl(request(), 'en'));

        $this->get('/de/booking-enquiry'.$query)->assertOk()
            ->assertSee('href="'.e('/booking-enquiry'.$query).'"', false);
        $this->get('/services?service=general')->assertOk()->assertSee('href="/de/services?service=general"', false);
    }

    public function test_switching_drops_untrusted_queries_arrays_unknown_services_and_unpublished_packages(): void
    {
        $draft = HolidayPackage::factory()->create();
        $queries = [
            'service=not-a-service&package='.$draft->slug,
            'service[]=flight-bookings&package[]=bad',
            'service=https://untrusted.example&package=//untrusted.example',
            'service=visa-assistance&package=missing-package',
        ];

        foreach ($queries as $query) {
            $response = $this->get('/booking-enquiry?'.$query.'&return_url=https://untrusted.example&email=private-person');
            $expected = str_starts_with($query, 'service=visa-assistance') ? '?service=visa-assistance' : '';
            $response->assertOk()->assertDontSee('untrusted.example')->assertDontSee('private-person')
                ->assertDontSee($draft->slug);
            $this->assertSame('/de/booking-enquiry'.$expected, LocalizedRoute::switchUrl(request(), 'de'));
        }
    }

    public function test_canonical_and_alternates_use_configuration_and_drop_query_strings(): void
    {
        config(['app.url' => 'https://configured.example']);

        $this->get('https://untrusted.example/de/booking-enquiry?service=flight-bookings&redirect=//other.example')
            ->assertOk()
            ->assertSee('rel="canonical" href="https://configured.example/de/booking-enquiry"', false)
            ->assertSee('hreflang="en" href="https://configured.example/booking-enquiry"', false)
            ->assertSee('hreflang="x-default" href="https://configured.example/booking-enquiry"', false)
            ->assertSee('href="/booking-enquiry?service=flight-bookings"', false)
            ->assertDontSee('other.example');
        $this->assertSame('/booking-enquiry?service=flight-bookings', LocalizedRoute::switchUrl(request(), 'en'));
    }

    public function test_public_package_routes_and_switches_exclude_all_unpublished_states(): void
    {
        $draft = HolidayPackage::factory()->create(['title' => ['en' => 'Private draft', 'de' => 'Privater Entwurf']]);
        $future = HolidayPackage::factory()->published()->create(['published_at' => now()->addDay()]);
        $undated = HolidayPackage::factory()->published()->create(['published_at' => null]);
        $trashed = HolidayPackage::factory()->published()->create();
        $trashed->delete();

        foreach ([$draft, $future, $undated, $trashed] as $package) {
            foreach (['en' => '', 'de' => '/de'] as $locale => $prefix) {
                $this->get($prefix.'/holiday-packages/'.$package->slug)->assertNotFound()
                    ->assertSee('<html lang="'.$locale.'"', false)
                    ->assertDontSee($package->getTranslation('title', $locale), escape: true)
                    ->assertDontSee('rel="canonical"', false);
                $this->get($prefix.'/booking-enquiry?package='.$package->slug)->assertOk();
                $this->assertSame(($locale === 'en' ? '/de' : '').'/booking-enquiry', LocalizedRoute::switchUrl(request(), $locale === 'en' ? 'de' : 'en'));
            }
        }
    }

    public function test_package_metadata_and_plain_text_are_localized_and_escaped(): void
    {
        config(['app.url' => 'https://configured.example']);
        $package = HolidayPackage::factory()->published()->create([
            'title' => ['en' => '<script>English</script>', 'de' => '<script>Deutsch</script>'],
            'seo_title' => ['en' => 'English SEO', 'de' => 'Deutsche SEO'],
            'seo_description' => ['en' => 'English description', 'de' => 'Deutsche Beschreibung'],
        ]);

        foreach (['en' => '', 'de' => '/de'] as $locale => $prefix) {
            $response = $this->get($prefix.'/holiday-packages/'.$package->slug)->assertOk()
                ->assertSee('<title>'.$package->getTranslation('seo_title', $locale).'</title>', false)
                ->assertSee('content="'.$package->getTranslation('seo_description', $locale).'"', false)
                ->assertSee('rel="canonical" href="https://configured.example'.$prefix.'/holiday-packages/'.$package->slug.'"', false)
                ->assertDontSee('<script>', false);
            $this->assertHeading($response, $package->getTranslation('title', $locale));
        }

        $this->assertSame(HolidayPackageStatus::Published, $package->fresh()->status);
    }

    private function assertHeading(TestResponse $response, string $expected): void
    {
        $document = new DOMDocument;
        $document->loadHTML('<?xml encoding="UTF-8">'.$response->getContent(), LIBXML_NOERROR | LIBXML_NOWARNING);
        $headings = $document->getElementsByTagName('h1');
        $this->assertCount(1, $headings);
        $this->assertSame($expected, trim($headings->item(0)->textContent));
    }
}
