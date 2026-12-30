
<nav class="sticky top-0 z-50 w-full border-b border-gray-100 bg-white">
    <div class="mx-auto flex max-w-6xl items-center justify-between px-6 py-4">

        {{-- LOGO PETRESCUE --}}
        <a
            href="{{ route('home') }}"
            class="flex items-center gap-2 text-xl font-extrabold text-[#252A26]"
        >
            <span class="text-2xl text-[#315C46]">🐾</span>
            PetRescue
        </a>

        {{-- MENU NAVIGASI --}}
        <div class="hidden items-center gap-8 text-sm font-medium text-[#252A26] md:flex">

            <a
                href="{{ route('home') }}"
                class="transition hover:text-[#315C46]"
            >
                Beranda
            </a>

            <a
                href="{{ route('reports.map') }}"
                class="transition hover:text-[#315C46]"
            >
                Peta Laporan
            </a>

            <a
                href="{{ route('about') }}"
                class="transition hover:text-[#315C46]"
            >
                Tentang Kami
            </a>

            <a
                href="{{ url('/cara-kerja') }}"
                class="transition hover:text-[#315C46]"
            >
                Cara Kerja
            </a>

            {{-- Hanya terlihat oleh admin --}}
            @can('admin')
                <a href="{{ route('antrean.index') }}" class="font-bold text-[#315C46]">
                    Antrean Admin
                </a>
            @endcan

        </div>

        {{-- BAGIAN AKUN --}}
        <div class="flex items-center">

            @auth

                {{-- PENGGUNA SUDAH LOGIN --}}
                <details class="group relative">

                    <summary
                        class="flex cursor-pointer list-none items-center gap-3 rounded-full border border-gray-200 px-3 py-2 transition hover:bg-gray-50"
                    >

                        {{-- AVATAR INISIAL --}}
                        <div class="flex h-9 w-9 items-center justify-center rounded-full bg-[#E8F2EA] font-bold text-[#315C46]">
                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                        </div>

                        {{-- NAMA PENGGUNA --}}
                        <span class="max-w-[130px] truncate text-sm font-semibold text-[#252A26]">
                            {{ auth()->user()->name }}
                        </span>

                        {{-- ICON DROPDOWN --}}
                        <svg
                            class="h-4 w-4 text-gray-500 transition group-open:rotate-180"
                            xmlns="http://www.w3.org/2000/svg"
                            fill="none"
                            viewBox="0 0 24 24"
                            stroke="currentColor"
                            stroke-width="2"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                d="m6 9 6 6 6-6"
                            />
                        </svg>

                    </summary>

                    {{-- DROPDOWN AKUN --}}
                    <div class="absolute right-0 z-50 mt-3 w-64 overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-lg">

                        {{-- INFORMASI PENGGUNA --}}
                        <div class="border-b border-gray-100 px-5 py-4">

                            <div class="flex items-center gap-3">

                                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-[#E8F2EA] font-bold text-[#315C46]">
                                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                                </div>

                                <div class="min-w-0">

                                    <p class="truncate font-bold text-[#252A26]">
                                        {{ auth()->user()->name }}
                                    </p>

                                    <p class="mt-1 truncate text-xs text-gray-500">
                                        {{ auth()->user()->email }}
                                    </p>

                                </div>

                            </div>

                        </div>

                        {{-- MENU AKUN --}}
                        <div class="p-2">

                            @can('admin')
                                <a href="{{ route('antrean.index') }}" class="flex w-full items-center gap-3 rounded-xl px-4 py-3 text-sm font-semibold text-[#315C46] transition hover:bg-[#E8F2EA]">
                                    Antrean Admin
                                </a>
                            @endcan

                            {{-- PROFIL SAYA --}}
                            <a
                                href="{{ route('profile.edit') }}"
                                class="flex w-full items-center gap-3 rounded-xl px-4 py-3 text-sm font-semibold text-[#315C46] transition hover:bg-[#E8F2EA]"
                            >

                                <svg
                                    class="h-5 w-5"
                                    xmlns="http://www.w3.org/2000/svg"
                                    fill="none"
                                    viewBox="0 0 24 24"
                                    stroke="currentColor"
                                    stroke-width="2"
                                >
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.5 20.1a8.25 8.25 0 0 1 15 0"
                                    />
                                </svg>

                                Profil Saya

                            </a>

                            {{-- PEMBATAS --}}
                            <div class="my-1 border-t border-gray-100"></div>

                            {{-- LOGOUT --}}
                            <form
                                action="{{ route('logout') }}"
                                method="POST"
                            >
                                @csrf

                                <button
                                    type="submit"
                                    class="flex w-full items-center gap-3 rounded-xl px-4 py-3 text-left text-sm font-semibold text-red-600 transition hover:bg-red-50"
                                >

                                    <svg
                                        class="h-5 w-5"
                                        xmlns="http://www.w3.org/2000/svg"
                                        fill="none"
                                        viewBox="0 0 24 24"
                                        stroke="currentColor"
                                        stroke-width="2"
                                    >
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6A2.25 2.25 0 0 0 5.25 5.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15"
                                        />

                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            d="M18 15l3-3m0 0-3-3m3 3H9"
                                        />
                                    </svg>

                                    Keluar dari Akun

                                </button>

                            </form>

                        </div>

                    </div>

                </details>

            @else

                {{-- PENGGUNA BELUM LOGIN --}}
                <a
                    href="{{ route('login') }}"
                    class="rounded-full border border-gray-300 px-6 py-2 text-sm font-semibold text-[#252A26] transition hover:border-[#315C46] hover:bg-[#315C46] hover:text-white"
                >
                    Masuk
                </a>

            @endauth

        </div>

    </div>
</nav>
