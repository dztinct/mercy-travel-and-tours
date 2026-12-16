<?php

namespace Tests\Feature;

use App\Filament\Pages\Auth\Login;
use App\Filament\Resources\HolidayPackages\HolidayPackageResource;
use App\Filament\Resources\HolidayPackages\Pages\EditHolidayPackage;
use App\Models\HolidayPackage;
use App\Models\User;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Gate;
use Livewire\Livewire;
use Tests\TestCase;

class AdminAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Filament::setCurrentPanel(Filament::getPanel('admin'));
    }

    public function test_guests_are_redirected_and_non_admins_are_forbidden(): void
    {
        $package = HolidayPackage::factory()->create();
        $paths = ['/admin', '/admin/holiday-packages', '/admin/holiday-packages/create', '/admin/holiday-packages/'.$package->id, '/admin/holiday-packages/'.$package->id.'/edit'];
        foreach ($paths as $path) {
            $this->get($path)->assertRedirect('/admin/login');
        }

        $this->actingAs(User::factory()->create());
        foreach ($paths as $path) {
            $this->get($path)->assertForbidden();
        }
    }

    public function test_native_login_rejects_non_admin_even_with_correct_password(): void
    {
        $user = User::factory()->create();
        Livewire::test(Login::class)->fillForm(['email' => $user->email, 'password' => 'password'])
            ->call('authenticate')->assertHasFormErrors(['email']);
        $this->assertGuest();
    }

    public function test_native_login_accepts_an_admin_and_rejects_an_incorrect_password(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        Livewire::test(Login::class)->fillForm(['email' => $admin->email, 'password' => 'incorrect'])
            ->call('authenticate')->assertHasFormErrors(['email']);
        $this->assertGuest();
        Livewire::test(Login::class)->fillForm(['email' => $admin->email, 'password' => 'password'])
            ->call('authenticate')->assertHasNoFormErrors()->assertRedirect('/admin');
        $this->assertAuthenticatedAs($admin);
    }

    public function test_administrator_pages_render_using_only_the_package_resource(): void
    {
        $package = HolidayPackage::factory()->create();
        $this->actingAs(User::factory()->create(['is_admin' => true]));
        foreach (['/admin', '/admin/holiday-packages', '/admin/holiday-packages/create', '/admin/holiday-packages/'.$package->id, '/admin/holiday-packages/'.$package->id.'/edit'] as $path) {
            $this->get($path)->assertOk();
        }
        $this->assertSame([HolidayPackageResource::class], array_values(Filament::getPanel('admin')->getResources()));
    }

    public function test_policies_deny_all_management_to_non_admins_and_allow_administrators(): void
    {
        $package = HolidayPackage::factory()->create();
        $ordinary = User::factory()->create();
        $admin = User::factory()->create(['is_admin' => true]);
        foreach (['viewAny', 'create', 'deleteAny', 'restoreAny', 'forceDeleteAny', 'reorder'] as $ability) {
            $this->assertFalse(Gate::forUser($ordinary)->allows($ability, HolidayPackage::class));
            $this->assertTrue(Gate::forUser($admin)->allows($ability, HolidayPackage::class));
        }
        foreach (['view', 'update', 'delete', 'publish', 'unpublish', 'feature'] as $ability) {
            $this->assertFalse(Gate::forUser($ordinary)->allows($ability, $package));
            $this->assertTrue(Gate::forUser($admin)->allows($ability, $package));
        }
        $package->delete();
        foreach (['restore', 'forceDelete'] as $ability) {
            $this->assertFalse(Gate::forUser($ordinary)->allows($ability, $package));
            $this->assertTrue(Gate::forUser($admin)->allows($ability, $package));
        }
        $this->assertFalse(Gate::forUser($admin)->allows('publish', $package));
    }

    public function test_revoked_administrator_cannot_save_an_existing_livewire_page(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $package = HolidayPackage::factory()->create();
        $this->actingAs($admin);
        $component = Livewire::test(EditHolidayPackage::class, ['record' => $package->id]);
        $admin->forceFill(['is_admin' => false])->save();
        $component->call('save')->assertForbidden();
    }

    public function test_only_trusted_cli_can_promote_an_existing_account(): void
    {
        $user = User::factory()->create();
        $this->artisan('mercy:authorize-admin', ['email' => $user->email])->assertSuccessful();
        $this->assertTrue($user->fresh()->is_admin);
        $this->artisan('mercy:authorize-admin', ['email' => 'missing@example.test'])->assertFailed();
        $this->assertSame(1, User::count());
    }

    public function test_cms_uses_the_brand_name_and_local_fonts_and_avatar(): void
    {
        $this->assertSame('image/png', mime_content_type(public_path('images/brand/logo.png')));
        foreach (['en', 'de'] as $locale) {
            app()->setLocale($locale);
            $this->get('/admin/login')->assertOk()->assertSee('/images/brand/logo.png', false)
                ->assertDontSee('/images/brand/logo.svg', false)
                ->assertSeeInOrder(['class="mercy-login-visual"', 'class="mercy-login-main"'], false)
                ->assertSee('/images/hero/amalfi-coast-desktop.webp', false)
                ->assertSee('/images/hero/amalfi-coast-mobile.webp', false)
                ->assertSee(__('home.hero.heading', [], $locale))
                ->assertSee(__('common.illustrative_image', [], $locale))
                ->assertSee('wire:submit="authenticate"', false);
        }
        app()->setLocale('en');
        $this->actingAs(User::factory()->create(['is_admin' => true]));
        $response = $this->get('/admin');
        $response->assertOk()->assertSee('Mercy Travel &amp; Tours', escape: false)
            ->assertSee('/images/brand/logo.png', false)->assertDontSee('/images/brand/logo.svg', false)
            ->assertSee('height: 3.5rem', false)->assertDontSee('mercy-login-visual', false)
            ->assertDontSee('https://ui-avatars.com', escape: false)
            ->assertDontSee('https://fonts.bunny.net', escape: false);
    }
}
