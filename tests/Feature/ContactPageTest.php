<?php

namespace Tests\Feature;

use App\Support\ContactLinks;
use DOMDocument;
use DOMXPath;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Env;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\DB;
use Livewire\Livewire;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class ContactPageTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Livewire::flushState();
        $this->withoutVite();
        config(['mercy-travel.whatsapp.number' => null, 'mercy-travel.social.instagram.url' => null, 'mercy-travel.social.tiktok.url' => null]);
    }

    public static function locales(): array
    {
        return [['en', '/contact', ''], ['de', '/de/contact', '/de']];
    }

    #[DataProvider('locales')]
    public function test_contact_page_has_localized_configured_details_and_functional_links(string $locale, string $path, string $prefix): void
    {
        $response = $this->get($path)->assertOk()->assertViewIs('pages.contact')->assertHeader('Content-Language', $locale)
            ->assertSee(__('contact.intro', ['company' => config('mercy-travel.name')], $locale))
            ->assertDontSee(__('common.page_in_preparation', [], $locale));
        $xpath = $this->xpath($response->getContent());
        $this->assertSame(1, $xpath->query('//h1')->length);
        $this->assertSame(__('contact.heading', [], $locale), trim($xpath->evaluate('string(//h1)')));
        $phones = array_merge([config('mercy-travel.phones.primary')], config('mercy-travel.phones.secondary'));
        $this->assertSame(count($phones), $xpath->query('//*[@data-contact-phones]//article')->length);
        foreach ($phones as $i => $phone) {
            $response->assertSee($phone['display']);
            $this->assertSame(1, $xpath->query('//*[@data-contact-phones]//a[@href="tel:'.$phone['e164'].'"]')->length);
            $label = $i === 0 ? __('contact.labels.primary_phone', [], $locale) : __('contact.labels.secondary_phone', ['number' => $i], $locale);
            $this->assertStringContainsString($label, $xpath->evaluate('string(//*[@data-contact-phones])'));
        }
        $email = config('mercy-travel.email');
        $this->assertSame(1, $xpath->query('//*[@data-contact-email]//a[@href="mailto:'.$email.'"]')->length);
        $this->assertStringContainsString(config('mercy-travel.location.'.$locale), $xpath->evaluate('string(//*[@data-contact-location])'));
        $this->assertSame(0, $xpath->query('//*[@data-contact-location]//a')->length);
        $this->assertSame(1, $xpath->query('//*[@data-contact-section="hero"]//a[@href="'.$prefix.'/booking-enquiry"]')->length);
        $this->assertSame(1, $xpath->query('//*[@data-contact-section="final-cta"]//a[@href="'.$prefix.'/booking-enquiry"]')->length);
        $this->assertGreaterThan(0, $xpath->query('//nav[@data-language-switcher]//a[@href="'.($locale === 'en' ? '/de' : '').'/contact"]')->length);
        $this->assertSame(1, $xpath->query('//link[@rel="canonical" and @href="http://localhost:8000'.$path.'"]')->length);
        $this->assertSame(0, $xpath->query('//*[@data-contact-whatsapp]')->length);
        foreach (['//*[@data-contact-section="social"]', '//*[@data-footer-socials]'] as $scope) {
            $this->assertSame(2, $xpath->query($scope.'//svg[@aria-hidden="true"]')->length);
            $this->assertSame(0, $xpath->query($scope.'//a')->length);
            foreach (['instagram', 'tiktok'] as $platform) {
                $this->assertStringContainsString(config('mercy-travel.social.'.$platform.'.handle'), $xpath->evaluate('string('.$scope.')'));
                $this->assertStringContainsString(__('contact.platforms.'.$platform, [], $locale), $xpath->evaluate('string('.$scope.')'));
            }
        }
    }

    #[DataProvider('locales')]
    public function test_contact_values_follow_central_config_without_literal_template_duplicates(string $locale, string $path, string $prefix): void
    {
        $originalEmail = config('mercy-travel.email');
        $originalPrimary = config('mercy-travel.phones.primary.display');
        config([
            'mercy-travel.name' => 'Configured Travel Example',
            'mercy-travel.phones.primary' => ['display' => '+49 1111 222333', 'e164' => '+491111222333'],
            'mercy-travel.phones.secondary' => [['display' => '+49 4444 555666', 'e164' => '+494444555666']],
            'mercy-travel.email' => 'configured@example.test',
            'mercy-travel.location.'.$locale => 'Configured city',
        ]);
        $response = $this->get($path)->assertOk()->assertSee('+49 1111 222333')->assertSee('+49 4444 555666')
            ->assertSee('configured@example.test')->assertSee('Configured city')->assertSee('Configured Travel Example')
            ->assertDontSee($originalEmail)->assertDontSee($originalPrimary);
        $this->assertSame(2, $this->xpath($response->getContent())->query('//*[@data-contact-phones]//article')->length);
        $source = file_get_contents(resource_path('views/pages/contact.blade.php'));
        $this->assertStringNotContainsString($originalEmail, $source);
        $this->assertStringNotContainsString($originalPrimary, $source);
        $this->assertStringNotContainsString('Bremen', $source);
    }

    #[DataProvider('locales')]
    public function test_verified_configured_social_and_whatsapp_links_render_with_native_brand_icons(string $locale, string $path, string $prefix): void
    {
        config([
            'mercy-travel.whatsapp.number' => '+491234567890',
            'mercy-travel.social.instagram' => ['handle' => 'verified-instagram-fixture', 'url' => 'https://www.instagram.com/verified-fixture'],
            'mercy-travel.social.tiktok' => ['handle' => '@verified-tiktok-fixture', 'url' => 'https://www.tiktok.com/@verified-fixture'],
        ]);
        $response = $this->get($path)->assertOk()->assertSee(__('contact.labels.social', [], $locale))
            ->assertSee('verified-instagram-fixture')->assertSee('@verified-tiktok-fixture');
        $xpath = $this->xpath($response->getContent());
        foreach (['https://www.instagram.com/verified-fixture', 'https://www.tiktok.com/@verified-fixture'] as $url) {
            $this->assertSame(1, $xpath->query('//*[@data-contact-section="social"]//a[@href="'.$url.'"]')->length);
            $this->assertSame(1, $xpath->query('//*[@data-footer-socials]//a[@href="'.$url.'"]')->length);
        }
        $this->assertSame(1, $xpath->query('//*[@data-contact-whatsapp]//a[@href="https://wa.me/491234567890"]')->length);
        $this->assertSame(3, $xpath->query('//*[@data-contact-section="social"]//svg|//*[@data-contact-whatsapp]//svg')->length);
    }

    public function test_whatsapp_number_is_not_exposed_without_the_client_verification_flag(): void
    {
        $repository = Env::getRepository();
        $originalNumber = $repository->get('MERCY_WHATSAPP_NUMBER');
        $originalVerified = $repository->get('MERCY_WHATSAPP_VERIFIED');
        try {
            $repository->set('MERCY_WHATSAPP_NUMBER', '+491234567890');
            $repository->set('MERCY_WHATSAPP_VERIFIED', 'false');
            $settings = require config_path('mercy-travel.php');
            config(['mercy-travel.whatsapp' => $settings['whatsapp']]);
            $this->get('/contact')->assertOk()->assertDontSee('https://wa.me/')->assertDontSee('data-contact-whatsapp', false);

            $repository->set('MERCY_WHATSAPP_VERIFIED', 'true');
            $settings = require config_path('mercy-travel.php');
            config(['mercy-travel.whatsapp' => $settings['whatsapp']]);
            $this->get('/de/contact')->assertOk()->assertSee('https://wa.me/491234567890');
        } finally {
            $originalNumber === null ? $repository->clear('MERCY_WHATSAPP_NUMBER') : $repository->set('MERCY_WHATSAPP_NUMBER', $originalNumber);
            $originalVerified === null ? $repository->clear('MERCY_WHATSAPP_VERIFIED') : $repository->set('MERCY_WHATSAPP_VERIFIED', $originalVerified);
        }
    }

    public function test_invalid_optional_channels_never_create_actions(): void
    {
        foreach ([null, '01551234567', '+49 1234567890', '+491234567890?text=unsafe', ['+491234567890']] as $number) {
            config(['mercy-travel.whatsapp.number' => $number]);
            $this->get('/contact')->assertOk()->assertDontSee('https://wa.me/')->assertDontSee('data-contact-whatsapp', false);
        }
        foreach (['javascript:alert(1)', 'http://instagram.com/profile', 'https://instagram.com.evil.example/profile', 'https://user:pass@instagram.com/profile'] as $url) {
            config(['mercy-travel.social.instagram.url' => $url]);
            $response = $this->get('/de/contact')->assertOk()->assertSee(config('mercy-travel.social.instagram.handle'))->assertDontSee('href="'.$url.'"', false);
            $this->assertSame(0, $this->xpath($response->getContent())->query('//*[@data-contact-section="social"]//a|//*[@data-footer-socials]//a')->length);
        }
    }

    public function test_telephone_links_are_normalized_on_contact_header_mobile_footer_and_shared_actions(): void
    {
        foreach (['+49 (15566) 947-249', '0049 15566 947249', '+49.15566.947249'] as $formatted) {
            config(['mercy-travel.phones.primary.e164' => $formatted]);
            $response = $this->get('/contact')->assertOk();
            $xpath = $this->xpath($response->getContent());
            foreach ($xpath->query('//a[starts-with(@href,"tel:")]') as $link) {
                $this->assertMatchesRegularExpression('/^tel:\+[1-9][0-9]{7,14}$/D', $link->getAttribute('href'));
            }
            foreach (['//*[@data-contact-phones]', '//*[@id="mobile-menu"]', '//footer'] as $scope) {
                $this->assertGreaterThan(0, $xpath->query($scope.'//a[@href="tel:+4915566947249"]')->length);
            }
        }
        $html = Blade::render('<x-sections.contact-actions />');
        $this->assertStringContainsString('href="tel:+4915566947249"', $html);
    }

    public function test_invalid_or_ambiguous_phone_numbers_are_not_dialled(): void
    {
        foreach ([null, [], '015566947249', 'tel:+4915566947249', '+49abc1234567', '+4915566947249;ext=4', 'javascript:alert(1)', '+0123456789', '+123'] as $number) {
            $this->assertNull(ContactLinks::telephone($number));
        }
        config(['mercy-travel.phones.primary.e164' => 'javascript:alert(1)']);
        $this->get('/contact')->assertOk()->assertDontSee('href="javascript:', false)->assertDontSee('href="tel:javascript:', false);
    }

    public function test_contact_page_has_no_message_form_or_map_and_makes_no_database_queries(): void
    {
        $queries = [];
        DB::listen(function ($query) use (&$queries): void {
            $queries[] = $query->sql;
        });
        foreach (['/contact', '/de/contact'] as $path) {
            $response = $this->get($path)->assertOk()->assertDontSee('maps.google')->assertDontSee('maps/embed');
            $this->assertSame(0, $this->xpath($response->getContent())->query('//main//form|//main//input|//main//textarea|//iframe')->length);
        }
        $this->assertSame([], $queries);
    }

    public function test_display_values_are_escaped_and_the_enquiry_page_uses_its_requested_implementation(): void
    {
        config(['mercy-travel.phones.primary.display' => '<img src=x onerror=alert(1)>', 'mercy-travel.location.en' => '<script>location</script>']);
        $this->get('/contact')->assertOk()->assertSee('&lt;img src=x onerror=alert(1)&gt;', false)
            ->assertSee('&lt;script&gt;location&lt;/script&gt;', false)->assertDontSee('<img src=x onerror=alert(1)>', false)
            ->assertDontSee('<script>location</script>', false);
        $this->get('/booking-enquiry')->assertOk()->assertViewIs('pages.booking-enquiry');
        $this->get('/admin/login')->assertOk()->assertDontSee('data-contact-section', false);
    }

    private function xpath(string $html): DOMXPath
    {
        $document = new DOMDocument;
        $document->loadHTML('<?xml encoding="UTF-8">'.$html, LIBXML_NOERROR | LIBXML_NOWARNING);

        return new DOMXPath($document);
    }
}
