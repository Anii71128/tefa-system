<x-app-layout>
    {{-- ============================================ --}}
    {{-- HEADER HALAMAN --}}
    {{-- ============================================ --}}
    <x-slot name="header">
        <div class="mx-auto flex w-full max-w-none flex-col gap-4 px-5 sm:px-7 lg:px-9 xl:px-10">
            <div class="min-w-0">
                <div class="mb-2 flex flex-wrap items-center gap-2 text-[11px] font-medium sm:text-xs">
                    <a href="{{ route('guru.dashboard') }}" class="text-gray-600 transition hover:text-[#0F4D36]">
                        Dashboard
                    </a>

                    <svg class="h-3 w-3 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m9 18 6-6-6-6" />
                    </svg>

                    <span class="font-semibold text-[#2F6B42]">Pesanan</span>
                </div>

                <div class="flex flex-wrap items-center gap-3">
                    <h2 class="font-serif text-3xl font-bold leading-tight tracking-tight text-[#0F4D36] sm:text-4xl">
                        Pesanan
                    </h2>

                    <span
                        class="rounded-full bg-[#CFF1D8] px-3 py-1 text-[11px] font-semibold text-[#0F4D36]">
                        Lifecycle TEFA
                    </span>
                </div>

                <p class="mt-2 text-xs text-gray-500 sm:text-sm">
                    Kelola dan verifikasi pesanan pelanggan, mulai dari pesanan masuk hingga selesai.
                </p>
            </div>
        </div>
    </x-slot>

    @php
        // ------------------------------------------------------------
        // IKON
        // ------------------------------------------------------------
        $icons = [
            'clipboard' => 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 012-2h2a2 2 0 012 2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 12h6m-6 4h6',
            'qc' => 'M9 12l2 2 4-4M5 4h14a2 2 0 012 2v12a2 2 0 01-2 2H5a2 2 0 01-2-2V6a2 2 0 012-2z',
            'factory' => 'M3 21V9l6 3V9l6 3V5h6v16H3z',
            'circle-check' => 'M9 12l2 2 4-4m6 0a9 9 0 11-18 0 9 9 0 0118 0z',
            'search' => 'm21 21-4.35-4.35M17 11a6 6 0 11-12 0 6 6 0 0112 0z',
            'refresh' => 'M4 4v5h5M20 20v-5h-5M5.6 15A8 8 0 0019 13m0-4a8 8 0 00-13.4-2',
            'calendar' => 'M8 7V3m8 4V3M4 11h16M5 5h14a1 1 0 011 1v13a1 1 0 01-1 1H5a1 1 0 01-1-1V6a1 1 0 011-1z',
            'alert' => 'M12 9v4m0 4h.01M10.3 4.3 2.7 17.5A2 2 0 004.4 20h15.2a2 2 0 001.7-2.5L13.7 4.3a2 2 0 00-3.4 0z',
            'info' => 'M12 8h.01M11 12h1v4h1m8-4a9 9 0 11-18 0 9 9 0 0118 0z',
            'x-circle' => 'M10 14l2-2m0 0 2-2m-2 2-2-2m2 2 2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z',
        ];

        // ------------------------------------------------------------
        // META STATUS (sesuai enum orders.status)
        // ------------------------------------------------------------
        $statusMeta = [
            'pending' => [
                'stage' => 'Verifikasi', 'stageClass' => 'bg-blue-100 text-blue-700',
                'label' => 'Menunggu Verifikasi', 'badge' => 'bg-red-50 text-red-600', 'dot' => 'bg-red-500',
            ],
            'approved' => [
                'stage' => 'Persetujuan', 'stageClass' => 'bg-indigo-100 text-indigo-700',
                'label' => 'Disetujui', 'badge' => 'bg-blue-50 text-blue-700', 'dot' => 'bg-blue-600',
            ],
            'processing' => [
                'stage' => 'Produksi', 'stageClass' => 'bg-[#CFF1D8] text-[#0F4D36]',
                'label' => 'Diproses', 'badge' => 'bg-purple-50 text-purple-700', 'dot' => 'bg-purple-600',
            ],
            'completed' => [
                'stage' => 'Selesai', 'stageClass' => 'bg-[#CFF1D8] text-[#0F4D36]',
                'label' => 'Selesai', 'badge' => 'bg-[#CFF1D8] text-[#0F4D36]', 'dot' => 'bg-[#1F8A4C]',
            ],
            'rejected' => [
                'stage' => 'Terminasi', 'stageClass' => 'bg-red-100 text-red-600',
                'label' => 'Ditolak', 'badge' => 'bg-red-100 text-red-700', 'dot' => 'bg-red-600',
            ],
        ];

        // ------------------------------------------------------------
        // TAB FILTER
        // ------------------------------------------------------------
        $tabs = [
            '' => 'Semua',
            'pending' => 'Verifikasi',
            'approved' => 'Disetujui',
            'processing' => 'Diproses',
            'completed' => 'Selesai',
            'rejected' => 'Ditolak',
        ];

        // ------------------------------------------------------------
        // TURUNAN ($statusCounts dikirim dari controller)
        // ------------------------------------------------------------
        $count = fn ($key) => (int) ($statusCounts[$key] ?? 0);

        $totalOrders = (int) $statusCounts->sum();
        $activeOrders = $count('pending') + $count('approved') + $count('processing');

        $currentStatus = (string) request('status', '');

        $stats = [
            ['Total Pesanan Aktif', $activeOrders, 'Pesanan', 'clipboard', 'green'],
            ['Menunggu Verifikasi', $count('pending'), 'Prioritas', 'qc', $count('pending') > 0 ? 'red' : 'green'],
            ['Dalam Proses Produksi', $count('processing'), 'Pesanan', 'factory', 'green'],
            ['Pesanan Selesai', $count('completed'), 'Selesai', 'circle-check', 'green'],
        ];
    @endphp

    {{-- ============================================ --}}
    {{-- MAIN CONTENT --}}
    {{-- ============================================ --}}
    <div class="w-full py-6 sm:py-8">
        <div class="mx-auto flex w-full max-w-none flex-col gap-6 px-5 sm:px-7 lg:px-9 xl:px-10">

            {{-- Success / error message --}}
            @if (session('success'))
                <div class="rounded-xl border border-green-200 bg-green-50 px-5 py-4 text-sm text-green-700">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="rounded-xl border border-red-200 bg-red-50 px-5 py-4 text-sm text-red-700">
                    {{ session('error') }}
                </div>
            @endif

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

                        <div class="flex flex-wrap items-end gap-x-3 gap-y-2">
                            <p class="font-serif text-[34px] font-bold leading-none text-[#0F4D36]">
                                {{ $stat[1] }}
                            </p>

                            <span
                                class="rounded-full px-2.5 py-0.5 text-[10px] font-semibold {{ $isRed ? 'bg-red-50 text-red-600' : 'bg-[#CFF1D8] text-[#0F4D36]' }}">
                                {{ $stat[2] }}
                            </span>
                        </div>
                    </section>
                @endforeach
            </div>

            {{-- ============================================ --}}
            {{-- FILTER: TAB + PENCARIAN --}}
            {{-- ============================================ --}}
            <section class="w-full rounded-xl border border-gray-300/70 bg-white px-5 py-6 shadow-sm">
                <div class="flex flex-col gap-5">

                    {{-- Tab status --}}
                    <div class="flex flex-wrap items-center gap-2.5">
                        @foreach ($tabs as $key => $label)
                            @php
                                $isActive = $currentStatus === (string) $key;
                                $isRejectedTab = $key === 'rejected';
                                $tabCount = $key === '' ? $totalOrders : $count($key);

                                $tabClass = match (true) {
                                    $isActive && $isRejectedTab => 'bg-red-600 text-white',
                                    $isActive => 'bg-[#0F4D36] text-white',
                                    $isRejectedTab => 'bg-red-100 text-red-600 hover:bg-red-200',
                                    default => 'bg-[#EAF0FB] text-gray-700 hover:bg-[#DCE6F8]',
                                };
                            @endphp

                            <a href="{{ route('guru.orders.index', array_filter(array_merge(request()->except(['status', 'page']), ['status' => $key]))) }}"
                                class="inline-flex items-center rounded-full px-4 py-2 text-xs font-semibold transition {{ $tabClass }}">
                                {{ $label }} ({{ $tabCount }})
                            </a>
                        @endforeach
                    </div>

                    {{-- Pencarian & filter --}}
                    <form method="GET" action="{{ route('guru.orders.index') }}"
                        class="flex flex-wrap items-center gap-3">

                        @if ($currentStatus !== '')
                            <input type="hidden" name="status" value="{{ $currentStatus }}">
                        @endif

                        {{-- Cari --}}
                        <label
                            class="flex min-w-[220px] flex-1 items-center gap-2 rounded-lg bg-[#EAF0FB] px-3.5 py-2.5">
                            <svg class="h-4 w-4 shrink-0 text-gray-500" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                    d="{{ $icons['search'] }}" />
                            </svg>

                            <input type="text" name="q" value="{{ request('q') }}"
                                placeholder="Cari no. pesanan, pelanggan, atau produk..."
                                class="w-full border-0 bg-transparent p-0 text-xs text-gray-800 placeholder-gray-500 focus:ring-0">
                        </label>

                        {{-- Pembayaran --}}
                        <select name="payment"
                            class="w-full rounded-lg border-0 bg-[#EAF0FB] px-3.5 py-2.5 text-xs text-gray-700 focus:ring-2 focus:ring-[#0F4D36] sm:w-auto sm:min-w-[170px]">
                            <option value="">Semua Pembayaran</option>
                            <option value="paid" @selected(request('payment') === 'paid')>Lunas</option>
                            <option value="unpaid" @selected(request('payment') === 'unpaid')>Belum Dibayar</option>
                        </select>

                        {{-- Bulan --}}
                        <label
                            class="flex w-full items-center gap-2 rounded-lg bg-[#EAF0FB] px-3.5 py-2.5 sm:w-auto">
                            <svg class="h-4 w-4 shrink-0 text-gray-500" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                    d="{{ $icons['calendar'] }}" />
                            </svg>

                            <input type="month" name="month" value="{{ request('month') }}"
                                class="border-0 bg-transparent p-0 text-xs text-gray-700 focus:ring-0">
                        </label>

                        {{-- Tombol --}}
                        <button type="submit"
                            class="inline-flex items-center justify-center rounded-lg bg-[#0F4D36] px-5 py-2.5 text-xs font-bold text-white transition hover:bg-[#0B3D2A]">
                            Terapkan
                        </button>

                        <a href="{{ route('guru.orders.index') }}" title="Reset filter"
                            class="inline-flex items-center justify-center rounded-lg bg-[#EAF0FB] px-3.5 py-2.5 text-gray-700 transition hover:bg-[#DCE6F8]">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                    d="{{ $icons['refresh'] }}" />
                            </svg>
                        </a>
                    </form>
                </div>
            </section>

            {{-- ============================================ --}}
            {{-- TABEL PESANAN --}}
            {{-- ============================================ --}}
            <section class="w-full overflow-hidden rounded-xl border border-gray-300/70 bg-white shadow-sm">

                <div class="overflow-x-auto">
                    <table class="w-full min-w-[960px] text-left">
                        <thead>
                            <tr
                                class="border-b border-gray-300/70 bg-[#EAF0FB] text-[10px] font-bold uppercase text-gray-600">
                                <th class="px-5 py-4">No</th>
                                <th class="whitespace-nowrap px-3 py-4">ID Pesanan</th>
                                <th class="px-3 py-4">Pelanggan</th>
                                <th class="px-3 py-4">Produk</th>
                                <th class="px-3 py-4">Jumlah</th>
                                <th class="px-3 py-4">Total</th>
                                <th class="px-3 py-4">Tahapan</th>
                                <th class="px-3 py-4">Status</th>
                                <th class="px-5 py-4 text-center">Aksi</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-300/70">
                            @forelse ($orders as $order)
                                @php
                                    $meta = $statusMeta[$order->status] ?? [
                                        'stage' => ucfirst($order->status),
                                        'stageClass' => 'bg-gray-100 text-gray-700',
                                        'label' => ucfirst($order->status),
                                        'badge' => 'bg-gray-100 text-gray-700',
                                        'dot' => 'bg-gray-500',
                                    ];

                                    $items = $order->orderItems;
                                    $firstProduct = $items->first()?->product?->name ?? '-';
                                    $extraItems = max($items->count() - 1, 0);
                                    $totalQty = $items->sum('quantity');
                                    $isRejected = $order->status === 'rejected';
                                @endphp

                                <tr class="text-xs text-gray-700 transition hover:bg-[#F8FAFD]">

                                    {{-- No --}}
                                    <td class="px-5 py-5">
                                        {{ str_pad($orders->firstItem() + $loop->index, 2, '0', STR_PAD_LEFT) }}
                                    </td>

                                    {{-- ID Pesanan --}}
                                    <td class="whitespace-nowrap px-3 py-5">
                                        <p
                                            class="font-bold text-[#0F4D36] {{ $isRejected ? 'text-gray-500 line-through' : '' }}">
                                            {{ $order->order_number }}
                                        </p>
                                        <p class="mt-0.5 text-[11px] text-gray-500">
                                            {{ $order->created_at->format('d M Y') }}
                                        </p>
                                    </td>

                                    {{-- Pelanggan --}}
                                    <td class="px-3 py-5">
                                        <p class="font-bold leading-4 text-gray-900">
                                            {{ $order->user->name ?? '-' }}
                                        </p>
                                        <p class="mt-0.5 text-[11px] text-gray-600">
                                            {{ $order->user->email ?? '-' }}
                                        </p>
                                    </td>

                                    {{-- Produk --}}
                                    <td class="px-3 py-5">
                                        <p class="font-bold leading-4 text-gray-900">{{ $firstProduct }}</p>
                                        @if ($extraItems > 0)
                                            <p class="mt-0.5 text-[11px] text-gray-600">
                                                +{{ $extraItems }} produk lainnya
                                            </p>
                                        @endif
                                    </td>

                                    {{-- Jumlah --}}
                                    <td class="whitespace-nowrap px-3 py-5">
                                        {{ $totalQty }} item
                                    </td>

                                    {{-- Total + pembayaran --}}
                                    <td class="whitespace-nowrap px-3 py-5">
                                        <p class="font-bold text-gray-900">
                                            Rp {{ number_format($order->total_amount, 0, ',', '.') }}
                                        </p>

                                        <span
                                            class="mt-1 inline-flex rounded-full px-2 py-0.5 text-[10px] font-semibold {{ $order->payment_status === 'paid' ? 'bg-[#CFF1D8] text-[#0F4D36]' : 'bg-gray-100 text-gray-600' }}">
                                            {{ $order->payment_status === 'paid' ? 'Lunas' : 'Belum Dibayar' }}
                                        </span>
                                    </td>

                                    {{-- Tahapan --}}
                                    <td class="px-3 py-5">
                                        <span
                                            class="inline-flex whitespace-nowrap rounded-md px-2.5 py-1 text-[10px] font-semibold {{ $meta['stageClass'] }}">
                                            {{ $meta['stage'] }}
                                        </span>
                                    </td>

                                    {{-- Status --}}
                                    <td class="px-3 py-5">
                                        <span
                                            class="inline-flex items-center gap-1.5 whitespace-nowrap rounded-full px-2.5 py-1 text-[10px] font-semibold {{ $meta['badge'] }}">
                                            <span class="h-1.5 w-1.5 rounded-full {{ $meta['dot'] }}"></span>
                                            {{ $meta['label'] }}
                                        </span>
                                    </td>

                                    {{-- Aksi --}}
                                    <td class="px-5 py-5 text-center">
                                        <a href="{{ route('guru.orders.show', $order) }}"
                                            class="inline-flex items-center rounded-lg border border-gray-300 bg-white px-3 py-2 text-[11px] font-bold text-gray-800 transition hover:bg-gray-50">
                                            Detail
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="9" class="px-5 py-12 text-center">
                                        <p class="text-sm text-gray-600">Belum ada pesanan.</p>
                                        <p class="mt-1 text-xs text-gray-500">
                                            Pesanan pelanggan akan muncul di halaman ini.
                                        </p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- Footer: info + pagination --}}
                <div
                    class="flex flex-wrap items-center justify-between gap-3 border-t border-gray-300/70 bg-[#F8FAFD] px-5 py-6">

                    <p class="text-xs text-gray-600">
                        @if ($orders->count())
                            Menampilkan {{ $orders->firstItem() }} - {{ $orders->lastItem() }}
                            dari {{ $orders->total() }} pesanan
                        @else
                            Menampilkan 0 pesanan
                        @endif
                    </p>

                    @if ($orders->hasPages())
                        @php
                            $current = $orders->currentPage();
                            $last = $orders->lastPage();

                            $pageNumbers = collect([1, $current - 1, $current, $current + 1, $last])
                                ->filter(fn ($p) => $p >= 1 && $p <= $last)
                                ->unique()
                                ->sort()
                                ->values();
                        @endphp

                        <nav class="flex flex-wrap items-center gap-1.5" aria-label="Pagination">

                            {{-- Sebelumnya --}}
                            @if ($orders->onFirstPage())
                                <span
                                    class="rounded-lg bg-[#EAF0FB] px-3.5 py-2 text-xs font-semibold text-gray-400">
                                    &lsaquo; Sebelumnya
                                </span>
                            @else
                                <a href="{{ $orders->previousPageUrl() }}"
                                    class="rounded-lg bg-[#EAF0FB] px-3.5 py-2 text-xs font-semibold text-gray-700 transition hover:bg-[#DCE6F8]">
                                    &lsaquo; Sebelumnya
                                </a>
                            @endif

                            {{-- Nomor halaman --}}
                            @foreach ($pageNumbers as $page)
                                @if (!$loop->first && $page - $pageNumbers[$loop->index - 1] > 1)
                                    <span class="px-1 text-xs text-gray-500">...</span>
                                @endif

                                @if ($page === $current)
                                    <span
                                        class="flex h-8 min-w-[2rem] items-center justify-center rounded-lg bg-[#0F4D36] px-2 text-xs font-bold text-white">
                                        {{ $page }}
                                    </span>
                                @else
                                    <a href="{{ $orders->url($page) }}"
                                        class="flex h-8 min-w-[2rem] items-center justify-center rounded-lg px-2 text-xs font-semibold text-gray-700 transition hover:bg-[#EAF0FB]">
                                        {{ $page }}
                                    </a>
                                @endif
                            @endforeach

                            {{-- Selanjutnya --}}
                            @if ($orders->hasMorePages())
                                <a href="{{ $orders->nextPageUrl() }}"
                                    class="rounded-lg bg-[#EAF0FB] px-3.5 py-2 text-xs font-semibold text-gray-700 transition hover:bg-[#DCE6F8]">
                                    Selanjutnya &rsaquo;
                                </a>
                            @else
                                <span
                                    class="rounded-lg bg-[#EAF0FB] px-3.5 py-2 text-xs font-semibold text-gray-400">
                                    Selanjutnya &rsaquo;
                                </span>
                            @endif
                        </nav>
                    @endif
                </div>
            </section>

            {{-- ============================================ --}}
            {{-- PANDUAN ALUR PESANAN --}}
            {{-- ============================================ --}}
            <section class="w-full rounded-xl border border-gray-300/70 bg-white px-5 py-6 shadow-sm">

                <div class="flex items-center gap-3">
                    <span
                        class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-[#CFF1D8] text-[#0F4D36]">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                d="{{ $icons['info'] }}" />
                        </svg>
                    </span>

                    <h3 class="font-serif text-base font-bold text-[#0F4D36]">
                        Panduan Alur Pesanan TEFA
                    </h3>
                </div>

                <div class="mt-5 flex flex-col gap-4 lg:flex-row">

                    {{-- Alur normal --}}
                    <div class="min-w-0 flex-1 rounded-xl border border-[#CFE0F5] bg-[#EAF0FB] px-5 py-6">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <p class="flex items-center gap-2 text-xs font-bold text-[#0F4D36]">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                        d="{{ $icons['circle-check'] }}" />
                                </svg>
                                Alur Normal / Sukses
                            </p>

                            <span class="text-[11px] text-gray-600">5 Langkah Baku</span>
                        </div>

                        <div class="mt-4 flex flex-wrap items-center gap-2 text-[11px] font-semibold">
                            <span class="rounded-md bg-white px-2.5 py-1.5 text-gray-800">1. Pesanan Dibuat</span>
                            <span class="text-gray-400">&rarr;</span>
                            <span class="rounded-md bg-blue-100 px-2.5 py-1.5 text-blue-700">2. Verifikasi Guru</span>
                            <span class="text-gray-400">&rarr;</span>
                            <span class="rounded-md bg-indigo-100 px-2.5 py-1.5 text-indigo-700">3. Disetujui</span>
                            <span class="text-gray-400">&rarr;</span>
                            <span class="rounded-md bg-purple-100 px-2.5 py-1.5 text-purple-700">4. Diproses</span>
                            <span class="text-gray-400">&rarr;</span>
                            <span class="rounded-md bg-[#0F4D36] px-2.5 py-1.5 text-white">5. Selesai</span>
                        </div>

                        <p
                            class="mt-4 flex items-start gap-2 rounded-lg bg-white px-3.5 py-3 text-[11px] leading-5 text-gray-700">
                            <svg class="mt-0.5 h-4 w-4 shrink-0 text-[#2F6B42]" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                    d="{{ $icons['info'] }}" />
                            </svg>
                            Guru memverifikasi pesanan terlebih dahulu. Hanya pesanan yang disetujui yang dapat
                            dilanjutkan ke tahap produksi.
                        </p>
                    </div>

                    {{-- Alur penolakan --}}
                    <div class="w-full rounded-xl border border-red-200 bg-red-50 px-5 py-6 lg:w-[360px] lg:shrink-0">
                        <p class="flex items-center gap-2 text-xs font-bold text-red-600">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                    d="{{ $icons['x-circle'] }}" />
                            </svg>
                            Alur Penolakan
                        </p>

                        <div class="mt-4 flex flex-wrap items-center gap-2 text-[11px] font-semibold">
                            <span class="rounded-md bg-white px-2.5 py-1.5 text-gray-800">Verifikasi Guru</span>
                            <span class="text-red-400">&rarr;</span>
                            <span class="rounded-md bg-red-600 px-2.5 py-1.5 text-white">Ditolak</span>
                        </div>

                        <p class="mt-4 text-[11px] leading-5 text-gray-700">
                            Pesanan yang ditolak tidak dapat dilanjutkan ke tahap produksi.
                        </p>
                    </div>
                </div>
            </section>

        </div>
    </div>
</x-app-layout>
