<?php

namespace Tests\Feature;

use DOMDocument;
use DOMXPath;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Vite;
use Livewire\Livewire;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class ServicesPageTest extends TestCase
{
    use RefreshDatabase;

    private const array SERVICES = [
        'flight-bookings', 'hotel-reservations', 'holiday-packages',
        'travel-insurance', 'travel-planning', 'visa-assistance',
    ];

    protected function setUp(): void
    {
        parent::setUp();

        Livewire::flushState();
        Vite::useHotFile(sys_get_temp_dir().'/mercy-stage7-test-no-hot');
    }

    public static function locales(): array
    {
        return [['en', '/services', ''], ['de', '/de/services', '/de']];
    }

    #[DataProvider('locales')]
    public function test_services_have_localized_titles_benefits_notices_icons_and_specific_enquiry_links(string $locale, string $path, string $prefix): void
    {
        $response = $this->get($path)->assertOk()->assertViewIs('pages.services')
            ->assertHeader('Content-Language', $locale)->assertDontSee(__('common.page_in_preparation', [], $locale));
        $xpath = $this->xpath($response->getContent());
        $this->assertSame(1, $xpath->query('//h1')->length);
        $this->assertSame(__('services.heading', [], $locale), trim($xpath->evaluate('string(//h1)')));
        $this->assertStringContainsString(__('services.intro', [], $locale), $xpath->evaluate('string(//*[@data-services-section="hero"])'));

        $articles = $xpath->query('//*[@id="travel-services"]//article');
        $this->assertCount(6, $articles);
        $ids = [];
        $icons = [];
        foreach ($articles as $index => $article) {
            $id = self::SERVICES[$index];
            $this->assertSame($id, $article->getAttribute('id'));
            $this->assertSame('-1', $article->getAttribute('tabindex'));
            $this->assertSame($id.'-heading', $article->getAttribute('aria-labelledby'));
            $this->assertSame(__('services.items.'.$id.'.title', [], $locale), trim($xpath->evaluate('string(.//h2)', $article)));
            $this->assertStringContainsString(__('services.items.'.$id.'.description', [], $locale), $article->textContent);
            $benefits = $xpath->query('.//ul/li', $article);
            $this->assertCount(3, $benefits);
            foreach ($benefits as $i => $benefit) {
                $this->assertSame(__('services.items.'.$id.'.highlights.'.$i, [], $locale), trim($benefit->textContent));
            }
            $this->assertSame(1, $xpath->query('.//a[@href="'.$prefix.'/booking-enquiry?service='.$id.'"]', $article)->length);
            $icons[] = $xpath->query('.//svg', $article)->item(0)->C14N();
            if (in_array($id, ['flight-bookings', 'travel-insurance', 'visa-assistance'], true)) {
                $this->assertStringContainsString(__('services.items.'.$id.'.notice', [], $locale), $article->textContent);
            }
            $ids[] = $id;
        }
        $this->assertSame(self::SERVICES, $ids);
        $this->assertCount(6, array_unique($icons));
        $this->assertSame(1, $xpath->query('//*[@id="holiday-packages"]//a[@href="'.$prefix.'/holiday-packages"]')->length);
        $this->assertSame(1, $xpath->query('//*[@data-services-section="hero"]//a[@href="#travel-services"]')->length);
        foreach (self::SERVICES as $id) {
            $this->assertSame(1, $xpath->query('//*[@data-services-section="introduction"]//a[@href="#'.$id.'"]')->length);
        }
        $this->assertStringNotContainsString('interner Prüfpunkt', $response->getContent());
        $this->assertStringNotContainsString('permitted role before publishing', $response->getContent());
    }

    #[DataProvider('locales')]
    public function test_consultation_process_and_final_cta_work_in_both_languages(string $locale, string $path, string $prefix): void
    {
        $xpath = $this->xpath($this->get($path)->assertOk()->getContent());
        $sections = [];
        foreach ($xpath->query('//*[@data-services-section]') as $section) {
            $sections[] = $section->getAttribute('data-services-section');
        }
        $this->assertSame(['hero', 'introduction', 'catalogue', 'process', 'final-cta'], $sections);
        $steps = $xpath->query('//*[@data-services-section="process"]//ol/li');
        $this->assertCount(3, $steps);
        foreach ($steps as $i => $step) {
            $this->assertStringContainsString(__('services.process.steps.'.$i.'.title', [], $locale), $step->textContent);
            $this->assertStringContainsString(__('services.process.steps.'.$i.'.description', [], $locale), $step->textContent);
        }
        $this->assertStringContainsString(__('services.closing.heading', [], $locale), $xpath->evaluate('string(//*[@data-services-section="final-cta"])'));
        $this->assertSame(1, $xpath->query('//*[@data-services-section="final-cta"]//a[@href="'.$prefix.'/booking-enquiry"]')->length);
        $this->assertSame(0, $xpath->query('//form')->length);
    }

    #[DataProvider('locales')]
    public function test_service_photos_are_local_illustrations_with_accessible_descriptions(string $locale, string $path, string $prefix): void
    {
        $xpath = $this->xpath($this->get($path)->assertOk()->getContent());
        $filenames = array_combine(self::SERVICES, ['flights', 'hotels', 'holidays', 'insurance', 'travel-planning', 'visa-assistance']);
        foreach (self::SERVICES as $id) {
            $images = $xpath->query('//*[@id="'.$id.'"]//img');
            $this->assertCount(1, $images);
            foreach ($images as $image) {
                $this->assertSame('/images/services/'.$filenames[$id].'.webp', parse_url($image->getAttribute('src'), PHP_URL_PATH));
                $this->assertSame('lazy', $image->getAttribute('loading'));
                $this->assertSame(__('images.'.str_replace('-', '_', $filenames[$id]), [], $locale), $image->getAttribute('alt'));
                $this->assertFileExists(public_path(ltrim(parse_url($image->getAttribute('src'), PHP_URL_PATH), '/')));
                $this->assertStringContainsString(__('common.illustrative_image', [], $locale), $xpath->evaluate('string(//*[@id="'.$id.'"])'));
            }
        }
        $this->assertSame(1, $xpath->query('//*[@data-services-section="hero"]//img[contains(@src,"/images/destinations/mediterranean-coast.webp") and @loading="eager" and @fetchpriority="high"]')->length);
        $this->assertGreaterThan(0, $xpath->query('//nav[@data-language-switcher]//a[@href="'.($prefix === '' ? '/de/services' : '/services').'"]')->length);
    }

    public function test_page_is_static_and_does_not_query_a_service_database(): void
    {
        $queries = [];
        DB::listen(function ($query) use (&$queries): void {
            $queries[] = $query->sql;
        });

        $this->get('/services')->assertOk()->assertViewIs('pages.services');
        $this->get('/de/services')->assertOk()->assertViewIs('pages.services');
        $this->assertSame([], $queries);
    }

    public function test_language_switch_preserves_safe_service_context_and_excludes_untrusted_queries(): void
    {
        foreach (['/services' => '/de/services', '/de/services' => '/services'] as $path => $other) {
            $this->get($path.'?service=visa-assistance&redirect=https://untrusted.example&name=private-person')
                ->assertOk()->assertSee('href="'.$other.'?service=visa-assistance"', false)
                ->assertDontSee('untrusted.example')->assertDontSee('private-person');
        }
    }

    public function test_detailed_service_content_remains_escaped(): void
    {
        $translator = app('translator');
        $translator->get('services');
        $translator->addLines([
            'services.items.flight-bookings.title' => '<script>title</script>',
            'services.items.flight-bookings.description' => '<b>description</b>',
            'services.items.flight-bookings.highlights.0' => '<img src=x onerror=alert(1)>',
            'services.items.flight-bookings.notice' => '<script>notice</script>',
        ], 'en');

        $this->get('/services')->assertOk()->assertSee('&lt;script&gt;title&lt;/script&gt;', false)
            ->assertSee('&lt;b&gt;description&lt;/b&gt;', false)->assertSee('&lt;img src=x onerror=alert(1)&gt;', false)
            ->assertSee('&lt;script&gt;notice&lt;/script&gt;', false)
            ->assertDontSee('<script>title</script>', false)->assertDontSee('<b>description</b>', false)
            ->assertDontSee('<img src=x onerror=alert(1)>', false)->assertDontSee('<script>notice</script>', false);
    }

    public function test_optional_photos_can_be_omitted_without_broken_images(): void
    {
        config(['public-assets.service_images' => array_fill_keys(self::SERVICES, null)]);
        $response = $this->get('/services')->assertOk()->assertDontSee(__('common.image_unavailable'));
        $xpath = $this->xpath($response->getContent());
        $this->assertSame(0, $xpath->query('//*[@id="travel-services"]//img')->length);
        $this->assertSame(6, $xpath->query('//*[@id="travel-services"]//article')->length);
    }

    public function test_service_detail_pages_do_not_exist_and_other_stages_remain_separate(): void
    {
        foreach (self::SERVICES as $id) {
            $this->get('/services/'.$id)->assertNotFound();
            $this->get('/de/services/'.$id)->assertNotFound();
        }
        $this->get('/about')->assertOk()->assertViewIs('pages.about');
        $this->get('/holiday-packages')->assertOk()->assertViewIs('pages.packages.index');
        $this->get('/admin/login')->assertOk()->assertDontSee('data-services-section', false);
    }

    private function xpath(string $html): DOMXPath
    {
        $document = new DOMDocument;
        $document->loadHTML('<?xml encoding="UTF-8">'.$html, LIBXML_NOERROR | LIBXML_NOWARNING);

        return new DOMXPath($document);
    }
}
