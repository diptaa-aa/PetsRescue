<?php

namespace App\Http\Controllers;

use App\Models\Report;
use App\Models\ReportPhoto;
use App\Services\BotVerifikasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReportController extends Controller
{
    /**
     * Menampilkan peta dan daftar laporan hewan.
     */
    public function index(Request $request)
    {
        $query = Report::with(['user', 'primaryPhoto'])
            ->where('verification_status', 'terverifikasi');

        // Pencarian laporan
        if ($request->filled('q')) {
            $keyword = $request->q;

            $query->where(function ($q) use ($keyword) {
                $q->where('title', 'like', "%{$keyword}%")
                    ->orWhere('animal_type', 'like', "%{$keyword}%")
                    ->orWhere('location_name', 'like', "%{$keyword}%")
                    ->orWhere('city', 'like', "%{$keyword}%")
                    ->orWhere('address', 'like', "%{$keyword}%");
            });
        }

        // Filter status penanganan
        $allowedStatuses = [
            'perlu_penanganan',
            'dalam_proses',
            'tertangani',
        ];

        if (
            $request->filled('status') &&
            in_array($request->status, $allowedStatuses, true)
        ) {
            $query->where('handling_status', $request->status);
        }

        // Daftar laporan
        $reports = (clone $query)
            ->latest()
            ->paginate(10)
            ->withQueryString();

        // Laporan terbaru
        $latestReports = Report::with(['user', 'primaryPhoto'])
            ->where('verification_status', 'terverifikasi')
            ->latest()
            ->take(4)
            ->get();

        // Data laporan untuk peta
        $mapReports = (clone $query)
            ->whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->latest()
            ->get()
            ->map(function ($report) {
                return [
                    'id' => $report->id,
                    'title' => $report->title,
                    'animal_type' => $report->animal_type,
                    'location' => $report->location_name,
                    'city' => $report->city,
                    'latitude' => (float) $report->latitude,
                    'longitude' => (float) $report->longitude,
                    'status' => $report->handling_status,
                    'detail_url' => route('reports.show', $report->id),
                ];
            })
            ->values();

        return view('reports.map', compact(
            'reports',
            'latestReports',
            'mapReports'
        ));
    }

    /**
     * Menampilkan formulir pelaporan hewan.
     */
    public function create()
    {
        return view('reports.create');
    }

    /**
     * Menyimpan laporan hewan baru.
     */
    public function store(Request $request, BotVerifikasi $bot)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'animal_type' => 'required|string|max:100',
            'animal_name' => 'nullable|string|max:100',
            'color' => 'nullable|string|max:100',
            'condition' => 'required|string|max:100',
            'location_name' => 'required|string|max:255',
            'address' => 'required|string|max:255',
            'city' => 'required|string|max:100',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
            'photos' => 'nullable|array|max:5',
            'photos.*' => 'image|mimes:jpg,jpeg,png,webp|max:2048',
        ], [
            'title.required' => 'Judul laporan wajib diisi.',
            'description.required' => 'Deskripsi laporan wajib diisi.',
            'animal_type.required' => 'Jenis hewan wajib dipilih.',
            'condition.required' => 'Kondisi hewan wajib dipilih.',
            'location_name.required' => 'Nama lokasi wajib diisi.',
            'address.required' => 'Alamat lengkap wajib diisi.',
            'city.required' => 'Kota atau kabupaten wajib diisi.',
            'photos.max' => 'Maksimal 5 foto yang dapat diunggah.',
            'photos.*.image' => 'File yang diunggah harus berupa gambar.',
            'photos.*.max' => 'Ukuran setiap foto maksimal 2 MB.',
        ]);

        // Bot: batasi laporan dari akun baru
        if ($bot->kenaBatasHarian($request->user())) {
            return back()->withInput()->withErrors([
                'photos' => 'Akun baru dibatasi '.config('bot.batas_harian_akun_baru').' laporan per 24 jam.',
            ]);
        }

        // Simpan data laporan
        $report = Report::create([
            'user_id' => Auth::id(),
            'title' => $validated['title'],
            'description' => $validated['description'],
            'animal_type' => $validated['animal_type'],
            'animal_name' => $validated['animal_name'] ?? null,
            'color' => $validated['color'] ?? null,
            'condition' => $validated['condition'],
            'location_name' => $validated['location_name'],
            'address' => $validated['address'],
            'city' => $validated['city'],
            'latitude' => $validated['latitude'] ?? null,
            'longitude' => $validated['longitude'] ?? null,
            'verification_status' => 'menunggu',
            'handling_status' => 'perlu_penanganan',
        ]);

        // Simpan foto laporan
        if ($request->hasFile('photos')) {
            foreach ($request->file('photos') as $index => $photo) {
                $path = $photo->store('reports', 'public');

                ReportPhoto::create([
                    'report_id' => $report->id,
                    'photo_path' => $path,
                    'is_primary' => $index === 0,
                ]);
            }
        }

        // Bot: beri skor setelah laporan dan foto tersimpan
        $report->forceFill(['device_id' => $bot->idPerangkat($request->cookie('device_id'))])->save();
        $bot->periksa($report);

        return redirect()
            ->route('reports.create')
            ->with(
                'success',
                'Laporan berhasil dikirim. Laporan akan diperiksa oleh tim PetRescue.'
            );
    }

    /**
     * Menampilkan seluruh laporan terverifikasi.
     */
    public function listing(Request $request)
    {
        $query = Report::with(['user', 'primaryPhoto'])
            ->where('verification_status', 'terverifikasi');

        // Pencarian laporan
        if ($request->filled('q')) {
            $keyword = $request->q;

            $query->where(function ($q) use ($keyword) {
                $q->where('title', 'like', "%{$keyword}%")
                    ->orWhere('animal_type', 'like', "%{$keyword}%")
                    ->orWhere('location_name', 'like', "%{$keyword}%")
                    ->orWhere('city', 'like', "%{$keyword}%")
                    ->orWhere('address', 'like', "%{$keyword}%");
            });
        }

        // Filter status penanganan
        $allowedStatuses = [
            'perlu_penanganan',
            'dalam_proses',
            'tertangani',
        ];

        if (
            $request->filled('status') &&
            in_array($request->status, $allowedStatuses, true)
        ) {
            $query->where('handling_status', $request->status);
        }

        $reports = $query
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('reports.index', compact('reports'));
    }

    /**
     * Menampilkan detail satu laporan.
     */
    public function show(Report $report)
    {
        abort_unless(
            $report->verification_status === 'terverifikasi',
            404
        );

        $report->load([
            'user',
            'photos',
            'primaryPhoto',
        ]);

        return view('reports.show', compact('report'));
    }
}
