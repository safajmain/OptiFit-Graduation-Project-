<?php

namespace App\Services;

use Cloudinary\Api\Upload\UploadApi;
use Cloudinary\Cloudinary;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use InvalidArgumentException;
use RuntimeException;
use Throwable;

class GymImageStorage
{
    private ?CloudinaryStatusClient $statusClient = null;

    public function storeUploadedImage(UploadedFile $file, int $gymId): string
    {
        $this->assertWriteConfiguration();
        $path = "gyms/{$gymId}/".$file->hashName();

        if ($this->hasCloudinaryCredentials()) {
            $this->uploadLocalFile($file->getRealPath(), $path);

            return $path;
        }

        $this->assertLocalStorageAllowed();

        $storedPath = $file->storeAs("gyms/{$gymId}", basename($path), 'public');

        if ($storedPath === false) {
            throw new RuntimeException('The gym image could not be stored.');
        }

        return $storedPath;
    }

    public function uploadLocalFile(
        string $localPath,
        string $imagePath,
        ?UploadApi $uploadApi = null
    ): bool {
        $this->statusClient = null;
        $this->assertCloudinaryConfigured();
        $this->publicId($imagePath);

        if (! is_file($localPath)) {
            throw new RuntimeException('The local gym image file does not exist.');
        }

        $response = ($uploadApi ?? $this->cloudinary()->uploadApi())->upload($localPath, [
            'asset_folder' => 'optifit/gyms',
            'public_id' => $this->publicId($imagePath),
            'overwrite' => false,
            'resource_type' => 'image',
        ]);

        return (bool) ($response['existing'] ?? false);
    }

    public function delete(string $imagePath, ?UploadApi $uploadApi = null): void
    {
        $this->assertWriteConfiguration();

        if ($this->hasCloudinaryCredentials()) {
            ($uploadApi ?? $this->cloudinary()->uploadApi())->destroy(
                $this->publicId($imagePath),
                ['resource_type' => 'image', 'invalidate' => true]
            );

            return;
        }

        $this->assertLocalStorageAllowed();
        Storage::disk('public')->delete($imagePath);
    }

    public function url(?string $imagePath): string
    {
        if (blank($imagePath)) {
            return $this->fallbackUrl();
        }

        if ($this->hasCloudinaryCredentials()) {
            return (string) $this->cloudinary()->image($this->publicId($imagePath))->toUrl();
        }

        if ($this->hasAnyCloudinaryCredentials() || ! $this->localStorageAllowed()) {
            return $this->fallbackUrl();
        }

        if (! Storage::disk('public')->exists($imagePath)) {
            return $this->fallbackUrl();
        }

        return asset('storage/'.ltrim($imagePath, '/'));
    }

    public function fallbackUrl(): string
    {
        return asset('assets/gym-card.webp');
    }

    public function normalizeGymImagePath(string $imagePath): ?string
    {
        if (str_contains($imagePath, "\0")) {
            return null;
        }

        $path = str_replace('\\', '/', trim($imagePath));

        while (str_starts_with($path, './')) {
            $path = substr($path, 2);
        }

        $path = trim($path, '/');
        $segments = explode('/', $path);

        if (! str_starts_with($path, 'gyms/')
            || in_array('', $segments, true)
            || in_array('.', $segments, true)
            || in_array('..', $segments, true)
            || str_contains($path, ':')) {
            return null;
        }

        return $path;
    }

    public function isCloudinaryConfigured(): bool
    {
        return $this->hasCloudinaryCredentials();
    }

    public function lastHttpStatus(): ?int
    {
        return $this->statusClient?->lastStatus;
    }

    public function sanitizedExceptionMessage(Throwable $exception): string
    {
        $message = strip_tags($exception->getMessage());

        foreach ([
            config('services.cloudinary.cloud_name'),
            config('services.cloudinary.api_key'),
            config('services.cloudinary.api_secret'),
        ] as $credential) {
            if (filled($credential)) {
                $message = str_replace((string) $credential, '[redacted]', $message);
            }
        }

        $message = preg_replace('/https?:\/\/\S+/i', '[URL redacted]', $message) ?? $message;
        $message = preg_replace(
            '/\b(api[_ -]?key|api[_ -]?secret|token|authorization)\b\s*([=:])\s*[^\s,;]+/i',
            '$1$2[redacted]',
            $message
        ) ?? $message;
        $message = preg_replace('/[\x00-\x1F\x7F]+/', ' ', $message) ?? $message;
        $message = trim(preg_replace('/\s+/', ' ', $message) ?? $message);

        return $message === '' ? 'No exception message was provided.' : substr($message, 0, 300);
    }

    public function assertWriteConfiguration(): void
    {
        if (! $this->hasCloudinaryCredentials()) {
            $this->assertLocalStorageAllowed();
        }
    }

    private function cloudinary(): Cloudinary
    {
        $this->assertCloudinaryConfigured();

        $cloudinary = new Cloudinary([
            'cloud' => [
                'cloud_name' => config('services.cloudinary.cloud_name'),
                'api_key' => config('services.cloudinary.api_key'),
                'api_secret' => config('services.cloudinary.api_secret'),
            ],
            'url' => ['secure' => true],
        ]);
        $this->statusClient = new CloudinaryStatusClient();
        $cloudinary->setHttpClient($this->statusClient);

        return $cloudinary;
    }

    private function publicId(string $imagePath): string
    {
        $path = $this->normalizeGymImagePath($imagePath);

        if ($path === null) {
            throw new InvalidArgumentException('The gym image path is invalid.');
        }

        $relativePath = substr($path, strlen('gyms/'));
        $extension = pathinfo($relativePath, PATHINFO_EXTENSION);

        if ($extension !== '') {
            $relativePath = substr($relativePath, 0, -strlen($extension) - 1);
        }

        return 'optifit/gyms/'.$relativePath;
    }

    private function hasCloudinaryCredentials(): bool
    {
        return filled(config('services.cloudinary.cloud_name'))
            && filled(config('services.cloudinary.api_key'))
            && filled(config('services.cloudinary.api_secret'));
    }

    private function hasAnyCloudinaryCredentials(): bool
    {
        return filled(config('services.cloudinary.cloud_name'))
            || filled(config('services.cloudinary.api_key'))
            || filled(config('services.cloudinary.api_secret'));
    }

    private function assertCloudinaryConfigured(): void
    {
        if (! $this->hasCloudinaryCredentials()) {
            throw new RuntimeException('Cloudinary credentials are required for gym image uploads.');
        }
    }

    private function localStorageAllowed(): bool
    {
        return in_array(config('app.env'), ['local', 'testing'], true);
    }

    private function assertLocalStorageAllowed(): void
    {
        if ($this->hasAnyCloudinaryCredentials() || ! $this->localStorageAllowed()) {
            throw new RuntimeException('Cloudinary must be configured for gym image storage in this environment.');
        }
    }
}
