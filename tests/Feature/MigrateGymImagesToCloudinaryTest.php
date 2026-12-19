<?php

namespace Tests\Feature;

use App\Console\Commands\MigrateGymImagesToCloudinary;
use App\Models\GymImage;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\Console\Tester\CommandTester;
use Tests\TestCase;

class MigrateGymImagesToCloudinaryTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');
    }

    public function test_dry_run_reports_matches_missing_files_and_duplicates_without_uploading(): void
    {
        Storage::disk('public')->put('gyms/12/photo.jpg', 'same-image');
        Storage::disk('public')->put('gyms/99/unmatched.png', 'unmatched-image');

        $records = collect([
            new GymImage(['image_id' => 1, 'gym_id' => 12, 'image_path' => 'gyms/12/photo.jpg']),
            new GymImage(['image_id' => 2, 'gym_id' => 12, 'image_path' => 'gyms/12/photo.jpg']),
            new GymImage(['image_id' => 3, 'gym_id' => 12, 'image_path' => 'gyms/12/missing.jpg']),
        ]);
        $command = new class($records) extends MigrateGymImagesToCloudinary {
            public function __construct(private Collection $records)
            {
                parent::__construct();
            }

            protected function imageRecords(): Collection
            {
                return $this->records;
            }
        };
        $command->setLaravel($this->app);
        $tester = new CommandTester($command);
        $tester->execute(['--dry-run' => true]);

        $output = $tester->getDisplay();
        $this->assertStringContainsString('Matched image records: 2', $output);
        $this->assertStringContainsString('Missing local files: 1', $output);
        $this->assertStringContainsString('Unmatched local files: 1', $output);
        $this->assertStringContainsString('Duplicate record paths: 1', $output);
        $this->assertStringContainsString('Duplicate file contents: 1', $output);
    }
}
