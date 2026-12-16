<?php

namespace Tests\Feature;

use App\Filament\Resources\HolidayPackages\Pages\CreateHolidayPackage;
use App\Filament\Resources\HolidayPackages\Pages\EditHolidayPackage;
use App\Filament\Resources\HolidayPackages\Pages\ViewHolidayPackage;
use App\Filament\Resources\HolidayPackages\Schemas\HolidayPackageForm;
use App\Models\HolidayPackage;
use App\Models\User;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Features\SupportFileUploads\FileUploadConfiguration;
use Livewire\Livewire;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class HolidayPackageUploadsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Filament::setCurrentPanel(Filament::getPanel('admin'));
        $this->actingAs(User::factory()->create(['is_admin' => true]));
        Storage::fake('public');
    }

    private function state(array $extra = []): array
    {
        return array_replace_recursive([
            'category' => 'educational_travel', 'status' => 'draft', 'price_type' => 'on_request', 'sort_order' => 0,
            'translations' => [
                'en' => ['title' => 'School travel', 'short_description' => 'English summary', 'overview' => 'English overview'],
                'de' => ['title' => 'Schulreise', 'short_description' => 'Deutsche Zusammenfassung', 'overview' => 'Deutscher Überblick'],
            ],
        ], $extra);
    }

    public function test_valid_cover_uploads_use_generated_names_on_the_public_disk(): void
    {
        Livewire::test(CreateHolidayPackage::class)->fillForm($this->state(['cover_image' => UploadedFile::fake()->image('client-photo.jpg', 640, 480)]))
            ->call('create')->assertHasNoFormErrors();
        $path = HolidayPackage::sole()->cover_image;
        $this->assertStringStartsWith('holiday-packages/covers/', $path);
        $this->assertStringNotContainsString('client-photo', $path);
        Storage::disk('public')->assertExists($path);
    }

    public function test_temporary_uploads_are_private_before_the_record_is_saved(): void
    {
        Livewire::test(CreateHolidayPackage::class)->fillForm($this->state())
            ->set('data.cover_image', UploadedFile::fake()->image('pending.jpg'))->assertHasNoErrors();
        $this->assertSame([], Storage::disk('public')->allFiles());
        $this->assertNotEmpty(FileUploadConfiguration::storage()->allFiles('livewire-tmp'));
        $this->assertSame('local', config('livewire.temporary_file_upload.disk'));
        $this->assertSame(storage_path('app/private'), config('filesystems.disks.local.root'));
        $this->assertSame(0, HolidayPackage::count());
    }

    public function test_saved_cover_previews_stay_on_the_local_site_when_the_canonical_domain_is_production(): void
    {
        config(['app.url' => 'https://mercytravelsandtours.com']);
        // Storage::fake omits the real disk's URL unless it is carried over explicitly.
        Storage::fake('public', ['url' => config('filesystems.disks.public.url')]);
        $path = UploadedFile::fake()->image('preview.jpg', 640, 480)
            ->storeAs('holiday-packages/covers', 'preview.jpg', 'public');
        $preview = HolidayPackageForm::imageUpload('cover_image', 'covers')->getUploadedFile($path, null);

        $this->assertSame('/storage/'.$path, $preview['url']);
        $this->assertSame('image/jpeg', $preview['type']);

        $package = HolidayPackage::factory()->published()->create([
            'cover_image' => $path, 'cover_image_alt' => ['en' => 'Example cover', 'de' => 'Beispielbild'],
        ]);
        foreach (['http://localhost:8000', 'http://mercy-travel-tours.test'] as $origin) {
            foreach (['', '/de'] as $prefix) {
                $this->get($origin.$prefix.'/holiday-packages/'.$package->slug)->assertOk()
                    ->assertSee('src="/storage/'.$path.'"', false)
                    ->assertSee('property="og:image" content="https://mercytravelsandtours.com/storage/'.$path.'"', false);
            }
        }
    }

    #[DataProvider('unsafeFiles')]
    public function test_disallowed_or_spoofed_files_are_rejected(string $kind): void
    {
        $file = match ($kind) {
            'svg' => UploadedFile::fake()->createWithContent('image.svg', '<svg xmlns="http://www.w3.org/2000/svg"></svg>'),
            'executable' => UploadedFile::fake()->createWithContent('shell.php', '<?php echo 1;'),
            'fake-jpeg' => UploadedFile::fake()->createWithContent('fake.jpg', 'This is plain text, not JPEG data.'),
            'executable-extension' => UploadedFile::fake()->image('image.php', 640, 480),
            'oversized' => UploadedFile::fake()->image('large.jpg', 640, 480)->size(6000),
        };
        Livewire::test(CreateHolidayPackage::class)->fillForm($this->state())
            ->set('data.cover_image', $file)->assertHasFormErrors(['cover_image']);
        $this->assertSame(0, HolidayPackage::count());
        $this->assertSame([], Storage::disk('public')->allFiles());
    }

    public static function unsafeFiles(): array
    {
        return array_map(fn ($kind) => [$kind], ['svg', 'executable', 'fake-jpeg', 'executable-extension', 'oversized']);
    }

    public function test_gallery_upload_mapping_and_edit_hydration_preserve_bilingual_alt_text(): void
    {
        Livewire::test(CreateHolidayPackage::class)->fillForm($this->state(['gallery_images' => [[
            'path' => [UploadedFile::fake()->image('gallery.png', 400, 300)],
            'alt' => ['en' => 'Museum architecture', 'de' => 'Museumsarchitektur'],
        ]]]))->call('create')->assertHasNoFormErrors();
        $package = HolidayPackage::sole();
        $image = $package->gallery_images[0];
        $this->assertStringStartsWith('holiday-packages/gallery/', $image['path']);
        $this->assertSame(['en' => 'Museum architecture', 'de' => 'Museumsarchitektur'], $image['alt']);
        Storage::disk('public')->assertExists($image['path']);
        Livewire::test(EditHolidayPackage::class, ['record' => $package->id])->call('save')->assertHasNoFormErrors();
        $this->assertSame($image, $package->fresh()->gallery_images[0]);
    }

    public function test_publishing_with_a_cover_requires_alt_text_in_both_languages(): void
    {
        Livewire::test(CreateHolidayPackage::class)->fillForm($this->state([
            'status' => 'published', 'cover_image' => UploadedFile::fake()->image('cover.jpg'),
            'translations' => ['en' => ['cover_image_alt' => 'Museum']],
        ]))->call('create')->assertHasFormErrors(['translations.de.cover_image_alt' => 'required']);
        $this->assertSame(0, HolidayPackage::published()->count());
    }

    public function test_forged_existing_cover_and_gallery_paths_are_rejected(): void
    {
        $cover = UploadedFile::fake()->image('source.jpg')->storeAs('holiday-packages/covers', 'source.jpg', 'public');
        $gallery = UploadedFile::fake()->image('source.jpg')->storeAs('holiday-packages/gallery', 'source.jpg', 'public');
        HolidayPackage::factory()->create(['cover_image' => $cover, 'gallery_images' => [['path' => $gallery, 'alt' => ['en' => 'A', 'de' => 'B']]]]);
        Livewire::test(CreateHolidayPackage::class)->fillForm($this->state(['cover_image' => [$cover]]))
            ->call('create')->assertHasFormErrors(['cover_image']);
        Livewire::test(CreateHolidayPackage::class)->fillForm($this->state(['gallery_images' => [['path' => [$gallery]]]]))
            ->call('create')->assertHasFormErrors();
        $this->assertSame(1, HolidayPackage::count());
    }

    public function test_published_form_accepts_valid_cover_and_gallery_descriptions(): void
    {
        Livewire::test(CreateHolidayPackage::class)->fillForm($this->state([
            'status' => 'published', 'cover_image' => UploadedFile::fake()->image('cover.webp', 640, 480),
            'translations' => ['en' => ['cover_image_alt' => 'Museum'], 'de' => ['cover_image_alt' => 'Museum']],
            'gallery_images' => [['path' => [UploadedFile::fake()->image('gallery.png')], 'alt' => ['en' => 'Gallery architecture', 'de' => 'Galeriearchitektur']]],
        ]))->call('create')->assertHasNoFormErrors();
        $this->assertSame(1, HolidayPackage::published()->count());
        Livewire::test(ViewHolidayPackage::class, ['record' => HolidayPackage::sole()->id])
            ->assertSee('alt="Museum"', escape: false)
            ->assertSee('alt="Gallery architecture"', escape: false);
    }
}
