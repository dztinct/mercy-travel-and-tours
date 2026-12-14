<?php

namespace Tests\Feature;

use App\Models\HolidayPackage;
use App\Support\HolidayPackageImages;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use RuntimeException;
use Tests\TestCase;

class HolidayPackageImageCleanupTest extends TestCase
{
    // Real test transactions, rather than a wrapping transaction, exercise after-commit behavior.
    use DatabaseMigrations;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
    }

    private function image(string $name, string $directory = 'covers'): string
    {
        $path = 'holiday-packages/'.$directory.'/'.$name.'.jpg';
        Storage::disk('public')->put($path, 'test image data');

        return $path;
    }

    public function test_replacement_removes_unreferenced_images_only_after_commit(): void
    {
        $old = $this->image('old');
        $new = $this->image('new');
        $package = HolidayPackage::factory()->create(['cover_image' => $old]);
        DB::transaction(function () use ($package, $old, $new): void {
            $package->update(['cover_image' => $new]);
            Storage::disk('public')->assertExists($old);
            Storage::disk('public')->assertExists($new);
        });
        Storage::disk('public')->assertMissing($old);
        Storage::disk('public')->assertExists($new);
    }

    public function test_failed_transaction_preserves_original_file_and_reference(): void
    {
        $old = $this->image('old');
        $new = $this->image('new');
        $package = HolidayPackage::factory()->create(['cover_image' => $old]);
        try {
            DB::transaction(function () use ($package, $new): void {
                $package->update(['cover_image' => $new]);
                throw new RuntimeException('Simulated failed save');
            });
        } catch (RuntimeException) {
        }
        $this->assertSame($old, $package->fresh()->cover_image);
        Storage::disk('public')->assertExists([$old, $new]);
    }

    public function test_soft_deletion_and_shared_references_preserve_images(): void
    {
        $shared = $this->image('shared');
        $new = $this->image('new');
        $first = HolidayPackage::factory()->create(['cover_image' => $shared]);
        $second = HolidayPackage::factory()->create(['cover_image' => $shared]);
        $second->delete();
        $first->update(['cover_image' => $new]);
        Storage::disk('public')->assertExists($shared);
        $second->forceDelete();
        Storage::disk('public')->assertMissing($shared);
        Storage::disk('public')->assertExists($new);
    }

    public function test_gallery_removal_and_force_deletion_check_all_references(): void
    {
        $shared = $this->image('shared', 'gallery');
        $unique = $this->image('unique', 'gallery');
        $gallery = fn ($path) => ['path' => $path, 'alt' => ['en' => 'Image', 'de' => 'Bild']];
        $first = HolidayPackage::factory()->create(['gallery_images' => [$gallery($shared), $gallery($unique)]]);
        $second = HolidayPackage::factory()->create(['gallery_images' => [$gallery($shared)]]);
        $first->update(['gallery_images' => []]);
        Storage::disk('public')->assertExists($shared);
        Storage::disk('public')->assertMissing($unique);
        $second->delete();
        Storage::disk('public')->assertExists($shared);
        $second->forceDelete();
        Storage::disk('public')->assertMissing($shared);
    }

    public function test_cleanup_will_not_delete_paths_outside_owned_package_directories(): void
    {
        Storage::disk('public')->put('other/keep.jpg', 'data');
        $this->assertFalse(HolidayPackageImages::deleteIfOrphan('other/keep.jpg'));
        $this->assertFalse(HolidayPackageImages::deleteIfOrphan('holiday-packages/covers/../../other/keep.jpg'));
        Storage::disk('public')->assertExists('other/keep.jpg');
    }

    public function test_prune_defaults_to_report_and_preserves_recent_or_referenced_files(): void
    {
        $old = $this->image('old-orphan');
        $recent = $this->image('recent-orphan');
        $referenced = $this->image('referenced');
        HolidayPackage::factory()->create(['cover_image' => $referenced])->delete();
        foreach ([$old, $referenced] as $path) {
            touch(Storage::disk('public')->path($path), now()->subDays(2)->timestamp);
        }
        $this->artisan('mercy:prune-package-images')->assertSuccessful();
        Storage::disk('public')->assertExists([$old, $recent, $referenced]);
        $this->artisan('mercy:prune-package-images', ['--delete' => true])->assertSuccessful();
        Storage::disk('public')->assertMissing($old);
        Storage::disk('public')->assertExists([$recent, $referenced]);
    }
}
