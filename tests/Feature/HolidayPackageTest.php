<?php

namespace Tests\Feature;

use App\Enums\HolidayPackageCategory;
use App\Enums\HolidayPackagePriceType;
use App\Enums\HolidayPackageStatus;
use App\Models\HolidayPackage;
use App\Models\User;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use InvalidArgumentException;
use LogicException;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class HolidayPackageTest extends TestCase
{
    use RefreshDatabase;

    public function test_translated_scalars_round_trip_without_double_encoding(): void
    {
        $package = HolidayPackage::factory()->create();

        foreach (HolidayPackage::TRANSLATED_SCALARS as $field) {
            $package->setTranslations($field, ['en' => 'English text', 'de' => 'Deutscher Text']);
        }

        $package->save();
        $package->refresh();

        foreach (HolidayPackage::TRANSLATED_SCALARS as $field) {
            $this->assertEquals(['en' => 'English text', 'de' => 'Deutscher Text'], json_decode($package->getRawOriginal($field), true));
            $this->assertSame('Deutscher Text', $package->getTranslation($field, 'de'));
        }

        app()->setLocale('de');
        $this->assertSame('Deutscher Text', $package->title);
        app()->setLocale('en');
        $this->assertSame('English text', $package->title);

        $package->overview = null;
        $package->save();
        $this->assertNull($package->fresh()->getRawOriginal('overview'));
    }

    public function test_translated_lists_remain_locale_keyed_arrays_of_strings(): void
    {
        $package = HolidayPackage::factory()->create();
        $translations = ['en' => ['Museum visit', 'Teamwork'], 'de' => ['Museumsbesuch', 'Teamarbeit']];

        foreach (HolidayPackage::TRANSLATED_LISTS as $field) {
            $package->setTranslations($field, $translations);
        }

        $package->save();
        $package->refresh();

        foreach (HolidayPackage::TRANSLATED_LISTS as $field) {
            $this->assertEquals($translations, json_decode($package->getRawOriginal($field), true));
            $this->assertSame($translations['de'], $package->getTranslation($field, 'de'));
        }

        $package->setLocale('de');
        $package->activities = [];
        $package->save();
        $this->assertEquals(['en' => $translations['en'], 'de' => []], $package->fresh()->getTranslations('activities'));

        $package->itinerary = null;
        $package->save();
        $this->assertNull($package->fresh()->getRawOriginal('itinerary'));
    }

    #[DataProvider('invalidLists')]
    public function test_translated_lists_reject_inconsistent_structures(mixed $value): void
    {
        $this->expectException(InvalidArgumentException::class);

        (new HolidayPackage)->setTranslation('activities', 'en', $value);
    }

    public static function invalidLists(): array
    {
        return [
            'encoded JSON string' => ['["Museum visit"]'],
            'nested repeater objects' => [[['activity' => 'Museum visit']]],
            'associative object' => [['activity' => 'Museum visit']],
            'non-string item' => [[123]],
        ];
    }

    public function test_scalar_translations_reject_list_values(): void
    {
        $this->expectException(InvalidArgumentException::class);

        (new HolidayPackage)->setTranslation('overview', 'en', ['Not a paragraph']);
    }

    public function test_required_casts_survive_a_database_round_trip(): void
    {
        $gallery = [['path' => 'holiday-packages/gallery/test.webp', 'alt' => ['en' => 'Museum', 'de' => 'Museum']]];
        $date = Carbon::parse('2026-12-12 10:30:00');
        $package = HolidayPackage::factory()->create([
            'category' => HolidayPackageCategory::EducationalTravel,
            'status' => HolidayPackageStatus::Published,
            'price_type' => HolidayPackagePriceType::From,
            'price_amount' => '149.90',
            'currency' => 'EUR',
            'is_featured' => 1,
            'published_at' => $date,
            'sort_order' => '7',
            'gallery_images' => $gallery,
        ])->fresh();

        $this->assertSame(HolidayPackageCategory::EducationalTravel, $package->category);
        $this->assertSame(HolidayPackageStatus::Published, $package->status);
        $this->assertSame(HolidayPackagePriceType::From, $package->price_type);
        $this->assertSame('149.90', $package->price_amount);
        $this->assertTrue($package->is_featured);
        $this->assertSame(7, $package->sort_order);
        $this->assertTrue($package->published_at->equalTo($date));
        $this->assertSame($gallery, $package->gallery_images);
    }

    public function test_generated_slugs_use_english_and_reserve_deleted_slugs(): void
    {
        app()->setLocale('de');
        $titles = ['en' => 'School & Summer Travel', 'de' => 'Schulreise'];
        $first = HolidayPackage::factory()->create(['title' => $titles]);
        $second = HolidayPackage::factory()->create(['title' => $titles]);
        $first->delete();
        $third = HolidayPackage::factory()->create(['title' => $titles]);

        $this->assertSame('school-summer-travel', $first->slug);
        $this->assertSame('school-summer-travel-2', $second->slug);
        $this->assertSame('school-summer-travel-3', $third->slug);
    }

    public function test_title_edits_do_not_change_a_slug(): void
    {
        $package = HolidayPackage::factory()->create(['title' => ['en' => 'Original title', 'de' => 'Originaltitel']]);
        $package->setTranslation('title', 'en', 'Edited title')->save();

        $this->assertSame('original-title', $package->fresh()->slug);
    }

    public function test_existing_slugs_cannot_be_changed_through_the_model(): void
    {
        $package = HolidayPackage::factory()->create();
        $this->expectException(LogicException::class);

        $package->update(['slug' => 'replacement-url']);
    }

    public function test_slug_length_is_bounded_for_long_titles(): void
    {
        $titles = ['en' => str_repeat('Summer ', 80), 'de' => 'Sommer'];
        $first = HolidayPackage::factory()->create(['title' => $titles]);
        $second = HolidayPackage::factory()->create(['title' => $titles]);

        $this->assertLessThanOrEqual(255, strlen($first->slug));
        $this->assertLessThanOrEqual(255, strlen($second->slug));
        $this->assertNotSame($first->slug, $second->slug);
    }

    public function test_the_database_enforces_slug_uniqueness(): void
    {
        HolidayPackage::factory()->create(['slug' => 'reserved-slug']);
        $this->expectException(UniqueConstraintViolationException::class);

        HolidayPackage::factory()->create(['slug' => 'reserved-slug']);
    }

    public function test_published_scope_enforces_status_date_and_soft_deletion(): void
    {
        $this->travelTo(Carbon::parse('2026-12-13 12:00:00'));
        $past = HolidayPackage::factory()->published()->create();
        $boundary = HolidayPackage::factory()->published()->create(['published_at' => now()]);
        HolidayPackage::factory()->create(['published_at' => now()->subDay()]);
        HolidayPackage::factory()->published()->create(['published_at' => now()->addSecond()]);
        HolidayPackage::factory()->published()->create(['published_at' => null]);
        HolidayPackage::factory()->published()->create()->delete();

        $this->assertSame([$past->id, $boundary->id], HolidayPackage::published()->ordered()->pluck('id')->all());
        $this->assertSame([$past->id, $boundary->id], HolidayPackage::withTrashed()->published()->ordered()->pluck('id')->all());
    }

    public function test_featured_scope_returns_only_published_featured_packages(): void
    {
        $visible = HolidayPackage::factory()->published()->featured()->create();
        HolidayPackage::factory()->featured()->create();
        HolidayPackage::factory()->published()->create();
        HolidayPackage::factory()->published()->featured()->create(['published_at' => now()->addDay()]);
        HolidayPackage::factory()->published()->featured()->create()->delete();

        $this->assertSame([$visible->id], HolidayPackage::featured()->pluck('id')->all());
    }

    public function test_ordering_uses_sort_order_then_id(): void
    {
        $later = HolidayPackage::factory()->create(['sort_order' => 5]);
        $first = HolidayPackage::factory()->create(['sort_order' => 1]);
        $second = HolidayPackage::factory()->create(['sort_order' => 1]);

        $this->assertSame([$first->id, $second->id, $later->id], HolidayPackage::ordered()->pluck('id')->all());
    }

    public function test_category_scope_accepts_valid_enum_values_and_chains_with_publication(): void
    {
        $package = HolidayPackage::factory()->published()->create(['category' => HolidayPackageCategory::EducationalTravel]);
        $draft = HolidayPackage::factory()->create(['category' => HolidayPackageCategory::EducationalTravel]);
        HolidayPackage::factory()->published()->create(['category' => HolidayPackageCategory::FamilyHoliday]);

        $this->assertSame([$package->id], HolidayPackage::published()->category(HolidayPackageCategory::EducationalTravel)->pluck('id')->all());
        $this->assertSame([$package->id, $draft->id], HolidayPackage::category('educational_travel')->ordered()->pluck('id')->all());
    }

    public function test_invalid_categories_are_rejected(): void
    {
        $this->expectException(\ValueError::class);

        HolidayPackage::category('not-a-category')->get();
    }

    public function test_soft_deleted_packages_can_be_restored_without_losing_content(): void
    {
        $package = HolidayPackage::factory()->published()->create();
        $title = $package->getTranslations('title');
        $slug = $package->slug;
        $package->delete();

        $this->assertSoftDeleted($package);
        $this->assertNull(HolidayPackage::find($package->id));
        $this->assertCount(0, HolidayPackage::published()->get());

        $package->restore();
        $this->assertSame($title, $package->fresh()->getTranslations('title'));
        $this->assertSame($slug, $package->fresh()->slug);
        $this->assertSame([$package->id], HolidayPackage::published()->pluck('id')->all());
    }

    public function test_incomplete_drafts_do_not_require_invented_content(): void
    {
        $package = HolidayPackage::create(['category' => HolidayPackageCategory::Other])->fresh();

        $this->assertSame(HolidayPackageStatus::Draft, $package->status);
        $this->assertSame(HolidayPackagePriceType::OnRequest, $package->price_type);
        $this->assertSame('holiday-package', $package->slug);
        $this->assertNull($package->title);
        $this->assertNull($package->price_amount);
        $this->assertNull($package->published_at);
        $this->assertCount(0, HolidayPackage::published()->get());
    }

    public function test_all_enum_labels_support_both_languages(): void
    {
        foreach (['en', 'de'] as $locale) {
            app()->setLocale($locale);

            foreach ([HolidayPackageCategory::cases(), HolidayPackageStatus::cases(), HolidayPackagePriceType::cases()] as $cases) {
                foreach ($cases as $case) {
                    $this->assertNotEmpty($case->label());
                    $this->assertStringNotContainsString('packages.', $case->label());
                }
            }
        }
    }

    public function test_users_default_to_non_admin_and_cannot_mass_assign_administrator_access(): void
    {
        $user = User::factory()->create()->fresh();
        $this->assertFalse($user->is_admin);

        $user->fill(['is_admin' => true])->save();
        $this->assertFalse($user->fresh()->is_admin);

        $user->forceFill(['is_admin' => true])->save();
        $this->assertTrue($user->fresh()->is_admin);
    }
}
