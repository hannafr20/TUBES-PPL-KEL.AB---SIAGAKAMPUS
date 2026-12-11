<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use Illuminate\Support\Facades\Hash;

class ProfileTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Sementara hanya menjalankan migration yang dibutuhkan PBI-01,
     * karena migration inventaris (PBI-12) masih rusak.
     * Hapus method ini setelah migration inventaris diperbaiki.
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

        // Halaman memakai @vite, di test tidak perlu file hasil build.
        $this->withoutVite();
    }

    public function test_user_dapat_melihat_halaman_profil(): void
    {
        $user = User::factory()->create(['name' => 'Nadia Aulia']);

        $response = $this->actingAs($user)->get(route('profile.show'));

        $response->assertOk();
        $response->assertSee('Nadia Aulia');
    }

    public function test_user_dapat_membuka_form_edit_profil(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('profile.edit'))
            ->assertOk()
            ->assertSee('Edit data diri');
    }

    public function test_user_dapat_memperbarui_data_profil(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->patch(route('profile.update'), [
            'name' => 'Nama Baru',
            'email' => 'baru@student.telkomuniversity.ac.id',
            'phone' => '081234567890',
            'nim' => '1301220042',
        ]);

        $response->assertRedirect(route('profile.show'));
        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'name' => 'Nama Baru',
            'email' => 'baru@student.telkomuniversity.ac.id',
            'phone' => '081234567890',
            'nim' => '1301220042',
        ]);
    }

    public function test_user_boleh_menyimpan_dengan_email_miliknya_sendiri(): void
    {
        $user = User::factory()->create(['email' => 'saya@example.com']);

        $this->actingAs($user)->patch(route('profile.update'), [
            'name' => 'Nama Lain',
            'email' => 'saya@example.com',
        ])->assertSessionHasNoErrors();
    }

    public function test_email_tidak_valid_ditolak(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->patch(route('profile.update'), [
            'name' => 'Nama',
            'email' => 'bukan-email',
        ])->assertSessionHasErrors('email');
    }

    public function test_email_milik_akun_lain_ditolak(): void
    {
        User::factory()->create(['email' => 'terpakai@example.com']);
        $user = User::factory()->create();

        $this->actingAs($user)->patch(route('profile.update'), [
            'name' => 'Nama',
            'email' => 'terpakai@example.com',
        ])->assertSessionHasErrors('email');
    }

    public function test_nomor_telepon_berisi_huruf_ditolak(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->patch(route('profile.update'), [
            'name' => 'Nama',
            'email' => 'valid@example.com',
            'phone' => 'abc123',
        ])->assertSessionHasErrors('phone');
    }

    public function test_nama_wajib_diisi(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->patch(route('profile.update'), [
            'name' => '',
            'email' => 'valid@example.com',
        ])->assertSessionHasErrors('name');
    }

    public function test_user_dapat_mengganti_password(): void
    {
        $user = User::factory()->create(); // password bawaan factory: "password"

        $response = $this->actingAs($user)->put(route('profile.password'), [
            'current_password' => 'password',
            'password' => 'passwordbaru123',
            'password_confirmation' => 'passwordbaru123',
        ]);

        $response->assertRedirect(route('profile.show'));
        $this->assertTrue(Hash::check('passwordbaru123', $user->fresh()->password));
    }

    public function test_password_lama_salah_ditolak(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->put(route('profile.password'), [
            'current_password' => 'salah-banget',
            'password' => 'passwordbaru123',
            'password_confirmation' => 'passwordbaru123',
        ])->assertSessionHasErrors('current_password');

        $this->assertTrue(Hash::check('password', $user->fresh()->password));
    }

    public function test_konfirmasi_password_baru_harus_sama(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->put(route('profile.password'), [
            'current_password' => 'password',
            'password' => 'passwordbaru123',
            'password_confirmation' => 'beda',
        ])->assertSessionHasErrors('password');
    }
}