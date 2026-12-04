
<x-app-layout>
    @php
        $pageQualityControls = $qualityControls->getCollection();

        $totalQc = $qualityControls->total();
        $pendingCount = $pageQualityControls->where('status', 'pending')->count();
        $passedCount = $pageQualityControls->where('status', 'passed')->count();
        $revisionCount = $pageQualityControls->where('status', 'revision')->count();

        $statusOptions = [
            'pending' => 'Menunggu QC',
            'passed' => 'Lulus',
            'revision' => 'Revisi',
        ];
    @endphp

    <div class="min-h-screen">
        <div class="mx-auto w-full max-w-[1600px] px-4 pt-0 pb-6 sm:px-6 lg:px-8">

            {{-- HEADER --}}
            <div class="mb-6 flex flex-col justify-between gap-5 xl:flex-row xl:items-center">
                <div class="min-w-0">
                    <div class="mb-2 flex flex-wrap items-center gap-2">
                        <div class="flex items-center gap-2 text-[11px] font-medium text-gray-400">
                            <a href="{{ route('guru.dashboard') }}" class="transition hover:text-[#25764C]">
                                Dashboard
                            </a>

                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                class="size-3">
                                <path d="m9 18 6-6-6-6" />
                            </svg>

                            <span class="font-semibold text-[#25764C]">Quality Control</span>
                        </div>
                    </div>

                    <div class="flex flex-wrap items-center gap-3">
                        <h1 class="text-2xl font-extrabold tracking-tight text-[#202532] sm:text-3xl">
                            Quality Control
                        </h1>

                        <span class="inline-flex items-center gap-1.5 rounded-full bg-green-100 px-3 py-1 text-[10px] font-bold text-[#25764C]">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                                class="size-3.5">
                                <path d="m12 3 8 4v5c0 5-3.4 8-8 9-4.6-1-8-4-8-9V7l8-4Z" />
                                <path d="m9 12 2 2 4-4" />
                            </svg>
                            Standar Industri
                        </span>
                    </div>

                    <p class="mt-1 max-w-2xl text-xs leading-relaxed text-gray-500 sm:text-sm">
                        Validasi hasil produksi Teaching Factory sebelum proses distribusi
                        dan serah terima kepada pihak terkait.
                    </p>
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    <details class="relative">
                        <summary class="flex cursor-pointer list-none items-center gap-2 rounded-xl border border-gray-200 bg-white px-4 py-3 text-xs font-semibold text-gray-700 shadow-sm transition hover:bg-gray-50">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" class="size-4 text-gray-500">
                                <path d="M4 21v-7M4 10V3M12 21v-9M12 8V3M20 21v-5M20 12V3" />
                                <path d="M2 14h4M10 8h4M18 16h4" />
                            </svg>
                            Parameter Nilai
                        </summary>
                        <div class="absolute right-0 z-30 mt-2 w-72 rounded-xl border border-gray-200 bg-white p-4 text-xs shadow-xl">
                            <h3 class="font-bold text-gray-900">Parameter Keputusan QC</h3>
                            <p class="mt-2 leading-5 text-gray-600">Penilaian QC menggunakan dua hasil keputusan:</p>
                            <div class="mt-3 space-y-2">
                                <div class="rounded-lg bg-emerald-50 p-3">
                                    <p class="font-bold text-emerald-800">Lulus</p>
                                    <p class="mt-1 leading-5 text-emerald-700">Hasil produksi memenuhi standar pemeriksaan dan dapat dilanjutkan.</p>
                                </div>
                                <div class="rounded-lg bg-amber-50 p-3">
                                    <p class="font-bold text-amber-800">Revisi</p>
                                    <p class="mt-1 leading-5 text-amber-700">Hasil produksi perlu diperbaiki sebelum dinyatakan memenuhi standar.</p>
                                </div>
                            </div>
                            <p class="mt-3 text-[11px] text-gray-500">Status Pending berarti pemeriksaan belum diputuskan.</p>
                        </div>
                    </details>

                    <a href="{{ route('guru.quality-controls.create') }}"
                        class="inline-flex items-center justify-center gap-2 rounded-xl bg-[#25764C] px-5 py-3 text-xs font-bold text-white shadow-sm transition hover:bg-[#1e633f]">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                            class="size-4">
                            <path d="M12 5v14M5 12h14" />
                        </svg>
                        Mulai Quality Control
                    </a>
                </div>
            </div>

            {{-- SUCCESS MESSAGE --}}
            @if (session('success'))
                <div class="mb-5 flex items-start gap-3 rounded-xl border border-green-200 bg-green-50 p-4">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                        class="mt-0.5 size-5 shrink-0 text-green-600">
                        <circle cx="12" cy="12" r="10" />
                        <path d="m8 12 3 3 5-6" />
                    </svg>
                    <p class="text-sm font-medium text-green-700">
                        {{ session('success') }}
                    </p>
                </div>
            @endif

            {{-- STATISTICS --}}
            <div class="mb-5 grid grid-cols-1 gap-3 sm:grid-cols-2 xl:grid-cols-4">

                {{-- TOTAL QC --}}
                <div class="relative overflow-hidden rounded-2xl border border-gray-100 bg-white p-4 shadow-sm">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <p class="text-[10px] font-bold uppercase tracking-wider text-gray-500">
                                Total QC
                            </p>
                            <div class="mt-2 flex items-baseline gap-1.5">
                                <span class="text-3xl font-extrabold tracking-tight text-[#202532]">
                                    {{ $totalQc }}
                                </span>
                                <span class="text-xs font-medium text-gray-400">Pemeriksaan</span>
                            </div>
                        </div>

                        <div class="flex size-11 items-center justify-center rounded-xl bg-blue-50 text-blue-600">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                                class="size-5">
                                <rect x="4" y="3" width="16" height="18" rx="2" />
                                <path d="M9 3.5h6M8 9h8M8 13h8M8 17h5" />
                            </svg>
                        </div>
                    </div>

                    <div class="mt-4 flex items-center justify-between border-t border-gray-100 pt-3">
                        <span class="text-[10px] text-gray-400">Seluruh riwayat pemeriksaan</span>
                        <span class="text-[10px] font-bold text-blue-600">Data QC</span>
                    </div>
                    <div class="absolute bottom-0 left-0 h-1 w-full bg-blue-500"></div>
                </div>

                {{-- PENDING --}}
                <div class="relative overflow-hidden rounded-2xl border border-gray-100 bg-white p-4 shadow-sm">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <p class="text-[10px] font-bold uppercase tracking-wider text-gray-500">
                                Menunggu QC
                            </p>
                            <div class="mt-2 flex items-baseline gap-1.5">
                                <span class="text-3xl font-extrabold tracking-tight text-blue-700">
                                    {{ $pendingCount }}
                                </span>
                                <span class="text-xs font-medium text-gray-400">Batch</span>
                            </div>
                        </div>

                        <div class="flex size-11 items-center justify-center rounded-xl bg-indigo-50 text-indigo-600">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                                class="size-5">
                                <circle cx="12" cy="12" r="9" />
                                <path d="M12 7v5l3 2" />
                            </svg>
                        </div>
                    </div>

                    <div class="mt-4 flex items-center justify-between border-t border-gray-100 pt-3">
                        <span class="text-[10px] text-gray-400">Pada halaman ini</span>
                        <span class="text-[10px] font-bold text-blue-600">Perlu diperiksa</span>
                    </div>
                    <div class="absolute bottom-0 left-0 h-1 w-full bg-blue-500"></div>
                </div>

                {{-- PASSED --}}
                <div class="relative overflow-hidden rounded-2xl border border-gray-100 bg-white p-4 shadow-sm">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <p class="text-[10px] font-bold uppercase tracking-wider text-gray-500">
                                Lulus Standar
                            </p>
                            <div class="mt-2 flex items-baseline gap-1.5">
                                <span class="text-3xl font-extrabold tracking-tight text-green-700">
                                    {{ $passedCount }}
                                </span>
                                <span class="text-xs font-medium text-gray-400">Batch</span>
                            </div>
                        </div>

                        <div class="flex size-11 items-center justify-center rounded-xl bg-green-50 text-green-600">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                                class="size-5">
                                <path d="m12 3 8 4v5c0 5-3.4 8-8 9-4.6-1-8-4-8-9V7l8-4Z" />
                                <path d="m9 12 2 2 4-4" />
                            </svg>
                        </div>
                    </div>

                    <div class="mt-4 flex items-center justify-between border-t border-gray-100 pt-3">
                        <span class="text-[10px] text-gray-400">Pada halaman ini</span>
                        <span class="text-[10px] font-bold text-green-600">Lolos pemeriksaan</span>
                    </div>
                    <div class="absolute bottom-0 left-0 h-1 w-full bg-green-500"></div>
                </div>

                {{-- REVISION --}}
                <div class="relative overflow-hidden rounded-2xl border border-gray-100 bg-white p-4 shadow-sm">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <p class="text-[10px] font-bold uppercase tracking-wider text-gray-500">
                                Perlu Revisi
                            </p>
                            <div class="mt-2 flex items-baseline gap-1.5">
                                <span class="text-3xl font-extrabold tracking-tight text-red-600">
                                    {{ $revisionCount }}
                                </span>
                                <span class="text-xs font-medium text-gray-400">Batch</span>
                            </div>
                        </div>

                        <div class="flex size-11 items-center justify-center rounded-xl bg-red-50 text-red-600">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                                class="size-5">
                                <path d="M20 7v5h-5M4 17v-5h5" />
                                <path d="M5.6 9a7 7 0 0 1 12-2L20 12M4 12l2.4 5a7 7 0 0 0 12-2" />
                            </svg>
                        </div>
                    </div>

                    <div class="mt-4 flex items-center justify-between border-t border-gray-100 pt-3">
                        <span class="text-[10px] text-gray-400">Pada halaman ini</span>
                        <span class="text-[10px] font-bold text-red-600">Perlu perbaikan</span>
                    </div>
                    <div class="absolute bottom-0 left-0 h-1 w-full bg-red-500"></div>
                </div>
            </div>

            {{-- STATUS FILTER TABS --}}
            <div class="mb-4 rounded-2xl border border-blue-100 bg-[#f0f4ff] p-3">
                <div class="flex flex-wrap items-center gap-2">

                    <button type="button" data-status-filter="all"
                        class="qc-filter inline-flex items-center gap-2 rounded-lg border border-green-200 bg-white px-3 py-2 text-[10px] font-bold text-[#25764C] shadow-sm">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                            class="size-3.5">
                            <rect x="3" y="4" width="18" height="16" rx="2" />
                            <path d="M8 9h8M8 13h8M8 17h4" />
                        </svg>
                        Semua QC
                    </button>

                    <button type="button" data-status-filter="pending"
                        class="qc-filter inline-flex items-center gap-2 rounded-lg px-3 py-2 text-[10px] font-medium text-gray-600 transition hover:bg-white">
                        <span class="size-2 rounded-full bg-blue-500"></span>
                        Menunggu QC
                    </button>

                    <button type="button" data-status-filter="passed"
                        class="qc-filter inline-flex items-center gap-2 rounded-lg px-3 py-2 text-[10px] font-medium text-gray-600 transition hover:bg-white">
                        <span class="size-2 rounded-full bg-green-500"></span>
                        Lulus Standar
                    </button>

                    <button type="button" data-status-filter="revision"
                        class="qc-filter inline-flex items-center gap-2 rounded-lg px-3 py-2 text-[10px] font-medium text-gray-600 transition hover:bg-white">
                        <span class="size-2 rounded-full bg-red-500"></span>
                        Perlu Revisi
                    </button>

                    <div class="ml-auto flex items-center gap-2 px-2 py-1 text-[10px] text-gray-500">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                            class="size-3.5">
                            <circle cx="12" cy="12" r="9" />
                            <path d="M12 11v5M12 8h.01" />
                        </svg>
                        <span>Ringkasan status QC</span>
                    </div>
                </div>
            </div>

            {{-- TABLE CONTAINER --}}
            <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">

                {{-- TABLE TOOLBAR --}}
                <div class="border-b border-gray-100 p-4 sm:p-5">
                    <div class="flex flex-col gap-3 xl:flex-row xl:items-center xl:justify-between">

                        <div class="flex min-w-0 flex-1 flex-col gap-2 sm:flex-row">
                            {{-- SEARCH --}}
                            <div class="relative min-w-0 flex-1 xl:max-w-md">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                                    class="pointer-events-none absolute left-3 top-1/2 size-4 -translate-y-1/2 text-gray-400">
                                    <circle cx="11" cy="11" r="8" />
                                    <path d="m21 21-4.35-4.35" />
                                </svg>

                                <input id="qcSearch" type="text"
                                    placeholder="Cari ID QC, produksi, produk, siswa..."
                                    class="w-full rounded-xl border border-gray-200 bg-[#f8f9fc] py-2.5 pl-10 pr-4 text-xs outline-none transition focus:border-[#25764C] focus:bg-white focus:ring-2 focus:ring-[#25764C]/10">
                            </div>

                            {{-- STATUS SELECT --}}
                            <div class="relative">
                                <select id="qcStatusSelect"
                                    class="w-full appearance-none rounded-xl border border-gray-200 bg-[#f8f9fc] px-3 py-2.5 pr-8 text-xs text-gray-600 outline-none transition focus:border-[#25764C] sm:w-auto">
                                    <option value="all">Status: Semua</option>
                                    <option value="pending">Menunggu QC</option>
                                    <option value="passed">Lulus</option>
                                    <option value="revision">Revisi</option>
                                </select>

                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                    class="pointer-events-none absolute right-3 top-1/2 size-3.5 -translate-y-1/2 text-gray-400">
                                    <path d="m6 9 6 6 6-6" />
                                </svg>
                            </div>
                        </div>

                        <div class="flex flex-wrap items-center gap-2">
                            <span class="inline-flex items-center gap-2 rounded-lg bg-gray-50 px-3 py-2 text-[10px] font-medium text-gray-500">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                                    class="size-3.5">
                                    <rect x="3" y="4" width="18" height="16" rx="2" />
                                    <path d="M8 2v4M16 2v4M3 10h18" />
                                </svg>
                                Data Pemeriksaan
                            </span>

                            <button type="button" id="resetQcFilter"
                                class="inline-flex items-center gap-1.5 rounded-lg px-3 py-2 text-[10px] font-semibold text-gray-500 transition hover:bg-gray-100 hover:text-[#25764C]">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                                    class="size-3.5">
                                    <path d="M3 12a9 9 0 1 0 2.6-6.4L3 8" />
                                    <path d="M3 3v5h5" />
                                </svg>
                                Reset Filter
                            </button>
                        </div>
                    </div>

                    <div class="mt-3 flex flex-wrap items-center justify-between gap-2">
                        <p class="text-[10px] text-gray-400">
                            Filter aktif:
                            <span id="activeFilterLabel" class="font-bold text-[#25764C]">Semua QC</span>
                        </p>

                        <p class="text-[10px] text-gray-400">
                            Menampilkan data pemeriksaan QC
                        </p>
                    </div>
                </div>

                {{-- TABLE --}}
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[1050px] text-left">
                        <thead class="border-b border-gray-100 bg-[#f8faff]">
                            <tr class="text-[10px] font-bold uppercase tracking-wider text-gray-500">
                                <th class="w-14 px-4 py-4 text-center">No</th>
                                <th class="px-4 py-4">ID QC</th>
                                <th class="px-4 py-4">Produksi</th>
                                <th class="px-4 py-4">Produk & Spesifikasi</th>
                                <th class="px-4 py-4">Siswa / Tugas</th>
                                <th class="px-4 py-4">Tanggal QC</th>
                                <th class="px-4 py-4">Status</th>
                                <th class="px-4 py-4">Guru QC</th>
                                <th class="px-4 py-4 text-right">Aksi</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-100">
                            @forelse ($qualityControls as $index => $qualityControl)
                                @php
                                    $status = $qualityControl->status ?? 'pending';

                                    $statusLabel = $statusOptions[$status] ?? ucfirst($status);

                                    $statusClasses = match ($status) {
                                        'passed' => 'bg-green-100 text-green-700',
                                        'revision' => 'bg-red-100 text-red-700',
                                        default => 'bg-blue-100 text-blue-700',
                                    };

                                    $statusDot = match ($status) {
                                        'passed' => 'bg-green-500',
                                        'revision' => 'bg-red-500',
                                        default => 'bg-blue-500',
                                    };

                                    $production = $qualityControl->production;
                                    $productName = $production->product->name ?? 'Produk';
                                    $productionId = $production->id ?? '-';
                                    $studentName = $qualityControl->productionStudent->student->name ?? 'Belum ditentukan';
                                    $taskName = $qualityControl->productionStudent->task ?? 'QC produksi';
                                    $checkerName = $qualityControl->checkedBy->name ?? '-';

                                    $searchText = strtolower(
                                        'QC-' . str_pad($qualityControl->id, 4, '0', STR_PAD_LEFT) . ' ' .
                                        'Produksi ' . $productionId . ' ' .
                                        $productName . ' ' .
                                        $studentName . ' ' .
                                        $taskName . ' ' .
                                        $checkerName
                                    );
                                @endphp

                                <tr class="qc-row transition hover:bg-[#f8faff]"
                                    data-status="{{ $status }}"
                                    data-search="{{ $searchText }}">

                                    {{-- NUMBER --}}
                                    <td class="px-4 py-4 text-center">
                                        <span class="text-[10px] font-medium text-gray-400">
                                            {{ $qualityControls->firstItem() + $index }}
                                        </span>
                                    </td>

                                    {{-- QC ID --}}
                                    <td class="px-4 py-4">
                                        <div class="flex items-center gap-2">
                                            <div class="flex size-8 shrink-0 items-center justify-center rounded-lg bg-[#eaf5ee] text-[#25764C]">
                                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                    stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                                                    class="size-4">
                                                    <path d="M8 3h8l4 4v14H4V3h4Z" />
                                                    <path d="M8 3v5h8V3M8 13h8M8 17h5" />
                                                </svg>
                                            </div>

                                            <div>
                                                <p class="text-[11px] font-bold text-[#202532]">
                                                    QC-{{ str_pad($qualityControl->id, 4, '0', STR_PAD_LEFT) }}
                                                </p>
                                                <p class="mt-0.5 text-[9px] text-gray-400">
                                                    Pemeriksaan
                                                </p>
                                            </div>
                                        </div>
                                    </td>

                                    {{-- PRODUCTION --}}
                                    <td class="px-4 py-4">
                                        <p class="text-xs font-bold text-[#202532]">
                                            PRD-{{ str_pad($productionId, 3, '0', STR_PAD_LEFT) }}
                                        </p>
                                        <p class="mt-1 text-[10px] text-gray-400">
                                            {{ $production ? 'Produksi #' . $production->id : 'Produksi lama' }}
                                        </p>
                                    </td>

                                    {{-- PRODUCT --}}
                                    <td class="px-4 py-4">
                                        <p class="max-w-[190px] text-xs font-semibold leading-relaxed text-[#202532]">
                                            {{ $productName }}
                                        </p>
                                        <p class="mt-1 text-[10px] text-gray-400">
                                            Qty: {{ $production->quantity ?? '-' }} unit
                                        </p>
                                    </td>

                                    {{-- STUDENT --}}
                                    <td class="px-4 py-4">
                                        @if ($qualityControl->productionStudent)
                                            <div class="flex min-w-[145px] items-center gap-2">
                                                <div class="flex size-8 shrink-0 items-center justify-center rounded-full bg-blue-50 text-[10px] font-bold text-blue-700">
                                                    {{ strtoupper(substr($studentName, 0, 1)) }}
                                                </div>

                                                <div class="min-w-0">
                                                    <p class="max-w-[150px] truncate text-xs font-semibold text-[#202532]">
                                                        {{ $studentName }}
                                                    </p>
                                                    <p class="mt-0.5 max-w-[150px] truncate text-[10px] text-gray-400">
                                                        {{ $taskName }}
                                                    </p>
                                                </div>
                                            </div>
                                        @else
                                            <span class="text-[10px] italic text-gray-400">
                                                QC produksi lama
                                            </span>
                                        @endif
                                    </td>

                                    {{-- DATE --}}
                                    <td class="px-4 py-4">
                                        @if ($qualityControl->checked_at)
                                            <p class="text-xs font-semibold text-[#202532]">
                                                {{ $qualityControl->checked_at->format('d M Y') }}
                                            </p>
                                            <p class="mt-1 text-[10px] text-gray-400">
                                                {{ $qualityControl->checked_at->format('H:i') }} WIB
                                            </p>
                                        @else
                                            <p class="text-[10px] text-gray-400">
                                                Belum diperiksa
                                            </p>
                                        @endif
                                    </td>

                                    {{-- STATUS --}}
                                    <td class="px-4 py-4">
                                        <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1.5 text-[10px] font-bold {{ $statusClasses }}">
                                            <span class="size-1.5 rounded-full {{ $statusDot }}"></span>
                                            {{ $statusLabel }}
                                        </span>
                                    </td>

                                    {{-- CHECKER --}}
                                    <td class="px-4 py-4">
                                        <div class="flex min-w-[130px] items-center gap-2">
                                            <div class="flex size-8 shrink-0 items-center justify-center rounded-full bg-[#e4f3e9] text-[10px] font-bold text-[#25764C]">
                                                {{ strtoupper(substr($checkerName, 0, 1)) }}
                                            </div>

                                            <div class="min-w-0">
                                                <p class="max-w-[130px] truncate text-xs font-semibold text-[#202532]">
                                                    {{ $checkerName }}
                                                </p>
                                                <p class="mt-0.5 text-[9px] text-gray-400">
                                                    Guru QC
                                                </p>
                                            </div>
                                        </div>
                                    </td>

                                    {{-- ACTION --}}
                                    <td class="px-4 py-4 text-right">
                                        <a href="{{ route('guru.quality-controls.show', $qualityControl) }}"
                                            class="inline-flex items-center gap-1.5 rounded-lg border border-gray-200 bg-white px-3 py-2 text-[10px] font-bold text-[#25764C] transition hover:border-green-200 hover:bg-green-50">
                                            Detail
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                class="size-3.5">
                                                <path d="M5 12h14M13 6l6 6-6 6" />
                                            </svg>
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="9" class="px-6 py-16 text-center">
                                        <div class="mx-auto flex size-14 items-center justify-center rounded-2xl bg-gray-100 text-gray-400">
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"
                                                class="size-7">
                                                <rect x="4" y="3" width="16" height="18" rx="2" />
                                                <path d="M8 8h8M8 12h8M8 16h4" />
                                            </svg>
                                        </div>

                                        <p class="mt-4 text-sm font-bold text-[#202532]">
                                            Belum ada data Quality Control
                                        </p>

                                        <p class="mt-1 text-xs text-gray-500">
                                            Tambahkan pemeriksaan kualitas pada hasil produksi.
                                        </p>

                                        <a href="{{ route('guru.quality-controls.create') }}"
                                            class="mt-4 inline-flex items-center gap-2 rounded-lg bg-[#25764C] px-4 py-2.5 text-xs font-bold text-white transition hover:bg-[#1e633f]">
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                class="size-4">
                                                <path d="M12 5v14M5 12h14" />
                                            </svg>
                                            Tambah Pemeriksaan QC
                                        </a>
                                    </td>
                                </tr>
                            @endforelse

                            {{-- CLIENT SIDE EMPTY RESULT --}}
                            <tr id="qcNoResult" class="hidden">
                                <td colspan="9" class="px-6 py-12 text-center">
                                    <p class="text-sm font-semibold text-gray-700">
                                        Data tidak ditemukan
                                    </p>
                                    <p class="mt-1 text-xs text-gray-400">
                                        Coba ubah kata kunci atau filter status.
                                    </p>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                {{-- TABLE FOOTER --}}
                <div class="flex flex-col justify-between gap-3 border-t border-gray-100 px-4 py-4 sm:flex-row sm:items-center sm:px-5">
                    <p id="qcResultCount" class="text-[10px] text-gray-500">
                        Menampilkan {{ $qualityControls->count() }} dari {{ $qualityControls->total() }} pemeriksaan QC
                    </p>

                    @if ($qualityControls->hasPages())
                        <div class="text-xs">
                            {{ $qualityControls->links() }}
                        </div>
                    @endif
                </div>
            </div>

            {{-- BOTTOM INFORMATION --}}
            <div class="mt-5 grid grid-cols-1 gap-4 xl:grid-cols-3">

                {{-- QUALITY VALIDATION INFO --}}
                <div class="rounded-2xl border border-blue-100 bg-[#eef4ff] p-5 xl:col-span-2">
                    <div class="flex items-start gap-3">
                        <div class="flex size-10 shrink-0 items-center justify-center rounded-xl bg-white text-blue-700 shadow-sm">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                                class="size-5">
                                <path d="m12 3 8 4v5c0 5-3.4 8-8 9-4.6-1-8-4-8-9V7l8-4Z" />
                                <path d="m9 12 2 2 4-4" />
                            </svg>
                        </div>

                        <div class="min-w-0">
                            <div class="flex flex-wrap items-center gap-2">
                                <h3 class="text-sm font-extrabold text-[#202532]">
                                    Alur Validasi Mutu Teaching Factory
                                </h3>
                                <span class="rounded-full bg-green-100 px-2 py-1 text-[9px] font-bold text-[#25764C]">
                                    SOP Quality Control
                                </span>
                            </div>

                            <p class="mt-2 max-w-3xl text-[11px] leading-relaxed text-gray-600">
                                Hasil produksi perlu melalui pemeriksaan kualitas sebelum dinyatakan
                                siap untuk didistribusikan. Guru dapat memeriksa hasil produksi,
                                memberikan keputusan lulus, atau meminta revisi jika masih ditemukan
                                ketidaksesuaian.
                            </p>

                            <div class="mt-4 flex flex-wrap gap-x-4 gap-y-2">
                                <span class="inline-flex items-center gap-1.5 text-[10px] font-medium text-gray-600">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                                        class="size-3.5 text-[#25764C]">
                                        <path d="m5 12 4 4L19 6" />
                                    </svg>
                                    Pemeriksaan hasil produksi
                                </span>

                                <span class="inline-flex items-center gap-1.5 text-[10px] font-medium text-gray-600">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                                        class="size-3.5 text-[#25764C]">
                                        <path d="m5 12 4 4L19 6" />
                                    </svg>
                                    Penilaian kualitas
                                </span>

                                <span class="inline-flex items-center gap-1.5 text-[10px] font-medium text-gray-600">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                                        class="size-3.5 text-[#25764C]">
                                        <path d="m5 12 4 4L19 6" />
                                    </svg>
                                    Evaluasi dan revisi
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- STATUS GUIDE --}}
                <div class="rounded-2xl border border-gray-100 bg-white p-5 shadow-sm">
                    <h3 class="text-xs font-extrabold text-[#202532]">
                        Panduan Status QC
                    </h3>

                    <div class="mt-4 space-y-3">
                        <div class="flex items-center justify-between gap-2">
                            <span class="inline-flex items-center gap-2 text-[10px] font-medium text-gray-600">
                                <span class="size-2 rounded-full bg-blue-500"></span>
                                Menunggu QC
                            </span>
                            <span class="text-[10px] text-gray-400">Belum diperiksa</span>
                        </div>

                        <div class="flex items-center justify-between gap-2">
                            <span class="inline-flex items-center gap-2 text-[10px] font-medium text-gray-600">
                                <span class="size-2 rounded-full bg-green-500"></span>
                                Lulus
                            </span>
                            <span class="text-[10px] text-gray-400">Memenuhi standar</span>
                        </div>

                        <div class="flex items-center justify-between gap-2">
                            <span class="inline-flex items-center gap-2 text-[10px] font-medium text-gray-600">
                                <span class="size-2 rounded-full bg-red-500"></span>
                                Revisi
                            </span>
                            <span class="text-[10px] text-gray-400">Perlu perbaikan</span>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

    {{-- TABLE FILTER INTERACTION --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const searchInput = document.getElementById('qcSearch');
            const statusSelect = document.getElementById('qcStatusSelect');
            const filterButtons = document.querySelectorAll('.qc-filter');
            const resetButton = document.getElementById('resetQcFilter');
            const rows = document.querySelectorAll('.qc-row');
            const noResult = document.getElementById('qcNoResult');
            const resultCount = document.getElementById('qcResultCount');
            const activeFilterLabel = document.getElementById('activeFilterLabel');

            const statusLabels = {
                all: 'Semua QC',
                pending: 'Menunggu QC',
                passed: 'Lulus Standar',
                revision: 'Perlu Revisi'
            };

            let activeStatus = 'all';

            function updateFilter() {
                const keyword = searchInput.value.toLowerCase().trim();
                let visibleCount = 0;

                rows.forEach(function (row) {
                    const rowStatus = row.dataset.status;
                    const rowSearch = row.dataset.search || '';

                    const matchesStatus =
                        activeStatus === 'all' || rowStatus === activeStatus;

                    const matchesSearch =
                        keyword === '' || rowSearch.includes(keyword);

                    const isVisible = matchesStatus && matchesSearch;

                    row.classList.toggle('hidden', !isVisible);

                    if (isVisible) {
                        visibleCount++;
                    }
                });

                noResult.classList.toggle('hidden', visibleCount !== 0);

                resultCount.textContent =
                    'Menampilkan ' + visibleCount + ' dari ' + rows.length +
                    ' pemeriksaan pada halaman ini';

                activeFilterLabel.textContent = statusLabels[activeStatus];

                filterButtons.forEach(function (button) {
                    const isActive = button.dataset.statusFilter === activeStatus;

                    button.classList.toggle('bg-white', isActive);
                    button.classList.toggle('shadow-sm', isActive);
                    button.classList.toggle('font-bold', isActive);
                    button.classList.toggle('text-[#25764C]', isActive);
                    button.classList.toggle('border', isActive);
                    button.classList.toggle('border-green-200', isActive);

                    if (!isActive) {
                        button.classList.remove('bg-white', 'shadow-sm', 'font-bold', 'text-[#25764C]', 'border', 'border-green-200');
                        button.classList.add('text-gray-600', 'font-medium');
                    }
                });
            }

            filterButtons.forEach(function (button) {
                button.addEventListener('click', function () {
                    activeStatus = this.dataset.statusFilter;
                    statusSelect.value = activeStatus;
                    updateFilter();
                });
            });

            searchInput.addEventListener('input', updateFilter);

            statusSelect.addEventListener('change', function () {
                activeStatus = this.value;
                updateFilter();
            });

            resetButton.addEventListener('click', function () {
                searchInput.value = '';
                statusSelect.value = 'all';
                activeStatus = 'all';
                updateFilter();
            });

            updateFilter();
        });
    </script>
</x-app-layout>
