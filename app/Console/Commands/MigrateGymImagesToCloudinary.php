<?php

namespace App\Console\Commands;

use App\Models\GymImage;
use App\Services\GymImageStorage;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Collection;
use Throwable;

class MigrateGymImagesToCloudinary extends Command
{
    protected $signature = 'cloudinary:migrate-gym-images {--dry-run}';

    protected $description = 'Migrate local gym images to Cloudinary';

    public function handle(GymImageStorage $imageStorage): int
    {
        $dryRun = (bool) $this->option('dry-run');

        if (! $dryRun && ! $imageStorage->isCloudinaryConfigured()) {
            $this->error('Cloudinary credentials are required for image migration.');

            return self::FAILURE;
        }

        $records = $this->imageRecords();
        $paths = $records->groupBy(fn (GymImage $image) => $this->normalizePath($image->image_path));
        $duplicatePaths = $paths->sum(fn ($group) => max(0, $group->count() - 1));
        $localFiles = collect(Storage::disk('public')->allFiles('gyms'))
            ->map(fn (string $path) => $this->normalizePath($path))
            ->filter()
            ->filter(fn (string $path) => in_array(
                strtolower(pathinfo($path, PATHINFO_EXTENSION)),
                ['jpg', 'jpeg', 'png', 'webp'],
                true
            ))
            ->values();
        $localFileSet = $localFiles->flip();
        $matched = 0;
        $missing = 0;
        $duplicateContents = 0;
        $uploaded = 0;
        $existing = 0;
        $seenPaths = [];
        $contentCounts = [];

        foreach ($records as $image) {
            $path = $this->normalizePath($image->image_path);

            if ($path === null || ! $localFileSet->has($path)) {
                $missing++;
                continue;
            }

            $matched++;
            $absolutePath = Storage::disk('public')->path($path);
            $hash = hash_file('sha256', $absolutePath);
            $contentCounts[$hash] = ($contentCounts[$hash] ?? 0) + 1;

            if ($dryRun || isset($seenPaths[$path])) {
                $seenPaths[$path] = true;
                continue;
            }

            try {
                if ($imageStorage->uploadLocalFile($absolutePath, $path)) {
                    $existing++;
                } else {
                    $uploaded++;
                }
            } catch (Throwable $exception) {
                $status = $imageStorage->lastHttpStatus();
                $statusText = $status === null ? 'HTTP status unavailable' : "HTTP {$status}";
                $message = $imageStorage->sanitizedExceptionMessage($exception);

                $this->error(
                    "Cloudinary upload failed for gym image record {$image->image_id} ({$statusText}): {$message}"
                );

                return self::FAILURE;
            }

            $seenPaths[$path] = true;
        }

        foreach ($contentCounts as $count) {
            $duplicateContents += max(0, $count - 1);
        }

        $referencedPaths = $records
            ->map(fn (GymImage $image) => $this->normalizePath($image->image_path))
            ->filter()
            ->unique();
        $unmatchedFiles = $localFiles->diff($referencedPaths)->count();

        $this->line('Matched image records: '.$matched);
        $this->line('Missing local files: '.$missing);
        $this->line('Unmatched local files: '.$unmatchedFiles);
        $this->line('Duplicate record paths: '.$duplicatePaths);
        $this->line('Duplicate file contents: '.$duplicateContents);

        if (! $dryRun) {
            $this->line('Uploaded: '.$uploaded);
            $this->line('Already present in Cloudinary: '.$existing);
        }

        return self::SUCCESS;
    }

    private function normalizePath(string $path): ?string
    {
        return app(GymImageStorage::class)->normalizeGymImagePath($path);
    }

    protected function imageRecords(): Collection
    {
        return GymImage::query()->orderBy('image_id')->get();
    }
}
