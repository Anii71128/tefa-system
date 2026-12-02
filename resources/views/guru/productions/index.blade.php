@php
    // Data produksi pada halaman yang sedang ditampilkan
    $productionRows = $productions->getCollection();

    // Kartu ringkasan berdasarkan data database
    $cards = [
        [
            'label' => 'Total Produksi',
            'value' => $summary['total'],
            'note' => 'Semua data produksi',
            'label_c' => 'text-gray-600',
            'icon' => 'bg-gray-100 text-gray-500',
        ],
        [
            'label' => 'Direncanakan',
            'value' => $summary['planned'],
            'note' => 'Produksi belum dimulai',
            'label_c' => 'text-blue-700',
            'icon' => 'bg-blue-50 text-blue-600',
        ],
        [
            'label' => 'Sedang Berjalan',
            'value' => $summary['in_progress'],
            'note' => 'Produksi berlangsung',
            'label_c' => 'text-amber-700',
            'icon' => 'bg-amber-50 text-amber-600',
        ],
        [
            'label' => 'Quality Control',
            'value' => $summary['qc'],
            'note' => 'Dalam pemeriksaan',
            'label_c' => 'text-purple-700',
            'icon' => 'bg-purple-50 text-purple-600',
        ],
        [
            'label' => 'Selesai',
            'value' => $summary['completed'],
            'note' => 'Produksi telah selesai',
            'label_c' => 'text-emerald-700',
            'icon' => 'bg-emerald-50 text-emerald-600',
        ],
    ];

    $selectClass = 'rounded-lg border-gray-200 py-2 pr-9 pl-3 text-sm text-gray-700 focus:border-emerald-600 focus:ring-emerald-600';

    $statusLabels = [
        'planned' => 'Direncanakan',
        'in_progress' => 'Sedang Produksi',
        'qc' => 'Quality Control',
        'revision' => 'Revisi',
        'completed' => 'Selesai',
    ];
