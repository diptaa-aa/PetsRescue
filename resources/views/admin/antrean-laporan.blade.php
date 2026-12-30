@extends('layouts.app')
@section('title', 'Antrean Laporan - PetRescue')

@section('content')
@php
    $batas1 = config('bot.batas_tingkat_1');
    $batas2 = config('bot.batas_tingkat_2');
@endphp

<div class="min-h-screen bg-[#F6F9F6]">
    <div class="w-full px-6 py-10 lg:px-12">

        <h1 class="text-3xl font-extrabold text-[#252A26]">Antrean <span class="text-[#315C46]">Verifikasi Laporan</span></h1>
        <p class="mt-2 text-gray-600">Laporan yang dicurigai bot dan perlu diperiksa admin.</p>

        {{-- Keterangan skor bot --}}
        <div class="mt-6 grid gap-3 sm:grid-cols-3">
            <div class="rounded-2xl border border-green-200 bg-green-50 p-4">
                <p class="text-2xl font-extrabold text-green-800">0 – {{ $batas1 }}</p>
                <p class="font-bold text-green-800">Lolos</p>
                <p class="mt-1 text-sm text-gray-600">Langsung siap disurvei, tidak masuk antrean.</p>
            </div>
            <div class="rounded-2xl border border-amber-200 bg-amber-50 p-4">
                <p class="text-2xl font-extrabold text-amber-800">{{ $batas1 + 1 }} – {{ $batas2 }}</p>
                <p class="font-bold text-amber-800">Ditandai</p>
                <p class="mt-1 text-sm text-gray-600">Mencurigakan, perlu dicek admin.</p>
            </div>
            <div class="rounded-2xl border border-red-200 bg-red-50 p-4">
                <p class="text-2xl font-extrabold text-red-800">{{ $batas2 + 1 }} ke atas</p>
                <p class="font-bold text-red-800">Ditahan</p>
                <p class="mt-1 text-sm text-gray-600">Ditahan sampai admin memutuskan.</p>
            </div>
        </div>

        @if (session('sukses'))
            <p class="mt-6 rounded-xl bg-green-100 p-3 text-green-800">{{ session('sukses') }}</p>
        @endif

        <p class="mb-3 mt-8 font-bold text-[#252A26]">{{ $reports->total() }} laporan menunggu</p>

        <div class="grid items-start gap-5 lg:grid-cols-2 2xl:grid-cols-3">
        @forelse ($reports as $report)
            @php $ditahan = $report->bot_status === 'ditahan'; @endphp
            <article class="rounded-3xl border border-gray-100 bg-white p-6 shadow-sm">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <h2 class="text-lg font-extrabold">#{{ $report->id }} {{ $report->title }}</h2>
                        <p class="text-sm text-gray-500">{{ $report->user->name }} &middot; {{ $report->location_name }}, {{ $report->city }} &middot; {{ $report->created_at->diffForHumans() }}</p>
                    </div>
                    <div class="shrink-0 rounded-2xl px-4 py-2 text-center {{ $ditahan ? 'bg-red-100 text-red-800' : 'bg-amber-100 text-amber-800' }}">
                        <p class="text-2xl font-extrabold leading-none">{{ $report->bot_score }}</p>
                        <p class="mt-1 text-xs font-bold uppercase">{{ $report->bot_status }}</p>
                    </div>
                </div>

                @if ($report->photos->isNotEmpty())
                    <div class="mt-4 flex flex-wrap gap-2">
                        @foreach ($report->photos as $foto)
                            <img src="{{ asset('storage/'.$foto->photo_path) }}" alt="Foto laporan {{ $report->id }}" class="h-36 rounded-2xl object-cover">
                        @endforeach
                    </div>
                @else
                    <p class="mt-4 rounded-2xl border border-dashed border-gray-300 p-4 text-center text-sm text-gray-500">Tidak ada foto</p>
                @endif

                <p class="mt-4 text-gray-700">{{ $report->description }}</p>

                <div class="mt-4">
                    <p class="mb-2 text-sm font-bold">Alasan skor:</p>
                    <div class="flex flex-wrap gap-2">
                        @foreach (json_decode($report->bot_details ?? '[]', true) as $alasan => $poin)
                            <span class="rounded-full bg-gray-100 px-3 py-1 text-sm">{{ str_replace('_', ' ', $alasan) }} <b>+{{ $poin }}</b></span>
                        @endforeach
                    </div>
                </div>

                <form method="POST" action="{{ route('antrean.putuskan', $report) }}" class="mt-5 flex flex-wrap gap-2 border-t border-gray-100 pt-4">
                    @csrf @method('PATCH')
                    <button name="keputusan" value="setujui" class="cursor-pointer rounded-full bg-[#315C46] px-6 py-2 font-semibold text-white hover:bg-[#252A26]">✓ Setujui</button>
                    <button name="keputusan" value="tahan" class="cursor-pointer rounded-full border border-gray-300 px-6 py-2 font-semibold hover:bg-gray-100">Tahan</button>
                    <button name="keputusan" value="tolak" onclick="return confirm('Tolak laporan ini?')" class="cursor-pointer rounded-full bg-red-700 px-6 py-2 font-semibold text-white hover:bg-red-800">Tolak</button>
                </form>
            </article>
        @empty
            <div class="col-span-full rounded-3xl bg-white p-10 text-center shadow-sm">
                <p class="text-4xl">🐾</p>
                <p class="mt-2 font-bold">Antrean kosong</p>
                <p class="text-sm text-gray-500">Tidak ada laporan yang perlu diperiksa.</p>
            </div>
        @endforelse
        </div>

        <div class="mt-6">{{ $reports->links() }}</div>
    </div>
</div>
@endsection
