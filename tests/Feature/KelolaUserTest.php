<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class KelolaUserTest extends TestCase
{
    use RefreshDatabase;

    public function test_bekukan_dan_blacklist(): void
    {
        $admin = User::factory()->create();
        $admin->forceFill(['role' => 'admin'])->save();
        $user = User::factory()->create();
        $user->forceFill(['phone' => '0811'])->save();

        $this->actingAs($admin->fresh());
        $this->post("/admin/users/{$user->id}/bekukan");
        $this->assertSame('dibekukan', $user->fresh()->status);

        $this->post("/admin/users/{$user->id}/aktifkan");
        $this->post("/admin/users/{$user->id}/blacklist", ['reason' => 'laporan palsu']);
        $this->assertDatabaseHas('blacklists', ['type' => 'nomor_hp', 'value' => '0811']);

        $this->actingAs($user->fresh())->get('/profil')->assertForbidden();
    }
}