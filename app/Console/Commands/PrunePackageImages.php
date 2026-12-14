<?php

namespace App\Console\Commands;

use App\Support\HolidayPackageImages;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

class PrunePackageImages extends Command
{
    protected $signature = 'mercy:prune-package-images {--delete : Delete verified orphans older than 24 hours; otherwise report only}';

    protected $description = 'Find old, unreferenced package images while preserving active and soft-deleted references';

    public function handle(): int
    {
        $disk = Storage::disk('public');
        foreach (['holiday-packages/covers', 'holiday-packages/gallery'] as $directory) {
            foreach ($disk->allFiles($directory) as $path) {
                if (! HolidayPackageImages::isSafePath($path)
                    || $disk->lastModified($path) > now()->subDay()->timestamp
                    || HolidayPackageImages::isReferenced($path)) {
                    continue;
                }
                if ($this->option('delete')) {
                    if (HolidayPackageImages::deleteIfOrphan($path)) {
                        $this->line('Deleted: '.$path);
                    }
                } else {
                    $this->line('Orphan: '.$path);
                }
            }
        }

        return self::SUCCESS;
    }
}
