<?php

namespace App\Services;

use Cloudinary\Api\Upload\UploadApi;
use Cloudinary\Cloudinary;
use GuzzleHttp\Client;
use GuzzleHttp\ClientInterface;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use RuntimeException;
use Symfony\Component\Mime\MimeTypes;
use Throwable;

class GymVerificationDocumentStorage
{
    private const MAX_BYTES = 5242880;
    private const ALLOWED_MIMES = [
        'application/pdf' => 'pdf',
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
    ];

    public function store(UploadedFile $file, int $gymId, ?UploadApi $uploadApi = null): string
    {
        $mimeType = $this->fileMimeType($file->getRealPath());
        if (! isset(self::ALLOWED_MIMES[$mimeType]) || $file->getSize() > self::MAX_BYTES) {
            throw new RuntimeException('The gym verification document type or size is invalid.');
        }

        $extension = self::ALLOWED_MIMES[$mimeType];
        if ($this->hasCloudinaryCredentials()) {
            $resourceType = $mimeType === 'application/pdf' ? 'raw' : 'image';
            $publicId = 'optifit/gym-verification/'.$gymId.'/'.bin2hex(random_bytes(16));
            if ($resourceType === 'raw') {
                $publicId .= '.pdf';
            }

            ($uploadApi ?? $this->cloudinary()->uploadApi())->upload($file->getRealPath(), [
                'asset_folder' => 'optifit/gym-verification/'.$gymId,
                'public_id' => $publicId,
                'overwrite' => false,
                'resource_type' => $resourceType,
                'type' => 'authenticated',
            ]);

            return "cloudinary:authenticated:{$resourceType}:{$publicId}:{$extension}";
        }

        $this->assertLocalStorageAllowed();
        $path = $file->store("gym-verification/{$gymId}", 'local');
        if (! is_string($path)) {
            throw new RuntimeException('The gym verification document could not be stored.');
        }

        return $path;
    }

    /** @return array{path:string,mime:string} */
    public function retrieve(
        string $storedPath,
        int $gymId,
        ?UploadApi $uploadApi = null,
        ?ClientInterface $http = null
    ): array {
        if (! str_starts_with($storedPath, 'cloudinary:')) {
            return $this->retrieveLocal($storedPath, $gymId);
        }

        $asset = $this->parseCloudinaryPath($storedPath, $gymId);
        if (! $this->hasCloudinaryCredentials()) {
            throw new GymVerificationDocumentUnavailable(false);
        }

        $tempPath = null;
        try {
            $url = ($uploadApi ?? $this->cloudinary()->uploadApi())->privateDownloadUrl(
                $asset['public_id'],
                $asset['extension'],
                [
                    'type' => 'authenticated',
                    'resource_type' => $asset['resource_type'],
                    'expires_at' => now()->addMinutes(2)->timestamp,
                ]
            );
            $response = ($http ?? new Client([
                'verify' => true,
                'connect_timeout' => 5,
                'timeout' => 20,
            ]))->request('GET', $url, ['http_errors' => false, 'stream' => true]);

            if ($response->getStatusCode() === 404) {
                throw new GymVerificationDocumentUnavailable(true);
            }
            if ($response->getStatusCode() < 200 || $response->getStatusCode() >= 300) {
                throw new GymVerificationDocumentUnavailable(false);
            }

            $tempPath = tempnam(sys_get_temp_dir(), 'optifit-doc-');
            if ($tempPath === false) {
                throw new GymVerificationDocumentUnavailable(false);
            }

            $output = fopen($tempPath, 'wb');
            $body = $response->getBody();
            $total = 0;
            try {
                while (! $body->eof()) {
                    $chunk = $body->read(8192);
                    $total += strlen($chunk);
                    if ($total > self::MAX_BYTES) {
                        throw new GymVerificationDocumentUnavailable(false);
                    }
                    fwrite($output, $chunk);
                }
            } finally {
                fclose($output);
            }

            $mimeType = $this->fileMimeType($tempPath);
            if (! isset(self::ALLOWED_MIMES[$mimeType]) || self::ALLOWED_MIMES[$mimeType] !== $asset['extension']) {
                @unlink($tempPath);
                throw new GymVerificationDocumentUnavailable(false);
            }

            return ['path' => $tempPath, 'mime' => $mimeType];
        } catch (GymVerificationDocumentUnavailable $exception) {
            if (is_string($tempPath) && is_file($tempPath)) {
                @unlink($tempPath);
            }
            throw $exception;
        } catch (Throwable) {
            if (is_string($tempPath) && is_file($tempPath)) {
                @unlink($tempPath);
            }
            throw new GymVerificationDocumentUnavailable(false);
        }
    }

