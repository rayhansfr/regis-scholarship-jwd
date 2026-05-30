<?php

namespace Tests\Feature;

// use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * A basic test example.
     */
    public function test_the_application_returns_a_successful_response(): void
    {
        $response = $this->get('/');

        $response->assertRedirect('/pilihan-beasiswa');
    }

    public function test_scholarship_pages_are_available(): void
    {
        $this->get('/pilihan-beasiswa')->assertOk()->assertSee('Pilihan Beasiswa');
        $this->get('/daftar')->assertOk()->assertSee('Registrasi Beasiswa')->assertSee('3.4');
        $this->get('/hasil')->assertOk()->assertSee('Hasil Pendaftaran');
    }

    public function test_registration_is_saved_to_session_and_document_can_be_viewed(): void
    {
        Storage::fake('public');

        $response = $this->post('/daftar', [
            'name' => 'Budi Santoso',
            'email' => 'budi@example.com',
            'phone' => '08123456789',
            'semester' => 4,
            'last_gpa' => 3.40,
            'scholarship_type' => 'akademik',
            'document' => UploadedFile::fake()->create('syarat.pdf', 128, 'application/pdf'),
        ]);

        $response->assertRedirect('/hasil');

        $registrations = session('scholarship_registrations');
        $this->assertCount(1, $registrations);
        Storage::disk('public')->assertExists($registrations[0]['document_path']);

        $this->get($registrations[0]['document_url'])->assertOk();
    }

    public function test_phone_number_must_only_contain_digits(): void
    {
        Storage::fake('public');

        $response = $this->post('/daftar', [
            'name' => 'Budi Santoso',
            'email' => 'budi@example.com',
            'phone' => '0812-abc',
            'semester' => 4,
            'last_gpa' => 3.40,
            'scholarship_type' => 'akademik',
            'document' => UploadedFile::fake()->create('syarat.pdf', 128, 'application/pdf'),
        ]);

        $response->assertSessionHasErrors('phone');
    }

    public function test_gpa_below_three_cannot_register_for_scholarship(): void
    {
        Storage::fake('public');

        $response = $this->post('/daftar', [
            'name' => 'Siti Aminah',
            'email' => 'siti@example.com',
            'phone' => '08123456789',
            'semester' => 1,
            'last_gpa' => 2.80,
            'scholarship_type' => 'akademik',
            'document' => UploadedFile::fake()->create('syarat.pdf', 128, 'application/pdf'),
        ]);

        $response->assertSessionHasErrors('last_gpa');
        $this->assertNull(session('scholarship_registrations'));
    }
}
