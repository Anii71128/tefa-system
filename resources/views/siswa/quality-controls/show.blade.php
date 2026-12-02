<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="text-xl font-bold tracking-tight text-[#202532]">
                Detail Hasil Quality Control
            </h2>
            <p class="mt-1 text-sm text-gray-500">
                Lihat hasil pemeriksaan dan catatan revisi dari guru.
            </p>
        </div>
    </x-slot>

    @php
        $statusConfig = [
            'passed' => [
                'label' => 'Lulus QC',
                'description' => 'Hasil pekerjaanmu telah diterima oleh guru.',
                'color' => 'text-green-700',
                'light' => 'bg-green-50',
                'border' => 'border-green-200',
                'dot' => 'bg-green-500',
                'icon' => 'M5 13l4 4L19 7',
            ],
            'revision' => [
                'label' => 'Perlu Revisi',
                'description' => 'Pekerjaanmu perlu diperbaiki sesuai catatan guru.',
                'color' => 'text-amber-700',
                'light' => 'bg-amber-50',
                'border' => 'border-amber-200',
                'dot' => 'bg-amber-500',
                'icon' => 'M12 9v4m0 4h.01M10.3 3.9 2.6 17.3A2 2 0 0 0 4.3 20h15.4a2 2 0 0 0 1.7-2.7L13.7 3.9a2 2 0 0 0-3.4 0Z',
            ],
            'pending' => [
                'label' => 'Menunggu Pemeriksaan',
                'description' => 'Pekerjaanmu sedang menunggu pemeriksaan guru.',
                'color' => 'text-blue-700',
                'light' => 'bg-blue-50',
                'border' => 'border-blue-200',
                'dot' => 'bg-blue-500',
                'icon' => 'M12 8v4l3 2m6-2a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z',
            ],
        ];

        $status = $statusConfig[$qualityControl->status]
            ?? $statusConfig['pending'];

        $productionStudent = $qualityControl->productionStudent;
    @endphp

    <div class="w-full min-w-0 bg-[#F4F5F7] py-6 sm:py-8">
        <div class="mx-auto flex w-full min-w-0 max-w-[1440px] flex-col gap-6 px-4 sm:px-6 lg:px-8">

            {{-- BREADCRUMB --}}
            <div class="flex flex-wrap items-center gap-2 text-sm text-gray-400">
                <a href="{{ route('siswa.dashboard') }}" class="transition hover:text-[#25764C]">
                    Dashboard
                </a>

                <span>/</span>

                <a href="{{ route('siswa.quality-controls.index') }}" class="transition hover:text-[#25764C]">
                    Hasil QC
                </a>

                <span>/</span>

                <span class="font-semibold text-[#25764C]">
                    Detail Hasil QC
                </span>
            </div>

            {{-- HEADER DETAIL --}}
            <section
                class="flex flex-col justify-between gap-4 rounded-2xl border border-gray-100 bg-white p-5 shadow-sm sm:flex-row sm:items-center sm:p-6">
                <div class="flex items-start gap-4">
                    <div
                        class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-green-50 text-[#25764C]">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                d="M9 12l2 2 4-4m5-3v8a2 2 0 0 1-2 2h-3l-3 3-3-3H6a2 2 0 0 1-2-2V7a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2Z" />
                        </svg>
                    </div>

                    <div class="min-w-0">
                        <p class="text-xs font-semibold uppercase tracking-wider text-gray-400">
                            Hasil Pemeriksaan Produksi
                        </p>

                        <h1 class="mt-1 break-words text-xl font-bold text-[#202532] sm:text-2xl">
                            {{ $qualityControl->production?->product?->name ?? 'Produk tidak tersedia' }}
                        </h1>

                        <p class="mt-1 text-sm text-gray-500">
                            Nomor QC:
                            <span class="font-semibold text-gray-700">
                                QC-{{ str_pad($qualityControl->id, 4, '0', STR_PAD_LEFT) }}
                            </span>
                        </p>
                    </div>
                </div>

                <a href="{{ route('siswa.quality-controls.index') }}"
                    class="inline-flex items-center justify-center gap-2 rounded-lg border border-gray-200 bg-white px-4 py-2.5 text-sm font-semibold text-gray-600 transition hover:bg-gray-50">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 18l-6-6 6-6" />
                    </svg>
                    Kembali
                </a>
            </section>

            {{-- STATUS QC --}}
            <section class="rounded-2xl border {{ $status['border'] }} {{ $status['light'] }} p-5 sm:p-6">
                <div class="flex flex-col gap-4 sm:flex-row sm:items-center">
                    <div
                        class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-white {{ $status['color'] }}">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="{{ $status['icon'] }}" />
                        </svg>
                    </div>

                    <div class="min-w-0">
                        <p class="text-xs font-bold uppercase tracking-wider {{ $status['color'] }}">
                            Status Pemeriksaan
                        </p>

                        <h2 class="mt-1 text-xl font-extrabold {{ $status['color'] }}">
                            {{ $status['label'] }}
                        </h2>

                        <p class="mt-1 text-sm text-gray-600">
                            {{ $status['description'] }}
                        </p>
                    </div>
                </div>
            </section>

            {{-- DETAIL QC --}}
            <section class="grid grid-cols-1 items-start gap-6 xl:grid-cols-3">

                {{-- CATATAN GURU --}}
                <div class="min-w-0 rounded-2xl border border-gray-100 bg-white p-5 shadow-sm sm:p-6 xl:col-span-2">
                    <div class="border-b border-gray-100 pb-5">
                        <h2 class="text-base font-bold text-[#202532]">
                            Catatan dan Hasil Pemeriksaan
                        </h2>

                        <p class="mt-1 text-sm text-gray-400">
                            Informasi pemeriksaan yang diberikan oleh guru.
                        </p>
                    </div>

                    <div class="mt-6 rounded-xl border border-gray-100 bg-gray-50 p-4 sm:p-5">
                        <div class="flex items-center gap-2">
                            <svg class="h-5 w-5 shrink-0 text-[#25764C]" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                    d="M8 10h8M8 14h5m-9 6 3-3h11a2 2 0 0 0 2-2V5a2 2 0 0 0-2-2H5a2 2 0 0 0-2 2v15Z" />
                            </svg>

                            <h3 class="text-sm font-bold text-[#202532]">
                                Masukan dari Guru
                            </h3>
                        </div>

                        <p class="mt-3 whitespace-pre-line break-words text-sm leading-relaxed text-gray-600">
                            {{ $qualityControl->notes ?: 'Belum ada catatan dari guru.' }}
                        </p>
                    </div>

                    {{-- INFORMASI TUGAS --}}
                    <div class="mt-6">
                        <h3 class="text-sm font-bold text-[#202532]">
                            Informasi Tugas
                        </h3>

                        <div class="mt-4 flex flex-col gap-4 rounded-xl border border-gray-100 p-4">
                            <div>
                                <p class="text-xs font-medium text-gray-400">
                                    Nama Tugas
                                </p>

                                <p class="mt-1 break-words text-sm font-semibold text-gray-800">
                                    {{ $productionStudent?->task ?: 'Tugas tidak tersedia' }}
                                </p>
                            </div>

                            <div class="border-t border-gray-100 pt-4">
                                <p class="text-xs font-medium text-gray-400">
                                    Progres Pengerjaan
                                </p>

                                <div class="mt-2 flex items-center gap-3">
                                    <div class="h-2 flex-1 overflow-hidden rounded-full bg-gray-100">
                                        <div class="h-full rounded-full bg-[#25764C]"
                                            style="width: {{ min(100, max(0, $productionStudent?->progress ?? 0)) }}%">
                                        </div>
                                    </div>

                                    <span class="text-sm font-bold text-[#25764C]">
                                        {{ $productionStudent?->progress ?? 0 }}%
                                    </span>
                                </div>
                            </div>

                            <div class="border-t border-gray-100 pt-4">
                                <p class="text-xs font-medium text-gray-400">
                                    Catatan Pekerjaan Siswa
                                </p>

                                <p class="mt-1 whitespace-pre-line break-words text-sm text-gray-700">
                                    {{ $productionStudent?->work_notes ?: 'Belum ada catatan pekerjaan.' }}
                                </p>
                            </div>
                        </div>
                    </div>

                    {{-- TOMBOL REVISI --}}
                    @if ($qualityControl->status === 'revision' && $productionStudent)
                        <div class="mt-6 rounded-xl border border-amber-200 bg-amber-50 p-4 sm:p-5">
                            <h3 class="text-sm font-bold text-amber-800">
                                Tugas Memerlukan Perbaikan
                            </h3>

                            <p class="mt-2 text-sm leading-relaxed text-amber-700">
                                Silakan baca catatan guru di atas, kemudian perbaiki pekerjaanmu melalui halaman progres.
                            </p>

                            <a href="{{ route('siswa.progress.edit', $productionStudent->id) }}"
                                class="mt-4 inline-flex items-center justify-center gap-2 rounded-xl bg-[#25764C] px-5 py-3 text-sm font-semibold text-white transition hover:bg-[#1D603D]">
                                Perbaiki Tugas
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M5 12h14m-7-7 7 7-7 7" />
                                </svg>
                            </a>
                        </div>
                    @endif
                </div>

                {{-- INFORMASI PEMERIKSAAN --}}
                <div class="min-w-0 overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-sm">
                    <div class="border-b border-gray-100 p-5">
                        <h2 class="text-base font-bold text-[#202532]">
                            Informasi Pemeriksaan
                        </h2>

                        <p class="mt-1 text-xs text-gray-400">
                            Detail pemeriksaan pekerjaanmu.
                        </p>
                    </div>

                    <div class="flex flex-col gap-5 p-5">
                        <div>
                            <p class="text-xs font-medium text-gray-400">
                                Nama Siswa
                            </p>

                            <p class="mt-1 break-words text-sm font-semibold text-gray-800">
                                {{ auth()->user()->name }}
                            </p>
                        </div>

                        <div class="border-t border-gray-100 pt-4">
                            <p class="text-xs font-medium text-gray-400">
                                Produk
                            </p>

                            <p class="mt-1 break-words text-sm font-semibold text-gray-800">
                                {{ $qualityControl->production?->product?->name ?? 'Produk tidak tersedia' }}
                            </p>
                        </div>

                        <div class="border-t border-gray-100 pt-4">
                            <p class="text-xs font-medium text-gray-400">
                                ID Produksi
                            </p>

                            <p class="mt-1 text-sm font-semibold text-gray-800">
                                #PRD-{{ str_pad($qualityControl->production_id, 4, '0', STR_PAD_LEFT) }}
                            </p>
                        </div>

                        <div class="border-t border-gray-100 pt-4">
                            <p class="text-xs font-medium text-gray-400">
                                Guru Pemeriksa
                            </p>

                            <p class="mt-1 break-words text-sm font-semibold text-gray-800">
                                {{ $qualityControl->checkedBy?->name ?? 'Belum tersedia' }}
                            </p>
                        </div>

                        <div class="border-t border-gray-100 pt-4">
                            <p class="text-xs font-medium text-gray-400">
                                Tanggal Pemeriksaan
                            </p>

                            <p class="mt-1 text-sm font-semibold text-gray-800">
                                {{ $qualityControl->checked_at?->format('d M Y') ?? '-' }}
                            </p>
                        </div>

                        <div class="border-t border-gray-100 pt-4">
                            <p class="text-xs font-medium text-gray-400">
                                Waktu Pemeriksaan
                            </p>

                            <p class="mt-1 text-sm font-semibold text-gray-800">
                                {{ $qualityControl->checked_at?->format('H:i') ?? '-' }} WIB
                            </p>
                        </div>
                    </div>

                    <div class="border-t border-gray-100 bg-gray-50 p-5">
                        <a href="{{ route('siswa.quality-controls.index') }}"
                            class="flex w-full items-center justify-center gap-2 rounded-xl bg-[#25764C] px-4 py-3 text-sm font-semibold text-white transition hover:bg-[#1D603D]">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15 18l-6-6 6-6" />
                            </svg>
                            Kembali ke Hasil QC
                        </a>
                    </div>
                </div>
            </section>
        </div>
    </div>
</x-app-layout>