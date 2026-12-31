<?php

namespace App\Http\Middleware;

use App\Models\Blacklist;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;

class CheckStatus
{
    public function handle(Request $request, Closure $next): Response
    {
        $device = $request->cookie('device_id');
        if (! $device) {
            $device = (string) Str::uuid();
            Cookie::queue(Cookie::forever('device_id', $device));
        }
        abort_if(Blacklist::where('type', 'perangkat')->where('value', $device)->exists(), 403, 'Perangkat diblokir.');

        if ($user = $request->user()) {
            $nomorDiblokir = Blacklist::where('type', 'nomor_hp')->where('value', $user->phone)->exists();
            if ($user->status !== 'aktif' || $nomorDiblokir) {
                Auth::logout();
                $request->session()->invalidate();
                abort(403, 'Akun tidak aktif.');
            }
            if ($user->device_id !== $device) {
                $user->forceFill(['device_id' => $device])->save();
            }
        }

        return $next($request);
    }
}