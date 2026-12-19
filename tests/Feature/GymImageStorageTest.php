<?php

namespace Tests\Feature;

use App\Services\GymImageStorage;
use Cloudinary\Api\ApiResponse;
use Cloudinary\Api\Upload\UploadApi;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Mockery;
use RuntimeException;
use Tests\TestCase;

class GymImageStorageTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        config([
            'services.cloudinary.cloud_name' => null,
            'services.cloudinary.api_key' => null,
            'services.cloudinary.api_secret' => null,
        ]);
    }

    public function test_cloudinary_configuration_is_loaded_without_exposing_values(): void
    {
        $this->assertSame(
            ['cloud_name', 'api_key', 'api_secret'],
            array_keys(config('services.cloudinary'))
        );
    }

    public function test_cloudinary_exception_messages_redact_credentials_and_urls(): void
    {
        config([
            'services.cloudinary.cloud_name' => 'test-cloud',
            'services.cloudinary.api_key' => 'test-key',
            'services.cloudinary.api_secret' => 'test-secret',
        ]);

        $message = app(GymImageStorage::class)->sanitizedExceptionMessage(
            new RuntimeException('test-cloud test-key test-secret https://test-key:test-secret@example.test/path')
        );

        $this->assertStringNotContainsString('test-cloud', $message);
        $this->assertStringNotContainsString('test-key', $message);
        $this->assertStringNotContainsString('test-secret', $message);
        $this->assertStringContainsString('[URL redacted]', $message);
    }

    public function test_cloudinary_upload_uses_stable_public_id_without_overwriting(): void
    {
        config([
            'services.cloudinary.cloud_name' => 'test-cloud',
            'services.cloudinary.api_key' => 'test-key',
            'services.cloudinary.api_secret' => 'test-secret',
        ]);
        Storage::fake('public');
        Storage::disk('public')->put('gyms/14/example.jpeg', 'image');
        $localPath = Storage::disk('public')->path('gyms/14/example.jpeg');
        $uploadApi = Mockery::mock(UploadApi::class);
        $uploadApi->shouldReceive('upload')
            ->once()
            ->with($localPath, [
                'asset_folder' => 'optifit/gyms',
                'public_id' => 'optifit/gyms/14/example',
                'overwrite' => false,
                'resource_type' => 'image',
            ])
            ->andReturn(new ApiResponse(['existing' => false], []));

        $existing = app(GymImageStorage::class)->uploadLocalFile(
            $localPath,
            'gyms/14/example.jpeg',
            $uploadApi
        );

        $this->assertFalse($existing);
    }

    public function test_existing_gym_image_paths_are_normalized_for_windows_and_linux(): void
    {
        $storage = app(GymImageStorage::class);

        $this->assertSame('gyms/gym5.jpeg', $storage->normalizeGymImagePath('gyms\\gym5.jpeg'));
        $this->assertSame('gyms/14/example.jpeg', $storage->normalizeGymImagePath('./gyms/14/example.jpeg'));
        $this->assertNull($storage->normalizeGymImagePath('gyms/../private/document.jpg'));
        $this->assertNull($storage->normalizeGymImagePath('C:\\private\\document.jpg'));
    }

    public function test_cloudinary_upload_maps_legacy_gym_image_paths_without_overwriting(): void
    {
        config([
            'services.cloudinary.cloud_name' => 'test-cloud',
            'services.cloudinary.api_key' => 'test-key',
            'services.cloudinary.api_secret' => 'test-secret',
        ]);
        Storage::fake('public');
        Storage::disk('public')->put('gyms/gym5.jpeg', 'image');
        $localPath = Storage::disk('public')->path('gyms/gym5.jpeg');
        $uploadApi = Mockery::mock(UploadApi::class);
        $uploadApi->shouldReceive('upload')
            ->once()
            ->with($localPath, [
                'asset_folder' => 'optifit/gyms',
                'public_id' => 'optifit/gyms/gym5',
                'overwrite' => false,
                'resource_type' => 'image',
            ])
            ->andReturn(new ApiResponse(['existing' => false], []));

        $this->assertFalse(app(GymImageStorage::class)->uploadLocalFile($localPath, 'gyms\\gym5.jpeg', $uploadApi));
    }

    public function test_cloudinary_upload_reports_existing_assets_without_overwriting_them(): void
    {
        config([
            'services.cloudinary.cloud_name' => 'test-cloud',
            'services.cloudinary.api_key' => 'test-key',
            'services.cloudinary.api_secret' => 'test-secret',
        ]);
        Storage::fake('public');
        Storage::disk('public')->put('gyms/14/example.jpeg', 'image');
        $localPath = Storage::disk('public')->path('gyms/14/example.jpeg');
        $uploadApi = Mockery::mock(UploadApi::class);
        $uploadApi->shouldReceive('upload')
            ->once()
            ->with($localPath, Mockery::on(fn (array $options) => $options['overwrite'] === false))
            ->andReturn(new ApiResponse(['existing' => true], []));

        $existing = app(GymImageStorage::class)->uploadLocalFile(
            $localPath,
            'gyms/14/example.jpeg',
            $uploadApi
        );

        $this->assertTrue($existing);
    }

    public function test_cloudinary_image_urls_are_https_and_use_existing_image_path(): void
    {
        config([
            'services.cloudinary.cloud_name' => 'test-cloud',
            'services.cloudinary.api_key' => 'test-key',
            'services.cloudinary.api_secret' => 'test-secret',
        ]);

        $url = app(GymImageStorage::class)->url('gyms/8/sample.png');

        $this->assertStringStartsWith('https://', $url);
        $this->assertStringContainsString('optifit/gyms/8/sample', $url);
    }

    public function test_local_development_uses_public_disk_and_missing_images_use_fallback(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('gyms/3/local.jpg', 'image');
        $storage = app(GymImageStorage::class);

        $this->assertStringContainsString('/storage/gyms/3/local.jpg', $storage->url('gyms/3/local.jpg'));
        $this->assertSame(asset('assets/gym-card.webp'), $storage->url('gyms/3/missing.jpg'));
        $this->assertSame(asset('assets/gym-card.webp'), $storage->url(null));
    }

    public function test_production_does_not_fall_back_to_local_storage_for_uploads(): void
    {
        config(['app.env' => 'production']);
        Storage::fake('public');

        $this->expectException(RuntimeException::class);

        app(GymImageStorage::class)->storeUploadedImage(
            UploadedFile::fake()->create('gym.jpg', 20, 'image/jpeg'),
            2
        );
    }

    public function test_cloudinary_delete_uses_the_same_stable_public_id(): void
    {
        config([
            'services.cloudinary.cloud_name' => 'test-cloud',
            'services.cloudinary.api_key' => 'test-key',
            'services.cloudinary.api_secret' => 'test-secret',
        ]);
        $uploadApi = Mockery::mock(UploadApi::class);
        $uploadApi->shouldReceive('destroy')
            ->once()
            ->with('optifit/gyms/5/remove-me', [
                'resource_type' => 'image',
                'invalidate' => true,
            ])
            ->andReturn(new ApiResponse(['result' => 'ok'], []));

        app(GymImageStorage::class)->delete('gyms/5/remove-me.webp', $uploadApi);

        $this->assertTrue(true);
    }
}
