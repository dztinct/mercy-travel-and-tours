<?php

namespace Tests\Feature;

use App\Enums\HolidayPackageStatus;
use App\Models\HolidayPackage;
use App\Support\LocalizedRoute;
use App\Support\Seo;
use DOMDocument;
use DOMXPath;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class SeoTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Livewire::flushState();
        $this->withoutVite();
        config(['app.url' => 'https://travel.example', 'app.env' => 'production', 'seo.indexing_enabled' => true]);
    }

    public static function locales(): array
    {
        return [['en', ''], ['de', '/de']];
    }

    #[DataProvider('locales')]
    public function test_every_static_page_has_unique_localized_metadata_and_safe_social_urls(string $locale, string $prefix): void
    {
        $titles = $descriptions = [];
        foreach (array_diff(LocalizedRoute::NAMES, ['packages.show']) as $name) {
            $path = LocalizedRoute::url($name, [], $locale);
            $response = $this->get('https://untrusted.example'.$path.'?utm_source=discard')->assertOk();
            $xpath = $this->xpath($response->getContent());
            $title = $xpath->evaluate('string(//title)');
            $description = $xpath->evaluate('string(//meta[@name="description"]/@content)');
            $this->assertNotEmpty($title);
            $this->assertNotEmpty($description);
            $this->assertNotContains($title, $titles);
            $this->assertNotContains($description, $descriptions);
            $titles[] = $title;
            $descriptions[] = $description;
            $this->assertSame($locale, $xpath->evaluate('string(/html/@lang)'));
            $canonical = 'https://travel.example'.$path;
            $this->assertSame($canonical, $xpath->evaluate('string(//link[@rel="canonical"]/@href)'));
            $this->assertSame($canonical, $xpath->evaluate('string(//meta[@property="og:url"]/@content)'));
            $this->assertSame($title, $xpath->evaluate('string(//meta[@property="og:title"]/@content)'));
            $this->assertSame($description, $xpath->evaluate('string(//meta[@property="og:description"]/@content)'));
            $this->assertSame($locale === 'en' ? 'en_GB' : 'de_DE', $xpath->evaluate('string(//meta[@property="og:locale"]/@content)'));
            foreach (['en', 'de', 'x-default'] as $alternate) {
                $this->assertSame(LocalizedRoute::absoluteUrl($name, [], $alternate === 'x-default' ? 'en' : $alternate),
                    $xpath->evaluate('string(//link[@hreflang="'.$alternate.'"]/@href)'));
            }
            $this->assertSame('https://travel.example/images/social/travel-inspiration.webp', $xpath->evaluate('string(//meta[@property="og:image"]/@content)'));
            $this->assertSame(__('seo.sharing_image_alt', [], $locale), $xpath->evaluate('string(//meta[@property="og:image:alt"]/@content)'));
            $this->assertSame('summary_large_image', $xpath->evaluate('string(//meta[@name="twitter:card"]/@content)'));
            $this->assertSame('1200', $xpath->evaluate('string(//meta[@property="og:image:width"]/@content)'));
            $robots = in_array($name, ['impressum', 'privacy']) ? 'noindex, nofollow' : 'index, follow';
            $this->assertSame($robots, $xpath->evaluate('string(//meta[@name="robots"]/@content)'));
            if (str_contains($robots, 'noindex')) {
                $response->assertHeader('X-Robots-Tag', $robots);
            }
        }
    }

    public function test_sitemap_has_reciprocal_language_urls_and_only_currently_published_packages(): void
    {
        $this->freezeTime();
        $published = HolidayPackage::factory()->published()->create();
        $hidden = [
            HolidayPackage::factory()->create(),
            HolidayPackage::factory()->published()->create(['published_at' => now()->addSecond()]),
            HolidayPackage::factory()->published()->create(['published_at' => null]),
            HolidayPackage::factory()->published()->create(),
        ];
        $hidden[3]->delete();
        $response = $this->get('https://untrusted.example/sitemap.xml')->assertOk()->assertHeader('Content-Type', 'application/xml; charset=UTF-8');
        $document = new DOMDocument;
        $this->assertTrue($document->loadXML($response->getContent()));
        $xpath = new DOMXPath($document);
        $xpath->registerNamespace('s', 'http://www.sitemaps.org/schemas/sitemap/0.9');
        $xpath->registerNamespace('x', 'http://www.w3.org/1999/xhtml');
        $this->assertSame(16, $xpath->query('//s:url')->length);
        foreach ($xpath->query('//s:url') as $url) {
            $this->assertStringStartsWith('https://travel.example/', $xpath->evaluate('string(s:loc)', $url));
            foreach (['en', 'de', 'x-default'] as $locale) {
                $this->assertSame(1, $xpath->query('x:link[@hreflang="'.$locale.'"]', $url)->length);
            }
        }
        foreach (['en', 'de'] as $locale) {
            $response->assertSee(LocalizedRoute::absoluteUrl('packages.show', ['slug' => $published->slug], $locale), false);
        }
        $this->assertSame(2, $xpath->query('//s:lastmod')->length);
        foreach ($hidden as $package) {
            $response->assertDontSee($package->slug);
        }
        foreach (['/admin', '/impressum', '/privacy-policy', 'untrusted.example'] as $excluded) {
            $response->assertDontSee($excluded);
        }
        $published->delete();
        $this->get('/sitemap.xml')->assertDontSee($published->slug);
        $published->restore();
        $this->get('/sitemap.xml')->assertSee($published->slug);
    }

    public function test_indexing_is_explicit_and_staging_and_legal_and_private_responses_stay_noindex(): void
    {
        foreach ([['local', 'https://travel.example', true], ['production', 'http://travel.example', true],
            ['production', 'https://localhost', true], ['production', 'https://127.0.0.1', true],
            ['production', 'https://travel.example', false]] as [$environment, $url, $enabled]) {
            config(['app.env' => $environment, 'app.url' => $url, 'seo.indexing_enabled' => $enabled]);
            $this->get('/robots.txt')->assertOk()->assertSee("Disallow: /\n", false)->assertDontSee('Sitemap:');
            $this->get('/contact')->assertHeader('X-Robots-Tag', 'noindex, nofollow')
                ->assertSee('name="robots" content="noindex, nofollow"', false);
        }
        config(['app.env' => 'production', 'app.url' => 'https://travel.example', 'seo.indexing_enabled' => true]);
        $this->get('/robots.txt')->assertSee('Sitemap: https://travel.example/sitemap.xml', false)
            ->assertSee('Disallow: /admin', false)->assertSee('Disallow: /livewire', false)
            ->assertDontSee("Disallow: /\n", false);
        foreach (['/admin/login', '/admin', '/up', '/missing-page', '/impressum', '/de/privacy-policy'] as $path) {
            $this->get($path)->assertHeader('X-Robots-Tag', 'noindex, nofollow');
        }
        $this->assertFileDoesNotExist(public_path('robots.txt'));
    }

    #[DataProvider('locales')]
    public function test_unfiltered_pagination_is_self_canonical_and_filtered_variants_are_noindex(string $locale, string $prefix): void
    {
        HolidayPackage::factory()->published()->count(10)->create();
        $response = $this->get($prefix.'/holiday-packages?page=2')->assertOk();
        $xpath = $this->xpath($response->getContent());
        $this->assertSame('https://travel.example'.$prefix.'/holiday-packages?page=2', $xpath->evaluate('string(//link[@rel="canonical"]/@href)'));
        $this->assertStringEndsWith(__('seo.page', ['number' => 2], $locale), $xpath->evaluate('string(//title)'));
        $this->assertSame('https://travel.example/de/holiday-packages?page=2', $xpath->evaluate('string(//link[@hreflang="de"]/@href)'));
        foreach (['?page=2&search=travel', '?category=invalid', '?search[]=invalid'] as $query) {
            $this->get($prefix.'/holiday-packages'.$query)->assertOk()->assertHeader('X-Robots-Tag', 'noindex, follow')
                ->assertSee('rel="canonical" href="https://travel.example'.$prefix.'/holiday-packages"', false);
        }
        $this->get($prefix.'/booking-enquiry?service=flight-bookings')->assertHeader('X-Robots-Tag', 'noindex, follow');
    }

    public function test_structured_data_uses_only_supplied_contact_facts_and_visible_breadcrumbs(): void
    {
        config(['mercy-travel.social.instagram.url' => null, 'mercy-travel.social.tiktok.url' => null]);
        $xpath = $this->xpath($this->get('/')->assertOk()->getContent());
        $data = json_decode($xpath->evaluate('string(//script[@type="application/ld+json"])'), true, flags: JSON_THROW_ON_ERROR);
        $this->assertSame('Organization', $data['@type']);
        $this->assertSame(config('mercy-travel.name'), $data['name']);
        $this->assertSame(config('mercy-travel.phones.primary.e164'), $data['telephone']);
        $this->assertSame(config('mercy-travel.email'), $data['email']);
        foreach (['address', 'logo', 'review', 'aggregateRating', 'offers', 'sameAs'] as $missing) {
            $this->assertArrayNotHasKey($missing, $data);
        }
        $package = HolidayPackage::factory()->published()->create();
        $xpath = $this->xpath($this->get('/de/holiday-packages/'.$package->slug)->assertOk()->getContent());
        $data = json_decode($xpath->evaluate('string(//script[@type="application/ld+json"])'), true, flags: JSON_THROW_ON_ERROR);
        $this->assertSame('BreadcrumbList', $data['@type']);
        $this->assertSame([1, 2, 3], array_column($data['itemListElement'], 'position'));
        $this->assertSame(['https://travel.example/de', 'https://travel.example/de/holiday-packages', 'https://travel.example/de/holiday-packages/'.$package->slug], array_column($data['itemListElement'], 'item'));
        $this->assertSame($package->getTranslation('title', 'de'), $data['itemListElement'][2]['name']);
    }

    public function test_cms_metadata_and_json_cannot_inject_markup_or_script_elements(): void
    {
        $attack = 'Travel </script><script>alert("unsafe")</script> & "quoted"';
        $package = HolidayPackage::factory()->published()->create([
            'title' => ['en' => $attack, 'de' => $attack],
            'seo_title' => ['en' => $attack, 'de' => $attack],
            'seo_description' => ['en' => $attack, 'de' => $attack],
        ]);
        $html = $this->get('/holiday-packages/'.$package->slug)->assertOk()->getContent();
        $this->assertStringNotContainsString('<script>alert(', $html);
        $xpath = $this->xpath($html);
        $this->assertSame($attack, $xpath->evaluate('string(//meta[@property="og:title"]/@content)'));
        $data = json_decode($xpath->evaluate('string(//script[@type="application/ld+json"])'), true, flags: JSON_THROW_ON_ERROR);
        $this->assertSame($attack, $data['itemListElement'][2]['name']);
    }

    public function test_published_cover_is_shared_with_dimensions_and_unpublished_metadata_is_never_exposed(): void
    {
        Storage::fake('public');
        $path = UploadedFile::fake()->image('cover.jpg', 1200, 800)->storeAs('holiday-packages/covers', 'seo-cover.jpg', 'public');
        $package = HolidayPackage::factory()->published()->create(['cover_image' => $path, 'cover_image_alt' => ['en' => 'Approved cover description', 'de' => 'Freigegebene Bildbeschreibung']]);
        $this->get('/de/holiday-packages/'.$package->slug)->assertOk()
            ->assertSee('property="og:image" content="https://travel.example/storage/'.$path.'"', false)
            ->assertSee('property="og:image:height" content="800"', false)
            ->assertSee('property="og:image:alt" content="Freigegebene Bildbeschreibung"', false);
        $package->update(['status' => HolidayPackageStatus::Draft]);
        $this->get('/holiday-packages/'.$package->slug)->assertNotFound()->assertHeader('X-Robots-Tag', 'noindex, nofollow')->assertDontSee('og:image');
        $dimensions = getimagesize(public_path('images/social/travel-inspiration.webp'));
        $this->assertSame([1200, 630], array_slice($dimensions, 0, 2));
        $this->assertSame('image/webp', $dimensions['mime']);
    }

    public function test_invalid_configured_origins_are_rejected_instead_of_building_unsafe_urls(): void
    {
        config(['app.url' => 'https://user:password@travel.example?query=bad']);
        $this->expectException(\InvalidArgumentException::class);
        Seo::absolutePath('/contact');
    }

    public function test_livewire_update_responses_remain_noindex_when_public_locale_middleware_is_replayed(): void
    {
        $initial = $this->get('/de/holiday-packages')->assertOk();
        preg_match('/wire:snapshot="([^\"]+)"/', $initial->getContent(), $match);
        $snapshot = html_entity_decode($match[1], ENT_QUOTES);
        Livewire::flushState();
        $this->postJson(Livewire::getUpdateUri(), [
            'components' => [['snapshot' => $snapshot, 'updates' => [], 'calls' => []]],
        ], ['X-Livewire' => 'true'])->assertOk()->assertHeader('X-Robots-Tag', 'noindex, nofollow');
    }

    private function xpath(string $html): DOMXPath
    {
        $document = new DOMDocument;
        @$document->loadHTML('<?xml encoding="UTF-8">'.$html);

        return new DOMXPath($document);
    }
}
