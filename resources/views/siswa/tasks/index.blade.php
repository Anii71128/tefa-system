
<x-app-layout>
    @php
        $pageTasks = $tasks->getCollection();

        $activeCount = $pageTasks
            ->filter(fn ($task) => $task->status !== 'completed')
            ->count();

        $completedCount = $pageTasks
            ->where('status', 'completed')
            ->count();

        $nearestTask = $pageTasks
            ->filter(fn ($task) => $task->deadline && $task->status !== 'completed')
            ->sortBy('deadline')
            ->first();

        $nearestDeadline = $nearestTask?->deadline;
    @endphp

<div class="py-8">
    <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col gap-4 lg:flex-row">

                <div class="flex flex-1 items-center justify-between rounded-xl border border-gray-100 bg-white p-5 shadow-sm transition hover:shadow-md">
                    <div>
                        <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-500">
                            Tugas Aktif
                        </p>

                        <h3 class="mt-3 text-3xl font-bold text-slate-900">
                            {{ $activeCount }}
                        </h3>

                        <p class="mt-1 flex items-center gap-1.5 text-xs text-slate-500">
                            <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                            Dari {{ $tasks->total() }} total tugas
                        </p>
                    </div>

                    <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                        </svg>
                    </div>
                </div>
                <div class="flex flex-1 items-center justify-between rounded-xl border border-gray-100 bg-white p-5 shadow-sm transition hover:shadow-md">
                    <div>
                        <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-500">
                            Selesai
                        </p>

                        <h3 class="mt-3 text-3xl font-bold text-slate-900">
                            {{ $completedCount }}
                        </h3>

                        <p class="mt-1 flex items-center gap-1.5 text-xs text-slate-500">
                            <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                            Tugas berhasil diselesaikan
                        </p>
                    </div>

                    <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-emerald-100 text-emerald-600">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M5 13l4 4L19 7" />
                        </svg>
                    </div>
                </div>
                <div class="flex flex-1 items-center justify-between rounded-xl border border-gray-100 bg-white p-5 shadow-sm transition hover:shadow-md">
                    <div>
                        <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-500">
                            Deadline Terdekat
                        </p>

                        <h3 class="mt-3 text-xl font-bold text-slate-900">
                            {{ $nearestDeadline?->format('d M Y') ?? '-' }}
                        </h3>

                        <p class="mt-1 flex items-center gap-1.5 text-xs text-amber-600">
                            <span class="h-1.5 w-1.5 rounded-full bg-amber-500"></span>

                            @if ($nearestTask)
                                Segera selesaikan tugas
                            @else
                                Tidak ada deadline aktif
                            @endif
                        </p>
                    </div>

                    <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-amber-50 text-amber-500">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                d="M12 8v4l2.5 2.5M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                </div>

            </div>
            <div class="overflow-hidden rounded-xl border border-gray-100 bg-white shadow-sm">
                <div class="flex flex-col justify-between gap-4 border-b border-gray-100 px-5 py-5 sm:flex-row sm:items-center sm:px-6">
                    <div>
                        <h3 class="text-lg font-bold text-slate-800">
                            Tugas Produksi
                        </h3>

                        <p class="mt-1 text-xs text-slate-400">
                            Kelola dan selesaikan tugas produksi sesuai instruksi guru.
                        </p>
                    </div>
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="rounded-lg border border-indigo-100 bg-indigo-50 px-3 py-2 text-xs font-medium text-indigo-600">
                            Semua ({{ $tasks->total() }})
                        </span>

                        <span class="rounded-lg bg-slate-50 px-3 py-2 text-xs font-medium text-slate-500">
                            Aktif ({{ $activeCount }})
                        </span>

                        <span class="rounded-lg bg-slate-50 px-3 py-2 text-xs font-medium text-slate-500">
                            Selesai ({{ $completedCount }})
                        </span>
                    </div>
                </div>
                <div class="flex flex-col justify-between gap-3 border-b border-gray-100 px-5 py-4 sm:flex-row sm:items-center sm:px-6">
                    <p class="text-xs text-slate-400">
                        Daftar seluruh tugas produksi yang diberikan kepadamu.
                    </p>

                    <span class="text-xs text-slate-400">
                        Total:
                        <span class="font-semibold text-slate-700">
                            {{ $tasks->total() }} tugas
                        </span>
                    </span>
                </div>
                @if ($tasks->isEmpty())

                    <div class="px-5 py-16 text-center">
                        <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-slate-50 text-slate-400">
                            <svg class="h-8 w-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7"
                                    d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                            </svg>
                        </div>

                        <h4 class="mt-4 text-base font-semibold text-slate-800">
                            Belum Ada Tugas Produksi
                        </h4>

                        <p class="mt-1 text-sm text-slate-400">
                            Tugas produksi yang diberikan guru akan muncul di sini.
                        </p>
                    </div>

                @else
                    <div class="overflow-x-auto">
                        <table class="w-full min-w-[1050px] text-left">

                            <thead>
                                <tr class="border-b border-gray-100 text-[10px] font-semibold uppercase tracking-wider text-slate-400">
                                    <th class="px-6 py-4">No.</th>
                                    <th class="px-4 py-4">Produk & Guru</th>
                                    <th class="px-4 py-4">Deskripsi Tugas</th>
                                    <th class="px-4 py-4">Deadline</th>
                                    <th class="px-4 py-4">Progres</th>
                                  <th class="px-4 py-4">Status</th>
