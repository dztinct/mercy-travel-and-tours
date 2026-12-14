<?php

namespace App\Observers;

use App\Models\HolidayPackage;
use App\Support\HolidayPackageImages;

class HolidayPackageObserver
{
    public function updated(HolidayPackage $package): void
    {
        if (! $package->wasChanged(['cover_image', 'gallery_images'])) {
            return;
        }

        $oldPaths = array_filter([
            $package->getRawOriginal('cover_image'),
            ...array_column(json_decode($package->getRawOriginal('gallery_images') ?? '[]', true) ?? [], 'path'),
        ]);
        $this->afterCommit($package, array_diff($oldPaths, HolidayPackageImages::paths($package)));
    }

    public function forceDeleted(HolidayPackage $package): void
    {
        $this->afterCommit($package, HolidayPackageImages::paths($package));
    }

    private function afterCommit(HolidayPackage $package, array $paths): void
    {
        if ($paths === []) {
            return;
        }

        $package->getConnection()->afterCommit(function () use ($paths): void {
            foreach ($paths as $path) {
                HolidayPackageImages::deleteIfOrphan($path);
            }
        });
    }
}
