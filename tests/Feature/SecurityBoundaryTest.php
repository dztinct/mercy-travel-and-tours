<?php

namespace Tests\Feature;

use App\Filament\Resources\HolidayPackages\Pages\EditHolidayPackage;
use App\Models\HolidayPackage;
use App\Models\User;
use Filament\Auth\Pages\Login;
use Filament\Facades\Filament;
use Illuminate\Auth\Events\Attempting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\URL;
use Livewire\Features\SupportFileUploads\FileUploadConfiguration;
use Livewire\Livewire;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class SecurityBoundaryTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Livewire::flushState();
        $this->withoutVite();
        Storage::fake('local');
        Storage::fake('public');
        Storage::fake(FileUploadConfiguration::disk());
    }

    public static function unauthorizedActors(): array
    {
        return [['guest'], ['non-admin'], ['revoked-admin']];
    }

    #[DataProvider('unauthorizedActors')]
    public function test_valid_temporary_upload_signature_does_not_replace_current_admin_authorization(string $actor): void
    {
        // Model an unexpired URL originally issued to an administrator, then replayed.
        $url = URL::temporarySignedRoute('livewire.upload-file', now()->addMinute(), absolute: false);
        $this->become($actor);
        $this->post($url, ['files' => [UploadedFile::fake()->image('fixture.jpg')]], ['Accept' => 'application/json'])
            ->assertForbidden();
        $this->assertSame([], FileUploadConfiguration::storage()->allFiles());
        $this->assertSame([], Storage::disk('public')->allFiles());
    }

    public function test_admin_upload_still_requires_a_valid_signature_and_raster_validation(): void
    {
        $this->actingAs(User::factory()->create(['is_admin' => true]));
        $url = URL::temporarySignedRoute('livewire.upload-file', now()->addMinute(), absolute: false);
        $this->post($url, ['files' => [UploadedFile::fake()->createWithContent('shell.php', '<?php echo "fixture";')]], ['Accept' => 'application/json'])
            ->assertUnprocessable()->assertJsonValidationErrors('files.0');
        $this->assertSame([], FileUploadConfiguration::storage()->allFiles());
        $this->post($url, ['files' => [UploadedFile::fake()->image('fixture.webp', 400, 300)]], ['Accept' => 'application/json'])
            ->assertOk()->assertJsonCount(1, 'paths');
        $stored = FileUploadConfiguration::storage()->allFiles('livewire-tmp');
        $this->assertNotEmpty($stored);
        $this->assertSame([], Storage::disk('public')->allFiles());
        $expired = URL::temporarySignedRoute('livewire.upload-file', now()->subMinute(), absolute: false);
        $this->post($expired, ['files' => [UploadedFile::fake()->image('expired.jpg')]], ['Accept' => 'application/json'])->assertUnauthorized();
        $this->assertSame($stored, FileUploadConfiguration::storage()->allFiles('livewire-tmp'));
    }

    #[DataProvider('unauthorizedActors')]
    public function test_real_signed_cms_snapshot_cannot_be_saved_after_access_is_lost(string $actor): void
    {
        $package = HolidayPackage::factory()->create();
        $before = $package->fresh()->getRawOriginal();
        $this->actingAs(User::factory()->create(['is_admin' => true]));
        $html = $this->get('/admin/holiday-packages/'.$package->id.'/edit')->assertOk()->getContent();
        $snapshot = $this->snapshot($html, EditHolidayPackage::class);
        $this->become($actor);
        Livewire::flushState();
        $response = $this->postJson(Livewire::getUpdateUri(), ['components' => [[
            'snapshot' => $snapshot, 'updates' => ['data.translations.en.title' => 'Unauthorized change'],
            'calls' => [['path' => '', 'method' => 'save', 'params' => []]],
        ]]], ['X-Livewire' => 'true']);
        $actor === 'guest' ? $response->assertUnauthorized() : $response->assertForbidden();
        $this->assertSame($before, $package->fresh()->getRawOriginal());
    }

    public function test_native_csrf_middleware_rejects_missing_and_invalid_tokens_and_accepts_valid_livewire_update(): void
    {
        $token = str_repeat('t', 40);
        $initial = $this->withSession(['_token' => $token])->get('/de/holiday-packages')->assertOk();
        $payload = ['components' => [[
            'snapshot' => $this->snapshot($initial->getContent(), 'holiday-package-listing'),
            'updates' => [], 'calls' => [],
        ]]];
        // Native Laravel skips CSRF in the testing environment. Re-enable it without changing the DB.
        $this->app->instance('env', 'local');
        try {
            foreach ([[], ['X-CSRF-TOKEN' => 'invalid']] as $headers) {
                Livewire::flushState();
                $this->postJson(Livewire::getUpdateUri(), $payload, ['X-Livewire' => 'true', 'Sec-Fetch-Site' => 'cross-site', ...$headers])
                    ->assertStatus(419)->assertHeader('X-Robots-Tag', 'noindex, nofollow');
            }
            Livewire::flushState();
            $this->postJson(Livewire::getUpdateUri(), $payload, ['X-Livewire' => 'true', 'X-CSRF-TOKEN' => $token])
                ->assertOk();
            $this->assertSame('sqlite', DB::connection()->getDriverName());
            $this->assertSame(':memory:', DB::connection()->getDatabaseName());
        } finally {
            $this->app->instance('env', 'testing');
        }
    }

    public function test_admin_logout_requires_csrf_and_valid_logout_ends_authentication(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $this->actingAs($admin);
        $token = str_repeat('s', 40);
        $this->withSession(['_token' => $token]);
        $this->app->instance('env', 'local');
        try {
            $this->post('/admin/logout')->assertStatus(419);
            $this->assertAuthenticatedAs($admin);
            $this->post('/admin/logout', ['_token' => $token])->assertRedirect();
            $this->assertGuest();
        } finally {
            $this->app->instance('env', 'testing');
        }
    }

    public function test_native_login_throttles_repeated_password_attempts(): void
    {
        Filament::setCurrentPanel(Filament::getPanel('admin'));
        $admin = User::factory()->create(['is_admin' => true]);
        $attempts = 0;
        Event::listen(Attempting::class, function () use (&$attempts): void {
            $attempts++;
        });
        $login = Livewire::test(Login::class)
            ->fillForm(['email' => $admin->email, 'password' => 'incorrect']);
        for ($index = 0; $index < 6; $index++) {
            $login->call('authenticate');
        }
        $this->assertSame(5, $attempts);
        $login->fillForm(['password' => 'password'])->call('authenticate');
        $this->assertSame(5, $attempts);
        $this->assertGuest();
    }

    public function test_enquiry_routes_never_write_or_accept_personal_data_submission(): void
    {
        $package = HolidayPackage::factory()->published()->create();
        $queries = [];
        DB::listen(function ($query) use (&$queries): void {
            $queries[] = $query->sql;
        });
        foreach (['/booking-enquiry', '/de/booking-enquiry'] as $path) {
            $this->get($path.'?package='.$package->slug.'&name=private-fixture')->assertOk()->assertDontSee('private-fixture');
            foreach (['POST', 'PUT', 'PATCH', 'DELETE'] as $method) {
                $this->json($method, $path, ['name' => 'Private fixture', 'message' => 'Not submitted'])->assertStatus(405);
            }
        }
        foreach ($queries as $sql) {
            $this->assertMatchesRegularExpression('/^select\b/i', ltrim($sql));
        }
        $this->assertDatabaseCount('holiday_packages', 1);
        $this->assertDatabaseCount('users', 0);
    }

    private function become(string $actor): void
    {
        $this->app['auth']->guard()->logout();
        if ($actor !== 'guest') {
            $user = User::factory()->create(['is_admin' => $actor === 'revoked-admin']);
            $this->actingAs($user);
            if ($actor === 'revoked-admin') {
                $user->forceFill(['is_admin' => false])->save();
            }
        }
    }

    private function snapshot(string $html, string $component): string
    {
        preg_match_all('/wire:snapshot="([^"]+)"/', $html, $matches);
        foreach ($matches[1] as $encoded) {
            $snapshot = html_entity_decode($encoded, ENT_QUOTES);
            if (str_contains(json_decode($snapshot, true)['memo']['name'], $component)) {
                return $snapshot;
            }
        }
        $this->fail('Expected component snapshot: '.$component);
    }
}
