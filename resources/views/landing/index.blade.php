
@extends('layouts.app')

@section('title', 'PetRescue - Setiap Hewan Berhak Ditolong')

@section('content')

<main>
    <section class="min-h-screen flex items-center justify-center">
        <div class="text-center px-6">

            <h1 class="text-4xl font-bold text-[#315C46]">
                PetRescue
            </h1>

            <p class="mt-4 text-[#252A26]">
                Setiap Hewan Berhak Mendapatkan Pertolongan.
            </p>

            <a href="/beranda"
               class="inline-block mt-8 rounded-lg bg-[#315C46] px-6 py-3 text-white">
                Jelajahi PetRescue
            </a>

        </div>
    </section>
</main>

@endsection
