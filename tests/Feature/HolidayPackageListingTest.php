<?php

namespace Tests\Feature;

use App\Enums\HolidayPackageCategory;
use App\Enums\HolidayPackageStatus;
use App\Livewire\HolidayPackageListing;
use App\Models\HolidayPackage;
use Database\Seeders\HolidayPackageSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class HolidayPackageListingTest extends TestCase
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
    public function test_only_currently_published_packages_are_listed_even_when_not_featured(string $locale, string $prefix): void
    {
        $public = HolidayPackage::factory()->published()->create(['title' => ['en' => 'Visible journey', 'de' => 'Sichtbare Reise']]);
        $hidden = collect([
            HolidayPackage::factory()->create(),
            HolidayPackage::factory()->published()->create(['published_at' => now()->addDay()]),
            HolidayPackage::factory()->published()->create(['published_at' => null]),
            HolidayPackage::factory()->published()->create(),
        ]);
        $hidden->last()->delete();

        $response = $this->get($prefix.'/holiday-packages')->assertOk()->assertViewIs('pages.packages.index')
            ->assertHeader('Content-Language', $locale)->assertSee($public->getTranslation('title', $locale))
            ->assertSee('href="'.$prefix.'/holiday-packages/'.$public->slug.'"', false)
            ->assertSee('href="'.$prefix.'/booking-enquiry?service=holiday-packages&amp;package='.$public->slug.'"', false)
            ->assertSee('/images/placeholders/holiday-package.webp', false)
            ->assertSee(__('common.package_image_placeholder', [], $locale));
        foreach ($hidden as $package) {
            $response->assertDontSee('/holiday-packages/'.$package->slug, false);
        }
    }

    public function test_search_matches_only_the_active_locale_title_summary_and_destination(): void
    {
        $title = HolidayPackage::factory()->published()->create(['title' => ['en' => 'Coastal retreat', 'de' => 'Bergreise']]);
        $summary = HolidayPackage::factory()->published()->create(['short_description' => ['en' => 'Coastal walks', 'de' => 'Bergwanderungen']]);
        $destination = HolidayPackage::factory()->published()->create(['destination' => ['en' => 'Coastal region', 'de' => 'Bergregion']]);
        HolidayPackage::factory()->published()->create(['overview' => ['en' => 'Coastal', 'de' => 'Berg'], 'slug' => 'coastal-berg']);
        $ids = [$title->id, $summary->id, $destination->id];

        app()->setLocale('en');
        Livewire::test(HolidayPackageListing::class)->set('search', ' COASTAL ')
            ->assertSet('search', 'COASTAL')->assertViewHas('packages', fn ($rows) => $rows->modelKeys() === $ids)
            ->set('search', 'Berg')->assertViewHas('packages', fn ($rows) => $rows->isEmpty());
        app()->setLocale('de');
        Livewire::test(HolidayPackageListing::class)->set('search', 'BERG')
            ->assertViewHas('packages', fn ($rows) => $rows->modelKeys() === $ids)
            ->set('search', 'Coastal')->assertViewHas('packages', fn ($rows) => $rows->isEmpty());
    }

    public function test_search_binds_input_and_treats_wildcards_as_literal_characters(): void
    {
        $literal = HolidayPackage::factory()->published()->create(['title' => ['en' => 'Save 10%_! today', 'de' => 'Heute 10%_! sparen']]);
        HolidayPackage::factory()->published()->create(['title' => ['en' => 'Save 10ABC today', 'de' => 'Andere Reise']]);
        HolidayPackage::factory()->create(['title' => ['en' => 'Private 10%_!', 'de' => 'Privat']]);
        Livewire::test(HolidayPackageListing::class)->set('search', '10%_!')
            ->assertViewHas('packages', fn ($rows) => $rows->modelKeys() === [$literal->id])
            ->set('search', "%' OR 1=1 --")->assertViewHas('packages', fn ($rows) => $rows->isEmpty())
            ->set('search', str_repeat('a', 150))->assertSet('search', str_repeat('a', 100));
    }

    public function test_categories_are_enum_allowlisted_and_combine_with_search(): void
    {
        $match = HolidayPackage::factory()->published()->create(['category' => HolidayPackageCategory::FamilyHoliday, 'title' => ['en' => 'Family coast', 'de' => 'Familie']]);
        HolidayPackage::factory()->published()->create(['category' => HolidayPackageCategory::Other, 'title' => ['en' => 'Other coast', 'de' => 'Andere']]);
        HolidayPackage::factory()->published()->create(['category' => HolidayPackageCategory::FamilyHoliday]);
        Livewire::test(HolidayPackageListing::class)->set('category', 'family_holiday')->set('search', 'coast')
            ->assertViewHas('packages', fn ($rows) => $rows->modelKeys() === [$match->id])
            ->set('category', 'unsupported')->assertSet('category', '')->assertViewHas('packages', fn ($rows) => $rows->total() === 2)
            ->set('category', ['other'])->assertSet('category', '')
            ->set('search', ['en' => 'coast'])->assertSet('search', '')->assertViewHas('packages', fn ($rows) => $rows->total() === 3);
    }

    public function test_pagination_is_deterministic_and_filters_reset_the_page(): void
    {
        $later = HolidayPackage::factory()->published()->create(['sort_order' => 4]);
        $first = HolidayPackage::factory()->published()->count(10)->create(['sort_order' => 0, 'category' => HolidayPackageCategory::GroupTravel]);
        $component = Livewire::test(HolidayPackageListing::class)
            ->assertViewHas('packages', fn ($rows) => $rows->modelKeys() === $first->take(9)->modelKeys())
            ->call('nextPage')->assertViewHas('packages', fn ($rows) => $rows->modelKeys() === [$first->last()->id, $later->id])
            ->set('category', 'group_travel')->assertSet('paginators.page', 1)
            ->call('nextPage')->set('search', 'missing')->assertSet('paginators.page', 1)
            ->call('resetFilters')->assertSet('search', '')->assertSet('category', '')->assertSet('paginators.page', 1)
            ->call('setPage', 999999)->assertSet('paginators.page', 2);
        $first->last()->delete();
        $later->delete();
        $component->call('$refresh')->assertSet('paginators.page', 1)->assertViewHas('packages', fn ($rows) => $rows->count() === 9);
    }

    #[DataProvider('locales')]
    public function test_get_filters_and_pagination_work_without_javascript(string $locale, string $prefix): void
    {
        HolidayPackage::factory()->published()->count(10)->create(['title' => ['en' => 'Coast 123', 'de' => 'Küste 123'], 'category' => HolidayPackageCategory::GroupTravel]);
        $response = $this->get($prefix.'/holiday-packages?search=123&category=group_travel&page=2')->assertOk()
            ->assertSee('value="123"', false)->assertSee('action="'.$prefix.'/holiday-packages"', false)
            ->assertSee(__('packages.pagination.page', ['current' => 2, 'last' => 2], $locale))
            ->assertSee($prefix.'/holiday-packages?search=123&amp;category=group_travel&amp;page=1', false);
        $this->assertSame(1, substr_count($response->getContent(), '<article '));
        $this->get($prefix.'/holiday-packages?search[]=bad&category[]=bad&page[]=bad')->assertOk()->assertSee('value=""', false);
    }

    public function test_empty_state_is_accessible_and_the_initial_excursion_is_not_exposed(): void
    {
        $this->seed(HolidayPackageSeeder::class);
        foreach (['' => 'en', '/de' => 'de'] as $prefix => $locale) {
            Livewire::flushState();
            $this->get($prefix.'/holiday-packages')->assertOk()->assertSee(__('common.no_packages', [], $locale))
                ->assertSee(__('packages.empty', [], $locale))->assertSee('role="status"', false)
                ->assertDontSee('secondary-school-summer-excursion');
        }
    }

    #[DataProvider('locales')]
    public function test_real_livewire_updates_keep_the_url_locale_and_reapply_publication_guards(string $locale, string $prefix): void
    {
        $package = HolidayPackage::factory()->published()->create(['title' => ['en' => 'Coast escape', 'de' => 'Küstenreise']]);
        $opposite = $locale === 'en' ? 'de' : 'en';
        $response = $this->withSession(['locale' => $opposite])->get($prefix.'/holiday-packages')->assertOk();
        preg_match('/wire:snapshot="([^"]+)"/', $response->getContent(), $match);
        $snapshot = html_entity_decode($match[1], ENT_QUOTES);
        for ($step = 0; $step < 2; $step++) {
            if ($step === 1) {
                $package->update(['status' => HolidayPackageStatus::Draft]);
            }
            Livewire::flushState();
            app()->setLocale($opposite);
            $update = $this->postJson(Livewire::getUpdateUri(), ['components' => [[
                'snapshot' => $snapshot,
                'updates' => ['search' => $locale === 'en' ? 'COAST' : 'KÜSTEN'],
                'calls' => [],
            ]]], ['X-Livewire' => 'true'])->assertOk();
            $snapshot = $update->json('components.0.snapshot');
            $this->assertSame($locale, json_decode($snapshot, true)['memo']['locale']);
            $html = $update->json('components.0.effects.html');
            $this->assertStringContainsString('action="'.$prefix.'/holiday-packages"', $html);
            if ($step === 0) {
                $this->assertStringContainsString($prefix.'/holiday-packages/'.$package->slug, $html);
            } else {
                $this->assertStringNotContainsString('/holiday-packages/'.$package->slug, $html);
            }
        }
    }
}