<th class="px-4 py-4">Status QC</th>
<th class="px-6 py-4 text-center">Aksi</th>
                                </tr>
                            </thead>

                            <tbody class="divide-y divide-gray-100">

                                @foreach ($tasks as $index => $task)

                                    @php
                                        $progress = min(100, max(0, (int) ($task->progress ?? 0)));
                                    @endphp

                                    <tr class="transition duration-200 hover:bg-slate-50/70">
                                        <td class="whitespace-nowrap px-6 py-5 text-xs text-slate-400">
                                            {{ $tasks->firstItem() + $index }}
                                        </td>
                                        <td class="max-w-[180px] px-4 py-5">
                                            <p class="text-xs font-semibold leading-5 text-slate-800">
                                                {{ $task->production?->product?->name ?? 'Produk tidak tersedia' }}
                                            </p>

                                            <p class="mt-1 text-[11px] text-slate-400">
                                                {{ $task->production?->guru?->name ?? 'Guru belum tersedia' }}
                                            </p>
                                        </td>

                                        <td class="max-w-[190px] px-4 py-5">
                                            <p class="line-clamp-2 text-xs leading-5 text-slate-600">
                                                {{ $task->task }}
                                            </p>
                                        </td>

                                        <td class="whitespace-nowrap px-4 py-5">
                                            @if ($task->deadline)
                                                <div class="flex items-center gap-1.5 text-xs text-slate-500">
                                                    <svg class="h-3.5 w-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7"
                                                            d="M8 7V3m8 4V3M4 11h16M5 5h14a1 1 0 011 1v14H4V6a1 1 0 011-1z" />
                                                    </svg>

                                                    {{ $task->deadline->format('d M Y') }}
                                                </div>
                                            @else
                                                <span class="text-xs text-slate-400">
                                                    Belum ditentukan
                                                </span>
                                            @endif
                                        </td>

                                        <td class="px-4 py-5">
                                            <div class="flex min-w-[100px] items-center gap-2">
                                                <div class="h-1.5 w-16 overflow-hidden rounded-full bg-slate-100">
                                                    <div
                                                        class="h-full rounded-full bg-emerald-500 transition-all"
                                                        style="width: {{ $progress }}%">
                                                    </div>
                                                </div>

                                                <span class="text-[11px] font-semibold text-slate-600">
                                                    {{ $progress }}%
                                                </span>
                                            </div>
                                        </td>

                                        <td class="whitespace-nowrap px-4 py-5">

                                            @if ($task->status === 'completed')

                                                <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-2.5 py-1 text-[10px] font-semibold text-emerald-700">
                                                    <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                                                    Selesai
                                                </span>

                                            @elseif ($task->status === 'in_progress')

                                                <span class="inline-flex items-center gap-1.5 rounded-full bg-indigo-50 px-2.5 py-1 text-[10px] font-semibold text-indigo-600">
                                                    <span class="h-1.5 w-1.5 rounded-full bg-indigo-500"></span>
                                                    Dikerjakan
                                                </span>

                                            @else

                                                <span class="inline-flex items-center gap-1.5 rounded-full bg-amber-50 px-2.5 py-1 text-[10px] font-semibold text-amber-700">
                                                    <span class="h-1.5 w-1.5 rounded-full bg-amber-500"></span>
                                                    Menunggu
                                                </span>

                                           @endif