@endphp
<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-start justify-between gap-4">
            <div>
            </div>

            <a href="{{ route('guru.productions.create') }}"
                class="inline-flex items-center gap-2 rounded-lg bg-emerald-800 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-emerald-900 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-emerald-800">
                <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                    stroke-linecap="round">
                    <path d="M12 5v14M5 12h14" />
                </svg>
                Tambah Produksi
            </a>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="mx-auto max-w-7xl space-y-5 px-4 sm:px-6 lg:px-8">

            {{-- Notifikasi --}}
            @if (session('success'))
                <div class="rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                    {{ session('error') }}
                </div>
            @endif

            {{-- Kartu Ringkasan --}}
            <div class="grid grid-cols-2 gap-3 md:grid-cols-3 xl:grid-cols-5">
                @foreach ($cards as $c)
                    <div class="rounded-xl border border-gray-200 bg-white p-4 shadow-sm">
                        <div class="flex items-start justify-between gap-2">
                            <p class="text-xs font-medium {{ $c['label_c'] }}">
                                {{ $c['label'] }}
                            </p>

                            <span class="grid size-7 shrink-0 place-items-center rounded-lg {{ $c['icon'] }}">
                                <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M21 8l-9-5-9 5 9 5 9-5z" />
                                    <path d="M3 8v8l9 5 9-5V8" />
                                </svg>
                            </span>
                        </div>

                        <p class="mt-2 text-3xl font-semibold tracking-tight text-gray-900">
                            {{ number_format($c['value']) }}
                        </p>

                        <p class="mt-1 text-xs text-gray-500">
                            {{ $c['note'] }}
                        </p>
                    </div>
                @endforeach
            </div>

            {{-- Filter --}}
            <form method="GET" action="{{ route('guru.productions.index') }}"
                class="rounded-xl border border-gray-200 bg-white p-4 shadow-sm">

                <div class="flex flex-wrap items-center gap-3">
                    <div class="relative min-w-64 flex-1">
                        <svg class="pointer-events-none absolute top-1/2 left-3 size-4 -translate-y-1/2 text-gray-400"
                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                            stroke-linecap="round">
                            <circle cx="11" cy="11" r="7" />
                            <path d="M20 20l-3.5-3.5" />
                        </svg>

                        <input type="search" name="q" value="{{ request('q') }}"
                            placeholder="Cari nama produk atau guru..."
                            class="w-full rounded-lg border-gray-200 bg-gray-50 py-2 pr-3 pl-9 text-sm text-gray-800 placeholder:text-gray-400 focus:border-emerald-600 focus:ring-emerald-600">
                    </div>

                    <select name="status" class="{{ $selectClass }}">
                        <option value="">Semua Status</option>
                        @foreach ($statusLabels as $value => $label)
                            <option value="{{ $value }}" @selected(request('status') === $value)>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>

                    <select name="per_page" class="{{ $selectClass }}">
                        @foreach ([10, 25, 50] as $n)
                            <option value="{{ $n }}" @selected((int) request('per_page', 10) === $n)>
                                {{ $n }} baris
                            </option>
                        @endforeach
                    </select>

                    <button type="submit"
                        class="rounded-lg bg-emerald-800 px-4 py-2 text-sm font-medium text-white hover:bg-emerald-900">
                        Terapkan
                    </button>

                    <a href="{{ route('guru.productions.index') }}" title="Reset filter" aria-label="Reset filter"
                        class="grid size-9 place-items-center rounded-lg border border-gray-200 text-gray-500 hover:bg-gray-50">
                        <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round">
                            <path d="M3 12a9 9 0 109-9 9 9 0 00-6.4 2.6L3 8" />
                            <path d="M3 3v5h5" />
                        </svg>
                    </a>
                </div>
            </form>

            {{-- Tabel Produksi --}}
            <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[1000px] text-left text-sm">
                        <thead class="border-b border-gray-200 bg-gray-50 text-xs font-semibold text-gray-600">
                            <tr>
                                <th class="w-10 px-4 py-3">
                                    <input type="checkbox"
                                        class="rounded border-gray-300 text-emerald-700 focus:ring-emerald-600"
                                        aria-label="Pilih semua">
                                </th>
                                <th class="px-3 py-3">No</th>
                                <th class="px-3 py-3">Produk</th>
                                <th class="px-3 py-3">Jumlah Produksi</th>
                                <th class="px-3 py-3">Tanggal Produksi</th>
                                <th class="px-3 py-3">Guru</th>
                                <th class="px-3 py-3">Progress</th>
                                <th class="px-3 py-3">Status</th>
                                <th class="px-3 py-3 text-right">Aksi</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-100">
                            @forelse ($productions as $production)
                                @php
                                    $product = $production->product;
                                    $guru = $production->guru;

                                    $assignedStudents = $production->productionStudents;

                                    $totalStudents = $assignedStudents->count();

                                    $progress = $totalStudents > 0
                                        ? (int) round($assignedStudents->avg('progress'))
                                        : 0;

                                    $completedStudents = $assignedStudents
                                        ->where('status', 'completed')
                                        ->count();

                                    $submittedStudents = $assignedStudents
                                        ->filter(fn($student) => !empty($student->submission_file))
                                        ->count();

                                    $statusColors = [
                                        'planned' => 'bg-blue-50 text-blue-700 ring-blue-200',
                                        'in_progress' => 'bg-amber-50 text-amber-700 ring-amber-200',
                                        'qc' => 'bg-purple-50 text-purple-700 ring-purple-200',
                                        'revision' => 'bg-red-50 text-red-700 ring-red-200',
                                        'completed' => 'bg-emerald-50 text-emerald-700 ring-emerald-200',
                                    ];
                                @endphp

                                <tr class="hover:bg-gray-50/70">
                                    {{-- Checkbox --}}
                                    <td class="px-4 py-4">
                                        <input type="checkbox"
                                            class="rounded border-gray-300 text-emerald-700 focus:ring-emerald-600"
                                            aria-label="Pilih produksi {{ $production->id }}">
                                    </td>

                                    {{-- Nomor --}}
                                    <td class="px-3 py-4 text-gray-500">
                                        {{ str_pad(($productions->firstItem() ?? 1) + $loop->index, 2, '0', STR_PAD_LEFT) }}
                                    </td>

                                    {{-- Produk --}}
                                    <td class="px-3 py-4">
                                        <div class="flex items-center gap-3">
                                            @if ($product?->image)
                                                <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}"
                                                    class="size-11 shrink-0 rounded-lg border border-gray-200 object-cover">
                                            @else
                                                <span
                                                    class="grid size-11 shrink-0 place-items-center rounded-lg bg-gray-100 text-gray-400">
                                                    <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                        stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                                        <rect x="3" y="3" width="18" height="18" rx="3" />
                                                        <circle cx="9" cy="9" r="1.5" />
                                                        <path d="M21 15l-5-5L5 21" />
                                                    </svg>
                                                </span>
                                            @endif

                                            <div class="min-w-0">
                                                <a href="{{ route('guru.productions.show', $production) }}"
                                                    class="font-semibold text-gray-900 hover:text-emerald-700">
                                                    {{ $product?->name ?? 'Produk tidak ditemukan' }}
                                                </a>

                                                @if ($product?->category)
                                                    <p class="mt-0.5 text-xs text-gray-500">
                                                        {{ $product->category->name }}
                                                    </p>
                                                @elseif ($product?->description)
                                                    <p class="mt-0.5 max-w-xs truncate text-xs text-gray-500">
                                                        {{ \Illuminate\Support\Str::limit($product->description, 50) }}
                                                    </p>
                                                @endif
                                            </div>
                                        </div>
                                    </td>

                                    {{-- Jumlah Produksi --}}
                                    <td class="px-3 py-4 whitespace-nowrap">
                                        <span class="font-semibold text-gray-900">
                                            {{ number_format($production->quantity) }}
                                        </span>
                                        <span class="text-xs text-gray-500">unit</span>
                                    </td>

                                    {{-- Tanggal Produksi --}}
                                    <td class="px-3 py-4 whitespace-nowrap text-gray-600">
                                        {{ $production->production_date?->format('d M Y') ?? '-' }}
                                    </td>

                                    {{-- Guru --}}
                                    <td class="px-3 py-4">
                                        <span class="font-medium text-gray-800">
                                            {{ $guru?->name ?? '-' }}
                                        </span>
                                    </td>

                                    {{-- Progress --}}
                                    <td class="px-3 py-4">
                                        <div class="flex min-w-28 items-center gap-2">
                                            <div class="h-2 w-20 overflow-hidden rounded-full bg-gray-100">
                                                <div class="h-full rounded-full bg-[#25764C]"
                                                    style="width: {{ $progress }}%">
                                                </div>
                                            </div>

                                            <div>
                                                <span class="text-xs font-semibold text-gray-700">
                                                    {{ $progress }}%
                                                </span>

                                                <p class="mt-1 whitespace-nowrap text-[10px] text-gray-500">
                                                    {{ $completedStudents }}/{{ $totalStudents }} siswa selesai
                                                </p>

                                                <p class="whitespace-nowrap text-[10px] text-gray-500">
                                                    {{ $submittedStudents }} hasil dikumpulkan
                                                </p>
                                            </div>
                                        </div>
                                    </td>

                                    {{-- Status Produksi --}}
                                    <td class="px-3 py-4 whitespace-nowrap">
                                        <span
                                            class="inline-flex rounded-md px-2.5 py-1 text-xs font-medium ring-1 ring-inset {{ $statusColors[$production->status] ?? 'bg-gray-100 text-gray-600 ring-gray-200' }}">
                                            {{ $statusLabels[$production->status] ?? $production->status }}
                                        </span>
                                    </td>

                                    {{-- Aksi --}}
                                    <td class="px-3 py-4">
                                        <div class="flex justify-end gap-2">
                                            <a href="{{ route('guru.productions.show', $production) }}"
                                                class="rounded-lg border border-gray-200 px-3 py-1.5 text-xs font-medium text-gray-600 hover:bg-gray-50">
                                                Detail
                                            </a>

                                            <a href="{{ route('guru.productions.edit', $production) }}"
                                                class="rounded-lg bg-emerald-50 px-3 py-1.5 text-xs font-medium text-emerald-700 hover:bg-emerald-100">
                                                Edit
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="9" class="px-6 py-14 text-center">
                                        <div
                                            class="mx-auto mb-3 grid size-12 place-items-center rounded-full bg-gray-100 text-gray-400">
                                            <svg class="size-6" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M21 8l-9-5-9 5 9 5 9-5z" />
                                                <path d="M3 8v8l9 5 9-5V8" />
                                            </svg>
                                        </div>

                                        <p class="font-medium text-gray-700">
                                            Belum ada data produksi.
                                        </p>

                                        <p class="mt-1 text-sm text-gray-500">
                                            Tambahkan data melalui tombol
                                            <span class="font-medium">Tambah Produksi</span>.
                                        </p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- Pagination --}}
                <div
                    class="flex flex-wrap items-center justify-between gap-3 border-t border-gray-200 px-4 py-3 text-xs text-gray-600">
                    <span>
                        @if ($productions->count())
                            Menampilkan
                            <b>{{ $productions->firstItem() }} - {{ $productions->lastItem() }}</b>
                            dari
                            <b>{{ $productions->total() }}</b>
                            data produksi
                        @else
                            Tidak ada data
                        @endif
                    </span>

                    @if ($productions->hasPages())
                        {{ $productions->links() }}
                    @endif
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
