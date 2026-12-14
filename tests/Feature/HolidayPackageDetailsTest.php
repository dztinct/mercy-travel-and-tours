<?php

namespace Tests\Feature;

use App\Enums\HolidayPackageCategory;
use App\Enums\HolidayPackagePriceType;
use App\Enums\HolidayPackageStatus;
use App\Models\HolidayPackage;
use Database\Seeders\HolidayPackageSeeder;
use DOMDocument;
use DOMXPath;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class HolidayPackageDetailsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Livewire::flushState();
        $this->withoutVite();
        Storage::fake('public');
    }

    public static function locales(): array
    {
        return [['en', ''], ['de', '/de']];
    }

    #[DataProvider('locales')]
    public function test_details_render_all_content_in_the_active_language_and_preserve_the_slug(string $locale, string $prefix): void
    {
        $data = ['category' => HolidayPackageCategory::CulturalTour];
        foreach (HolidayPackage::TRANSLATED_SCALARS as $field) {
            $data[$field] = ['en' => 'English '.$field, 'de' => 'Deutsch '.$field];
        }
        foreach (HolidayPackage::TRANSLATED_LISTS as $field) {
            $data[$field] = ['en' => ['English '.$field.' first', 'English '.$field.' second'], 'de' => ['Deutsch '.$field.' erste', 'Deutsch '.$field.' zweite']];
        }
        $package = HolidayPackage::factory()->published()->create($data);
        $path = '/holiday-packages/'.$package->slug;
        $response = $this->get($prefix.$path)->assertOk()->assertViewIs('pages.packages.show')
            ->assertHeader('Content-Language', $locale);
        foreach (array_diff(HolidayPackage::TRANSLATED_SCALARS, ['cover_image_alt']) as $field) {
            $response->assertSee($data[$field][$locale]);
        }
        foreach (HolidayPackage::TRANSLATED_LISTS as $field) {
            foreach ($data[$field][$locale] as $item) {
                $response->assertSee($item);
            }
        }
        $xpath = $this->xpath($response->getContent());
        $this->assertSame($data['title'][$locale], trim($xpath->evaluate('string(//h1)')));
        $this->assertSame(1, $xpath->query('//h1')->length);
        $this->assertGreaterThan(0, $xpath->query('//nav[@data-language-switcher]//a[@href="'.($locale === 'en' ? '/de' : '').$path.'"]')->length);
        $this->assertSame(1, $xpath->query('//link[@rel="canonical" and @href="http://localhost:8000'.$prefix.$path.'"]')->length);
        foreach (['en' => '', 'de' => '/de'] as $language => $otherPrefix) {
            $this->assertSame(1, $xpath->query('//link[@hreflang="'.$language.'" and @href="http://localhost:8000'.$otherPrefix.$path.'"]')->length);
        }
        $response->assertSee('href="'.$prefix.'/booking-enquiry?service=holiday-packages&amp;package='.$package->slug.'"', false)
            ->assertSee('data-package-image-fallback', false)->assertDontSee($locale === 'en' ? 'Deutsch overview' : 'English overview');
    }

    public function test_drafts_future_missing_dates_and_soft_deleted_packages_are_404_in_both_locales(): void
    {
        $this->freezeTime();
        $packages = [
            HolidayPackage::factory()->create(),
            HolidayPackage::factory()->published()->create(['published_at' => now()->addSecond()]),
            HolidayPackage::factory()->published()->create(['published_at' => null]),
            HolidayPackage::factory()->published()->create(),
        ];
        $packages[3]->delete();
        foreach ($packages as $package) {
            foreach (['', '/de'] as $prefix) {
                $this->get($prefix.'/holiday-packages/'.$package->slug)->assertNotFound();
            }
        }
        $this->get('/holiday-packages/does-not-exist')->assertNotFound();
    }

    public function test_optional_sections_are_hidden_and_missing_translations_do_not_fallback_to_english(): void
    {
        $package = HolidayPackage::factory()->published()->create([
            'destination' => ['en' => 'English destination'],
            'highlights' => ['en' => ['English highlight'], 'de' => ['', '  ']],
            'activities' => ['en' => [], 'de' => []],
            'overview' => ['en' => 'English overview'],
        ]);
        $response = $this->get('/de/holiday-packages/'.$package->slug)->assertOk()
            ->assertDontSee('English destination')->assertDontSee('English highlight')->assertDontSee('English overview');
        $xpath = $this->xpath($response->getContent());
        $this->assertSame(0, $xpath->query('//*[@data-package-section]')->length);
    }

    #[DataProvider('locales')]
    public function test_cover_and_gallery_use_verified_local_storage_images_and_localized_alt_text(string $locale, string $prefix): void
    {
        $this->image('holiday-packages/covers/cover.jpg');
        $this->image('holiday-packages/gallery/view.png');
        Storage::disk('public')->put('holiday-packages/gallery/spoof.jpg', '<svg onload="alert(1)"></svg>');
        $package = HolidayPackage::factory()->published()->create([
            'cover_image' => 'holiday-packages/covers/cover.jpg',
            'cover_image_alt' => ['en' => 'Coastal cover', 'de' => 'Küstenmotiv'],
            'gallery_images' => [
                ['path' => 'holiday-packages/gallery/view.png', 'alt' => ['en' => 'Gallery view', 'de' => 'Galerieansicht']],
                ['path' => 'holiday-packages/gallery/spoof.jpg', 'alt' => ['en' => 'Spoof', 'de' => 'Fälschung']],
                ['path' => 'holiday-packages/gallery/missing.jpg', 'alt' => ['en' => 'Missing', 'de' => 'Fehlt']],
                ['path' => 'https://untrusted.example/remote.jpg', 'alt' => ['en' => 'Remote', 'de' => 'Extern']],
                ['path' => '../private.jpg', 'alt' => ['en' => 'Private', 'de' => 'Privat']],
                ['path' => 'holiday-packages/gallery/view.png', 'alt' => []],
            ],
        ]);
        $response = $this->get($prefix.'/holiday-packages/'.$package->slug)->assertOk()
            ->assertDontSee('data-package-image-fallback', false)->assertDontSee('untrusted.example')->assertDontSee('spoof.jpg')->assertDontSee('missing.jpg');
        $xpath = $this->xpath($response->getContent());
        $this->assertSame(1, $xpath->query('//img[@src="'.Storage::disk('public')->url($package->cover_image).'" and @alt="'.$package->getTranslation('cover_image_alt', $locale).'"]')->length);
        $this->assertSame(1, $xpath->query('//*[@data-package-section="gallery"]//img[@alt="'.($locale === 'en' ? 'Gallery view' : 'Galerieansicht').'"]')->length);
        $this->assertSame(1, $xpath->query('//*[@data-package-section="gallery"]//img')->length);
        Storage::disk('public')->assertExists($package->cover_image);
    }

    #[DataProvider('locales')]
    public function test_missing_or_unsafe_covers_have_a_labelled_illustrative_fallback_and_remain_accessible_without_it(string $locale, string $prefix): void
    {
        foreach ([null, 'holiday-packages/covers/missing.jpg', 'https://untrusted.example/image.jpg', 'holiday-packages/covers/bad.svg'] as $path) {
            $package = HolidayPackage::factory()->published()->create(['cover_image' => $path, 'cover_image_alt' => ['en' => 'Cover', 'de' => 'Titelbild']]);
            $response = $this->get($prefix.'/holiday-packages/'.$package->slug)->assertOk()
                ->assertSee('data-package-image-fallback', false)->assertDontSee('untrusted.example')
                ->assertSee(__('common.package_image_placeholder', [], $locale));
            $xpath = $this->xpath($response->getContent());
            $this->assertSame(1, $xpath->query('//*[@data-package-image-fallback]//img[contains(@src,"/images/placeholders/holiday-package.webp") and @alt="'.__('images.package_placeholder', [], $locale).'" and @width="1200" and @height="900" and @loading="eager" and @fetchpriority="high"]')->length);
        }

        foreach ([null, ['src' => 'images/placeholders/missing.webp']] as $placeholder) {
            config(['public-assets.images.package-placeholder' => $placeholder]);
            $response = $this->get($prefix.'/holiday-packages/'.$package->slug)->assertOk()
                ->assertSee('data-package-image-fallback', false)->assertDontSee('/images/placeholders/holiday-package.webp', false);
            $xpath = $this->xpath($response->getContent());
            $this->assertSame(1, $xpath->query('//main/section[1]//*[@role="img" and @aria-label="'.__('common.image_unavailable', [], $locale).'"]')->length);
        }
    }

    public function test_administrator_content_is_escaped_in_details_cards_metadata_lists_and_image_descriptions(): void
    {
        $attack = '<img src=x onerror=alert(1)>';
        $this->image('holiday-packages/covers/safe.jpg');
        $package = HolidayPackage::factory()->published()->create([
            'title' => ['en' => $attack, 'de' => $attack], 'slug' => 'escaped-content',
            'short_description' => ['en' => $attack, 'de' => $attack],
            'overview' => ['en' => '<script>alert(2)</script>', 'de' => '<script>alert(2)</script>'],
            'highlights' => ['en' => [$attack], 'de' => [$attack]],
            'cover_image' => 'holiday-packages/covers/safe.jpg', 'cover_image_alt' => ['en' => $attack, 'de' => $attack],
            'gallery_images' => [['path' => 'holiday-packages/covers/safe.jpg', 'alt' => ['en' => $attack, 'de' => $attack]]],
        ]);
        foreach (['', '/de'] as $prefix) {
            Livewire::flushState();
            $this->get($prefix.'/holiday-packages/'.$package->slug)->assertOk()->assertSee(e($attack), false)
                ->assertSee('&lt;script&gt;alert(2)&lt;/script&gt;', false)->assertDontSee($attack, false)->assertDontSee('<script>alert(2)</script>', false);
            Livewire::flushState();
            $this->get($prefix.'/holiday-packages')->assertOk()->assertSee(e($attack), false)->assertDontSee($attack, false);
        }
    }

    public function test_related_packages_are_limited_ordered_same_category_and_published(): void
    {
        $package = HolidayPackage::factory()->published()->create(['category' => HolidayPackageCategory::FamilyHoliday]);
        $related = HolidayPackage::factory()->published()->count(4)->create(['category' => HolidayPackageCategory::FamilyHoliday, 'sort_order' => 1]);
        HolidayPackage::factory()->published()->create(['category' => HolidayPackageCategory::Other]);
        HolidayPackage::factory()->create(['category' => HolidayPackageCategory::FamilyHoliday]);
        HolidayPackage::factory()->published()->create(['category' => HolidayPackageCategory::FamilyHoliday, 'published_at' => now()->addDay()]);
        $deleted = HolidayPackage::factory()->published()->create(['category' => HolidayPackageCategory::FamilyHoliday]);
        $deleted->delete();
        $this->get('/de/holiday-packages/'.$package->slug)->assertOk()
            ->assertViewHas('relatedPackages', fn ($rows) => $rows->modelKeys() === $related->take(3)->modelKeys());
    }

    #[DataProvider('locales')]
    public function test_excursion_proposals_are_qualified_and_unknown_arrangements_remain_absent(string $locale, string $prefix): void
    {
        $this->seed(HolidayPackageSeeder::class);
        $package = HolidayPackage::firstOrFail();
        // Only this isolated in-memory fixture is published; the actual client record is untouched.
        $package->update(['status' => HolidayPackageStatus::Published, 'published_at' => now()->subMinute()]);
        $response = $this->get($prefix.'/holiday-packages/'.$package->slug)->assertOk()
            ->assertSee(__('packages.excursion_notice', [], $locale))
            ->assertSee(__('packages.potential_inclusions', [], $locale))
            ->assertSee(__('packages.sections.activities', [], $locale))
            ->assertSee(__('common.request_quotation', [], $locale))
            ->assertDontSee('data-package-section="itinerary"', false);
        $this->assertNull($package->price_amount);
        $unconfirmed = $locale === 'en'
            ? ['destination' => 'To be agreed with the school', 'travel_period' => 'Summer holiday period', 'duration' => 'To be confirmed']
            : ['destination' => 'Nach Vereinbarung mit der Schule', 'travel_period' => 'Sommerferien', 'duration' => 'Noch zu bestätigen'];
        foreach ($unconfirmed as $field => $value) {
            $response->assertSee($value);
            $this->assertSame($value, $package->getTranslation($field, $locale, false));
        }
        $this->assertStringNotContainsString('€', $response->getContent());
    }

    #[DataProvider('locales')]
    public function test_pricing_is_localized_and_never_invents_a_per_person_basis(string $locale, string $prefix): void
    {
        $package = HolidayPackage::factory()->published()->create(['price_type' => HolidayPackagePriceType::From, 'price_amount' => 1250.5, 'currency' => 'EUR']);
        $response = $this->get($prefix.'/holiday-packages/'.$package->slug)->assertOk()
            ->assertSee(__('common.from', [], $locale))->assertDontSee('per person')->assertDontSee('pro Person');
        $this->assertStringContainsString($locale === 'en' ? '1,250.50' : '1.250,50', $response->getContent());
        $package->update(['price_type' => HolidayPackagePriceType::Fixed]);
        $this->get($prefix.'/holiday-packages/'.$package->slug)->assertOk()->assertDontSee(__('common.request_quotation', [], $locale));
        $package->update(['price_type' => HolidayPackagePriceType::OnRequest, 'price_amount' => null, 'currency' => null]);
        $this->get($prefix.'/holiday-packages/'.$package->slug)->assertOk()->assertSee(__('common.request_quotation', [], $locale));
    }

    private function image(string $path): void
    {
        $image = UploadedFile::fake()->image(basename($path), 640, 480);
        Storage::disk('public')->put($path, file_get_contents($image->getRealPath()));
    }

    private function xpath(string $html): DOMXPath
    {
        $document = new DOMDocument;
        $document->loadHTML('<?xml encoding="UTF-8">'.$html, LIBXML_NOERROR | LIBXML_NOWARNING);

        return new DOMXPath($document);
    }
}
