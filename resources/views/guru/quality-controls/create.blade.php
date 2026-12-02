<x-app-layout>
    @php
        $initialStatus = old('status', 'pending');

        $statusOptions = [
            'pending' => 'Menunggu Pemeriksaan',
            'passed' => 'Lulus Standar',
            'revision' => 'Perlu Revisi',
        ];

        $productionData = $productions->map(function ($production) {
            return [
                'id' => $production->id,
                'product' => $production->product->name ?? 'Produk',
                'quantity' => $production->quantity,
                'students' => $production->productionStudents->map(function ($assignment) {
                    return [
                        'id' => $assignment->id,
                        'name' => $assignment->student->name ?? 'Siswa',
                        'task' => $assignment->task,
                    ];
                })->values(),
            ];
        })->values();

        $selectedProduction = $productions->firstWhere(
            'id',
            old('production_id')
        );
    @endphp

    <div class="-mt-6 min-h-screen bg-[#f6f8fc]">
        <div class="mx-auto w-full max-w-[1500px] px-4 pb-8 pt-5 sm:px-6 lg:px-8">

            {{-- BREADCRUMB --}}
            <div class="mb-4 flex flex-wrap items-center gap-2 text-[11px] font-medium text-gray-400">
                <a href="{{ route('guru.quality-controls.index') }}"
                    class="transition hover:text-[#25764C]">
                    Dashboard
                </a>

                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                    class="size-3">
                    <path d="m9 18 6-6-6-6" />
                </svg>

                <a href="{{ route('guru.quality-controls.index') }}"
                    class="transition hover:text-[#25764C]">
                    Quality Control
                </a>

                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                    class="size-3">
                    <path d="m9 18 6-6-6-6" />
                </svg>

                <span class="font-semibold text-[#25764C]">
                    Tambah QC
                </span>
            </div>

            {{-- HEADER --}}
            <div class="mb-6 flex flex-col justify-between gap-5 xl:flex-row xl:items-center">
                <div class="max-w-2xl min-w-0">
                    <div class="mb-2 flex flex-wrap items-center gap-2">
                        <h1 class="text-2xl font-extrabold tracking-tight text-[#202532] sm:text-3xl">
                            Pemeriksaan Quality Control
                        </h1>

                        <span class="inline-flex items-center gap-1.5 rounded-full bg-green-100 px-3 py-1 text-[10px] font-bold text-[#25764C]">
                            <span class="size-1.5 rounded-full bg-[#25764C]"></span>
                            Form Pemeriksaan
                        </span>
                    </div>

                    <p class="max-w-xl text-sm leading-relaxed text-gray-500">
                        Periksa kualitas hasil produksi Teaching Factory, tentukan status kelulusan,
                        dan berikan catatan evaluasi kepada siswa.
                    </p>
                </div>

                <div class="flex w-fit max-w-full flex-wrap items-center gap-2 rounded-xl border border-blue-100 bg-blue-50/80 p-2">
                    <div class="flex items-center gap-2 rounded-lg bg-white px-4 py-2.5 shadow-sm">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                            class="size-4 text-[#25764C]">
                            <path d="m9 12 2 2 4-4" />
                            <circle cx="12" cy="12" r="10" />
                        </svg>

                        <span class="text-xs font-bold text-[#202532]">
                            Standar Kualitas
                        </span>
                    </div>

                    <div class="flex items-center gap-2 px-3 py-2">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                            class="size-4 text-gray-400">
                            <circle cx="12" cy="12" r="10" />
                            <path d="M12 16v-4M12 8h.01" />
                        </svg>

                        <span class="text-[10px] font-medium text-gray-500">
                            Evaluasi Hasil Produksi
                        </span>
                    </div>
                </div>
            </div>

            {{-- SUCCESS MESSAGE --}}
            @if (session('success'))
                <div class="mb-5 flex items-start gap-3 rounded-xl border border-green-200 bg-green-50 p-4">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                        class="mt-0.5 size-5 shrink-0 text-green-600">
                        <path d="m5 12 4 4L19 6" />
                        <circle cx="12" cy="12" r="10" />
                    </svg>

                    <p class="text-sm font-medium text-green-700">
                        {{ session('success') }}
                    </p>
                </div>
            @endif

            {{-- VALIDATION ERRORS --}}
            @if ($errors->any())
                <div class="mb-5 rounded-xl border border-red-200 bg-red-50 p-4">
                    <div class="flex items-start gap-3">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                            class="mt-0.5 size-5 shrink-0 text-red-600">
                            <circle cx="12" cy="12" r="10" />
                            <path d="M12 8v4M12 16h.01" />
                        </svg>

                        <div class="min-w-0">
                            <p class="text-sm font-bold text-red-700">
                                Periksa kembali formulir
                            </p>

                            <ul class="mt-2 list-inside list-disc space-y-1 text-xs text-red-600">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
            @endif

            {{-- SUMMARY CARDS --}}
            <div class="mb-6 flex flex-col gap-3 sm:flex-row sm:flex-wrap xl:flex-nowrap">

                {{-- PRODUKSI --}}
                <div class="flex min-w-0 flex-1 basis-0 items-center gap-3 rounded-2xl border border-gray-100 bg-white p-4 shadow-sm">
                    <div class="flex size-11 shrink-0 items-center justify-center rounded-xl bg-green-50 text-[#25764C]">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                            class="size-5">
                            <path d="m12 3 9 5-9 5-9-5 9-5Z" />
                            <path d="m3 12 9 5 9-5M3 16l9 5 9-5" />
                        </svg>
                    </div>

                    <div class="min-w-0">
                        <p class="text-[10px] font-semibold uppercase tracking-wider text-gray-400">
                            Produksi Tersedia
                        </p>
                        <p class="mt-1 text-sm font-bold text-[#202532]">
                            {{ $productions->count() }} Batch
                        </p>
                        <p class="mt-0.5 text-[10px] text-gray-400">
                            Data produksi untuk diperiksa
                        </p>
                    </div>
                </div>

                {{-- SISWA --}}
                <div class="flex min-w-0 flex-1 basis-0 items-center gap-3 rounded-2xl border border-gray-100 bg-white p-4 shadow-sm">
                    <div class="flex size-11 shrink-0 items-center justify-center rounded-xl bg-blue-50 text-blue-600">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                            class="size-5">
                            <path d="M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2" />
                            <circle cx="10" cy="7" r="4" />
                            <path d="M20 8v6M23 11h-6" />
                        </svg>
                    </div>

                    <div class="min-w-0">
                        <p class="text-[10px] font-semibold uppercase tracking-wider text-gray-400">
                            Siswa Terdaftar
                        </p>
                        <p class="mt-1 text-sm font-bold text-[#202532]">
                            {{ $productions->sum(fn($production) => $production->productionStudents->count()) }} Siswa
                        </p>
                        <p class="mt-0.5 text-[10px] text-gray-400">
                            Dalam kegiatan produksi
                        </p>
                    </div>
                </div>

                {{-- STATUS --}}
                <div class="flex min-w-0 flex-1 basis-0 items-center gap-3 rounded-2xl border border-gray-100 bg-white p-4 shadow-sm">
                    <div class="flex size-11 shrink-0 items-center justify-center rounded-xl bg-amber-50 text-amber-600">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                            class="size-5">
                            <circle cx="12" cy="12" r="10" />
                            <path d="M12 6v6l4 2" />
                        </svg>
                    </div>

                    <div class="min-w-0">
                        <p class="text-[10px] font-semibold uppercase tracking-wider text-gray-400">
                            Status Pemeriksaan
                        </p>
                        <p id="statusSummary" class="mt-1 text-sm font-bold text-[#202532]">
                            {{ $statusOptions[$initialStatus] ?? 'Menunggu Pemeriksaan' }}
                        </p>
                        <p class="mt-0.5 text-[10px] text-gray-400">
                            Hasil awal Quality Control
                        </p>
                    </div>
                </div>

                {{-- WAKTU --}}
                <div class="flex min-w-0 flex-1 basis-0 items-center gap-3 rounded-2xl border border-gray-100 bg-white p-4 shadow-sm">
                    <div class="flex size-11 shrink-0 items-center justify-center rounded-xl bg-purple-50 text-purple-600">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                            class="size-5">
                            <rect x="3" y="5" width="18" height="16" rx="2" />
                            <path d="M16 3v4M8 3v4M3 11h18" />
                        </svg>
                    </div>

                    <div class="min-w-0">
                        <p class="text-[10px] font-semibold uppercase tracking-wider text-gray-400">
                            Waktu Pemeriksaan
                        </p>
                        <p id="checkedAtSummary" class="mt-1 text-sm font-bold text-[#202532]">
                            {{ old('checked_at') ? \Carbon\Carbon::parse(old('checked_at'))->format('d M Y') : 'Belum ditentukan' }}
                        </p>
                        <p class="mt-0.5 text-[10px] text-gray-400">
                            Jadwal pengecekan produk
                        </p>
                    </div>
                </div>
            </div>

            {{-- MAIN FORM --}}
            <form id="qualityControlForm"
                action="{{ route('guru.quality-controls.store') }}"
                method="POST">
                @csrf

                <div class="flex flex-col items-stretch gap-5 lg:flex-row lg:gap-6">

                    {{-- LEFT COLUMN --}}
                    <div class="flex w-full min-w-0 flex-col gap-5 lg:flex-1 lg:basis-0">

                        {{-- BAGIAN A: PRODUKSI --}}
                        <section class="min-w-0 overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-sm">
                            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-gray-100 px-5 py-4">
                                <div class="flex min-w-0 items-center gap-3">
                                    <div class="flex size-9 shrink-0 items-center justify-center rounded-lg bg-[#e9f5ee] text-[#25764C]">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                            stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                                            class="size-5">
                                            <path d="m12 3 9 5-9 5-9-5 9-5Z" />
                                            <path d="m3 12 9 5 9-5" />
                                        </svg>
                                    </div>

                                    <div class="min-w-0">
                                        <h2 class="text-sm font-bold text-[#202532]">
                                            Bagian A: Sumber Produksi
                                        </h2>
                                        <p class="mt-0.5 text-[10px] text-gray-400">
                                            Pilih batch produksi yang akan diperiksa.
                                        </p>
                                    </div>
                                </div>

                                <span class="shrink-0 rounded-full bg-green-100 px-2.5 py-1 text-[10px] font-bold text-[#25764C]">
                                    Data Produksi
                                </span>
                            </div>

                            <div class="min-w-0 space-y-4 p-5">
                                <div>
                                    <label for="production_id" class="mb-2 block text-xs font-semibold text-gray-700">
                                        Pilih Produksi <span class="text-red-500">*</span>
                                    </label>

                                    <div class="relative">
                                        <select id="production_id" name="production_id" required
                                            class="w-full appearance-none rounded-xl border border-gray-200 bg-[#f5f7fc] px-4 py-3 pr-10 text-xs text-gray-700 outline-none transition focus:border-[#25764C] focus:bg-white focus:ring-2 focus:ring-[#25764C]/10">
                                            <option value="">Pilih produksi yang akan diperiksa...</option>

                                            @foreach ($productions as $production)
                                                <option value="{{ $production->id }}"
                                                    @selected(old('production_id') == $production->id)>
                                                    PRD-{{ str_pad($production->id, 3, '0', STR_PAD_LEFT) }}
                                                    — {{ $production->product->name ?? 'Produk' }}
                                                    — Qty {{ $production->quantity }}
                                                </option>
                                            @endforeach
                                        </select>

                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                            class="pointer-events-none absolute right-4 top-1/2 size-4 -translate-y-1/2 text-gray-400">
                                            <path d="m6 9 6 6 6-6" />
                                        </svg>
                                    </div>

                                    @error('production_id')
                                        <p class="mt-2 text-xs text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                {{-- PRODUCTION PREVIEW --}}
                                <div id="productionPreview"
                                    class="rounded-xl border border-blue-100 bg-[#f1f5ff] p-4 {{ $selectedProduction ? '' : 'hidden' }}">

                                    <div class="mb-4 flex flex-wrap items-center justify-between gap-2">
                                        <p class="text-[10px] font-bold uppercase tracking-wider text-gray-500">
                                            Rincian Produksi Terpilih
                                        </p>

                                        <span id="productionCode"
                                            class="rounded-md bg-white px-2 py-1 text-[10px] font-bold text-[#25764C]">
                                            {{ $selectedProduction ? 'PRD-' . str_pad($selectedProduction->id, 3, '0', STR_PAD_LEFT) : '-' }}
                                        </span>
                                    </div>

                                    <div class="flex flex-col gap-4 sm:flex-row">
                                        <div class="min-w-0 flex-1">
                                            <p class="text-[10px] text-gray-400">Nama Produk</p>
                                            <p id="productionName" class="mt-1 break-words text-sm font-bold text-[#202532]">
                                                {{ $selectedProduction->product->name ?? '-' }}
                                            </p>
                                        </div>

                                        <div class="min-w-0 flex-1">
                                            <p class="text-[10px] text-gray-400">ID Produksi</p>
                                            <p id="productionId" class="mt-1 text-sm font-bold text-[#202532]">
                                                {{ $selectedProduction ? '#' . $selectedProduction->id : '-' }}
                                            </p>
                                        </div>

                                        <div class="min-w-0 flex-1">
                                            <p class="text-[10px] text-gray-400">Jumlah Produksi</p>
                                            <p id="productionQuantity" class="mt-1 text-sm font-bold text-[#202532]">
                                                {{ $selectedProduction ? $selectedProduction->quantity . ' Unit' : '-' }}
                                            </p>
                                        </div>
                                    </div>

                                    <div class="mt-4 border-t border-blue-100 pt-3">
                                        <p class="text-[10px] leading-relaxed text-gray-500">
                                            Pemeriksaan Quality Control akan dikaitkan dengan batch produksi yang dipilih.
                                        </p>
                                    </div>
                                </div>

                                @if ($productions->isEmpty())
                                    <div class="rounded-xl border border-amber-200 bg-amber-50 p-3">
                                        <div class="flex items-start gap-2">
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                                                class="mt-0.5 size-4 shrink-0 text-amber-600">
                                                <circle cx="12" cy="12" r="10" />
                                                <path d="M12 8v4M12 16h.01" />
                                            </svg>

                                            <p class="text-xs leading-relaxed text-amber-700">
                                                Belum ada produksi yang tersedia. Tambahkan data produksi terlebih dahulu
                                                sebelum melakukan pemeriksaan QC.
                                            </p>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </section>

                        {{-- BAGIAN B: SISWA --}}
                        <section class="min-w-0 overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-sm">
                            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-gray-100 px-5 py-4">
                                <div class="flex min-w-0 items-center gap-3">
                                    <div class="flex size-9 shrink-0 items-center justify-center rounded-lg bg-blue-50 text-blue-600">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                            stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                                            class="size-5">
                                            <path d="M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2" />
                                            <circle cx="10" cy="7" r="4" />
                                            <path d="M20 8v6M23 11h-6" />
                                        </svg>
                                    </div>

                                    <div class="min-w-0">
                                        <h2 class="text-sm font-bold text-[#202532]">
                                            Bagian B: Siswa yang Diperiksa
                                        </h2>
                                        <p class="mt-0.5 text-[10px] text-gray-400">
                                            Pilih siswa sesuai penugasan produksi.
                                        </p>
                                    </div>
                                </div>

                                <span class="shrink-0 text-[10px] font-medium text-gray-400">
                                    Data Penugasan
                                </span>
                            </div>

                            <div class="min-w-0 p-5">
                                <label for="production_student_id" class="mb-2 block text-xs font-semibold text-gray-700">
                                    Pilih Siswa <span class="text-red-500">*</span>
                                </label>

                                <div class="relative">
                                    <select id="production_student_id"
                                        name="production_student_id"
                                        required
                                        disabled
                                        class="w-full appearance-none rounded-xl border border-gray-200 bg-[#f5f7fc] px-4 py-3 pr-10 text-xs text-gray-700 outline-none transition focus:border-[#25764C] focus:bg-white focus:ring-2 focus:ring-[#25764C]/10 disabled:cursor-not-allowed disabled:bg-gray-100 disabled:text-gray-400">
                                        <option value="">Pilih produksi terlebih dahulu</option>
                                    </select>

                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                        class="pointer-events-none absolute right-4 top-1/2 size-4 -translate-y-1/2 text-gray-400">
                                        <path d="m6 9 6 6 6-6" />
                                    </svg>
                                </div>

                                @error('production_student_id')
                                    <p class="mt-2 text-xs text-red-600">{{ $message }}</p>
                                @enderror

                                <p class="mt-2 text-[10px] text-gray-400">
                                    Daftar siswa akan menyesuaikan dengan produksi yang dipilih.
                                </p>

                                {{-- STUDENT PREVIEW --}}
                                <div id="studentPreview"
                                    class="mt-4 hidden rounded-xl border border-green-100 bg-green-50/70 p-4">

                                    <div class="mb-3 flex items-center justify-between gap-2">
                                        <p class="text-[10px] font-bold uppercase tracking-wider text-[#25764C]">
                                            Siswa Terpilih
                                        </p>

                                        <span class="rounded-full bg-white px-2.5 py-1 text-[10px] font-bold text-[#25764C]">
                                            Penugasan Aktif
                                        </span>
                                    </div>

                                    <div class="flex items-center gap-3">
                                        <div id="studentInitial"
                                            class="flex size-10 shrink-0 items-center justify-center rounded-full bg-[#dff3e7] text-sm font-extrabold text-[#25764C]">
                                            S
                                        </div>

                                        <div class="min-w-0 flex-1">
                                            <p id="studentName" class="truncate text-xs font-bold text-[#202532]">
                                                -
                                            </p>
                                            <p id="studentTask" class="mt-1 break-words text-[10px] text-gray-500">
                                                -
                                            </p>
                                        </div>
                                    </div>
                                </div>

                                <div id="emptyStudentInfo"
                                    class="mt-4 flex items-start gap-2 rounded-xl border border-blue-100 bg-blue-50/70 p-3">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                                        class="mt-0.5 size-4 shrink-0 text-blue-600">
                                        <circle cx="12" cy="12" r="10" />
                                        <path d="M12 16v-4M12 8h.01" />
                                    </svg>

                                    <p class="text-[11px] leading-relaxed text-blue-800">
                                        Pilih produksi terlebih dahulu untuk menampilkan siswa yang terdaftar
                                        dalam penugasan produksi tersebut.
                                    </p>
                                </div>
                            </div>
                        </section>
                    </div>

                    {{-- RIGHT COLUMN --}}
                    <div class="flex w-full min-w-0 flex-col gap-5 lg:flex-1 lg:basis-0">

                        {{-- BAGIAN C: STATUS QC --}}
                        <section class="min-w-0 overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-sm">
                            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-gray-100 px-5 py-4">
                                <div class="flex min-w-0 items-center gap-3">
                                    <div class="flex size-9 shrink-0 items-center justify-center rounded-lg bg-purple-50 text-purple-600">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                            stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                                            class="size-5">
                                            <path d="m9 12 2 2 4-4" />
                                            <circle cx="12" cy="12" r="10" />
                                        </svg>
                                    </div>

                                    <div class="min-w-0">
                                        <h2 class="text-sm font-bold text-[#202532]">
                                            Bagian C: Hasil Pemeriksaan
                                        </h2>
                                        <p class="mt-0.5 text-[10px] text-gray-400">
                                            Tentukan hasil evaluasi kualitas.
                                        </p>
                                    </div>
                                </div>

                                <span class="shrink-0 text-[10px] text-gray-400">
                                    Status QC
                                </span>
                            </div>

                            <div class="space-y-4 p-5">
                                <div>
                                    <label for="status" class="mb-2 block text-xs font-semibold text-gray-700">
                                        Status Quality Control <span class="text-red-500">*</span>
                                    </label>

                                    <div class="relative">
                                        <select id="status" name="status" required
                                            class="w-full appearance-none rounded-xl border border-gray-200 bg-[#f5f7fc] px-4 py-3 pr-10 text-xs text-gray-700 outline-none transition focus:border-[#25764C] focus:bg-white focus:ring-2 focus:ring-[#25764C]/10">
                                            <option value="pending" @selected($initialStatus === 'pending')>
                                                Pending — Menunggu Pemeriksaan
                                            </option>

                                            <option value="passed" @selected($initialStatus === 'passed')>
                                                Lulus — Memenuhi Standar
                                            </option>

                                            <option value="revision" @selected($initialStatus === 'revision')>
                                                Revisi — Perlu Perbaikan
                                            </option>
                                        </select>

                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                            class="pointer-events-none absolute right-4 top-1/2 size-4 -translate-y-1/2 text-gray-400">
                                            <path d="m6 9 6 6 6-6" />
                                        </svg>
                                    </div>

                                    @error('status')
                                        <p class="mt-2 text-xs text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                {{-- STATUS INFORMATION --}}
                                <div id="statusInformation" class="rounded-xl border border-amber-100 bg-amber-50 p-4">
                                    <div class="flex items-start gap-3">
                                        <div id="statusIcon"
                                            class="flex size-9 shrink-0 items-center justify-center rounded-lg bg-white text-amber-600">
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                                                class="size-5">
                                                <circle cx="12" cy="12" r="10" />
                                                <path d="M12 6v6l4 2" />
                                            </svg>
                                        </div>

                                        <div class="min-w-0">
                                            <p id="statusInformationTitle" class="text-xs font-bold text-amber-800">
                                                Menunggu Pemeriksaan
                                            </p>

                                            <p id="statusInformationText" class="mt-1 text-[10px] leading-relaxed text-amber-700">
                                                Hasil produksi belum dinyatakan lulus atau memerlukan revisi.
                                            </p>
                                        </div>
                                    </div>
                                </div>

                                <div class="rounded-xl border border-gray-100 bg-[#f8fafc] p-4">
                                    <p class="text-[10px] font-bold uppercase tracking-wider text-gray-500">
                                        Panduan Status QC
                                    </p>

                                    <div class="mt-3 space-y-3">
                                        <div class="flex items-start gap-2">
                                            <span class="mt-1.5 size-2 shrink-0 rounded-full bg-amber-400"></span>
                                            <p class="text-[10px] leading-relaxed text-gray-600">
                                                <strong>Pending:</strong> Produk masih menunggu proses pemeriksaan.
                                            </p>
                                        </div>

                                        <div class="flex items-start gap-2">
                                            <span class="mt-1.5 size-2 shrink-0 rounded-full bg-green-500"></span>
                                            <p class="text-[10px] leading-relaxed text-gray-600">
                                                <strong>Lulus:</strong> Produk telah memenuhi standar kualitas.
                                            </p>
                                        </div>

                                        <div class="flex items-start gap-2">
                                            <span class="mt-1.5 size-2 shrink-0 rounded-full bg-red-500"></span>
                                            <p class="text-[10px] leading-relaxed text-gray-600">
                                                <strong>Revisi:</strong> Produk membutuhkan perbaikan sebelum dinyatakan lulus.
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </section>

                        {{-- BAGIAN D: WAKTU --}}
                        <section class="min-w-0 overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-sm">
                            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-gray-100 px-5 py-4">
                                <div class="flex min-w-0 items-center gap-3">
                                    <div class="flex size-9 shrink-0 items-center justify-center rounded-lg bg-amber-50 text-amber-600">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                            stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                                            class="size-5">
                                            <rect x="3" y="5" width="18" height="16" rx="2" />
                                            <path d="M16 3v4M8 3v4M3 11h18" />
                                        </svg>
                                    </div>

                                    <div class="min-w-0">
                                        <h2 class="text-sm font-bold text-[#202532]">
                                            Bagian D: Jadwal Pemeriksaan
                                        </h2>
                                        <p class="mt-0.5 text-[10px] text-gray-400">
                                            Tentukan waktu pengecekan hasil produksi.
                                        </p>
                                    </div>
                                </div>

                                <span class="shrink-0 text-[10px] text-gray-400">
                                    Waktu QC
                                </span>
                            </div>

                            <div class="space-y-4 p-5">
                                <div>
                                    <label for="checked_at" class="mb-2 block text-xs font-semibold text-gray-700">
                                        Waktu Pemeriksaan
                                    </label>

                                    <input type="datetime-local"
                                        id="checked_at"
                                        name="checked_at"
                                        value="{{ old('checked_at') }}"
                                        class="w-full rounded-xl border border-gray-200 bg-[#f5f7fc] px-4 py-3 text-xs text-gray-700 outline-none transition focus:border-[#25764C] focus:bg-white focus:ring-2 focus:ring-[#25764C]/10">

                                    @error('checked_at')
                                        <p class="mt-2 text-xs text-red-600">{{ $message }}</p>
                                    @enderror

                                    <p class="mt-2 text-[10px] text-gray-400">
                                        Isi tanggal dan jam saat pemeriksaan dilakukan.
                                    </p>
                                </div>

                                <div class="flex items-start gap-2 rounded-xl border border-blue-100 bg-blue-50/70 p-3">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                                        class="mt-0.5 size-4 shrink-0 text-blue-600">
                                        <circle cx="12" cy="12" r="10" />
                                        <path d="M12 16v-4M12 8h.01" />
                                    </svg>

                                    <p class="text-[10px] leading-relaxed text-blue-800">
                                        Waktu pemeriksaan dapat dikosongkan jika belum tersedia.
                                    </p>
                                </div>
                            </div>
                        </section>

                        {{-- BAGIAN E: CATATAN --}}
                        <section class="min-w-0 overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-sm">
                            <div class="flex items-center gap-3 border-b border-gray-100 px-5 py-4">
                                <div class="flex size-9 shrink-0 items-center justify-center rounded-lg bg-[#e9f5ee] text-[#25764C]">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                                        class="size-5">
                                        <path d="M12 20h9" />
                                        <path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L8 18l-4 1 1-4Z" />
                                    </svg>
                                </div>

                                <div class="min-w-0">
                                    <h2 class="text-sm font-bold text-[#202532]">
                                        Bagian E: Catatan Pemeriksaan
                                    </h2>
                                    <p class="mt-0.5 text-[10px] text-gray-400">
                                        Berikan hasil evaluasi kepada siswa.
                                    </p>
                                </div>
                            </div>

                            <div class="p-5">
                                <label for="notes" class="mb-2 block text-xs font-semibold text-gray-700">
                                    Catatan dan Rekomendasi
                                </label>

                                <textarea id="notes"
                                    name="notes"
                                    rows="5"
                                    placeholder="Tuliskan hasil pemeriksaan, kekurangan produk, atau bagian yang harus diperbaiki siswa..."
                                    class="w-full resize-y rounded-xl border border-gray-200 bg-[#f5f7fc] px-4 py-3 text-xs leading-relaxed outline-none transition placeholder:text-gray-400 focus:border-[#25764C] focus:bg-white focus:ring-2 focus:ring-[#25764C]/10">{{ old('notes') }}</textarea>

                                @error('notes')
                                    <p class="mt-2 text-xs text-red-600">{{ $message }}</p>
                                @enderror

                                <p class="mt-2 text-[10px] text-gray-400">
                                    Catatan ini dapat membantu siswa memahami hasil pemeriksaan dan perbaikan yang diperlukan.
                                </p>
                            </div>
                        </section>
                    </div>
                </div>

                {{-- BOTTOM ACTION BAR --}}
                <div class="mt-6 rounded-2xl border border-gray-200 bg-white shadow-sm">
                    <div class="flex flex-col justify-between gap-4 p-4 sm:flex-row sm:items-center sm:px-6">

                        <a href="{{ route('guru.quality-controls.index') }}"
                            class="inline-flex items-center gap-2 text-xs font-semibold text-gray-600 transition hover:text-[#25764C]">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                                class="size-4">
                                <path d="m12 19-7-7 7-7" />
                                <path d="M19 12H5" />
                            </svg>

                            Batal & Kembali ke Quality Control
                        </a>

                        <div class="flex flex-wrap items-center gap-2">
                            <span class="mr-2 hidden items-center gap-2 text-[10px] font-medium text-gray-500 md:inline-flex">
                                <span class="size-2 rounded-full bg-[#25764C]"></span>
                                Siap diperiksa
                            </span>

                            <button type="reset"
                                class="inline-flex items-center justify-center gap-2 rounded-xl border border-gray-200 bg-white px-4 py-2.5 text-xs font-semibold text-gray-600 transition hover:bg-gray-50">
                                Reset
                            </button>

                            <button type="submit"
                                @disabled($productions->isEmpty())
                                class="inline-flex items-center justify-center gap-2 rounded-xl bg-[#25764C] px-5 py-2.5 text-xs font-bold text-white shadow-sm transition hover:bg-[#1e633f] disabled:cursor-not-allowed disabled:opacity-50">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                                    class="size-4">
                                    <path d="m5 12 4 4L19 6" />
                                    <path d="M21 12a9 9 0 1 1-2.64-6.36" />
                                </svg>

                                Simpan Hasil QC
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- INTERACTION --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const productions = {{ Illuminate\Support\Js::from($productionData) }};

            const productionSelect = document.getElementById('production_id');
            const studentSelect = document.getElementById('production_student_id');
            const statusSelect = document.getElementById('status');
            const checkedAtInput = document.getElementById('checked_at');
            const form = document.getElementById('qualityControlForm');

            const oldStudentId = @json(old('production_student_id'));

            const productionPreview = document.getElementById('productionPreview');
            const studentPreview = document.getElementById('studentPreview');
            const emptyStudentInfo = document.getElementById('emptyStudentInfo');

            function updateProduction() {
                const selectedProduction = productions.find(
                    production => String(production.id) === productionSelect.value
                );

                if (!selectedProduction) {
                    productionPreview.classList.add('hidden');

                    document.getElementById('productionCode').textContent = '-';
                    document.getElementById('productionName').textContent = '-';
                    document.getElementById('productionId').textContent = '-';
                    document.getElementById('productionQuantity').textContent = '-';

                    return;
                }

                productionPreview.classList.remove('hidden');

                document.getElementById('productionCode').textContent =
                    'PRD-' + String(selectedProduction.id).padStart(3, '0');

                document.getElementById('productionName').textContent =
                    selectedProduction.product || 'Produk';

                document.getElementById('productionId').textContent =
                    '#' + selectedProduction.id;

                document.getElementById('productionQuantity').textContent =
                    selectedProduction.quantity + ' Unit';
            }

            function updateStudents() {
                const selectedProduction = productions.find(
                    production => String(production.id) === productionSelect.value
                );

                studentSelect.innerHTML = '';

                studentPreview.classList.add('hidden');
                emptyStudentInfo.classList.remove('hidden');

                if (!selectedProduction || selectedProduction.students.length === 0) {
                    studentSelect.disabled = true;

                    const option = document.createElement('option');
                    option.value = '';
                    option.textContent = selectedProduction
                        ? 'Belum ada siswa yang ditugaskan'
                        : 'Pilih produksi terlebih dahulu';

                    studentSelect.appendChild(option);

                    return;
                }

                studentSelect.disabled = false;

                const placeholder = document.createElement('option');
                placeholder.value = '';
                placeholder.textContent = 'Pilih siswa yang akan diperiksa';
                studentSelect.appendChild(placeholder);

                selectedProduction.students.forEach(student => {
                    const option = document.createElement('option');

                    option.value = student.id;
                    option.textContent = student.name + ' — ' + student.task;

                    if (String(student.id) === String(oldStudentId)) {
                        option.selected = true;
                    }

                    studentSelect.appendChild(option);
                });

                updateStudentPreview();
            }

            function updateStudentPreview() {
                const selectedOption = studentSelect.options[studentSelect.selectedIndex];

                if (!studentSelect.value || !selectedOption) {
                    studentPreview.classList.add('hidden');
                    emptyStudentInfo.classList.remove('hidden');
                    return;
                }

                const selectedProduction = productions.find(
                    production => String(production.id) === productionSelect.value
                );

                const student = selectedProduction?.students.find(
                    item => String(item.id) === studentSelect.value
                );

                if (!student) {
                    studentPreview.classList.add('hidden');
                    emptyStudentInfo.classList.remove('hidden');
                    return;
                }

                studentPreview.classList.remove('hidden');
                emptyStudentInfo.classList.add('hidden');

                document.getElementById('studentInitial').textContent =
                    student.name.charAt(0).toUpperCase();

                document.getElementById('studentName').textContent =
                    student.name;

                document.getElementById('studentTask').textContent =
                    student.task || 'Tidak ada deskripsi tugas';
            }

            function updateStatus() {
                const status = statusSelect.value;

                const configurations = {
                    pending: {
                        label: 'Menunggu Pemeriksaan',
                        title: 'Menunggu Pemeriksaan',
                        description: 'Hasil produksi belum dinyatakan lulus atau memerlukan revisi.',
                        container: 'border-amber-100 bg-amber-50',
                        icon: 'bg-white text-amber-600',
                        titleColor: 'text-amber-800',
                        textColor: 'text-amber-700',
                        badge: 'bg-amber-50 text-amber-700',
                    },
                    passed: {
                        label: 'Lulus Standar',
                        title: 'Produk Memenuhi Standar',
                        description: 'Produk dinyatakan memenuhi standar kualitas dan dapat dilanjutkan ke proses berikutnya.',
                        container: 'border-green-100 bg-green-50',
                        icon: 'bg-white text-green-600',
                        titleColor: 'text-green-800',
                        textColor: 'text-green-700',
                        badge: 'bg-green-50 text-green-700',
                    },
                    revision: {
                        label: 'Perlu Revisi',
                        title: 'Produk Membutuhkan Perbaikan',
                        description: 'Produk memerlukan perbaikan. Tuliskan catatan agar siswa mengetahui bagian yang harus diperbaiki.',
                        container: 'border-red-100 bg-red-50',
                        icon: 'bg-white text-red-600',
                        titleColor: 'text-red-800',
                        textColor: 'text-red-700',
                        badge: 'bg-red-50 text-red-700',
                    },
                };

                const config = configurations[status] || configurations.pending;

                document.getElementById('statusSummary').textContent = config.label;

                const information = document.getElementById('statusInformation');
                information.className = 'rounded-xl border p-4 ' + config.container;

                const icon = document.getElementById('statusIcon');
                icon.className = 'flex size-9 shrink-0 items-center justify-center rounded-lg ' + config.icon;

                document.getElementById('statusInformationTitle').textContent = config.title;
                document.getElementById('statusInformationTitle').className =
                    'text-xs font-bold ' + config.titleColor;

                document.getElementById('statusInformationText').textContent = config.description;
                document.getElementById('statusInformationText').className =
                    'mt-1 text-[10px] leading-relaxed ' + config.textColor;
            }

            function formatDate(value) {
                if (!value) {
                    return 'Belum ditentukan';
                }

                const date = new Date(value);

                if (Number.isNaN(date.getTime())) {
                    return 'Belum ditentukan';
                }

                return new Intl.DateTimeFormat('id-ID', {
                    day: '2-digit',
                    month: 'short',
                    year: 'numeric',
                }).format(date);
            }

            function updateCheckedAt() {
                document.getElementById('checkedAtSummary').textContent =
                    formatDate(checkedAtInput.value);
            }

            productionSelect.addEventListener('change', function () {
                updateProduction();
                updateStudents();
            });

            studentSelect.addEventListener('change', updateStudentPreview);
            statusSelect.addEventListener('change', updateStatus);
            checkedAtInput.addEventListener('change', updateCheckedAt);

            form.addEventListener('reset', function () {
                setTimeout(function () {
                    updateProduction();
                    updateStudents();
                    updateStatus();
                    updateCheckedAt();
                }, 0);
            });

            // Initial state
            updateProduction();
            updateStudents();
            updateStatus();
            updateCheckedAt();
        });
    </script>
</x-app-layout>
