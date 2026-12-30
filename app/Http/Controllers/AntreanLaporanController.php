<?php

namespace App\Http\Controllers;

use App\Models\Report;
use Illuminate\Http\Request;

class AntreanLaporanController extends Controller
{
    public function index(Request $request)
    {
        $this->hanyaAdmin($request);

        $reports = Report::with('user', 'photos')
            ->where('verification_status', 'menunggu')
            ->whereIn('bot_status', ['ditandai', 'ditahan'])
            ->orderByDesc('bot_score')
            ->oldest()
            ->paginate(10);

        return view('admin.antrean-laporan', compact('reports'));
    }

    public function putuskan(Request $request, Report $report)
    {
        $this->hanyaAdmin($request);
        $keputusan = $request->validate(['keputusan' => 'required|in:setujui,tolak,tahan'])['keputusan'];

        abort_unless(
            $report->verification_status === 'menunggu' && in_array($report->bot_status, ['ditandai', 'ditahan']),
            409,
            'Laporan ini tidak ada di antrean.',
        );

        // Disetujui = boleh disurvei relawan. Tampil di peta baru setelah survei.
        $report->forceFill(match ($keputusan) {
            'setujui' => ['bot_status' => 'disetujui'],
            'tolak' => ['verification_status' => 'ditolak'],
            'tahan' => ['bot_status' => 'ditahan'],
        })->save();

        if (class_exists(\App\Models\AuditLog::class)) {
            \App\Models\AuditLog::record($request->user()->id, 'laporan_'.$keputusan, ['report_id' => $report->id]);
        }

        return back()->with('sukses', "Laporan #{$report->id}: {$keputusan}.");
    }

    private function hanyaAdmin(Request $request): void
    {
        abort_unless($request->user()->can('admin'), 403);
    }
}
