<x-guest-layout>
    <div class="flex min-h-screen w-full flex-col bg-[#F6F8F7] lg:flex-row">

        {{-- ============================================ --}}
        {{-- PANEL KIRI: BRANDING --}}
        {{-- ============================================ --}}
        <aside
            class="relative hidden w-full flex-col justify-between overflow-hidden bg-[#14583F] p-12 lg:flex lg:w-[46%] xl:p-16">

            {{-- Dekorasi halus --}}
            <div class="pointer-events-none absolute -right-24 -top-24 h-72 w-72 rounded-full bg-white/5"></div>
            <div class="pointer-events-none absolute -bottom-32 -left-24 h-80 w-80 rounded-full bg-white/5"></div>

            {{-- Logo --}}
            <a href="{{ url('/') }}" class="relative z-10 flex w-fit items-center gap-3">
                <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-white text-[#14583F]">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                            d="M12 6.5L3 11l9 4.5 9-4.5-9-4.5zM7 13v4.5c3.3 2.2 6.7 2.2 10 0V13" />
                    </svg>
                </span>

                <span class="leading-none">
                    <span class="block text-xl font-extrabold tracking-tight text-white">
                        TEFA<span class="text-emerald-300">.</span>
                    </span>
                    <span class="mt-1 block text-[9px] font-semibold uppercase tracking-[0.18em] text-emerald-100/80">
                        Management System
                    </span>
                </span>
            </a>

            {{-- Konten utama --}}
            <div class="relative z-10 max-w-md">
                <span
                    class="inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/10 px-3.5 py-1.5 text-[11px] font-semibold text-emerald-50">
                    <span class="h-1.5 w-1.5 rounded-full bg-emerald-300"></span>
                    Teaching Factory Management System
                </span>

                <h2 class="mt-6 text-3xl font-extrabold leading-tight tracking-tight text-white xl:text-4xl">
                    Bergabung dan
                    <span class="text-emerald-300">mulai berkarya.</span>
                </h2>

                <p class="mt-4 text-sm leading-7 text-emerald-50/80">
                    Buat akun untuk mengakses produk, pesanan, produksi, penugasan, dan evaluasi dalam satu platform.
                </p>

                <ul class="mt-8 flex flex-col gap-4">
                    @foreach (['Pendaftaran cepat dan mudah', 'Akses sesuai peran pengguna', 'Data tersimpan aman dan terintegrasi'] as $item)
                        <li class="flex items-center gap-3">
                            <span
                                class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-white/15 text-emerald-200">
                                <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.4"
                                        d="m5 13 4 4L19 7" />
                                </svg>
                            </span>

                            <span class="text-sm text-emerald-50">{{ $item }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>

            {{-- Footer --}}
            <p class="relative z-10 border-t border-white/10 pt-6 text-[11px] text-emerald-100/60">
                © {{ date('Y') }} TEFA Management System. All rights reserved.
            </p>
        </aside>

        {{-- ============================================ --}}
        {{-- PANEL KANAN: FORM REGISTER --}}
        {{-- ============================================ --}}
        <main class="flex w-full flex-1 flex-col px-5 py-8 sm:px-8 lg:px-12">

            {{-- Bar atas --}}
            <div class="flex items-center justify-between gap-3">

                {{-- Logo (mobile) --}}
                <a href="{{ url('/') }}" class="flex items-center gap-3 lg:invisible">
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#14583F] text-white">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                d="M12 6.5L3 11l9 4.5 9-4.5-9-4.5zM7 13v4.5c3.3 2.2 6.7 2.2 10 0V13" />
                        </svg>
                    </span>

                    <span class="text-lg font-extrabold tracking-tight text-gray-900">
                        TEFA<span class="text-emerald-600">.</span>
                    </span>
                </a>

                <a href="{{ url('/') }}"
                    class="inline-flex items-center gap-1.5 text-xs font-semibold text-gray-500 transition hover:text-[#14583F]">
                    <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 17l-5-5m0 0l5-5m-5 5h12" />
                    </svg>
                    Kembali ke beranda
                </a>
            </div>

            {{-- Form --}}
            <div class="flex flex-1 items-center justify-center py-10">
                <div class="w-full max-w-md rounded-2xl border border-gray-100 bg-white p-6 shadow-xl shadow-emerald-900/5 sm:p-8">

                    {{-- Heading --}}
                    <div>
                        <p class="text-[11px] font-bold uppercase tracking-[0.18em] text-emerald-600">
                            Daftar Akun
                        </p>

                        <h1 class="mt-3 text-2xl font-extrabold tracking-tight text-gray-900">
                            Buat Akun Baru
                        </h1>

                        <p class="mt-2 text-xs leading-6 text-gray-500">
                            Lengkapi data berikut untuk mulai menggunakan sistem TEFA.
                        </p>
                    </div>

                    <form method="POST" action="{{ route('register') }}" class="mt-6 flex flex-col gap-5">
                        @csrf

                        {{-- Nama --}}
                        <div>
                            <label for="name" class="mb-2 block text-xs font-semibold text-gray-700">
                                Nama Lengkap
                            </label>

                            <div class="relative">
                                <span
                                    class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4 text-gray-400">
                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                            d="M20 21a8 8 0 00-16 0m12-13a4 4 0 11-8 0 4 4 0 018 0z" />
                                    </svg>
                                </span>

                                <input id="name" type="text" name="name" value="{{ old('name') }}" required
                                    autofocus autocomplete="name" placeholder="Nama lengkap Anda"
                                    class="block w-full rounded-xl border border-gray-200 bg-white py-3 pl-11 pr-4 text-sm text-gray-800 outline-none transition placeholder:text-gray-400 focus:border-emerald-600 focus:ring-4 focus:ring-emerald-600/10">
                            </div>

                            <x-input-error :messages="$errors->get('name')" class="mt-2" />
                        </div>

                        {{-- Email --}}
                        <div>
                            <label for="email" class="mb-2 block text-xs font-semibold text-gray-700">
                                Email
                            </label>

                            <div class="relative">
                                <span
                                    class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4 text-gray-400">
                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                            d="M3 8l9 6 9-6M5 5h14a2 2 0 012 2v10a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2z" />
                                    </svg>
                                </span>

                                <input id="email" type="email" name="email" value="{{ old('email') }}" required
                                    autocomplete="username" placeholder="nama@email.com"
                                    class="block w-full rounded-xl border border-gray-200 bg-white py-3 pl-11 pr-4 text-sm text-gray-800 outline-none transition placeholder:text-gray-400 focus:border-emerald-600 focus:ring-4 focus:ring-emerald-600/10">
                            </div>

                            <x-input-error :messages="$errors->get('email')" class="mt-2" />
                        </div>

                        {{-- Password --}}
                        <div x-data="{ show: false }">
                            <label for="password" class="mb-2 block text-xs font-semibold text-gray-700">
                                Password
                            </label>

                            <div class="relative">
                                <span
                                    class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4 text-gray-400">
                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                            d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                                    </svg>
                                </span>

                                <input id="password" :type="show ? 'text' : 'password'" type="password"
                                    name="password" required autocomplete="new-password"
                                    placeholder="Buat password"
                                    class="block w-full rounded-xl border border-gray-200 bg-white py-3 pl-11 pr-12 text-sm text-gray-800 outline-none transition placeholder:text-gray-400 focus:border-emerald-600 focus:ring-4 focus:ring-emerald-600/10">

                                <button type="button" @click="show = !show"
                                    class="absolute inset-y-0 right-0 flex items-center px-4 text-gray-400 transition hover:text-gray-600"
                                    :aria-label="show ? 'Sembunyikan password' : 'Tampilkan password'">

                                    <svg x-show="!show" class="h-4 w-4" fill="none" viewBox="0 0 24 24"
                                        stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                            d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12z" />
                                        <circle cx="12" cy="12" r="3" stroke-width="1.8" />
                                    </svg>

                                    <svg x-show="show" x-cloak class="h-4 w-4" fill="none" viewBox="0 0 24 24"
                                        stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                            d="M3 3l18 18M10.6 10.6a3 3 0 004.2 4.2M9.9 5.1A9.8 9.8 0 0112 5c6.4 0 10 7 10 7a17 17 0 01-3.2 4.1M6.6 6.6A17 17 0 002 12s3.6 7 10 7a9.7 9.7 0 004.1-.9" />
                                    </svg>
                                </button>
                            </div>

                            <x-input-error :messages="$errors->get('password')" class="mt-2" />
                        </div>

                        {{-- Konfirmasi password --}}
                        <div x-data="{ show: false }">
                            <label for="password_confirmation" class="mb-2 block text-xs font-semibold text-gray-700">
                                Konfirmasi Password
                            </label>

                            <div class="relative">
                                <span
                                    class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4 text-gray-400">
                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                            d="M12 22s8-4 8-11V5l-8-3-8 3v6c0 7 8 11 8 11zm-3-11l2 2 4-4" />
                                    </svg>
                                </span>

                                <input id="password_confirmation" :type="show ? 'text' : 'password'"
                                    type="password" name="password_confirmation" required
                                    autocomplete="new-password" placeholder="Ulangi password"
                                    class="block w-full rounded-xl border border-gray-200 bg-white py-3 pl-11 pr-12 text-sm text-gray-800 outline-none transition placeholder:text-gray-400 focus:border-emerald-600 focus:ring-4 focus:ring-emerald-600/10">

                                <button type="button" @click="show = !show"
                                    class="absolute inset-y-0 right-0 flex items-center px-4 text-gray-400 transition hover:text-gray-600"
                                    :aria-label="show ? 'Sembunyikan password' : 'Tampilkan password'">

                                    <svg x-show="!show" class="h-4 w-4" fill="none" viewBox="0 0 24 24"
                                        stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                            d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12z" />
                                        <circle cx="12" cy="12" r="3" stroke-width="1.8" />
                                    </svg>

                                    <svg x-show="show" x-cloak class="h-4 w-4" fill="none" viewBox="0 0 24 24"
                                        stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                            d="M3 3l18 18M10.6 10.6a3 3 0 004.2 4.2M9.9 5.1A9.8 9.8 0 0112 5c6.4 0 10 7 10 7a17 17 0 01-3.2 4.1M6.6 6.6A17 17 0 002 12s3.6 7 10 7a9.7 9.7 0 004.1-.9" />
                                    </svg>
                                </button>
                            </div>

                            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
                        </div>

                        {{-- Submit --}}
                        <button type="submit"
                            class="flex w-full items-center justify-center gap-2 rounded-xl bg-[#14583F] px-5 py-3.5 text-sm font-semibold text-white shadow-sm transition hover:bg-[#104A34] hover:shadow-md focus:outline-none focus:ring-4 focus:ring-emerald-600/20 active:scale-[0.99]">
                            Buat Akun

                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                    d="M13 7l5 5m0 0l-5 5m5-5H6" />
                            </svg>
                        </button>
                    </form>

                    {{-- Sudah punya akun --}}
                    <p class="mt-6 text-center text-xs text-gray-500">
                        Sudah memiliki akun?

                        <a href="{{ route('login') }}"
                            class="font-bold text-emerald-700 transition hover:text-[#14583F]">
                            Masuk
                        </a>
                    </p>
                </div>
            </div>

            {{-- Info bawah --}}
            <div class="flex items-center justify-center gap-2 text-[11px] text-gray-400">
                <svg class="h-3.5 w-3.5 text-emerald-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                        d="M12 22s8-4 8-11V5l-8-3-8 3v6c0 7 8 11 8 11zm-3-11l2 2 4-4" />
                </svg>
                Akses aman ke sistem TEFA
            </div>
        </main>
    </div>
</x-guest-layout>
