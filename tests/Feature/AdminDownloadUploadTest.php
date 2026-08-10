<?php

namespace Tests\Feature;

use App\Models\FacultyDownload;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminDownloadUploadTest extends TestCase
{
    use RefreshDatabase;

    public function test_php_upload_error_mentions_the_filename_and_reason(): void
    {
        $admin = $this->makeSuperAdmin();
        $temporaryFile = tempnam(sys_get_temp_dir(), 'sipeer-upload-');
        $this->assertIsString($temporaryFile);

        $upload = new UploadedFile(
            $temporaryFile,
            'laporan-besar.pdf',
            'application/pdf',
            UPLOAD_ERR_INI_SIZE,
            true,
        );

        try {
            $response = $this->actingAs($admin)
                ->from(route('downloads.create'))
                ->post(route('downloads.store'), [
                    'scope' => 'global',
                    'files' => [[
                        'title' => 'Laporan Besar',
                        'file' => $upload,
                    ]],
                ]);

            $response->assertRedirect(route('downloads.create'))
                ->assertSessionHasErrors('files.0.file');

            $message = session('errors')->first('files.0.file');
            $this->assertStringContainsString('File "laporan-besar.pdf" gagal diunggah karena', $message);
            $this->assertStringContainsString('batas upload server', $message);
        } finally {
            @unlink($temporaryFile);
        }
    }

    public function test_oversized_post_request_has_a_clear_validation_message(): void
    {
        $admin = $this->makeSuperAdmin();
        $postLimit = $this->iniBytes((string) ini_get('post_max_size'));

        $response = $this->actingAs($admin)
            ->from(route('downloads.create'))
            ->withServerVariables(['CONTENT_LENGTH' => $postLimit + 1])
            ->post(route('downloads.store'));

        $response->assertRedirect(route('downloads.create'))
            ->assertSessionHasErrors('files');

        $this->assertStringContainsString(
            'total ukuran seluruh file melebihi batas request server',
            session('errors')->first('files'),
        );
    }

    public function test_valid_file_can_still_be_uploaded(): void
    {
        Storage::fake('local');
        $admin = $this->makeSuperAdmin();
        $upload = UploadedFile::fake()->create('panduan.pdf', 100, 'application/pdf');

        $response = $this->actingAs($admin)->post(route('downloads.store'), [
            'scope' => 'global',
            'files' => [[
                'title' => 'Panduan',
                'file' => $upload,
            ]],
        ]);

        $response->assertRedirect(route('downloads.index'));
        $download = FacultyDownload::where('title', 'Panduan')->firstOrFail();

        Storage::disk('local')->assertExists('faculty-downloads/' . $download->stored_filename);
    }

    public function test_delete_button_uses_data_attributes_instead_of_inline_javascript(): void
    {
        $admin = $this->makeSuperAdmin();

        FacultyDownload::create([
            'is_global' => true,
            'title' => 'Panduan "Lengkap"',
            'original_filename' => 'panduan.pdf',
            'stored_filename' => 'global/panduan.pdf',
            'file_size' => 1024,
            'mime_type' => 'application/pdf',
            'uploaded_by' => $admin->id,
        ]);

        $response = $this->actingAs($admin)->get(route('downloads.index'));

        $response->assertOk()
            ->assertSee('data-download-delete', false)
            ->assertSee('data-confirm-message=', false)
            ->assertDontSee('onclick="swalDelete', false);
    }

    private function makeSuperAdmin(): User
    {
        return User::create([
            'name' => 'Super Admin Test',
            'email' => 'super-admin-download-' . uniqid() . '@test.com',
            'password' => Hash::make('password'),
            'role' => 'super_admin',
            'is_active' => true,
        ]);
    }

    private function iniBytes(string $value): int
    {
        $value = trim($value);
        $unit = strtolower(substr($value, -1));
        $bytes = (int) $value;

        return match ($unit) {
            'g' => $bytes * 1024 * 1024 * 1024,
            'm' => $bytes * 1024 * 1024,
            'k' => $bytes * 1024,
            default => $bytes,
        };
    }
}
