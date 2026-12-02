
<x-app-layout>
    @php
        $initialStatus = old('status', $productionStudent->status);

        $statusOptions = [
            'assigned' => 'Ditugaskan',
            'in_progress' => 'Sedang Dikerjakan',
            'completed' => 'Selesai',
        ];

        $selectedProduction = $productions->firstWhere(
            'id',
            old('production_id', $productionStudent->production_id)
        );

        $selectedStudent = $students->firstWhere(
            'id',
            old('student_id', $productionStudent->student_id)
        );

        $initialDeadline = old(
            'deadline',
            $productionStudent->deadline?->format('Y-m-d')
        );
    @endphp

    <div class="min-h-screen bg-[#f6f8fc]">
        <div class="mx-auto w-full max-w-[1500px] px-4 pb-8 pt-0 sm:px-6 lg:px-8">

            {{-- BREADCRUMB --}}
            <div class="mb-3 flex flex-wrap items-center gap-2 pt-5 text-[11px] font-medium text-gray-400">
                <a href="{{ route('guru.production-students.index') }}"
                    class="transition hover:text-[#25764C]">
                    Dashboard
                </a>

                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                    class="size-3">
                    <path d="m9 18 6-6-6-6" />
                </svg>

                <a href="{{ route('guru.production-students.index') }}"
                    class="transition hover:text-[#25764C]">
                    Penugasan Siswa
                </a>

                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                    class="size-3">
                    <path d="m9 18 6-6-6-6" />
                </svg>

                <span class="font-semibold text-[#25764C]">
                    Edit Penugasan
                </span>
            </div>

            {{-- HEADER --}}
            <div class="mb-6 flex flex-col justify-between gap-5 xl:flex-row xl:items-center">
                <div class="max-w-2xl min-w-0">
                    <div class="mb-2 flex flex-wrap items-center gap-2">
                        <h1 class="text-2xl font-extrabold tracking-tight text-[#202532] sm:text-3xl">
                            Edit Penugasan Siswa
                        </h1>

                        <span class="inline-flex items-center gap-1.5 rounded-full bg-amber-100 px-3 py-1 text-[10px] font-bold text-amber-700">
                            <span class="size-1.5 rounded-full bg-amber-500"></span>
                            Mode Pengeditan
                        </span>
                    </div>

                    <p class="max-w-xl text-sm leading-relaxed text-gray-500">
                        Perbarui informasi produksi, siswa, instruksi pekerjaan,
                        dan jadwal penugasan agar kegiatan Teaching Factory
                        tetap terorganisasi.
                    </p>
                </div>

                <div class="flex w-fit max-w-full flex-wrap items-center gap-2 rounded-xl border border-amber-100 bg-amber-50/80 p-2">
                    <div class="flex items-center gap-2 rounded-lg bg-white px-4 py-2.5 shadow-sm">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                            class="size-4 text-amber-600">
                            <path d="m16 4 4 4L8 20H4v-4L16 4Z" />
                            <path d="m14 6 4 4" />
                        </svg>

                        <span class="text-xs font-bold text-[#202532]">
                            Edit Data Penugasan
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
                            ID Penugasan #{{ $productionStudent->id }}
                        </span>
                    </div>
                </div>
            </div>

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

            {{-- TOP SUMMARY CARDS --}}
            <div class="mb-6 flex flex-col gap-3 sm:flex-row sm:flex-wrap xl:flex-nowrap">

                {{-- ID PENUGASAN --}}
                <div class="flex min-w-0 flex-1 basis-0 items-center gap-3 rounded-2xl border border-gray-100 bg-white p-4 shadow-sm">
                    <div class="flex size-11 shrink-0 items-center justify-center rounded-xl bg-green-50 text-[#25764C]">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                            class="size-5">
                            <path d="M8 4h8l4 4v12H4V4h4Z" />
                            <path d="M8 4v5h8V4M8 15h8M8 18h5" />
                        </svg>
                    </div>

                    <div class="min-w-0">
                        <p class="text-[10px] font-semibold uppercase tracking-wider text-gray-400">
                            ID Penugasan
                        </p>
                        <p class="mt-1 text-sm font-bold text-[#202532]">
                            #{{ $productionStudent->id }}
                        </p>
                        <p class="mt-0.5 text-[10px] text-gray-400">
                            Data yang sedang diedit
                        </p>
                    </div>
                </div>

                {{-- PRODUKSI --}}
                <div class="flex min-w-0 flex-1 basis-0 items-center gap-3 rounded-2xl border border-gray-100 bg-white p-4 shadow-sm">
                    <div class="flex size-11 shrink-0 items-center justify-center rounded-xl bg-blue-50 text-blue-600">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                            class="size-5">
                            <path d="m12 3 9 5-9 5-9-5 9-5Z" />
                            <path d="m3 12 9 5 9-5M3 16l9 5 9-5" />
                        </svg>
                    </div>

                    <div class="min-w-0">
                        <p class="text-[10px] font-semibold uppercase tracking-wider text-gray-400">
                            Produksi
                        </p>
                        <p class="mt-1 truncate text-sm font-bold text-[#202532]">
                            {{ $selectedProduction->product->name ?? 'Belum dipilih' }}
                        </p>
                        <p class="mt-0.5 text-[10px] text-gray-400">
                            Pilihan produksi
                        </p>
                    </div>
                </div>

                {{-- SISWA --}}
                <div class="flex min-w-0 flex-1 basis-0 items-center gap-3 rounded-2xl border border-gray-100 bg-white p-4 shadow-sm">
                    <div class="flex size-11 shrink-0 items-center justify-center rounded-xl bg-purple-50 text-purple-600">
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
                            Siswa
                        </p>
                        <p class="mt-1 truncate text-sm font-bold text-[#202532]">
                            {{ $selectedStudent->name ?? 'Belum dipilih' }}
                        </p>
                        <p class="mt-0.5 text-[10px] text-gray-400">
                            Penerima penugasan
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
                            Status Saat Ini
                        </p>
                        <p id="statusSummary" class="mt-1 text-sm font-bold text-[#202532]">
                            {{ $statusOptions[$initialStatus] ?? 'Ditugaskan' }}
                        </p>
                        <p class="mt-0.5 text-[10px] text-gray-400">
                            Status pengerjaan
                        </p>
                    </div>
                </div>
            </div>

            {{-- MAIN FORM --}}
            <form
                id="editAssignmentForm"
                action="{{ route('guru.production-students.update', $productionStudent) }}"
                method="POST"
            >
                @csrf
                @method('PUT')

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
                                            Perbarui kegiatan produksi penugasan.
                                        </p>
                                    </div>
                                </div>

                                <span class="shrink-0 rounded-full bg-green-100 px-2.5 py-1 text-[10px] font-bold text-[#25764C]">
                                    Data Produksi
                                </span>
                            </div>

                            <div class="min-w-0 p-5">
                                <label for="production_id" class="mb-2 block text-xs font-semibold text-gray-700">
                                    Pilih Produksi <span class="text-red-500">*</span>
                                </label>

                                <div class="relative">
                                    <select
                                        id="production_id"
                                        name="production_id"
                                        required
                                        class="w-full appearance-none rounded-xl border border-gray-200 bg-[#f5f7fc] px-4 py-3 pr-10 text-xs text-gray-700 outline-none transition focus:border-[#25764C] focus:bg-white focus:ring-2 focus:ring-[#25764C]/10"
                                    >
                                        <option value="">
                                            Pilih produksi yang akan digunakan...
                                        </option>

                                        @foreach ($productions as $production)
                                            <option
                                                value="{{ $production->id }}"
                                                data-product="{{ $production->product->name ?? 'Produk' }}"
                                                data-code="PRD-{{ str_pad($production->id, 3, '0', STR_PAD_LEFT) }}"
                                                @selected(old('production_id', $productionStudent->production_id) == $production->id)
                                            >
                                                PRD-{{ str_pad($production->id, 3, '0', STR_PAD_LEFT) }}
                                                — {{ $production->product->name ?? 'Produk' }}
                                                (Produksi #{{ $production->id }})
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

                                {{-- PRODUCTION PREVIEW --}}
                                <div id="productionPreview"
                                    class="mt-4 rounded-xl border border-blue-100 bg-[#f1f5ff] p-4 {{ $selectedProduction ? '' : 'hidden' }}">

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
                                    </div>

                                    <div class="mt-4 border-t border-blue-100 pt-3">
                                        <p class="text-[10px] leading-relaxed text-gray-500">
                                            Penugasan siswa akan terhubung dengan kegiatan produksi yang dipilih.
                                        </p>
                                    </div>
                                </div>

                                @if ($productions->isEmpty())
                                    <div class="mt-4 rounded-xl border border-amber-200 bg-amber-50 p-3">
                                        <p class="text-xs leading-relaxed text-amber-700">
                                            Belum ada data produksi yang tersedia.
                                        </p>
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
                                            Bagian B: Data Siswa
                                        </h2>
                                        <p class="mt-0.5 text-[10px] text-gray-400">
                                            Perbarui siswa penerima penugasan.
                                        </p>
                                    </div>
                                </div>

                                <span class="shrink-0 text-[10px] font-medium text-gray-400">
                                    Database Siswa
                                </span>
                            </div>

                            <div class="min-w-0 p-5">
                                <label for="studentSearch" class="mb-2 block text-xs font-semibold text-gray-700">
                                    Cari Siswa
                                </label>

                                {{-- STUDENT SEARCH --}}
                                <div class="relative">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                                        class="pointer-events-none absolute left-3 top-1/2 size-4 -translate-y-1/2 text-gray-400">
                                        <circle cx="11" cy="11" r="8" />
                                        <path d="m21 21-4.35-4.35" />
                                    </svg>

                                    <input
                                        id="studentSearch"
                                        type="text"
                                        placeholder="Ketik nama atau email siswa..."
                                        class="w-full rounded-xl border border-gray-200 bg-[#f5f7fc] py-3 pl-10 pr-4 text-xs outline-none transition focus:border-[#25764C] focus:bg-white focus:ring-2 focus:ring-[#25764C]/10"
                                    >
                                </div>

                                <label for="student_id" class="mb-2 mt-4 block text-xs font-semibold text-gray-700">
                                    Pilih Siswa <span class="text-red-500">*</span>
                                </label>

                                <select
                                    id="student_id"
                                    name="student_id"
                                    required
                                    class="w-full rounded-xl border border-gray-200 bg-[#f5f7fc] px-4 py-3 text-xs text-gray-700 outline-none transition focus:border-[#25764C] focus:bg-white focus:ring-2 focus:ring-[#25764C]/10"
                                >
                                    <option value="">
                                        Pilih siswa dari daftar...
                                    </option>

                                    @foreach ($students as $student)
                                        <option
                                            value="{{ $student->id }}"
                                            data-name="{{ $student->name }}"
                                            data-email="{{ $student->email }}"
                                            @selected(old('student_id', $productionStudent->student_id) == $student->id)
                                        >
                                            {{ $student->name }} — {{ $student->email }}
                                        </option>
                                    @endforeach
                                </select>

                                @error('student_id')
                                    <p class="mt-2 text-xs text-red-600">{{ $message }}</p>
                                @enderror

                                {{-- INFO --}}
                                <div class="mt-4 flex items-start gap-2 rounded-xl border border-blue-100 bg-blue-50/70 p-3">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                                        class="mt-0.5 size-4 shrink-0 text-blue-600">
                                        <circle cx="12" cy="12" r="10" />
                                        <path d="M12 16v-4M12 8h.01" />
                                    </svg>

                                    <p class="text-[11px] leading-relaxed text-blue-800">
                                        Satu penugasan hanya terhubung dengan satu siswa.
                                        Pastikan siswa yang dipilih sudah sesuai.
                                    </p>
                                </div>

                                {{-- SELECTED STUDENT --}}
                                <div class="mt-5">
                                    <div class="mb-3 flex items-center justify-between gap-2">
                                        <p class="text-[10px] font-bold uppercase tracking-wider text-gray-500">
                                            Siswa Terpilih
                                        </p>

                                        <span id="studentSelectedLabel"
                                            class="rounded-full bg-green-100 px-2.5 py-1 text-[10px] font-bold text-[#25764C]">
                                            {{ $selectedStudent ? '1 Siswa Terpilih' : 'Belum Dipilih' }}
                                        </span>
                                    </div>

                                    <div id="selectedStudentCard"
                                        class="flex min-w-0 items-center gap-3 rounded-xl border border-gray-100 bg-[#f5f7fc] p-3 {{ $selectedStudent ? '' : 'hidden' }}">

                                        <div id="studentInitial"
                                            class="flex size-11 shrink-0 items-center justify-center rounded-full bg-[#dff3e7] text-sm font-extrabold text-[#25764C]">
                                            {{ $selectedStudent ? strtoupper(substr($selectedStudent->name, 0, 1)) : 'S' }}
                                        </div>

                                        <div class="min-w-0 flex-1">
                                            <p id="selectedStudentName"
                                                class="truncate text-xs font-bold text-[#202532]">
                                                {{ $selectedStudent->name ?? '-' }}
                                            </p>
                                            <p id="selectedStudentEmail"
                                                class="mt-1 truncate text-[10px] text-gray-500">
                                                {{ $selectedStudent->email ?? '-' }}
                                            </p>
                                        </div>

                                        <span class="shrink-0 rounded-full bg-green-100 px-2 py-1 text-[10px] font-semibold text-[#25764C]">
                                            Terpilih
                                        </span>
                                    </div>

                                    <div id="emptyStudentCard"
                                        class="rounded-xl border border-dashed border-gray-200 bg-gray-50 px-4 py-7 text-center {{ $selectedStudent ? 'hidden' : '' }}">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                            stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"
                                            class="mx-auto size-8 text-gray-300">
                                            <circle cx="12" cy="8" r="4" />
                                            <path d="M5 21a7 7 0 0 1 14 0" />
                                        </svg>

                                        <p class="mt-2 text-xs font-semibold text-gray-500">
                                            Belum ada siswa dipilih
                                        </p>
                                        <p class="mt-1 text-[10px] text-gray-400">
                                            Pilih siswa dari daftar di atas.
                                        </p>
                                    </div>
                                </div>

                                @if ($students->isEmpty())
                                    <div class="mt-4 rounded-xl border border-amber-200 bg-amber-50 p-3">
                                        <p class="text-xs text-amber-700">
                                            Belum ada siswa yang tersedia.
                                        </p>
                                    </div>
                                @endif
                            </div>
                        </section>
                    </div>

                    {{-- RIGHT COLUMN --}}
                    <div class="flex w-full min-w-0 flex-col gap-5 lg:flex-1 lg:basis-0">

                        {{-- BAGIAN C: TUGAS --}}
                        <section class="min-w-0 overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-sm">
                            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-gray-100 px-5 py-4">
                                <div class="flex min-w-0 items-center gap-3">
                                    <div class="flex size-9 shrink-0 items-center justify-center rounded-lg bg-purple-50 text-purple-600">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                            stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                                            class="size-5">
                                            <path d="M8 6h13M8 12h13M8 18h13" />
                                            <path d="M3 6h.01M3 12h.01M3 18h.01" />
                                        </svg>
                                    </div>

                                    <div class="min-w-0">
                                        <h2 class="text-sm font-bold text-[#202532]">
                                            Bagian C: Spesifikasi Tugas
                                        </h2>
                                        <p class="mt-0.5 text-[10px] text-gray-400">
                                            Perbarui instruksi pekerjaan siswa.
                                        </p>
                                    </div>
                                </div>

                                <span class="shrink-0 text-[10px] text-gray-400">
                                    Job Sheet
                                </span>
                            </div>

                            <div class="min-w-0 space-y-5 p-5">
                                <div>
                                    <label for="task" class="mb-2 block text-xs font-semibold text-gray-700">
                                        Nama Tugas / Instruksi <span class="text-red-500">*</span>
                                    </label>

                                    <textarea
                                        id="task"
                                        name="task"
                                        rows="5"
                                        required
                                        placeholder="Tuliskan tugas yang harus dikerjakan siswa..."
                                        class="w-full resize-y rounded-xl border border-gray-200 bg-[#f5f7fc] px-4 py-3 text-xs leading-relaxed outline-none transition placeholder:text-gray-400 focus:border-[#25764C] focus:bg-white focus:ring-2 focus:ring-[#25764C]/10"
                                    >{{ old('task', $productionStudent->task) }}</textarea>

                                    @error('task')
                                        <p class="mt-2 text-xs text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                {{-- TASK PREVIEW --}}
                                <div class="rounded-xl border border-green-100 bg-green-50/70 p-4">
                                    <div class="flex items-center gap-2">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                            stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                                            class="size-4 text-[#25764C]">
                                            <circle cx="12" cy="12" r="10" />
                                            <path d="m8 12 3 3 5-6" />
                                        </svg>

                                        <p class="text-[10px] font-bold uppercase tracking-wider text-[#25764C]">
                                            Pratinjau Instruksi
                                        </p>
                                    </div>

                                    <p id="taskPreview"
                                        class="mt-2 whitespace-pre-line break-words text-xs leading-relaxed text-gray-600">
                                        {{ old('task', $productionStudent->task) ?: 'Instruksi tugas akan ditampilkan di sini.' }}
                                    </p>
                                </div>
                            </div>
                        </section>

                        {{-- BAGIAN D: JADWAL DAN STATUS --}}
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
                                            Bagian D: Jadwal & Status
                                        </h2>
                                        <p class="mt-0.5 text-[10px] text-gray-400">
                                            Atur deadline dan kondisi penugasan.
                                        </p>
                                    </div>
                                </div>

                                <span class="shrink-0 text-[10px] text-gray-400">
                                    Pengaturan Tugas
                                </span>
                            </div>

                            <div class="min-w-0 space-y-5 p-5">

                                {{-- DEADLINE --}}
                                <div>
                                    <label for="deadline" class="mb-2 block text-xs font-semibold text-gray-700">
                                        Deadline Penugasan
                                    </label>

                                    <input
                                        type="date"
                                        id="deadline"
                                        name="deadline"
                                        value="{{ $initialDeadline }}"
                                        class="w-full rounded-xl border border-gray-200 bg-[#f5f7fc] px-4 py-3 text-xs text-gray-700 outline-none transition focus:border-[#25764C] focus:bg-white focus:ring-2 focus:ring-[#25764C]/10"
                                    >

                                    @error('deadline')
                                        <p class="mt-2 text-xs text-red-600">{{ $message }}</p>
                                    @enderror

                                    <p class="mt-2 text-[10px] text-gray-400">
                                        Tentukan tanggal terakhir siswa harus menyelesaikan tugas.
                                    </p>
                                </div>

                                {{-- STATUS --}}
                                <div>
                                    <label class="mb-3 block text-xs font-semibold text-gray-700">
                                        Status Penugasan <span class="text-red-500">*</span>
                                    </label>

                                    <div class="flex flex-col gap-2 sm:flex-row">
                                        <label class="flex min-w-0 flex-1 cursor-pointer items-center gap-2 rounded-xl border border-gray-200 bg-[#f5f7fc] p-3 transition has-[:checked]:border-blue-300 has-[:checked]:bg-blue-50">
                                            <input
                                                type="radio"
                                                name="status"
                                                value="assigned"
                                                @checked($initialStatus === 'assigned')
                                                class="size-4 shrink-0 accent-blue-600"
                                            >
                                            <span class="text-xs font-semibold text-gray-700">
                                                Ditugaskan
                                            </span>
                                        </label>

                                        <label class="flex min-w-0 flex-1 cursor-pointer items-center gap-2 rounded-xl border border-gray-200 bg-[#f5f7fc] p-3 transition has-[:checked]:border-amber-300 has-[:checked]:bg-amber-50">
                                            <input
                                                type="radio"
                                                name="status"
                                                value="in_progress"
                                                @checked($initialStatus === 'in_progress')
                                                class="size-4 shrink-0 accent-amber-600"
                                            >
                                            <span class="text-xs font-semibold text-gray-700">
                                                Dikerjakan
                                            </span>
                                        </label>

                                        <label class="flex min-w-0 flex-1 cursor-pointer items-center gap-2 rounded-xl border border-gray-200 bg-[#f5f7fc] p-3 transition has-[:checked]:border-green-300 has-[:checked]:bg-green-50">
                                            <input
                                                type="radio"
                                                name="status"
                                                value="completed"
                                                @checked($initialStatus === 'completed')
                                                class="size-4 shrink-0 accent-green-600"
                                            >
                                            <span class="text-xs font-semibold text-gray-700">
                                                Selesai
                                            </span>
                                        </label>
                                    </div>

                                    @error('status')
                                        <p class="mt-2 text-xs text-red-600">{{ $message }}</p>
                                    @enderror

                                    <div class="mt-4 rounded-xl bg-[#f5f7fc] p-3">
                                        <p class="text-[10px] leading-relaxed text-gray-500">
                                            Status menunjukkan kondisi pekerjaan siswa.
                                            Pilih status sesuai perkembangan pengerjaan saat ini.
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </section>

                        {{-- BAGIAN E: RINGKASAN --}}
                        <section class="min-w-0 overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-sm">
                            <div class="flex items-center gap-3 border-b border-gray-100 px-5 py-4">
                                <div class="flex size-9 shrink-0 items-center justify-center rounded-lg bg-[#e9f5ee] text-[#25764C]">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                                        class="size-5">
                                        <path d="M8 6h13M8 12h13M8 18h13" />
                                        <path d="M3 6h.01M3 12h.01M3 18h.01" />
                                    </svg>
                                </div>

                                <div class="min-w-0">
                                    <h2 class="text-sm font-bold text-[#202532]">
                                        Ringkasan Penugasan
                                    </h2>
                                    <p class="mt-0.5 text-[10px] text-gray-400">
                                        Periksa perubahan sebelum menyimpan.
                                    </p>
                                </div>
                            </div>

                            <div class="space-y-3 p-5">
                                <div class="flex items-start justify-between gap-3 border-b border-gray-100 pb-3">
                                    <span class="shrink-0 text-xs text-gray-500">Produksi</span>
                                    <span id="summaryProduction"
                                        class="min-w-0 max-w-[65%] break-words text-right text-xs font-bold text-[#202532]">
                                        {{ $selectedProduction ? 'PRD-' . str_pad($selectedProduction->id, 3, '0', STR_PAD_LEFT) . ' - ' . ($selectedProduction->product->name ?? 'Produk') : 'Belum dipilih' }}
                                    </span>
                                </div>

                                <div class="flex items-start justify-between gap-3 border-b border-gray-100 pb-3">
                                    <span class="shrink-0 text-xs text-gray-500">Siswa</span>
                                    <span id="summaryStudent"
                                        class="min-w-0 max-w-[65%] break-words text-right text-xs font-bold text-[#202532]">
                                        {{ $selectedStudent->name ?? 'Belum dipilih' }}
                                    </span>
                                </div>

                                <div class="flex items-start justify-between gap-3 border-b border-gray-100 pb-3">
                                    <span class="shrink-0 text-xs text-gray-500">Nama Tugas</span>
                                    <span id="summaryTask"
                                        class="min-w-0 max-w-[65%] break-words text-right text-xs font-bold text-[#202532]">
                                        {{ old('task', $productionStudent->task) ?: 'Belum diisi' }}
                                    </span>
                                </div>

                                <div class="flex items-start justify-between gap-3 border-b border-gray-100 pb-3">
                                    <span class="shrink-0 text-xs text-gray-500">Deadline</span>
                                    <span id="summaryDeadline"
                                        class="min-w-0 max-w-[65%] break-words text-right text-xs font-bold text-[#202532]">
                                        {{ $initialDeadline ? \Carbon\Carbon::parse($initialDeadline)->translatedFormat('d F Y') : 'Belum ditentukan' }}
                                    </span>
                                </div>

                                <div class="flex items-center justify-between gap-3">
                                    <span class="text-xs text-gray-500">Status</span>
                                    <span id="summaryStatus"
                                        class="shrink-0 rounded-full px-3 py-1 text-[10px] font-bold
                                        @if ($initialStatus === 'completed')
                                            bg-green-50 text-green-700
                                        @elseif ($initialStatus === 'in_progress')
                                            bg-amber-50 text-amber-700
                                        @else
                                            bg-blue-50 text-blue-700
                                        @endif
                                        ">
                                        {{ $statusOptions[$initialStatus] ?? 'Ditugaskan' }}
                                    </span>
                                </div>
                            </div>
                        </section>
                    </div>
                </div>

                {{-- BOTTOM ACTION BAR --}}
                <div class="mt-6 rounded-2xl border border-gray-200 bg-white shadow-sm">
                    <div class="flex flex-col justify-between gap-4 p-4 sm:flex-row sm:items-center sm:px-6">

                        <a href="{{ route('guru.production-students.show', $productionStudent) }}"
                            class="inline-flex items-center gap-2 text-xs font-semibold text-gray-600 transition hover:text-[#25764C]">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                                class="size-4">
                                <path d="m12 19-7-7 7-7" />
                                <path d="M19 12H5" />
                            </svg>

                            Batal & Kembali ke Detail Penugasan
                        </a>

                        <div class="flex flex-wrap items-center gap-2">
                            <span class="mr-2 hidden items-center gap-2 text-[10px] font-medium text-gray-500 md:inline-flex">
                                <span class="size-2 rounded-full bg-amber-500"></span>
                                Perubahan belum disimpan
                            </span>

                            <a href="{{ route('guru.production-students.show', $productionStudent) }}"
                                class="inline-flex items-center justify-center gap-2 rounded-xl border border-gray-200 bg-white px-4 py-2.5 text-xs font-semibold text-gray-600 transition hover:bg-gray-50">
                                Batal
                            </a>

                            <button
                                type="submit"
                                @disabled($productions->isEmpty() || $students->isEmpty())
                                class="inline-flex items-center justify-center gap-2 rounded-xl bg-[#25764C] px-5 py-2.5 text-xs font-bold text-white shadow-sm transition hover:bg-[#1e633f] disabled:cursor-not-allowed disabled:opacity-50"
                            >
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                                    class="size-4">
                                    <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2Z" />
                                    <path d="M17 21v-8H7v8M7 3v5h8" />
                                </svg>

                                Simpan Perubahan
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
            const productionSelect = document.getElementById('production_id');
            const studentSelect = document.getElementById('student_id');
            const studentSearch = document.getElementById('studentSearch');
            const taskInput = document.getElementById('task');
            const deadlineInput = document.getElementById('deadline');
            const statusInputs = document.querySelectorAll('input[name="status"]');

            const productionPreview = document.getElementById('productionPreview');
            const selectedStudentCard = document.getElementById('selectedStudentCard');
            const emptyStudentCard = document.getElementById('emptyStudentCard');

            function updateProduction() {
                const option = productionSelect.options[productionSelect.selectedIndex];

                if (!productionSelect.value) {
                    productionPreview.classList.add('hidden');
                    document.getElementById('summaryProduction').textContent = 'Belum dipilih';
                    return;
                }

                const product = option.dataset.product || 'Produk';
                const code = option.dataset.code || '-';

                productionPreview.classList.remove('hidden');

                document.getElementById('productionCode').textContent = code;
                document.getElementById('productionName').textContent = product;
                document.getElementById('productionId').textContent = '#' + productionSelect.value;

                document.getElementById('summaryProduction').textContent = code + ' - ' + product;
            }

            function updateStudent() {
                const option = studentSelect.options[studentSelect.selectedIndex];

                if (!studentSelect.value) {
                    selectedStudentCard.classList.add('hidden');
                    emptyStudentCard.classList.remove('hidden');

                    document.getElementById('studentSelectedLabel').textContent = 'Belum Dipilih';
                    document.getElementById('summaryStudent').textContent = 'Belum dipilih';

                    return;
                }

                const name = option.dataset.name || option.textContent.trim();
                const email = option.dataset.email || '-';

                selectedStudentCard.classList.remove('hidden');
                emptyStudentCard.classList.add('hidden');

                document.getElementById('studentInitial').textContent = name.charAt(0).toUpperCase();
                document.getElementById('selectedStudentName').textContent = name;
                document.getElementById('selectedStudentEmail').textContent = email;
                document.getElementById('studentSelectedLabel').textContent = '1 Siswa Terpilih';

                document.getElementById('summaryStudent').textContent = name;
            }

            function updateTask() {
                const task = taskInput.value.trim();

                document.getElementById('summaryTask').textContent = task || 'Belum diisi';

                document.getElementById('taskPreview').textContent =
                    task || 'Instruksi tugas akan ditampilkan di sini.';
            }

            function formatDate(value) {
                if (!value) {
                    return 'Belum ditentukan';
                }

                const date = new Date(value + 'T00:00:00');

                return new Intl.DateTimeFormat('id-ID', {
                    day: '2-digit',
                    month: 'long',
                    year: 'numeric'
                }).format(date);
            }

            function updateDeadline() {
                const formatted = formatDate(deadlineInput.value);

                document.getElementById('summaryDeadline').textContent = formatted;
            }

            function updateStatus() {
                const selected = document.querySelector('input[name="status"]:checked');

                if (!selected) return;

                const labels = {
                    assigned: 'Ditugaskan',
                    in_progress: 'Sedang Dikerjakan',
                    completed: 'Selesai'
                };

                const colors = {
                    assigned: 'bg-blue-50 text-blue-700',
                    in_progress: 'bg-amber-50 text-amber-700',
                    completed: 'bg-green-50 text-green-700'
                };

                const statusLabel = labels[selected.value] || 'Ditugaskan';

                const summary = document.getElementById('summaryStatus');

                summary.textContent = statusLabel;
                summary.className = 'rounded-full px-3 py-1 text-[10px] font-bold ' + colors[selected.value];

                document.getElementById('statusSummary').textContent = statusLabel;
            }

            productionSelect.addEventListener('change', updateProduction);
            studentSelect.addEventListener('change', updateStudent);
            taskInput.addEventListener('input', updateTask);
            deadlineInput.addEventListener('change', updateDeadline);

            statusInputs.forEach(function (input) {
                input.addEventListener('change', updateStatus);
            });

            studentSearch.addEventListener('input', function () {
                const keyword = this.value.toLowerCase().trim();

                Array.from(studentSelect.options).forEach(function (option, index) {
                    if (index === 0) return;

                    const searchableText = (
                        (option.dataset.name || '') + ' ' +
                        (option.dataset.email || '')
                    ).toLowerCase();

                    option.hidden = keyword !== '' && !searchableText.includes(keyword);
                });
            });

            // Initial state
            updateProduction();
            updateStudent();
            updateTask();
            updateDeadline();
            updateStatus();
        });
    </script>
</x-app-layout>
