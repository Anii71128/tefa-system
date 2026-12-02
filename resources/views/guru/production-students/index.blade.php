
<x-app-layout>

    @php
        $pageAssignments = $productionStudents->getCollection();

        $assignedCount = $pageAssignments
            ->where('status', 'assigned')
            ->count();

        $inProgressCount = $pageAssignments
            ->where('status', 'in_progress')
            ->count();

        $completedCount = $pageAssignments
            ->where('status', 'completed')
            ->count();

        $statusLabels = [
            'assigned' => 'Ditugaskan',
            'in_progress' => 'Sedang Dikerjakan',
            'completed' => 'Selesai',
        ];
    @endphp

    <div class="min-h-screen py-6">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

            {{-- HEADER --}}
            <div class="mb-6 flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
                <div>
                    <div class="mb-2 flex flex-wrap items-center gap-2">
                        <span class="text-xs font-medium text-gray-400">
                            Operasional
                        </span>
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round"
                            class="size-3 text-gray-300">
                            <path d="m9 18 6-6-6-6"/>
                        </svg>
                        <span class="text-xs font-medium text-gray-500">
                            Penugasan Siswa
                        </span>
                    </div>

                    <div class="flex flex-wrap items-center gap-3">
                        <h1 class="text-2xl font-bold tracking-tight text-[#202532]">
                            Penugasan Siswa
                        </h1>

                        <span class="inline-flex items-center gap-1.5 rounded-full bg-[#dcf5e5] px-3 py-1 text-[11px] font-semibold text-[#25764C]">
                            <span class="size-1.5 rounded-full bg-[#25764C]"></span>
                            Manajemen Aktif
                        </span>
                    </div>

                    <p class="mt-1 max-w-2xl text-sm text-gray-500">
                        Kelola pembagian siswa ke dalam tim produksi dan tugas Teaching Factory secara terstruktur.
                    </p>
                </div>

                <a
                    href="{{ route('guru.production-students.create') }}"
                    class="inline-flex shrink-0 items-center justify-center gap-2 rounded-xl bg-[#25764C] px-5 py-3 text-sm font-bold text-white shadow-sm transition hover:bg-[#1e633f] focus:outline-none focus:ring-4 focus:ring-green-100"
                >
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="1.8"
                        stroke-linecap="round" stroke-linejoin="round" class="size-4">
                        <path d="M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                        <circle cx="10" cy="7" r="4"/>
                        <path d="M20 8v6M23 11h-6"/>
                    </svg>
                    Tambah Penugasan
                </a>
            </div>

            {{-- SUCCESS MESSAGE --}}
            @if (session('success'))
                <div class="mb-5 flex items-start gap-3 rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="1.8"
                        stroke-linecap="round" stroke-linejoin="round"
                        class="size-5 shrink-0">
                        <circle cx="12" cy="12" r="10"/>
                        <path d="m8 12 3 3 5-6"/>
                    </svg>

                    <p>{{ session('success') }}</p>
                </div>
            @endif

            {{-- STATISTIK --}}
            <div class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">

                {{-- TOTAL PENUGASAN --}}
                <div class="rounded-2xl border border-gray-100 bg-white p-5 shadow-sm">
                    <div class="flex items-center justify-between gap-3">
                        <div>
                            <p class="text-[11px] font-bold uppercase tracking-wider text-gray-500">
                                Total Penugasan
                            </p>
                            <p class="mt-3 text-3xl font-extrabold tracking-tight text-[#202532]">
                                {{ $productionStudents->total() }}
                            </p>
                            <p class="mt-1 text-xs text-gray-400">
                                Seluruh penugasan siswa
                            </p>
                        </div>

                        <span class="flex size-11 shrink-0 items-center justify-center rounded-xl bg-blue-50 text-blue-600">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="1.8"
                                stroke-linecap="round" stroke-linejoin="round" class="size-5">
                                <rect x="3" y="4" width="18" height="17" rx="2"/>
                                <path d="M8 2v4M16 2v4M3 10h18"/>
                                <path d="m8 15 2 2 5-5"/>
                            </svg>
                        </span>
                    </div>

                    <div class="mt-4 border-t border-gray-100 pt-3">
                        <p class="text-[11px] text-gray-500">
                            Data keseluruhan
                        </p>
                    </div>
                </div>

                {{-- DITUGASKAN --}}
                <div class="rounded-2xl border border-gray-100 bg-white p-5 shadow-sm">
                    <div class="flex items-center justify-between gap-3">
                        <div>
                            <p class="text-[11px] font-bold uppercase tracking-wider text-gray-500">
                                Ditugaskan
                            </p>
                            <p class="mt-3 text-3xl font-extrabold tracking-tight text-blue-600">
                                {{ $assignedCount }}
                            </p>
                            <p class="mt-1 text-xs text-gray-400">
                                Menunggu pengerjaan
                            </p>
                        </div>

                        <span class="flex size-11 shrink-0 items-center justify-center rounded-xl bg-blue-50 text-blue-600">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="1.8"
                                stroke-linecap="round" stroke-linejoin="round" class="size-5">
                                <circle cx="12" cy="8" r="4"/>
                                <path d="M5 21v-2a7 7 0 0 1 14 0v2"/>
                                <path d="M19 8h3M20.5 6.5v3"/>
                            </svg>
                        </span>
                    </div>

                    <div class="mt-4 border-t border-gray-100 pt-3">
                        <p class="text-[11px] text-gray-500">
                            Pada halaman ini
                        </p>
                    </div>
                </div>

                {{-- SEDANG DIKERJAKAN --}}
                <div class="rounded-2xl border border-gray-100 bg-white p-5 shadow-sm">
                    <div class="flex items-center justify-between gap-3">
                        <div>
                            <p class="text-[11px] font-bold uppercase tracking-wider text-gray-500">
                                Sedang Dikerjakan
                            </p>
                            <p class="mt-3 text-3xl font-extrabold tracking-tight text-amber-600">
                                {{ $inProgressCount }}
                            </p>
                            <p class="mt-1 text-xs text-gray-400">
                                Tugas dalam proses
                            </p>
                        </div>

                        <span class="flex size-11 shrink-0 items-center justify-center rounded-xl bg-amber-50 text-amber-600">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="1.8"
                                stroke-linecap="round" stroke-linejoin="round" class="size-5">
                                <circle cx="12" cy="12" r="10"/>
                                <path d="M12 6v6l4 2"/>
                            </svg>
                        </span>
                    </div>

                    <div class="mt-4 border-t border-gray-100 pt-3">
                        <p class="text-[11px] text-gray-500">
                            Pada halaman ini
                        </p>
                    </div>
                </div>

                {{-- SELESAI --}}
                <div class="rounded-2xl border border-gray-100 bg-white p-5 shadow-sm">
                    <div class="flex items-center justify-between gap-3">
                        <div>
                            <p class="text-[11px] font-bold uppercase tracking-wider text-gray-500">
                                Tugas Selesai
                            </p>
                            <p class="mt-3 text-3xl font-extrabold tracking-tight text-[#25764C]">
                                {{ $completedCount }}
                            </p>
                            <p class="mt-1 text-xs text-gray-400">
                                Penugasan diselesaikan
                            </p>
                        </div>

                        <span class="flex size-11 shrink-0 items-center justify-center rounded-xl bg-[#e9f5ee] text-[#25764C]">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="1.8"
                                stroke-linecap="round" stroke-linejoin="round" class="size-5">
                                <circle cx="12" cy="12" r="10"/>
                                <path d="m8 12 3 3 5-6"/>
                            </svg>
                        </span>
                    </div>

                    <div class="mt-4 border-t border-gray-100 pt-3">
                        <p class="text-[11px] text-gray-500">
                            Pada halaman ini
                        </p>
                    </div>
                </div>
            </div>

            {{-- AREA TABEL --}}
            <div class="overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-sm">

                {{-- TAB / HEADER TABEL --}}
                <div class="flex flex-col justify-between gap-4 border-b border-gray-100 px-5 py-4 sm:flex-row sm:items-center">
                    <div>
                        <div class="flex items-center gap-2">
                            <span class="flex size-9 items-center justify-center rounded-lg bg-[#e9f5ee] text-[#25764C]">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="1.8"
                                    stroke-linecap="round" stroke-linejoin="round" class="size-4">
                                    <path d="M8 6h13M8 12h13M8 18h13"/>
                                    <path d="M3 6h.01M3 12h.01M3 18h.01"/>
                                </svg>
                            </span>

                            <div>
                                <h3 class="text-sm font-bold text-[#202532]">
                                    Daftar Tugas dan Penugasan Siswa
                                </h3>
                                <p class="mt-0.5 text-xs text-gray-400">
                                    Daftar siswa yang terlibat dalam kegiatan produksi.
                                </p>
                            </div>
                        </div>
                    </div>

                    <span class="inline-flex w-fit items-center gap-2 rounded-lg bg-gray-50 px-3 py-2 text-xs text-gray-500">
                        <span class="size-2 rounded-full bg-[#25764C]"></span>
                        {{ $productionStudents->total() }} Penugasan Terdaftar
                    </span>
                </div>

                {{-- SEARCH DAN FILTER --}}
                <div class="border-b border-gray-100 p-4">
                    <div class="flex flex-col gap-3 lg:flex-row">

                        {{-- SEARCH --}}
                        <div class="relative min-w-0 flex-1">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="1.8"
                                stroke-linecap="round" stroke-linejoin="round"
                                class="absolute left-3.5 top-1/2 size-4 -translate-y-1/2 text-gray-400">
                                <circle cx="11" cy="11" r="7"/>
                                <path d="m20 20-4-4"/>
                            </svg>

                            <input
                                type="text"
                                id="assignment-search"
                                placeholder="Cari nama siswa, email, produksi, atau tugas..."
                                class="w-full rounded-xl border border-gray-200 bg-gray-50 py-3 pl-10 pr-4 text-xs outline-none transition placeholder:text-gray-400 focus:border-[#25764C] focus:bg-white focus:ring-4 focus:ring-green-50"
                            >
                        </div>

                        {{-- FILTER STATUS --}}
                        <div class="w-full lg:w-56">
                            <select
                                id="status-filter"
                                class="w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-3 text-xs text-gray-600 outline-none transition focus:border-[#25764C] focus:bg-white focus:ring-4 focus:ring-green-50"
                            >
                                <option value="">Semua Status</option>
                                <option value="assigned">Ditugaskan</option>
                                <option value="in_progress">Sedang Dikerjakan</option>
                                <option value="completed">Selesai</option>
                            </select>
                        </div>

                        {{-- RESET FILTER --}}
                        <button
                            type="button"
                            id="reset-filter"
                            class="inline-flex items-center justify-center gap-2 rounded-xl border border-gray-200 bg-white px-4 py-3 text-xs font-semibold text-gray-600 transition hover:bg-gray-50 hover:text-[#25764C]"
                        >
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="1.8"
                                stroke-linecap="round" stroke-linejoin="round" class="size-4">
                                <path d="M3 6h18M8 6V4h8v2"/>
                                <path d="m19 6-1 14H6L5 6"/>
                                <path d="M10 11v5M14 11v5"/>
                            </svg>
                            Reset
                        </button>
                    </div>

                    <div class="mt-3 flex flex-wrap items-center justify-between gap-2">
                        <p class="text-[11px] text-gray-400">
                            Pencarian dan filter berlaku pada data di halaman ini.
                        </p>

                        <p id="filter-result" class="text-[11px] font-medium text-gray-500">
                            Menampilkan {{ $productionStudents->count() }} penugasan
                        </p>
                    </div>
                </div>

                {{-- TABLE --}}
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[950px] text-left text-sm">

                        <thead class="bg-[#f0f5ff]">
                            <tr>
                                <th class="w-16 px-5 py-4 text-xs font-bold uppercase tracking-wide text-gray-600">
                                    No
                                </th>

                                <th class="px-5 py-4 text-xs font-bold uppercase tracking-wide text-gray-600">
                                    Siswa
                                </th>

                                <th class="px-5 py-4 text-xs font-bold uppercase tracking-wide text-gray-600">
                                    Produksi
                                </th>

                                <th class="px-5 py-4 text-xs font-bold uppercase tracking-wide text-gray-600">
                                    Tugas Spesifik
                                </th>

                                <th class="px-5 py-4 text-xs font-bold uppercase tracking-wide text-gray-600">
                                    Deadline
                                </th>

                                <th class="px-5 py-4 text-xs font-bold uppercase tracking-wide text-gray-600">
                                    Status
                                </th>

                                <th class="px-5 py-4 text-right text-xs font-bold uppercase tracking-wide text-gray-600">
                                    Aksi
                                </th>
                            </tr>
                        </thead>

                        <tbody id="assignment-table-body" class="divide-y divide-gray-100">

                            @forelse ($productionStudents as $assignment)
                                @php
                                    $studentName = $assignment->student->name ?? 'Siswa';
                                    $studentEmail = $assignment->student->email ?? '-';
                                    $productName = $assignment->production->product->name ?? 'Produk';
                                    $taskName = $assignment->task ?? '-';
                                    $assignmentStatus = $assignment->status;

                                    $statusColors = [
                                        'assigned' => 'bg-blue-50 text-blue-700',
                                        'in_progress' => 'bg-amber-50 text-amber-700',
                                        'completed' => 'bg-green-50 text-green-700',
                                    ];

                                    $statusDotColors = [
                                        'assigned' => 'bg-blue-500',
                                        'in_progress' => 'bg-amber-500',
                                        'completed' => 'bg-green-500',
                                    ];
                                @endphp

                                <tr
                                    class="assignment-row transition hover:bg-gray-50/80"
                                    data-status="{{ $assignmentStatus }}"
                                    data-search="{{ strtolower($studentName . ' ' . $studentEmail . ' ' . $productName . ' ' . $taskName . ' ' . $assignment->production->id) }}"
                                >
                                    {{-- NOMOR --}}
                                    <td class="px-5 py-4 text-xs font-medium text-gray-500">
                                        {{ $productionStudents->firstItem() + $loop->index }}
                                    </td>

                                    {{-- SISWA --}}
                                    <td class="px-5 py-4">
                                        <div class="flex items-center gap-3">
                                            <div class="flex size-10 shrink-0 items-center justify-center rounded-full bg-[#e9f5ee] text-xs font-bold uppercase text-[#25764C]">
                                                {{ strtoupper(substr($studentName, 0, 2)) }}
                                            </div>

                                            <div class="min-w-0">
                                                <p class="font-semibold text-[#202532]">
                                                    {{ $studentName }}
                                                </p>

                                                <p class="mt-1 max-w-[180px] truncate text-xs text-gray-400">
                                                    {{ $studentEmail }}
                                                </p>
                                            </div>
                                        </div>
                                    </td>

                                    {{-- PRODUKSI --}}
                                    <td class="px-5 py-4">
                                        <p class="font-semibold text-[#25764C]">
                                            PRD-{{ str_pad($assignment->production->id, 3, '0', STR_PAD_LEFT) }}
                                        </p>

                                        <p class="mt-1 max-w-[180px] text-xs text-gray-500">
                                            {{ $productName }}
                                        </p>
                                    </td>

                                    {{-- TUGAS --}}
                                    <td class="max-w-[250px] px-5 py-4">
                                        <p class="line-clamp-2 text-xs font-medium leading-relaxed text-gray-700">
                                            {{ $taskName }}
                                        </p>
                                    </td>

                                    {{-- DEADLINE --}}
                                    <td class="whitespace-nowrap px-5 py-4">
                                        @if ($assignment->deadline)
                                            <div class="flex items-center gap-2 text-xs text-gray-600">
                                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                                    fill="none" stroke="currentColor" stroke-width="1.8"
                                                    stroke-linecap="round" stroke-linejoin="round"
                                                    class="size-4 text-gray-400">
                                                    <rect x="3" y="5" width="18" height="16" rx="2"/>
                                                    <path d="M16 3v4M8 3v4M3 11h18"/>
                                                </svg>

                                                {{ $assignment->deadline->format('d M Y') }}
                                            </div>
                                        @else
                                            <span class="text-xs text-gray-400">
                                                Belum ditentukan
                                            </span>
                                        @endif
                                    </td>

                                    {{-- STATUS --}}
                                    <td class="px-5 py-4">
                                        <span class="inline-flex items-center gap-1.5 rounded-full px-3 py-1.5 text-[11px] font-semibold {{ $statusColors[$assignmentStatus] ?? 'bg-gray-100 text-gray-600' }}">
                                            <span class="size-1.5 rounded-full {{ $statusDotColors[$assignmentStatus] ?? 'bg-gray-400' }}"></span>

                                            {{ $statusLabels[$assignmentStatus] ?? ucfirst(str_replace('_', ' ', $assignmentStatus)) }}
                                        </span>
                                    </td>

                                    {{-- AKSI --}}
                                    <td class="whitespace-nowrap px-5 py-4 text-right">
                                        <a
                                            href="{{ route('guru.production-students.show', $assignment) }}"
                                            class="inline-flex items-center gap-1.5 rounded-lg px-3 py-2 text-xs font-bold text-[#25764C] transition hover:bg-[#e9f5ee]"
                                        >
                                            Detail

                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                                fill="none" stroke="currentColor" stroke-width="2"
                                                stroke-linecap="round" stroke-linejoin="round" class="size-3.5">
                                                <path d="M5 12h14M12 5l7 7-7 7"/>
                                            </svg>
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="px-6 py-16 text-center">
                                        <div class="mx-auto flex size-14 items-center justify-center rounded-2xl bg-gray-100 text-gray-400">
                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                                fill="none" stroke="currentColor" stroke-width="1.6"
                                                stroke-linecap="round" stroke-linejoin="round" class="size-7">
                                                <path d="M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                                                <circle cx="10" cy="7" r="4"/>
                                                <path d="M20 8v6M23 11h-6"/>
                                            </svg>
                                        </div>

                                        <h3 class="mt-4 text-sm font-bold text-gray-800">
                                            Belum Ada Penugasan Siswa
                                        </h3>

                                        <p class="mt-1 text-xs text-gray-500">
                                            Tambahkan siswa ke dalam kegiatan produksi untuk mulai membuat penugasan.
                                        </p>

                                        <a
                                            href="{{ route('guru.production-students.create') }}"
                                            class="mt-4 inline-flex items-center gap-2 rounded-lg bg-[#25764C] px-4 py-2.5 text-xs font-bold text-white transition hover:bg-[#1e633f]"
                                        >
                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                                fill="none" stroke="currentColor" stroke-width="2"
                                                stroke-linecap="round" stroke-linejoin="round" class="size-4">
                                                <path d="M12 5v14M5 12h14"/>
                                            </svg>
                                            Tambah Penugasan
                                        </a>
                                    </td>
                                </tr>
                            @endforelse

                            {{-- HASIL FILTER KOSONG --}}
                            <tr id="no-filter-result" class="hidden">
                                <td colspan="7" class="px-6 py-12 text-center">
                                    <div class="mx-auto flex size-12 items-center justify-center rounded-xl bg-gray-100 text-gray-400">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                            fill="none" stroke="currentColor" stroke-width="1.8"
                                            stroke-linecap="round" stroke-linejoin="round" class="size-6">
                                            <circle cx="11" cy="11" r="7"/>
                                            <path d="m20 20-4-4M8 11h6"/>
                                        </svg>
                                    </div>

                                    <p class="mt-3 text-sm font-semibold text-gray-700">
                                        Penugasan tidak ditemukan
                                    </p>

                                    <p class="mt-1 text-xs text-gray-400">
                                        Coba gunakan kata kunci atau filter status lainnya.
                                    </p>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                {{-- FOOTER DAN PAGINATION --}}
                <div class="flex flex-col justify-between gap-4 border-t border-gray-100 px-5 py-4 sm:flex-row sm:items-center">
                    <p class="text-xs text-gray-500">
                        @if ($productionStudents->total() > 0)
                            Menampilkan
                            <span class="font-semibold text-gray-700">
                                {{ $productionStudents->firstItem() }}–{{ $productionStudents->lastItem() }}
                            </span>
                            dari
                            <span class="font-semibold text-gray-700">
                                {{ $productionStudents->total() }}
                            </span>
                            penugasan siswa
                        @else
                            Belum ada data penugasan siswa
                        @endif
                    </p>

                    @if ($productionStudents->hasPages())
                        <div class="shrink-0">
                            {{ $productionStudents->links() }}
                        </div>
                    @endif
                </div>
            </div>

        </div>
    </div>

    {{-- SEARCH DAN FILTER CLIENT SIDE --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const searchInput = document.getElementById('assignment-search');
            const statusFilter = document.getElementById('status-filter');
            const resetButton = document.getElementById('reset-filter');

            const rows = document.querySelectorAll('.assignment-row');
            const noResult = document.getElementById('no-filter-result');
            const resultLabel = document.getElementById('filter-result');

            function filterAssignments() {
                const keyword = searchInput.value.trim().toLowerCase();
                const selectedStatus = statusFilter.value;

                let visibleCount = 0;

                rows.forEach(function (row) {
                    const searchData = row.dataset.search || '';
                    const rowStatus = row.dataset.status || '';

                    const matchesSearch = searchData.includes(keyword);
                    const matchesStatus = !selectedStatus || rowStatus === selectedStatus;

                    const isVisible = matchesSearch && matchesStatus;

                    row.classList.toggle('hidden', !isVisible);

                    if (isVisible) {
                        visibleCount++;
                    }
                });

                noResult.classList.toggle(
                    'hidden',
                    visibleCount !== 0 || rows.length === 0
                );

                resultLabel.textContent =
                    'Menampilkan ' + visibleCount + ' dari ' + rows.length + ' penugasan di halaman ini';
            }

            searchInput.addEventListener('input', filterAssignments);
            statusFilter.addEventListener('change', filterAssignments);

            resetButton.addEventListener('click', function () {
                searchInput.value = '';
                statusFilter.value = '';

                filterAssignments();
            });

            filterAssignments();
        });
    </script>
</x-app-layout>
