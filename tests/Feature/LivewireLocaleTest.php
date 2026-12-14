<?php

namespace Tests\Feature;

use App\Http\Middleware\SetLocale;
use Illuminate\Support\Facades\Route;
use Livewire\Livewire;
use Livewire\Mechanisms\HandleComponents\CorruptComponentPayloadException;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\Fixtures\LocaleProbe;
use Tests\TestCase;

class LivewireLocaleTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Livewire::flushState();
        Livewire::component('locale-probe', LocaleProbe::class);

        foreach (['en' => '', 'de' => '/de'] as $locale => $prefix) {
            // Render a test-only component through the actual public route contract.
            Route::middleware(['web', 'locale'])->name($locale.'.contact')
                ->get($prefix.'/contact', fn () => Livewire::mount('locale-probe'));
        }
    }

    protected function tearDown(): void
    {
        Livewire::flushState();

        parent::tearDown();
    }

    public static function locales(): array
    {
        return [['en', '', 'Contact Us'], ['de', '/de', 'Kontakt aufnehmen']];
    }

    #[DataProvider('locales')]
    public function test_real_livewire_updates_keep_the_url_locale_and_replay_middleware(string $locale, string $prefix, string $label): void
    {
        $opposite = $locale === 'de' ? 'en' : 'de';
        $initial = $this->withSession(['locale' => $opposite])->get($prefix.'/contact');
        $initial->assertOk()->assertSee('locale:'.$locale)->assertSee('label:'.$label);
        preg_match('/wire:snapshot="([^"]+)"/', $initial->getContent(), $match);
        $snapshot = html_entity_decode($match[1], ENT_QUOTES);
        $this->assertSame($locale, json_decode($snapshot, true)['memo']['locale']);
        $this->assertContains(SetLocale::class, Livewire::getPersistentMiddleware());

        for ($count = 1; $count <= 2; $count++) {
            // Match Livewire's testing helpers: each HTTP request has fresh runtime state.
            Livewire::flushState();
            app()->setLocale($opposite);
            $response = $this->postJson(Livewire::getUpdateUri(), [
                'components' => [[
                    'snapshot' => $snapshot,
                    'updates' => [],
                    'calls' => [['path' => '', 'method' => 'increment', 'params' => []]],
                ]],
            ], ['X-Livewire' => 'true']);

            $response->assertOk();
            $component = $response->json('components.0');
            $snapshot = $component['snapshot'];
            $this->assertSame($locale, json_decode($snapshot, true)['memo']['locale']);
            $this->assertStringContainsString('locale:'.$locale, $component['effects']['html']);
            $this->assertStringContainsString('label:'.$label, $component['effects']['html']);
            $this->assertStringContainsString('route:contact', $component['effects']['html']);
            $this->assertStringContainsString('href="/contact"', $component['effects']['html']);
            $this->assertStringContainsString('href="/de/contact"', $component['effects']['html']);
            $this->assertStringContainsString('updates:'.$count, $component['effects']['html']);
        }
    }

    public function test_livewire_rejects_tampered_locale_snapshots(): void
    {
        $initial = $this->get('/de/contact')->assertOk();
        preg_match('/wire:snapshot="([^"]+)"/', $initial->getContent(), $match);
        $snapshot = json_decode(html_entity_decode($match[1], ENT_QUOTES), true);
        $snapshot['memo']['locale'] = 'fr';

        $this->withoutExceptionHandling()->expectException(CorruptComponentPayloadException::class);
        $this->postJson(Livewire::getUpdateUri(), [
            'components' => [[
                'snapshot' => json_encode($snapshot), 'updates' => [], 'calls' => [],
            ]],
        ], ['X-Livewire' => 'true']);
    }
}
