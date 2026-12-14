<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;
use RuntimeException;
use Tests\TestCase;

class PrivateFilesTest extends TestCase
{
    public function test_private_reference_copies_and_application_secrets_are_absent_from_public_roots(): void
    {
        $references = [];
        // Private references are deliberately absent from clean source checkouts.
        foreach (is_dir(base_path('docs/client-assets')) ? File::files(base_path('docs/client-assets')) : [] as $file) {
            $references[$file->getSize()][] = hash_file('sha256', $file->getPathname());
        }
        $files = File::allFiles(public_path());
        // Explicitly include the public storage symlink target; do not follow other private symlinks.
        foreach (Storage::disk('public')->allFiles() as $path) {
            $files[] = new \SplFileInfo(Storage::disk('public')->path($path));
        }
        foreach ($files as $file) {
            $name = $file->getFilename();
            $this->assertDoesNotMatchRegularExpression('/^(?:\.env(?:\..*)?|auth\.json|composer\.(?:json|lock)|.*\.(?:key|pem|sqlite|sql))$/i', $name, 'Private artifact in public files: '.$name);
            foreach ($references[$file->getSize()] ?? [] as $hash) {
                $this->assertNotSame($hash, hash_file('sha256', $file->getPathname()), 'A private reference was copied into public storage.');
            }
        }
        if (is_link(public_path('storage'))) {
            $this->assertSame(realpath(storage_path('app/public')), realpath(public_path('storage')));
        }
        $this->assertDirectoryDoesNotExist(public_path('docs/client-assets'));
        $this->assertDirectoryDoesNotExist(public_path('storage/docs/client-assets'));
    }

    public function test_source_configuration_and_private_storage_have_no_download_routes(): void
    {
        foreach (['/.env.production', '/.git/config', '/composer.json', '/composer.lock', '/database/database.sqlite',
            '/storage/logs/laravel.log', '/storage/app/private/livewire-tmp/fixture.jpg', '/storage/../.env',
            '/config/mercy-travel.php', '/vendor/autoload.php', '/AGENTS.md'] as $path) {
            $response = $this->get($path)->assertHeader('X-Robots-Tag', 'noindex, nofollow');
            $this->assertContains($response->status(), [403, 404], $path);
        }
    }

    public function test_disabled_debug_responses_do_not_expose_internal_exception_details(): void
    {
        config(['app.debug' => false]);
        Route::middleware('web')->get('/stage14-test-failure', fn () => throw new RuntimeException('Internal fixture detail'));
        $this->get('/stage14-test-failure')->assertStatus(500)->assertDontSee('Internal fixture detail')
            ->assertDontSee(base_path())->assertHeader('X-Robots-Tag', 'noindex, nofollow');
    }
}
