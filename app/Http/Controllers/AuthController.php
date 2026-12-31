<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

class AuthController extends Controller
{
    // Daftar akun baru, lalu kirim OTP
    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|unique:users',
            'phone' => 'required|string|max:20|unique:users',
            'password' => 'required|min:8|confirmed',
        ]);

        $user = new User();
        $user->forceFill($data)->save(); // password otomatis di-hash
        $user->refresh();

        AuditLog::record($user->id, 'register');
        Auth::login($user);
        $request->session()->regenerate();
        $this->sendOtp($user);

        return redirect('/');
    }

    // Masuk akun
    public function login(Request $request)
    {
        $data = $request->validate(['email' => 'required|email', 'password' => 'required']);

        if (! Auth::attempt($data + ['status' => 'aktif'])) {
            return back()->withErrors(['email' => 'Email/password salah atau akun tidak aktif.']);
        }

        $request->session()->regenerate();

        return redirect('/');
    }

    // Keluar akun
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }

    // Cek kode OTP dari user
    public function verifyOtp(Request $request)
    {
        $data = $request->validate(['code' => 'required|digits:6']);
        $user = $request->user();
        $otp = DB::table('otps')->where('user_id', $user->id)->first();

        if (! $otp || now()->gt($otp->expires_at) || ! Hash::check($data['code'], $otp->code_hash)) {
            return back()->withErrors(['code' => 'OTP salah atau kedaluwarsa.']);
        }

        $user->forceFill(['email_verified_at' => now()])->save();
        DB::table('otps')->where('user_id', $user->id)->delete();
        AuditLog::record($user->id, 'verifikasi_otp');

        return redirect('/');
    }

    // Buat kode OTP dan kirim ke email
    private function sendOtp(User $user): void
    {
        $code = (string) random_int(100000, 999999);

        DB::table('otps')->where('user_id', $user->id)->delete();
        DB::table('otps')->insert([
            'user_id' => $user->id,
            'code_hash' => Hash::make($code),
            'expires_at' => now()->addMinutes(5),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        Mail::raw("Kode OTP kamu: $code", fn ($m) => $m->to($user->email)->subject('OTP PetRescue'));
    }
}