<?php

namespace Tests\Feature;

use App\Models\HolidayPackage;
use Database\Seeders\HolidayPackageSeeder;
use DOMDocument;
use DOMXPath;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Vite;
use Illuminate\Support\Str;
use Livewire\Livewire;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class HomePageTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Livewire::flushState();
        Vite::useHotFile(sys_get_temp_dir().'/mercy-stage6-test-no-hot');
    }

    public static function locales(): array
    {
        return [['en', '/', ''], ['de', '/de', '/de']];
    }

    #[DataProvider('locales')]
    public function test_homepage_has_the_requested_sections_copy_and_locale_aware_ctas(string $locale, string $path, string $prefix): void
    {
        $response = $this->get($path)->assertOk()->assertViewIs('pages.home')
            ->assertHeader('Content-Language', $locale)->assertDontSee(__('common.page_in_preparation', [], $locale));
        $xpath = $this->xpath($response->getContent());
        $sections = [];
        foreach ($xpath->query('//*[@data-home-section]') as $section) {
            $sections[] = $section->getAttribute('data-home-section');
        }
        $this->assertSame(['hero', 'trust', 'introduction', 'services', 'featured', 'inspiration', 'reasons', 'steps', 'founder', 'faq', 'final-cta'], $sections);
        $this->assertSame(1, $xpath->query('//h1')->length);
        $this->assertSame(__('home.hero.heading', [], $locale), trim($xpath->evaluate('string(//h1)')));
        foreach (['eyebrow', 'description'] as $key) {
            $this->assertStringContainsString(__('home.hero.'.$key, [], $locale), $xpath->evaluate('string(//*[@data-home-section="hero"])'));
        }
        $hero = '//*[@data-home-section="hero"]';
        $this->assertSame(1, $xpath->query($hero.'//a[@href="'.$prefix.'/booking-enquiry"]')->length);
        $this->assertSame(1, $xpath->query($hero.'//a[@href="'.$prefix.'/holiday-packages"]')->length);
        $this->assertSame(1, $xpath->query($hero.'//picture')->length);
        $this->assertSame(1, $xpath->query($hero.'//img[@loading="eager"][@fetchpriority="high"]')->length);
        $this->assertSame(1, $xpath->query($hero.'//source[contains(@srcset,"amalfi-coast-mobile.webp")]')->length);
        $this->assertSame(6, $xpath->query('//*[@data-home-section="services"]//article')->length);
        $this->assertSame(6, $xpath->query('//*[@data-home-section="services"]//img[@loading="lazy"]')->length);
        $this->assertSame(6, $xpath->query('//*[@data-home-section="services"]//figcaption')->length);
        foreach (array_keys(__('services.items', [], $locale)) as $id) {
            $this->assertSame(1, $xpath->query('//*[@data-home-section="services"]//a[@href="'.$prefix.'/booking-enquiry?service='.$id.'"]')->length);
        }
        foreach (['introduction', 'founder'] as $section) {
            $this->assertSame(1, $xpath->query('//*[@data-home-section="'.$section.'"]//a[@href="'.$prefix.'/about"]')->length);
        }
        $this->assertSame(4, $xpath->query('//*[@data-home-section="reasons"]//li')->length);
        $this->assertSame(4, $xpath->query('//*[@data-home-section="steps"]//ol/li')->length);
        $this->assertSame(3, $xpath->query('//*[@data-home-section="faq"]//details/summary')->length);
        foreach (array_slice(__('faq.items', [], $locale), 0, 3) as $faq) {
            $this->assertStringContainsString($faq['question'], $xpath->evaluate('string(//*[@data-home-section="faq"])'));
            $this->assertStringContainsString($faq['answer'], $xpath->evaluate('string(//*[@data-home-section="faq"])'));
        }
        $this->assertSame(1, $xpath->query('//*[@data-home-section="faq"]//a[@href="'.$prefix.'/faq"]')->length);
        $this->assertSame(1, $xpath->query('//*[@data-home-section="final-cta"]//a[@href="'.$prefix.'/booking-enquiry"]')->length);
        $this->assertSame(1, $xpath->query('//footer[@data-public-footer]')->length);
        $this->assertSame(0, $xpath->query('//form')->length);
    }

    #[DataProvider('locales')]
    public function test_real_seed_stays_private_and_an_empty_homepage_offers_a_direct_contact_cta(string $locale, string $path, string $prefix): void
    {
        $this->seed(HolidayPackageSeeder::class);
        $package = HolidayPackage::sole();

        $this->get($path)->assertOk()->assertViewHas('featuredPackages', fn ($packages) => $packages->isEmpty())
            ->assertSee(__('home.featured.empty', [], $locale))->assertDontSee($package->slug)
            ->assertDontSee($package->getTranslation('title', $locale))->assertDontSee('data-featured-packages', false);
        $this->assertSame('draft', $package->fresh()->status->value);
        $this->assertTrue($package->fresh()->is_featured);
        $this->assertNull($package->fresh()->published_at);
        $xpath = $this->xpath($this->get($path)->getContent());
        $this->assertSame(1, $xpath->query('//*[@data-home-section="featured"]//a[@href="'.$prefix.'/contact"]')->length);
    }

    #[DataProvider('locales')]
    public function test_only_three_currently_published_featured_packages_are_rendered_in_stable_order(string $locale, string $path, string $prefix): void
    {
        $this->travelTo(now()->startOfSecond());
        $firstCreated = HolidayPackage::factory()->published()->featured()->create(['sort_order' => 20]);
        $firstOrdered = HolidayPackage::factory()->published()->featured()->create(['sort_order' => 0]);
        $tie = HolidayPackage::factory()->published()->featured()->create(['sort_order' => 20]);
        $secondOrdered = HolidayPackage::factory()->published()->featured()->create(['sort_order' => 10, 'published_at' => now()]);
        $hidden = [
            HolidayPackage::factory()->featured()->create(['published_at' => now()->subDay()]),
            HolidayPackage::factory()->published()->featured()->create(['published_at' => now()->addSecond()]),
            HolidayPackage::factory()->published()->featured()->create(['published_at' => null]),
            HolidayPackage::factory()->published()->create(['is_featured' => false]),
        ];
        $deleted = HolidayPackage::factory()->published()->featured()->create();
        $deleted->delete();
        $hidden[] = $deleted;
        $hidden[] = $tie;
        $expected = [$firstOrdered, $secondOrdered, $firstCreated];

        $response = $this->get($path)->assertOk()->assertViewHas('featuredPackages', fn ($packages) => $packages->modelKeys() === array_map(fn ($p) => $p->id, $expected));
        foreach ($hidden as $package) {
            $response->assertDontSee($package->slug)->assertDontSee($package->getTranslation('title', $locale));
        }
        $xpath = $this->xpath($response->getContent());
        $links = $xpath->query('//*[@data-featured-packages]//article//h3/a');
        $this->assertCount(3, $links);
        foreach ($links as $index => $link) {
            $this->assertSame($expected[$index]->getTranslation('title', $locale), trim($link->textContent));
            $this->assertSame($prefix.'/holiday-packages/'.$expected[$index]->slug, $link->getAttribute('href'));
        }
    }

    #[DataProvider('locales')]
    public function test_inspiration_uses_actual_local_photos_and_founder_falls_back_to_text(string $locale, string $path, string $prefix): void
    {
        config(['public-assets.founder_portrait' => null]);
        $xpath = $this->xpath($this->get($path)->assertOk()->getContent());
        $inspiration = '//*[@data-home-section="inspiration"]';
        $this->assertSame(5, $xpath->query($inspiration.'//figure')->length);
        foreach (__('home.inspiration.destinations', [], $locale) as $name) {
            $this->assertStringContainsString($name, $xpath->evaluate('string('.$inspiration.')'));
        }
        $this->assertStringContainsString(__('home.inspiration.notice', [], $locale), $xpath->evaluate('string('.$inspiration.')'));
        $this->assertSame(0, $xpath->query($inspiration.'//a')->length);
        foreach (['paris', 'berlin'] as $destination) {
            $this->assertSame(1, $xpath->query($inspiration.'//img[contains(@src,"/images/destinations/'.$destination.'.webp") and @alt="'.__('images.'.$destination, [], $locale).'"]')->length);
        }
        foreach ($xpath->query($inspiration.'//img') as $image) {
            $this->assertSame('lazy', $image->getAttribute('loading'));
            $this->assertNotSame('', $image->getAttribute('alt'));
            $this->assertFileExists(public_path(ltrim(parse_url($image->getAttribute('src'), PHP_URL_PATH), '/')));
        }
        $founder = '//*[@data-home-section="founder"]';
        $this->assertSame(0, $xpath->query($founder.'//img')->length);
        $this->assertSame(1, $xpath->query($founder.'//*[@data-founder-text]')->length);
        $this->assertStringContainsString(config('mercy-travel.founder'), $xpath->evaluate('string('.$founder.')'));
        $this->assertStringContainsString(__('home.founder.role', [], $locale), $xpath->evaluate('string('.$founder.')'));
        $this->assertSame(1, $xpath->query($founder.'//a[@href="'.$prefix.'/about"]')->length);
    }

    public function test_configured_real_portrait_path_is_validated_and_uses_actual_dimensions(): void
    {
        // A raster fixture exercises rendering only, outside the real public directory.
        $originalPublic = public_path();
        $temporaryPublic = sys_get_temp_dir().'/mercy-home-'.Str::uuid();
        File::makeDirectory($temporaryPublic.'/images/about', 0755, true);
        $image = UploadedFile::fake()->image('raster-fixture.png', 600, 800);
        File::copy($image->getRealPath(), $temporaryPublic.'/images/about/fixture.png');
        $this->app->usePublicPath($temporaryPublic);
        $this->withoutVite();

        try {
            config(['public-assets.founder_portrait' => 'images/about/fixture.png']);
            $xpath = $this->xpath($this->get('/')->assertOk()->getContent());
            $this->assertSame(1, $xpath->query('//*[@data-home-section="founder"]//img[@width="600"][@height="800"]')->length);
            $this->assertSame(0, $xpath->query('//*[@data-founder-text]')->length);

            foreach (['https://untrusted.example/portrait.webp', '../private.webp', 'images/about/missing.webp', 'images/about/portrait.svg'] as $path) {
                config(['public-assets.founder_portrait' => $path]);
                $this->get('/')->assertOk()->assertSee('data-founder-text', false)->assertDontSee('untrusted.example');
            }
        } finally {
            $this->app->usePublicPath($originalPublic);
            File::deleteDirectory($temporaryPublic);
        }
    }

    public function test_featured_text_is_escaped_and_the_rest_of_the_site_stays_in_its_current_stage(): void
    {
        HolidayPackage::factory()->published()->featured()->create([
            'title' => ['en' => '<script>unsafe-en</script>', 'de' => '<script>unsafe-de</script>'],
            'short_description' => ['en' => '<b>summary-en</b>', 'de' => '<b>summary-de</b>'],
        ]);
        foreach (['en' => '/', 'de' => '/de'] as $locale => $path) {
            $this->get($path)->assertOk()->assertSee('&lt;script&gt;unsafe-'.$locale.'&lt;/script&gt;', false)
                ->assertSee('&lt;b&gt;summary-'.$locale.'&lt;/b&gt;', false)->assertDontSee('<script>unsafe-'.$locale.'</script>', false)
                ->assertDontSee('<b>summary-'.$locale.'</b>', false);
        }
        $this->get('/services')->assertOk()->assertViewIs('pages.services');
        $this->get('/de/about')->assertOk()->assertViewIs('pages.about');
        $this->get('/admin/login')->assertOk()->assertDontSee('data-home-section', false);
    }

    private function xpath(string $html): DOMXPath
    {
        $document = new DOMDocument;
        $document->loadHTML('<?xml encoding="UTF-8">'.$html, LIBXML_NOERROR | LIBXML_NOWARNING);

        return new DOMXPath($document);
    }
}
