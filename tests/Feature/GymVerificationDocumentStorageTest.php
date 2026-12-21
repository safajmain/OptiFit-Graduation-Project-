<?php

namespace Tests\Feature;

use App\Services\GymVerificationDocumentStorage;
use App\Services\GymVerificationDocumentUnavailable;
use Cloudinary\Api\ApiResponse;
use Cloudinary\Api\Upload\UploadApi;
use GuzzleHttp\ClientInterface;
use GuzzleHttp\Psr7\Response;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Mockery;
use Tests\TestCase;

class GymVerificationDocumentStorageTest extends TestCase
{
    private const PNG = 'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+/S5cAAAAASUVORK5CYII=';

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'services.cloudinary.cloud_name' => 'test-cloud',
            'services.cloudinary.api_key' => 'test-key',
            'services.cloudinary.api_secret' => 'test-secret',
            'app.env' => 'testing',
        ]);
        Storage::fake('local');
    }

    public function test_uploads_images_and_pdfs_as_authenticated_non_overwriting_assets(): void
    {
        $uploadApi = Mockery::mock(UploadApi::class);
        $uploadApi->shouldReceive('upload')->times(3)->withArgs(function ($path, $options): bool {
            $this->assertSame('authenticated', $options['type']);
            $this->assertFalse($options['overwrite']);
            $this->assertSame('optifit/gym-verification/90023', $options['asset_folder']);
            $this->assertMatchesRegularExpression('/^optifit\/gym-verification\/90023\/[a-f0-9]{32}(\.pdf)?$/', $options['public_id']);

            return is_file($path);
        })->andReturn(new ApiResponse([], []));

        $storage = new GymVerificationDocumentStorage();
        $imagePath = $storage->store($this->pngUpload('license.png'), 90023, $uploadApi);
        $jpegPath = $storage->store(UploadedFile::fake()->createWithContent('license.jpg', base64_decode('/9j/4AAQSkZJRgABAQAAAQABAAD/2wBDAP//////////////////////////////////////////////////////////////////////////////////////2wBDAf//////////////////////////////////////////////////////////////////////////////////////wAARCAABAAEDASIAAhEBAxEB/8QAFQABAQAAAAAAAAAAAAAAAAAAAAb/xAAUEAEAAAAAAAAAAAAAAAAAAAAA/9oADAMBAAIQAxAAAAF//8QAFBABAAAAAAAAAAAAAAAAAAAAAP/aAAgBAQABBQJ//8QAFBEBAAAAAAAAAAAAAAAAAAAAAP/aAAgBAwEBPwF//8QAFBEBAAAAAAAAAAAAAAAAAAAAAP/aAAgBAgEBPwF//8QAFBABAAAAAAAAAAAAAAAAAAAAAP/aAAgBAQAGPwJ//8QAFBABAAAAAAAAAAAAAAAAAAAAAP/aAAgBAQABPyF//9oADAMBAAIAAwAAABD/xAAUEQEAAAAAAAAAAAAAAAAAAAAA/9oACAEDAQE/EAf/xAAUEQEAAAAAAAAAAAAAAAAAAAAA/9oACAECAQE/EAf/xAAUEAEAAAAAAAAAAAAAAAAAAAAA/9oACAEBAAE/EAf/2Q==')), 90023, $uploadApi);
        $pdfPath = $storage->store($this->pdfUpload('registration.pdf'), 90023, $uploadApi);

        $this->assertStringStartsWith('cloudinary:authenticated:image:optifit/gym-verification/90023/', $imagePath);
        $this->assertStringEndsWith(':jpg', $jpegPath);
        $this->assertStringStartsWith('cloudinary:authenticated:raw:optifit/gym-verification/90023/', $pdfPath);
        $this->assertStringNotContainsString('https://', $imagePath.$pdfPath);
    }

    public function test_authenticated_cloud_document_can_be_retrieved_without_local_storage(): void
    {
        $path = 'cloudinary:authenticated:image:optifit/gym-verification/90023/'.str_repeat('a', 32).':png';
        $uploadApi = Mockery::mock(UploadApi::class);
        $uploadApi->shouldReceive('privateDownloadUrl')->once()->withArgs(function ($publicId, $format, $options): bool {
            $this->assertSame('png', $format);
            $this->assertSame('authenticated', $options['type']);
            $this->assertSame('image', $options['resource_type']);
            $this->assertGreaterThan(now()->timestamp, $options['expires_at']);

            return $publicId === 'optifit/gym-verification/90023/'.str_repeat('a', 32);
        })->andReturn('https://signed-cloudinary.test/private-download');

        $http = Mockery::mock(ClientInterface::class);
        $http->shouldReceive('request')->once()->with('GET', 'https://signed-cloudinary.test/private-download', Mockery::on(
            fn ($options) => $options['http_errors'] === false && $options['stream'] === true
        ))->andReturn(new Response(200, ['Content-Type' => 'image/png'], base64_decode(self::PNG)));

        Storage::disk('local')->deleteDirectory('gym-verification');
        $file = (new GymVerificationDocumentStorage())->retrieve($path, 90023, $uploadApi, $http);

        $this->assertSame('image/png', $file['mime']);
        $this->assertSame(base64_decode(self::PNG), file_get_contents($file['path']));
        @unlink($file['path']);
    }

    public function test_cloud_document_from_another_gym_is_rejected(): void
    {
        $this->expectException(GymVerificationDocumentUnavailable::class);

        (new GymVerificationDocumentStorage())->retrieve(
            'cloudinary:authenticated:image:optifit/gym-verification/90024/'.str_repeat('b', 32).':png',
            90023
        );
    }

    public function test_cloudinary_failure_is_reported_as_temporarily_unavailable(): void
    {
        $uploadApi = Mockery::mock(UploadApi::class);
        $uploadApi->shouldReceive('privateDownloadUrl')->once()->andThrow(new \RuntimeException('network error'));
        $this->expectException(GymVerificationDocumentUnavailable::class);
        $this->expectExceptionMessage('storage is unavailable');

        (new GymVerificationDocumentStorage())->retrieve(
            'cloudinary:authenticated:image:optifit/gym-verification/90023/'.str_repeat('c', 32).':png',
            90023,
            $uploadApi
        );
    }

    private function pngUpload(string $name): UploadedFile
    {
        return UploadedFile::fake()->createWithContent($name, base64_decode(self::PNG));
    }

    private function pdfUpload(string $name): UploadedFile
    {
        return UploadedFile::fake()->createWithContent($name, "%PDF-1.4\n1 0 obj<</Type/Catalog>>endobj\ntrailer<</Root 1 0 R>>\n%%EOF");
    }
}
