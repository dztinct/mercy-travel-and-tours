<?php

namespace Tests\Feature;

use App\Enums\HolidayPackageCategory;
use App\Enums\HolidayPackageStatus;
use App\Filament\Resources\HolidayPackages\HolidayPackageResource;
use App\Filament\Resources\HolidayPackages\Pages\CreateHolidayPackage;
use App\Filament\Resources\HolidayPackages\Pages\EditHolidayPackage;
use App\Filament\Resources\HolidayPackages\Pages\ListHolidayPackages;
use App\Filament\Resources\HolidayPackages\Pages\ViewHolidayPackage;
use App\Filament\Widgets\HolidayPackageStats;
use App\Models\HolidayPackage;
use App\Models\User;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class HolidayPackageCmsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Filament::setCurrentPanel(Filament::getPanel('admin'));
        $this->actingAs(User::factory()->create(['is_admin' => true]));
    }

    private function state(array $overrides = []): array
    {
        return array_replace_recursive([
            'category' => 'educational_travel', 'status' => 'draft', 'price_type' => 'on_request',
            'is_featured' => false, 'sort_order' => 0, 'gallery_images' => [],
            'translations' => [
                'en' => ['title' => 'School travel', 'short_description' => 'English summary', 'overview' => 'English overview', 'activities' => [['text' => 'Museum'], ['text' => 'Learning']]],
                'de' => ['title' => 'Schulreise', 'short_description' => 'Deutsche Zusammenfassung', 'overview' => 'Deutscher Überblick', 'activities' => [['text' => 'Museum'], ['text' => 'Lernen']]],
            ],
        ], $overrides);
    }

    public function test_creation_maps_both_languages_and_repeatable_lists(): void
    {
        Livewire::test(CreateHolidayPackage::class)
            ->assertDontSee(__('filament-panels::resources/pages/create-record.form.actions.create_another.label'))
            ->fillForm($this->state())->call('create')->assertHasNoFormErrors()
            ->assertRedirect(HolidayPackageResource::getUrl('index'));
        $package = HolidayPackage::sole();
        $this->assertSame('school-travel', $package->slug);
        $this->assertSame('Schulreise', $package->getTranslation('title', 'de'));
        $this->assertSame(['Museum', 'Learning'], $package->getTranslation('activities', 'en'));
        $this->assertSame(['Museum', 'Lernen'], $package->getTranslation('activities', 'de'));
        $this->assertSame(HolidayPackageStatus::Draft, $package->status);
    }

    public function test_drafts_may_have_incomplete_content(): void
    {
        Livewire::test(CreateHolidayPackage::class)->fillForm(['category' => 'other', 'status' => 'draft', 'price_type' => 'on_request', 'sort_order' => 0])
            ->call('create')->assertHasNoFormErrors();
        $this->assertNull(HolidayPackage::sole()->title);
    }

    public function test_edit_hydrates_both_languages_and_preserves_slug(): void
    {
        $package = HolidayPackage::factory()->create(['title' => ['en' => 'Original', 'de' => 'Originaltitel'], 'activities' => ['en' => ['One'], 'de' => ['Eins']]]);
        Livewire::test(EditHolidayPackage::class, ['record' => $package->id])
            ->assertFormSet(['translations.en.title' => 'Original', 'translations.de.title' => 'Originaltitel'])
            ->fillForm(['translations.en.title' => 'Edited', 'translations.de.activities' => [['text' => 'Zwei']]])
            ->call('save')->assertHasNoFormErrors()
            ->assertRedirect(HolidayPackageResource::getUrl('index'));
        $this->assertSame('original', $package->fresh()->slug);
        $this->assertSame('Originaltitel', $package->fresh()->getTranslation('title', 'de'));
        $this->assertSame(['Zwei'], $package->fresh()->getTranslation('activities', 'de'));
    }

    public function test_form_publishing_requires_essential_content_in_both_languages(): void
    {
        $state = $this->state(['status' => 'published', 'translations' => ['de' => ['overview' => '']]]);
        Livewire::test(CreateHolidayPackage::class)->fillForm($state)->call('create')
            ->assertHasFormErrors(['translations.de.overview' => 'required'])->assertNoRedirect();
        $this->assertSame(0, HolidayPackage::count());
    }

    public function test_all_six_essential_translation_fields_are_required_to_publish(): void
    {
        $state = $this->state(['status' => 'published', 'translations' => [
            'en' => ['title' => '', 'short_description' => '', 'overview' => ''],
            'de' => ['title' => '', 'short_description' => '', 'overview' => ''],
        ]]);
        Livewire::test(CreateHolidayPackage::class)->fillForm($state)->call('create')->assertHasFormErrors([
            'translations.en.title', 'translations.en.short_description', 'translations.en.overview',
            'translations.de.title', 'translations.de.short_description', 'translations.de.overview',
        ]);
        $this->assertSame(0, HolidayPackage::count());
    }

    public function test_cms_labels_and_validation_messages_are_available_in_german(): void
    {
        app()->setLocale('de');
        Livewire::test(CreateHolidayPackage::class)->assertSee('Allgemein')->assertSee('Veröffentlichung')
            ->fillForm($this->state(['status' => 'published', 'translations' => ['de' => ['overview' => '']]]))
            ->call('create')->assertHasFormErrors(['translations.de.overview' => 'required'])
            ->assertSee('ist erforderlich');
    }

    public function test_creation_can_publish_now_or_schedule(): void
    {
        Livewire::test(CreateHolidayPackage::class)->fillForm($this->state(['status' => 'published']))
            ->call('create')->assertHasNoFormErrors();
        $this->assertSame(1, HolidayPackage::published()->count());
        Livewire::test(CreateHolidayPackage::class)->fillForm($this->state(['status' => 'published', 'published_at' => now()->addDay()->format('Y-m-d H:i:s')]))
            ->call('create')->assertHasNoFormErrors();
        $this->assertSame(2, HolidayPackage::count());
        $this->assertSame(1, HolidayPackage::published()->count());
    }

    public function test_publish_unpublish_and_feature_actions(): void
    {
        $package = HolidayPackage::factory()->create();
        Livewire::test(ListHolidayPackages::class)->callTableAction('publish', $package)->assertHasNoErrors();
        $this->assertSame(HolidayPackageStatus::Published, $package->fresh()->status);
        $this->assertNotNull($package->fresh()->published_at);
        Livewire::test(ListHolidayPackages::class)->callTableAction('feature', $package);
        $this->assertTrue($package->fresh()->is_featured);
        Livewire::test(ListHolidayPackages::class)->callTableAction('unpublish', $package);
        $this->assertSame(HolidayPackageStatus::Draft, $package->fresh()->status);
        $this->assertNull($package->fresh()->published_at);
    }

    public function test_header_actions_keep_the_edit_form_in_sync_for_subsequent_saves(): void
    {
        $package = HolidayPackage::factory()->create();
        $component = Livewire::test(EditHolidayPackage::class, ['record' => $package->id]);
        $component->callAction('publish')->assertFormSet(['status' => 'published'])
            ->fillForm(['translations.en.title' => 'Unsaved title'])
            ->callAction('feature')->assertFormSet(['is_featured' => true])
            ->call('save')->assertHasNoFormErrors();
        $this->assertSame(HolidayPackageStatus::Published, $package->fresh()->status);
        $this->assertTrue($package->fresh()->is_featured);
        $this->assertSame('Unsaved title', $package->fresh()->getTranslation('title', 'en'));

        $component->callAction('unpublish')->assertFormSet(['status' => 'draft', 'published_at' => null])
            ->call('save')->assertHasNoFormErrors();
        $this->assertSame(HolidayPackageStatus::Draft, $package->fresh()->status);
        $this->assertTrue($package->fresh()->is_featured);
    }

    public function test_publish_action_rejects_missing_german_content(): void
    {
        $package = HolidayPackage::factory()->create(['overview' => ['en' => 'Only English']]);
        Livewire::test(ListHolidayPackages::class)->callTableAction('publish', $package)->assertHasErrors(['overview.de']);
        $this->assertSame(HolidayPackageStatus::Draft, $package->fresh()->status);
    }

    public function test_publish_action_supports_scheduling(): void
    {
        $package = HolidayPackage::factory()->create();
        Livewire::test(ListHolidayPackages::class)->callTableAction('publish', $package, ['published_at' => now()->addDays(2)->format('Y-m-d H:i:s')])
            ->assertHasNoErrors();
        $this->assertSame(HolidayPackageStatus::Published, $package->fresh()->status);
        $this->assertTrue($package->fresh()->published_at->isFuture());
        $this->assertSame(0, HolidayPackage::published()->count());
    }

    public function test_fixed_and_from_prices_require_positive_amount_and_currency(): void
    {
        foreach (['fixed', 'from'] as $type) {
            Livewire::test(CreateHolidayPackage::class)->fillForm($this->state(['price_type' => $type, 'price_amount' => 0]))
                ->call('create')->assertHasFormErrors(['price_amount', 'currency' => 'required']);
        }
        Livewire::test(CreateHolidayPackage::class)->fillForm($this->state(['price_type' => 'fixed', 'price_amount' => '199.90', 'currency' => 'EUR']))
            ->call('create')->assertHasNoFormErrors();
        $this->assertSame('199.90', HolidayPackage::sole()->price_amount);
    }

    public function test_search_category_status_and_trash_filters(): void
    {
        $school = HolidayPackage::factory()->create(['category' => HolidayPackageCategory::EducationalTravel, 'title' => ['en' => 'School journey', 'de' => 'Bildungsreise']]);
        $family = HolidayPackage::factory()->published()->create(['category' => HolidayPackageCategory::FamilyHoliday]);
        $deleted = HolidayPackage::factory()->create();
        $deleted->delete();
        Livewire::test(ListHolidayPackages::class)->searchTable('Bildungsreise')->assertCanSeeTableRecords([$school])->assertCanNotSeeTableRecords([$family, $deleted]);
        Livewire::test(ListHolidayPackages::class)->searchTable('BILDUNGSREISE')->assertCanSeeTableRecords([$school]);
        Livewire::test(ListHolidayPackages::class)->filterTable('category', 'family_holiday')->assertCanSeeTableRecords([$family])->assertCanNotSeeTableRecords([$school]);
        Livewire::test(ListHolidayPackages::class)->filterTable('status', 'published')->assertCanSeeTableRecords([$family])->assertCanNotSeeTableRecords([$school]);
        Livewire::test(ListHolidayPackages::class)->filterTable('trashed', false)->assertCanSeeTableRecords([$deleted])->assertCanNotSeeTableRecords([$school, $family]);
    }

    public function test_reorder_soft_delete_restore_and_permanent_delete(): void
    {
        $first = HolidayPackage::factory()->create();
        $second = HolidayPackage::factory()->create();
        Livewire::test(ListHolidayPackages::class)->call('toggleTableReordering')->call('reorderTable', [$second->id, $first->id]);
        $this->assertSame([$second->id, $first->id], HolidayPackage::ordered()->pluck('id')->all());
        Livewire::test(ListHolidayPackages::class)->callTableAction('delete', $first);
        $this->assertSoftDeleted($first);
        Livewire::test(ListHolidayPackages::class)->filterTable('trashed', true)->callTableAction('restore', $first);
        $this->assertFalse($first->fresh()->trashed());
        $first->fresh()->delete();
        Livewire::test(ListHolidayPackages::class)->filterTable('trashed', false)->callTableAction('forceDelete', $first);
        $this->assertNull(HolidayPackage::withTrashed()->find($first->id));
    }

    public function test_bulk_delete_restore_and_force_delete_respect_record_policies(): void
    {
        $packages = HolidayPackage::factory()->count(2)->create();
        Livewire::test(ListHolidayPackages::class)->callTableBulkAction('delete', $packages);
        $this->assertSame(2, HolidayPackage::onlyTrashed()->count());
        Livewire::test(ListHolidayPackages::class)->filterTable('trashed', true)->callTableBulkAction('restore', $packages);
        $this->assertSame(2, HolidayPackage::count());
        Livewire::test(ListHolidayPackages::class)->filterTable('trashed', true)->callTableBulkAction('forceDelete', $packages);
        $this->assertSame(2, HolidayPackage::count());
        foreach ($packages as $package) {
            $package->fresh()->delete();
        }
        Livewire::test(ListHolidayPackages::class)->filterTable('trashed', false)->callTableBulkAction('forceDelete', $packages);
        $this->assertSame(0, HolidayPackage::withTrashed()->count());
    }

    public function test_view_displays_both_languages_with_escaped_content(): void
    {
        $package = HolidayPackage::factory()->create(['title' => ['en' => 'School journey', 'de' => 'Bildungsreise'], 'overview' => ['en' => '<script>alert(1)</script>', 'de' => 'Deutscher Text']]);
        Livewire::test(ViewHolidayPackage::class, ['record' => $package->id])->assertSee('School journey')->assertSee('Bildungsreise')
            ->assertDontSee('<script>alert(1)</script>', escape: false)->assertSee('Deutscher Text');
    }

    public function test_dashboard_statistics_exclude_trash_and_scheduled_publications(): void
    {
        HolidayPackage::factory()->create();
        HolidayPackage::factory()->published()->featured()->create();
        HolidayPackage::factory()->published()->create();
        HolidayPackage::factory()->published()->featured()->create(['published_at' => now()->addDay()]);
        HolidayPackage::factory()->published()->featured()->create()->delete();
        $widget = Livewire::test(HolidayPackageStats::class);
        $stats = (new \ReflectionMethod(HolidayPackageStats::class, 'getStats'))->invoke($widget->instance());
        $this->assertSame([4, 2, 1, 1], array_map(fn ($stat) => $stat->getValue(), $stats));
    }
}
