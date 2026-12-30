<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Verifikasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class VerifikasiController extends Controller
{
    public function kirim(Request $request)
    {
        $data = $request->validate([
            'jenis' => 'required|in:ktp,nim',
            'foto' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $user = $request->user();

        abort_if($user->level === 'terverifikasi', 422, 'Akun sudah terverifikasi.');
        abort_if(
            Verifikasi::where('user_id', $user->id)->where('status', 'menunggu')->exists(),
            422,
            'Pengajuan sebelumnya masih diproses.'
        );

        $verifikasi = Verifikasi::create([
            'user_id' => $user->id,
            'jenis' => $data['jenis'],
            'foto' => $request->file('foto')->store('verifikasi', 'local'),
        ]);

        AuditLog::record($user->id, 'kirim_verifikasi', ['verifikasi_id' => $verifikasi->id]);

        return back();
    }

    public function daftar()
    {
        return response()->json(
            Verifikasi::with('user:id,name,email')->where('status', 'menunggu')->oldest()->get()
        );
    }

    public function foto(Request $request, Verifikasi $verifikasi)
    {
        AuditLog::record($request->user()->id, 'lihat_foto_verifikasi', ['verifikasi_id' => $verifikasi->id]);

        return Storage::disk('local')->response($verifikasi->foto);
    }

    public function setujui(Request $request, Verifikasi $verifikasi)
    {
        $this->proses($request, $verifikasi, 'disetujui');

        return back();
    }

    public function tolak(Request $request, Verifikasi $verifikasi)
    {
        $data = $request->validate(['alasan' => 'required|string|max:255']);

        $this->proses($request, $verifikasi, 'ditolak', $data['alasan']);

        return back();
    }

    private function proses(Request $request, Verifikasi $verifikasi, string $status, ?string $alasan = null): void
    {
        abort_unless($verifikasi->status === 'menunggu', 422, 'Pengajuan sudah diproses.');

        DB::transaction(function () use ($request, $verifikasi, $status, $alasan) {
            $adminId = $request->user()->id;

            $verifikasi->update(['status' => $status, 'alasan' => $alasan, 'admin_id' => $adminId]);

            if ($status === 'disetujui') {
                $verifikasi->user->forceFill(['level' => 'terverifikasi'])->save();
            }

            AuditLog::record($adminId, 'verifikasi_' . $status, ['verifikasi_id' => $verifikasi->id]);
        });
    }
}