    public function delete(string $storedPath, int $gymId, ?UploadApi $uploadApi = null): void
    {
        if (! str_starts_with($storedPath, 'cloudinary:')) {
            $path = $this->localPath($storedPath, $gymId);
            Storage::disk('local')->delete($path);

            return;
        }

        $asset = $this->parseCloudinaryPath($storedPath, $gymId);
        if (! $this->hasCloudinaryCredentials()) {
            throw new RuntimeException('Cloudinary credentials are required to delete this document.');
        }

        ($uploadApi ?? $this->cloudinary()->uploadApi())->destroy($asset['public_id'], [
            'resource_type' => $asset['resource_type'],
            'type' => 'authenticated',
            'invalidate' => true,
        ]);
    }

    private function retrieveLocal(string $storedPath, int $gymId): array
    {
        $path = $this->localPath($storedPath, $gymId);
        $disk = Storage::disk('local');
        if (! $disk->exists($path)) {
            throw new GymVerificationDocumentUnavailable(true);
        }

        $absolutePath = $disk->path($path);
        if (! is_file($absolutePath) || ! is_readable($absolutePath) || filesize($absolutePath) > self::MAX_BYTES) {
            throw new GymVerificationDocumentUnavailable(true);
        }

        $mimeType = $this->fileMimeType($absolutePath);
        if (! isset(self::ALLOWED_MIMES[$mimeType])) {
            throw new GymVerificationDocumentUnavailable(true);
        }

        return ['path' => $absolutePath, 'mime' => $mimeType];
    }

    private function localPath(string $path, int $gymId): string
    {
        $prefix = "gym-verification/{$gymId}/";
        $normalized = str_replace('\\', '/', $path);
        if (! str_starts_with($normalized, $prefix)
            || str_contains($normalized, '..')
            || str_contains($normalized, "\0")) {
            throw new GymVerificationDocumentUnavailable(true);
        }

        return $normalized;
    }

    /** @return array{public_id:string,resource_type:string,extension:string} */
    private function parseCloudinaryPath(string $path, int $gymId): array
    {
        $pattern = '/^cloudinary:authenticated:(image|raw):(optifit\/gym-verification\/'.preg_quote((string) $gymId, '/').'\/[a-f0-9]{32}(?:\.pdf)?):(jpg|png|pdf)$/';
        if (! preg_match($pattern, $path, $matches)
            || (($matches[1] === 'raw') !== ($matches[3] === 'pdf'))) {
            throw new GymVerificationDocumentUnavailable(true);
        }

        return ['resource_type' => $matches[1], 'public_id' => $matches[2], 'extension' => $matches[3]];
    }

    private function fileMimeType(string $path): string
    {
        return (new \finfo(FILEINFO_MIME_TYPE))->file($path) ?: '';
    }

    private function hasCloudinaryCredentials(): bool
    {
        return filled(config('services.cloudinary.cloud_name'))
            && filled(config('services.cloudinary.api_key'))
            && filled(config('services.cloudinary.api_secret'));
    }

    private function assertLocalStorageAllowed(): void
    {
        if (filled(config('services.cloudinary.cloud_name'))
            || filled(config('services.cloudinary.api_key'))
            || filled(config('services.cloudinary.api_secret'))
            || ! in_array(config('app.env'), ['local', 'testing'], true)) {
            throw new RuntimeException('Cloudinary must be configured for gym verification document storage.');
        }
    }

    private function cloudinary(): Cloudinary
    {
        return new Cloudinary([
            'cloud' => [
                'cloud_name' => config('services.cloudinary.cloud_name'),
                'api_key' => config('services.cloudinary.api_key'),
                'api_secret' => config('services.cloudinary.api_secret'),
            ],
            'url' => ['secure' => true],
        ]);
    }
}
