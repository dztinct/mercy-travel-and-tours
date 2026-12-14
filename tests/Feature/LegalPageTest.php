<?php

namespace Tests\Feature;

use DOMDocument;
use DOMXPath;
use Illuminate\Support\Facades\DB;
use Livewire\Livewire;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class LegalPageTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        Livewire::flushState();
        $this->withoutVite();
    }

    public static function pages(): array
    {
        return [
            ['en', '/impressum', 'impressum', 'pages.legal.impressum'],
            ['de', '/de/impressum', 'impressum', 'pages.legal.impressum'],
            ['en', '/privacy-policy', 'privacy', 'pages.legal.privacy-policy'],
            ['de', '/de/privacy-policy', 'privacy', 'pages.legal.privacy-policy'],
        ];
    }

    #[DataProvider('pages')]
    public function test_legal_templates_are_explicit_drafts_with_all_completion_sections_and_noindex(string $locale, string $path, string $page, string $view): void
    {
        // A future layout indexing default must not index an unapproved legal template.
        view()->share('robots', 'index, follow');
        $response = $this->get($path)->assertOk()->assertViewIs($view)->assertHeader('Content-Language', $locale)
            ->assertSee(__('legal.pending', [], $locale))->assertSee(__('legal.launch_blocker', [], $locale))
            ->assertDontSee('Hostinger')->assertDontSee('Mercy Abumhenre');
        $xpath = $this->xpath($response->getContent());
        $this->assertSame(1, $xpath->query('//h1')->length);
        $this->assertSame(__('legal.'.$page, [], $locale), trim($xpath->evaluate('string(//h1)')));
        $this->assertSame(1, $xpath->query('//*[@data-legal-review]')->length);
        $this->assertSame(1, $xpath->query('//meta[@name="robots" and @content="noindex, nofollow"]')->length);
        $sections = __('legal.'.$page.'_sections', [], $locale);
        $this->assertSame(count($sections), $xpath->query('//*[@data-legal-section]')->length);
        foreach ($sections as $key => $section) {
            $this->assertSame(1, $xpath->query('//section[@id="legal-'.$key.'" and @tabindex="-1"]')->length);
            $response->assertSee($section['heading'])->assertSee($section['description']);
            foreach ($section['required'] as $item) {
                $response->assertSee($item);
            }
        }
        foreach (['HRB 12345', 'DE123456789', 'Musterstraße', 'Example Street'] as $fiction) {
            $response->assertDontSee($fiction);
        }
    }

    public function test_privacy_template_covers_all_actual_and_pending_processing_topics_without_invented_retention(): void
    {
        $expected = ['controller', 'hosting', 'logs', 'cookies', 'direct_contact', 'enquiry', 'whatsapp', 'social', 'retention', 'rights', 'authority'];
        foreach (['en' => '/privacy-policy', 'de' => '/de/privacy-policy'] as $locale => $path) {
            $this->assertSame($expected, array_keys(__('legal.privacy_sections', [], $locale)));
            $xpath = $this->xpath($this->get($path)->assertOk()->getContent());
            $this->assertDoesNotMatchRegularExpression('/\b\d+\s+(days|months|years|Tage|Monate|Jahre)\b/u', $xpath->evaluate('string(//*[@data-legal-section="retention"])'));
        }
    }

    #[DataProvider('pages')]
    public function test_legal_footer_language_and_contents_links_remain_accessible_in_each_locale(string $locale, string $path, string $page, string $view): void
    {
        $prefix = $locale === 'de' ? '/de' : '';
        $xpath = $this->xpath($this->get($path)->assertOk()->getContent());
        foreach (['/impressum', '/privacy-policy'] as $legal) {
            $this->assertSame(1, $xpath->query('//footer//a[@href="'.$prefix.$legal.'"]')->length);
        }
        foreach ($xpath->query('//main//a[starts-with(@href,"#legal-")]') as $link) {
            $this->assertSame(1, $xpath->query('//*[@id="'.substr($link->getAttribute('href'), 1).'"]')->length);
        }
        $this->assertGreaterThan(0, $xpath->query('//nav[@data-language-switcher]//a[@href="'.($locale === 'en' ? '/de' : '').($page === 'impressum' ? '/impressum' : '/privacy-policy').'"]')->length);
        $this->assertSame(1, $xpath->query('//link[@rel="canonical" and @href="http://localhost:8000'.$path.'"]')->length);
        $this->assertSame(1, $xpath->query('//main//a[@href="'.$prefix.'/contact"]')->length);
    }

    public function test_legal_text_is_escaped_and_no_form_map_or_tracking_resource_is_added(): void
    {
        app('translator')->get('legal');
        app('translator')->addLines(['legal.impressum_sections.identity.description' => '<script>unsafe</script>', 'legal.impressum_sections.identity.required.0' => '<img src=x onerror=alert(1)>'], 'en');
        $response = $this->get('/impressum')->assertOk()->assertSee('&lt;script&gt;unsafe&lt;/script&gt;', false)
            ->assertSee('&lt;img src=x onerror=alert(1)&gt;', false)->assertDontSee('<script>unsafe</script>', false)
            ->assertDontSee('<img src=x onerror=alert(1)>', false);
        $this->assertSame(0, $this->xpath($response->getContent())->query('//main//form|//iframe|//script[@src and starts-with(@src,"https://")]')->length);
    }

    public function test_legal_pages_are_static_and_preserve_only_safe_context(): void
    {
        $queries = [];
        DB::listen(function ($query) use (&$queries): void {
            $queries[] = $query->sql;
        });
        $this->get('/privacy-policy?service=flight-bookings&name=private-person&redirect=https://untrusted.example')->assertOk()
            ->assertSee('href="/de/privacy-policy?service=flight-bookings"', false)->assertDontSee('private-person')->assertDontSee('untrusted.example');
        $this->get('/impressum')->assertOk();
        $this->get('/de/impressum')->assertOk();
        $this->get('/de/privacy-policy')->assertOk();
        $this->assertSame([], $queries);
    }

    private function xpath(string $html): DOMXPath
    {
        $document = new DOMDocument;
        $document->loadHTML('<?xml encoding="UTF-8">'.$html, LIBXML_NOERROR | LIBXML_NOWARNING);

        return new DOMXPath($document);
    }
}
