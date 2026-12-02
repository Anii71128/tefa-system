<!DOCTYPE html>
<html lang="id" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>TEFA | Teaching Factory Management System</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

@php
    // ------------------------------------------------------------
    // IKON
    // ------------------------------------------------------------
    $icons = [
        'package' => 'M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4',
        'cart' => 'M3 3h2l2.4 12.4A2 2 0 009.4 17H19a2 2 0 001.9-1.4L23 9H6',
        'factory' => 'M3 21V9l6 3V9l6 3V5h6v16H3z',
        'stack' => 'M4 7h16M4 12h16M4 17h16',
        'users' => 'M17 20h5v-2a4 4 0 00-5-3.87M9 20H2v-2a4 4 0 017.75-1.38M15 7a3 3 0 11-6 0 3 3 0 016 0zm5 2a3 3 0 11-6 0 3 3 0 016 0z',
        'shield' => 'M12 22s8-4 8-11V5l-8-3-8 3v6c0 7 8 11 8 11zm-3-11l2 2 4-4',
        'chart' => 'M3 3v18h18M7 14l4-4 4 4 6-7',
        'cap' => 'M12 6.5L3 11l9 4.5 9-4.5-9-4.5zM7 13v4.5c3.3 2.2 6.7 2.2 10 0V13',
        'arrow' => 'M13 7l5 5m0 0l-5 5m5-5H6',
        'login' => 'M15 3h4a2 2 0 012 2v14a2 2 0 01-2 2h-4m-4-4l5-5m0 0l-5-5m5 5H3',
    ];

    // ------------------------------------------------------------
    // DATA DARI DATABASE (langsung di Blade, cache 5 menit)
    //
    // Asumsi tabel (sesuaikan jika berbeda):
    //  - products    : id, name, [category], [price], [stock]
    //  - productions : id, product_id, production_date, [quantity]
    //  - orders      : opsional (model App\Models\Order)
    // Kolom dalam [ ] opsional; bagian terkait otomatis disembunyikan.
    // ------------------------------------------------------------
    $emptyLanding = [
        'stats' => [],
        'trend' => ['labels' => [], 'values' => []],
        'topProducts' => [],
        'categories' => [],
        'latestProducts' => [],
    ];

    try {
        $landing = \Illuminate\Support\Facades\Cache::remember('welcome.landing', now()->addMinutes(5), function () {
            $col = fn($table, $column) => \Illuminate\Support\Facades\Schema::hasColumn($table, $column);

            $hasQty = $col('productions', 'quantity');
            $hasStock = $col('products', 'stock');
            $hasCategory = $col('products', 'category');
            $hasPrice = $col('products', 'price');
            $hasOrders = class_exists(\App\Models\Order::class)
                && \Illuminate\Support\Facades\Schema::hasTable('orders');

            // 1. Tren produksi 6 bulan terakhir
            $months = collect(range(5, 0))->map(fn($i) => now()->startOfMonth()->subMonths($i));

            $rows = \App\Models\Production::query()
                ->where('production_date', '>=', $months->first())
                ->get($hasQty ? ['production_date', 'quantity'] : ['production_date']);

            $trendValues = $months->map(function ($month) use ($rows, $hasQty) {
                $inMonth = $rows->filter(fn($row) => $row->production_date
                    && \Carbon\Carbon::parse($row->production_date)->format('Y-m') === $month->format('Y-m'));

                return $hasQty ? (int) $inMonth->sum('quantity') : $inMonth->count();
            })->all();

            $trend = [
                'labels' => $months->map(fn($m) => $m->copy()->locale('id')->translatedFormat('M'))->all(),
                'values' => $trendValues,
            ];

            // 2. Produk terbanyak diproduksi (top 5)
            $topProducts = \App\Models\Production::query()
                ->select('product_id', \Illuminate\Support\Facades\DB::raw(($hasQty ? 'SUM(quantity)' : 'COUNT(*)') . ' as total'))
                ->groupBy('product_id')
                ->orderByDesc('total')
                ->limit(5)
                ->with('product:id,name')
                ->get()
                ->map(fn($row) => [
                    'name' => $row->product?->name ?? 'Produk tidak tersedia',
                    'total' => (int) $row->total,
                ])
                ->values()
                ->all();

            // 3. Komposisi kategori produk
            $categories = [];

            if ($hasCategory) {
                $categories = \App\Models\Product::query()
                    ->select('category', \Illuminate\Support\Facades\DB::raw('COUNT(*) as total'))
                    ->whereNotNull('category')
                    ->groupBy('category')
                    ->orderByDesc('total')
                    ->limit(5)
                    ->get()
                    ->map(fn($row) => ['name' => (string) $row->category, 'total' => (int) $row->total])
                    ->all();
            }

            // 4. Produk terbaru
            $latestProducts = \App\Models\Product::query()
                ->latest()
                ->limit(4)
                ->get()
                ->map(fn($product) => [
                    'name' => $product->name,
                    'category' => $hasCategory ? ($product->getAttributes()['category'] ?? null) : null,
                    'price' => $hasPrice ? ($product->getAttributes()['price'] ?? null) : null,
                    'stock' => $hasStock ? ($product->getAttributes()['stock'] ?? null) : null,
                ])
                ->all();

            // 5. Kartu statistik
            $stats = [
                [
                    'label' => 'Total Produk',
                    'value' => \App\Models\Product::count(),
                    'hint' => 'Produk terdaftar',
                    'icon' => 'package',
                ],
                [
                    'label' => $hasQty ? 'Unit Diproduksi' : 'Total Produksi',
                    'value' => $hasQty ? (int) \App\Models\Production::sum('quantity') : \App\Models\Production::count(),
                    'hint' => $hasQty ? 'Akumulasi seluruh produksi' : 'Kegiatan produksi tercatat',
                    'icon' => 'factory',
                ],
            ];

            if ($hasStock) {
                $stats[] = [
                    'label' => 'Total Stok',
                    'value' => (int) \App\Models\Product::sum('stock'),
                    'hint' => 'Stok seluruh produk',
                    'icon' => 'stack',
                ];
            }

            if ($hasOrders) {
                $stats[] = [
                    'label' => 'Total Pesanan',
                    'value' => \App\Models\Order::count(),
                    'hint' => 'Pesanan pelanggan',
                    'icon' => 'cart',
                ];
            }

            return compact('stats', 'trend', 'topProducts', 'categories', 'latestProducts');
        });
    } catch (\Throwable $e) {
        // Jika tabel/model belum siap, halaman tetap tampil tanpa data.
        report($e);
        $landing = $emptyLanding;
    }

    $stats = $landing['stats'];
    $trend = $landing['trend'];
    $topProducts = $landing['topProducts'];
    $categories = $landing['categories'];
    $latestProducts = $landing['latestProducts'];

    $fmt = fn($n) => number_format((float) $n, 0, ',', '.');

    // ------------------------------------------------------------
    // GRAFIK TREN (kurva halus)
    // ------------------------------------------------------------
    $tLabels = $trend['labels'];
    $tValues = $trend['values'];
    $tn = count($tValues);
    $tTotal = array_sum($tValues);
    $hasTrend = $tTotal > 0;

    $tMax = $tn ? max($tValues) : 0;
    $niceMax = max(4, (int) (ceil($tMax / 4) * 4));

    $cW = 440;
    $cH = 220;
    $pL = 36;
    $pR = 16;
    $pT = 34;
    $pB = 32;
    $pW = $cW - $pL - $pR;
    $pH = $cH - $pT - $pB;

    $tPts = [];
    foreach ($tValues as $i => $v) {
        $tPts[] = [
            'x' => $pL + ($tn > 1 ? ($pW * $i) / ($tn - 1) : $pW / 2),
            'y' => $pT + (($niceMax - $v) / $niceMax) * $pH,
            'v' => $v,
            'l' => $tLabels[$i] ?? '',
        ];
    }

    $curve = '';
    foreach ($tPts as $i => $p) {
        if ($i === 0) {
            $curve = 'M' . round($p['x'], 1) . ',' . round($p['y'], 1);
        } else {
            $prev = $tPts[$i - 1];
            $mx = ($prev['x'] + $p['x']) / 2;
            $curve .= ' C' . round($mx, 1) . ',' . round($prev['y'], 1)
                . ' ' . round($mx, 1) . ',' . round($p['y'], 1)
                . ' ' . round($p['x'], 1) . ',' . round($p['y'], 1);
        }
    }

    $baseY = $pT + $pH;
    $areaPath = $tn >= 2
        ? $curve . ' L' . round($tPts[$tn - 1]['x'], 1) . ',' . $baseY . ' L' . round($tPts[0]['x'], 1) . ',' . $baseY . ' Z'
        : '';

    // Pertumbuhan bulan terakhir dibanding bulan sebelumnya
    $growth = null;
    if ($tn >= 2 && $tValues[$tn - 2] > 0) {
        $growth = round((($tValues[$tn - 1] - $tValues[$tn - 2]) / $tValues[$tn - 2]) * 100);
    }

    // ------------------------------------------------------------
    // DONUT KATEGORI
    // ------------------------------------------------------------
    $catTotal = collect($categories)->sum('total');
    $palette = ['#14583F', '#2E9E6B', '#6EC9A0', '#B7E4CF', '#C7D2FE'];
    $radius = 42;
    $circ = 2 * M_PI * $radius;

    // ------------------------------------------------------------
    // BAR PRODUK TERBANYAK
    // ------------------------------------------------------------
    $topMax = max(collect($topProducts)->max('total') ?? 0, 1);

    // ------------------------------------------------------------
    // KONTEN STATIS
    // ------------------------------------------------------------
    $features = [
        ['01', 'Manajemen Produk', 'Kelola produk, kategori, harga, dan stok TEFA.', 'package'],
        ['02', 'Manajemen Pesanan', 'Catat pesanan dan pantau proses transaksi.', 'cart'],
        ['03', 'Manajemen Produksi', 'Atur kegiatan produksi dan pantau pengerjaan.', 'factory'],
        ['04', 'Penugasan Siswa', 'Kelola tugas, tenggat, dan progres siswa.', 'users'],
        ['05', 'Quality Control', 'Catat pemeriksaan kualitas hasil produksi.', 'shield'],
        ['06', 'Evaluasi', 'Nilai keterampilan, kedisiplinan, dan kualitas kerja.', 'chart'],
    ];

    $steps = [
        ['1', 'Produk & Pesanan', 'Pengelolaan produk dan pencatatan pesanan.'],
        ['2', 'Proses Produksi', 'Pengaturan produksi dan penugasan siswa.'],
        ['3', 'Quality Control', 'Pemeriksaan kualitas hasil produksi.'],
        ['4', 'Evaluasi', 'Penilaian dan pencatatan hasil pekerjaan.'],
    ];
