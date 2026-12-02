<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="text-xl font-bold tracking-tight text-[#202532]">
                Detail Evaluasi
            </h2>
            <p class="mt-1 text-sm text-gray-500">
                Lihat hasil penilaian dan evaluasi pekerjaan produksimu.
            </p>
        </div>
    </x-slot>

    @php
        $skill = (int) ($evaluation->skill_score ?? 0);
        $discipline = (int) ($evaluation->discipline_score ?? 0);
        $quality = (int) ($evaluation->quality_score ?? 0);

        $average = round(($skill + $discipline + $quality) / 3);

        $scores = [
            [
                'label' => 'Keterampilan',
                'description' => 'Kemampuan dalam menyelesaikan pekerjaan.',
                'value' => $skill,
                'color' => 'bg-emerald-500',
                'light' => 'bg-emerald-50',
                'text' => 'text-emerald-700',
                'icon' => 'M9 12l2 2 4-4m5-3v8a2 2 0 0 1-2 2h-3l-3 3-3-3H6a2 2 0 0 1-2-2V7a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2Z',
            ],
            [
                'label' => 'Kedisiplinan',
                'description' => 'Kedisiplinan dan tanggung jawab kerja.',
                'value' => $discipline,
                'color' => 'bg-blue-500',
                'light' => 'bg-blue-50',
                'text' => 'text-blue-700',
                'icon' => 'M12 8v4l3 2m6-2a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z',
            ],
            [
                'label' => 'Kualitas Pekerjaan',
                'description' => 'Kualitas hasil pekerjaan yang dihasilkan.',
                'value' => $quality,
                'color' => 'bg-violet-500',
                'light' => 'bg-violet-50',
                'text' => 'text-violet-700',
                'icon' => 'M12 3l2.2 5.2L20 10l-5.8 1.8L12 17l-2.2-5.2L4 10l5.8-1.8L12 3Z',
            ],
        ];
    @endphp

    <div class="w-full min-w-0 bg-[#F4F5F7] py-6 sm:py-8">
        <div class="mx-auto flex w-full min-w-0 max-w-[1440px] flex-col gap-6 px-4 sm:px-6 lg:px-8">

            {{-- BREADCRUMB --}}
            <div class="flex flex-wrap items-center gap-2 text-sm text-gray-400">
                <a href="{{ route('siswa.dashboard') }}" class="transition hover:text-[#25764C]">
                    Dashboard
                </a>

                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m9 18 6-6-6-6" />
                </svg>

                <a href="{{ route('siswa.evaluations.index') }}" class="transition hover:text-[#25764C]">
                    Evaluasi
                </a>

                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m9 18 6-6-6-6" />
                </svg>

                <span class="font-semibold text-[#25764C]">
                    Detail Evaluasi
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
                            Hasil Evaluasi Produksi
                        </p>

                        <h1 class="mt-1 break-words text-xl font-bold text-[#202532] sm:text-2xl">
                            {{ $evaluation->production?->product?->name ?? 'Produk tidak tersedia' }}
                        </h1>

                        <p class="mt-1 text-sm text-gray-500">
                            Nomor evaluasi:
                            <span class="font-semibold text-gray-700">
                                EV-{{ str_pad($evaluation->id, 4, '0', STR_PAD_LEFT) }}
                            </span>
                        </p>
                    </div>
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    <span
                        class="inline-flex items-center gap-2 rounded-lg border border-green-200 bg-green-50 px-3 py-2 text-xs font-semibold text-[#25764C]">
                        <span class="h-2 w-2 rounded-full bg-green-500"></span>
                        Evaluasi Tersedia
                    </span>

                    <a href="{{ route('siswa.evaluations.index') }}"
                        class="inline-flex items-center gap-2 rounded-lg border border-gray-200 bg-white px-4 py-2.5 text-sm font-semibold text-gray-600 transition hover:bg-gray-50">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 18l-6-6 6-6" />
                        </svg>
                        Kembali
                    </a>
                </div>
            </section>

            {{-- RINGKASAN NILAI --}}
            <section class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4">

                {{-- RATA-RATA --}}
                <div class="rounded-2xl border border-green-100 bg-white p-5 shadow-sm">
                    <div class="flex items-center justify-between">
                        <p class="text-xs font-bold uppercase tracking-wider text-gray-400">
                            Nilai Rata-rata
                        </p>

                        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-green-50 text-[#25764C]">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                    d="M4 19V5m0 14h16M8 15v-4m4 4V7m4 8V9m4 6V4" />
                            </svg>
                        </div>
                    </div>

                    <div class="mt-5 flex items-end gap-2">
                        <span class="text-4xl font-extrabold tracking-tight text-[#202532]">
                            {{ $average }}
                        </span>
                        <span class="mb-1 text-sm font-medium text-gray-400">/ 100</span>
                    </div>

                    <p class="mt-2 text-xs text-gray-500">
                        Rata-rata dari tiga aspek penilaian.
                    </p>
                </div>

                {{-- KETERAMPILAN --}}
                @foreach ($scores as $score)
                    <div class="rounded-2xl border border-gray-100 bg-white p-5 shadow-sm">
                        <div class="flex items-center justify-between gap-2">
                            <p class="text-xs font-bold uppercase tracking-wider text-gray-400">
                                {{ $score['label'] }}
                            </p>

                            <div
                                class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl {{ $score['light'] }} {{ $score['text'] }}">
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                        d="{{ $score['icon'] }}" />
                                </svg>
                            </div>
                        </div>

                        <div class="mt-5 flex items-end gap-2">
                            <span class="text-4xl font-extrabold tracking-tight text-[#202532]">
                                {{ $score['value'] }}
                            </span>
                            <span class="mb-1 text-sm font-medium text-gray-400">/ 100</span>
                        </div>

                        <div class="mt-4 h-2 w-full overflow-hidden rounded-full bg-gray-100">
                            <div class="h-full rounded-full {{ $score['color'] }} transition-all duration-500"
                                style="width: {{ min(100, max(0, $score['value'])) }}%">
                            </div>
                        </div>
                    </div>
                @endforeach
            </section>

            {{-- DETAIL EVALUASI --}}
            <section class="grid grid-cols-1 items-start gap-6 xl:grid-cols-3">

                {{-- ASPEK PENILAIAN --}}
                <div class="min-w-0 rounded-2xl border border-gray-100 bg-white p-5 shadow-sm sm:p-6 xl:col-span-2">
                    <div class="border-b border-gray-100 pb-5">
                        <h2 class="text-base font-bold text-[#202532]">
                            Rincian Hasil Penilaian
                        </h2>
                        <p class="mt-1 text-sm text-gray-400">
                            Berikut hasil penilaian dari guru terhadap pekerjaanmu.
                        </p>
                    </div>

                    <div class="mt-6 flex flex-col gap-7">
                        @foreach ($scores as $score)
                            <div>
                                <div class="mb-3 flex flex-wrap items-center justify-between gap-2">
                                    <div>
                                        <h3 class="text-sm font-bold text-gray-800">
                                            {{ $score['label'] }}
                                        </h3>
                                        <p class="mt-1 text-xs text-gray-400">
                                            {{ $score['description'] }}
                                        </p>
                                    </div>

                                    <span
                                        class="rounded-lg {{ $score['light'] }} px-3 py-1.5 text-sm font-bold {{ $score['text'] }}">
                                        {{ $score['value'] }}/100
                                    </span>
                                </div>

                                <div class="h-3 w-full overflow-hidden rounded-full bg-gray-100">
                                    <div class="h-full rounded-full {{ $score['color'] }} transition-all duration-500"
                                        style="width: {{ min(100, max(0, $score['value'])) }}%">
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    {{-- CATATAN GURU --}}
                    <div class="mt-8 rounded-xl border border-green-100 bg-green-50/50 p-4 sm:p-5">
                        <div class="flex items-center gap-2">
                            <svg class="h-5 w-5 shrink-0 text-[#25764C]" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                    d="M8 10h8M8 14h5m-9 6 3-3h11a2 2 0 0 0 2-2V5a2 2 0 0 0-2-2H5a2 2 0 0 0-2 2v15Z" />
                            </svg>

                            <h3 class="text-sm font-bold text-[#25764C]">
                                Catatan dan Masukan Guru
                            </h3>
                        </div>

                        <p class="mt-3 whitespace-pre-line break-words text-sm leading-relaxed text-gray-600">
                            {{ $evaluation->notes ?: 'Belum ada catatan atau masukan dari guru.' }}
                        </p>
                    </div>
                </div>

                {{-- INFORMASI EVALUASI --}}
                <div class="min-w-0 overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-sm">
                    <div class="border-b border-gray-100 p-5">
                        <h2 class="text-base font-bold text-[#202532]">
                            Informasi Evaluasi
                        </h2>
                        <p class="mt-1 text-xs text-gray-400">
                            Informasi terkait penilaian pekerjaanmu.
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
                                {{ $evaluation->production?->product?->name ?? 'Produk tidak tersedia' }}
                            </p>
                        </div>

                        <div class="border-t border-gray-100 pt-4">
                            <p class="text-xs font-medium text-gray-400">
                                ID Produksi
                            </p>
                            <p class="mt-1 text-sm font-semibold text-gray-800">
                                #PRD-{{ str_pad($evaluation->production_id, 4, '0', STR_PAD_LEFT) }}
                            </p>
                        </div>

                        <div class="border-t border-gray-100 pt-4">
                            <p class="text-xs font-medium text-gray-400">
                                Guru Penilai
                            </p>
                            <p class="mt-1 break-words text-sm font-semibold text-gray-800">
                                {{ $evaluation->evaluatedBy?->name ?? 'Belum tersedia' }}
                            </p>
                        </div>

                        <div class="border-t border-gray-100 pt-4">
                            <p class="text-xs font-medium text-gray-400">
                                Tanggal Evaluasi
                            </p>
                            <div class="mt-1 flex items-center gap-2 text-sm font-semibold text-gray-800">
                                <svg class="h-4 w-4 shrink-0 text-gray-400" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                        d="M8 7V3m8 4V3M4 11h16M5 5h14a1 1 0 0 1 1 1v14H4V6a1 1 0 0 1 1-1Z" />
                                </svg>

                                {{ $evaluation->created_at?->format('d M Y') ?? '-' }}
                            </div>
                        </div>

                        <div class="border-t border-gray-100 pt-4">
                            <p class="text-xs font-medium text-gray-400">
                                Waktu Evaluasi
                            </p>
                            <p class="mt-1 text-sm font-semibold text-gray-800">
                                {{ $evaluation->created_at?->format('H:i') ?? '-' }} WIB
                            </p>
                        </div>
                    </div>

                    <div class="border-t border-gray-100 bg-gray-50 p-5">
                        <a href="{{ route('siswa.evaluations.index') }}"
                            class="flex w-full items-center justify-center gap-2 rounded-xl bg-[#25764C] px-4 py-3 text-sm font-semibold text-white transition hover:bg-[#1D603D]">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15 18l-6-6 6-6" />
                            </svg>
                            Kembali ke Evaluasi
                        </a>
                    </div>
                </div>
            </section>

        </div>
    </div>
</x-app-layout>