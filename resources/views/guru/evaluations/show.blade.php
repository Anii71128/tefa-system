<x-app-layout>
    <div class="p-6">

        @php
            $skill = (float) ($evaluation->skill_score ?? 0);
            $discipline = (float) ($evaluation->discipline_score ?? 0);
            $quality = (float) ($evaluation->quality_score ?? 0);

            $average = round(($skill + $discipline + $quality) / 3, 1);

            $scoreItems = [
                [
                    'label' => 'Keterampilan',
                    'description' => 'Kemampuan siswa dalam melaksanakan pekerjaan',
                    'value' => $skill,
                    'color' => '#3B82F6',
                    'background' => 'bg-blue-50',
                    'text' => 'text-blue-700',
                ],
                [
                    'label' => 'Disiplin',
                    'description' => 'Kedisiplinan dan tanggung jawab siswa',
                    'value' => $discipline,
                    'color' => '#8B5CF6',
                    'background' => 'bg-purple-50',
                    'text' => 'text-purple-700',
                ],
                [
                    'label' => 'Kualitas Kerja',
                    'description' => 'Kualitas hasil pekerjaan siswa',
                    'value' => $quality,
                    'color' => '#25764C',
                    'background' => 'bg-green-50',
                    'text' => 'text-[#25764C]',
                ],
            ];

            $scoreLabel = match (true) {
                $average >= 90 => 'Sangat Baik',
                $average >= 80 => 'Baik',
                $average >= 70 => 'Cukup',
                $average >= 60 => 'Perlu Ditingkatkan',
                default => 'Kurang',
            };
        @endphp

        {{-- Header --}}
        <div class="mb-7 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <div class="mb-2 flex items-center gap-2 text-xs font-medium text-gray-400">
                    <a href="{{ route('guru.evaluations.index') }}" class="transition hover:text-[#25764C]">
                        Akademik
                    </a>

                    <span>/</span>

                    <span>Evaluasi Siswa</span>

                    <span>/</span>

                    <span class="text-[#25764C]">Detail</span>
                </div>

                <h1 class="text-2xl font-bold tracking-tight text-gray-900">
                    Detail Evaluasi Siswa
                </h1>

                <p class="mt-1.5 text-sm text-gray-500">
                    Informasi lengkap hasil penilaian dan perkembangan siswa.
                </p>
            </div>

            <a href="{{ route('guru.evaluations.index') }}"
                class="inline-flex items-center justify-center gap-2 rounded-xl border border-gray-200 bg-white px-4 py-2.5 text-sm font-semibold text-gray-600 shadow-sm transition hover:border-[#25764C] hover:bg-green-50 hover:text-[#25764C]">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="m15 18-6-6 6-6" />
                    <path d="M20 12H9" />
                </svg>
                Kembali
            </a>
        </div>

        {{-- Success Message --}}
        @if (session('success'))
            <div class="mb-6 flex items-start gap-3 rounded-xl border border-green-200 bg-green-50 px-4 py-3.5">
                <svg xmlns="http://www.w3.org/2000/svg" class="mt-0.5 h-5 w-5 shrink-0 text-green-600" viewBox="0 0 24 24"
                    fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M20 6 9 17l-5-5" />
                    <circle cx="12" cy="12" r="10" />
                </svg>

                <p class="text-sm font-medium text-green-700">
                    {{ session('success') }}
                </p>
            </div>
        @endif

        {{-- Ringkasan Profil --}}
        <div class="mb-6 flex flex-col gap-4 lg:flex-row">

            {{-- Profil Siswa --}}
            <div class="flex-1 rounded-2xl border border-gray-200 bg-white p-5 shadow-sm">
                <div class="flex items-center gap-4">
                    <div
                        class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-green-50 text-xl font-bold text-[#25764C]">
                        {{ strtoupper(mb_substr($evaluation->student->name ?? 'S', 0, 1)) }}
                    </div>

                    <div class="min-w-0">
                        <p class="text-xs font-medium uppercase tracking-wider text-gray-400">
                            Siswa yang Dievaluasi
                        </p>

                        <h2 class="mt-1 truncate text-lg font-bold text-gray-900">
                            {{ $evaluation->student->name ?? 'Siswa' }}
                        </h2>

                        <p class="mt-0.5 truncate text-sm text-gray-500">
                            {{ $evaluation->student->email ?? '-' }}
                        </p>
                    </div>
                </div>
            </div>

            {{-- Produksi --}}
            <div class="flex-1 rounded-2xl border border-gray-200 bg-white p-5 shadow-sm">
                <div class="flex items-center gap-4">
                    <div
                        class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-blue-50 text-blue-600">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M3 21h18" />
                            <path d="M5 21V7l8-4v18" />
                            <path d="M19 21V11l-6-4" />
                            <path d="M9 9v.01M9 12v.01M9 15v.01" />
                            <path d="M16 13v.01M16 16v.01M16 19v.01" />
                        </svg>
                    </div>

                    <div class="min-w-0">
                        <p class="text-xs font-medium uppercase tracking-wider text-gray-400">
                            Proses Produksi
                        </p>

                        <h2 class="mt-1 text-lg font-bold text-gray-900">
                            Produksi #{{ $evaluation->production->id ?? '-' }}
                        </h2>

                        <p class="mt-0.5 truncate text-sm text-gray-500">
                            {{ $evaluation->production->product->name ?? 'Produk tidak tersedia' }}
                        </p>
                    </div>
                </div>
            </div>

        </div>

        {{-- Ringkasan Nilai --}}
        <div class="mb-6 overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">
            <div
                class="flex flex-col gap-3 border-b border-gray-100 px-6 py-5 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h2 class="text-base font-bold text-gray-900">
                        Ringkasan Hasil Evaluasi
                    </h2>

                    <p class="mt-1 text-xs text-gray-500">
                        Hasil perhitungan rata-rata dari tiga aspek penilaian.
                    </p>
                </div>

                <span
                    class="inline-flex w-fit items-center gap-2 rounded-lg bg-green-50 px-3 py-2 text-xs font-semibold text-[#25764C]">
                    <span class="h-2 w-2 rounded-full bg-[#25764C]"></span>
                    Hasil Evaluasi
                </span>
            </div>

            <div class="flex flex-col gap-6 p-6 md:flex-row md:items-center">

                {{-- Nilai Keseluruhan --}}
                <div class="flex items-center gap-5 md:w-1/3">
                    <div
                        class="flex h-24 w-24 shrink-0 flex-col items-center justify-center rounded-2xl border-4 border-green-100 bg-green-50">
                        <span class="text-3xl font-bold tracking-tight text-[#25764C]">
                            {{ $average }}
                        </span>

                        <span class="text-[10px] font-semibold text-gray-400">
                            / 100
                        </span>
                    </div>

                    <div>
                        <p class="text-xs font-medium text-gray-400">
                            Rata-rata Nilai
                        </p>

                        <h3 class="mt-1 text-xl font-bold text-gray-900">
                            {{ $scoreLabel }}
                        </h3>

                        <p class="mt-1 text-xs leading-5 text-gray-500">
                            Hasil gabungan seluruh aspek penilaian.
                        </p>
                    </div>
                </div>

                <div class="hidden h-20 w-px bg-gray-100 md:block"></div>

                {{-- Nilai Per Aspek --}}
                <div class="flex-1 flex flex-col gap-4 sm:flex-row">
                    @foreach ($scoreItems as $item)
                        <div class="flex-1 rounded-xl border border-gray-100 p-4">
                            <div class="flex items-center gap-2">
                                <span class="h-2.5 w-2.5 rounded-full"
                                    style="background-color: {{ $item['color'] }}"></span>

                                <p class="text-xs font-medium text-gray-500">
                                    {{ $item['label'] }}
                                </p>
                            </div>

                            <p class="mt-3 text-2xl font-bold text-gray-900">
                                {{ $item['value'] }}
                                <span class="text-xs font-medium text-gray-400">/100</span>
                            </p>
                        </div>
                    @endforeach
                </div>

            </div>
        </div>

        {{-- Grafik Penilaian --}}
        <div class="mb-6 overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">

            <div class="border-b border-gray-100 px-6 py-5">
                <h2 class="text-base font-bold text-gray-900">
                    Grafik Analisis Nilai
                </h2>

                <p class="mt-1 text-xs text-gray-500">
                    Visualisasi perbandingan nilai pada setiap aspek evaluasi.
                </p>
            </div>

            <div class="p-6">

                {{-- Legend --}}
                <div class="mb-7 flex flex-wrap items-center gap-x-6 gap-y-3">
                    @foreach ($scoreItems as $item)
                        <div class="flex items-center gap-2">
                            <span class="h-2.5 w-2.5 rounded-full" style="background-color: {{ $item['color'] }}"></span>

                            <span class="text-xs font-medium text-gray-500">
                                {{ $item['label'] }}
                            </span>
                        </div>
                    @endforeach
                </div>

                {{-- Bar Chart --}}
                <div class="space-y-7">
                    @foreach ($scoreItems as $item)
                        <div>
                            <div class="mb-2 flex flex-col gap-1 sm:flex-row sm:items-center sm:justify-between">
                                <div>
                                    <p class="text-sm font-semibold text-gray-800">
                                        {{ $item['label'] }}
                                    </p>

                                    <p class="mt-0.5 text-xs text-gray-400">
                                        {{ $item['description'] }}
                                    </p>
                                </div>

                                <span class="text-sm font-bold text-gray-900">
                                    {{ $item['value'] }} / 100
                                </span>
                            </div>

                            <div class="h-4 overflow-hidden rounded-full bg-gray-100">
                                <div class="h-full rounded-full transition-all duration-700" style="
                                            width: {{ max(0, min(100, $item['value'])) }}%;
                                            background-color: {{ $item['color'] }};
                                        ">
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                {{-- Skala Grafik --}}
                <div
                    class="mt-4 flex justify-between border-t border-gray-100 pt-3 text-[11px] font-medium text-gray-400">
                    <span>0</span>
                    <span>20</span>
                    <span>40</span>
                    <span>60</span>
                    <span>80</span>
                    <span>100</span>
                </div>

            </div>
        </div>

        {{-- Detail Informasi --}}
        <div class="mb-6 flex flex-col gap-6 lg:flex-row">

            {{-- Catatan Evaluasi --}}
            <div class="flex-1 overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">
                <div class="flex items-center gap-3 border-b border-gray-100 px-6 py-5">
                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-amber-50 text-amber-600">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M8 3H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-3" />
                            <path d="M16 3h5v5" />
                            <path d="m10 14 11-11" />
                            <path d="M8 16h3" />
                        </svg>
                    </div>

                    <div>
                        <h2 class="text-sm font-bold text-gray-900">
                            Catatan Evaluasi
                        </h2>

                        <p class="mt-0.5 text-xs text-gray-500">
                            Keterangan dan masukan dari evaluator.
                        </p>
                    </div>
                </div>

                <div class="p-6">
                    <div class="min-h-28 rounded-xl bg-gray-50 p-4">
                        <p class="whitespace-pre-line text-sm leading-7 text-gray-700">
                            {{ $evaluation->notes ?: 'Belum ada catatan evaluasi.' }}</p>
                    </div>
                </div>
            </div>

            {{-- Informasi Evaluator --}}
            <div class="flex-1 overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">
                <div class="flex items-center gap-3 border-b border-gray-100 px-6 py-5">
                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-blue-50 text-blue-600">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="8" r="4" />
                            <path d="M5 21v-2a7 7 0 0 1 14 0v2" />
                        </svg>
                    </div>

                    <div>
                        <h2 class="text-sm font-bold text-gray-900">
                            Informasi Evaluator
                        </h2>

                        <p class="mt-0.5 text-xs text-gray-500">
                            Guru yang melakukan penilaian.
                        </p>
                    </div>
                </div>

                <div class="space-y-5 p-6">

                    <div class="flex items-center gap-3">
                        <div
                            class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-green-50 text-sm font-bold text-[#25764C]">
                            {{ strtoupper(mb_substr($evaluation->evaluatedBy->name ?? 'G', 0, 1)) }}
                        </div>

                        <div class="min-w-0">
                            <p class="text-sm font-semibold text-gray-900">
                                {{ $evaluation->evaluatedBy->name ?? '-' }}
                            </p>

                            <p class="truncate text-xs text-gray-500">
                                {{ $evaluation->evaluatedBy->email ?? '-' }}
                            </p>
                        </div>
                    </div>

                    <div class="flex items-center gap-3 border-t border-gray-100 pt-4">
                        <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-gray-50 text-gray-500">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="3" y="4" width="18" height="17" rx="2" />
                                <path d="M16 2v4M8 2v4M3 10h18" />
                            </svg>
                        </div>

                        <div>
                            <p class="text-xs text-gray-400">
                                Tanggal Evaluasi
                            </p>

                            <p class="mt-0.5 text-sm font-semibold text-gray-800">
                                {{ $evaluation->created_at?->format('d M Y, H:i') ?? '-' }}
                            </p>
                        </div>
                    </div>

                </div>
            </div>

        </div>

        {{-- Informasi Produk --}}
        <div class="mb-6 rounded-2xl border border-gray-200 bg-white p-6 shadow-sm">
            <div class="mb-5 flex items-center gap-3">
                <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-green-50 text-[#25764C]">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="m21 8-9-5-9 5 9 5 9-5Z" />
                        <path d="m3 8 9 5 9-5" />
                        <path d="M3 8v8l9 5 9-5V8" />
                        <path d="M12 13v8" />
                    </svg>
                </div>

                <div>
                    <h2 class="text-sm font-bold text-gray-900">
                        Informasi Produksi
                    </h2>

                    <p class="mt-0.5 text-xs text-gray-500">
                        Detail produk yang menjadi objek evaluasi.
                    </p>
                </div>
            </div>

            <div class="flex flex-col gap-4 sm:flex-row">
                <div class="flex-1 rounded-xl bg-gray-50 p-4">
                    <p class="text-xs font-medium text-gray-400">
                        ID Produksi
                    </p>

                    <p class="mt-1 text-sm font-bold text-gray-900">
                        #{{ $evaluation->production->id ?? '-' }}
                    </p>
                </div>

                <div class="flex-1 rounded-xl bg-gray-50 p-4">
                    <p class="text-xs font-medium text-gray-400">
                        Nama Produk
                    </p>

                    <p class="mt-1 text-sm font-bold text-gray-900">
                        {{ $evaluation->production->product->name ?? '-' }}
                    </p>
                </div>

                <div class="flex-1 rounded-xl bg-gray-50 p-4">
                    <p class="text-xs font-medium text-gray-400">
                        Tanggal Evaluasi
                    </p>

                    <p class="mt-1 text-sm font-bold text-gray-900">
                        {{ $evaluation->created_at?->format('d M Y') ?? '-' }}
                    </p>
                </div>
            </div>
        </div>

        {{-- Action Buttons --}}
        <div
            class="flex flex-col-reverse gap-3 rounded-2xl border border-gray-200 bg-white p-5 shadow-sm sm:flex-row sm:items-center sm:justify-between">

            <a href="{{ route('guru.evaluations.index') }}"
                class="inline-flex items-center justify-center gap-2 rounded-xl border border-gray-200 px-5 py-2.5 text-sm font-semibold text-gray-600 transition hover:bg-gray-50">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="m15 18-6-6 6-6" />
                </svg>
                Kembali
            </a>

            <div class="flex flex-col gap-3 sm:flex-row">

                {{-- Edit --}}
                <a href="{{ route('guru.evaluations.edit', $evaluation) }}"
                    class="inline-flex items-center justify-center gap-2 rounded-xl bg-[#25764C] px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-[#1f6340]">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12 20h9" />
                        <path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L8 18l-4 1 1-4Z" />
                    </svg>
                    Edit Evaluasi
                </a>

                {{-- Hapus --}}
                <form action="{{ route('guru.evaluations.destroy', $evaluation) }}" method="POST"
                    onsubmit="return confirm('Apakah kamu yakin ingin menghapus evaluasi ini?')">
                    @csrf
                    @method('DELETE')

                    <button type="submit"
                        class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-red-50 px-5 py-2.5 text-sm font-semibold text-red-600 transition hover:bg-red-100">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M3 6h18" />
                            <path d="M8 6V4h8v2" />
                            <path d="m19 6-1 14H6L5 6" />
                            <path d="M10 11v5M14 11v5" />
                        </svg>
                        Hapus Evaluasi
                    </button>
                </form>

            </div>
        </div>

    </div>
</x-app-layout>