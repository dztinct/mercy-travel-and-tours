<?php

namespace Tests\Feature;

use DOMDocument;
use DOMXPath;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Livewire\Livewire;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class AboutPageTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Livewire::flushState();
        $this->withoutVite();
    }

    public static function locales(): array
    {
        return [['en', '/about', ''], ['de', '/de/about', '/de']];
    }

    #[DataProvider('locales')]
    public function test_about_page_has_all_requested_sections_and_the_exact_documented_biography(string $locale, string $path, string $prefix): void
    {
        $response = $this->get($path)->assertOk()->assertViewIs('pages.about')->assertHeader('Content-Language', $locale);
        $xpath = $this->xpath($response->getContent());
        $sections = [];
        foreach ($xpath->query('//*[@data-about-section]') as $section) {
            $sections[] = $section->getAttribute('data-about-section');
        }
        $this->assertSame(['hero', 'introduction', 'founder', 'mission', 'vision', 'values', 'services', 'final-cta'], $sections);
        $this->assertSame(1, $xpath->query('//h1')->length);
        $this->assertSame(__('about.heading', [], $locale), trim($xpath->evaluate('string(//h1)')));
        $this->assertStringContainsString(__('about.company', [], $locale), $xpath->evaluate('string(//*[@data-about-section="introduction"])'));

        $source = file_get_contents(base_path('docs/CONTENT_'.strtoupper($locale).'.md'));
        $heading = $locale === 'en' ? '### Meet Mercy Abumhenre' : '### Lernen Sie Mercy Abumhenre kennen';
        $biography = trim(Str::before(Str::after($source, $heading), "\n### Mission"));
        $paragraphs = preg_split('/\R\s*\R/u', $biography);
        $this->assertCount(7, $paragraphs);
        $this->assertSame($paragraphs, __('about.founder.paragraphs', [], $locale));
        $rendered = [];
        foreach ($xpath->query('//*[@data-founder-biography]/p') as $paragraph) {
            $rendered[] = trim($paragraph->textContent);
        }
        $this->assertSame($paragraphs, $rendered, 'The complete approved biography must be verbatim and in order.');
        $this->assertSame(1, $xpath->query('//*[@id="meet-mercy" and @tabindex="-1" and @aria-labelledby="founder-heading"]')->length);
        $this->assertSame(1, $xpath->query('//a[@href="#meet-mercy"]')->length);
    }

    #[DataProvider('locales')]
    public function test_mission_vision_and_core_values_match_the_approved_translations(string $locale, string $path, string $prefix): void
    {
        $xpath = $this->xpath($this->get($path)->assertOk()->getContent());
        foreach (['mission', 'vision'] as $section) {
            $this->assertStringContainsString(__('about.'.$section.'.heading', [], $locale), $xpath->evaluate('string(//*[@data-about-section="'.$section.'"])'));
            $this->assertStringContainsString(__('about.'.$section.'.description', [], $locale), $xpath->evaluate('string(//*[@data-about-section="'.$section.'"])'));
        }
        $values = $xpath->query('//*[@data-about-section="values"]//li');
        $this->assertCount(4, $values);
        foreach ($values as $i => $value) {
            $this->assertStringContainsString(__('about.values.items.'.$i.'.title', [], $locale), $value->textContent);
            $this->assertStringContainsString(__('about.values.items.'.$i.'.description', [], $locale), $value->textContent);
        }
    }

    #[DataProvider('locales')]
    public function test_service_overview_and_consultation_ctas_use_the_current_locale(string $locale, string $path, string $prefix): void
    {
        $response = $this->get($path)->assertOk();
        $xpath = $this->xpath($response->getContent());
        $this->assertCount(6, $xpath->query('//*[@data-about-section="services"]//article'));
        $this->assertCount(6, $xpath->query('//*[@data-about-section="services"]//img[@loading="lazy"]'));
        $this->assertSame(1, $xpath->query('//*[@data-about-section="final-cta"]//img[contains(@src,"/images/destinations/mediterranean-coast.webp") and @loading="lazy"]')->length);
        foreach (__('services.items', [], $locale) as $id => $service) {
            $this->assertStringContainsString($service['title'], $xpath->evaluate('string(//*[@data-about-section="services"])'));
            $this->assertSame(1, $xpath->query('//*[@data-about-section="services"]//a[@href="'.$prefix.'/booking-enquiry?service='.$id.'"]')->length);
        }
        $this->assertSame(1, $xpath->query('//*[@data-about-section="services"]//a[@href="'.$prefix.'/services"]')->length);
        $this->assertSame(1, $xpath->query('//*[@data-about-section="final-cta"]//a[@href="'.$prefix.'/booking-enquiry"]')->length);
        $this->assertSame(1, $xpath->query('//*[@data-about-section="introduction"]//a[@href="'.$prefix.'/booking-enquiry"]')->length);
        $this->assertGreaterThan(0, $xpath->query('//nav[@data-language-switcher]//a[@href="'.($locale === 'en' ? '/de' : '').'/about"]')->length);
        $response->assertDontSee(__('common.page_in_preparation', [], $locale));
    }

    #[DataProvider('locales')]
    public function test_bremen_photo_is_local_accessible_and_explicitly_not_an_office_photo(string $locale, string $path, string $prefix): void
    {
        config(['public-assets.founder_portrait' => null]);

        $response = $this->get($path)->assertOk();
        $xpath = $this->xpath($response->getContent());
        $images = $xpath->query('//*[@data-about-section="introduction"]//img');
        $this->assertCount(1, $images);
        $image = $images->item(0);
        $this->assertSame(__('images.bremen', [], $locale), $image->getAttribute('alt'));
        $this->assertSame('lazy', $image->getAttribute('loading'));
        $this->assertFileExists(public_path(ltrim(parse_url($image->getAttribute('src'), PHP_URL_PATH), '/')));
        $response->assertSee(__('about.city_caption', [], $locale));
        $this->assertSame(0, $xpath->query('//*[@data-about-section="founder"]//img')->length);
        $this->assertSame(1, $xpath->query('//*[@data-about-section="founder"]//*[@data-founder-text]')->length);
        $this->assertStringContainsString(config('mercy-travel.founder'), $xpath->evaluate('string(//*[@data-founder-text])'));
    }

    #[DataProvider('locales')]
    public function test_supplied_founder_portrait_is_displayed_on_home_and_about_in_both_languages(string $locale, string $path, string $prefix): void
    {
        $portrait = config('public-assets.founder_portrait');
        $this->assertSame('images/about/founder.jpeg', $portrait);
        $this->assertFileExists(public_path($portrait));
        [$width, $height] = getimagesize(public_path($portrait));

        foreach ([$prefix ?: '/', $path] as $page) {
            $xpath = $this->xpath($this->get($page)->assertOk()->assertHeader('Content-Language', $locale)->getContent());
            $images = $xpath->query('//*[@data-home-section="founder" or @data-about-section="founder"]//img');
            $this->assertCount(1, $images);
            $image = $images->item(0);
            $this->assertSame('/'.$portrait, parse_url($image->getAttribute('src'), PHP_URL_PATH));
            $this->assertSame(config('mercy-travel.founder'), $image->getAttribute('alt'));
            $this->assertSame((string) $width, $image->getAttribute('width'));
            $this->assertSame((string) $height, $image->getAttribute('height'));
            $this->assertSame('lazy', $image->getAttribute('loading'));
            $this->assertSame(0, $xpath->query('//*[@data-founder-text]')->length);
        }
    }

    public function test_genuine_portrait_configuration_accepts_local_rasters_and_rejects_missing_or_unsafe_media(): void
    {
        $originalPublic = public_path();
        $temporaryPublic = sys_get_temp_dir().'/mercy-about-'.Str::uuid();
        File::makeDirectory($temporaryPublic.'/images/about', 0755, true);
        $fixture = UploadedFile::fake()->image('fixture.png', 600, 800);
        File::copy($fixture->getRealPath(), $temporaryPublic.'/images/about/fixture.png');
        File::put($temporaryPublic.'/images/about/spoof.jpg', '<svg onload="alert(1)"></svg>');
        $this->app->usePublicPath($temporaryPublic);
        try {
            config(['public-assets.founder_portrait' => 'images/about/fixture.png']);
            $xpath = $this->xpath($this->get('/de/about')->assertOk()->getContent());
            $this->assertSame(1, $xpath->query('//*[@data-about-section="founder"]//img[@width="600" and @height="800" and @alt="Mercy Abumhenre"]')->length);
            $this->assertSame(0, $xpath->query('//*[@data-founder-text]')->length);
            foreach ([null, '../private.png', 'https://untrusted.example/portrait.webp', 'images/about/missing.webp', 'images/about/portrait.svg', 'images/about/spoof.jpg'] as $path) {
                config(['public-assets.founder_portrait' => $path]);
                $this->get('/about')->assertOk()->assertSee('data-founder-text', false)->assertDontSee('untrusted.example');
            }
        } finally {
            $this->app->usePublicPath($originalPublic);
            File::deleteDirectory($temporaryPublic);
        }
    }

    public function test_missing_optional_city_photo_is_omitted_and_page_remains_complete(): void
    {
        config(['public-assets.images.bremen' => null]);
        $xpath = $this->xpath($this->get('/about')->assertOk()->getContent());
        $this->assertSame(0, $xpath->query('//*[@data-about-section="introduction"]//img')->length);
        $this->assertSame(7, $xpath->query('//*[@data-founder-biography]/p')->length);
    }

    public function test_about_page_is_static_and_does_not_query_the_database(): void
    {
        $queries = [];
        DB::listen(function ($query) use (&$queries): void {
            $queries[] = $query->sql;
        });
        $this->get('/about')->assertOk();
        $this->get('/de/about')->assertOk();
        $this->assertSame([], $queries);
    }

    public function test_about_copy_is_escaped_and_unrequested_pages_remain_placeholders(): void
    {
        $translator = app('translator');
        $translator->get('about');
        $translator->addLines(['about.founder.paragraphs.0' => '<script>biography</script>', 'about.company' => '<img src=x onerror=alert(1)>'], 'en');
        $this->get('/about')->assertOk()->assertSee('&lt;script&gt;biography&lt;/script&gt;', false)
            ->assertSee('&lt;img src=x onerror=alert(1)&gt;', false)->assertDontSee('<script>biography</script>', false)
            ->assertDontSee('<img src=x onerror=alert(1)>', false);
        $this->get('/contact')->assertOk()->assertViewIs('pages.contact');
        $this->get('/booking-enquiry')->assertOk()->assertViewIs('pages.booking-enquiry');
        $this->get('/admin/login')->assertOk()->assertDontSee('data-about-section', false);
    }

    private function xpath(string $html): DOMXPath
    {
        $document = new DOMDocument;
        $document->loadHTML('<?xml encoding="UTF-8">'.$html, LIBXML_NOERROR | LIBXML_NOWARNING);

        return new DOMXPath($document);
    }
}
