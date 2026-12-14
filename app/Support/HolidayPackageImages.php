<?php

namespace App\Support;

use App\Models\HolidayPackage;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Throwable;

class HolidayPackageImages
{
    public const int MAX_KILOBYTES = 5120;

    public const array MIME_TYPES = ['image/jpeg', 'image/png', 'image/webp'];

    public static function paths(?HolidayPackage $package): array
    {
        if (! $package) {
            return [];
        }

        return array_values(array_unique(array_filter([
            $package->cover_image,
            ...array_column($package->gallery_images ?? [], 'path'),
        ], fn ($path) => is_string($path) && filled($path))));
    }

    public static function isSafePath(string $path): bool
    {
        return preg_match('~\Aholiday-packages/(covers|gallery)/[a-zA-Z0-9_-]+\.(jpg|jpeg|png|webp)\z~', $path) === 1;
    }

    public static function publicImage(mixed $path, mixed $alt): ?array
    {
        if (! is_string($path) || ! static::isSafePath($path) || ! is_string($alt) || trim($alt) === '') {
            return null;
        }

        try {
            $disk = Storage::disk('public');
            $dimensions = $disk->exists($path) ? @getimagesize($disk->path($path)) : false;
            if (! $dimensions || ! in_array($dimensions['mime'], self::MIME_TYPES, true)
                || $disk->size($path) > self::MAX_KILOBYTES * 1024
                || $dimensions[0] > 8000 || $dimensions[1] > 8000) {
                return null;
            }

            return ['url' => $disk->url($path), 'alt' => $alt, 'width' => $dimensions[0], 'height' => $dimensions[1]];
        } catch (Throwable $exception) {
            report($exception);

            return null;
        }
    }

    public static function validate(array $data): void
    {
        $paths = [];
        if (filled($data['cover_image'] ?? null)) {
            $paths['cover_image'] = [$data['cover_image'], 'covers'];
        }
        foreach ($data['gallery_images'] ?? [] as $index => $image) {
            $paths['gallery_images.'.$index.'.path'] = [$image['path'] ?? '', 'gallery'];
        }

        $disk = Storage::disk('public');
        $errors = [];
        foreach ($paths as $attribute => [$path, $directory]) {
            $valid = is_string($path) && static::isSafePath($path)
                && str_starts_with($path, 'holiday-packages/'.$directory.'/');

            if ($valid) {
                try {
                    $dimensions = $disk->exists($path) ? @getimagesize($disk->path($path)) : false;
                    $valid = $dimensions !== false
                        && in_array($disk->mimeType($path), self::MIME_TYPES, true)
                        && $disk->size($path) <= self::MAX_KILOBYTES * 1024
                        && $dimensions[0] <= 8000 && $dimensions[1] <= 8000;
                } catch (Throwable $exception) {
                    report($exception);
                    $valid = false;
                }
            }

            if (! $valid) {
                $errors[$attribute] = __('packages.cms.invalid_image');
            }
        }

        if ($errors !== []) {
            throw ValidationException::withMessages($errors);
        }
    }

    public static function isReferenced(string $path): bool
    {
        // Include trashed records, whose images must remain available for restoration.
        foreach (HolidayPackage::withTrashed()->select(['id', 'cover_image', 'gallery_images'])->cursor() as $package) {
            if (in_array($path, static::paths($package), true)) {
                return true;
            }
        }

        return false;
    }

    public static function deleteIfOrphan(string $path): bool
    {
        if (! static::isSafePath($path)) {
            return false;
        }

        try {
            if (static::isReferenced($path)) {
                return false;
            }

            return Storage::disk('public')->delete($path);
        } catch (Throwable $exception) {
            // Fail closed if reference checks/storage are unavailable after a commit.
            report($exception);

            return false;
        }
    }
}
