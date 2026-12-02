<x-app-layout>

    <div class="min-h-screen min-w-0 bg-[#F3F4F6] py-6 sm:py-8">
        <div class="mx-auto w-full max-w-[1440px] space-y-5 px-4 sm:px-6 lg:px-8">

            {{-- ================================================ --}}
            {{-- PAGE HEADER --}}
            {{-- ================================================ --}}
            <section>
                <div class="mb-2 flex items-center gap-2 text-xs text-gray-400">
                    <a href="{{ route('siswa.progress.index') }}" class="transition hover:text-green-700">
                        Progres
                    </a>
                    <svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m9 18 6-6-6-6" />
                    </svg>
                    <span class="font-medium text-gray-600">
                        Update Progres Kerja
                    </span>
                </div>

                <div class="flex flex-wrap items-center gap-3">
                    <h1 class="text-xl font-bold tracking-tight text-[#202532] sm:text-2xl">
                        Progres Kerja
                    </h1>

                    <span
                        class="inline-flex items-center gap-1.5 rounded-full border border-green-200 bg-green-50 px-3 py-1 text-[11px] font-semibold text-green-700">
                        <span class="h-1.5 w-1.5 rounded-full bg-green-500"></span>
                        Shift 1 Berjalan
                    </span>
                </div>

                <p class="mt-1 text-xs text-gray-400 sm:text-sm">
                    Update aktivitas pekerjaanmu dan dokumentasikan hasil produksi harian.
                </p>
            </section>


            {{-- ================================================ --}}
            {{-- VALIDATION ERRORS --}}
            {{-- ================================================ --}}
            @if ($errors->any())
                <div class="rounded-xl border border-red-200 bg-red-50 p-4">
                    <div class="flex items-start gap-3">
                        <svg class="mt-0.5 h-5 w-5 shrink-0 text-red-500" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 9v3m0 4h.01M10.3 3.86 2.6 17.2A2 2 0 004.3 20h15.4a2 2 0 001.7-2.8L13.7 3.86a2 2 0 00-3.4 0z" />
                        </svg>

                        <div>
                            <p class="text-sm font-semibold text-red-700">
                                Terdapat kesalahan pada pengisian form.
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

            {{-- ================================================ --}}
            {{-- CATATAN REVISI DARI GURU --}}
            {{-- ================================================ --}}
            @if ($task->latestQualityControl?->status === 'revision')
                <section class="rounded-xl border border-amber-200 bg-amber-50 p-5 shadow-sm sm:p-6">
                    <div class="flex items-start gap-3">
                        <div
                            class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-amber-100 text-amber-700">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                    d="M12 9v3m0 4h.01M10.3 3.86 2.6 17.2A2 2 0 004.3 20h15.4a2 2 0 001.7-2.8L13.7 3.86a2 2 0 00-3.4 0z" />
                            </svg>
                        </div>

                        <div class="min-w-0 flex-1">
                            <h2 class="text-sm font-bold text-amber-800">
                                Tugas Memerlukan Revisi
                            </h2>

                            <p class="mt-1 text-xs leading-5 text-amber-700">
                                Guru meminta perbaikan pada tugas ini. Bacalah catatan berikut sebelum mengirim ulang.
                            </p>

                            <div class="mt-4 rounded-xl border border-amber-200 bg-white p-4">
                                <p class="text-[10px] font-bold uppercase tracking-wider text-gray-400">
                                    Catatan dari Guru
                                </p>

                                <p class="mt-2 whitespace-pre-line text-sm leading-6 text-gray-700">
                                    {{ $task->latestQualityControl->notes ?: 'Guru belum memberikan rincian revisi.' }}
                                </p>

                                <div class="mt-3 border-t border-gray-100 pt-3 text-xs text-gray-500">
                                    Pemeriksa:
                                    <span class="font-semibold text-gray-700">
                                        {{ $task->latestQualityControl->checkedBy?->name ?? 'Guru' }}
                                    </span>
                                </div>
                            </div>

                            <p class="mt-3 text-xs font-semibold text-amber-800">
                                Setelah diperbaiki, unggah file terbaru dan simpan progres tugas.
                            </p>
                        </div>
                    </div>
                </section>
            @endif


            {{-- ================================================ --}}
            {{-- MAIN FORM --}}
            {{-- ================================================ --}}
            <form action="{{ route('siswa.progress.update', $task->id) }}" method="POST" enctype="multipart/form-data"
                x-data="{
                    progress: Number(@js(old('progress', $task->progress ?? 0))),
                    selectedFile: '',
                    notes: @js(old('work_notes', $task->work_notes ?? ''))
                }">
                @csrf
                @method('PUT')

                <div
                    class="grid grid-cols-1 items-start gap-5 lg:grid-cols-[minmax(0,1fr)_320px] xl:grid-cols-[minmax(0,1fr)_350px]">

                    {{-- ======================================== --}}
                    {{-- LEFT COLUMN --}}
                    {{-- ======================================== --}}
                    <div class="min-w-0 space-y-5">


                        {{-- ==================================== --}}
                        {{-- PROGRESS CARD --}}
                        {{-- ==================================== --}}

                        {{-- ==================================== --}}
                        {{-- PROGRESS CARD --}}
                        {{-- ==================================== --}}
                        <section class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm sm:p-6">

                            {{-- HEADER --}}
                            <div class="flex flex-wrap items-start justify-between gap-3">
                                <div>
                                    <h2 class="text-base font-bold text-gray-800">
                                        Progress Pengerjaan
                                    </h2>
                                    <p class="mt-1 text-xs text-gray-400">
                                        Geser slider atau masukkan persentase capaian saat ini.
                                    </p>
                                </div>

                                <span
                                    class="inline-flex items-center gap-2 rounded-lg border border-gray-200 bg-gray-50 px-3 py-2 text-[11px] font-semibold text-gray-600">
                                    <svg class="h-4 w-4 text-green-600" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                            d="M4 19V5m0 14h16M8 15v-4m4 4V7m4 8V9m4 6V4" />
                                    </svg>
                                    Tahap {{ min(5, max(1, (int) ceil(max(0, min(100, (int) $task->progress)) / 20))) }}
                                    dari 5
                                </span>
                            </div>

                            {{-- SLIDER --}}
                            <div class="mt-5 rounded-xl border border-gray-100 bg-[#FAFBFC] px-4 py-6 sm:px-5">
                                <div class="flex items-center gap-4">

                                    <div class="min-w-0 flex-1">
                                        <input type="range" min="0" max="100" x-model.number="progress"
                                            class="h-3 w-full cursor-pointer appearance-none rounded-full bg-[#D1FAE5] accent-[#079669]"
                                            :style="'background: linear-gradient(to right, #079669 0%, #079669 ' + Math.min(100, Math.max(0, Number(progress) || 0)) + '%, #D1FAE5 ' + Math.min(100, Math.max(0, Number(progress) || 0)) + '%, #D1FAE5 100%)'">
                                    </div>

                                    <div
                                        class="flex w-[72px] shrink-0 items-center justify-center gap-1 rounded-lg border border-gray-200 bg-white px-2 py-2 shadow-sm">
                                        <input type="number" id="progress" name="progress" min="0" max="100" required
                                            x-model.number="progress"
                                            class="w-full border-0 bg-transparent p-0 text-center text-base font-bold text-green-700 focus:ring-0">
                                        <span class="text-sm font-semibold text-gray-400">%</span>
                                    </div>

                                </div>
                            </div>

                            {{-- PROGRESS BAR --}}
                            <div class="mt-4 h-2.5 w-full overflow-hidden rounded-full bg-gray-100">
                                <div class="h-full rounded-full bg-[#079669] transition-all duration-300"
                                    :style="'width: ' + Math.min(100, Math.max(0, Number(progress) || 0)) + '%'">
                                </div>
                            </div>

                            {{-- PROGRESS INFORMATION --}}
                            <div class="mt-4 flex flex-wrap items-center justify-between gap-3">

                                <div class="flex items-center gap-2">
                                    <span class="flex h-5 w-5 items-center justify-center rounded-full bg-green-100">
                                        <svg class="h-3 w-3 text-green-700" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                                d="m5 13 4 4L19 7" />
                                        </svg>
                                    </span>

                                    <span class="text-xs font-medium text-gray-600"
                                        x-text="'Tahap ' + Math.min(5, Math.max(1, Math.ceil((Number(progress) || 0) / 20))) + ' dari 5 — ' + (Number(progress) >= 100 ? 'Pekerjaan Selesai' : Number(progress) >= 80 ? 'Tahap Penyelesaian' : Number(progress) >= 60 ? 'Tahap Pengerjaan Lanjutan' : Number(progress) >= 40 ? 'Tahap Pengerjaan' : Number(progress) >= 20 ? 'Tahap Awal Pengerjaan' : 'Belum Dimulai')">
                                    </span>
                                </div>

                                <div class="flex items-center gap-2 text-xs">
                                    <span class="text-gray-500">Target Shift: <strong
                                            class="text-gray-700">80%</strong></span>

                                    <span
                                        class="rounded-md border border-amber-200 bg-amber-50 px-2 py-1 font-semibold text-amber-700"
                                        x-show="Number(progress) < 80">
                                        ↓ <span
                                            x-text="(80 - Math.max(0, Number(progress) || 0)) + '% dari target'"></span>
                                    </span>

                                    <span
                                        class="rounded-md border border-green-200 bg-green-50 px-2 py-1 font-semibold text-green-700"
                                        x-show="Number(progress) >= 80">
                                        <span
                                            x-text="Number(progress) === 80 ? 'Target tercapai' : 'Target terlampaui'"></span>
                                    </span>
                                </div>

                            </div>

                            @error('progress')
                                <p class="mt-2 text-xs text-red-600">{{ $message }}</p>
                            @enderror

                        </section>



                        {{-- ==================================== --}}
                        {{-- STATUS PEKERJAAN --}}
                        {{-- ==================================== --}}
                        <section class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm sm:p-6">

                            <div class="flex items-center justify-between gap-3">
                                <div>
                                    <h2 class="text-sm font-bold text-gray-800">
                                        Status Kerja Saat Ini
                                        <span class="text-red-500">*</span>
                                    </h2>

                                    <p class="mt-1 text-[11px] text-gray-400">
                                        Status pengerjaan tugas yang sedang berlangsung.
                                    </p>
                                </div>

                                <span
                                    class="flex h-9 w-9 items-center justify-center rounded-xl bg-green-50 text-green-600">
                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                            d="M12 8v4l3 2m6-2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                </span>
                            </div>

                            <div class="mt-5 grid grid-cols-3 gap-2 rounded-xl bg-gray-50 p-2">

                                <div class="flex flex-col items-center gap-2 rounded-lg px-2 py-3 text-center">
                                    <span class="h-2 w-2 rounded-full bg-gray-300"></span>
                                    <span class="text-[10px] font-medium text-gray-400">
                                        Mulai
                                    </span>
                                </div>

                                <div
                                    class="flex flex-col items-center gap-2 rounded-lg border border-green-100 bg-white px-2 py-3 text-center shadow-sm">
                                    <span class="h-2 w-2 rounded-full bg-green-500"></span>
                                    <span class="text-[10px] font-semibold text-green-700">
                                        @if ($task->status === 'completed')
                                            Selesai
                                        @elseif ($task->status === 'in_progress')
                                            Sedang Proses
                                        @else
                                            Menunggu
                                        @endif
                                    </span>
                                </div>

                                <div class="flex flex-col items-center gap-2 rounded-lg px-2 py-3 text-center">
                                    <span class="h-2 w-2 rounded-full bg-gray-300"></span>
                                    <span class="text-[10px] font-medium text-gray-400">
                                        Selesai Total
                                    </span>
                                </div>

                            </div>

                            <p class="mt-3 text-[10px] leading-relaxed text-gray-400">
                                Status ditampilkan berdasarkan status tugas yang tercatat pada sistem.
                            </p>

                        </section>


                        {{-- ==================================== --}}
                        {{-- WAKTU PENGERJAAN --}}
                        {{-- ==================================== --}}

                        {{-- ==================================== --}}
                        {{-- WORKING TIME --}}
                        {{-- ==================================== --}}

                        @php
                            $startTime = $task->created_at;
                            $deadline = $task->deadline;

                            $durationMinutes = ($startTime && $deadline)
                                ? abs($startTime->diffInMinutes($deadline))
                                : null;

                            $remainingMinutes = $deadline
                                ? now()->diffInMinutes($deadline, false)
                                : null;

                            $durationText = $durationMinutes !== null
                                ? intdiv($durationMinutes, 60) . ' Jam ' . ($durationMinutes % 60) . ' Menit'
                                : 'Belum tersedia';
                        @endphp

                        <section class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm sm:p-6">

                            {{-- HEADER --}}
                            <div class="flex flex-wrap items-start justify-between gap-3">

                                <div>
                                    <h2 class="text-sm font-bold text-gray-800">
                                        Waktu Pengerjaan
                                    </h2>

                                    <p class="mt-1 text-xs leading-relaxed text-gray-400">
                                        Catatan waktu mulai dan target sesi pengerjaan hari ini.
                                    </p>
                                </div>

                                {{-- DURASI --}}
                                <span
                                    class="inline-flex shrink-0 items-center gap-2 rounded-full border border-emerald-100 bg-emerald-50 px-3 py-2 text-[11px] font-semibold text-emerald-700">

                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <circle cx="12" cy="12" r="9" stroke-width="1.8" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                            d="M12 7v5l3 2" />
                                    </svg>

                                    Durasi: {{ $durationText }}
                                </span>

                            </div>

                            {{-- TIME INFORMATION --}}
                            <div class="mt-5 grid grid-cols-1 gap-3 sm:grid-cols-2">

                                {{-- WAKTU MULAI --}}
                                <div
                                    class="flex min-w-0 items-center gap-4 rounded-2xl border border-gray-200 bg-[#FAFBFC] p-4">

                                    {{-- ICON --}}
                                    <div
                                        class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl border border-gray-100 bg-white text-emerald-600 shadow-sm">

                                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <rect x="4" y="5" width="16" height="16" rx="2" stroke-width="1.8" />
                                            <path stroke-linecap="round" stroke-width="1.8"
                                                d="M8 3v4m8-4v4M4 10h16m-9 3h4" />
                                        </svg>

                                    </div>

                                    {{-- INFORMATION --}}
                                    <div class="min-w-0 flex-1">

                                        <p class="text-[10px] font-semibold uppercase tracking-wider text-gray-400">
                                            Waktu Mulai
                                        </p>

                                        <p class="mt-1.5 break-words text-sm font-bold leading-5 text-gray-800">
                                            {{ $startTime?->format('d M Y') ?? 'Belum tersedia' }}
                                        </p>

                                        <p class="mt-1 text-xs font-medium text-gray-500">
                                            {{ $startTime?->format('H:i') ?? '--:--' }} WIB
                                        </p>

                                    </div>

                                </div>

                                {{-- TARGET SELESAI --}}
                                <div
                                    class="flex min-w-0 items-center gap-3 rounded-2xl border border-gray-200 bg-[#FAFBFC] p-4">

                                    {{-- ICON --}}
                                    <div
                                        class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl border border-gray-100 bg-white text-emerald-600 shadow-sm">

                                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <circle cx="12" cy="12" r="9" stroke-width="1.8" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                                d="M12 7v5l3 2" />
                                        </svg>

                                    </div>

                                    {{-- INFORMATION --}}
                                    <div class="min-w-0 flex-1">

                                        <p class="text-[10px] font-semibold uppercase tracking-wider text-gray-400">
                                            Target Selesai Sesi
                                        </p>

                                        <p class="mt-1.5 break-words text-sm font-bold leading-5 text-gray-800">
                                            {{ $deadline?->format('d M Y') ?? 'Belum ditentukan' }}
                                        </p>

                                        <p class="mt-1 text-xs font-medium text-gray-500">
                                            {{ $deadline?->format('H:i') ?? '--:--' }} WIB
                                        </p>

                                    </div>

                                    {{-- REMAINING TIME --}}
                                    @if ($deadline)
                                        <div class="shrink-0">

                                            @if ($remainingMinutes > 0)
                                                @php
                                                    $remainingHours = intdiv((int) $remainingMinutes, 60);
                                                    $remainingMins = (int) $remainingMinutes % 60;
                                                @endphp

                                                <span
                                                    class="inline-flex max-w-[105px] rounded-lg border border-amber-200 bg-amber-50 px-2.5 py-2 text-[10px] font-semibold leading-4 text-amber-700">

                                                    @if ($remainingHours > 0)
                                                        Tersisa {{ $remainingHours }} jam
                                                        {{ $remainingMins > 0 ? $remainingMins . ' menit' : '' }}
                                                    @else
                                                        Tersisa {{ $remainingMins }} menit
                                                    @endif

                                                </span>

                                            @elseif ($remainingMinutes === 0)
                                                <span
                                                    class="rounded-lg border border-amber-200 bg-amber-50 px-2.5 py-2 text-[10px] font-semibold text-amber-700">
                                                    Tenggat sekarang
                                                </span>

                                            @else
                                                <span
                                                    class="rounded-lg border border-red-200 bg-red-50 px-2.5 py-2 text-[10px] font-semibold text-red-600">
                                                    Terlambat
                                                </span>
                                            @endif

                                        </div>
                                    @endif

                                </div>

                            </div>

                        </section>



                        {{-- ==================================== --}}
                        {{-- UPLOAD HASIL PRODUKSI --}}
                        {{-- ==================================== --}}

                        <section x-data="{
        selectedFile: '',
        selectedFileSize: '',
        selectedFileUrl: '',
        isImage: false,
        handleFile(event) {
            const file = event.target.files[0];

            if (!file) {
                this.selectedFile = '';
                this.selectedFileSize = '';
                this.selectedFileUrl = '';
                this.isImage = false;
                return;
            }

            this.selectedFile = file.name;
            this.selectedFileSize = (file.size / (1024 * 1024)).toFixed(1) + ' MB';
            this.isImage = file.type.startsWith('image/');

            if (this.selectedFileUrl) {
                URL.revokeObjectURL(this.selectedFileUrl);
            }

            this.selectedFileUrl = this.isImage
                ? URL.createObjectURL(file)
                : '';
        }
    }" class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm sm:p-6">
                            {{-- HEADER --}}
                            <div>
                                <h2 class="text-sm font-bold text-gray-800">
                                    Upload Hasil Produksi
                                    <span class="text-red-500">*</span>
                                </h2>

                                <p class="mt-1 text-xs text-gray-400">
                                    Dokumentasikan visual hasil sablon, cetakan, atau perakitan fisik
                                </p>
                            </div>

                            {{-- DROPZONE --}}
                            <div class="mt-5">
                                <label for="submission_file"
                                    class="group flex min-h-[195px] cursor-pointer flex-col items-center justify-center rounded-2xl border-2 border-dashed border-gray-200 bg-[#FCFDFE] px-5 py-8 text-center transition duration-200 hover:border-green-300 hover:bg-green-50/30">
                                    {{-- ICON CAMERA --}}
                                    <div
                                        class="flex h-14 w-14 items-center justify-center rounded-full border border-gray-200 bg-white text-gray-400 shadow-sm transition group-hover:border-green-200 group-hover:text-[#25764C]">
                                        <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7"
                                                d="M4 7h3l1.5-2h7L17 7h3a1 1 0 011 1v10a1 1 0 01-1 1H4a1 1 0 01-1-1V8a1 1 0 011-1Z" />
                                            <circle cx="12" cy="13" r="3.5" stroke-width="1.7" />
                                        </svg>
                                    </div>

                                    <p class="mt-4 text-sm font-semibold text-gray-700">
                                        Upload foto atau file dokumentasi kerja
                                    </p>

                                    <p class="mt-1 text-xs text-gray-400">
                                        Klik untuk memilih file dari perangkatmu
                                    </p>

                                    <p class="mt-2 text-[11px] text-gray-400">
                                        Format didukung JPG, PNG, PDF, DOC, XLS, PPT, ZIP · Maks. 10 MB
                                    </p>

                                    <input type="file" id="submission_file" name="submission_file"
                                        accept=".pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.jpg,.jpeg,.png,.zip"
                                        @change="handleFile($event)" class="hidden">
                                </label>

                                @error('submission_file')
                                    <p class="mt-2 text-xs font-medium text-red-600">
                                        {{ $message }}
                                    </p>
                                @enderror
                            </div>

                            {{-- FILE YANG BARU DIPILIH --}}
                            <template x-if="selectedFile">
                                <div class="mt-6">
                                    <p class="mb-3 text-[11px] font-bold uppercase tracking-wider text-gray-400">
                                        File Dipilih
                                    </p>

                                    <div
                                        class="flex flex-col gap-3 rounded-2xl border border-gray-200 bg-[#FAFBFC] p-3 sm:flex-row sm:items-center">
                                        {{-- THUMBNAIL --}}
                                        <div
                                            class="flex h-14 w-14 shrink-0 items-center justify-center overflow-hidden rounded-xl border border-gray-100 bg-white">
                                            <template x-if="isImage">
                                                <img :src="selectedFileUrl" alt="Preview file"
                                                    class="h-full w-full object-cover">
                                            </template>

                                            <template x-if="!isImage">
                                                <svg class="h-7 w-7 text-[#25764C]" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="1.7"
                                                        d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8l-6-6Z" />
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="1.7" d="M14 2v6h6M8 13h8M8 17h8" />
                                                </svg>
                                            </template>
                                        </div>

                                        {{-- FILE INFO --}}
                                        <div class="min-w-0 flex-1">
                                            <div class="flex flex-wrap items-center gap-2">
                                                <p class="max-w-full truncate text-sm font-semibold text-gray-800"
                                                    x-text="selectedFile"></p>

                                                <span
                                                    class="inline-flex shrink-0 items-center gap-1 rounded-md border border-emerald-200 bg-emerald-50 px-2 py-1 text-[10px] font-semibold text-emerald-600">
                                                    <svg class="h-3 w-3" fill="none" stroke="currentColor"
                                                        viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2" d="m5 12 4 4L19 6" />
                                                    </svg>
                                                    <span x-text="selectedFileSize"></span>
                                                </span>
                                            </div>

                                            <div class="mt-2 flex flex-wrap items-center gap-2">
                                                <p class="text-xs text-gray-400">
                                                    Siap diunggah
                                                </p>

                                                <span class="h-1 w-1 rounded-full bg-gray-300"></span>

                                                <span
                                                    class="inline-flex items-center gap-1 rounded-full border border-emerald-200 bg-emerald-50 px-2 py-1 text-[10px] font-medium text-emerald-600">
                                                    <svg class="h-3 w-3" fill="none" stroke="currentColor"
                                                        viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2" d="m5 12 4 4L19 6" />
                                                    </svg>
                                                    File dipilih
                                                </span>
                                            </div>
                                        </div>

                                        {{-- STATUS --}}
                                        <div class="flex shrink-0 items-center gap-2 sm:pr-2">
                                            <span
                                                class="inline-flex h-9 w-9 items-center justify-center rounded-lg bg-emerald-50 text-emerald-600">
                                                <svg class="h-5 w-5" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="1.8" d="m5 12 4 4L19 6" />
                                                </svg>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </template>

                            {{-- LAMPIRAN YANG SUDAH TERSIMPAN --}}
                            @if ($task->submission_file)
                                @php
                                    $extension = strtolower(pathinfo($task->submission_file, PATHINFO_EXTENSION));

                                    $isImageFile = in_array($extension, [
                                        'jpg',
                                        'jpeg',
                                        'png',
                                        'webp',
                                        'gif'
                                    ]);
                                @endphp

                                <div class="mt-6">
                                    <p class="mb-3 text-[11px] font-bold uppercase tracking-wider text-gray-400">
                                        Lampiran Tersimpan (1 File)
                                    </p>

                                    <div
                                        class="flex flex-col gap-3 rounded-2xl border border-gray-200 bg-[#FAFBFC] p-3 sm:flex-row sm:items-center">
                                        {{-- THUMBNAIL --}}
                                        <div
                                            class="flex h-14 w-14 shrink-0 items-center justify-center overflow-hidden rounded-xl border border-gray-100 bg-white">
                                            @if ($isImageFile)
                                                <img src="{{ asset('storage/' . $task->submission_file) }}"
                                                    alt="Lampiran hasil produksi" class="h-full w-full object-cover">
                                            @else
                                                <svg class="h-7 w-7 text-[#25764C]" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7"
                                                        d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8l-6-6Z" />
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7"
                                                        d="M14 2v6h6M8 13h8M8 17h8" />
                                                </svg>
                                            @endif
                                        </div>

                                        {{-- FILE INFO --}}
                                        <div class="min-w-0 flex-1">
                                            <p class="truncate text-sm font-semibold text-gray-800">
                                                {{ basename($task->submission_file) }}
                                            </p>

                                            <div class="mt-2 flex flex-wrap items-center gap-2">
                                                <p class="text-xs text-gray-400">
                                                    File berhasil dikumpulkan
                                                </p>

                                                <span class="h-1 w-1 rounded-full bg-gray-300"></span>

                                                <span
                                                    class="inline-flex items-center gap-1 rounded-full border border-emerald-200 bg-emerald-50 px-2 py-1 text-[10px] font-medium text-emerald-600">
                                                    <svg class="h-3 w-3" fill="none" stroke="currentColor"
                                                        viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2" d="m5 12 4 4L19 6" />
                                                    </svg>
                                                    Tersimpan
                                                </span>
                                            </div>
                                        </div>

                                        {{-- ACTION --}}
                                        <div class="flex shrink-0 items-center gap-2 sm:pr-2">
                                            <a href="{{ asset('storage/' . $task->submission_file) }}" target="_blank"
                                                rel="noopener noreferrer" title="Lihat lampiran"
                                                class="inline-flex h-9 w-9 items-center justify-center rounded-lg border border-gray-200 bg-white text-gray-400 transition hover:border-green-300 hover:bg-green-50 hover:text-[#25764C]">
                                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                                        d="M2.5 12s3.5-7 9.5-7 9.5 7 9.5 7-3.5 7-9.5 7-9.5-7-9.5-7Z" />
                                                    <circle cx="12" cy="12" r="3" stroke-width="1.8" />
                                                </svg>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </section>

                    </div>


                    {{-- ======================================== --}}
                    {{-- RIGHT COLUMN --}}
                    {{-- ======================================== --}}
                    <div class="min-w-0 space-y-5">



                        {{-- ==================================== --}}
                        {{-- TASK INFORMATION --}}
                        {{-- ==================================== --}}
                        <section class="overflow-hidden rounded-2xl border border-gray-200 bg-white p-5 shadow-sm">

                            {{-- HEADER: ID TUGAS & BADGE --}}
                            <div class="flex items-center justify-between gap-2">

                                <div class="flex min-w-0 items-center gap-2">
                                    <span
                                        class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg border border-emerald-100 bg-emerald-50 text-[#25764C]">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                                d="m12 3 9 5-9 5-9-5 9-5Z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                                d="M3 8v9l9 5 9-5V8M12 13v9" />
                                        </svg>
                                    </span>

                                    <span class="truncate text-sm font-bold text-[#25764C]">
                                        #TSK-{{ str_pad($task->id, 4, '0', STR_PAD_LEFT) }}
                                    </span>
                                </div>

                                <span
                                    class="shrink-0 rounded-md bg-gray-100 px-2.5 py-1.5 text-[10px] font-semibold text-gray-600">
                                    Tugas Produksi
                                </span>
                            </div>

                            {{-- NAMA PRODUK --}}
                            <div class="mt-4">
                                <h2 class="text-base font-bold leading-6 text-[#202532]">
                                    {{ $task->production?->product?->name ?? 'Produk tidak tersedia' }}
                                </h2>
                            </div>

                            {{-- GAMBAR PRODUK --}}
                            <div class="mt-4 h-[170px] overflow-hidden rounded-xl bg-gray-100">

                                @if ($task->production?->product?->image)
                                    <img src="{{ asset('storage/' . $task->production->product->image) }}"
                                        alt="{{ $task->production->product->name }}" class="h-full w-full object-cover">
                                @else
                                    <div class="flex h-full flex-col items-center justify-center gap-2 text-gray-400">
                                        <svg class="h-10 w-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <rect x="3" y="3" width="18" height="18" rx="2" stroke-width="1.5" />
                                            <circle cx="8.5" cy="8.5" r="1.5" stroke-width="1.5" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                                d="m21 15-5-5L5 21" />
                                        </svg>
                                        <span class="text-xs font-medium">Gambar produk belum tersedia</span>
                                    </div>
                                @endif

                            </div>

                            {{-- DESKRIPSI PEKERJAAN --}}
                            <div class="mt-4 border-b border-gray-100 pb-4">
                                <p class="text-xs leading-relaxed text-gray-500">
                                    {{ $task->task }}
                                </p>
                            </div>

                            {{-- INFORMASI PRODUK --}}
                            <div class="divide-y divide-gray-100">

                                {{-- PRODUK --}}
                                <div class="flex items-start justify-between gap-3 py-3">
                                    <span class="text-xs text-gray-500">
                                        Produk
                                    </span>

                                    <span class="max-w-[60%] text-right text-xs font-semibold text-gray-800">
                                        {{ $task->production?->product?->name ?? 'Belum tersedia' }}
                                    </span>
                                </div>

                                {{-- STATUS --}}
                                <div class="flex items-center justify-between gap-3 py-3">
                                    <span class="text-xs text-gray-500">
                                        Status Pekerjaan
                                    </span>

                                    @if ($task->status === 'completed')
                                        <span
                                            class="inline-flex items-center gap-1 rounded-md bg-emerald-50 px-2 py-1 text-[10px] font-semibold text-emerald-700">
                                            <svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="m5 12 4 4L19 6" />
                                            </svg>
                                            Selesai
                                        </span>
                                    @elseif ($task->status === 'in_progress')
                                        <span
                                            class="rounded-md bg-blue-50 px-2 py-1 text-[10px] font-semibold text-blue-600">
                                            Sedang Proses
                                        </span>
                                    @else
                                        <span
                                            class="rounded-md bg-amber-50 px-2 py-1 text-[10px] font-semibold text-amber-700">
                                            Menunggu
                                        </span>
                                    @endif
                                </div>

                                {{-- DEADLINE --}}
                                <div class="flex items-center justify-between gap-3 py-3">
                                    <span class="text-xs text-gray-500">
                                        Tenggat Waktu
                                    </span>

                                    <span
                                        class="inline-flex items-center gap-1.5 text-right text-xs font-semibold text-rose-600">
                                        <svg class="h-3.5 w-3.5 shrink-0" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <rect x="3" y="5" width="18" height="16" rx="2" stroke-width="1.7" />
                                            <path stroke-linecap="round" stroke-width="1.7" d="M16 3v4M8 3v4M3 10h18" />
                                        </svg>

                                        {{ $task->deadline?->format('d M Y') ?? 'Belum ditentukan' }}
                                    </span>
                                </div>

                                {{-- GURU / INSTRUKTUR --}}
                                <div class="flex items-center justify-between gap-3 py-3">
                                    <span class="text-xs text-gray-500">
                                        Instruktur
                                    </span>

                                    <span class="max-w-[60%] text-right text-xs font-semibold text-gray-800">
                                        {{ $task->production?->guru?->name ?? 'Belum tersedia' }}
                                    </span>
                                </div>

                            </div>

                        </section>




                        {{-- ==================================== --}}
                        {{-- NOTES AND EVALUATION --}}
                        {{-- ==================================== --}}
                        <section x-data="{
        obstacle: @js($task->work_notes ?? ''),
        solution: '',
        get totalCharacters() {
            return this.obstacle.length + this.solution.length;
        },
        resetNotes() {
            this.obstacle = '';
            this.solution = '';
        }
    }" class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm sm:p-6">

                            {{-- HEADER --}}
                            <div>
                                <h2 class="text-sm font-bold text-gray-800">
                                    Catatan & Evaluasi Lapangan
                                </h2>

                                <p class="mt-1 text-xs leading-relaxed text-gray-400">
                                    Catat kendala operasional serta mitigasi pemecahan masalah yang dilakukan.
                                </p>
                            </div>

                            {{-- HIDDEN INPUT: DIGABUNG KE work_notes --}}
                            <input type="hidden" name="work_notes" :value="
            'Kendala di Lapangan:\n' + obstacle +
            '\n\nSolusi / Tindakan Penanganan:\n' + solution
        ">

                            {{-- KENDALA DI LAPANGAN --}}
                            <div class="mt-5">

                                <div class="mb-2 flex flex-wrap items-center justify-between gap-2">
                                    <label for="obstacle_notes"
                                        class="flex items-center gap-2 text-xs font-bold text-rose-600">

                                        <svg class="h-4 w-4 shrink-0" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                                d="M12 9v3m0 4h.01M10.3 3.86 2.6 17.2A2 2 0 004.3 20h15.4a2 2 0 001.7-2.8L13.7 3.86a2 2 0 00-3.4 0z" />
                                        </svg>

                                        Kendala di Lapangan
                                    </label>

                                    <span class="text-[10px] text-gray-400">
                                        (Opsional)
                                        <span x-text="obstacle.length"></span>/300
                                    </span>
                                </div>

                                <textarea id="obstacle_notes" x-model="obstacle" maxlength="300" rows="4"
                                    placeholder="Tuliskan kendala yang ditemukan selama proses pengerjaan..."
                                    class="w-full resize-none rounded-2xl border border-rose-200 bg-rose-50/50 px-3.5 py-3.5 text-xs leading-6 text-gray-700 placeholder:text-gray-400 transition focus:border-rose-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-rose-100"></textarea>

                            </div>

                            {{-- SOLUSI / TINDAKAN --}}
                            <div class="mt-5">

                                <div class="mb-2 flex flex-wrap items-center justify-between gap-2">
                                    <label for="solution_notes"
                                        class="flex items-center gap-2 text-xs font-bold text-emerald-700">

                                        <svg class="h-4 w-4 shrink-0" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                                d="M9 18h6m-5 3h4m-2-19a7 7 0 00-4 12.75c.6.4 1 1.05 1 1.75h6c0-.7.4-1.35 1-1.75A7 7 0 0012 2z" />
                                        </svg>

                                        Solusi / Tindakan Penanganan
                                    </label>

                                    <span class="text-[10px] text-gray-400">
                                        (Opsional)
                                        <span x-text="solution.length"></span>/300
                                    </span>
                                </div>

                                <textarea id="solution_notes" x-model="solution" maxlength="300" rows="4"
                                    placeholder="Tuliskan solusi atau tindakan yang dilakukan untuk mengatasi kendala..."
                                    class="w-full resize-none rounded-2xl border border-emerald-200 bg-emerald-50/50 px-3.5 py-3.5 text-xs leading-6 text-gray-700 placeholder:text-gray-400 transition focus:border-emerald-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-100"></textarea>

                            </div>

                            {{-- INFORMASI --}}
                            <div class="mt-5 flex items-center gap-2 border-t border-gray-100 pt-4">
                                <svg class="h-4 w-4 shrink-0 text-gray-400" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                        d="M12 8h.01M11 12h1v4h1m8-4a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>

                                <p class="text-[10px] leading-5 text-gray-400">
                                    Pastikan catatan sesuai dengan kondisi pekerjaan yang sebenarnya.
                                </p>
                            </div>

                            {{-- ERROR VALIDATION --}}
                            @error('work_notes')
                                <p class="mt-2 text-xs text-red-600">{{ $message }}</p>
                            @enderror

                            {{-- ACTION BUTTONS --}}
                            <div class="mt-5 flex flex-col-reverse gap-3 sm:flex-row">

                                {{-- RESET --}}
                                <button type="button" @click="resetNotes()"
                                    class="inline-flex flex-1 items-center justify-center gap-2 rounded-xl border border-gray-200 bg-white px-4 py-3 text-xs font-semibold text-gray-600 transition hover:border-gray-300 hover:bg-gray-50">

                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                            d="M6 6l12 12M18 6 6 18" />
                                    </svg>

                                    Batal / Reset
                                </button>

                                {{-- SUBMIT --}}
                                <button type="submit"
                                    class="inline-flex flex-1 items-center justify-center gap-2 rounded-xl bg-[#168653] px-4 py-3 text-xs font-bold text-white shadow-sm transition hover:bg-[#116D43] focus:outline-none focus:ring-4 focus:ring-green-100">

                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="m5 12 4 4L19 6" />
                                    </svg>

                                    Simpan Progres
                                </button>

                            </div>

                            {{-- FOOTER --}}
                            <p class="mt-4 text-center text-[10px] leading-5 text-gray-400">
                                Klik Simpan Progres untuk mengirim update pekerjaan ke instruktur.
                            </p>

                        </section>

                    </div>

                </div>
            </form>

        </div>
    </div>

</x-app-layout>