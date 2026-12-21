<?php

namespace Tests\Feature;

use App\Models\Gym;
use App\Models\User;
use App\Services\GymVerificationDocumentStorage;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Mockery;
use Tests\TestCase;

class GymVerificationDocumentUploadFlowTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'services.cloudinary.cloud_name' => null,
            'services.cloudinary.api_key' => null,
            'services.cloudinary.api_secret' => null,
        ]);
        DB::table('roles')->insert([
            ['role_id' => 1, 'role_name' => 'user'],
            ['role_id' => 2, 'role_name' => 'owner'],
            ['role_id' => 3, 'role_name' => 'admin'],
        ]);
    }

    public function test_gym_owner_registration_stores_all_three_documents_through_the_service(): void
    {
        $storage = Mockery::mock(GymVerificationDocumentStorage::class);
        $storage->shouldReceive('store')->times(3)->andReturnUsing(
            fn ($file, $gymId) => "gym-verification/{$gymId}/{$file->getClientOriginalName()}"
        );
        $this->app->instance(GymVerificationDocumentStorage::class, $storage);

        $this->post(route('gym-owner.register.store'), [
            'name' => 'New Owner',
            'email' => 'private-storage-owner@example.test',
            'password' => 'StrongPassword123!',
            'password_confirmation' => 'StrongPassword123!',
            'gym_name' => 'Registration Gym',
            'city' => 'Amman',
            'address' => 'Test address',
            'profession_license' => $this->pngUpload('license.png'),
            'establishment_certificate' => $this->pngUpload('certificate.png'),
            'commercial_registration' => $this->pdfUpload('registration.pdf'),
        ])->assertRedirect(route('dashboard', absolute: false));

        $gym = Gym::query()->where('gym_name', 'Registration Gym')->firstOrFail();
        $this->assertCount(3, $gym->verificationDocuments);
    }

    public function test_owner_creation_cleans_successful_uploads_when_a_later_upload_fails(): void
    {
        $owner = User::factory()->create();
        $owner->forceFill(['role_id' => 2])->save();

        $storage = Mockery::mock(GymVerificationDocumentStorage::class);
        $storage->shouldReceive('store')->times(3)->andReturnUsing(function ($file, $gymId) {
            if ($file->getClientOriginalName() === 'registration.pdf') {
                throw new \RuntimeException('mock upload failure');
            }

            return "cloudinary:authenticated:image:optifit/gym-verification/{$gymId}/".str_repeat('d', 32).':png';
        });
        $storage->shouldReceive('delete')->twice();
        $this->app->instance(GymVerificationDocumentStorage::class, $storage);
        $this->withoutExceptionHandling();

        try {
            $this->actingAs($owner)->post(route('owner.gyms.store'), [
                'gym_name' => 'Rollback Gym',
                'city' => 'Amman',
                'address' => 'Test address',
                'profession_license' => $this->pngUpload('license.png'),
                'establishment_certificate' => $this->pngUpload('certificate.png'),
                'commercial_registration' => $this->pdfUpload('registration.pdf'),
            ]);
            $this->fail('The mocked upload failure should be rethrown.');
        } catch (\RuntimeException $exception) {
            $this->assertSame('mock upload failure', $exception->getMessage());
        }

        $this->assertDatabaseMissing('gyms', ['gym_name' => 'Rollback Gym']);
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
}
