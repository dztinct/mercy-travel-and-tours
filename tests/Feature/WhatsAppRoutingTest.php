<?php

namespace Tests\Feature;

use App\Models\HolidayPackage;
use App\Support\ContactLinks;
use DOMDocument;
use DOMXPath;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Env;
use Illuminate\Support\Facades\Blade;
use Livewire\Livewire;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class WhatsAppRoutingTest extends TestCase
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
        return [['en', ''], ['de', '/de']];
    }

    #[DataProvider('locales')]
    public function test_all_public_pages_use_the_confirmed_whatsapp_line_with_an_icon_and_the_new_call_number(string $locale, string $prefix): void
    {
        $this->assertSame('+4915211587700', config('mercy-travel.phones.primary.e164'));
        $this->assertSame('+4915566947249', config('mercy-travel.whatsapp.number'));
        $this->assertSame('+49 15566 947249', ContactLinks::whatsappDisplay());
        $this->assertSame(['+4915210734045'], array_column(config('mercy-travel.phones.secondary'), 'e164'));
        $package = HolidayPackage::factory()->published()->create();
        $paths = ['', '/services', '/holiday-packages', '/holiday-packages/'.$package->slug, '/about', '/contact', '/booking-enquiry', '/faq', '/impressum', '/privacy-policy'];
        foreach ($paths as $path) {
            Livewire::flushState();
            $response = $this->get($prefix.$path ?: '/')->assertOk()->assertHeader('Content-Language', $locale)
                ->assertSee('href="tel:+4915211587700"', false)->assertDontSee('href="tel:+4915566947249"', false);
            $xpath = $this->xpath($response->getContent());
            $links = $xpath->query('//a[@href="https://wa.me/4915566947249"]');
            $this->assertGreaterThanOrEqual(3, $links->length, $path);
            foreach ($links as $link) {
                $this->assertSame(1, $xpath->query('.//svg', $link)->length);
                $this->assertStringContainsString('+49 15566 947249', $link->textContent);
                $this->assertStringContainsString(__('contact.labels.whatsapp', [], $locale), $link->getAttribute('aria-label'));
            }
            foreach ($xpath->query('//text()[contains(., "+49 15566 947249")]') as $text) {
                $this->assertSame(1, $xpath->query('ancestor::a[@href="https://wa.me/4915566947249"]', $text)->length);
            }
        }
    }

    public function test_display_text_always_matches_the_effective_whatsapp_number_and_can_be_disabled(): void
    {
        config(['mercy-travel.whatsapp.number' => '+491234567890']);
        $this->assertSame('+491234567890', ContactLinks::whatsappDisplay());
        config(['mercy-travel.whatsapp.display' => '+49 1234 567890']);
        $this->assertSame('+49 1234 567890', ContactLinks::whatsappDisplay());
        config(['mercy-travel.whatsapp.number' => null]);
        $this->assertNull(ContactLinks::whatsappDisplay());
        $this->assertStringNotContainsString('https://wa.me/', Blade::render('<x-ui.whatsapp-link />'));
    }

    public function test_confirmation_defaults_apply_only_to_the_exact_owner_confirmed_number(): void
    {
        $repository = Env::getRepository();
        $originalNumber = $repository->get('MERCY_WHATSAPP_NUMBER');
        $originalVerified = $repository->get('MERCY_WHATSAPP_VERIFIED');
        try {
            $repository->clear('MERCY_WHATSAPP_NUMBER');
            $repository->clear('MERCY_WHATSAPP_VERIFIED');
            $settings = require config_path('mercy-travel.php');
            $this->assertSame('+4915566947249', $settings['whatsapp']['number']);
            $repository->set('MERCY_WHATSAPP_NUMBER', '+491234567890');
            $settings = require config_path('mercy-travel.php');
            $this->assertNull($settings['whatsapp']['number']);
            $repository->set('MERCY_WHATSAPP_VERIFIED', 'true');
            $settings = require config_path('mercy-travel.php');
            $this->assertSame('+491234567890', $settings['whatsapp']['number']);
        } finally {
            $originalNumber === null ? $repository->clear('MERCY_WHATSAPP_NUMBER') : $repository->set('MERCY_WHATSAPP_NUMBER', $originalNumber);
            $originalVerified === null ? $repository->clear('MERCY_WHATSAPP_VERIFIED') : $repository->set('MERCY_WHATSAPP_VERIFIED', $originalVerified);
        }
    }

    private function xpath(string $html): DOMXPath
    {
        $document = new DOMDocument;
        $document->loadHTML('<?xml encoding="UTF-8">'.$html, LIBXML_NOERROR | LIBXML_NOWARNING);

        return new DOMXPath($document);
    }
}
