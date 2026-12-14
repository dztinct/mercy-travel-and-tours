<?php

namespace Tests\Feature;

use App\Enums\HolidayPackagePriceType;
use App\Models\HolidayPackage;
use App\Support\ContactLinks;
use DOMDocument;
use DOMXPath;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Vite;
use Livewire\Livewire;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class DesignSystemTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Livewire::flushState();
        Vite::useHotFile(sys_get_temp_dir().'/mercy-stage5-test-no-hot');
    }

    public static function locales(): array
    {
        return [['en', '/services'], ['de', '/de/services']];
    }

    #[DataProvider('locales')]
    public function test_public_shell_has_accessible_navigation_local_assets_and_legal_contacts(string $locale, string $url): void
    {
        config(['mercy-travel.whatsapp.number' => null, 'mercy-travel.social.instagram.url' => null, 'mercy-travel.social.tiktok.url' => null]);
        $response = $this->get($url)->assertOk()->assertSee('dir="ltr"', false)
            ->assertSee('x-on:cancel.prevent="closeMenu()"', false)
            ->assertSee('<noscript>', false)->assertSee('livewireScriptConfig', false)
            ->assertDontSee('bunny.net')->assertDontSee('fonts.googleapis.com')
            ->assertDontSee('https://wa.me/')->assertDontSee('instagram.com')->assertDontSee('tiktok.com');
        $dom = $this->document($response->getContent());
        $xpath = new DOMXPath($dom);

        $this->assertSame($locale, $dom->documentElement->getAttribute('lang'));
        $this->assertSame(1, $xpath->query('//main[@id="main-content"][@tabindex="-1"]')->length);
        $this->assertSame(1, $xpath->query('//a[@href="#main-content"]')->length);
        $this->assertSame(1, $xpath->query('//dialog[@id="mobile-menu"][@aria-labelledby="mobile-menu-title"]')->length);
        $this->assertSame(1, $xpath->query('//button[@aria-controls="mobile-menu"][@aria-expanded="false"]')->length);
        $this->assertGreaterThan(0, $xpath->query('//noscript//details/summary')->length);
        $this->assertGreaterThan(0, $xpath->query('//nav//a[@aria-current="page"]')->length);
        $this->assertGreaterThan(0, $xpath->query('//footer//a[@href="tel:'.config('mercy-travel.phones.primary.e164').'"]')->length);
        $this->assertGreaterThan(0, $xpath->query('//footer//a[@href="mailto:'.config('mercy-travel.email').'"]')->length);
        $prefix = $locale === 'de' ? '/de' : '';
        $this->assertSame(1, $xpath->query('//footer//a[@href="'.$prefix.'/impressum"]')->length);
        $this->assertSame(1, $xpath->query('//footer//a[@href="'.$prefix.'/privacy-policy"]')->length);
        $this->assertSame(1, $xpath->query('//h1')->length);

        $ids = [];
        foreach ($xpath->query('//*[@id]') as $element) {
            $this->assertNotContains($element->getAttribute('id'), $ids, 'Duplicate HTML ID');
            $ids[] = $element->getAttribute('id');
        }
        foreach ($xpath->query('//svg') as $icon) {
            $this->assertSame('true', $icon->getAttribute('aria-hidden'));
        }
        $this->assertSame(1, $xpath->query('//script[@type="module"]')->length);
        $this->assertSame(0, $xpath->query('//script[contains(@src,"/livewire.js")]')->length);
        $this->assertSame(2, $xpath->query('//link[@as="font"][@crossorigin]')->length);
    }

    public function test_the_admin_panel_does_not_load_the_public_design_runtime(): void
    {
        $this->get('/admin/login')->assertOk()->assertDontSee('data-public-header', false)
            ->assertDontSee('mobileNavigation')->assertDontSee('livewireScriptConfig')
            ->assertDontSee('/build/assets/app-')->assertDontSee('playfair-display-latin-variable');
    }

    public function test_buttons_preserve_semantics_for_actions_links_and_disabled_controls(): void
    {
        $dom = $this->document(Blade::render(<<<'BLADE'
            <div>
                <x-ui.button id="action">Action</x-ui.button>
                <x-ui.button id="submit" type="submit" :disabled="true">Submit</x-ui.button>
                <x-ui.button id="link" href="/about" :arrow="true">About</x-ui.button>
                <x-ui.button id="disabled-link" href="/about" :disabled="true">Unavailable</x-ui.button>
            </div>
        BLADE));
        $xpath = new DOMXPath($dom);
        $this->assertSame(1, $xpath->query('//button[@id="action"][@type="button"]')->length);
        $this->assertSame(1, $xpath->query('//button[@id="submit"][@type="submit"][@disabled]')->length);
        $this->assertSame(1, $xpath->query('//a[@id="link"][@href="/about"]')->length);
        $this->assertSame(1, $xpath->query('//span[@id="disabled-link"][@aria-disabled="true"][not(@href)]')->length);
    }

    #[DataProvider('locales')]
    public function test_all_reusable_components_render_localized_escaped_content(string $locale, string $url): void
    {
        $this->get($url)->assertOk();
        $html = Blade::render(<<<'BLADE'
            <div>
                <x-ui.section-heading :heading="$text" :description="$text" />
                <x-ui.breadcrumb :items="[['label' => $text]]" />
                @foreach (array_slice(\App\Support\LocalizedRoute::SERVICES, 1) as $service)
                    <x-ui.service-card :service="$service" />
                @endforeach
                <x-ui.destination-card :name="$text" image="santorini" />
                <x-ui.contact-card :label="$text" :value="$text" href="mailto:hello@example.test" />
                <x-ui.empty-state :heading="$text" :description="$text" />
                <x-sections.cta-banner />
                <x-sections.trust-strip />
                <x-sections.contact-actions />
            </div>
        BLADE, ['text' => '<script>unsafe</script>']);

        $this->assertStringNotContainsString('<script>unsafe</script>', $html);
        $this->assertStringContainsString('&lt;script&gt;unsafe&lt;/script&gt;', $html);
        $this->assertStringContainsString(__('home.inspiration.notice'), $html);
        $this->assertStringContainsString(__('common.illustrative_image'), $html);
        $this->assertStringContainsString('images/destinations/santorini.webp', $html);
        $this->assertStringContainsString('aria-current="page"', $html);
        $this->assertStringContainsString('Font Awesome Free 7.3.1', $html);
        $this->assertStringContainsString('service=flight-bookings', $html);
    }

    public function test_package_cards_guard_visibility_and_display_only_stored_prices_and_images(): void
    {
        Storage::fake('public');
        $path = 'holiday-packages/covers/test-cover.jpg';
        $upload = UploadedFile::fake()->image('cover.jpg');
        Storage::disk('public')->put($path, file_get_contents($upload->getRealPath()));
        $package = HolidayPackage::factory()->published()->create([
            'title' => ['en' => 'School & Culture', 'de' => 'Schule & Kultur'],
            'price_type' => HolidayPackagePriceType::From, 'price_amount' => '199.00', 'currency' => 'EUR',
            'cover_image' => $path, 'cover_image_alt' => ['en' => 'A <museum>', 'de' => 'Ein <Museum>'],
        ]);

        foreach (['en', 'de'] as $locale) {
            app()->setLocale($locale);
            $html = Blade::render('<x-ui.package-card :package="$package" />', compact('package'));
            $this->assertStringContainsString(e($package->getTranslation('title', $locale)), $html);
            $this->assertStringContainsString(e($package->getTranslation('cover_image_alt', $locale)), $html);
            $this->assertStringContainsString('199', $html);
            $this->assertStringNotContainsString(__('common.per_person'), $html);
            $this->assertStringContainsString('package='.$package->slug, $html);
        }

        $package->price_type = HolidayPackagePriceType::OnRequest;
        $package->cover_image = null;
        $html = Blade::render('<x-ui.package-card :package="$package" />', compact('package'));
        $this->assertStringContainsString(__('common.request_quotation'), $html);
        $this->assertStringContainsString(__('common.package_image_placeholder'), $html);
        $this->assertStringContainsString('/images/placeholders/holiday-package.webp', $html);
        $this->assertStringNotContainsString('199', $html);

        $hidden = [HolidayPackage::factory()->create(), HolidayPackage::factory()->published()->create(['published_at' => null]), HolidayPackage::factory()->published()->create(['published_at' => now()->addDay()])];
        $trashed = HolidayPackage::factory()->published()->create();
        $trashed->delete();
        $hidden[] = $trashed;
        foreach ($hidden as $record) {
            $this->assertSame('', trim(Blade::render('<x-ui.package-card :package="$package" />', ['package' => $record])));
        }
    }

    public function test_unverified_or_invalid_contact_channels_are_hidden(): void
    {
        foreach ([null, '', '004912345678', '+49<script>', 'javascript:alert(1)'] as $number) {
            config(['mercy-travel.whatsapp.number' => $number]);
            $this->assertNull(ContactLinks::whatsapp());
            $this->assertStringNotContainsString('wa.me', Blade::render('<x-sections.contact-actions />'));
        }
        config(['mercy-travel.whatsapp.number' => '+491234567890']);
        $this->assertSame('https://wa.me/491234567890', ContactLinks::whatsapp());
        $this->assertStringContainsString('https://wa.me/491234567890', Blade::render('<x-sections.contact-actions />'));

        foreach ([null, 'javascript:alert(1)', 'http://instagram.com/profile', 'https://instagram.com.evil.test/profile', 'https://user:pass@instagram.com/profile'] as $url) {
            config(['mercy-travel.social.instagram.url' => $url, 'mercy-travel.social.tiktok.url' => null]);
            $this->assertSame([], ContactLinks::socials());
        }
        config(['mercy-travel.social.instagram.url' => 'https://www.instagram.com/confirmed-profile']);
        $this->assertSame('https://www.instagram.com/confirmed-profile', ContactLinks::socials()['instagram']['url']);
    }

    public function test_local_font_licenses_and_responsive_photograph_metadata_match_real_files(): void
    {
        foreach (['inter/inter-latin-variable.woff2', 'playfair-display/playfair-display-latin-variable.woff2'] as $font) {
            $this->assertSame('wOF2', file_get_contents(public_path('fonts/'.$font), length: 4));
            $this->assertStringContainsString('SIL OPEN FONT LICENSE', file_get_contents(public_path('fonts/'.dirname($font).'/OFL.txt')));
        }
        foreach (config('public-assets.images') as $photo) {
            $this->assertFileExists(public_path($photo['src']));
            $dimensions = getimagesize(public_path($photo['src']));
            $this->assertSame([$photo['width'], $photo['height']], array_slice($dimensions, 0, 2));
            foreach (['en', 'de'] as $locale) {
                $this->assertNotSame($photo['alt'], __($photo['alt'], [], $locale));
            }
            foreach (['small', 'mobile'] as $variant) {
                if (isset($photo[$variant])) {
                    $this->assertFileExists(public_path($photo[$variant]['src']));
                    $this->assertSame($photo[$variant]['width'], getimagesize(public_path($photo[$variant]['src']))[0]);
                }
            }
        }
        $html = Blade::render('<x-ui.picture image="amalfi-hero" loading="eager" />');
        $this->assertStringContainsString('media="(max-width: 47.99rem)"', $html);
        $this->assertStringContainsString('fetchpriority="high"', $html);
        $this->assertStringContainsString('amalfi-coast-mobile.webp', $html);
    }

    private function document(string $html): DOMDocument
    {
        $document = new DOMDocument;
        $document->loadHTML('<?xml encoding="UTF-8">'.$html, LIBXML_NOERROR | LIBXML_NOWARNING);

        return $document;
    }
}
