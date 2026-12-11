<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProfilePhotoTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Sementara hanya menjalankan migration yang dibutuhkan PBI-01
     * (migration inventaris PBI-12 masih rusak). Hapus setelah diperbaiki.
     *
     * @return array<string, mixed>
     */
    protected function migrateFreshUsing(): array
    {
        return [
            '--path' => [
                'database/migrations/0001_01_01_000000_create_users_table.php',
                'database/migrations/2026_12_10_130554_add_profile_fields_to_users_table.php',
                'database/migrations/2026_12_10_131933_create_emergency_contacts_table.php',
            ],
        ];
    }

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
        Storage::fake('public');
    }

    public function test_user_dapat_mengunggah_foto_profil(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post(route('profile.photo.update'), [
                'photo' => UploadedFile::fake()->image('foto.jpg'),
            ])
            ->assertRedirect(route('profile.show'));

        $user->refresh();
        $this->assertNotNull($user->photo_path);
        Storage::disk('public')->assertExists($user->photo_path);
    }

    public function test_foto_lama_dihapus_saat_diganti(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post(route('profile.photo.update'), [
            'photo' => UploadedFile::fake()->image('lama.jpg'),
        ]);
        $fotoLama = $user->fresh()->photo_path;

        $this->actingAs($user)->post(route('profile.photo.update'), [
            'photo' => UploadedFile::fake()->image('baru.png'),
        ]);

        Storage::disk('public')->assertMissing($fotoLama);
        Storage::disk('public')->assertExists($user->fresh()->photo_path);
    }

    public function test_berkas_selain_gambar_ditolak(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post(route('profile.photo.update'), [
                'photo' => UploadedFile::fake()->create('dokumen.pdf', 100, 'application/pdf'),
            ])
            ->assertSessionHasErrors('photo');

        $this->assertNull($user->fresh()->photo_path);
    }

    public function test_foto_lebih_dari_2mb_ditolak(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post(route('profile.photo.update'), [
                'photo' => UploadedFile::fake()->image('besar.jpg')->size(3000),
            ])
            ->assertSessionHasErrors('photo');
    }

    public function test_foto_wajib_dipilih(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post(route('profile.photo.update'), [])
            ->assertSessionHasErrors('photo');
    }

    public function test_user_dapat_menghapus_foto_profil(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post(route('profile.photo.update'), [
            'photo' => UploadedFile::fake()->image('foto.jpg'),
        ]);
        $path = $user->fresh()->photo_path;

        $this->actingAs($user)
            ->delete(route('profile.photo.destroy'))
            ->assertRedirect(route('profile.show'));

        $this->assertNull($user->fresh()->photo_path);
        Storage::disk('public')->assertMissing($path);
    }
}