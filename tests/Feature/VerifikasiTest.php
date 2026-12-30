<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Verifikasi;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class VerifikasiTest extends TestCase
{
    use RefreshDatabase;

    public function test_kirim_lalu_disetujui_admin(): void
    {
        Storage::fake('local');
        $user = User::factory()->create()->fresh();
        $admin = User::factory()->create()->fresh();
        $admin->forceFill(['role' => 'admin'])->save();

        $this->actingAs($user)->post('/verifikasi', [
            'jenis' => 'ktp',
            'foto' => UploadedFile::fake()->image('ktp.jpg'),
        ]);

        $verifikasi = Verifikasi::firstOrFail();
        Storage::disk('local')->assertExists($verifikasi->foto);

        $this->get('/admin/verifikasi')->assertForbidden();

        $this->actingAs($admin)->get('/admin/verifikasi')->assertOk();
        $this->post("/admin/verifikasi/{$verifikasi->id}/setujui");

        $this->assertSame('terverifikasi', $user->fresh()->level);
    }
}