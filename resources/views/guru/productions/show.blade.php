@php
    // ==========================================
    // DATA PRODUKSI DARI DATABASE
    // ==========================================

    $code = 'PRD-' . str_pad($production->id, 3, '0', STR_PAD_LEFT);

    $product = $production->product;
    $guru = $production->guru;

    // Data tugas siswa
    $assignedStudents = $production->productionStudents;

    $totalStudents = $assignedStudents->count();

    // Progress berdasarkan rata-rata progress siswa
    $progress = $totalStudents > 0
        ? (int) round($assignedStudents->avg('progress'))
        : (int) $production->progress;

    $progress = max(0, min(100, $progress));

    $completedStudents = $assignedStudents
        ->where('status', 'completed')
        ->count();

    $submittedStudents = $assignedStudents
        ->filter(fn($student) => !empty($student->submission_file))
        ->count();

    $statusLabels = [
        'planned' => 'Direncanakan',
        'in_progress' => 'Sedang Berjalan',
        'qc' => 'Quality Control',
        'revision' => 'Revisi',
        'completed' => 'Selesai',
    ];

    $statusColors = [
        'planned' => 'bg-blue-50 text-blue-700 ring-blue-200',
        'in_progress' => 'bg-emerald-50 text-emerald-700 ring-emerald-200',
        'qc' => 'bg-amber-50 text-amber-700 ring-amber-200',
        'revision' => 'bg-red-50 text-red-700 ring-red-200',
        'completed' => 'bg-green-50 text-green-700 ring-green-200',
    ];

    $statusIcons = [
        'planned' => 'calendar',
        'in_progress' => 'activity',
        'qc' => 'clipboard-check',
        'revision' => 'refresh-cw',
        'completed' => 'check-circle',
    ];

    $status = $production->status;

    $statusLabel = $statusLabels[$status] ?? 'Tidak diketahui';

    $statusColor = $statusColors[$status]
        ?? 'bg-gray-100 text-gray-700 ring-gray-200';

    // ==========================================
    // STEPPER BERDASARKAN STATUS DATABASE
    // ==========================================

    $statusSteps = [
        [
            'value' => 'planned',
            'title' => 'Direncanakan',
            'description' => 'Produksi telah dibuat',
        ],
        [
            'value' => 'in_progress',
            'title' => 'Produksi Berjalan',
            'description' => 'Proses produksi berlangsung',
        ],
        [
            'value' => 'qc',
            'title' => 'Quality Control',
            'description' => 'Pemeriksaan kualitas',
        ],
        [
            'value' => 'revision',
            'title' => 'Revisi',
            'description' => 'Perbaikan hasil produksi',
        ],
        [
            'value' => 'completed',
            'title' => 'Selesai',
            'description' => 'Produksi telah selesai',
        ],
    ];

    $currentStep = collect($statusSteps)
        ->search(fn($step) => $step['value'] === $status);

    $currentStep = $currentStep === false ? 0 : $currentStep;

    // Lingkaran progres
    $circ = 2 * M_PI * 40;
    $dash = $circ * $progress / 100;

    // Format tanggal
    $productionDate = $production->production_date
        ? $production->production_date->translatedFormat('d F Y')
        : 'Belum tersedia';

    $createdDate = $production->created_at
        ? $production->created_at->translatedFormat('d F Y, H:i')
        : 'Belum tersedia';
@endphp

