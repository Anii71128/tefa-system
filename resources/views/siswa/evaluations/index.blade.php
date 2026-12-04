<x-app-layout>
    {{-- ============================================ --}}
    {{-- HEADER HALAMAN --}}
    {{-- ============================================ --}}
    <x-slot name="header">
        <div
            class="mx-auto flex w-full max-w-none flex-col justify-between gap-4 px-5 sm:px-7 lg:flex-row lg:items-center lg:px-9 xl:px-10">

            {{-- BREADCRUMB + JUDUL --}}
            <div class="min-w-0">
                <div class="mb-2 flex flex-wrap items-center gap-2 text-[11px] sm:text-xs">
                    <span class="text-gray-400">TEFA Siswa</span>

                    <svg class="h-3 w-3 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m9 18 6-6-6-6" />
                    </svg>

                    <span class="font-semibold text-gray-800">Evaluasi & Penilaian</span>
                </div>

                <h2 class="text-2xl font-bold leading-tight tracking-tight text-[#1F2937] sm:text-[28px]">
                    Evaluasi & Nilai Siswa
                </h2>

                <p class="mt-1 text-xs text-gray-500">
                    Ringkasan penilaian kompetensi praktek kerja dan evaluasi instruktur TEFA
                </p>
            </div>

            {{-- AKSI KANAN --}}
            <div class="flex flex-wrap items-center gap-3">

                <form method="GET" action="{{ route('siswa.evaluations.index') }}" class="relative">
                    <label class="sr-only" for="semester">Pilih semester</label>
                    <select id="semester" name="semester" onchange="this.form.submit()"
                        class="appearance-none rounded-xl border border-gray-200 bg-white py-2.5 pl-4 pr-10 text-xs font-medium text-gray-700 shadow-sm focus:border-emerald-600 focus:ring-emerald-600">
                        @foreach ($semesterOptions as $key => $semester)
                            <option value="{{ $key }}" @selected($selectedSemester === $key)>{{ $semester['label'] }}</option>
                        @endforeach
                    </select>
                    <svg class="pointer-events-none absolute right-3 top-1/2 h-3.5 w-3.5 -translate-y-1/2 text-gray-500"
                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m6 9 6 6 6-6" />
                    </svg>
                </form>

                <a href="{{ route('siswa.evaluations.download', ['semester' => $selectedSemester]) }}"
                    class="inline-flex items-center justify-center gap-2 rounded-xl border border-[#14583F] bg-white px-4 py-2.5 text-xs font-semibold text-[#14583F] shadow-sm transition hover:bg-emerald-50">

                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                            d="M12 4v12m0 0-4-4m4 4 4-4M4 16v3a1 1 0 001 1h14a1 1 0 001-1v-3" />
                    </svg>

                    Unduh Rapor Evaluasi
                </a>
            </div>
        </div>
    </x-slot>

    @if (session('success'))
        <div class="mx-5 mt-4 rounded-xl border border-emerald-200 bg-emerald-50 p-3 text-sm text-emerald-800 sm:mx-7 lg:mx-9">
            {{ session('success') }}
        </div>
    @endif

    @php
        // ------------------------------------------------------------
        // HELPER
        // ------------------------------------------------------------
        $kkm = 75;

        // Ambil kolom opsional dengan aman (tidak error jika kolom belum ada)
        $field = fn($model, $key) => $model?->getAttributes()[$key] ?? null;

        // Daftar nilai yang tersedia pada satu evaluasi
        $scoresOf = fn($e) => collect([
            $e->skill_score,
            $e->quality_score,
            $e->discipline_score,
            $e->getAttributes()['teamwork_score'] ?? null,
        ])->filter(fn($v) => $v !== null);

        $averageOf = fn($e) => round($scoresOf($e)->avg() ?? 0, 1);

        // Nilai -> grade
        $gradeOf = fn($v) => match (true) {
            $v >= 90 => 'A',
            $v >= 85 => 'A-',
            $v >= 80 => 'B+',
            $v >= 75 => 'B',
            $v >= 70 => 'B-',
            $v >= 60 => 'C',
            default => 'D',
        };

        // Nilai -> warna (badge & bar)
        $toneOf = fn($v) => match (true) {
            $v >= 80 => ['badge' => 'bg-emerald-50 text-emerald-700 ring-emerald-100', 'bar' => 'bg-[#12A150]'],
            $v >= 70 => ['badge' => 'bg-amber-50 text-amber-700 ring-amber-100', 'bar' => 'bg-amber-500'],
            default => ['badge' => 'bg-rose-50 text-rose-700 ring-rose-100', 'bar' => 'bg-rose-500'],
        };

        // Teks multi-baris -> list
        $toList = fn($text) => collect(preg_split('/\r\n|\r|\n/', (string) $text))
            ->map(fn($line) => trim($line))
            ->filter()
            ->values();

        // ------------------------------------------------------------
        // DATA EVALUASI TERPILIH
        // ------------------------------------------------------------
        $list = $evaluations->getCollection();

        $selected = $list->firstWhere('id', (int) request('evaluation')) ?? $list->first();

        $selectedAspects = [];
        $strengths = collect();
        $weaknesses = collect();
        $generalNote = null;

        if ($selected) {
            $selectedAspects = collect([
                [
                    'label' => 'Keterampilan Teknis',
                    'desc' => 'Penguasaan SOP alat, teknik, dan prosedur kerja',
                    'score' => $selected->skill_score,
                ],
                [
                    'label' => 'Kualitas Hasil',
                    'desc' => 'Kerapian, ketepatan, dan mutu hasil produksi',
                    'score' => $selected->quality_score,
                ],
                [
                    'label' => 'Ketepatan Waktu',
                    'desc' => 'Efisiensi durasi kerja dan kedisiplinan',
                    'score' => $selected->discipline_score,
                ],
                [
                    'label' => 'Kerja Sama & Sikap',
                    'desc' => 'Kolaborasi tim, kebersihan, dan penerapan K3',
                    'score' => $field($selected, 'teamwork_score'),
                ],
            ])->filter(fn($a) => $a['score'] !== null)->values();

            $strengths = $toList($field($selected, 'strengths'));
            $weaknesses = $toList($field($selected, 'weaknesses'));
            $generalNote = $field($selected, 'notes') ?? $field($selected, 'feedback');
        }

        $selectedAverage = $selected ? $averageOf($selected) : 0;
        $isVerified = $selected ? (bool) $field($selected, 'is_verified') : false;

        // ------------------------------------------------------------
        // DATA RATA-RATA KESELURUHAN
        // ------------------------------------------------------------
        $overall = (float) ($averageScore ?? 0);

        $predicate = match (true) {
            $overall >= 85 => 'Sangat Baik (A)',
            $overall >= 75 => 'Baik (B)',
            $overall >= 60 => 'Cukup (C)',
            default => 'Perlu Perbaikan (D)',
        };

        $passKkm = $overall >= $kkm;

        // ------------------------------------------------------------
        // DATA GRAFIK PERKEMBANGAN (urut dari lama ke baru, maks 6)
        // ------------------------------------------------------------
        $series = $list
            ->sortBy('created_at')
            ->values()
            ->slice(-6)
            ->values()
            ->map(fn($e) => [
                'label' => $e->created_at?->format('d M') ?? '-',
                'value' => $averageOf($e),
            ]);

        $n = $series->count();

        $chartW = 600;
        $chartH = 250;
        $padL = 40;
        $padR = 36;
        $padT = 46;
        $padB = 56;
        $plotW = $chartW - $padL - $padR;
        $plotH = $chartH - $padT - $padB;

        $chartMin = $n ? max(0, (int) (floor(($series->min('value') - 5) / 10) * 10)) : 0;
        $chartMax = 100;

        $points = [];
        foreach ($series as $i => $row) {
            $points[] = [
                'x' => $padL + ($plotW * $i) / max(1, $n - 1),
                'y' => $padT + (($chartMax - $row['value']) / ($chartMax - $chartMin)) * $plotH,
                'label' => $row['label'],
                'value' => $row['value'],
            ];
        }

        $linePath = '';
        foreach ($points as $i => $p) {
            $linePath .= ($i === 0 ? 'M' : ' L') . round($p['x'], 1) . ',' . round($p['y'], 1);
        }

        $areaPath = '';
        if ($n >= 2) {
            $baseY = $padT + $plotH;
            $areaPath = $linePath
                . ' L' . round($points[$n - 1]['x'], 1) . ',' . $baseY
                . ' L' . round($points[0]['x'], 1) . ',' . $baseY . ' Z';
        }

        $trendDiff = $n >= 2 ? round($series->last()['value'] - $series->first()['value'], 1) : 0;
    @endphp

    {{-- ============================================ --}}
    {{-- MAIN CONTENT --}}
    {{-- ============================================ --}}
    <div class="w-full py-6 sm:py-8">
        <div class="mx-auto w-full max-w-none px-5 sm:px-7 lg:px-9 xl:px-10">

            @if (!$selected)

                {{-- ============================================ --}}
                {{-- EMPTY STATE --}}
                {{-- ============================================ --}}
                <section
                    class="flex flex-col items-center justify-center rounded-2xl border border-gray-100 bg-white px-5 py-20 text-center shadow-sm">

                    <span class="flex h-14 w-14 items-center justify-center rounded-full bg-gray-100 text-gray-400">
                        <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7"
                                d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622C17.176 19.29 21 14.591 21 9c0-1.042-.133-2.053-.382-3.016z" />
                        </svg>
                    </span>

                    <h4 class="mt-4 text-sm font-bold text-gray-800">Belum Ada Evaluasi</h4>

                    <p class="mt-1 max-w-sm text-xs leading-5 text-gray-500">
                        Hasil penilaian dari guru akan muncul di halaman ini.
                    </p>
                </section>

            @else

                <div class="flex w-full flex-col items-start gap-6 xl:flex-row">

                    {{-- ============================================ --}}
                    {{-- KOLOM KIRI --}}
                    {{-- ============================================ --}}
                    <div class="flex min-w-0 w-full flex-1 flex-col gap-6">

                        {{-- ============================================ --}}
                        {{-- CARD NILAI PRODUKSI --}}
                        {{-- ============================================ --}}
                        <section class="w-full rounded-2xl border border-gray-100 bg-white p-5 shadow-sm sm:p-6">

                            {{-- HEADER --}}
                            <div
                                class="flex flex-col justify-between gap-3 border-b border-gray-100 pb-4 sm:flex-row sm:items-start">

                                <div class="min-w-0">
                                    <h3 class="text-base font-bold text-gray-800">Nilai Produksi</h3>

                                    <p class="mt-1 max-w-md text-xs leading-5 text-gray-500">
                                        Rincian rubrik penilaian kompetensi kejuruan berdasarkan job order praktek
                                    </p>
                                </div>

                                @if ($isVerified)
                                    <span
                                        class="inline-flex w-fit shrink-0 items-center gap-2 rounded-full border border-emerald-100 bg-emerald-50 px-3.5 py-2 text-[11px] font-semibold text-emerald-700">

                                        <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                                        Terverifikasi Kepala Bengkel
                                    </span>
                                @endif
                            </div>

                            {{-- TAB PRODUK --}}
                            <div class="mt-4 flex flex-wrap items-center gap-2">
                                @foreach ($list as $tab)
                                                    @php
                                                        $isActive = $tab->id === $selected->id;
                                                        $tabName = $tab->production?->product?->name ?? 'Produk tidak tersedia';
                                                    @endphp

                                                    <a href="{{ request()->fullUrlWithQuery(['evaluation' => $tab->id]) }}"
                                                        class="max-w-full truncate rounded-full px-4 py-2 text-[11px] font-semibold transition
                                                                    {{ $isActive
                                    ? 'bg-[#14583F] text-white shadow-sm'
                                    : 'border border-gray-200 bg-gray-50 text-gray-600 hover:bg-emerald-50 hover:text-emerald-700' }}">
                                                        {{ $tabName }}
                                                    </a>
                                @endforeach
                            </div>

                            {{-- DAFTAR ASPEK PENILAIAN --}}
                            <div class="mt-6 flex flex-col gap-5">
                                @foreach ($selectedAspects as $aspect)
                                    @php
                                        $score = (int) $aspect['score'];
                                        $tone = $toneOf($score);
                                        $width = min(100, max(0, $score));
                                    @endphp

                                    <div>
                                        <div class="flex items-start justify-between gap-3">
                                            <div class="min-w-0">
                                                <h4 class="text-sm font-bold text-gray-800">
                                                    {{ $aspect['label'] }}
                                                </h4>

                                                <p class="mt-0.5 text-[11px] leading-4 text-gray-500">
                                                    {{ $aspect['desc'] }}
                                                </p>
                                            </div>

                                            <div class="flex shrink-0 items-center gap-2">
                                                <span
                                                    class="rounded-md px-2 py-1 text-[10px] font-bold ring-1 ring-inset {{ $tone['badge'] }}">
                                                    Grade {{ $gradeOf($score) }}
                                                </span>

                                                <p class="text-base font-bold text-gray-900">
                                                    {{ $score }}<span class="text-[11px] font-medium text-gray-400">/100</span>
                                                </p>
                                            </div>
                                        </div>

                                        <div class="mt-2.5 h-2 w-full overflow-hidden rounded-full bg-gray-200">
                                            <div class="h-full rounded-full transition-all duration-500 {{ $tone['bar'] }}"
                                                style="width: {{ $width }}%"></div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            {{-- FOOTER CARD --}}
                            <div
                                class="mt-6 flex flex-col justify-between gap-2 border-t border-gray-100 pt-4 text-[11px] text-gray-500 sm:flex-row sm:items-start">

                                <p class="min-w-0 leading-5">
                                    Dinilai oleh
                                    <span class="font-semibold text-gray-700">
                                        {{ $selected->evaluatedBy?->name ?? 'Guru' }}
                                    </span>
                                    • {{ $selected->created_at?->format('d M Y') }}
                                </p>

                                <p class="shrink-0 font-medium text-emerald-700">
                                    Diperbarui {{ $selected->updated_at?->format('d M Y') }}
                                </p>
                            </div>

                            {{-- PAGINATION --}}
                            @if ($evaluations->hasPages())
                                <div class="mt-4 border-t border-gray-100 pt-4">
                                    {{ $evaluations->links() }}
                                </div>
                            @endif
                        </section>

                        {{-- ============================================ --}}
                        {{-- CARD PERKEMBANGAN NILAI --}}
                        {{-- ============================================ --}}
                        <section class="w-full rounded-2xl border border-gray-100 bg-white p-5 shadow-sm sm:p-6">

                            {{-- HEADER --}}
                            <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-start">
                                <div class="min-w-0">
                                    <h3 class="text-base font-bold text-gray-800">Perkembangan Nilai</h3>

                                    <p class="mt-1 text-xs text-gray-500">
                                        Perubahan rata-rata nilai produksi setiap evaluasi.
                                    </p>
                                </div>

                                @if ($n >= 2)
                                    <span
                                        class="inline-flex w-fit shrink-0 items-center gap-2 rounded-full border border-emerald-100 bg-emerald-50 px-3.5 py-2 text-[11px] font-semibold {{ $trendDiff >= 0 ? 'text-emerald-700' : 'text-rose-600' }}">

                                        <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="{{ $trendDiff >= 0 ? 'm4 16 6-6 4 4 6-8M14 6h6v6' : 'm4 8 6 6 4-4 6 8M14 18h6v-6' }}" />
                                        </svg>

                                        {{ $trendDiff >= 0 ? '+' : '' }}{{ $trendDiff }} Poin
                                        {{ $trendDiff >= 0 ? 'kenaikan' : 'penurunan' }} dari awal
                                    </span>
                                @endif
                            </div>

                            @if ($n < 2)

                                <div
                                    class="mt-6 flex flex-col items-center justify-center rounded-xl border border-dashed border-gray-200 px-4 py-12 text-center">
                                    <p class="text-xs text-gray-500">
                                        Grafik akan tampil setelah kamu memiliki minimal 2 evaluasi.
                                    </p>
                                </div>

                            @else

                                {{-- GRAFIK (scroll horizontal di layar kecil) --}}
                                <div class="mt-4 overflow-x-auto">
                                    <div class="min-w-[520px]">
                                        <svg viewBox="0 0 {{ $chartW }} {{ $chartH }}" class="h-auto w-full" role="img"
                                            aria-label="Grafik perkembangan nilai">

                                            <defs>
                                                <linearGradient id="evalArea" x1="0" y1="0" x2="0" y2="1">
                                                    <stop offset="0%" stop-color="#2E9E6B" stop-opacity="0.22" />
                                                    <stop offset="100%" stop-color="#2E9E6B" stop-opacity="0" />
                                                </linearGradient>
                                            </defs>

                                            {{-- Garis & label sumbu Y --}}
                                            @for ($t = $chartMin; $t <= $chartMax; $t += 10)
                                                @php
                                                    $ty = $padT + (($chartMax - $t) / ($chartMax - $chartMin)) * $plotH;
                                                @endphp

                                                <line x1="{{ $padL }}" x2="{{ $chartW - $padR }}" y1="{{ $ty }}" y2="{{ $ty }}"
                                                    stroke="#E5E7EB" stroke-width="1" />

                                                <text x="{{ $padL - 10 }}" y="{{ $ty + 4 }}" text-anchor="end" font-size="11"
                                                    fill="#9CA3AF">
                                                    {{ $t }}
                                                </text>
                                            @endfor

                                            {{-- Area & garis --}}
                                            <path d="{{ $areaPath }}" fill="url(#evalArea)" />

                                            <path d="{{ $linePath }}" fill="none" stroke="#2E9E6B" stroke-width="3"
                                                stroke-linecap="round" stroke-linejoin="round" />

                                            {{-- Titik, label X, dan nilai --}}
                                            @foreach ($points as $i => $p)
                                                @php $isLast = $i === $n - 1; @endphp

                                                <circle cx="{{ $p['x'] }}" cy="{{ $p['y'] }}" r="{{ $isLast ? 5 : 4.5 }}"
                                                    fill="{{ $isLast ? '#14583F' : '#FFFFFF' }}" stroke="#2E9E6B"
                                                    stroke-width="2.5" />

                                                <text x="{{ $p['x'] }}" y="{{ $chartH - 28 }}" text-anchor="middle" font-size="12"
                                                    font-weight="700" fill="#1F2937">
                                                    {{ $p['label'] }}{{ $isLast ? ' (Kini)' : '' }}
                                                </text>

                                                <text x="{{ $p['x'] }}" y="{{ $chartH - 12 }}" text-anchor="middle" font-size="11"
                                                    font-weight="{{ $isLast ? '700' : '400' }}"
                                                    fill="{{ $isLast ? '#14583F' : '#6B7280' }}">
                                                    {{ $p['value'] }} Poin
                                                </text>

                                                @if ($isLast)
                                                    <rect x="{{ $p['x'] - 24 }}" y="{{ $p['y'] - 36 }}" width="48" height="24" rx="7"
                                                        fill="#14583F" />

                                                    <text x="{{ $p['x'] }}" y="{{ $p['y'] - 20 }}" text-anchor="middle" font-size="12"
                                                        font-weight="700" fill="#FFFFFF">
                                                        {{ $p['value'] }}
                                                    </text>
                                                @endif
                                            @endforeach
                                        </svg>
                                    </div>
                                </div>

                                {{-- INSIGHT --}}
                                <div
                                    class="mt-4 flex items-start gap-3 rounded-xl border border-emerald-100 bg-[#ECFDF5] px-4 py-3.5">

                                    <span
                                        class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-emerald-100 text-emerald-700">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                                d="m4 16 6-6 4 4 6-8M14 6h6v6" />
                                        </svg>
                                    </span>

                                    <p class="min-w-0 text-xs leading-5 text-emerald-900">
                                        @if ($trendDiff > 0)
                                            Nilai rata-ratamu naik {{ $trendDiff }} poin dari evaluasi pertama
                                            ({{ $series->first()['value'] }}) ke evaluasi terakhir
                                            ({{ $series->last()['value'] }}). Pertahankan konsistensi kerjamu.
                                        @elseif ($trendDiff < 0)
                                            Nilai rata-ratamu turun {{ abs($trendDiff) }} poin dari evaluasi
                                            pertama. Tinjau kembali catatan guru untuk menemukan area yang perlu
                                            diperbaiki.
                                        @else
                                            Nilai rata-ratamu stabil di {{ $series->last()['value'] }} poin.
                                            Tingkatkan ketelitian untuk mendorong nilai lebih tinggi.
                                        @endif
                                    </p>
                                </div>

                            @endif
                        </section>
                    </div>

                    {{-- ============================================ --}}
                    {{-- KOLOM KANAN --}}
                    {{-- ============================================ --}}
                    <aside class="flex w-full shrink-0 flex-col gap-6 xl:w-[340px]">

                        {{-- ============================================ --}}
                        {{-- CARD RATA-RATA NILAI --}}
                        {{-- ============================================ --}}
                        <section class="rounded-2xl border border-gray-100 bg-white p-5 text-center shadow-sm sm:p-6">

                            <p class="text-[10px] font-bold uppercase tracking-[0.15em] text-gray-400">
                                Rata-rata Nilai
                            </p>

                            <p class="mt-3 text-5xl font-extrabold leading-none tracking-tight text-gray-900">
                                {{ number_format($overall, 2) }}
                            </p>

                            <span
                                class="mt-4 inline-flex items-center gap-2 rounded-full border border-emerald-100 bg-emerald-50 px-4 py-2 text-[11px] font-semibold text-emerald-700">

                                <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2"
                                        d="m5 13 4 4L19 7" />
                                </svg>

                                Predikat: {{ $predicate }}
                            </span>

                            <p class="mx-auto mt-4 max-w-[240px] text-[11px] leading-4 text-gray-400">
                                Nilai keseluruhan dari {{ $totalEvaluations }} evaluasi kompetensi kejuruan
                            </p>

                            <div class="mt-5 flex items-end justify-between gap-3 border-t border-gray-100 pt-4 text-left">

                                <div class="min-w-0">
                                    <p class="text-[10px] text-gray-400">Ketuntasan Praktek</p>

                                    <p class="mt-1 text-xs font-bold leading-4 text-gray-800">
                                        {{ $passKkm ? 'Lulus Standar Industri' : 'Belum Mencapai KKM' }}
                                    </p>
                                </div>

                                <div class="shrink-0 text-right">
                                    <p class="text-[10px] text-gray-400">Batas KKM</p>

                                    <p class="mt-1 text-base font-bold text-gray-900">
                                        {{ number_format($kkm, 2) }}
                                    </p>
                                </div>
                            </div>
                        </section>

                        {{-- ============================================ --}}
                        {{-- CARD FEEDBACK GURU --}}
                        {{-- ============================================ --}}
                        <section class="rounded-2xl border border-gray-100 bg-white p-5 shadow-sm sm:p-6">

                            <div class="flex items-center justify-between gap-3">
                                <h3 class="text-sm font-bold text-gray-800">Feedback Guru</h3>

                                <svg class="h-4 w-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                        d="M16.9 3.6a2 2 0 112.8 2.8L8 18l-4 1 1-4L16.9 3.6z" />
                                </svg>
                            </div>

                            {{-- PROFIL GURU --}}
                            @php
                                $teacherName = $selected->evaluatedBy?->name ?? 'Guru';
                                $initials = collect(preg_split('/\s+/', trim($teacherName)))
                                    ->filter()
                                    ->take(2)
                                    ->map(fn($w) => mb_strtoupper(mb_substr($w, 0, 1)))
                                    ->implode('');
                            @endphp

                            <div class="mt-4 flex items-center gap-3 rounded-xl border border-gray-100 bg-gray-50/70 p-3">

                                <span
                                    class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-[#14583F] text-[11px] font-bold text-white">
                                    {{ $initials }}
                                </span>

                                <div class="min-w-0">
                                    <p class="truncate text-xs font-bold text-gray-800">{{ $teacherName }}</p>
                                    <p class="text-[10px] text-gray-500">Instruktur TEFA</p>
                                </div>
                            </div>

                            <div class="mt-5 flex flex-col gap-5">

                                {{-- KELEBIHAN --}}
                                @if ($strengths->isNotEmpty())
                                    <div>
                                        <p
                                            class="flex items-center gap-2 text-[10px] font-bold uppercase tracking-wider text-gray-700">
                                            <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                                            Kelebihan
                                        </p>

                                        <ul class="mt-3 flex flex-col gap-2.5">
                                            @foreach ($strengths as $item)
                                                <li class="flex items-start gap-2.5">
                                                    <svg class="mt-0.5 h-3.5 w-3.5 shrink-0 text-emerald-600" fill="none"
                                                        stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2"
                                                            d="m5 13 4 4L19 7" />
                                                    </svg>

                                                    <span class="text-xs leading-5 text-gray-600">{{ $item }}</span>
                                                </li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endif

                                {{-- KEKURANGAN --}}
                                @if ($weaknesses->isNotEmpty())
                                    <div>
                                        <p
                                            class="flex items-center gap-2 text-[10px] font-bold uppercase tracking-wider text-gray-700">
                                            <span class="h-1.5 w-1.5 rounded-full bg-amber-500"></span>
                                            Kekurangan & Area Perbaikan
                                        </p>

                                        <ul class="mt-3 flex flex-col gap-2.5">
                                            @foreach ($weaknesses as $item)
                                                <li class="flex items-start gap-2.5">
                                                    <svg class="mt-0.5 h-3.5 w-3.5 shrink-0 text-amber-600" fill="none"
                                                        stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                                            d="M5 21V4m0 0h11l-2 4 2 4H5" />
                                                    </svg>

                                                    <span class="text-xs leading-5 text-gray-600">{{ $item }}</span>
                                                </li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endif

                                {{-- CATATAN UMUM / FALLBACK --}}
                                @if ($strengths->isEmpty() && $weaknesses->isEmpty())
                                    <p class="whitespace-pre-line break-words text-xs leading-5 text-gray-600">
                                        {{ $generalNote ?: 'Belum ada catatan feedback dari guru.' }}
                                    </p>
                                @endif
                            </div>

                            {{-- <form method="POST" action="{{ route('siswa.evaluations.consultation') }}" class="mt-6 space-y-2">
                                @csrf
                                <label for="consultation-message" class="block text-xs font-semibold text-gray-700">Pesan konsultasi (opsional)</label>
                                <textarea id="consultation-message" name="message" rows="2" maxlength="2000"
                                    placeholder="Tuliskan hal yang ingin dikonsultasikan..."
                                    class="w-full rounded-xl border border-indigo-100 bg-white px-3 py-2 text-xs focus:border-indigo-300 focus:ring-indigo-200"></textarea>
                                <button type="submit"
                                    class="inline-flex w-full items-center justify-center gap-2 rounded-xl border border-indigo-100 bg-indigo-50 px-4 py-3 text-xs font-semibold text-indigo-700 transition hover:bg-indigo-100">

                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                        d="M21 12a8 8 0 01-11.6 7.1L4 20l1-4.6A8 8 0 1121 12z" />
                                </svg>

                                    Ajukan Sesi Konsultasi Evaluasi
                                </button>
                            </form> --}}
                        </section>

                    </aside>
                </div>

            @endif
        </div>
    </div>
</x-app-layout>