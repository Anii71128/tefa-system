<x-app-layout>
    {{-- ============================================ --}}
    {{-- HEADER HALAMAN --}}
    {{-- ============================================ --}}
    <x-slot name="header">
        <div
            class="mx-auto flex w-full max-w-none flex-wrap items-center justify-between gap-3 px-5 sm:px-7 lg:px-9 xl:px-10">

            <a href="{{ route('guru.orders.index') }}"
                class="inline-flex items-center gap-2 text-xs font-bold text-[#0F4D36] transition hover:text-[#2F6B42]">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 12H5m6 6-6-6 6-6" />
                </svg>
                Kembali ke Daftar Pesanan
            </a>

            <div class="flex flex-wrap items-center gap-2 text-[11px] font-medium sm:text-xs">
                <a href="{{ route('guru.dashboard') }}"
                    class="text-gray-600 transition hover:text-[#0F4D36]">Dashboard</a>
                <svg class="h-3 w-3 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m9 18 6-6-6-6" />
                </svg>
                <a href="{{ route('guru.orders.index') }}"
                    class="text-gray-600 transition hover:text-[#0F4D36]">Pesanan</a>
                <svg class="h-3 w-3 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m9 18 6-6-6-6" />
                </svg>
                <span class="font-semibold text-[#2F6B42]">{{ $order->order_number }}</span>
            </div>
        </div>
    </x-slot>

    @php
        // ------------------------------------------------------------
        // IKON
        // ------------------------------------------------------------
        $icons = [
            'check' => 'M5 13l4 4L19 7',
            'x' => 'M6 18L18 6M6 6l12 12',
            'box' => 'M20 7l-8-4-8 4m16 0v10l-8 4m8-14-8 4m0 10L4 17V7m8 4v10',
            'user' => 'M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z',
            'mail' => 'M3 8l9 6 9-6M5 5h14a2 2 0 012 2v10a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2z',
            'card' => 'M3 10h18M6 15h4M5 5h14a2 2 0 012 2v10a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2z',
            'profile-search' => 'M4 6h10M4 12h6M4 18h6m8.5-1.5L21 20m-2-4a3 3 0 100-6 3 3 0 000 6z',
            'calendar' => 'M8 7V3m8 4V3M4 11h16M5 5h14a1 1 0 011 1v13a1 1 0 01-1 1H5a1 1 0 01-1-1V6a1 1 0 011-1z',
            'shield' => 'M9 12l2 2 4-4m5.6-3A12 12 0 0112 3a12 12 0 01-8.6 3A12 12 0 003 12c0 5.2 3.4 9.6 9 11 5.6-1.4 9-5.8 9-11 0-1.9-.3-3.7-.4-5z',
        ];

        // ------------------------------------------------------------
        // STATUS
        // ------------------------------------------------------------
        $statusMeta = [
            'pending' => ['label' => 'Menunggu Verifikasi', 'badge' => 'bg-red-50 text-red-600', 'dot' => 'bg-red-500'],
            'approved' => ['label' => 'Disetujui', 'badge' => 'bg-blue-50 text-blue-700', 'dot' => 'bg-blue-600'],
            'processing' => ['label' => 'Diproses', 'badge' => 'bg-purple-50 text-purple-700', 'dot' => 'bg-purple-600'],
            'completed' => ['label' => 'Selesai', 'badge' => 'bg-[#CFF1D8] text-[#0F4D36]', 'dot' => 'bg-[#1F8A4C]'],
            'rejected' => ['label' => 'Ditolak', 'badge' => 'bg-red-100 text-red-700', 'dot' => 'bg-red-600'],
        ];

        $meta = $statusMeta[$order->status] ?? [
            'label' => ucfirst($order->status),
            'badge' => 'bg-gray-100 text-gray-700',
            'dot' => 'bg-gray-500',
        ];

        $isPending = $order->status === 'pending';
        $isRejected = $order->status === 'rejected';
        $isPaid = $order->payment_status === 'paid';

        // ------------------------------------------------------------
        // STEPPER
        // ------------------------------------------------------------
        $stepTitles = ['Pesanan Dibuat', 'Menunggu Verifikasi', 'Disetujui', 'Diproses', 'Selesai'];

        $currentIndex = [
            'pending' => 1,
            'approved' => 2,
            'processing' => 3,
            'completed' => 5, // semua langkah selesai
            'rejected' => 1,
        ][$order->status] ?? 0;

        $stepState = function (int $i) use ($currentIndex, $isRejected) {
            if ($isRejected) {
                return $i === 0 ? 'done' : ($i === 1 ? 'rejected' : 'upcoming');
            }

            return $i < $currentIndex ? 'done' : ($i === $currentIndex ? 'current' : 'upcoming');
        };

        // ------------------------------------------------------------
        // TURUNAN
        // ------------------------------------------------------------
        $items = $order->orderItems;
        $totalQty = (int) $items->sum('quantity');
        $payments = $order->payments ?? collect();

        $initials = \Illuminate\Support\Str::of($order->user->name ?? '?')
            ->explode(' ')
            ->filter()
            ->take(2)
            ->map(fn($w) => mb_substr($w, 0, 1))
            ->implode('');
        $initials = \Illuminate\Support\Str::upper($initials);

        $createdAt = $order->created_at->locale('id');

        // ------------------------------------------------------------
        // DATA PROFIL PELANGGAN (modal) - $customerOrders dari controller
        // ------------------------------------------------------------
        $customerOrders = $customerOrders ?? collect();

        $validOrders = $customerOrders->where('status', '!=', 'rejected');
        $customerTotalValue = (float) $validOrders->sum('total_amount');
        $customerTotalOrders = $customerOrders->count();
        $customerPaidCount = $validOrders->where('payment_status', 'paid')->count();
        $customerPaidRate = $validOrders->count() > 0
            ? round(($customerPaidCount / $validOrders->count()) * 100)
            : 0;

        $customerSince = $order->user?->created_at?->locale('id')->translatedFormat('F Y') ?? '-';
        $historyOrders = $customerOrders->take(10);
    @endphp

    {{-- ============================================ --}}
    {{-- MAIN CONTENT --}}
    {{-- ============================================ --}}
    <style>
        [x-cloak] {
            display: none !important;
        }
    </style>

    <div class="w-full py-6 sm:py-8" x-data="{ profileOpen: false }"
        x-effect="document.body.classList.toggle('overflow-hidden', profileOpen)"
        @keydown.escape.window="profileOpen = false">
        <div class="mx-auto flex w-full max-w-none flex-col gap-6 px-5 sm:px-7 lg:px-9 xl:px-10">

            {{-- Flash message --}}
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
            {{-- KARTU JUDUL PESANAN --}}
            {{-- ============================================ --}}
            <section
                class="flex w-full flex-wrap items-start justify-between gap-4 rounded-xl border border-gray-300/70 bg-white px-5 py-6 shadow-sm">

                <div class="min-w-0">
                    <div class="flex flex-wrap items-center gap-3">
                        <h2 class="font-serif text-3xl font-bold leading-tight text-[#0F4D36] sm:text-4xl">
                            #{{ $order->order_number }}
                        </h2>

                        <span
                            class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-[11px] font-semibold {{ $meta['badge'] }}">
                            <span class="h-1.5 w-1.5 rounded-full {{ $meta['dot'] }}"></span>
                            {{ $meta['label'] }}
                        </span>
                    </div>

                    <p class="mt-2 text-xs text-gray-600 sm:text-sm">
                        Dibuat pada {{ $createdAt->translatedFormat('d F Y') }}, pukul
                        {{ $createdAt->format('H:i') }} WIB
                        oleh {{ $order->user->name ?? '-' }}
                    </p>
                </div>

                @if ($isPending)
                    <div class="flex flex-wrap items-center gap-3">

                        <form action="{{ route('guru.orders.reject', $order) }}" method="POST">
                            @csrf
                            @method('PATCH')

                            <button type="submit" onclick="return confirm('Apakah kamu yakin ingin menolak pesanan ini?')"
                                class="inline-flex items-center gap-2 rounded-lg bg-red-100 px-4 py-2.5 text-xs font-bold text-red-600 transition hover:bg-red-200">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="{{ $icons['x'] }}" />
                                </svg>
                                Tolak Pesanan
                            </button>
                        </form>

                        <form action="{{ route('guru.orders.approve', $order) }}" method="POST">
                            @csrf
                            @method('PATCH')

                            <button type="submit"
                                onclick="return confirm('Apakah kamu yakin ingin menyetujui pesanan ini?')"
                                class="inline-flex items-center gap-2 rounded-lg bg-[#0F4D36] px-4 py-2.5 text-xs font-bold text-white transition hover:bg-[#0B3D2A]">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="{{ $icons['check'] }}" />
                                </svg>
                                Setujui Pesanan
                            </button>
                        </form>
                    </div>
                @endif
            </section>

            {{-- ============================================ --}}
            {{-- STEPPER ALUR PESANAN --}}
            {{-- ============================================ --}}
            <section class="w-full overflow-hidden rounded-xl border border-gray-300/70 bg-white shadow-sm">
                <div class="overflow-x-auto px-5 py-6">
                    <div class="flex min-w-[640px] items-start">

                        @foreach ($stepTitles as $i => $title)
                            @php
                                $state = $stepState($i);

                                $circle = match ($state) {
                                    'done' => 'bg-[#CFF1D8] text-[#0F4D36]',
                                    'current' => 'bg-[#0F4D36] text-white ring-4 ring-[#CFF1D8]',
                                    'rejected' => 'bg-red-100 text-red-600 ring-4 ring-red-50',
                                    default => 'bg-gray-100 text-gray-400',
                                };

                                $titleClass = match ($state) {
                                    'current' => 'font-serif font-bold text-[#0F4D36]',
                                    'rejected' => 'font-serif font-bold text-red-600',
                                    'done' => 'font-serif font-bold text-gray-800',
                                    default => 'font-serif font-semibold text-gray-500',
                                };

                                $subtitle = match ($state) {
                                    'done' => $i === 0 ? $createdAt->translatedFormat('d M Y, H:i') : 'Selesai',
                                    'current' => 'Sedang Berjalan',
                                    'rejected' => 'Pesanan Ditolak',
                                    default => 'Menunggu',
                                };

                                $subtitleClass = $state === 'rejected' ? 'text-red-600' : ($state === 'current' ? 'text-[#2F6B42]' : 'text-gray-500');
                                $lineClass = $state === 'done' ? 'bg-[#9AD3A0]' : 'bg-gray-200';
                            @endphp

                            <div class="relative flex flex-1 flex-col items-center gap-2 px-1 text-center">

                                @unless ($loop->last)
                                    <span class="absolute left-1/2 top-5 h-0.5 w-full {{ $lineClass }}"></span>
                                @endunless

                                <span
                                    class="relative z-10 flex h-10 w-10 items-center justify-center rounded-full text-xs font-bold {{ $circle }}">
                                    @if ($state === 'done' || $state === 'current')
                                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2"
                                                d="{{ $icons['check'] }}" />
                                        </svg>
                                    @elseif ($state === 'rejected')
                                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2"
                                                d="{{ $icons['x'] }}" />
                                        </svg>
                                    @else
                                        {{ $i + 1 }}
                                    @endif
                                </span>

                                <div>
                                    <p class="text-xs {{ $titleClass }}">{{ $title }}</p>
                                    <p class="mt-0.5 text-[11px] {{ $subtitleClass }}">{{ $subtitle }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </section>

            {{-- ============================================ --}}
            {{-- KONTEN UTAMA: KIRI + KANAN --}}
            {{-- ============================================ --}}
            <div class="flex w-full flex-col items-start gap-6 lg:flex-row">

                {{-- ================= KOLOM KIRI ================= --}}
                <div class="flex w-full min-w-0 flex-1 flex-col gap-6">

                    {{-- Informasi pesanan & produk --}}
                    <section class="w-full overflow-hidden rounded-xl border border-gray-300/70 bg-white shadow-sm">

                        <div class="flex items-center gap-3 border-b border-gray-300/70 bg-[#EAF0FB] px-5 py-6">
                            <span
                                class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-white text-[#0F4D36]">
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                        d="{{ $icons['box'] }}" />
                                </svg>
                            </span>

                            <div class="min-w-0">
                                <h3 class="font-serif text-base font-bold text-[#0F4D36]">
                                    Informasi Pesanan &amp; Produk
                                </h3>
                                <p class="mt-0.5 text-xs text-gray-600">
                                    Rincian produk, kuantitas, dan nilai pesanan.
                                </p>
                            </div>
                        </div>

                        {{-- Kotak ringkasan --}}
                        <div class="flex flex-wrap gap-4 px-5 py-6">

                            <div
                                class="flex w-full flex-col gap-1 rounded-xl border border-gray-300/70 bg-[#F8FAFD] px-4 py-4 sm:w-[calc(50%-0.5rem)] xl:w-0 xl:flex-1">
                                <p class="text-[10px] font-bold uppercase text-gray-500">Tanggal Masuk</p>
                                <p class="font-serif text-lg font-bold text-[#0F4D36]">
                                    {{ $createdAt->translatedFormat('d M Y') }}
                                </p>
                                <p class="text-[11px] text-gray-600">{{ $createdAt->format('H:i') }} WIB</p>
                            </div>

                            <div
                                class="flex w-full flex-col gap-1 rounded-xl border border-gray-300/70 bg-[#F8FAFD] px-4 py-4 sm:w-[calc(50%-0.5rem)] xl:w-0 xl:flex-1">
                                <p class="text-[10px] font-bold uppercase text-gray-500">Jenis Produk</p>
                                <p class="font-serif text-lg font-bold text-[#0F4D36]">{{ $items->count() }}</p>
                                <p class="text-[11px] text-gray-600">Produk dalam pesanan</p>
                            </div>

                            <div
                                class="flex w-full flex-col gap-1 rounded-xl border border-gray-300/70 bg-[#F8FAFD] px-4 py-4 sm:w-[calc(50%-0.5rem)] xl:w-0 xl:flex-1">
                                <p class="text-[10px] font-bold uppercase text-gray-500">Volume Order</p>
                                <p class="font-serif text-lg font-bold text-[#0F4D36]">{{ $totalQty }}</p>
                                <p class="text-[11px] text-gray-600">Total kuantitas</p>
                            </div>

                            <div
                                class="flex w-full flex-col gap-1 rounded-xl border border-gray-300/70 bg-[#F8FAFD] px-4 py-4 sm:w-[calc(50%-0.5rem)] xl:w-0 xl:flex-1">
                                <p class="text-[10px] font-bold uppercase text-gray-500">Total Nilai</p>
                                <p class="font-serif text-lg font-bold text-[#0F4D36]">
                                    Rp {{ number_format($order->total_amount, 0, ',', '.') }}
                                </p>
                                <p class="text-[11px] {{ $isPaid ? 'text-[#2F6B42]' : 'text-gray-600' }}">
                                    {{ $isPaid ? 'Lunas' : 'Belum Dibayar' }}
                                </p>
                            </div>
                        </div>

                        {{-- Tabel produk --}}
                        <div class="overflow-x-auto">
                            <table class="w-full min-w-[520px] text-left">
                                <thead>
                                    <tr
                                        class="border-y border-gray-300/70 bg-[#EAF0FB] text-[10px] font-bold uppercase text-gray-600">
                                        <th class="px-5 py-4">Produk</th>
                                        <th class="px-3 py-4 text-right">Harga</th>
                                        <th class="px-3 py-4 text-center">Jumlah</th>
                                        <th class="px-5 py-4 text-right">Subtotal</th>
                                    </tr>
                                </thead>

                                <tbody class="divide-y divide-gray-300/70">
                                    @forelse ($items as $item)
                                        <tr class="text-xs text-gray-700">
                                            <td class="px-5 py-5 font-bold text-gray-900">
                                                {{ $item->product->name ?? '-' }}
                                            </td>
                                            <td class="whitespace-nowrap px-3 py-5 text-right">
                                                Rp {{ number_format($item->price, 0, ',', '.') }}
                                            </td>
                                            <td class="px-3 py-5 text-center">{{ $item->quantity }}</td>
                                            <td class="whitespace-nowrap px-5 py-5 text-right font-bold text-gray-900">
                                                Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4" class="px-5 py-10 text-center text-xs text-gray-500">
                                                Belum ada produk dalam pesanan ini.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        {{-- Total --}}
                        <div
                            class="flex flex-wrap items-center justify-end gap-x-8 gap-y-1 border-t border-gray-300/70 bg-[#F8FAFD] px-5 py-6">
                            <span class="text-xs font-semibold text-gray-600">Total Pesanan</span>
                            <span class="font-serif text-xl font-bold text-[#0F4D36]">
                                Rp {{ number_format($order->total_amount, 0, ',', '.') }}
                            </span>
                        </div>
                    </section>

                    {{-- Verifikasi guru (hanya saat pending) --}}
                    @if ($isPending)
                        <section class="w-full rounded-xl border border-gray-300/70 bg-white px-5 py-6 shadow-sm">

                            <div class="flex items-center gap-3">
                                <span
                                    class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-[#CFF1D8] text-[#0F4D36]">
                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                            d="{{ $icons['shield'] }}" />
                                    </svg>
                                </span>

                                <div class="min-w-0">
                                    <h3 class="font-serif text-base font-bold text-[#0F4D36]">Verifikasi Guru</h3>
                                    <p class="mt-0.5 text-xs text-gray-600">
                                        Periksa rincian pesanan, lalu setujui atau tolak pesanan ini.
                                    </p>
                                </div>
                            </div>

                            <div class="mt-5 flex flex-wrap items-center justify-end gap-3">

                                <form action="{{ route('guru.orders.reject', $order) }}" method="POST">
                                    @csrf
                                    @method('PATCH')

                                    <button type="submit"
                                        onclick="return confirm('Apakah kamu yakin ingin menolak pesanan ini?')"
                                        class="inline-flex items-center gap-2 rounded-lg bg-red-100 px-4 py-2.5 text-xs font-bold text-red-600 transition hover:bg-red-200">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="{{ $icons['x'] }}" />
                                        </svg>
                                        Tolak Pesanan Ini
                                    </button>
                                </form>

                                <form action="{{ route('guru.orders.approve', $order) }}" method="POST">
                                    @csrf
                                    @method('PATCH')

                                    <button type="submit"
                                        onclick="return confirm('Apakah kamu yakin ingin menyetujui pesanan ini?')"
                                        class="inline-flex items-center gap-2 rounded-lg bg-[#0F4D36] px-4 py-2.5 text-xs font-bold text-white transition hover:bg-[#0B3D2A]">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="{{ $icons['check'] }}" />
                                        </svg>
                                        Validasi &amp; Setujui Pesanan
                                    </button>
                                </form>
                            </div>
                        </section>
                    @endif
                </div>

                {{-- ================= KOLOM KANAN ================= --}}
                <div class="flex w-full flex-col gap-6 lg:w-[340px] lg:shrink-0">

                    {{-- Data pelanggan --}}
                    <section class="w-full rounded-xl border border-gray-300/70 bg-white px-5 py-6 shadow-sm">

                        <div class="flex items-center justify-between gap-3">
                            <h3 class="font-serif text-base font-bold text-[#0F4D36]">Data Pelanggan</h3>

                            <span
                                class="rounded-full bg-[#CFF1D8] px-2.5 py-0.5 text-[10px] font-semibold text-[#0F4D36]">
                                Terdaftar
                            </span>
                        </div>

                        <div class="mt-5 flex items-center gap-4">
                            <span
                                class="flex h-14 w-14 shrink-0 items-center justify-center rounded-full bg-[#EAF0FB] font-serif text-lg font-bold text-[#0F4D36]">
                                {{ $initials }}
                            </span>

                            <div class="min-w-0">
                                <p class="truncate font-serif text-sm font-bold text-gray-900">
                                    {{ $order->user->name ?? '-' }}
                                </p>
                                <p class="mt-0.5 text-xs text-[#2F6B42]">Pelanggan</p>
                            </div>
                        </div>

                        <div class="mt-5 flex flex-col gap-4 border-t border-gray-300/70 pt-4">

                            <div class="flex items-start gap-3">
                                <svg class="mt-0.5 h-4 w-4 shrink-0 text-gray-500" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                        d="{{ $icons['mail'] }}" />
                                </svg>

                                <div class="min-w-0">
                                    <p class="text-[11px] text-gray-500">Email</p>
                                    <p class="break-all text-xs font-semibold text-gray-800">
                                        {{ $order->user->email ?? '-' }}
                                    </p>
                                </div>
                            </div>

                            <div class="flex items-start gap-3">
                                <svg class="mt-0.5 h-4 w-4 shrink-0 text-gray-500" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                        d="{{ $icons['calendar'] }}" />
                                </svg>

                                <div class="min-w-0">
                                    <p class="text-[11px] text-gray-500">Pelanggan Sejak</p>
                                    <p class="text-xs font-semibold text-gray-800">{{ $customerSince }}</p>
                                </div>
                            </div>

                            <div class="flex items-start gap-3">
                                <svg class="mt-0.5 h-4 w-4 shrink-0 text-gray-500" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                        d="{{ $icons['box'] }}" />
                                </svg>

                                <div class="min-w-0">
                                    <p class="text-[11px] text-gray-500">Total Pesanan</p>
                                    <p class="text-xs font-semibold text-gray-800">{{ $customerTotalOrders }} Pesanan
                                    </p>
                                </div>
                            </div>
                        </div>

                        <button type="button" @click="profileOpen = true"
                            class="mt-5 inline-flex w-full items-center justify-center gap-2 rounded-lg bg-[#E3ECFB] px-4 py-3 text-xs font-bold text-gray-800 transition hover:bg-[#D6E3F9]">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                    d="{{ $icons['profile-search'] }}" />
                            </svg>
                            Buka Profil Lengkap &amp; Riwayat
                        </button>
                    </section>

                    {{-- Pembayaran --}}
                    <section class="w-full rounded-xl border border-gray-300/70 bg-white px-5 py-6 shadow-sm">

                        <div class="flex items-center justify-between gap-3">
                            <h3 class="font-serif text-base font-bold text-[#0F4D36]">Pembayaran</h3>

                            <span
                                class="rounded-full px-2.5 py-0.5 text-[10px] font-semibold {{ $isPaid ? 'bg-[#CFF1D8] text-[#0F4D36]' : 'bg-gray-100 text-gray-600' }}">
                                {{ $isPaid ? 'Lunas' : 'Belum Dibayar' }}
                            </span>
                        </div>

                        <div class="mt-5 flex flex-col gap-3">
                            @forelse ($payments as $payment)
                                @php
                                    $payStatus = strtolower((string) $payment->status);
                                    $payClass = in_array($payStatus, ['paid', 'success', 'settlement', 'capture'], true)
                                        ? 'bg-[#CFF1D8] text-[#0F4D36]'
                                        : (in_array($payStatus, ['pending'], true)
                                            ? 'bg-yellow-100 text-yellow-700'
                                            : 'bg-gray-100 text-gray-600');
                                @endphp

                                <div class="rounded-xl border border-gray-300/70 bg-[#F8FAFD] px-4 py-4">
                                    <div class="flex items-start justify-between gap-3">
                                        <p class="flex items-center gap-2 text-xs font-bold text-gray-900">
                                            <svg class="h-4 w-4 shrink-0 text-[#2F6B42]" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                                    d="{{ $icons['card'] }}" />
                                            </svg>
                                            {{ $payment->payment_method ? ucwords(str_replace('_', ' ', $payment->payment_method)) : 'Pembayaran' }}
                                        </p>

                                        <span class="rounded-full px-2 py-0.5 text-[10px] font-semibold {{ $payClass }}">
                                            {{ ucfirst($payment->status) }}
                                        </span>
                                    </div>

                                    <p class="mt-2 font-serif text-sm font-bold text-[#0F4D36]">
                                        Rp {{ number_format($payment->amount, 0, ',', '.') }}
                                    </p>

                                    <p class="mt-1 text-[11px] text-gray-600">
                                        {{ $payment->created_at->locale('id')->translatedFormat('d M Y, H:i') }}
                                    </p>
                                </div>
                            @empty
                                <p
                                    class="rounded-xl border border-dashed border-gray-300 px-4 py-6 text-center text-xs text-gray-500">
                                    Belum ada transaksi pembayaran.
                                </p>
                            @endforelse
                        </div>
                    </section>
                </div>
            </div>

            {{-- ============================================ --}}
            {{-- MODAL: PROFIL LENGKAP PELANGGAN --}}
            {{-- ============================================ --}}
            <div x-cloak x-show="profileOpen" x-transition.opacity
                class="fixed inset-0 z-50 flex items-center justify-center p-4 sm:p-6" role="dialog" aria-modal="true"
                aria-labelledby="profile-modal-title">

                {{-- Backdrop --}}
                <div class="absolute inset-0 bg-gray-900/50" @click="profileOpen = false"></div>

                {{-- Panel --}}
                <div
                    class="relative flex max-h-full w-full max-w-3xl flex-col overflow-hidden rounded-xl bg-white shadow-2xl">

                    {{-- Header --}}
                    <div
                        class="flex items-start justify-between gap-4 border-b border-gray-300/70 bg-[#EAF0FB] px-5 py-6">
                        <div class="flex min-w-0 items-center gap-3">
                            <span
                                class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-white text-[#0F4D36]">
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                        d="{{ $icons['user'] }}" />
                                </svg>
                            </span>

                            <div class="min-w-0">
                                <h3 id="profile-modal-title" class="font-serif text-base font-bold text-gray-900">
                                    Detail Profil Pelanggan
                                </h3>
                                <p class="mt-0.5 truncate text-xs font-semibold text-[#2F6B42]">
                                    {{ $order->user->name ?? '-' }} &bull; {{ $order->user->email ?? '-' }}
                                </p>
                            </div>
                        </div>

                        <button type="button" @click="profileOpen = false" aria-label="Tutup"
                            class="shrink-0 rounded-lg p-1.5 text-gray-600 transition hover:bg-white">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="{{ $icons['x'] }}" />
                            </svg>
                        </button>
                    </div>

                    {{-- Isi (bisa di-scroll) --}}
                    <div class="flex flex-1 flex-col gap-6 overflow-y-auto px-5 py-6">

                        {{-- Ringkasan --}}
                        <div class="flex flex-wrap gap-4">
                            <div class="flex min-w-[160px] flex-1 flex-col gap-1 rounded-xl bg-[#EAF0FB] px-4 py-4">
                                <p class="text-[11px] text-gray-600">Total Nilai Pesanan</p>
                                <p class="font-serif text-base font-bold text-[#0F4D36]">
                                    Rp {{ number_format($customerTotalValue, 0, ',', '.') }}
                                </p>
                                <p class="text-[11px] text-gray-600">{{ $customerTotalOrders }} Pesanan</p>
                            </div>

                            <div class="flex min-w-[160px] flex-1 flex-col gap-1 rounded-xl bg-[#EAF0FB] px-4 py-4">
                                <p class="text-[11px] text-gray-600">Pelanggan Sejak</p>
                                <p class="font-serif text-base font-bold text-[#0F4D36]">{{ $customerSince }}</p>
                                <p class="text-[11px] text-gray-600">Akun terdaftar</p>
                            </div>

                            <div class="flex min-w-[160px] flex-1 flex-col gap-1 rounded-xl bg-[#EAF0FB] px-4 py-4">
                                <p class="text-[11px] text-gray-600">Ketepatan Bayar</p>
                                <p class="font-serif text-base font-bold text-[#0F4D36]">{{ $customerPaidRate }}%</p>
                                <p class="text-[11px] text-gray-600">
                                    {{ $customerPaidCount }} dari {{ $validOrders->count() }} pesanan lunas
                                </p>
                            </div>
                        </div>

                        {{-- Identitas --}}
                        <div class="rounded-xl bg-[#F8FAFD] px-4 py-4">
                            <p class="font-serif text-sm font-bold text-gray-900">Identitas Pelanggan</p>

                            <div class="mt-3 flex flex-wrap gap-x-10 gap-y-2 text-xs text-gray-700">
                                <p><span class="text-gray-500">Nama Lengkap:</span>
                                    <span class="font-semibold">{{ $order->user->name ?? '-' }}</span>
                                </p>
                                <p class="break-all"><span class="text-gray-500">Email:</span>
                                    <span class="font-semibold">{{ $order->user->email ?? '-' }}</span>
                                </p>
                                <p><span class="text-gray-500">ID Pelanggan:</span>
                                    <span class="font-semibold">#{{ $order->user_id }}</span>
                                </p>
                                <p><span class="text-gray-500">Terdaftar Sejak:</span>
                                    <span class="font-semibold">{{ $customerSince }}</span>
                                </p>
                            </div>
                        </div>

                        {{-- Riwayat pesanan --}}
                        <div>
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <h4 class="font-serif text-sm font-bold text-gray-900">Riwayat Pesanan TEFA</h4>
                                <span class="text-[11px] text-gray-600">
                                    Menampilkan {{ $historyOrders->count() }} dari {{ $customerTotalOrders }} Pesanan
                                </span>
                            </div>

                            <div class="mt-3 overflow-hidden rounded-xl border border-gray-300/70">
                                <div class="overflow-x-auto">
                                    <table class="w-full min-w-[560px] text-left">
                                        <thead>
                                            <tr class="bg-[#EAF0FB] text-[10px] font-bold uppercase text-gray-600">
                                                <th class="px-4 py-3">ID Pesanan</th>
                                                <th class="px-3 py-3">Tanggal</th>
                                                <th class="px-3 py-3">Item &amp; Volume</th>
                                                <th class="px-3 py-3">Nominal</th>
                                                <th class="px-4 py-3">Status</th>
                                            </tr>
                                        </thead>

                                        <tbody class="divide-y divide-gray-300/70">
                                            @forelse ($historyOrders as $history)
                                                @php
                                                    $hMeta = $statusMeta[$history->status] ?? [
                                                        'label' => ucfirst($history->status),
                                                        'badge' => 'bg-gray-100 text-gray-700',
                                                        'dot' => 'bg-gray-500',
                                                    ];
                                                    $hItems = $history->orderItems;
                                                    $hFirst = $hItems->first()?->product?->name ?? '-';
                                                    $hExtra = max($hItems->count() - 1, 0);
                                                    $isCurrent = $history->id === $order->id;
                                                @endphp

                                                <tr class="text-xs text-gray-700 {{ $isCurrent ? 'bg-[#EAF0FB]' : '' }}">
                                                    <td class="whitespace-nowrap px-4 py-4">
                                                        <p class="font-bold text-[#0F4D36]">{{ $history->order_number }}</p>
                                                        @if ($isCurrent)
                                                            <p class="mt-0.5 text-[10px] font-semibold text-[#2F6B42]">Pesanan
                                                                ini</p>
                                                        @endif
                                                    </td>

                                                    <td class="whitespace-nowrap px-3 py-4">
                                                        {{ $history->created_at->locale('id')->translatedFormat('d M Y') }}
                                                    </td>

                                                    <td class="px-3 py-4">
                                                        <p class="font-semibold text-gray-900">{{ $hFirst }}</p>
                                                        <p class="mt-0.5 text-[11px] text-gray-600">
                                                            {{ $hItems->sum('quantity') }} item
                                                            @if ($hExtra > 0)
                                                                &bull; +{{ $hExtra }} produk lainnya
                                                            @endif
                                                        </p>
                                                    </td>

                                                    <td class="whitespace-nowrap px-3 py-4 font-semibold text-gray-900">
                                                        Rp {{ number_format($history->total_amount, 0, ',', '.') }}
                                                    </td>

                                                    <td class="px-4 py-4">
                                                        <span
                                                            class="inline-flex items-center gap-1.5 whitespace-nowrap rounded-full px-2.5 py-1 text-[10px] font-semibold {{ $hMeta['badge'] }}">
                                                            <span
                                                                class="h-1.5 w-1.5 rounded-full {{ $hMeta['dot'] }}"></span>
                                                            {{ $hMeta['label'] }}
                                                        </span>
                                                    </td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="5" class="px-4 py-8 text-center text-xs text-gray-500">
                                                        Belum ada riwayat pesanan.
                                                    </td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Footer --}}
                    <div
                        class="flex flex-wrap items-center justify-between gap-3 border-t border-gray-300/70 bg-white px-5 py-4">
                        <p class="text-[11px] text-gray-600">Akun Pelanggan Terdaftar</p>

                        <button type="button" @click="profileOpen = false"
                            class="inline-flex items-center justify-center rounded-lg bg-[#E3ECFB] px-4 py-2.5 text-xs font-bold text-gray-800 transition hover:bg-[#D6E3F9]">
                            Tutup Tinjauan
                        </button>
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>