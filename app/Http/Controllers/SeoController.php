<?php

namespace App\Http\Controllers;

use App\Models\HolidayPackage;
use App\Support\LocalizedRoute;
use App\Support\Seo;
use Illuminate\Http\Response;
use XMLWriter;

class SeoController extends Controller
{
    public function sitemap(): Response
    {
        $xml = new XMLWriter;
        $xml->openMemory();
        $xml->startDocument('1.0', 'UTF-8');
        $xml->startElementNS(null, 'urlset', 'http://www.sitemaps.org/schemas/sitemap/0.9');
        $xml->writeAttribute('xmlns:xhtml', 'http://www.w3.org/1999/xhtml');
        $write = function (string $name, array $parameters = [], ?string $modified = null) use ($xml): void {
            foreach (array_keys(LocalizedRoute::LOCALES) as $locale) {
                $xml->startElement('url');
                $xml->writeElement('loc', LocalizedRoute::absoluteUrl($name, $parameters, $locale));
                if ($modified) {
                    $xml->writeElement('lastmod', $modified);
                }
                foreach (['en', 'de', 'x-default'] as $alternate) {
                    $xml->startElement('xhtml:link');
                    $xml->writeAttribute('rel', 'alternate');
                    $xml->writeAttribute('hreflang', $alternate);
                    $xml->writeAttribute('href', LocalizedRoute::absoluteUrl($name, $parameters, $alternate === 'x-default' ? 'en' : $alternate));
                    $xml->endElement();
                }
                $xml->endElement();
            }
        };
        foreach (Seo::SITEMAP_PAGES as $name) {
            $write($name);
        }
        // A reviewable sitemap is available on staging; robots does not advertise it until release.
        foreach (HolidayPackage::published()->ordered()->select(['id', 'slug', 'updated_at'])->cursor() as $package) {
            $write('packages.show', ['slug' => $package->slug], $package->updated_at?->toAtomString());
        }
        $xml->endElement();
        $xml->endDocument();

        return response($xml->outputMemory(), 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
    }

    public function robots(): Response
    {
        $body = "User-agent: *\n";
        $body .= Seo::indexingEnabled()
            ? "Disallow: /admin\nDisallow: /livewire\nDisallow: /up\nSitemap: ".Seo::absolutePath('/sitemap.xml')."\n"
            : "Disallow: /\n";

        return response($body, 200, ['Content-Type' => 'text/plain; charset=UTF-8']);
    }
}