<x-app-layout>

    {{-- ==========================================
    HEADER / BREADCRUMB
    =========================================== --}}
    <x-slot name="header">
        <nav class="flex items-center justify-between gap-3 text-xs text-gray-500" aria-label="Breadcrumb">

            <ol class="flex items-center gap-1.5">
                <li>
                    <a href="{{ route('dashboard') }}" class="hover:text-gray-700">
                        Dashboard
                    </a>
                </li>

                <li aria-hidden="true">/</li>

                <li>
                    <a href="{{ route('guru.productions.index') }}" class="hover:text-gray-700">
                        Produksi
                    </a>
                </li>

                <li aria-hidden="true">/</li>

                <li class="font-semibold text-gray-800">
                    {{ $code }}
                </li>
            </ol>

            <span class="hidden items-center gap-1.5 sm:inline-flex">
                <span class="size-1.5 rounded-full bg-emerald-600"></span>
                Detail Proses Produksi
            </span>

        </nav>
    </x-slot>


    {{-- ==========================================
    KONTEN UTAMA
    =========================================== --}}
    <div class="py-6">

        <div class="mx-auto max-w-7xl space-y-5 px-4 sm:px-6 lg:px-8">

            {{-- Notifikasi --}}
            @if (session('success'))
                <div class="rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                    {{ session('error') }}
                </div>
            @endif


            {{-- ==========================================
            JUDUL DAN AKSI
            =========================================== --}}
            <section class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">

                <div class="flex flex-wrap items-start justify-between gap-4">

                    <div class="min-w-0 flex-1">

                        <h1 class="text-2xl font-semibold text-gray-900">
                            {{ $code }} — Produksi {{ $product?->name ?? 'Produk tidak tersedia' }}
                        </h1>

                        <span
                            class="mt-2 inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-medium ring-1 ring-inset {{ $statusColor }}">

                            <span class="size-1.5 rounded-full bg-current"></span>

                            {{ $statusLabel }} ({{ $progress }}%)

                        </span>

                        <dl class="mt-3 flex flex-wrap items-center gap-x-6 gap-y-2 text-xs text-gray-500">

                            <div class="flex items-center gap-2">
                                <dt>ID PRODUKSI:</dt>

                                <dd class="rounded-md bg-blue-50 px-2 py-0.5 font-semibold text-blue-800">
                                    {{ $production->id }}
                                </dd>
                            </div>

                            <div class="flex items-center gap-2">
                                <dt>ID PRODUK:</dt>

                                <dd class="rounded-md bg-emerald-50 px-2 py-0.5 font-semibold text-emerald-800">
                                    {{ $product?->id ?? '-' }}
                                </dd>
                            </div>

                            <div class="flex items-center gap-2">
                                <dt>KATEGORI:</dt>

                                <dd class="font-medium text-gray-800">
                                    {{ $product?->category?->name ?? 'Belum tersedia' }}
                                </dd>
                            </div>

                        </dl>

                    </div>


                    {{-- Tombol aksi --}}
                    <div class="flex flex-wrap items-center justify-end gap-2">

                        <a href="{{ route('guru.productions.index') }}"
                            class="inline-flex items-center gap-2 rounded-lg border border-gray-200 bg-gray-50 px-3.5 py-2 text-sm font-medium text-gray-700 hover:bg-gray-100">

                            <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round">
                                <path d="M19 12H5m6-6l-6 6 6 6" />
                            </svg>

                            Kembali ke Daftar

                        </a>


                        <a href="{{ route('guru.productions.edit', $production) }}"
                            class="inline-flex items-center gap-2 rounded-lg bg-blue-50 px-3.5 py-2 text-sm font-medium text-blue-800 hover:bg-blue-100">

                            <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round">
                                <path d="M12 20h9" />
                                <path d="M16.5 3.5a2.1 2.1 0 013 3L8 18l-4 1 1-4Z" />
                            </svg>

                            Update Produksi

                        </a>

                    </div>

                </div>

            </section>


            {{-- ==========================================
            STEPPER STATUS PRODUKSI
            =========================================== --}}
            <section class="overflow-x-auto rounded-xl border border-gray-200 bg-white p-5 shadow-sm">

                <ol class="grid min-w-[650px] grid-cols-5">

                    @foreach ($statusSteps as $step)

                        @php
                            $stepIndex = $loop->index;

                            $isDone = $stepIndex < $currentStep;
                            $isCurrent = $stepIndex === $currentStep;
                            $isNext = $stepIndex > $currentStep;
                        @endphp

                        <li class="relative flex flex-col items-center px-1 text-center">

                            @unless ($loop->last)

                                <span class="absolute top-5 left-1/2 h-0.5 w-full
                                                                            {{ $isDone ? 'bg-emerald-800' : 'bg-blue-100' }}"
                                    aria-hidden="true">
                                </span>

                            @endunless


                            {{-- Lingkaran status --}}
                            <span class="relative z-10 grid size-10 place-items-center rounded-full
                                                    {{ $isDone ? 'bg-emerald-800 text-white' : '' }}
                                                    {{ $isCurrent ? 'bg-emerald-800 text-white ring-4 ring-emerald-100' : '' }}
                                                    {{ $isNext ? 'bg-blue-50 text-gray-400' : '' }}">

                                @if ($isDone || ($isCurrent && $status === 'completed'))

                                    <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"
                                        stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M5 12.5l4.5 4.5L19 7.5" />
                                    </svg>

                                @elseif ($isCurrent)

                                    <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                        stroke-linecap="round" stroke-linejoin="round">
                                        <circle cx="12" cy="12" r="9" />
                                        <path d="M12 7v5l3 2" />
                                    </svg>

                                @else

                                    <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                        stroke-linecap="round" stroke-linejoin="round">
                                        <rect x="4" y="5" width="16" height="14" rx="2" />
                                        <path d="M8 10h8M8 14h5" />
                                    </svg>

                                @endif

                            </span>


                            <p class="mt-2 text-sm font-semibold
                                                    {{ $isNext ? 'text-gray-500' : 'text-gray-900' }}">

                                {{ $step['title'] }}

                            </p>

                            <p
                                class="mt-0.5 text-xs
                                                    {{ $isCurrent ? 'rounded-full bg-emerald-50 px-2 py-0.5 font-medium text-emerald-700' : 'text-gray-500' }}">

                                {{ $step['description'] }}

                            </p>

                        </li>

                    @endforeach

                </ol>

                <p class="mt-4 border-t border-gray-100 pt-3 text-xs text-gray-500">
                    Tahapan di atas mengikuti status proses produksi yang tersimpan di database.
                </p>

            </section>


            {{-- ==========================================
            GRID UTAMA
            =========================================== --}}
            <div class="grid gap-5 lg:grid-cols-[1.35fr_1fr]">


                {{-- ==========================================
                KOLOM KIRI
                =========================================== --}}
                <div class="space-y-5">


                    {{-- ==========================================
                    PROGRES FISIK
                    =========================================== --}}
                    <section class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">

                        <div class="flex items-start gap-3">

                            <span class="grid size-9 shrink-0 place-items-center rounded-lg bg-gray-100 text-gray-600">

                                <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M4 18a8 8 0 1116 0" />
                                    <path d="M12 18l4-6" />
                                </svg>

                            </span>

                            <div>
                                <h2 class="font-semibold text-gray-900">
                                    Progres Fisik Produksi
                                </h2>

                                <p class="text-xs text-gray-500">
                                    Persentase penyelesaian berdasarkan tugas siswa
                                </p>
                            </div>

                        </div>


                        {{-- Lingkaran progres --}}
                        <div class="mt-4 flex flex-wrap items-center gap-5 rounded-xl bg-blue-50/70 p-4">

                            <div class="relative size-28 shrink-0">

                                <svg viewBox="0 0 100 100" class="size-full -rotate-90">

                                    <circle cx="50" cy="50" r="40" fill="none" stroke="#e0e7ff" stroke-width="9" />

                                    <circle cx="50" cy="50" r="40" fill="none" stroke="#166534" stroke-width="9"
                                        stroke-linecap="round"
                                        stroke-dasharray="{{ round($dash, 1) }} {{ round($circ, 1) }}" />

                                </svg>

                                <div class="absolute inset-0 grid place-items-center text-center">

                                    <div>
                                        <p class="text-2xl font-bold leading-none text-emerald-900">
                                            {{ $progress }}%
                                        </p>

                                        <p class="mt-0.5 text-[10px] font-semibold text-gray-500">
                                            TERCAPAI
                                        </p>
                                    </div>

                                </div>

                            </div>


                            <div class="min-w-48 flex-1">

                                <div class="flex flex-wrap items-baseline justify-between gap-2">

                                    <p class="text-sm font-semibold text-gray-900">
                                        Target Jumlah Produksi:
                                    </p>

                                    <p class="text-sm text-gray-500">

                                        <span class="text-xl font-bold text-gray-900">
                                            {{ number_format($production->quantity, 0, ',', '.') }}
                                        </span>

                                        Unit

                                    </p>

                                </div>


                                <div class="mt-2 h-2.5 overflow-hidden rounded-full bg-white" role="progressbar"
                                    aria-valuenow="{{ $progress }}" aria-valuemin="0" aria-valuemax="100">

                                    <div class="h-full rounded-full bg-emerald-800 transition-all"
                                        style="width: {{ $progress }}%">
                                    </div>

                                </div>


                                <div class="mt-2 flex flex-wrap justify-between gap-2 text-xs">

                                    <span class="text-gray-500">
                                        Progres: {{ $progress }}%
                                    </span>

                                    <span class="font-semibold text-emerald-700">
                                        {{ $statusLabel }}
                                    </span>

                                </div>

                            </div>

                        </div>

                        <div class="mt-4 grid grid-cols-3 gap-3">

                            <div class="rounded-lg border border-gray-100 bg-gray-50 p-3">
                                <p class="text-xs text-gray-500">Siswa Ditugaskan</p>
                                <p class="mt-1 text-xl font-bold text-gray-900">
                                    {{ $totalStudents }}
                                </p>
                            </div>

                            <div class="rounded-lg border border-gray-100 bg-gray-50 p-3">
                                <p class="text-xs text-gray-500">Siswa Selesai</p>
                                <p class="mt-1 text-xl font-bold text-emerald-700">
                                    {{ $completedStudents }}
                                </p>
                            </div>

                            <div class="rounded-lg border border-gray-100 bg-gray-50 p-3">
                                <p class="text-xs text-gray-500">Hasil Dikumpulkan</p>
                                <p class="mt-1 text-xl font-bold text-blue-700">
                                    {{ $submittedStudents }}
                                </p>
                            </div>

                        </div>
                        {{-- Ringkasan produksi --}}
                        <div class="mt-5 grid gap-3 sm:grid-cols-2">

                            <div class="rounded-lg border border-gray-100 bg-gray-50 p-4">

                                <p class="text-xs font-medium text-gray-500">
                                    Tanggal Produksi
                                </p>

                                <p class="mt-1 text-sm font-semibold text-gray-900">
                                    {{ $productionDate }}
                                </p>

                            </div>


                            <div class="rounded-lg border border-gray-100 bg-gray-50 p-4">

                                <p class="text-xs font-medium text-gray-500">
                                    Jumlah Produksi
                                </p>

                                <p class="mt-1 text-sm font-semibold text-gray-900">
                                    {{ number_format($production->quantity, 0, ',', '.') }} Unit
                                </p>

                            </div>

                        </div>


                        <div class="mt-4 rounded-lg border border-blue-100 bg-blue-50/70 p-3">

                            <p class="text-xs leading-5 text-blue-800">
                                Persentase progres dan jumlah target di atas merupakan data dari proses produksi yang
                                sedang ditampilkan.
                                Jumlah unit yang telah selesai secara aktual belum tersedia pada tabel produksi.
                            </p>

                        </div>

                    </section>



                    {{-- ==========================================
                    INFORMASI PRODUK
                    =========================================== --}}
                    <section class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">

                        <div class="flex items-center gap-3">

                            <span class="grid size-9 shrink-0 place-items-center rounded-lg bg-gray-100 text-gray-600">

                                <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M20 7l-8-4-8 4v10l8 4 8-4z" />
                                    <path d="M4 7l8 4 8-4M12 11v10" />
                                </svg>

                            </span>

                            <div>
                                <h2 class="font-semibold text-gray-900">
                                    Informasi Produk
                                </h2>

                                <p class="text-xs text-gray-500">
                                    Informasi produk yang sedang diproduksi
                                </p>
                            </div>

                        </div>


                        <dl class="mt-4 space-y-3">

                            <div class="flex items-start justify-between gap-4 border-b border-gray-100 pb-3">

                                <dt class="text-sm text-gray-500">
                                    Nama Produk
                                </dt>

                                <dd class="text-right text-sm font-semibold text-gray-900">
                                    {{ $product?->name ?? 'Belum tersedia' }}
                                </dd>

                            </div>


                            <div class="flex items-start justify-between gap-4 border-b border-gray-100 pb-3">

                                <dt class="text-sm text-gray-500">
                                    Kategori
                                </dt>

                                <dd class="text-right text-sm font-semibold text-gray-900">
                                    {{ $product?->category?->name ?? 'Belum tersedia' }}
                                </dd>

                            </div>


                            <div class="flex items-start justify-between gap-4 border-b border-gray-100 pb-3">

                                <dt class="text-sm text-gray-500">
                                    Harga Produk
                                </dt>

                                <dd class="text-right text-sm font-semibold text-gray-900">
                                    {{ $product?->price !== null
    ? 'Rp ' . number_format($product->price, 0, ',', '.')
    : 'Belum tersedia' }}
                                </dd>

                            </div>


                            <div class="flex items-start justify-between gap-4 border-b border-gray-100 pb-3">

                                <dt class="text-sm text-gray-500">
                                    Stok Produk
                                </dt>

                                <dd class="text-right text-sm font-semibold text-gray-900">
                                    {{ $product?->stock !== null
    ? number_format($product->stock, 0, ',', '.') . ' Unit'
    : 'Belum tersedia' }}
                                </dd>

                            </div>


                            <div class="border-b border-gray-100 pb-3">

                                <dt class="text-sm text-gray-500">
                                    Deskripsi Produk
                                </dt>

                                <dd class="mt-1 text-sm leading-6 text-gray-700">
                                    {{ $product?->description ?: 'Belum ada deskripsi produk.' }}
                                </dd>

                            </div>

                        </dl>

                    </section>


                    {{-- ==========================================
                    HASIL AKHIR PRODUKSI
                    ========================================== --}}
                    <section class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">

                        <div class="flex items-center gap-3">

                            <span
                                class="grid size-9 shrink-0 place-items-center rounded-lg bg-emerald-50 text-emerald-700">

                                <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                                    <path d="M14 2v6h6" />
                                    <path d="M8 13h8M8 17h8" />
                                </svg>

                            </span>

                            <div>
                                <h2 class="font-semibold text-gray-900">
                                    Hasil Akhir Produksi
                                </h2>

                                <p class="text-xs text-gray-500">
                                    Dokumentasi hasil akhir produk untuk pelanggan
                                </p>
                            </div>

                        </div>

                        @if ($production->final_result_file)

                            <div class="mt-4 rounded-xl border border-emerald-200 bg-emerald-50/70 p-4">

                                <div class="flex items-start gap-3">

                                    <span
                                        class="grid size-11 shrink-0 place-items-center rounded-lg bg-white text-emerald-700">

                                        <svg class="size-6" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                            stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                                            <path d="M14 2v6h6" />
                                            <path d="M8 13h8M8 17h5" />
                                        </svg>

                                    </span>

                                    <div class="min-w-0 flex-1">

                                        <p class="text-sm font-semibold text-emerald-900">
                                            File hasil berhasil diunggah
                                        </p>

                                        <p class="mt-1 break-all text-xs text-emerald-700">
                                            {{ basename($production->final_result_file) }}
                                        </p>

                                        <p class="mt-1 text-xs text-gray-500">
                                            File tersimpan pada dokumentasi produksi ini.
                                        </p>

                                    </div>

                                </div>

                                <div class="mt-4 flex flex-wrap gap-2">

                                    <a href="{{ asset('storage/' . $production->final_result_file) }}" target="_blank"
                                        rel="noopener noreferrer"
                                        class="inline-flex items-center gap-2 rounded-lg bg-emerald-800 px-4 py-2 text-xs font-semibold text-white transition hover:bg-emerald-900">

                                        <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M14 3h7v7" />
                                            <path d="M10 14L21 3" />
                                            <path d="M21 14v5a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5" />
                                        </svg>

                                        Lihat Hasil

                                    </a>

                                    <a href="{{ asset('storage/' . $production->final_result_file) }}" download
                                        class="inline-flex items-center gap-2 rounded-lg border border-emerald-200 bg-white px-4 py-2 text-xs font-semibold text-emerald-800 transition hover:bg-emerald-50">

                                        <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4" />
                                            <path d="m7 10 5 5 5-5" />
                                            <path d="M12 15V3" />
                                        </svg>

                                        Unduh Hasil

                                    </a>

                                </div>

                            </div>

                        @else

                            <div
                                class="mt-4 rounded-xl border border-dashed border-gray-300 bg-gray-50 px-4 py-7 text-center">

                                <svg class="mx-auto size-9 text-gray-400" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                                    <path d="M14 2v6h6" />
                                    <path d="M12 11v6M9 14h6" />
                                </svg>

                                <p class="mt-3 text-sm font-semibold text-gray-700">
                                    Hasil akhir belum diunggah
                                </p>

                                <p class="mt-1 text-xs leading-5 text-gray-500">
                                    Silakan unggah dokumentasi hasil produksi melalui halaman edit produksi.
                                </p>

                                <a href="{{ route('guru.productions.edit', $production) }}"
                                    class="mt-4 inline-flex items-center gap-2 rounded-lg bg-emerald-800 px-4 py-2 text-xs font-semibold text-white transition hover:bg-emerald-900">
                                    Unggah Hasil Akhir
                                </a>

                            </div>

                        @endif

                    </section>


                    {{-- ==========================================
                    CATATAN PRODUKSI
                    =========================================== --}}
                    <section class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">

                        <div class="flex items-center gap-3">

                            <span class="grid size-9 shrink-0 place-items-center rounded-lg bg-gray-100 text-gray-600">

                                <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M4 5h16v11H9l-5 4V5z" />
                                    <path d="M8 10h8M8 13h5" />
                                </svg>

                            </span>

                            <div>
                                <h2 class="font-semibold text-gray-900">
                                    Catatan Produksi
                                </h2>

                                <p class="text-xs text-gray-500">
                                    Catatan yang tersimpan pada proses produksi
                                </p>
                            </div>

                        </div>


                        @if ($production->notes)

                            <blockquote
                                class="mt-4 rounded-lg border-l-4 border-emerald-700 bg-emerald-50 p-4 text-sm leading-6 text-gray-700">

                                {{ $production->notes }}

                            </blockquote>

                        @else

                            <div
                                class="mt-4 rounded-lg border border-dashed border-gray-300 bg-gray-50 px-4 py-8 text-center">

                                <svg class="mx-auto size-8 text-gray-400" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="1.5">
                                    <path d="M4 5h16v11H9l-5 4V5z" />
                                    <path d="M8 10h8M8 13h5" />
                                </svg>

                                <p class="mt-2 text-sm font-medium text-gray-700">
                                    Belum ada catatan produksi
                                </p>

                                <p class="mt-1 text-xs text-gray-500">
                                    Catatan dapat ditambahkan melalui halaman edit produksi.
                                </p>

                            </div>

                        @endif

                    </section>

                </div>



                {{-- ==========================================
                KOLOM KANAN
                =========================================== --}}
                <div class="space-y-5">


                    {{-- ==========================================
                    INFORMASI PRODUKSI
                    =========================================== --}}
                    <section class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">

                        <div class="flex items-center gap-3">

                            <span class="grid size-9 shrink-0 place-items-center rounded-lg bg-gray-100 text-gray-600">

                                <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <rect x="5" y="4" width="14" height="17" rx="2" />
                                    <path d="M9 4h6v3H9zM9 12h6M9 16h4" />
                                </svg>

                            </span>

                            <h2 class="font-semibold text-gray-900">
                                Informasi Proses Produksi
                            </h2>

                        </div>


                        <dl class="mt-4 space-y-2 text-sm">


                            <div class="flex items-center justify-between gap-3 rounded-lg bg-blue-50/70 px-4 py-3">

                                <dt class="text-gray-600">
                                    Kode Produksi
                                </dt>

                                <dd class="font-semibold text-gray-900">
                                    {{ $code }}
                                </dd>

                            </div>


                            <div class="flex items-center justify-between gap-3 rounded-lg bg-blue-50/70 px-4 py-3">

                                <dt class="text-gray-600">
                                    Status Produksi
                                </dt>

                                <dd>
                                    <span
                                        class="rounded-md px-2.5 py-1 text-xs font-semibold ring-1 ring-inset {{ $statusColor }}">
                                        {{ strtoupper($statusLabel) }}
                                    </span>
                                </dd>

                            </div>


                            <div class="flex items-center justify-between gap-3 rounded-lg bg-blue-50/70 px-4 py-3">

                                <dt class="text-gray-600">
                                    Tanggal Produksi
                                </dt>

                                <dd class="text-right font-semibold text-gray-900">
                                    {{ $productionDate }}
                                </dd>

                            </div>


                            <div class="flex items-center justify-between gap-3 rounded-lg bg-blue-50/70 px-4 py-3">

                                <dt class="text-gray-600">
                                    Jumlah Produksi
                                </dt>

                                <dd class="font-semibold text-gray-900">
                                    {{ number_format($production->quantity, 0, ',', '.') }} Unit
                                </dd>

                            </div>


                            <div class="flex items-center justify-between gap-3 rounded-lg bg-blue-50/70 px-4 py-3">

                                <dt class="text-gray-600">
                                    Progres
                                </dt>

                                <dd class="font-semibold text-emerald-800">
                                    {{ $progress }}%
                                </dd>

                            </div>


                            <div class="flex items-center justify-between gap-3 rounded-lg bg-blue-50/70 px-4 py-3">

                                <dt class="text-gray-600">
                                    Dibuat Pada
                                </dt>

                                <dd class="text-right font-semibold text-gray-900">
                                    {{ $createdDate }}
                                </dd>

                            </div>

                        </dl>

                    </section>



                    {{-- ==========================================
                    GURU PENANGGUNG JAWAB
                    =========================================== --}}
                    <section class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">

                        <div class="flex items-center gap-3">

                            <span class="grid size-9 shrink-0 place-items-center rounded-lg bg-gray-100 text-gray-600">

                                <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <circle cx="12" cy="8" r="4" />
                                    <path d="M4 21v-2a8 8 0 0116 0v2" />
                                </svg>

                            </span>

                            <div>
                                <h2 class="font-semibold text-gray-900">
                                    Guru Penanggung Jawab
                                </h2>

                                <p class="text-xs text-gray-500">
                                    Guru yang membuat proses produksi
                                </p>
                            </div>

                        </div>


                        <div class="mt-4 rounded-lg bg-blue-50/70 p-4">

                            <div class="flex items-center gap-3">

                                <span
                                    class="grid size-12 shrink-0 place-items-center rounded-full bg-emerald-800 text-lg font-bold text-white">

                                    {{ $guru?->name
    ? strtoupper(substr($guru->name, 0, 1))
    : '?' }}

                                </span>

                                <div class="min-w-0">

                                    <p class="truncate text-sm font-semibold text-gray-900">
                                        {{ $guru?->name ?? 'Belum tersedia' }}
                                    </p>

                                    <p class="mt-0.5 text-xs text-gray-500">
                                        Guru Penanggung Jawab
                                    </p>

                                </div>

                            </div>

                        </div>


                        <div class="mt-4 rounded-lg border border-gray-100 p-3">

                            <p class="text-xs leading-5 text-gray-600">
                                Guru penanggung jawab diambil dari akun pengguna yang tercatat pada kolom
                                <span class="font-semibold">guru_id</span>
                                di tabel produksi.
                            </p>

                        </div>

                    </section>



                    {{-- ==========================================
                    RINGKASAN STATUS
                    =========================================== --}}
                    <section class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">

                        <div class="flex items-center gap-3">

                            <span class="grid size-9 shrink-0 place-items-center rounded-lg bg-gray-100 text-gray-600">

                                <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M3 3v18h18" />
                                    <path d="M18 17V9M13 17V5M8 17v-3" />
                                </svg>

                            </span>

                            <h2 class="font-semibold text-gray-900">
                                Ringkasan Progres
                            </h2>

                        </div>


                        <div class="mt-4 grid grid-cols-2 gap-3">

                            <div class="rounded-lg bg-blue-50/70 p-3">

                                <p class="text-xs text-gray-500">
                                    Target Produksi
                                </p>

                                <p class="mt-1 text-xl font-bold text-gray-900">
                                    {{ number_format($production->quantity, 0, ',', '.') }}
                                </p>

                                <p class="text-[11px] text-gray-500">
                                    Unit
                                </p>

                            </div>


                            <div class="rounded-lg bg-emerald-50 p-3">

                                <p class="text-xs text-gray-500">
                                    Progres
                                </p>

                                <p class="mt-1 text-xl font-bold text-emerald-900">
                                    {{ $progress }}%
                                </p>

                                <p class="text-[11px] text-gray-500">
                                    Penyelesaian
                                </p>

                            </div>

                        </div>


                        <div class="mt-4">

                            <div class="mb-2 flex items-center justify-between">

                                <p class="text-xs font-medium text-gray-600">
                                    Status keseluruhan
                                </p>

                                <p class="text-xs font-semibold text-emerald-800">
                                    {{ $statusLabel }}
                                </p>

                            </div>

                            <div class="h-2 overflow-hidden rounded-full bg-gray-100">

                                <div class="h-full rounded-full bg-emerald-800 transition-all"
                                    style="width: {{ $progress }}%">
                                </div>

                            </div>

                        </div>

                    </section>



                    {{-- ==========================================
                    AKSI HAPUS PRODUKSI
                    =========================================== --}}
                    <form action="{{ route('guru.productions.destroy', $production) }}" method="POST"
                        onsubmit="return confirm('Apakah kamu yakin ingin menghapus data proses produksi ini?')"
                        class="text-right">

                        @csrf
                        @method('DELETE')

                        <button type="submit" class="text-xs font-medium text-red-600 hover:underline">

                            Hapus proses produksi ini

                        </button>

                    </form>

                </div>

            </div>

        </div>

    </div>

</x-app-layout>