</td>

{{-- Status Quality Control --}}
<td class="whitespace-nowrap px-4 py-5">
    @php
        $latestQC = $task->latestQualityControl;
    @endphp

    @if (!$latestQC)
        <span class="inline-flex items-center gap-1.5 rounded-full bg-slate-100 px-2.5 py-1 text-[10px] font-semibold text-slate-600">
            <span class="h-1.5 w-1.5 rounded-full bg-slate-400"></span>
            Belum Diperiksa
        </span>

    @elseif ($latestQC->status === 'passed')
        <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-2.5 py-1 text-[10px] font-semibold text-emerald-700">
            <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
            Lulus QC
        </span>

        <a href="{{ route('siswa.quality-controls.show', $latestQC->id) }}"
            class="mt-1 block text-[10px] font-semibold text-emerald-700 hover:underline">
            Lihat hasil
        </a>

    @elseif ($latestQC->status === 'revision')
        <span class="inline-flex items-center gap-1.5 rounded-full bg-amber-50 px-2.5 py-1 text-[10px] font-semibold text-amber-700">
            <span class="h-1.5 w-1.5 rounded-full bg-amber-500"></span>
            Perlu Revisi
        </span>

        <a href="{{ route('siswa.quality-controls.show', $latestQC->id) }}"
            class="mt-1 block text-[10px] font-semibold text-amber-700 hover:underline">
            Lihat catatan
        </a>

    @else
        <span class="inline-flex items-center gap-1.5 rounded-full bg-slate-100 px-2.5 py-1 text-[10px] font-semibold text-slate-600">
            <span class="h-1.5 w-1.5 rounded-full bg-slate-400"></span>
            Menunggu Pemeriksaan
        </span>
    @endif
</td>

<td class="whitespace-nowrap px-6 py-5 text-center">
                                            <a
                                                href="{{ route('siswa.tasks.show', $task->id) }}"
                                                class="inline-flex items-center justify-center gap-1.5 rounded-lg border border-slate-200 bg-white px-3 py-2 text-[11px] font-semibold text-slate-600 transition hover:border-emerald-200 hover:bg-emerald-50 hover:text-emerald-700"
                                            >
                                                <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7"
                                                        d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7"
                                                        d="M2.5 12s3.5-7 9.5-7 9.5 7 9.5 7-3.5 7-9.5 7-9.5-7-9.5-7z" />
                                                </svg>

                                                Detail
                                            </a>
                                        </td>

                                    </tr>

                                @endforeach

                            </tbody>
                        </table>
                    </div>

                    <div class="flex flex-col justify-between gap-3 border-t border-gray-100 px-5 py-4 sm:flex-row sm:items-center sm:px-6">

                        <p class="text-xs text-slate-400">
                            Menampilkan
                            <span class="font-semibold text-slate-600">
                                {{ $tasks->firstItem() ?? 0 }}
                            </span>
                            sampai
                            <span class="font-semibold text-slate-600">
                                {{ $tasks->lastItem() ?? 0 }}
                            </span>
                            dari
                            <span class="font-semibold text-slate-600">
                                {{ $tasks->total() }}
                            </span>
                            tugas produksi
                        </p>

                        <div>
                            {{ $tasks->onEachSide(1)->links() }}
                        </div>

                    </div>

                @endif

            </div>

        </div>
    </div>

</x-app-layout>
