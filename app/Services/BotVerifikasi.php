<?php

namespace App\Services;

use App\Models\Report;
use App\Models\ReportPhoto;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class BotVerifikasi
{
    /**
     * Nilai laporan yang sudah tersimpan beserta fotonya.
     * Status publik (verification_status) tidak diubah: itu baru berubah setelah survei/admin.
     */
    public function periksa(Report $report): void
    {
        $aturan = config('bot');
        $rincian = [];
        $kena = function (string $nama) use (&$rincian, $aturan) {
            $rincian[$nama] = $aturan['bobot'][$nama];
        };

        $report->load('photos', 'user');

        if ($report->photos->isEmpty()) {
            $kena('tanpa_foto');
        }

        foreach ($report->photos as $foto) {
            $path = Storage::disk('public')->path($foto->photo_path);
            $hash = $this->hash($path);

            if (! isset($rincian['foto_duplikat']) && $this->duplikat($hash, $report->id)) {
                $kena('foto_duplikat');
            }
            $foto->forceFill(['photo_hash' => $hash])->save();

            // Banyak kamera/browser membuang EXIF, jadi EXIF kosong tidak dihukum
            $exif = $this->exif($path);

            if ($exif['gps'] && $report->latitude !== null && $report->longitude !== null
                && $this->jarak($exif['gps'][0], $exif['gps'][1], (float) $report->latitude, (float) $report->longitude) > $aturan['jarak_gps_meter']) {
                $kena('gps_tidak_cocok');
            }

            if ($exif['waktu'] && $exif['waktu']->lt(now()->subHours($aturan['umur_foto_jam']))) {
                $kena('foto_lama');
            }
        }

        if ($this->akunBaru($report->user)) {
            $kena('akun_baru');
        }

        if ($report->device_id
            && Report::where('device_id', $report->device_id)->distinct()->count('user_id') >= $aturan['akun_per_perangkat']) {
            $kena('perangkat_banyak_akun');
        }

        if ($this->laporanHariIni($report->user) >= $aturan['banyak_laporan_per_hari']) {
            $kena('terlalu_banyak_laporan');
        }

        $skor = array_sum($rincian);
        $tingkat = match (true) {
            $skor <= $aturan['batas_tingkat_1'] => 1,
            $skor <= $aturan['batas_tingkat_2'] => 2,
            default => 3,
        };

        $report->forceFill([
            'bot_score' => $skor,
            'bot_tier' => $tingkat,
            'bot_status' => [1 => 'lolos', 2 => 'ditandai', 3 => 'ditahan'][$tingkat],
            'bot_details' => json_encode($rincian),
        ])->save();

        // Log audit punya Tia, dipakai kalau sudah digabung
        if (class_exists(\App\Models\AuditLog::class)) {
            \App\Models\AuditLog::record(null, 'bot_menilai_laporan', [
                'report_id' => $report->id, 'skor' => $skor, 'tingkat' => $tingkat,
            ]);
        }
    }

    // ID perangkat disimpan di cookie selama setahun
    public function idPerangkat(?string $lama): string
    {
        $id = Str::isUuid($lama) ? $lama : (string) Str::uuid();
        cookie()->queue('device_id', $id, 60 * 24 * 365);

        return $id;
    }

    public function kenaBatasHarian(User $user): bool
    {
        return $this->akunBaru($user)
            && $this->laporanHariIni($user) >= config('bot.batas_harian_akun_baru');
    }

    private function akunBaru(User $user): bool
    {
        return $user->created_at->gt(now()->subDay());
    }

    private function laporanHariIni(User $user): int
    {
        return Report::where('user_id', $user->id)->where('created_at', '>=', now()->subDay())->count();
    }

    private function duplikat(string $hash, int $reportId): bool
    {
        $maks = config('bot.selisih_hash_maks');
        $lama = ReportPhoto::whereNotNull('photo_hash')->where('report_id', '!=', $reportId)->lazyById();

        foreach ($lama as $foto) {
            if (count(array_diff_assoc(str_split($foto->photo_hash), str_split($hash))) <= $maks) {
                return true;
            }
        }

        return false;
    }

    /**
     * Sidik jari foto (difference hash, 64 bit). Foto yang mirip hasilnya mirip.
     */
    public function hash(string $path): string
    {
        $asli = imagecreatefromstring(file_get_contents($path));
        $kecil = imagecreatetruecolor(9, 8);
        imagecopyresampled($kecil, $asli, 0, 0, 0, 0, 9, 8, imagesx($asli), imagesy($asli));

        $terang = function (int $x, int $y) use ($kecil) {
            $rgb = imagecolorat($kecil, $x, $y);

            return (($rgb >> 16) & 255) * 0.3 + (($rgb >> 8) & 255) * 0.59 + ($rgb & 255) * 0.11;
        };

        $hash = '';
        for ($y = 0; $y < 8; $y++) {
            for ($x = 0; $x < 8; $x++) {
                $hash .= $terang($x, $y) > $terang($x + 1, $y) ? '1' : '0';
            }
        }

        return $hash;
    }

    /** @return array{gps: ?array{0:float,1:float}, waktu: ?Carbon} */
    private function exif(string $path): array
    {
        $hasil = ['gps' => null, 'waktu' => null];
        $exif = function_exists('exif_read_data') ? @exif_read_data($path) : false;

        if (! $exif) {
            return $hasil;
        }

        if (isset($exif['GPSLatitude'], $exif['GPSLongitude'])) {
            $hasil['gps'] = [
                $this->keDesimal($exif['GPSLatitude'], $exif['GPSLatitudeRef'] ?? 'N'),
                $this->keDesimal($exif['GPSLongitude'], $exif['GPSLongitudeRef'] ?? 'E'),
            ];
        }

        if (preg_match('/^[1-9]\d{3}:\d\d:\d\d \d\d:\d\d:\d\d$/', $exif['DateTimeOriginal'] ?? '')) {
            $hasil['waktu'] = Carbon::createFromFormat('Y:m:d H:i:s', $exif['DateTimeOriginal'], 'Asia/Jakarta');
        }

        return $hasil;
    }

    private function keDesimal(array $dms, string $arah): float
    {
        [$derajat, $menit, $detik] = array_map(function ($nilai) {
            [$atas, $bawah] = array_pad(explode('/', (string) $nilai), 2, 1);

            return (float) $bawah ? (float) $atas / (float) $bawah : 0.0;
        }, $dms);

        $desimal = $derajat + $menit / 60 + $detik / 3600;

        return in_array($arah, ['S', 'W']) ? -$desimal : $desimal;
    }

    private function jarak(float $lat1, float $lng1, float $lat2, float $lng2): float
    {
        $a = sin(deg2rad($lat2 - $lat1) / 2) ** 2
            + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * sin(deg2rad($lng2 - $lng1) / 2) ** 2;

        return 6371000 * 2 * asin(min(1, sqrt($a))); // meter
    }
}
