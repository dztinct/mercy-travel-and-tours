<?php

namespace Tests\Feature;

use DOMDocument;
use DOMXPath;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Livewire\Livewire;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class FaqPageTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        Livewire::flushState();
        $this->withoutVite();
    }

    public static function locales(): array
    {
        return [['en', '/faq', ''], ['de', '/de/faq', '/de']];
    }

    #[DataProvider('locales')]
    public function test_faq_uses_all_nine_approved_questions_and_answers_in_order(string $locale, string $path, string $prefix): void
    {
        $response = $this->get($path)->assertOk()->assertViewIs('pages.faq')->assertHeader('Content-Language', $locale);
        $xpath = $this->xpath($response->getContent());
        $this->assertSame(1, $xpath->query('//h1')->length);
        $this->assertSame(__('faq.heading', [], $locale), trim($xpath->evaluate('string(//h1)')));
        $section = Str::before(Str::after(file_get_contents(base_path('docs/CONTENT_'.strtoupper($locale).'.md')), '## faq'), '## footer');
        preg_match_all('/^\d+\. (.*?) — (.*?)$/mu', $section, $matches, PREG_SET_ORDER);
        $this->assertCount(9, $matches);
        $disclosures = $xpath->query('//*[@data-faq-section="questions"]//details');
        $this->assertCount(9, $disclosures);
        foreach ($matches as $i => $match) {
            $this->assertSame($match[1], __('faq.items.'.$i.'.question', [], $locale));
            $this->assertSame($match[2], __('faq.items.'.$i.'.answer', [], $locale));
            $this->assertSame($match[1], trim($xpath->evaluate('string(./summary/span)', $disclosures->item($i))));
            $this->assertSame($match[2], trim($xpath->evaluate('string(./div/p)', $disclosures->item($i))));
        }
        $response->assertDontSee(__('common.page_in_preparation', [], $locale));
    }

    #[DataProvider('locales')]
    public function test_disclosures_keep_native_keyboard_semantics_and_synchronized_expanded_bindings(string $locale, string $path, string $prefix): void
    {
        $xpath = $this->xpath($this->get($path)->assertOk()->getContent());
        $ids = [];
        foreach ($xpath->query('//*[@id]') as $node) {
            $ids[] = $node->getAttribute('id');
        }
        $this->assertSame(count($ids), count(array_unique($ids)));
        foreach ($xpath->query('//*[@data-faq-section="questions"]//details') as $details) {
            $this->assertSame('faqAccordion', $details->getAttribute('x-data'));
            $this->assertSame('sync()', $details->getAttribute('x-on:toggle'));
            $this->assertFalse($details->hasAttribute('x-cloak'));
            $summary = $xpath->query('./summary', $details)->item(0);
            $this->assertSame('expanded', $summary->getAttribute('x-bind:aria-expanded'));
            $this->assertFalse($summary->hasAttribute('aria-expanded'), 'A hardcoded state would become stale without JavaScript.');
            $this->assertFalse($summary->hasAttribute('tabindex'));
            $this->assertSame(0, $xpath->query('.//button|.//a', $summary)->length);
            $panel = $xpath->query('./div', $details)->item(0);
            $this->assertSame($panel->getAttribute('id'), $summary->getAttribute('aria-controls'));
            $this->assertSame($summary->getAttribute('id'), $panel->getAttribute('aria-labelledby'));
            $this->assertSame(1, $xpath->query('.//svg[@aria-hidden="true"]', $summary)->length);
        }
    }

    #[DataProvider('locales')]
    public function test_faq_contact_enquiry_footer_and_language_links_are_localized(string $locale, string $path, string $prefix): void
    {
        $xpath = $this->xpath($this->get($path)->assertOk()->getContent());
        $this->assertSame(1, $xpath->query('//*[@data-faq-section="contact"]//a[@href="'.$prefix.'/booking-enquiry"]')->length);
        foreach (['/impressum', '/privacy-policy'] as $legal) {
            $this->assertSame(1, $xpath->query('//footer//a[@href="'.$prefix.$legal.'"]')->length);
        }
        $this->assertGreaterThan(0, $xpath->query('//nav[@data-language-switcher]//a[@href="'.($locale === 'en' ? '/de' : '').'/faq"]')->length);
        $this->assertSame(1, $xpath->query('//link[@rel="canonical" and @href="http://localhost:8000'.$path.'"]')->length);
    }

    public function test_faq_copy_is_escaped_and_the_reusable_component_accepts_a_unique_id(): void
    {
        app('translator')->get('faq');
        app('translator')->addLines(['faq.items.0.question' => '<script>question</script>', 'faq.items.0.answer' => '<img src=x onerror=alert(1)>'], 'en');
        $this->get('/faq')->assertOk()->assertSee('&lt;script&gt;question&lt;/script&gt;', false)->assertSee('&lt;img src=x onerror=alert(1)&gt;', false)
            ->assertDontSee('<script>question</script>', false)->assertDontSee('<img src=x onerror=alert(1)>', false);
        $html = Blade::render('<x-ui.accordion id="separate" question="Question" answer="Answer" />');
        $this->assertStringContainsString('id="separate-question"', $html);
        $this->assertStringContainsString('id="separate-answer"', $html);
    }

    public function test_faq_is_static_and_preserves_safe_service_context_without_private_query_data(): void
    {
        $queries = [];
        DB::listen(function ($query) use (&$queries): void {
            $queries[] = $query->sql;
        });
        $this->get('/faq?service=visa-assistance&name=private-person&redirect=https://untrusted.example')->assertOk()
            ->assertSee('href="/de/faq?service=visa-assistance"', false)->assertDontSee('private-person')->assertDontSee('untrusted.example');
        $this->get('/de/faq')->assertOk();
        $this->assertSame([], $queries);
    }

    private function xpath(string $html): DOMXPath
    {
        $document = new DOMDocument;
        $document->loadHTML('<?xml encoding="UTF-8">'.$html, LIBXML_NOERROR | LIBXML_NOWARNING);

        return new DOMXPath($document);
    }
}
