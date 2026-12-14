<?php

namespace Tests\Feature;

use App\Support\LocalizedRoute;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Validator;
use Tests\TestCase;

class TranslationParityTest extends TestCase
{
    public function test_all_translation_files_keys_shapes_and_placeholders_match(): void
    {
        $names = fn (string $locale): array => collect(File::files(lang_path($locale)))
            ->map(fn ($file) => $file->getFilename())->sort()->values()->all();

        $this->assertEqualsCanonicalizing(['en', 'de'], array_map('basename', File::directories(lang_path())));
        $this->assertSame($names('en'), $names('de'));

        foreach ($names('en') as $file) {
            $en = Arr::dot(require lang_path('en/'.$file));
            $de = Arr::dot(require lang_path('de/'.$file));
            $this->assertSame(array_keys($en), array_keys($de), $file.' keys');

            foreach ($en as $key => $value) {
                $this->assertSame(get_debug_type($value), get_debug_type($de[$key]), $file.':'.$key.' type');

                if (is_string($value)) {
                    $this->assertNotSame('', trim($value), $file.':'.$key.' English');
                    $this->assertNotSame('', trim($de[$key]), $file.':'.$key.' Deutsch');
                    preg_match_all('/:\w+|\{\w+\}/u', $value, $enTokens);
                    preg_match_all('/:\w+|\{\w+\}/u', $de[$key], $deTokens);
                    $this->assertEqualsCanonicalizing($enTokens[0], $deTokens[0], $file.':'.$key.' placeholders');
                }
            }
        }
    }

    public function test_required_groups_services_and_exact_founder_copy_are_available(): void
    {
        foreach (['en', 'de'] as $locale) {
            foreach (['navigation', 'common', 'home', 'services', 'about', 'contact', 'packages', 'enquiry', 'faq', 'footer', 'legal', 'seo'] as $group) {
                $this->assertIsArray(trans($group, locale: $locale));
            }
            $this->assertSame(array_slice(LocalizedRoute::SERVICES, 1), array_keys(trans('services.items', locale: $locale)));
            $this->assertCount(9, trans('faq.items', locale: $locale));
        }

        preg_match('/### Meet Mercy Abumhenre\R(.+?)\R### Mission/s', File::get(base_path('docs/CONTENT_EN.md')), $match);
        $this->assertSame(trim($match[1]), implode("\n\n", trans('about.founder.paragraphs', locale: 'en')));
        $this->assertStringNotContainsString('Use the six', trans('home.services.description', locale: 'en'));
        $this->assertStringContainsString('Sie', trans('enquiry.privacy_notice', locale: 'de'));
    }

    public function test_german_validation_pagination_and_auth_messages_are_translated(): void
    {
        app()->setLocale('de');
        $validator = Validator::make(['email' => 'invalid'], ['email' => ['required', 'email']]);

        $this->assertSame('Das Feld email muss eine gültige E-Mail-Adresse enthalten.', $validator->errors()->first('email'));
        $this->assertSame('&laquo; Zurück', __('pagination.previous'));
        $this->assertStringStartsWith('Diese Zugangsdaten', __('auth.failed'));
    }
}
