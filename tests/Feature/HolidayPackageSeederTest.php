<?php

namespace Tests\Feature;

use App\Enums\HolidayPackageCategory;
use App\Enums\HolidayPackagePriceType;
use App\Enums\HolidayPackageStatus;
use App\Models\HolidayPackage;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\HolidayPackageSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HolidayPackageSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_default_seeding_creates_only_the_complete_bilingual_draft_excursion(): void
    {
        $this->seed(DatabaseSeeder::class);
        $package = HolidayPackage::sole();

        $this->assertSame(0, User::count());
        $this->assertSame('secondary-school-summer-excursion', $package->slug);
        $this->assertSame(HolidayPackageCategory::EducationalTravel, $package->category);
        $this->assertSame(HolidayPackageStatus::Draft, $package->status);
        $this->assertSame(HolidayPackagePriceType::OnRequest, $package->price_type);
        $this->assertTrue($package->is_featured);
        $this->assertSame('Secondary School Summer Excursion', $package->getTranslation('title', 'en'));
        $this->assertSame('Sommerexkursion für weiterführende Schulen', $package->getTranslation('title', 'de'));
        $this->assertSame('To be agreed with the school', $package->getTranslation('destination', 'en'));
        $this->assertSame('Noch zu bestätigen', $package->getTranslation('duration', 'de'));

        foreach (array_diff($package->translatable, ['cover_image_alt', 'exclusions', 'itinerary']) as $field) {
            $locales = array_keys($package->getTranslations($field));
            sort($locales);
            $this->assertSame(['de', 'en'], $locales, $field);
            $this->assertNotEmpty($package->getTranslation($field, 'en', false), $field);
            $this->assertNotEmpty($package->getTranslation($field, 'de', false), $field);
        }

        foreach (['en', 'de'] as $locale) {
            $this->assertCount(5, $package->getTranslation('highlights', $locale));
            $this->assertCount(5, $package->getTranslation('activities', $locale));
            $this->assertCount(6, $package->getTranslation('inclusions', $locale));
        }

        foreach (['published_at', 'price_amount', 'currency', 'cover_image', 'cover_image_alt', 'itinerary', 'exclusions'] as $field) {
            $this->assertNull($package->getRawOriginal($field), $field);
        }

        $this->assertSame([], $package->gallery_images);
        $this->assertSame(0, HolidayPackage::published()->count());
        $this->assertSame(0, HolidayPackage::featured()->count());
    }

    public function test_repeated_seeding_preserves_later_administrator_edits(): void
    {
        $this->seed(HolidayPackageSeeder::class);
        $package = HolidayPackage::sole();
        $package->setTranslation('title', 'en', 'Administrator-edited title');
        $package->setTranslation('activities', 'de', ['Geänderte Aktivität']);
        $package->is_featured = false;
        $package->status = HolidayPackageStatus::Published;
        $package->published_at = now();
        $package->sort_order = 42;
        $package->save();
        $before = $package->fresh()->getRawOriginal();

        $this->travel(1)->hours();
        $this->seed(HolidayPackageSeeder::class);
        $this->seed(DatabaseSeeder::class);

        $this->assertSame(1, HolidayPackage::withTrashed()->count());
        $this->assertSame($before, $package->fresh()->getRawOriginal());
        $this->assertSame(0, User::count());
    }

    public function test_repeated_seeding_preserves_soft_deletion_without_recreating_the_package(): void
    {
        $this->seed(HolidayPackageSeeder::class);
        $package = HolidayPackage::sole();
        $package->delete();
        $before = $package->getRawOriginal();

        $this->travel(1)->hours();
        $this->seed(HolidayPackageSeeder::class);

        $this->assertSame(0, HolidayPackage::count());
        $this->assertSame(1, HolidayPackage::withTrashed()->count());
        $this->assertSame($before, HolidayPackage::withTrashed()->sole()->getRawOriginal());
    }
}