@endphp

<body class="min-h-screen bg-[#F6F8F7] font-sans text-gray-800 antialiased">

    {{-- ============================================ --}}
    {{-- NAVBAR --}}
    {{-- ============================================ --}}
    <header class="sticky top-0 z-40 border-b border-gray-100 bg-white/90 backdrop-blur">
        <div class="mx-auto flex h-16 w-full max-w-7xl items-center justify-between gap-4 px-5 sm:px-8">

            <a href="{{ url('/') }}" class="flex items-center gap-3">
                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#14583F] text-white">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                            d="{{ $icons['cap'] }}" />
                    </svg>
                </span>

                <span class="leading-none">
                    <span class="block text-lg font-extrabold tracking-tight text-gray-900">
                        TEFA<span class="text-emerald-600">.</span>
                    </span>
                    <span class="mt-1 block text-[9px] font-semibold uppercase tracking-[0.18em] text-gray-400">
                        Management System
                    </span>
                </span>
            </a>

            <nav class="hidden items-center gap-8 text-xs font-semibold text-gray-500 md:flex">
                <a href="#statistik" class="transition hover:text-[#14583F]">Statistik</a>
                <a href="#fitur" class="transition hover:text-[#14583F]">Fitur</a>
                <a href="#alur" class="transition hover:text-[#14583F]">Alur</a>
            </nav>

            <a href="{{ route('login') }}"
                class="inline-flex items-center justify-center gap-2 rounded-xl bg-[#14583F] px-5 py-2.5 text-xs font-semibold text-white shadow-sm transition hover:bg-[#104A34] hover:shadow-md">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="{{ $icons['login'] }}" />
                </svg>
                Masuk Sistem
            </a>
        </div>
    </header>

    <main>

        {{-- ============================================ --}}
        {{-- HERO + GRAFIK TREN PRODUKSI --}}
        {{-- ============================================ --}}
        <section class="mx-auto w-full max-w-7xl px-5 pb-16 pt-12 sm:px-8 sm:pt-16 lg:pb-20 lg:pt-20">
            <div class="flex flex-col items-center gap-12 lg:flex-row lg:gap-16">

                {{-- Teks --}}
                <div class="w-full min-w-0 flex-1 text-center lg:text-left">

                    <span
                        class="inline-flex items-center gap-2 rounded-full border border-emerald-100 bg-emerald-50 px-3.5 py-1.5 text-[11px] font-semibold text-emerald-700">
                        <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                        Teaching Factory Management System
                    </span>

                    <h1
                        class="mt-6 text-3xl font-extrabold leading-tight tracking-tight text-gray-900 sm:text-4xl lg:text-[44px] lg:leading-[1.15]">
                        Pantau produksi TEFA
                        <span class="text-[#176B50]">secara langsung dan transparan</span>
                    </h1>

                    <p class="mx-auto mt-5 max-w-xl text-sm leading-7 text-gray-500 sm:text-base lg:mx-0">
                        Data produk dan produksi ditampilkan langsung dari sistem, mulai dari manajemen produk,
                        pesanan, penugasan siswa, hingga evaluasi.
                    </p>

                    <div class="mt-8 flex flex-wrap items-center justify-center gap-3 lg:justify-start">
                        <a href="{{ route('login') }}"
                            class="inline-flex items-center justify-center gap-2 rounded-xl bg-[#14583F] px-6 py-3 text-xs font-semibold text-white shadow-sm transition hover:bg-[#104A34] hover:shadow-md sm:text-sm">
                            Mulai Sekarang
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                    d="{{ $icons['arrow'] }}" />
                            </svg>
                        </a>

                        <a href="#statistik"
                            class="inline-flex items-center justify-center rounded-xl border border-gray-200 bg-white px-6 py-3 text-xs font-semibold text-gray-700 transition hover:border-emerald-200 hover:text-[#14583F] sm:text-sm">
                            Lihat Statistik
                        </a>
                    </div>
                </div>

                {{-- Kartu grafik tren produksi --}}
                <div class="w-full lg:max-w-[480px] lg:shrink-0">
                    <div class="rounded-2xl border border-gray-100 bg-white p-5 shadow-xl shadow-emerald-900/5 sm:p-6">

                        <div class="flex items-start justify-between gap-3">
                            <div class="min-w-0">
                                <div class="flex items-center gap-3">
                                    <span class="h-6 w-1.5 shrink-0 rounded-full bg-[#168653]"></span>
                                    <h3 class="text-sm font-bold text-gray-800">Tren Produksi</h3>
                                </div>

                                <p class="mt-1 pl-[18px] text-[11px] text-gray-400">
                                    6 bulan terakhir
                                </p>
                            </div>

                            @if ($growth !== null)
                                <span
                                    class="inline-flex shrink-0 items-center gap-1.5 rounded-full px-3 py-1.5 text-[10px] font-semibold
                                            {{ $growth >= 0 ? 'bg-[#E5F7EE] text-[#176B50]' : 'bg-rose-50 text-rose-600' }}">
                                    <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="{{ $growth >= 0 ? 'm4 16 6-6 4 4 6-8M14 6h6v6' : 'm4 8 6 6 4-4 6 8M14 18h6v-6' }}" />
                                    </svg>
                                    {{ $growth >= 0 ? '+' : '' }}{{ $growth }}% bulan ini
                                </span>
                            @endif
                        </div>

                        @if ($hasTrend)
                            <div class="mt-4">
                                <svg viewBox="0 0 {{ $cW }} {{ $cH }}" class="h-auto w-full" role="img"
                                    aria-label="Grafik tren produksi 6 bulan terakhir">

                                    <defs>
                                        <linearGradient id="trendArea" x1="0" y1="0" x2="0" y2="1">
                                            <stop offset="0%" stop-color="#2E9E6B" stop-opacity="0.25" />
                                            <stop offset="100%" stop-color="#2E9E6B" stop-opacity="0" />
                                        </linearGradient>
                                    </defs>

                                    {{-- Garis bantu & label sumbu Y --}}
                                    @for ($k = 0; $k <= 4; $k++)
                                        @php
                                            $gv = ($niceMax / 4) * $k;
                                            $gy = $pT + (($niceMax - $gv) / $niceMax) * $pH;
                                        @endphp

                                        <line x1="{{ $pL }}" x2="{{ $cW - $pR }}" y1="{{ $gy }}" y2="{{ $gy }}" stroke="#EEF0F2"
                                            stroke-width="1" />

                                        <text x="{{ $pL - 8 }}" y="{{ $gy + 4 }}" text-anchor="end" font-size="11"
                                            fill="#9CA3AF">
                                            {{ $fmt($gv) }}
                                        </text>
                                    @endfor

                                    @if ($areaPath)
                                        <path d="{{ $areaPath }}" fill="url(#trendArea)" />
                                    @endif

                                    <path d="{{ $curve }}" fill="none" stroke="#2E9E6B" stroke-width="3"
                                        stroke-linecap="round" stroke-linejoin="round" />

                                    @foreach ($tPts as $i => $p)
                                        @php $isLast = $i === $tn - 1; @endphp

                                        <circle cx="{{ $p['x'] }}" cy="{{ $p['y'] }}" r="{{ $isLast ? 5 : 4 }}"
                                            fill="{{ $isLast ? '#14583F' : '#FFFFFF' }}" stroke="#2E9E6B" stroke-width="2.5" />

                                        <text x="{{ $p['x'] }}" y="{{ $cH - 10 }}" text-anchor="middle" font-size="11"
                                            font-weight="{{ $isLast ? '700' : '500' }}"
                                            fill="{{ $isLast ? '#14583F' : '#6B7280' }}">
                                            {{ $p['l'] }}
                                        </text>

                                        @if ($isLast)
                                            <rect x="{{ $p['x'] - 22 }}" y="{{ $p['y'] - 34 }}" width="44" height="22" rx="7"
                                                fill="#14583F" />

                                            <text x="{{ $p['x'] }}" y="{{ $p['y'] - 19 }}" text-anchor="middle" font-size="12"
                                                font-weight="700" fill="#FFFFFF">
                                                {{ $fmt($p['v']) }}
                                            </text>
                                        @endif
                                    @endforeach
                                </svg>
                            </div>

                            <div
                                class="mt-3 flex items-center justify-between gap-3 border-t border-gray-100 pt-3 text-[11px] text-gray-400">
                                <span>Total 6 bulan</span>
                                <span class="font-bold text-gray-800">{{ $fmt($tTotal) }}</span>
                            </div>
                        @else
                            <div
                                class="mt-5 flex flex-col items-center justify-center rounded-xl border border-dashed border-gray-200 px-4 py-14 text-center">
                                <p class="text-xs text-gray-400">Belum ada data produksi untuk ditampilkan.</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </section>


        {{-- ============================================ --}}
        {{-- STATISTIK PRODUK --}}
        {{-- ============================================ --}}
        <section id="statistik" class="scroll-mt-20 border-y border-gray-100 bg-white">
            <div class="mx-auto w-full max-w-7xl px-5 py-16 sm:px-8 lg:py-20">

                <div class="mx-auto max-w-xl text-center">
                    <p class="text-[11px] font-bold uppercase tracking-[0.18em] text-emerald-600">
                        Statistik TEFA
                    </p>
                    <h2 class="mt-3 text-2xl font-extrabold tracking-tight text-gray-900 sm:text-3xl">
                        Gambaran produk dan produksi
                    </h2>
                    <p class="mt-3 text-sm leading-6 text-gray-500">
                        Data diperbarui otomatis dari sistem manajemen TEFA.
                    </p>
                </div>

                {{-- KARTU STATISTIK --}}
                @if (count($stats))
                    <div class="mt-12 flex flex-wrap gap-5">
                        @foreach ($stats as $stat)
                            <div
                                class="flex w-full items-center gap-4 rounded-2xl border border-gray-100 bg-[#FCFDFE] p-5 sm:w-[calc(50%-0.625rem)] lg:flex-1">

                                <span
                                    class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl border border-emerald-100 bg-emerald-50 text-emerald-700">
                                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                            d="{{ $icons[$stat['icon']] ?? $icons['chart'] }}" />
                                    </svg>
                                </span>

                                <div class="min-w-0">
                                    <p class="text-2xl font-bold leading-none tracking-tight text-gray-900">
                                        {{ $fmt($stat['value']) }}
                                    </p>
                                    <p class="mt-1.5 text-xs font-semibold text-gray-700">{{ $stat['label'] }}</p>
                                    <p class="text-[10px] text-gray-400">{{ $stat['hint'] }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif

                {{-- TOP PRODUK + DONUT --}}
                <div class="mt-5 flex flex-col gap-5 xl:flex-row">

                    {{-- Produk terbanyak diproduksi --}}
                    <div class="w-full min-w-0 flex-1 rounded-2xl border border-gray-100 bg-[#FCFDFE] p-5 sm:p-6">

                        <div class="flex items-center gap-3">
                            <span class="h-6 w-1.5 shrink-0 rounded-full bg-[#168653]"></span>
                            <div class="min-w-0">
                                <h3 class="text-sm font-bold text-gray-800">Produk Terbanyak Diproduksi</h3>
                                <p class="mt-0.5 text-[11px] text-gray-400">5 produk teratas</p>
                            </div>
                        </div>

                        @if (count($topProducts))
                            <div class="mt-6 flex flex-col gap-5">
                                @foreach ($topProducts as $i => $item)
                                    @php $pct = round(($item['total'] / $topMax) * 100); @endphp

                                    <div class="flex items-center gap-3">
                                        <span
                                            class="flex h-7 w-7 shrink-0 items-center justify-center rounded-lg bg-gray-50 text-[11px] font-bold text-gray-500">
                                            {{ $i + 1 }}
                                        </span>

                                        <div class="min-w-0 flex-1">
                                            <div class="flex items-center justify-between gap-3">
                                                <p class="truncate text-xs font-semibold text-gray-700">
                                                    {{ $item['name'] }}
                                                </p>
                                                <span class="shrink-0 text-xs font-bold text-gray-900">
                                                    {{ $fmt($item['total']) }}
                                                </span>
                                            </div>

                                            <div class="mt-2 h-2 w-full overflow-hidden rounded-full bg-gray-100">
                                                <div class="h-full rounded-full transition-all duration-500
                                                            {{ $i === 0 ? 'bg-[#14583F]' : 'bg-[#39966D]' }}"
                                                    style="width: {{ $pct }}%"></div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div
                                class="mt-6 flex items-center justify-center rounded-xl border border-dashed border-gray-200 px-4 py-14 text-center">
                                <p class="text-xs text-gray-400">Belum ada data produksi produk.</p>
                            </div>
                        @endif
                    </div>

                    {{-- Komposisi kategori (donut) --}}
                    <div
                        class="w-full rounded-2xl border border-gray-100 bg-[#FCFDFE] p-5 sm:p-6 xl:w-[380px] xl:shrink-0">

                        <div class="flex items-center gap-3">
                            <span class="h-6 w-1.5 shrink-0 rounded-full bg-[#168653]"></span>
                            <div class="min-w-0">
                                <h3 class="text-sm font-bold text-gray-800">Komposisi Kategori</h3>
                                <p class="mt-0.5 text-[11px] text-gray-400">Sebaran produk per kategori</p>
                            </div>
                        </div>

                        @if ($catTotal > 0)
                            <div class="mt-6 flex flex-col items-center gap-6 sm:flex-row xl:flex-col">

                                <div class="relative h-40 w-40 shrink-0">
                                    <svg viewBox="0 0 100 100" class="h-full w-full -rotate-90" role="img"
                                        aria-label="Komposisi kategori produk">
                                        <circle cx="50" cy="50" r="{{ $radius }}" fill="none" stroke="#F1F5F3"
                                            stroke-width="12" />

                                        @php $offset = 0; @endphp

                                        @foreach ($categories as $i => $cat)
                                            @php
                                                $len = ($cat['total'] / $catTotal) * $circ;
                                            @endphp

                                            <circle cx="50" cy="50" r="{{ $radius }}" fill="none"
                                                stroke="{{ $palette[$i % count($palette)] }}" stroke-width="12"
                                                stroke-dasharray="{{ round(max($len - 1.5, 0), 2) }} {{ round($circ, 2) }}"
                                                stroke-dashoffset="{{ round(-$offset, 2) }}" />

                                            @php $offset += $len; @endphp
                                        @endforeach
                                    </svg>

                                    <div class="absolute inset-0 flex flex-col items-center justify-center">
                                        <p class="text-2xl font-bold leading-none text-gray-900">
                                            {{ $fmt($catTotal) }}
                                        </p>
                                        <p class="mt-1 text-[10px] text-gray-400">Produk</p>
                                    </div>
                                </div>

                                <ul class="flex w-full min-w-0 flex-col gap-3">
                                    @foreach ($categories as $i => $cat)
                                        <li class="flex items-center justify-between gap-3">
                                            <span class="flex min-w-0 items-center gap-2.5">
                                                <span class="h-2.5 w-2.5 shrink-0 rounded-full"
                                                    style="background: {{ $palette[$i % count($palette)] }}"></span>
                                                <span class="truncate text-xs text-gray-600">{{ $cat['name'] }}</span>
                                            </span>

                                            <span class="shrink-0 text-xs font-bold text-gray-800">
                                                {{ round(($cat['total'] / $catTotal) * 100) }}%
                                            </span>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        @else
                            <div
                                class="mt-6 flex items-center justify-center rounded-xl border border-dashed border-gray-200 px-4 py-14 text-center">
                                <p class="text-xs text-gray-400">Belum ada data kategori produk.</p>
                            </div>
                        @endif
                    </div>
                </div>

                {{-- PRODUK TERBARU --}}
                @if (count($latestProducts))
                    <div class="mt-5 rounded-2xl border border-gray-100 bg-[#FCFDFE] p-5 sm:p-6">

                        <div class="flex items-center gap-3">
                            <span class="h-6 w-1.5 shrink-0 rounded-full bg-[#168653]"></span>
                            <div class="min-w-0">
                                <h3 class="text-sm font-bold text-gray-800">Produk Terbaru</h3>
                                <p class="mt-0.5 text-[11px] text-gray-400">Produk yang baru ditambahkan</p>
                            </div>
                        </div>

                        <div class="mt-5 flex flex-wrap gap-4">
                            @foreach ($latestProducts as $product)
                                @php
                                    $stock = $product['stock'];
                                    [$stockLabel, $stockClass] = match (true) {
                                        $stock === null => [null, ''],
                                        $stock <= 0 => ['Habis', 'bg-rose-50 text-rose-600 ring-rose-100'],
                                        $stock <= 10 => ['Menipis', 'bg-amber-50 text-amber-700 ring-amber-100'],
                                        default => ['Tersedia', 'bg-emerald-50 text-emerald-700 ring-emerald-100'],
                                    };
                                @endphp

                                <div
                                    class="flex w-full flex-col gap-3 rounded-xl border border-gray-100 bg-white p-4 transition hover:border-emerald-200 hover:shadow-md hover:shadow-emerald-900/5 sm:w-[calc(50%-0.5rem)] lg:w-[calc(25%-0.75rem)]">

                                    <div class="flex items-start justify-between gap-2">
                                        <span
                                            class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl border border-gray-100 bg-gray-50 text-gray-500">
                                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7"
                                                    d="{{ $icons['package'] }}" />
                                            </svg>
                                        </span>

                                        @if ($stockLabel)
                                            <span
                                                class="rounded-full px-2.5 py-1 text-[10px] font-bold ring-1 ring-inset {{ $stockClass }}">
                                                {{ $stockLabel }}
                                            </span>
                                        @endif
                                    </div>

                                    <div class="min-w-0">
                                        <h4 class="truncate text-sm font-bold text-gray-800">{{ $product['name'] }}</h4>

                                        @if ($product['category'])
                                            <p class="mt-0.5 truncate text-[11px] text-gray-400">
                                                {{ $product['category'] }}
                                            </p>
                                        @endif
                                    </div>

                                    @if ($product['price'] !== null)
                                        <p class="text-sm font-bold text-[#176B50]">
                                            Rp {{ $fmt($product['price']) }}
                                        </p>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>
        </section>


        {{-- ============================================ --}}
        {{-- FITUR --}}
        {{-- ============================================ --}}
        <section id="fitur" class="mx-auto w-full max-w-7xl scroll-mt-20 px-5 py-16 sm:px-8 lg:py-20">

            <div class="mx-auto max-w-xl text-center">
                <p class="text-[11px] font-bold uppercase tracking-[0.18em] text-emerald-600">
                    Fitur Sistem
                </p>
                <h2 class="mt-3 text-2xl font-extrabold tracking-tight text-gray-900 sm:text-3xl">
                    Semua kebutuhan TEFA dalam satu tempat
                </h2>
            </div>

            <div class="mt-12 flex flex-wrap gap-5">
                @foreach ($features as $feature)
                    <div
                        class="group w-full rounded-2xl border border-gray-100 bg-white p-6 transition duration-200 hover:border-emerald-200 hover:shadow-lg hover:shadow-emerald-900/5 sm:w-[calc(50%-0.625rem)] xl:w-[calc(33.333%-0.84rem)]">

                        <div class="flex items-center justify-between gap-3">
                            <span
                                class="flex h-11 w-11 items-center justify-center rounded-xl border border-emerald-100 bg-emerald-50 text-emerald-700 transition group-hover:bg-[#14583F] group-hover:text-white">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                        d="{{ $icons[$feature[3]] }}" />
                                </svg>
                            </span>

                            <span class="text-sm font-bold text-gray-300">{{ $feature[0] }}</span>
                        </div>

                        <h3 class="mt-5 text-sm font-bold text-gray-900">{{ $feature[1] }}</h3>
                        <p class="mt-2 text-xs leading-6 text-gray-500">{{ $feature[2] }}</p>
                    </div>
                @endforeach
            </div>
        </section>


        {{-- ============================================ --}}
        {{-- ALUR --}}
        {{-- ============================================ --}}
        <section id="alur" class="scroll-mt-20 border-y border-gray-100 bg-white">
            <div class="mx-auto w-full max-w-7xl px-5 py-16 sm:px-8 lg:py-20">

                <div class="mx-auto max-w-xl text-center">
                    <p class="text-[11px] font-bold uppercase tracking-[0.18em] text-emerald-600">
                        Alur Kerja
                    </p>
                    <h2 class="mt-3 text-2xl font-extrabold tracking-tight text-gray-900 sm:text-3xl">
                        Alur Pengelolaan TEFA
                    </h2>
                </div>

                <div class="mt-12 flex flex-col gap-8 lg:flex-row lg:gap-6">
                    @foreach ($steps as $step)
                        <div class="relative flex flex-1 items-start gap-4 lg:flex-col lg:gap-0">

                            @if (!$loop->last)
                                <span class="absolute left-14 right-4 top-5 hidden h-px bg-gray-200 lg:block"></span>
                            @endif

                            <span
                                class="relative z-10 flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-[#14583F] text-sm font-bold text-white shadow-sm">
                                {{ $step[0] }}
                            </span>

                            <div class="min-w-0 lg:mt-4">
                                <h3 class="text-sm font-bold text-gray-900">{{ $step[1] }}</h3>
                                <p class="mt-1.5 text-xs leading-6 text-gray-500">{{ $step[2] }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>


        {{-- ============================================ --}}
        {{-- CTA --}}
        {{-- ============================================ --}}
        <section class="mx-auto w-full max-w-7xl px-5 py-16 sm:px-8 lg:py-20">
            <div
                class="flex flex-col items-center justify-between gap-6 rounded-2xl bg-[#14583F] px-6 py-10 text-center sm:px-10 md:flex-row md:text-left">

                <div class="min-w-0">
                    <h2 class="text-xl font-extrabold tracking-tight text-white sm:text-2xl">
                        Siap menggunakan sistem TEFA?
                    </h2>

                    <p class="mt-2 max-w-xl text-sm leading-6 text-emerald-100/90">
                        Masuk menggunakan akun yang telah terdaftar untuk mengakses fitur sesuai hak akses Anda.
                    </p>
                </div>

                <a href="{{ route('login') }}"
                    class="inline-flex shrink-0 items-center justify-center gap-2 rounded-xl bg-white px-6 py-3 text-xs font-semibold text-[#14583F] shadow-sm transition hover:bg-emerald-50 sm:text-sm">
                    Masuk Sekarang
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                            d="{{ $icons['arrow'] }}" />
                    </svg>
                </a>
            </div>
        </section>

    </main>


    {{-- ============================================ --}}
    {{-- FOOTER --}}
    {{-- ============================================ --}}
    <footer class="border-t border-gray-200 bg-white">
        <div
            class="mx-auto flex w-full max-w-7xl flex-col items-center justify-between gap-3 px-5 py-6 text-center sm:flex-row sm:px-8 sm:text-left">

            <div>
                <p class="text-base font-extrabold text-gray-900">
                    TEFA<span class="text-emerald-600">.</span>
                </p>
                <p class="text-[11px] text-gray-400">Teaching Factory Management System</p>
            </div>

            <p class="text-[11px] text-gray-400">
                © {{ date('Y') }} TEFA Management System. All rights reserved.
            </p>
        </div>
    </footer>

</body>

</html>