<?php

namespace Tests\Feature;

use App\Models\Report;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class BotVerifikasiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        Storage::fake('public');
    }

    private function foto(int $seed): UploadedFile
    {
        mt_srand($seed);
        $img = imagecreatetruecolor(90, 80);
        for ($x = 0; $x < 9; $x++) {
            for ($y = 0; $y < 8; $y++) {
                $w = mt_rand(0, 255);
                imagefilledrectangle($img, $x * 10, $y * 10, $x * 10 + 9, $y * 10 + 9, imagecolorallocate($img, $w, $w, $w));
            }
        }
        ob_start();
        imagejpeg($img, null, 95);

        return UploadedFile::fake()->createWithContent("foto$seed.jpg", ob_get_clean());
    }

    private function akun(int $umurHari): User
    {
        $user = User::factory()->create();
        $user->forceFill(['created_at' => now()->subDays($umurHari)])->save();

        return $user->fresh();
    }

    private function kirim(User $user, array $fotos)
    {
        return $this->actingAs($user)->post('/laporkan-hewan', [
            'title' => 'Kucing terlantar', 'description' => 'Terluka', 'animal_type' => 'Kucing',
            'condition' => 'Terluka', 'location_name' => 'Gamping', 'address' => 'Jalan Wates',
            'city' => 'Sleman', 'latitude' => -7.77, 'longitude' => 110.35, 'photos' => $fotos,
        ]);
    }

    public function test_laporan_bersih_lolos_tapi_belum_tampil_publik(): void
    {
        $this->kirim($this->akun(3), [$this->foto(1)])->assertSessionHasNoErrors()->assertRedirect();

        $report = Report::sole();
        $this->assertSame(0, (int) $report->bot_score);
        $this->assertSame('lolos', $report->bot_status);
        $this->assertSame('menunggu', $report->verification_status);
    }

    public function test_foto_sama_ditandai(): void
    {
        $user = $this->akun(3);
        $this->kirim($user, [$this->foto(1)]);
        $this->kirim($user, [$this->foto(2), $this->foto(1)]);

        $report = Report::latest('id')->first();
        $this->assertSame(50, (int) $report->bot_score);
        $this->assertSame('ditandai', $report->bot_status);
    }

    public function test_tanpa_foto_ditandai(): void
    {
        $this->kirim($this->akun(3), []);

        $this->assertSame('ditandai', Report::sole()->bot_status);
    }

    public function test_akun_baru_dibatasi_tiga_laporan(): void
    {
        $user = $this->akun(0);
        foreach ([1, 2, 3] as $seed) {
            $this->kirim($user, [$this->foto($seed)])->assertSessionHasNoErrors();
        }
        $this->kirim($user, [$this->foto(4)])->assertSessionHasErrors('photos');
        $this->assertSame(3, Report::count());
    }

    public function test_hanya_admin_yang_bisa_memutuskan(): void
    {
        $pelapor = $this->akun(3);
        $this->kirim($pelapor, []);
        $id = Report::sole()->id;

        $this->get('/admin/antrean')->assertForbidden();
        $this->patch("/admin/antrean/$id", ['keputusan' => 'setujui'])->assertForbidden();

        $admin = $this->akun(3);
        config(['bot.email_admin' => [$admin->email]]);
        $this->actingAs($admin);
        $this->get('/admin/antrean')->assertOk()->assertSee('tanpa foto');
        $this->patch("/admin/antrean/$id", ['keputusan' => 'setujui'])->assertRedirect();
        $this->assertSame('disetujui', Report::sole()->bot_status);
        $this->assertSame('menunggu', Report::sole()->verification_status);
        $this->patch("/admin/antrean/$id", ['keputusan' => 'tolak'])->assertStatus(409);
    }

    public function test_menu_admin_hanya_untuk_admin(): void
    {
        $admin = $this->akun(3);
        config(['bot.email_admin' => [$admin->email]]);

        $this->actingAs($this->akun(3))->get('/tentang-kami')->assertDontSee('Antrean Admin');
        $this->actingAs($admin)->get('/tentang-kami')->assertSee('Antrean Admin');
    }
}
