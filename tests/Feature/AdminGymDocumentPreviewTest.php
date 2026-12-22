<?php

namespace Tests\Feature;

use App\Models\Gym;
use App\Models\GymVerificationDocument;
use App\Models\User;
use App\Services\GymVerificationDocumentStorage;
use App\Services\GymVerificationDocumentUnavailable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminGymDocumentPreviewTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'services.cloudinary.cloud_name' => null,
            'services.cloudinary.api_key' => null,
            'services.cloudinary.api_secret' => null,
            'app.env' => 'testing',
        ]);

        DB::table('roles')->insert([
            ['role_id' => 1, 'role_name' => 'user'],
            ['role_id' => 2, 'role_name' => 'owner'],
            ['role_id' => 3, 'role_name' => 'admin'],
        ]);

        Storage::fake('local');
    }

    public function test_admin_can_upload_and_preview_private_gym_documents(): void
    {
        $owner = $this->createUser(2);
        $admin = $this->createUser(3);

        $this->actingAs($owner)->post(route('owner.gyms.store'), [
            'gym_name' => 'Preview Gym',
            'city' => 'Amman',
            'address' => 'Test address',
            'profession_license' => $this->pngUpload('license.png'),
            'establishment_certificate' => $this->pngUpload('certificate.png'),
            'commercial_registration' => $this->pdfUpload('registration.pdf'),
        ])->assertRedirect();

        $gym = Gym::query()->where('owner_id', $owner->id)->firstOrFail();
        $document = $gym->verificationDocuments()
            ->where('document_type', 'profession_license')
            ->firstOrFail();
        $this->assertTrue(Storage::disk('local')->exists($document->file_path));
        $storedContent = Storage::disk('local')->get($document->file_path);

        $response = $this->actingAs($admin)->get(route('admin.gyms.documents.show', [
            'gym' => $gym,
            'document' => $document,
        ]));

        $response->assertOk()
            ->assertHeader('Content-Type', 'image/png')
            ->assertHeader('Content-Disposition', 'inline')
            ->assertHeader('X-Content-Type-Options', 'nosniff');
        $this->assertSame($storedContent, $response->baseResponse->getFile()->getContent());

        $this->assertTrue($response->headers->getCacheControlDirective('private'));
        $this->assertTrue($response->headers->getCacheControlDirective('no-store'));
        $this->assertSame('0', $response->headers->getCacheControlDirective('max-age'));

        $pdfDocument = $gym->verificationDocuments()
            ->where('document_type', 'commercial_registration')
            ->firstOrFail();
        $pdfContent = Storage::disk('local')->get($pdfDocument->file_path);

        $pdfResponse = $this->actingAs($admin)
            ->get(route('admin.gyms.documents.show', [
                'gym' => $gym,
                'document' => $pdfDocument,
            ]))
            ->assertOk()
            ->assertHeader('Content-Type', 'application/pdf');
        $this->assertSame($pdfContent, $pdfResponse->baseResponse->getFile()->getContent());
    }

    public function test_missing_document_returns_a_clear_arabic_error(): void
    {
        $admin = $this->createUser(3);
        $gym = $this->createGym($this->createUser(2));
        $document = $gym->verificationDocuments()->create([
            'document_type' => 'profession_license',
            'file_path' => 'gym-verification/missing/license.jpg',
            'verification_status' => 'pending',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.gyms.documents.show', [
                'gym' => $gym,
                'document' => $document,
            ]))
            ->assertNotFound()
            ->assertHeader('Content-Type', 'text/plain; charset=UTF-8')
            ->assertSeeText('تعذر عرض الوثيقة. قد يكون الملف غير موجود أو غير قابل للقراءة.');
    }

    public function test_non_admin_cannot_preview_documents(): void
    {
        $owner = $this->createUser(2);
        $gym = $this->createGym($owner);
        $document = $gym->verificationDocuments()->create([
            'document_type' => 'profession_license',
            'file_path' => 'gym-verification/'.$gym->gym_id.'/license.pdf',
            'verification_status' => 'pending',
        ]);

        $this->actingAs($owner)
            ->get(route('admin.gyms.documents.show', [
                'gym' => $gym,
                'document' => $document,
            ]))
            ->assertForbidden();
    }

    public function test_admin_cannot_preview_a_document_through_another_gyms_route(): void
    {
        $admin = $this->createUser(3);
        $firstGym = $this->createGym($this->createUser(2));
        $secondGym = $this->createGym($this->createUser(2));
        $document = $firstGym->verificationDocuments()->create([
            'document_type' => 'profession_license',
            'file_path' => 'gym-verification/'.$firstGym->gym_id.'/license.pdf',
            'verification_status' => 'pending',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.gyms.documents.show', [
                'gym' => $secondGym,
                'document' => $document,
            ]))
            ->assertNotFound();
    }

    public function test_admin_cloudinary_preview_streams_private_content_without_exposing_a_cloud_url(): void
    {
        $admin = $this->createUser(3);
        $gym = $this->createGym($this->createUser(2));
        $document = $gym->verificationDocuments()->create([
            'document_type' => 'profession_license',
            'file_path' => 'cloudinary:authenticated:image:optifit/gym-verification/'.$gym->gym_id.'/'.str_repeat('a', 32).':png',
            'verification_status' => 'pending',
        ]);
        $tempPath = tempnam(sys_get_temp_dir(), 'optifit-preview-test-');
        file_put_contents($tempPath, 'private image bytes');

        $storage = \Mockery::mock(GymVerificationDocumentStorage::class);
        $storage->shouldReceive('retrieve')->once()->andReturn(['path' => $tempPath, 'mime' => 'image/png']);
        $this->app->instance(GymVerificationDocumentStorage::class, $storage);

        $response = $this->actingAs($admin)->get(route('admin.gyms.documents.show', [
            'gym' => $gym,
            'document' => $document,
        ]));

        $response->assertOk()
            ->assertHeader('Content-Type', 'image/png')
            ->assertHeader('Content-Disposition', 'inline')
            ->assertHeader('X-Content-Type-Options', 'nosniff')
            ->assertDontSee('cloudinary');
        $this->assertTrue($response->headers->getCacheControlDirective('private'));
        $this->assertTrue($response->headers->getCacheControlDirective('no-store'));
        $this->assertSame('private image bytes', $response->baseResponse->getFile()->getContent());
    }

    public function test_cloudinary_preview_failure_returns_a_temporary_error_without_a_signed_url(): void
    {
        $admin = $this->createUser(3);
        $gym = $this->createGym($this->createUser(2));
        $document = $gym->verificationDocuments()->create([
            'document_type' => 'profession_license',
            'file_path' => 'cloudinary:authenticated:image:optifit/gym-verification/'.$gym->gym_id.'/'.str_repeat('b', 32).':png',
            'verification_status' => 'pending',
        ]);

        $storage = \Mockery::mock(GymVerificationDocumentStorage::class);
        $storage->shouldReceive('retrieve')->once()->andThrow(new GymVerificationDocumentUnavailable(false));
        $this->app->instance(GymVerificationDocumentStorage::class, $storage);

        $this->actingAs($admin)
            ->get(route('admin.gyms.documents.show', ['gym' => $gym, 'document' => $document]))
            ->assertStatus(503)
            ->assertSeeText('تعذر الاتصال بتخزين الوثائق مؤقتاً. يرجى المحاولة لاحقاً.')
            ->assertDontSee('cloudinary');
    }

    public function test_buffered_whitespace_is_cleared_before_streaming_a_private_image(): void
    {
        $admin = $this->createUser(3);
        $gym = $this->createGym($this->createUser(2));
        $document = $gym->verificationDocuments()->create([
            'document_type' => 'profession_license',
            'file_path' => 'cloudinary:authenticated:image:optifit/gym-verification/'.$gym->gym_id.'/'.str_repeat('e', 32).':png',
            'verification_status' => 'pending',
        ]);
        $sourceBytes = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+/S5cAAAAASUVORK5CYII=');
        $tempPath = tempnam(sys_get_temp_dir(), 'optifit-buffer-test-');
        file_put_contents($tempPath, $sourceBytes);

        $storage = \Mockery::mock(GymVerificationDocumentStorage::class);
        $storage->shouldReceive('retrieve')->once()->andReturn(['path' => $tempPath, 'mime' => 'image/png']);
        $this->app->instance(GymVerificationDocumentStorage::class, $storage);

        ob_start();
        echo "\n";
        $response = $this->actingAs($admin)->get(route('admin.gyms.documents.show', [
            'gym' => $gym,
            'document' => $document,
        ]));

        $this->assertSame('', ob_get_contents());
        $response->assertOk()->assertHeader('Content-Length', (string) strlen($sourceBytes));
        ob_start();
        $response->baseResponse->sendContent();
        $body = ob_get_clean();
        ob_end_clean();

        $this->assertSame($sourceBytes, $body);
        $this->assertSame('image/png', (new \finfo(FILEINFO_MIME_TYPE))->buffer($body));
        $this->assertFileDoesNotExist($tempPath);
    }

    private function createUser(int $roleId): User
    {
        $user = User::factory()->create();
        $user->forceFill(['role_id' => $roleId])->save();

        return $user;
    }

    private function pngUpload(string $name): UploadedFile
    {
        return UploadedFile::fake()->createWithContent(
            $name,
            base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+/S5cAAAAASUVORK5CYII=')
        );
    }

    private function pdfUpload(string $name): UploadedFile
    {
        return UploadedFile::fake()->createWithContent(
            $name,
            "%PDF-1.4\n1 0 obj<</Type/Catalog>>endobj\ntrailer<</Root 1 0 R>>\n%%EOF"
        );
    }

    private function createGym(User $owner): Gym
    {
        return Gym::query()->create([
            'owner_id' => $owner->id,
            'gym_name' => 'Preview Gym',
            'city' => 'Amman',
            'address' => 'Test address',
            'verification_status' => 'pending',
        ]);
    }
}
