<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Blacklist;
use App\Models\User;
use Illuminate\Http\Request;

class KelolaUserController extends Controller
{
    public function daftar()
    {
        return response()->json(User::select('id', 'name', 'email', 'phone', 'role', 'level', 'status', 'warnings')->latest('id')->paginate(20));
    }

    public function peringatkan(Request $request, User $user)
    {
        $this->pastikanBukanAdmin($user);
        $user->increment('warnings');
        return $this->selesai($request, $user, 'peringatan_user');
    }

    public function bekukan(Request $request, User $user)
    {
        $this->pastikanBukanAdmin($user);
        abort_unless($user->status === 'aktif', 422, 'Akun tidak sedang aktif.');
        $user->forceFill(['status' => 'dibekukan'])->save();
        return $this->selesai($request, $user, 'bekukan_user');
    }

    public function aktifkan(Request $request, User $user)
    {
        abort_unless($user->status === 'dibekukan', 422, 'Hanya akun beku yang bisa diaktifkan.');
        $user->forceFill(['status' => 'aktif'])->save();
        return $this->selesai($request, $user, 'aktifkan_user');
    }

    public function blacklist(Request $request, User $user)
    {
        $this->pastikanBukanAdmin($user);
        $data = $request->validate(['reason' => 'required|string|max:255']);
        $user->forceFill(['status' => 'blacklist'])->save();

        $daftar = ['akun' => (string) $user->id, 'nomor_hp' => $user->phone, 'perangkat' => $user->device_id];
        foreach (array_filter($daftar) as $type => $value) {
            Blacklist::firstOrCreate(compact('type', 'value'), ['reason' => $data['reason']]);
        }

        return $this->selesai($request, $user, 'blacklist_user');
    }

    private function pastikanBukanAdmin(User $user): void
    {
        abort_if($user->role === 'admin', 403, 'Admin tidak bisa dikenai tindakan.');
    }

    // Catat ke log audit lalu kembali
    private function selesai(Request $request, User $user, string $aksi)
    {
        AuditLog::record($request->user()->id, $aksi, ['user_id' => $user->id]);
        return back();
    }
}