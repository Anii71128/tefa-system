<x-app-layout>
    <div class="p-6">

        {{-- Header --}}
        <div class="mb-7 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <div class="mb-2 flex items-center gap-2 text-xs font-medium text-gray-400">
                    <span>Akademik</span>
                    <span>/</span>
                    <span class="text-[#25764C]">Evaluasi Siswa</span>
                </div>

                <h1 class="text-2xl font-bold tracking-tight text-gray-900">
                    Evaluasi Siswa
                </h1>

                <p class="mt-1.5 text-sm text-gray-500">
                    Kelola dan pantau hasil penilaian siswa berdasarkan proses produksi.
                </p>
            </div>

            <a href="{{ route('guru.evaluations.create') }}"
                class="inline-flex items-center justify-center gap-2 rounded-xl bg-[#25764C] px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-[#1f6340] hover:shadow-md">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M12 5v14" />
                    <path d="M5 12h14" />
                </svg>
                Tambah Evaluasi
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

        {{-- Statistik Evaluasi --}}
        @php
            $pageEvaluations = $evaluations->getCollection();

            $totalEvaluation = $pageEvaluations->count();

            $averageSkill = $totalEvaluation > 0
                ? round($pageEvaluations->avg('skill_score'), 1)
                : 0;

            $averageDiscipline = $totalEvaluation > 0
                ? round($pageEvaluations->avg('discipline_score'), 1)
                : 0;

            $averageQuality = $totalEvaluation > 0
                ? round($pageEvaluations->avg('quality_score'), 1)
                : 0;

            $averageOverall = $totalEvaluation > 0
                ? round(($averageSkill + $averageDiscipline + $averageQuality) / 3, 1)
                : 0;

            $statistics = [
                [
                    'label' => 'Keterampilan',
                    'value' => $averageSkill,
                    'color' => '#3B82F6',
                ],
                [
                    'label' => 'Disiplin',
                    'value' => $averageDiscipline,
                    'color' => '#8B5CF6',
                ],
                [
                    'label' => 'Kualitas',
                    'value' => $averageQuality,
                    'color' => '#25764C',
                ],
            ];

            $highestAspect = collect($statistics)->sortByDesc('value')->first();
        @endphp

        {{-- Statistik Cards --}}
        <div class="mb-7 flex flex-col gap-4 sm:flex-row">

            {{-- Total Evaluasi --}}
            <div class="flex-1 rounded-2xl border border-gray-200 bg-white p-5 shadow-sm">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-500">
                            Total Evaluasi
                        </p>

                        <h3 class="mt-3 text-3xl font-bold tracking-tight text-gray-900">
                            {{ $evaluations->total() }}
                        </h3>

                        <p class="mt-1 text-xs text-gray-400">
                            Seluruh data evaluasi
                        </p>
                    </div>

                    <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-green-50 text-[#25764C]">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2" />
                            <circle cx="10" cy="7" r="4" />
                            <path d="M20 8v6" />
                            <path d="M23 11h-6" />
                        </svg>
                    </div>
                </div>
            </div>

            {{-- Rata-rata Nilai --}}
            <div class="flex-1 rounded-2xl border border-gray-200 bg-white p-5 shadow-sm">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-500">
                            Rata-rata Nilai
                        </p>

                        <div class="mt-2 flex items-baseline gap-1">
                            <h3 class="text-3xl font-bold tracking-tight text-[#25764C]">
                                {{ $averageOverall }}
                            </h3>

                            <span class="text-sm font-medium text-gray-400">/ 100</span>
                        </div>

                        <p class="mt-1 text-xs text-gray-400">
                            Rata-rata tiga aspek penilaian
                        </p>
                    </div>

                    <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-blue-50 text-blue-600">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M3 3v18h18" />
                            <path d="m19 9-5 5-4-4-5 5" />
                        </svg>
                    </div>
                </div>
            </div>

            {{-- Aspek Tertinggi --}}
            <div class="flex-1 rounded-2xl border border-gray-200 bg-white p-5 shadow-sm">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-500">
                            Aspek Tertinggi
                        </p>

                        <h3 class="mt-3 text-xl font-bold text-gray-900">
                            {{ $totalEvaluation > 0 ? $highestAspect['label'] : '-' }}
                        </h3>

                        <p class="mt-1 text-xs text-gray-400">
                            Rata-rata {{ $totalEvaluation > 0 ? $highestAspect['value'] : 0 }} / 100
                        </p>
                    </div>

                    <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-amber-50 text-amber-500">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="m12 3 2.7 5.5 6.1.9-4.4 4.3 1 6.1-5.4-2.9-5.4 2.9 1-6.1-4.4-4.3 6.1-.9L12 3Z" />
                        </svg>
                    </div>
                </div>
            </div>

        </div>

        {{-- Grafik Statistik --}}
        <div class="mb-7 overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">

            {{-- Header Grafik --}}
            <div
                class="flex flex-col gap-2 border-b border-gray-100 px-6 py-5 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h2 class="text-base font-bold text-gray-900">
                        Statistik Hasil Evaluasi
                    </h2>

                    <p class="mt-1 text-xs text-gray-500">
                        Perbandingan rata-rata nilai keterampilan, disiplin, dan kualitas siswa.
                    </p>
                </div>

                <span
                    class="inline-flex w-fit items-center gap-2 rounded-lg bg-green-50 px-3 py-2 text-xs font-semibold text-[#25764C]">
                    <span class="h-2 w-2 rounded-full bg-[#25764C]"></span>
                    Grafik Nilai
                </span>
            </div>

            <div class="p-6">

                @if ($totalEvaluation > 0)

                    {{-- Legend --}}
                    <div class="mb-7 flex flex-wrap items-center gap-x-6 gap-y-3">
                        @foreach ($statistics as $stat)
                            <div class="flex items-center gap-2">
                                <span class="h-2.5 w-2.5 rounded-full" style="background-color: {{ $stat['color'] }}"></span>

                                <span class="text-xs font-medium text-gray-500">
                                    {{ $stat['label'] }}
                                </span>
                            </div>
                        @endforeach
                    </div>

                    {{-- Grafik Batang --}}
                    <div class="space-y-7">

                        @foreach ($statistics as $stat)
                            <div>
                                <div class="mb-2 flex items-center justify-between">
                                    <div class="flex items-center gap-2">
                                        <span class="h-2 w-2 rounded-full"
                                            style="background-color: {{ $stat['color'] }}"></span>

                                        <span class="text-sm font-semibold text-gray-700">
                                            {{ $stat['label'] }}
                                        </span>
                                    </div>

                                    <span class="text-sm font-bold text-gray-900">
                                        {{ $stat['value'] }}
                                        <span class="text-xs font-medium text-gray-400">/ 100</span>
                                    </span>
                                </div>

                                <div class="h-4 overflow-hidden rounded-full bg-gray-100">
                                    <div class="h-full rounded-full transition-all duration-700" style="
                                                    width: {{ max(0, min(100, $stat['value'])) }}%;
                                                    background-color: {{ $stat['color'] }};
                                                ">
                                    </div>
                                </div>
                            </div>
                        @endforeach

                    </div>

                    {{-- Skala Grafik --}}
                    <div
                        class="mt-3 flex justify-between border-t border-gray-100 pt-3 text-[11px] font-medium text-gray-400">
                        <span>0</span>
                        <span>20</span>
                        <span>40</span>
                        <span>60</span>
                        <span>80</span>
                        <span>100</span>
                    </div>

                    {{-- Keterangan Statistik --}}
                    <div class="mt-6 flex items-start gap-3 rounded-xl bg-green-50/70 p-4">
                        <svg xmlns="http://www.w3.org/2000/svg" class="mt-0.5 h-5 w-5 shrink-0 text-[#25764C]"
                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                            stroke-linejoin="round">
                            <circle cx="12" cy="12" r="10" />
                            <path d="M12 16v-4" />
                            <path d="M12 8h.01" />
                        </svg>

                        <p class="text-xs leading-5 text-gray-600">
                            Grafik menampilkan rata-rata nilai dari
                            {{ $totalEvaluation }} data evaluasi pada halaman ini.
                            Setiap aspek memiliki skala penilaian 0 sampai 100.
                        </p>
                    </div>

                @else
                    <div class="py-10 text-center">
                        <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-xl bg-gray-50 text-gray-400">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M3 3v18h18" />
                                <path d="M18 17V9" />
                                <path d="M13 17V5" />
                                <path d="M8 17v-3" />
                            </svg>
                        </div>

                        <p class="mt-3 text-sm font-semibold text-gray-700">
                            Belum Ada Data Statistik
                        </p>

                        <p class="mt-1 text-xs text-gray-400">
                            Grafik akan ditampilkan setelah evaluasi siswa ditambahkan.
                        </p>
                    </div>
                @endif

            </div>
        </div>

        {{-- Main Card --}}
        <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">

            {{-- Card Header --}}
            <div
                class="flex flex-col gap-2 border-b border-gray-100 px-6 py-5 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h2 class="text-base font-bold text-gray-900">
                        Daftar Hasil Evaluasi
                    </h2>

                    <p class="mt-1 text-xs text-gray-500">
                        Informasi penilaian keterampilan, disiplin, dan kualitas siswa.
                    </p>
                </div>

                <div
                    class="inline-flex w-fit items-center gap-2 rounded-lg bg-green-50 px-3 py-2 text-xs font-medium text-[#25764C]">
                    <span class="h-2 w-2 rounded-full bg-[#25764C]"></span>
                    Data Evaluasi
                </div>
            </div>

            {{-- Table --}}
            <div class="overflow-x-auto">
                <table class="w-full min-w-[1050px] text-left text-sm">

                    <thead class="border-b border-gray-100 bg-gray-50/80">
                        <tr>
                            <th class="px-6 py-4 text-xs font-semibold uppercase tracking-wider text-gray-500">
                                Siswa
                            </th>

                            <th class="px-6 py-4 text-xs font-semibold uppercase tracking-wider text-gray-500">
                                Produksi
                            </th>

                            <th class="px-6 py-4 text-xs font-semibold uppercase tracking-wider text-gray-500">
                                Produk
                            </th>

                            <th
                                class="px-4 py-4 text-center text-xs font-semibold uppercase tracking-wider text-gray-500">
                                Keterampilan
                            </th>

                            <th
                                class="px-4 py-4 text-center text-xs font-semibold uppercase tracking-wider text-gray-500">
                                Disiplin
                            </th>

                            <th
                                class="px-4 py-4 text-center text-xs font-semibold uppercase tracking-wider text-gray-500">
                                Kualitas
                            </th>

                            <th class="px-6 py-4 text-xs font-semibold uppercase tracking-wider text-gray-500">
                                Evaluator
                            </th>

                            <th
                                class="px-6 py-4 text-center text-xs font-semibold uppercase tracking-wider text-gray-500">
                                Aksi
                            </th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-100">

                        @forelse ($evaluations as $evaluation)
                            <tr class="group transition-colors hover:bg-green-50/30">

                                {{-- Siswa --}}
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <div
                                            class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-green-50 text-sm font-bold text-[#25764C]">
                                            {{ strtoupper(mb_substr($evaluation->student->name ?? 'S', 0, 1)) }}
                                        </div>

                                        <div class="min-w-0">
                                            <p class="font-semibold text-gray-900">
                                                {{ $evaluation->student->name ?? 'Siswa' }}
                                            </p>

                                            <p class="mt-0.5 text-xs text-gray-500">
                                                {{ $evaluation->student->email ?? '-' }}
                                            </p>
                                        </div>
                                    </div>
                                </td>

                                {{-- Produksi --}}
                                <td class="px-6 py-4">
                                    <span
                                        class="inline-flex items-center rounded-lg bg-gray-100 px-2.5 py-1.5 text-xs font-semibold text-gray-700">
                                        #{{ $evaluation->production->id }}
                                    </span>
                                </td>

                                {{-- Produk --}}
                                <td class="px-6 py-4">
                                    <p class="font-medium text-gray-800">
                                        {{ $evaluation->production->product->name ?? '-' }}
                                    </p>
                                </td>

                                {{-- Keterampilan --}}
                                <td class="px-4 py-4 text-center">
                                    <span
                                        class="inline-flex min-w-10 items-center justify-center rounded-lg bg-blue-50 px-2.5 py-1.5 text-xs font-bold text-blue-700">
                                        {{ $evaluation->skill_score }}
                                    </span>
                                </td>

                                {{-- Disiplin --}}
                                <td class="px-4 py-4 text-center">
                                    <span
                                        class="inline-flex min-w-10 items-center justify-center rounded-lg bg-purple-50 px-2.5 py-1.5 text-xs font-bold text-purple-700">
                                        {{ $evaluation->discipline_score }}
                                    </span>
                                </td>

                                {{-- Kualitas --}}
                                <td class="px-4 py-4 text-center">
                                    <span
                                        class="inline-flex min-w-10 items-center justify-center rounded-lg bg-green-50 px-2.5 py-1.5 text-xs font-bold text-[#25764C]">
                                        {{ $evaluation->quality_score }}
                                    </span>
                                </td>

                                {{-- Evaluator --}}
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-2.5">
                                        <div
                                            class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-gray-100 text-xs font-semibold text-gray-600">
                                            {{ strtoupper(mb_substr($evaluation->evaluatedBy->name ?? 'G', 0, 1)) }}
                                        </div>

                                        <span class="font-medium text-gray-700">
                                            {{ $evaluation->evaluatedBy->name ?? '-' }}
                                        </span>
                                    </div>
                                </td>

                                {{-- Aksi --}}
                                <td class="px-6 py-4 text-center">
                                    <a href="{{ route('guru.evaluations.show', $evaluation) }}"
                                        class="inline-flex items-center gap-1.5 rounded-lg border border-gray-200 px-3 py-2 text-xs font-semibold text-gray-600 transition hover:border-[#25764C] hover:bg-green-50 hover:text-[#25764C]">
                                        Detail

                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" viewBox="0 0 24 24"
                                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                            stroke-linejoin="round">
                                            <path d="M5 12h14" />
                                            <path d="m12 5 7 7-7 7" />
                                        </svg>
                                    </a>
                                </td>

                            </tr>

                        @empty
                            <tr>
                                <td colspan="8" class="px-6 py-16 text-center">
                                    <div
                                        class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-green-50 text-[#25764C]">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7" viewBox="0 0 24 24"
                                            fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"
                                            stroke-linejoin="round">
                                            <path d="M9 11h6" />
                                            <path d="M9 15h6" />
                                            <path d="M5 3h14v18H5z" />
                                            <path d="M9 3V2h6v1" />
                                        </svg>
                                    </div>

                                    <h3 class="mt-4 text-sm font-semibold text-gray-900">
                                        Belum Ada Data Evaluasi
                                    </h3>

                                    <p class="mx-auto mt-1 max-w-sm text-xs leading-5 text-gray-500">
                                        Belum terdapat penilaian siswa. Tambahkan evaluasi untuk mencatat hasil penilaian
                                        produksi.
                                    </p>

                                    <a href="{{ route('guru.evaluations.create') }}"
                                        class="mt-5 inline-flex items-center gap-2 rounded-lg bg-[#25764C] px-4 py-2.5 text-xs font-semibold text-white transition hover:bg-[#1f6340]">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24"
                                            fill="none" stroke="currentColor" stroke-width="2">
                                            <path d="M12 5v14" />
                                            <path d="M5 12h14" />
                                        </svg>
                                        Tambah Evaluasi
                                    </a>
                                </td>
                            </tr>
                        @endforelse

                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            @if ($evaluations->hasPages())
                <div
                    class="flex flex-col gap-3 border-t border-gray-100 px-6 py-4 sm:flex-row sm:items-center sm:justify-between">
                    <p class="text-xs text-gray-500">
                        Menampilkan {{ $evaluations->firstItem() }}–{{ $evaluations->lastItem() }}
                        dari {{ $evaluations->total() }} data evaluasi
                    </p>

                    {{ $evaluations->links() }}
                </div>
            @endif

        </div>
    </div>
</x-app-layout>