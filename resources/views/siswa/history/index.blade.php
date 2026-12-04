<x-app-layout>
    {{-- ============================================ --}}
    {{-- HEADER HALAMAN --}}
    {{-- ============================================ --}}
    <x-slot name="header">
        <div
            class="mx-auto flex w-full max-w-none flex-col justify-between gap-4 px-5 sm:flex-row sm:items-center sm:px-7 lg:px-9 xl:px-10">

            {{-- BREADCRUMB DAN JUDUL --}}
            <div class="min-w-0">
                <div class="mb-2 flex flex-wrap items-center gap-2 text-[11px] sm:text-xs">
                    <span class="text-gray-400">TEFA Siswa</span>

                    <svg class="h-3 w-3 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m9 18 6-6-6-6" />
                    </svg>

                    <span class="text-gray-400">Produksi MES</span>

                    <svg class="h-3 w-3 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m9 18 6-6-6-6" />
                    </svg>

                    <span class="font-semibold text-gray-800">Riwayat Produksi</span>
                </div>

                <h2 class="text-2xl font-bold leading-tight tracking-tight text-[#1F2937] sm:text-[30px]">
                    Riwayat & Log Proyek Praktek
                </h2>
            </div>

            {{-- TOMBOL KANAN --}}
            <div class="flex shrink-0 items-center">
                <a href="{{ route('siswa.history.download') }}"
                    class="inline-flex items-center justify-center gap-2 rounded-xl bg-[#14583F] px-5 py-3 text-xs font-semibold text-white shadow-sm transition duration-200 hover:bg-[#104A34] hover:shadow-md">

                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                            d="M12 16V4m0 0L8 8m4-4l4 4M4 16v3a1 1 0 001 1h14a1 1 0 001-1v-3" />
                    </svg>

                    Unduh Rekap
                </a>
            </div>
        </div>
    </x-slot>

    @php
        // Data tugas pada halaman pagination saat ini
        $pageTasks = $tasks->getCollection();

        $totalHistory = $tasks->total();

        $completedCount = $pageTasks
            ->where('status', 'completed')
            ->count();

        $averageProgress = round(
            $pageTasks->avg(fn($task) => (int) ($task->progress ?? 0)) ?? 0
        );

        $fileCount = $pageTasks
            ->filter(fn($task) => !empty($task->submission_file))
            ->count();
    @endphp

    {{-- ============================================ --}}
    {{-- MAIN CONTENT --}}
    {{-- ============================================ --}}
    <div class="w-full py-6 sm:py-8">
        <div class="mx-auto w-full max-w-none space-y-6 px-5 sm:px-7 lg:px-9 xl:px-10">

            {{-- SUCCESS ALERT --}}
            @if (session('success'))
                <div
                    class="flex items-center gap-3 rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">

                    <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m5 13 4 4L19 7" />
                    </svg>

                    {{ session('success') }}
                </div>
            @endif

            {{-- ============================================ --}}
            {{-- FLEX CONTENT: KOLOM KIRI + SIDEBAR --}}
            {{-- ============================================ --}}
            <div class="flex w-full flex-col items-start gap-6 xl:flex-row">

                {{-- ============================================ --}}
                {{-- KOLOM KIRI: CARD RIWAYAT + HELP CARD --}}
                {{-- ============================================ --}}
                <div class="min-w-0 w-full flex-1 space-y-6">

                    {{-- ============================================ --}}
                    {{-- CARD RIWAYAT PRODUKSI --}}
                    {{-- ============================================ --}}
                    <section class="w-full overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">

                        {{-- HEADER CARD --}}
                        <div
                            class="flex flex-col justify-between gap-4 border-b border-gray-100 px-5 py-5 sm:flex-row sm:items-center sm:px-6">

                            <div class="flex min-w-0 items-center gap-3">
                                <span
                                    class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-emerald-50 text-emerald-700">

                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                            d="M20 13V7a2 2 0 00-2-2h-4l-2-2H6a2 2 0 00-2 2v14a2 2 0 002 2h7M16 19l2 2 4-4" />
                                    </svg>
                                </span>

                                <div class="min-w-0">
                                    <h3 class="text-sm font-bold text-gray-800 sm:text-base">
                                        Riwayat Produksi
                                    </h3>

                                    <p class="mt-1 text-[11px] text-gray-400">
                                        Total {{ $tasks->total() }} riwayat pekerjaan
                                    </p>
                                </div>
                            </div>

                            {{-- FILTER --}}
                            <div class="flex flex-wrap items-center gap-2">

                                <span
                                    class="inline-flex items-center gap-2 rounded-lg border border-gray-200 bg-white px-3 py-2 text-[11px] font-medium text-gray-600">

                                    <svg class="h-3.5 w-3.5 text-gray-400" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                            d="M3 5h18M6 12h12m-9 7h6" />
                                    </svg>

                                    Semua Riwayat
                                </span>

                                <a href="{{ route('siswa.tasks.index') }}"
                                    class="inline-flex items-center gap-2 rounded-lg bg-[#176B50] px-3 py-2 text-[11px] font-semibold text-white transition hover:bg-[#12583F]">

                                    <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                            d="M12 16V4m0 0L8 8m4-4l4 4M4 16v3a1 1 0 001 1h14a1 1 0 001-1v-3" />
                                    </svg>

                                    Tugas Aktif
                                </a>
                            </div>
                        </div>

                        @if ($tasks->isEmpty())

                            {{-- EMPTY STATE --}}
                            <div class="flex flex-col items-center justify-center px-5 py-16 text-center">

                                <span
                                    class="flex h-14 w-14 items-center justify-center rounded-2xl bg-gray-50 text-gray-400">
                                    <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7"
                                            d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                </span>

                                <h4 class="mt-4 text-sm font-bold text-gray-800">
                                    Belum Ada Riwayat Produksi
                                </h4>

                                <p class="mt-1 max-w-sm text-xs leading-5 text-gray-400">
                                    Tugas yang pernah diberikan oleh guru akan ditampilkan di halaman ini.
                                </p>

                                <a href="{{ route('siswa.tasks.index') }}"
                                    class="mt-5 rounded-lg bg-[#176B50] px-4 py-2.5 text-xs font-semibold text-white transition hover:bg-[#12583F]">
                                    Lihat Tugas Aktif
                                </a>
                            </div>

                        @else

                            {{-- LABEL KOLOM DESKTOP --}}
                            <div
                                class="hidden items-center gap-4 border-b border-gray-100 bg-gray-50/40 px-6 py-4 text-[10px] font-bold uppercase tracking-wider text-gray-400 lg:flex">

                                <div class="w-10 shrink-0 text-center">No</div>

                                <div class="min-w-0 flex-[1.5]">
                                    Nama Produk / Job Order
                                </div>

                                <div class="min-w-0 flex-1">Durasi</div>

                                <div class="min-w-0 flex-1">Hasil & SOP</div>
                            </div>

                            {{-- DAFTAR RIWAYAT --}}
                            <div class="divide-y divide-gray-100 px-4 sm:px-6">

                                @foreach ($tasks as $index => $task)

                                    @php
                                        $progressValue = min(100, max(0, (int) ($task->progress ?? 0)));

                                        $productName = $task->production?->product?->name ?? 'Produk tidak tersedia';

                                        $statusLabel = match ($task->status) {
                                            'completed' => 'Selesai',
                                            'in_progress' => 'Dikerjakan',
                                            default => 'Menunggu',
                                        };

                                        $statusClass = match ($task->status) {
                                            'completed' => 'bg-emerald-50 text-emerald-700 ring-emerald-100',
                                            'in_progress' => 'bg-blue-50 text-blue-700 ring-blue-100',
                                            default => 'bg-amber-50 text-amber-700 ring-amber-100',
                                        };

                                        $productionDate = $task->production?->production_date;
                                        $deadline = $task->deadline;
                                    @endphp

                                    <article class="py-5 transition hover:bg-gray-50/40">

                                        {{-- INFORMASI UTAMA --}}
                                        <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:gap-4">

                                            {{-- NOMOR --}}
                                            <div class="flex items-center gap-3 lg:w-10 lg:shrink-0 lg:justify-center">

                                                <span
                                                    class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-gray-50 text-[11px] font-semibold text-gray-500 lg:bg-transparent">

                                                    {{ str_pad($tasks->firstItem() + $index, 2, '0', STR_PAD_LEFT) }}
                                                </span>

                                                <span
                                                    class="text-[10px] font-semibold uppercase tracking-wider text-gray-400 lg:hidden">

                                                    Riwayat ke-{{ $tasks->firstItem() + $index }}
                                                </span>
                                            </div>

                                            {{-- NAMA PRODUK --}}
                                            <div class="flex min-w-0 flex-[1.5] items-start gap-3">

                                                <span
                                                    class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl border border-gray-100 bg-gray-50 text-gray-500">

                                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7"
                                                            d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                                                    </svg>
                                                </span>

                                                <div class="min-w-0">
                                                    <h4 class="break-words text-sm font-bold leading-5 text-gray-800">
                                                        {{ $productName }}
                                                    </h4>

                                                    <p class="mt-1 text-xs leading-5 text-gray-500">
                                                        {{ $task->task }}
                                                    </p>

                                                    <p class="mt-1.5 text-[10px] text-gray-400">
                                                        Guru / Instruktur:

                                                        <span class="font-medium text-gray-600">
                                                            {{ $task->production?->guru?->name ?? 'Belum tersedia' }}
                                                        </span>
                                                    </p>
                                                </div>
                                            </div>

                                            {{-- DURASI / TANGGAL --}}
                                            <div class="min-w-0 flex-1 lg:pl-1">

                                                <p
                                                    class="mb-2 text-[10px] font-semibold uppercase tracking-wider text-gray-400 lg:hidden">
                                                    Tanggal & Tenggat
                                                </p>

                                                <div class="flex flex-col gap-2">

                                                    <div>
                                                        <p class="text-[10px] text-gray-400">
                                                            Tanggal Produksi
                                                        </p>

                                                        <p class="mt-0.5 text-xs font-semibold text-gray-700">
                                                            {{ $productionDate?->format('d M Y') ?? '-' }}
                                                        </p>
                                                    </div>

                                                    <div>
                                                        <p class="text-[10px] text-gray-400">
                                                            Deadline
                                                        </p>

                                                        <p class="mt-0.5 text-xs font-medium text-gray-600">
                                                            {{ $deadline?->format('d M Y') ?? 'Tidak ditentukan' }}
                                                        </p>
                                                    </div>
                                                </div>
                                            </div>

                                            {{-- HASIL & SOP --}}
                                            <div class="min-w-0 flex-1 lg:pl-1">

                                                <p
                                                    class="mb-2 text-[10px] font-semibold uppercase tracking-wider text-gray-400 lg:hidden">
                                                    Hasil & Status
                                                </p>

                                                <div class="flex flex-wrap items-center gap-2">

                                                    <span
                                                        class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-[10px] font-bold ring-1 ring-inset {{ $statusClass }}">

                                                        <span class="h-1.5 w-1.5 rounded-full bg-current"></span>
                                                        {{ $statusLabel }}
                                                    </span>

                                                    @if ($task->submission_file)

                                                        <a href="{{ asset('storage/' . $task->submission_file) }}" target="_blank"
                                                            class="inline-flex items-center gap-1 rounded-full bg-gray-100 px-2.5 py-1 text-[10px] font-semibold text-gray-600 transition hover:bg-emerald-50 hover:text-emerald-700">

                                                            <svg class="h-3 w-3" fill="none" stroke="currentColor"
                                                                viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                                    stroke-width="1.8"
                                                                    d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8zM14 2v6h6m-10 5h4m-4 4h4" />
                                                            </svg>

                                                            File
                                                        </a>

                                                    @else

                                                        <span class="text-[10px] text-gray-400">
                                                            Belum ada file
                                                        </span>

                                                    @endif
                                                </div>

                                                <p class="mt-2 text-[10px] text-gray-400">
                                                    Progres:

                                                    <span class="font-semibold text-gray-600">
                                                        {{ $progressValue }}%
                                                    </span>
                                                </p>
                                            </div>
                                        </div>

                                        {{-- PROGRESS BAR --}}
                                        <div class="mt-4 lg:ml-14">
                                            <div class="h-1.5 w-full overflow-hidden rounded-full bg-gray-100">

                                                <div class="h-full rounded-full bg-emerald-600 transition-all duration-500"
                                                    style="width: {{ $progressValue }}%">
                                                </div>
                                            </div>
                                        </div>

                                        {{-- CATATAN PENGERJAAN --}}
                                        <div class="mt-4 rounded-xl bg-gray-50/80 px-4 py-4 lg:ml-14">

                                            <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-center">

                                                <div class="flex items-center gap-2">
                                                    <svg class="h-3.5 w-3.5 shrink-0 text-gray-400" fill="none"
                                                        stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                                            d="M8 6h13M8 12h13M8 18h13M3 6h.01M3 12h.01M3 18h.01" />
                                                    </svg>

                                                    <h5 class="text-[11px] font-bold text-gray-600">
                                                        Catatan Pengerjaan
                                                    </h5>
                                                </div>

                                                @if ($task->submission_file)

                                                    <a href="{{ asset('storage/' . $task->submission_file) }}" target="_blank"
                                                        class="inline-flex w-fit items-center gap-1.5 rounded-lg border border-emerald-100 bg-white px-3 py-2 text-[10px] font-semibold text-emerald-700 transition hover:bg-emerald-50">

                                                        <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor"
                                                            viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                                                d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8zM14 2v6h6m-10 5h4m-4 4h4" />
                                                        </svg>

                                                        Lihat File
                                                    </a>

                                                @endif
                                            </div>

                                            <div class="mt-3 space-y-3">
                                                <div>
                                                    <p class="text-[10px] font-medium text-gray-400">
                                                        Catatan / Kendala:
                                                    </p>

                                                    <p
                                                        class="mt-1 whitespace-pre-line break-words text-xs leading-5 text-gray-600">
                                                        {{ $task->work_notes ?: 'Belum ada catatan pengerjaan.' }}
                                                    </p>
                                                </div>
                                            </div>
                                        </div>

                                    </article>

                                @endforeach
                            </div>

                            {{-- FOOTER / PAGINATION --}}
                            <div
                                class="flex flex-col justify-between gap-4 border-t border-gray-100 px-5 py-4 sm:flex-row sm:items-center sm:px-6">

                                <p class="text-[11px] text-gray-400">
                                    Menampilkan

                                    <span class="font-semibold text-gray-600">
                                        {{ $tasks->firstItem() ?? 0 }}
                                    </span>

                                    dari

                                    <span class="font-semibold text-gray-600">
                                        {{ $tasks->total() }}
                                    </span>

                                    riwayat produksi
                                </p>

                                <div>
                                    {{ $tasks->links() }}
                                </div>
                            </div>

                        @endif

                    </section>

                    {{-- ============================================ --}}
                    {{-- BOTTOM HELP CARD (DI LUAR CARD RIWAYAT) --}}
                    {{-- ============================================ --}}
                    <div
                        class="flex flex-col justify-between gap-4 rounded-2xl border border-indigo-100 bg-indigo-50/70 px-5 py-4 sm:flex-row sm:items-center sm:px-6">

                        <div class="flex min-w-0 items-start gap-3.5">

                            {{-- Ikon lampu --}}
                            <span
                                class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-indigo-100/80 text-indigo-600">
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                        d="M9 18h6m-5 3h4M12 3a6 6 0 00-3.6 10.8c.6.5 1.1 1.3 1.1 2.2h5c0-.9.5-1.7 1.1-2.2A6 6 0 0012 3z" />
                                </svg>
                            </span>

                            <div class="min-w-0">
                                <h4 class="text-sm font-bold text-gray-900">
                                    Butuh bantuan menyusun catatan kerja?
                                </h4>

                                <p class="mt-0.5 text-xs leading-5 text-gray-500">
                                    Pastikan setiap kendala dan solusi tercatat rapi sebelum laporan
                                    direkap di akhir semester.
                                </p>
                            </div>
                        </div>

                        <a href="#"
                            class="inline-flex shrink-0 items-center justify-center rounded-lg border border-indigo-200 bg-white px-5 py-2.5 text-xs font-semibold text-indigo-900 shadow-sm transition hover:bg-indigo-50">
                            Panduan SOP
                        </a>
                    </div>

                </div>

                {{-- ============================================ --}}
                {{-- RIGHT SIDEBAR --}}
                {{-- ============================================ --}}
                <aside class="w-full shrink-0 space-y-5 xl:w-[300px]">

                    {{-- ============================================ --}}
                    {{-- SUMMARY CARD - RINGKASAN PRODUKSI --}}
                    {{-- ============================================ --}}
                    <section class="rounded-2xl border border-gray-100 bg-white p-5 shadow-sm">

                        {{-- HEADER --}}
                        <div class="flex items-start justify-between gap-3">

                            <div class="flex min-w-0 items-center gap-3">
                                <span class="h-6 w-1.5 shrink-0 rounded-full bg-[#168653]"></span>

                                <h3 class="text-base font-bold leading-6 text-gray-800">
                                    Ringkasan Produksi
                                </h3>
                            </div>

                            <span
                                class="inline-flex shrink-0 items-center justify-center rounded-full bg-[#E5F7EE] px-3 py-1.5 text-center text-[10px] font-semibold leading-4 text-[#176B50]">
                                Semester<br>Ganjil
                            </span>
                        </div>

                        {{-- CONTENT --}}
                        <div class="mt-5 flex flex-col gap-5">

                            {{-- TOTAL PEKERJAAN SELESAI --}}
                            <div
                                class="flex items-center justify-between gap-3 rounded-2xl border border-gray-100 bg-[#FCFDFE] p-4">

                                <div class="flex min-w-0 items-center gap-3">

                                    <span
                                        class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl border border-emerald-100 bg-emerald-50 text-emerald-600">

                                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <circle cx="12" cy="12" r="9" stroke-width="1.8" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                                d="M8 12h8m-4-4 4 4-4 4" />
                                        </svg>
                                    </span>

                                    <span class="text-xs leading-5 text-gray-500">
                                        Total Pekerjaan Selesai
                                    </span>
                                </div>

                                <div class="shrink-0 text-right">
                                    <p class="text-3xl font-bold leading-none tracking-tight text-gray-900">
                                        {{ $completedCount }}
                                    </p>

                                    <p class="mt-1 text-[11px] text-gray-400">
                                        Proyek
                                    </p>
                                </div>
                            </div>

                            {{-- RATA-RATA DURASI --}}
                            <div
                                class="flex items-center justify-between gap-3 rounded-2xl border border-gray-100 bg-[#FCFDFE] p-4">

                                <div class="flex min-w-0 items-center gap-3">

                                    <span
                                        class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl border border-indigo-100 bg-indigo-50 text-indigo-500">

                                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <circle cx="12" cy="12" r="9" stroke-width="1.8" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                                d="M12 7v5l3 2" />
                                        </svg>
                                    </span>

                                    <span class="text-xs leading-5 text-gray-500">
                                        Rata-rata Durasi
                                    </span>
                                </div>

                                <div class="shrink-0 text-right">
                                    <p class="text-3xl font-bold leading-none tracking-tight text-gray-900">
                                        {{ number_format($averageDuration ?? 0, 1) }}
                                    </p>

                                    <p class="mt-1 text-[11px] text-gray-400">
                                        Hari
                                    </p>
                                </div>
                            </div>

                            {{-- PRODUK TERBANYAK --}}
                            <div class="rounded-2xl border border-gray-100 bg-[#FCFDFE] p-4">

                                <div class="flex items-center justify-between gap-3">

                                    <div class="flex min-w-0 items-center gap-3">

                                        <span
                                            class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl border border-violet-100 bg-violet-50 text-violet-600">

                                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                                    d="m12 3 8 4.5v9L12 21l-8-4.5v-9L12 3z" />
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                                    d="m4.5 7.5 7.5 4 7.5-4M12 12v9" />
                                            </svg>
                                        </span>

                                        <span class="text-xs text-gray-500">
                                            Produk Terbanyak
                                        </span>
                                    </div>

                                    <p class="shrink-0 text-right text-sm font-bold text-gray-900">
                                        {{ $mostProductCount ?? 0 }}
                                        <span class="text-[10px] font-medium text-gray-500">Proyek</span>
                                    </p>
                                </div>

                                <div class="mt-4 flex items-center justify-between gap-2">
                                    <p class="min-w-0 truncate text-xs font-medium text-gray-600">
                                        {{ $mostProductName ?? 'Belum ada data produk' }}
                                    </p>

                                    <span class="shrink-0 text-xs font-bold text-gray-800">
                                        {{ number_format($mostProductPercentage ?? 0, 1) }}%
                                    </span>
                                </div>

                                <div class="mt-2 h-2 overflow-hidden rounded-full bg-gray-200">
                                    <div class="h-full rounded-full bg-[#39966D] transition-all duration-500"
                                        style="width: {{ min(100, max(0, $mostProductPercentage ?? 0)) }}%">
                                    </div>
                                </div>
                            </div>

                            {{-- TINGKAT KETEPATAN SOP --}}
                            <div class="rounded-2xl border border-gray-100 bg-[#FCFDFE] p-4">

                                <div class="flex items-center justify-between gap-3">

                                    <div class="flex min-w-0 items-center gap-3">

                                        <span
                                            class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl border border-emerald-100 bg-emerald-50 text-emerald-600">

                                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                                    d="M12 22s8-4 8-11V5l-8-3-8 3v6c0 7 8 11 8 11z" />
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="m9 12 2 2 4-4" />
                                            </svg>
                                        </span>

                                        <span class="max-w-[130px] text-xs leading-5 text-gray-500">
                                            Tingkat Ketepatan SOP
                                        </span>
                                    </div>

                                    <p class="shrink-0 text-2xl font-bold tracking-tight text-gray-900">
                                        {{ number_format($sopAccuracy ?? 0, 1) }}%
                                    </p>
                                </div>

                                <div class="mt-4 border-t border-gray-100 pt-3">
                                    <p class="text-[11px] leading-5 text-gray-500">
                                        {{ $sopCompletedCount ?? 0 }} dari {{ $sopTotalCount ?? 0 }}
                                        job order sesuai standar SOP produksi.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </section>

                    {{-- ============================================ --}}
                    {{-- ACHIEVEMENT CARD --}}
                    {{-- ============================================ --}}
                    <section class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">

                        {{-- HEADER --}}
                        <div class="flex items-center justify-between border-b border-gray-100 pb-4">

                            <div class="flex items-center gap-3">
                                <span class="text-lg text-amber-500">★</span>

                                <h3 class="text-base font-bold text-gray-900">
                                    Pencapaian
                                </h3>
                            </div>

                            <svg class="h-5 w-5 text-emerald-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                    d="M13 2 4 14h7l-1 8 10-13h-7l1-7z" />
                            </svg>
                        </div>

                        {{-- LIST PENCAPAIAN --}}
                        <div class="mt-5 flex flex-col gap-7">

                            {{-- PENCAPAIAN 1 --}}
                            <div class="flex items-start gap-3.5">

                                <span
                                    class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600">

                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                            d="m4 16 6-6 4 4 6-8M14 6h6v6" />
                                    </svg>
                                </span>

                                <div class="min-w-0 flex-1">
                                    <p class="text-sm font-bold text-gray-900">
                                        {{ $completedCount }} Tugas Selesai
                                    </p>

                                    <p class="mt-0.5 text-[13px] leading-[19px] text-gray-500">
                                        Terus tingkatkan produktivitas dan selesaikan setiap tugas produksi dengan baik.
                                    </p>
                                </div>
                            </div>

                            {{-- PENCAPAIAN 2 --}}
                            <div class="flex items-start gap-3.5">

                                <span
                                    class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-indigo-50 text-indigo-600">

                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                            d="M13 2 4 14h7l-1 8 10-13h-7l1-7z" />
                                    </svg>
                                </span>

                                <div class="min-w-0 flex-1">
                                    <p class="text-sm font-bold text-gray-900">
                                        Progres Rata-rata {{ $averageProgress }}%
                                    </p>

                                    <p class="mt-0.5 text-[13px] leading-[19px] text-gray-500">
                                        Pantau perkembangan pekerjaan agar target produksi dapat tercapai tepat waktu.
                                    </p>
                                </div>
                            </div>

                            {{-- PENCAPAIAN 3 --}}
                            <div class="flex items-start gap-3.5">

                                <span
                                    class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600">

                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                            d="M12 22s8-4 8-11V5l-8-3-8 3v6c0 7 8 11 8 11z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                            d="m9 12 2 2 4-4" />
                                    </svg>
                                </span>

                                <div class="min-w-0 flex-1">
                                    <p class="text-sm font-bold text-gray-900">
                                        {{ $fileCount }} File Dikumpulkan
                                    </p>

                                    <p class="mt-0.5 text-[13px] leading-[19px] text-gray-500">
                                        Dokumentasikan hasil pekerjaan sebagai bukti penyelesaian tugas produksi.
                                    </p>
                                </div>
                            </div>
                        </div>

                        {{-- MOTIVATION CARD --}}
                        <div class="mt-7 rounded-xl border border-emerald-200 bg-[#ECFDF5] p-4">

                            <div class="flex items-start gap-3">

                                <span
                                    class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-emerald-100 text-emerald-700">

                                    <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24">
                                        <path
                                            d="m12 2 2.8 6.2L22 9l-5 4.8 1.2 7.2L12 17.6 5.8 21l1.2-7.2L2 9l7.2-.8L12 2z" />
                                    </svg>
                                </span>

                                <div class="min-w-0 flex-1">
                                    <p class="text-sm font-semibold text-emerald-950">
                                        Kerja bagus, {{ Auth::user()->name }}!
                                    </p>

                                    <p class="mt-1 text-[13px] leading-[21px] text-emerald-900">
                                        Terus pertahankan konsistensi dalam bekerja. Tingkatkan kualitas dan ketelitian
                                        agar hasil produksi memenuhi standar TEFA.
                                    </p>
                                </div>
                            </div>
                        </div>

                    </section>

                </aside>

            </div>

        </div>
    </div>
</x-app-layout>