<?php

namespace Tests\Feature;

use App\Models\HolidayPackage;
use App\Support\LocalizedRoute;
use DOMDocument;
use DOMXPath;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class PublicAccessibilityTest extends TestCase
{
    use RefreshDatabase;

    public static function pages(): array
    {
        $pages = [];
        foreach (['en', 'de'] as $locale) {
            foreach (LocalizedRoute::NAMES as $name) {
                $pages[$locale.'.'.$name] = [$locale, $name];
            }
        }

        return $pages;
    }

    #[DataProvider('pages')]
    public function test_public_markup_has_landmarks_heading_order_labels_and_image_loading_contracts(string $locale, string $name): void
    {
        Livewire::flushState();
        $this->withoutVite();
        $parameters = $name === 'packages.show' ? ['slug' => HolidayPackage::factory()->published()->create()->slug] : [];
        $response = $this->get(LocalizedRoute::url($name, $parameters, $locale))->assertOk();
        $document = new DOMDocument;
        @$document->loadHTML('<?xml encoding="UTF-8">'.$response->getContent());
        $xpath = new DOMXPath($document);
        $this->assertSame(1, $xpath->query('//main[@id="main-content"][@tabindex="-1"]')->length);
        $this->assertSame(1, $xpath->query('//main//h1')->length);
        $this->assertSame(1, $xpath->query('//a[@href="#main-content"]')->length);
        $this->assertSame(0, $xpath->query('//*[@tabindex and number(@tabindex)>0]')->length);
        $ids = [];
        foreach ($xpath->query('//*[@id]') as $element) {
            $id = $element->getAttribute('id');
            $this->assertNotContains($id, $ids, 'Duplicate id: '.$id);
            $ids[] = $id;
        }
        $previous = 0;
        foreach ($xpath->query('//main//*[self::h1 or self::h2 or self::h3 or self::h4 or self::h5 or self::h6]') as $heading) {
            $level = (int) substr($heading->tagName, 1);
            $this->assertLessThanOrEqual($previous + 1, $level, 'Skipped heading level: '.$heading->textContent);
            $previous = $level;
        }
        foreach ($xpath->query('//input[not(@type="hidden")] | //select | //textarea') as $control) {
            $labelled = $control->hasAttribute('aria-label') || $control->hasAttribute('aria-labelledby')
                || $xpath->query('ancestor::label', $control)->length > 0;
            foreach ($xpath->query('//label[@for]') as $label) {
                $labelled = $labelled || ($control->hasAttribute('id') && $label->getAttribute('for') === $control->getAttribute('id'));
            }
            $this->assertTrue($labelled, 'Unlabelled control: '.$control->getAttribute('id'));
        }
        foreach ($xpath->query('//*[@aria-labelledby or @aria-describedby or @aria-controls]') as $element) {
            foreach (['aria-labelledby', 'aria-describedby', 'aria-controls'] as $attribute) {
                foreach (preg_split('/\s+/', trim($element->getAttribute($attribute)), flags: PREG_SPLIT_NO_EMPTY) as $id) {
                    $this->assertContains($id, $ids, 'Missing accessible reference: '.$id);
                }
            }
        }
        foreach ($xpath->query('//nav') as $navigation) {
            $this->assertTrue($navigation->hasAttribute('aria-label') || $navigation->hasAttribute('aria-labelledby'));
        }
        foreach ($xpath->query('//img') as $image) {
            $this->assertTrue($image->hasAttribute('alt'));
            $this->assertGreaterThan(0, (int) $image->getAttribute('width'));
            $this->assertGreaterThan(0, (int) $image->getAttribute('height'));
            if ($image->getAttribute('loading') === 'eager') {
                $this->assertSame('high', $image->getAttribute('fetchpriority'));
            } else {
                $this->assertSame('lazy', $image->getAttribute('loading'));
            }
        }
        foreach ($xpath->query('//nav[@data-language-switcher]//a') as $language) {
            $this->assertContains($language->getAttribute('lang'), ['en', 'de']);
            $this->assertStringStartsWith('/', $language->getAttribute('href'));
            $this->assertNotEmpty(trim($language->textContent));
        }
    }
}
