<?php

namespace Tests\Feature;

use App\Models\HolidayPackage;
use App\Support\LocalizedRoute;
use DOMDocument;
use DOMXPath;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use Livewire\Livewire;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class PublicNavigationTest extends TestCase
{
    use RefreshDatabase;

    public static function locales(): array
    {
        return [['en'], ['de']];
    }

    #[DataProvider('locales')]
    public function test_navigation_and_footer_links_resolve_in_their_locale_on_every_public_page(string $locale): void
    {
        $this->withoutVite();
        $package = HolidayPackage::factory()->published()->create();
        $links = [];
        foreach (LocalizedRoute::NAMES as $name) {
            Livewire::flushState();
            $parameters = $name === 'packages.show' ? ['slug' => $package->slug] : [];
            $html = $this->get(LocalizedRoute::url($name, $parameters, $locale))->assertOk()->getContent();
            $document = new DOMDocument;
            @$document->loadHTML('<?xml encoding="UTF-8">'.$html);
            $xpath = new DOMXPath($document);
            foreach ($xpath->query('//header//a[starts-with(@href,"/")] | //footer//a[starts-with(@href,"/")]') as $link) {
                $href = $link->getAttribute('href');
                $this->assertStringNotContainsString('//', $href);
                $route = $this->app['router']->getRoutes()->match(Request::create($href));
                $isLanguageLink = $xpath->query('ancestor::nav[@data-language-switcher]', $link)->length > 0;
                $target = $isLanguageLink ? $link->getAttribute('lang') : $locale;
                $this->assertStringStartsWith($target.'.', $route->getName(), $href);
                parse_str(parse_url($href, PHP_URL_QUERY) ?? '', $query);
                if (isset($query['service'])) {
                    $this->assertContains($query['service'], LocalizedRoute::SERVICES);
                }
                $links[$href] = true;
            }
        }
        foreach (array_keys($links) as $href) {
            Livewire::flushState();
            $this->get($href)->assertOk();
        }
    }

    #[DataProvider('locales')]
    public function test_missing_package_has_a_localized_nonindexable_404(string $locale): void
    {
        $this->withoutVite();
        $this->get(LocalizedRoute::url('packages.show', ['slug' => 'missing-stage14-fixture'], $locale))
            ->assertNotFound()->assertSee('<html lang="'.$locale.'"', false)
            ->assertHeader('X-Robots-Tag', 'noindex, nofollow')->assertDontSee('rel="canonical"', false);
    }
}
