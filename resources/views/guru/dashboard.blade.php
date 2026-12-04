<x-app-layout>
    {{-- ============================================ --}}
    {{-- HEADER HALAMAN --}}
    {{-- ============================================ --}}
    <x-slot name="header">
        <div
            class="mx-auto flex w-full max-w-none flex-col justify-between gap-4 px-5 sm:px-7 md:flex-row md:items-start lg:px-9 xl:px-10">

            {{-- BREADCRUMB + JUDUL --}}
            <div class="min-w-0">
                <div class="mb-2 flex flex-wrap items-center gap-2 text-[11px] font-medium sm:text-xs">
                    <span class="text-gray-600">Dashboard</span>

                    <svg class="h-3 w-3 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m9 18 6-6-6-6" />
                    </svg>

                    <span class="font-semibold text-[#2F6B42]">Guru</span>
                </div>

                <h2 class="font-serif text-3xl font-bold leading-tight tracking-tight text-[#0F4D36] sm:text-4xl">
                    Dashboard Guru
                </h2>

                <p class="mt-2 text-xs text-gray-500 sm:text-sm">
                    Pantau pesanan, produksi, kualitas hasil produksi, dan aktivitas siswa Teaching Factory.
                </p>
            </div>

            {{-- AKSI KANAN --}}
            <div class="flex shrink-0 flex-wrap items-center gap-3">

                <span
                    class="inline-flex items-center gap-2 rounded-full bg-[#CFF1D8] px-3 py-1.5 text-[11px] font-semibold text-[#0F4D36]">
                    <span class="h-1.5 w-1.5 rounded-full bg-[#1F8A4C]"></span>
                    Sinkronisasi Realtime
                </span>

                <form method="GET" action="{{ route('guru.dashboard') }}"
                    class="flex flex-wrap items-center gap-2 rounded-lg border border-gray-200 bg-white p-2 shadow-sm">
                    <label class="sr-only" for="guru-date-from">Dari tanggal</label>
                    <input id="guru-date-from" type="date" name="date_from" value="{{ $dateFrom ?? '' }}"
                        class="rounded-md border-gray-200 px-2 py-1.5 text-xs">
                    <span class="text-xs text-gray-400">s.d.</span>
                    <label class="sr-only" for="guru-date-to">Sampai tanggal</label>
                    <input id="guru-date-to" type="date" name="date_to" value="{{ $dateTo ?? '' }}"
                        class="rounded-md border-gray-200 px-2 py-1.5 text-xs">
                    <button type="submit"
                        class="rounded-md bg-[#0F4D36] px-3 py-2 text-xs font-semibold text-white hover:bg-[#2F6B42]">
                        Terapkan
                    </button>
                    <a href="{{ route('guru.dashboard') }}"
                        class="rounded-md px-2 py-2 text-xs font-semibold text-gray-500 hover:text-gray-800">Reset</a>
                </form>
            </div>
        </div>
    </x-slot>

    @php
        // ------------------------------------------------------------
        // IKON
        // ------------------------------------------------------------
        $icons = [
            'clipboard' => 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 012-2h2a2 2 0 012 2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 12h6m-6 4h6',
            'factory' => 'M3 21V9l6 3V9l6 3V5h6v16H3z',
            'qc' => 'M9 12l2 2 4-4M5 4h14a2 2 0 012 2v12a2 2 0 01-2 2H5a2 2 0 01-2-2V6a2 2 0 012-2z',
            'users' => 'M17 20h5v-2a4 4 0 00-5-3.87M9 20H2v-2a4 4 0 017.75-1.38M15 7a3 3 0 11-6 0 3 3 0 016 0zm5 2a3 3 0 11-6 0 3 3 0 016 0z',
            'arrow' => 'M5 12h14m-6-6 6 6-6 6',
            'clock' => 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z',
            'tasks' => 'M9 6h11M9 12h11M9 18h11M4 6l1 1 2-2M4 12l1 1 2-2M4 18l1 1 2-2',
            'circle-check' => 'M9 12l2 2 4-4m6 0a9 9 0 11-18 0 9 9 0 0118 0z',
            'history' => 'M3 12a9 9 0 109-9 9 9 0 00-6.7 3L3 8m0-5v5h5m4-1v5l3 2',
        ];

        // ------------------------------------------------------------
        // DATA berasal dari DashboardController:
        // $stats, $orders, $qcItems, $productions, $activities,
        // $logShown, $logTotal, $projectStats, $weekly, $weeklyGrowth
        // ------------------------------------------------------------

        // ------------------------------------------------------------
        // TURUNAN
        // ------------------------------------------------------------
        $projectTotal = max(collect($projectStats)->sum('value'), 1);
        $weeklyMax = max(collect($weekly)->max('value'), 1);

        $toneNode = [
            'done' => ['ring' => 'border-[#0F4D36]', 'dot' => 'bg-[#0F4D36]', 'ref' => 'text-[#2F6B42]'],
            'send' => ['ring' => 'border-[#2F6B42]', 'dot' => 'bg-[#2F6B42]', 'ref' => 'text-[#2F6B42]'],
            'assign' => ['ring' => 'border-gray-500', 'dot' => 'bg-gray-500', 'ref' => 'text-[#2F6B42]'],
            'issue' => ['ring' => 'border-red-600', 'dot' => 'bg-red-600', 'ref' => 'text-red-600'],
        ];
    @endphp

    {{-- ============================================ --}}
    {{-- MAIN CONTENT --}}
    {{-- ============================================ --}}
    <div class="w-full py-6 sm:py-8">
        <div class="mx-auto flex w-full max-w-none flex-col gap-6 px-5 sm:px-7 lg:px-9 xl:px-10">

            {{-- ============================================ --}}
            {{-- KARTU RINGKASAN --}}
            {{-- ============================================ --}}
            <div class="flex flex-wrap gap-5">
                @foreach ($stats as $stat)
                    @php $isRed = $stat[4] === 'red'; @endphp

                    <section
                        class="flex w-full flex-col justify-between gap-6 rounded-xl border border-gray-300/70 bg-white px-5 py-6 shadow-sm sm:w-[calc(50%-0.625rem)] lg:w-0 lg:flex-1">

                        <div class="flex items-start justify-between gap-3">
                            <h3 class="min-w-0 text-xs font-semibold leading-5 text-gray-700">
                                {{ $stat[0] }}
                            </h3>

                            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full
                                            {{ $isRed ? 'bg-red-100 text-red-600' : 'bg-[#CFF1D8] text-[#0F4D36]' }}">
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                        d="{{ $icons[$stat[3]] }}" />
                                </svg>
                            </span>
                        </div>

                        <div>
                            <p class="font-serif text-[34px] font-bold leading-none text-[#0F4D36]">
                                {{ $stat[1] }}
                            </p>

                            <p class="mt-3 text-xs leading-5 text-gray-600">
                                {{ $stat[2] }}
                            </p>
                        </div>
                    </section>
                @endforeach
            </div>

            {{-- ============================================ --}}
            {{-- BARIS 1: PESANAN + QC PENDING --}}
            {{-- (items-start: tinggi kartu boleh berbeda) --}}
            {{-- ============================================ --}}
            <div class="flex w-full flex-col items-start gap-6 lg:flex-row">

                {{-- PESANAN PERLU VERIFIKASI --}}
                <section
                    class="w-full min-w-0 flex-1 overflow-hidden rounded-xl border border-gray-300/70 bg-white shadow-sm">

                    <div class="flex flex-wrap items-center justify-between gap-3 px-5 py-6">
                        <div class="flex items-center gap-3">
                            <h3 class="font-serif text-base font-bold text-[#0F4D36]">
                                Pesanan Perlu Verifikasi
                            </h3>

                            <span
                                class="rounded-full bg-[#CFF1D8] px-2.5 py-0.5 text-[10px] font-semibold text-[#0F4D36]">
                                {{ $stats[0][1] }} Baru
                            </span>
                        </div>

                        <a href="{{ route('guru.orders.index') }}"
                            class="inline-flex items-center gap-1.5 text-xs font-bold text-[#0F4D36] transition hover:text-[#2F6B42]">
                            Lihat Semua Pesanan
                            <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="{{ $icons['arrow'] }}" />
                            </svg>
                        </a>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full min-w-[640px] text-left">
                            <thead>
                                <tr
                                    class="border-y border-gray-300/70 bg-[#EAF0FB] text-[10px] font-bold uppercase text-gray-600">
                                    <th class="px-5 py-4">No</th>
                                    <th class="whitespace-nowrap px-3 py-4">ID Pesanan</th>
                                    <th class="px-3 py-4">Pelanggan</th>
                                    <th class="px-3 py-4">Produk</th>
                                    <th class="px-3 py-4">Jumlah</th>
                                    <th class="px-3 py-4">Tanggal</th>
                                    <th class="px-5 py-4">Status</th>
                                </tr>
                            </thead>

                            <tbody class="divide-y divide-gray-300/70">
                                @forelse ($orders as $order)
                                    <tr class="text-xs text-gray-700">
                                        <td class="px-5 py-5">{{ $order['no'] }}</td>
                                        <td class="whitespace-nowrap px-3 py-5 font-bold text-[#0F4D36]">
                                            {{ $order['code'] }}</td>
                                        <td class="px-3 py-5 font-bold text-gray-900">{{ $order['customer'] }}</td>
                                        <td class="px-3 py-5">{{ $order['product'] }}</td>
                                        <td class="whitespace-nowrap px-3 py-5">{{ $order['qty'] }}</td>
                                        <td class="whitespace-nowrap px-3 py-5">{{ $order['date'] }}</td>
                                        <td class="px-5 py-5">
                                            <span
                                                class="rounded-full bg-red-50 px-2.5 py-1 text-[10px] font-semibold text-red-600">
                                                {{ $order['status'] }}
                                            </span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="px-5 py-8 text-center text-xs text-gray-500">
                                            Tidak ada pesanan yang perlu diverifikasi.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </section>

                {{-- QC PENDING --}}
                <section
                    class="w-full overflow-hidden rounded-xl border border-gray-300/70 bg-white shadow-sm lg:w-[360px] lg:shrink-0">

                    <div class="px-5 pb-0 pt-6">
                        <div class="flex items-center justify-between gap-3">
                            <div class="flex items-center gap-3">
                                <h3 class="font-serif text-base font-bold text-[#0F4D36]">QC Pending</h3>

                                <span
                                    class="rounded-full bg-red-50 px-2.5 py-0.5 text-[10px] font-semibold text-red-600">
                                    {{ $stats[2][1] }} Pending
                                </span>
                            </div>

                            <svg class="h-5 w-5 shrink-0 text-gray-500" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                    d="{{ $icons['circle-check'] }}" />
                            </svg>
                        </div>

                        <p class="mt-4 text-xs leading-5 text-gray-600">
                            Pemeriksaan kualitas hasil produksi sebelum serah terima.
                        </p>
                    </div>

                    <div class="flex flex-col gap-4 px-5 py-6">

                        @forelse ($qcItems as $item)
                            <div class="rounded-xl border border-gray-300/70 bg-white px-4 py-4">

                                <div class="flex items-start justify-between gap-3">
                                    <span class="text-xs font-bold text-[#0F4D36]">{{ $item['code'] }}</span>

                                    <span
                                        class="rounded-full bg-red-50 px-2.5 py-0.5 text-[10px] font-semibold text-red-600">
                                        Pending
                                    </span>
                                </div>

                                <h4 class="mt-2 font-serif text-sm font-bold text-gray-900">
                                    {{ $item['title'] }}
                                </h4>

                                <p class="mt-1.5 flex items-center gap-2 text-xs text-gray-600">
                                    <svg class="h-3.5 w-3.5 shrink-0 text-[#2F6B42]" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                            d="{{ $icons['users'] }}" />
                                    </svg>
                                    {{ $item['team'] }}
                                </p>

                                <div class="mt-4 border-t border-gray-300/70 pt-3">
                                    <p class="flex items-center gap-2 text-xs text-gray-700">
                                        <svg class="h-3.5 w-3.5 shrink-0" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                                d="{{ $icons['clock'] }}" />
                                        </svg>
                                        {{ $item['time'] }}
                                    </p>
                                </div>

                                <a href="{{ route('guru.quality-controls.index') }}"
                                    class="mt-3 inline-flex w-full items-center justify-center gap-2 rounded-lg bg-[#0F4D36] px-4 py-2.5 text-xs font-bold text-white transition hover:bg-[#0B3D2A]">
                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                            d="{{ $icons['tasks'] }}" />
                                    </svg>
                                    Periksa QC
                                </a>
                            </div>
                        @empty
                            <p
                                class="rounded-xl border border-dashed border-gray-300 px-4 py-6 text-center text-xs text-gray-500">
                                Tidak ada QC yang menunggu pemeriksaan.
                            </p>
                        @endforelse

                        <a href="{{ route('guru.quality-controls.index') }}"
                            class="inline-flex w-full items-center justify-center rounded-lg bg-[#E3ECFB] px-4 py-3 text-xs font-bold text-gray-800 transition hover:bg-[#D6E3F9]">
                            Lihat Riwayat Pemeriksaan QC
                        </a>
                    </div>
                </section>
            </div>

            {{-- ============================================ --}}
            {{-- BARIS 2: PRODUKSI BERJALAN + AKTIVITAS SISWA --}}
            {{-- (items-stretch: tinggi dua kartu sama) --}}
            {{-- ============================================ --}}
            <div class="flex w-full flex-col items-stretch gap-6 lg:flex-row">

                {{-- PRODUKSI BERJALAN --}}
                <section
                    class="w-full min-w-0 flex-1 overflow-hidden rounded-xl border border-gray-300/70 bg-white shadow-sm">

                    <div class="flex flex-wrap items-center justify-between gap-3 px-5 py-6">
                        <div class="flex items-center gap-3">
                            <h3 class="font-serif text-base font-bold text-[#0F4D36]">Produksi Berjalan</h3>

                            <span
                                class="rounded-full bg-[#CFF1D8] px-2.5 py-0.5 text-[10px] font-semibold text-[#0F4D36]">
                                {{ $stats[1][1] }} Aktif
                            </span>
                        </div>

                        <a href="{{ route('guru.productions.index') }}"
                            class="inline-flex items-center gap-1.5 text-xs font-bold text-[#0F4D36] transition hover:text-[#2F6B42]">
                            Lihat Semua Produksi
                            <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="{{ $icons['arrow'] }}" />
                            </svg>
                        </a>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full min-w-[560px] text-left">
                            <thead>
                                <tr
                                    class="border-y border-gray-300/70 bg-[#EAF0FB] text-[10px] font-bold uppercase text-gray-600">
                                    <th class="px-5 py-4">No</th>
                                    <th class="whitespace-nowrap px-3 py-4">ID Produksi</th>
                                    <th class="px-3 py-4">Produk</th>
                                    <th class="px-3 py-4">Tim</th>
                                    <th class="px-5 py-4">Progres</th>
                                </tr>
                            </thead>

                            <tbody class="divide-y divide-gray-300/70">
                                @forelse ($productions as $row)
                                    <tr class="text-xs text-gray-700">
                                        <td class="px-5 py-5">{{ $row['no'] }}</td>

                                        <td class="whitespace-nowrap px-3 py-5 font-bold text-[#0F4D36]">{{ $row['code'] }}
                                        </td>

                                        <td class="px-3 py-5">
                                            <p class="font-bold leading-4 text-gray-900">{{ $row['name'] }}</p>
                                            <p class="mt-0.5 text-[11px] text-gray-600">{{ $row['client'] }}</p>
                                        </td>

                                        <td class="px-3 py-5">{{ $row['team'] }}</td>

                                        <td class="px-5 py-5">
                                            <div class="flex items-center gap-3">
                                                <div class="h-2 w-24 shrink-0 overflow-hidden rounded-full bg-[#E3ECFB]">
                                                    <div class="h-full rounded-full bg-[#0F4D36]"
                                                        style="width: {{ $row['progress'] }}%"></div>
                                                </div>

                                                <span class="w-9 text-right text-xs font-bold text-[#0F4D36]">
                                                    {{ $row['progress'] }}%
                                                </span>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="px-5 py-8 text-center text-xs text-gray-500">
                                            Belum ada produksi yang berjalan.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </section>

                {{-- AKTIVITAS SISWA --}}
                <section
                    class="flex w-full flex-col overflow-hidden rounded-xl border border-gray-300/70 bg-white shadow-sm lg:w-[360px] lg:shrink-0">

                    <div class="flex items-center justify-between gap-3 px-5 py-6">
                        <div class="flex items-center gap-3">
                            <h3 class="font-serif text-base font-bold text-[#0F4D36]">Aktivitas Siswa</h3>

                            <span
                                class="inline-flex items-center gap-1.5 rounded-full bg-[#CFF1D8] px-2.5 py-0.5 text-[10px] font-semibold text-[#0F4D36]">
                                <span class="h-1.5 w-1.5 rounded-full bg-[#1F8A4C]"></span>
                                Realtime
                            </span>
                        </div>

                        <svg class="h-5 w-5 shrink-0 text-gray-500" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                d="{{ $icons['history'] }}" />
                        </svg>
                    </div>

                    {{-- Timeline --}}
                    <div class="relative flex flex-col gap-5 px-5 pb-6">

                        <span class="absolute bottom-8 left-[27px] top-2 w-px bg-gray-300"></span>

                        @forelse ($activities as $activity)
                            @php $tone = $toneNode[$activity['tone']]; @endphp

                            <div class="relative flex items-start gap-3">

                                <span
                                    class="relative z-10 mt-0.5 flex h-4 w-4 shrink-0 items-center justify-center rounded-full border-2 bg-white {{ $tone['ring'] }}">
                                    <span class="h-1.5 w-1.5 rounded-full {{ $tone['dot'] }}"></span>
                                </span>

                                <div class="min-w-0 flex-1">
                                    <div class="flex items-start justify-between gap-3">
                                        <p class="min-w-0 font-serif text-xs leading-5 text-gray-800">
                                            <span class="font-bold text-gray-900">{{ $activity['name'] }}</span>
                                            {{ $activity['text'] }}
                                        </p>

                                        <span class="shrink-0 text-[11px] text-gray-500">
                                            {{ $activity['time'] }}
                                        </span>
                                    </div>

                                    <p class="mt-1 text-xs font-medium leading-5 {{ $tone['ref'] }}">
                                        {{ $activity['ref'] }}
                                    </p>
                                </div>
                            </div>
                        @empty
                            <p class="text-xs text-gray-500">Belum ada aktivitas siswa hari ini.</p>
                        @endforelse
                    </div>

                    {{-- Footer (mt-auto: menempel di bawah kartu) --}}
                    <div
                        class="mx-5 mt-auto flex flex-wrap items-center justify-between gap-2 border-t border-gray-300/70 py-5">
                        <p class="text-[11px] text-gray-600">
                            Menampilkan {{ $logShown }} dari {{ $logTotal }} log hari ini
                        </p>

                        <a href="{{ route('guru.dashboard', array_filter(['show_all' => 1, 'date_from' => $dateFrom, 'date_to' => $dateTo])) }}"
                            class="text-[11px] font-bold text-[#0F4D36] transition hover:text-[#2F6B42]">
                            {{ $showAll ? 'Tampilkan Ringkas' : 'Semua Log Aktivitas' }}
                        </a>
                    </div>
                </section>
            </div>

            {{-- ============================================ --}}
            {{-- STATISTIK PRODUKSI --}}
            {{-- ============================================ --}}
            <section class="w-full overflow-hidden rounded-xl border border-gray-300/70 bg-white shadow-sm">

                {{-- Header --}}
                <div class="flex flex-wrap items-start justify-between gap-3 border-b border-gray-300/70 px-5 py-6">
                    <div class="min-w-0">
                        <h3 class="font-serif text-base font-bold text-[#0F4D36]">Statistik Produksi</h3>

                        <p class="mt-1.5 text-xs text-gray-600">
                            Distribusi status seluruh proyek dan pesanan kerja Teaching Factory bulan ini
                        </p>
                    </div>

                    <p class="shrink-0 text-xs text-gray-700">
                        Total: <span class="font-semibold">{{ $projectTotal }} Proyek</span>
                    </p>
                </div>

                <div class="flex flex-col gap-6 px-5 py-6">

                    {{-- Kartu status --}}
                    <div class="flex flex-wrap gap-4">
                        @foreach ($projectStats as $item)
                            <div
                                class="flex w-full flex-col gap-2 rounded-xl border border-gray-300/70 bg-[#F8FAFD] px-4 py-4 sm:w-[calc(50%-0.5rem)] lg:w-0 lg:flex-1">

                                <p class="flex items-center gap-2 text-xs font-semibold text-gray-800">
                                    <span class="h-2.5 w-2.5 shrink-0 rounded-full"
                                        style="background: {{ $item['color'] }}"></span>
                                    {{ $item['label'] }}
                                </p>

                                <p class="text-xs text-gray-700">
                                    <span class="font-serif text-2xl font-bold text-[#0F4D36]">
                                        {{ $item['value'] }}
                                    </span>
                                    Proyek ({{ round(($item['value'] / $projectTotal) * 100) }}%)
                                </p>
                            </div>
                        @endforeach
                    </div>

                    {{-- Rasio status --}}
                    <div>
                        <div class="flex items-center justify-between gap-3 text-[11px] text-gray-600">
                            <span>Rasio Status Produksi</span>
                            <span>100% Total Alokasi</span>
                        </div>

                        <div class="mt-2 flex h-4 w-full overflow-hidden rounded-full bg-gray-100">
                            @foreach ($projectStats as $item)
                                <div class="h-full"
                                    style="width: {{ ($item['value'] / $projectTotal) * 100 }}%; background: {{ $item['color'] }}">
                                </div>
                            @endforeach
                        </div>

                        <div class="mt-3 flex flex-wrap items-center gap-x-5 gap-y-2">
                            @foreach ($projectStats as $item)
                                <span class="inline-flex items-center gap-2 text-[11px] text-gray-700">
                                    <span class="h-2.5 w-2.5 shrink-0 rounded-full"
                                        style="background: {{ $item['color'] }}"></span>
                                    {{ $item['label'] }} ({{ round(($item['value'] / $projectTotal) * 100) }}%)
                                </span>
                            @endforeach
                        </div>
                    </div>

                    {{-- Penyelesaian 4 minggu --}}
                    <div class="border-t border-gray-300/70 pt-6">

                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <h4 class="text-xs font-semibold text-gray-800">
                                Tingkat Penyelesaian 4 Minggu Terakhir
                            </h4>

                            <span class="text-[11px] font-medium text-[#2F6B42]">
                                {{ $weeklyGrowth >= 0 ? '+' : '' }}{{ $weeklyGrowth }}% dibanding bulan lalu
                            </span>
                        </div>

                        <div
                            class="mt-4 flex items-end justify-around gap-4 rounded-xl border border-gray-300/70 bg-[#F8FAFD] px-5 py-4">

                            @foreach ($weekly as $week)
                                @php
                                    $isLast = $loop->last;
                                    // 8 proyek ≈ 70px, 13 proyek ≈ 84px
                                    $barHeight = round(48 + ($week['value'] / $weeklyMax) * 36);
                                @endphp

                                <div class="flex flex-1 flex-col items-center gap-1.5">
                                    <span
                                        class="text-[11px] {{ $isLast ? 'font-bold text-gray-900' : 'font-semibold text-gray-800' }}">
                                        {{ $week['value'] }} Proyek
                                    </span>

                                    <div class="w-14 rounded-t-sm {{ $isLast ? 'bg-[#0F4D36]' : 'bg-[#2F6B42]' }}"
                                        style="height: {{ $barHeight }}px"></div>

                                    <span class="text-[11px] {{ $isLast ? 'font-bold text-gray-900' : 'text-gray-600' }}">
                                        {{ $week['label'] }}
                                    </span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </section>

        </div>
    </div>
</x-app-layout>