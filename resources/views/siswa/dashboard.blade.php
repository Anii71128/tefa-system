<x-app-layout>
    <div class="min-h-screen w-full min-w-0 bg-[#F4F5F7] py-6 sm:py-8">
        <div class="mx-auto flex w-full min-w-0 max-w-[1440px] flex-col gap-6 px-4 sm:px-6 lg:px-8">
            <section
                class="flex flex-col justify-between gap-4 rounded-2xl border border-gray-100 bg-white p-5 shadow-sm sm:p-6 lg:flex-row lg:items-center">
                <div>
                    <p class="mb-2 text-xs font-semibold uppercase tracking-wider text-[#9CA3AF]">
                        Dashboard Siswa
                    </p>

                    <div class="flex flex-wrap items-center gap-2">
                        <h1 class="text-2xl font-bold tracking-tight text-[#202532] sm:text-3xl">
                            Halo, {{ auth()->user()->name }}
                        </h1>

                        <svg class="h-7 w-7 text-[#329B68]" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                            aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                d="M8 11V5a2 2 0 0 1 4 0v5-2a2 2 0 0 1 4 0v3-1a2 2 0 0 1 4 0v5a8 8 0 0 1-8 8h-1a8 8 0 0 1-5.7-2.3L2 14a2 2 0 0 1 3-2.6L8 14" />
                        </svg>
                    </div>

                    <p class="mt-2 text-sm leading-relaxed text-gray-500 sm:text-base">
                        Pantau tugas dan progres pekerjaanmu di sini.
                    </p>
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    <div
                        class="inline-flex items-center gap-2 rounded-xl border border-gray-200 bg-gray-50 px-3 py-2.5 text-xs font-medium text-gray-600 sm:text-sm">
                        <svg class="h-4 w-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <circle cx="12" cy="12" r="9" stroke-width="1.8" />
                            <path stroke-linecap="round" stroke-width="1.8" d="M12 7v5l3 2" />
                        </svg>
                        Ringkasan Aktivitas
                    </div>

                    <div
                        class="inline-flex items-center gap-2 rounded-xl border border-green-200 bg-green-50 px-3 py-2.5 text-xs font-semibold text-[#25764C] sm:text-sm">
                        <span class="h-2 w-2 rounded-full bg-[#25764C]"></span>
                        Siswa TEFA
                    </div>
                </div>
            </section>

            <section class="flex flex-col items-stretch gap-5 lg:flex-row">
                <div
                    class="flex min-w-0 flex-1 flex-col rounded-2xl border border-gray-200 bg-white p-5 shadow-sm sm:p-6">
                    <div class="mb-6 flex items-center justify-between">
                        <p class="text-xs font-bold uppercase tracking-wider text-gray-400">
                            Progress Saya
                        </p>

                        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-green-50 text-[#25764C]">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-width="1.8"
                                    d="M4 19V5m0 14h16M8 15v-4m4 4V7m4 8V9m4 6V4" />
                            </svg>
                        </div>
                    </div>

                    <p class="text-sm font-semibold text-gray-700">
                        Progress Keseluruhan
                    </p>

                    <div class="mt-3 flex flex-wrap items-center gap-3">
                        <h2 class="text-4xl font-extrabold tracking-tight text-[#202532] sm:text-5xl">
                            {{ $averageProgress }}%
                        </h2>

                        <span
                            class="inline-flex items-center gap-1 rounded-full bg-green-100 px-2.5 py-1 text-xs font-semibold text-[#25764C]">
                            <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="m5 12 4 4L19 6" />
                            </svg>
                            Rata-rata progres
                        </span>
                    </div>

                    <div class="mt-5 h-2.5 w-full overflow-hidden rounded-full bg-gray-100">
                        <div class="h-full rounded-full bg-[#329B68] transition-all duration-500"
                            style="width: {{ min(100, max(0, $averageProgress)) }}%">
                        </div>
                    </div>

                    <div class="mt-6 flex flex-wrap items-center justify-between gap-3 border-t border-gray-100 pt-5">
                        <div class="flex items-center gap-2 text-sm text-gray-500">
                            <span class="h-2.5 w-2.5 rounded-full bg-[#329B68]"></span>
                            {{ $completedTasks->count() }} tugas selesai
                        </div>

                        <div class="flex items-center gap-2 text-sm text-gray-500">
                            <span class="h-2.5 w-2.5 rounded-full bg-amber-500"></span>
                            {{ $activeTasks->count() }} tugas aktif
                        </div>
                    </div>

                    <div class="mt-5 flex flex-wrap gap-2">
                        <span class="rounded-lg bg-blue-50 px-3 py-2 text-xs font-semibold text-blue-700">
                            {{ $activeTasks->count() }} Tugas Aktif
                        </span>

                        <span class="rounded-lg bg-red-50 px-3 py-2 text-xs font-semibold text-red-600">
                            {{ $overdueTasks->count() }} Terlambat
                        </span>
                    </div>
                </div>

                <div
                    class="flex min-w-0 flex-1 flex-col rounded-2xl border border-gray-200 bg-white p-5 shadow-sm sm:p-6">
                    <div class="mb-6 flex items-center justify-between">
                        <p class="text-xs font-bold uppercase tracking-wider text-gray-400">
                            Tenggat Waktu
                        </p>

                        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-amber-50 text-amber-600">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <circle cx="12" cy="12" r="9" stroke-width="1.8" />
                                <path stroke-linecap="round" stroke-width="1.8" d="M12 7v5l3 2" />
                            </svg>
                        </div>
                    </div>

                    <p class="mb-4 text-sm font-semibold text-gray-700">
                        Deadline Terdekat
                    </p>

                    <div class="flex flex-col gap-3">
                        @forelse ($upcomingTasks->take(3) as $task)
                            <div
                                class="flex flex-col justify-between gap-3 rounded-xl bg-[#F8F9FA] p-3 sm:flex-row sm:items-center">
                                <div class="min-w-0 flex-1">
                                    <p class="truncate text-sm font-semibold text-gray-700">
                                        {{ $task->task }}
                                    </p>

                                    <p class="mt-1 text-xs text-gray-400">
                                        {{ $task->production?->product?->name ?? 'Tugas Produksi' }}
                                    </p>
                                </div>

                                @if ($task->deadline->lt(today()))
                                    <span
                                        class="w-fit shrink-0 rounded-lg border border-red-200 bg-red-50 px-2.5 py-1.5 text-xs font-semibold text-red-600">
                                        Terlambat
                                    </span>
                                @elseif ($task->deadline->isToday())
                                    <span
                                        class="w-fit shrink-0 rounded-lg border border-red-200 bg-red-50 px-2.5 py-1.5 text-xs font-semibold text-red-600">
                                        Hari ini
                                    </span>
                                @else
                                    <span
                                        class="w-fit shrink-0 rounded-lg border border-amber-200 bg-amber-50 px-2.5 py-1.5 text-xs font-semibold text-amber-700">
                                        {{ $task->deadline->diffInDays(today()) }} hari lagi
                                    </span>
                                @endif
                            </div>
                        @empty
                            <div class="rounded-xl bg-gray-50 px-4 py-8 text-center">
                                <p class="text-sm text-gray-400">
                                    Belum ada deadline terdekat.
                                </p>
                            </div>
                        @endforelse
                    </div>

                    <div class="mt-5 border-t border-gray-100 pt-4">
                        <a href="{{ route('siswa.tasks.index') }}"
                            class="flex items-center justify-end gap-2 text-sm font-semibold text-[#25764C] transition hover:text-green-800">
                            Lihat Semua Tugas
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M5 12h14m-6-6 6 6-6 6" />
                            </svg>
                        </a>
                    </div>
                </div>

                <div
                    class="flex min-w-0 flex-1 flex-col rounded-2xl border border-indigo-100 bg-white p-5 shadow-sm sm:p-6">
                    <div class="mb-6 flex items-center justify-between">
                        <p class="text-xs font-bold uppercase tracking-wider text-indigo-600">
                            Efisiensi & Evaluasi
                        </p>

                        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-indigo-50 text-indigo-600">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-width="1.8"
                                    d="M12 3v2m0 14v2m9-9h-2M5 12H3m15.36-6.36-1.42 1.42M7.06 16.94l-1.42 1.42m12.72 0-1.42-1.42M7.06 7.06 5.64 5.64M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                            </svg>
                        </div>
                    </div>

                    <p class="mb-4 text-sm font-semibold text-gray-700">
                        Ringkasan Aktivitas
                    </p>

                    <div class="flex flex-col gap-4">
                        <div class="flex items-start gap-3">
                            <span class="mt-1.5 h-2 w-2 shrink-0 rounded-full bg-[#329B68]"></span>
                            <p class="text-sm leading-relaxed text-gray-600">
                                Kamu telah menyelesaikan
                                <strong class="text-gray-800">{{ $completedTasks->count() }} tugas</strong>.
                            </p>
                        </div>

                        <div class="flex items-start gap-3">
                            <span class="mt-1.5 h-2 w-2 shrink-0 rounded-full bg-[#329B68]"></span>
                            <p class="text-sm leading-relaxed text-gray-600">
                                Saat ini terdapat
                                <strong class="text-gray-800">{{ $activeTasks->count() }} tugas aktif</strong>
                                yang perlu kamu kerjakan.
                            </p>
                        </div>

                        <div class="flex items-start gap-3">
                            <span class="mt-1.5 h-2 w-2 shrink-0 rounded-full bg-amber-500"></span>
                            <p class="text-sm leading-relaxed text-gray-600">
                                Terdapat
                                <strong class="text-gray-800">{{ $overdueTasks->count() }} tugas terlambat</strong>
                                yang perlu diperhatikan.
                            </p>
                        </div>
                    </div>

                    <div class="mt-5 rounded-xl border border-indigo-100 bg-indigo-50/40 p-4">
                        <div class="flex items-center gap-2 text-indigo-600">
                            <svg class="h-4 w-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                    d="M12 9v3m0 4h.01M10.3 3.86 2.8 17a2 2 0 0 0 1.74 3h14.92a2 2 0 0 0 1.74-3l-7.5-13.14a2 2 0 0 0-3.4 0Z" />
                            </svg>

                            <p class="text-xs font-bold">
                                Pengingat Tugas
                            </p>
                        </div>

                        @if ($notifications->isNotEmpty())
                            <div class="mt-3 flex flex-col gap-3">
                                @foreach ($notifications->take(2) as $task)
                                    <div>
                                        <p class="text-xs font-semibold text-gray-700">
                                            {{ $task->task }}
                                        </p>

                                        <p class="mt-1 text-xs text-gray-500">
                                            Deadline: {{ $task->deadline?->format('d M Y') ?? 'Belum ditentukan' }}
                                        </p>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <p class="mt-2 text-xs leading-relaxed text-gray-500">
                                Tidak ada notifikasi tugas untuk saat ini. Tetap semangat!
                            </p>
                        @endif
                    </div>

                    <a href="{{ route('siswa.evaluations.index') }}"
                        class="mt-5 flex items-center justify-center gap-2 rounded-xl bg-indigo-500 px-4 py-3 text-sm font-semibold text-white transition hover:bg-indigo-600">
                        Lihat Evaluasi
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M5 12h14m-6-6 6 6-6 6" />
                        </svg>
                    </a>
                </div>
            </section>


            {{-- TUGAS AKTIF DAN NOTIFIKASI --}}
            <section class="flex flex-col gap-6 xl:flex-row">

                {{-- TABEL TUGAS --}}
                <div x-data="{ filter: 'Semua' }"
                    class="min-w-0 flex-[2] overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">
                    <div
                        class="flex flex-col justify-between gap-4 border-b border-gray-100 p-5 sm:flex-row sm:items-center sm:p-6">
                        <div>
                            <h2 class="text-base font-bold text-[#202532]">
                                Tugas Aktif & Antrean Produksi
                            </h2>
                            <p class="mt-1 text-xs text-gray-400">
                                Daftar pekerjaan Teaching Factory yang sedang kamu kerjakan.
                            </p>
                        </div>

                        <div class="flex flex-wrap items-center gap-1 rounded-xl bg-gray-100 p-1">
                            <template x-for="item in ['Semua', 'Aktif', 'Proses', 'Selesai']" :key="item">
                                <button type="button" @click="filter = item" :class="filter === item
                            ? 'bg-white text-gray-800 shadow-sm'
                            : 'text-gray-500 hover:text-gray-800'"
                                    class="rounded-lg px-3 py-2 text-xs font-semibold transition"
                                    x-text="item"></button>
                            </template>
                        </div>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full min-w-[650px] text-left">
                            <thead class="bg-gray-50/80">
                                <tr class="text-[10px] font-bold uppercase tracking-wider text-gray-400">
                                    <th class="px-6 py-4">Nama Produk</th>
                                    <th class="px-4 py-4">ID Tugas</th>
                                    <th class="px-4 py-4">Status</th>
                                    <th class="px-4 py-4">Deadline</th>
                                    <th class="px-6 py-4 text-right">Aksi</th>
                                </tr>
                            </thead>

                            <tbody class="divide-y divide-gray-100">
                                @forelse ($tasks as $task)
                                    @php
                                        $taskFilter = match ($task->status) {
                                            'assigned' => 'Aktif',
                                            'in_progress' => 'Proses',
                                            'completed' => 'Selesai',
                                            default => 'Aktif',
                                        };
                                    @endphp

                                    <tr data-status="{{ $taskFilter }}"
                                        x-show="filter === 'Semua' || filter === $el.dataset.status"
                                        class="transition hover:bg-gray-50/70">
                                        <td class="px-6 py-5">
                                            <p class="max-w-[200px] break-words text-sm font-bold text-gray-800">
                                                {{ $task->production?->product?->name ?? 'Tugas Produksi' }}
                                            </p>
                                            <p class="mt-1 max-w-[200px] break-words text-xs text-gray-400">
                                                {{ $task->task }}
                                            </p>
                                        </td>

                                        <td class="px-4 py-5">
                                            <span class="text-xs font-medium text-gray-500">
                                                #TSK-{{ str_pad($task->id, 4, '0', STR_PAD_LEFT) }}
                                            </span>
                                        </td>

                                        <td class="px-4 py-5">
                                            @if ($task->status === 'assigned')
                                                <span
                                                    class="inline-flex items-center gap-1.5 rounded-full border border-blue-100 bg-blue-50 px-3 py-1.5 text-xs font-semibold text-blue-600">
                                                    <span class="h-1.5 w-1.5 rounded-full bg-blue-500"></span>
                                                    Aktif
                                                </span>
                                            @elseif ($task->status === 'in_progress')
                                                <span
                                                    class="inline-flex items-center gap-1.5 rounded-full border border-indigo-100 bg-indigo-50 px-3 py-1.5 text-xs font-semibold text-indigo-600">
                                                    <span class="h-1.5 w-1.5 rounded-full bg-indigo-500"></span>
                                                    Proses
                                                </span>
                                            @else
                                                <span
                                                    class="inline-flex items-center gap-1.5 rounded-full border border-green-100 bg-green-50 px-3 py-1.5 text-xs font-semibold text-green-700">
                                                    <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor"
                                                        viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                            d="m5 12 4 4L19 6" />
                                                    </svg>
                                                    Selesai
                                                </span>
                                            @endif
                                        </td>

                                        <td class="px-4 py-5">
                                            <span class="whitespace-nowrap text-xs text-gray-500">
                                                {{ $task->deadline?->format('d M Y') ?? 'Belum ditentukan' }}
                                            </span>
                                        </td>

                                        <td class="px-6 py-5 text-right">
                                            <a href="{{ route('siswa.tasks.index') }}"
                                                class="inline-flex items-center gap-1 text-xs font-bold text-[#25764C] transition hover:text-green-800">
                                                Lanjutkan
                                                <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M5 12h14m-6-6 6 6-6 6" />
                                                </svg>
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="px-6 py-12 text-center">
                                            <div
                                                class="mx-auto flex h-12 w-12 items-center justify-center rounded-2xl bg-gray-100 text-gray-400">
                                                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                                        d="M8 6h13M8 12h13M8 18h13M3 6h.01M3 12h.01M3 18h.01" />
                                                </svg>
                                            </div>
                                            <p class="mt-3 text-sm font-semibold text-gray-600">
                                                Belum ada tugas produksi
                                            </p>
                                            <p class="mt-1 text-xs text-gray-400">
                                                Tugas dari guru akan muncul di sini.
                                            </p>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div
                        class="flex flex-col justify-between gap-3 border-t border-gray-100 px-6 py-4 sm:flex-row sm:items-center">
                        <p class="text-xs text-gray-400">
                            Menampilkan {{ $upcomingTasks->count() }} tugas produksi
                        </p>

                        <a href="{{ route('siswa.tasks.index') }}"
                            class="inline-flex items-center gap-2 text-xs font-bold text-[#25764C] transition hover:text-green-800">
                            Lihat semua tugas
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M5 12h14m-6-6 6 6-6 6" />
                            </svg>
                        </a>
                    </div>
                </div>

                {{-- NOTIFIKASI --}}
                <div
                    class="flex min-w-0 flex-1 flex-col overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm xl:max-w-[340px]">
                    <div class="flex items-center justify-between border-b border-gray-100 p-5">
                        <div class="flex items-center gap-2">
                            <h2 class="text-base font-bold text-[#202532]">
                                Notifikasi & Update
                            </h2>
                            <span class="h-2 w-2 rounded-full bg-[#329B68]"></span>
                        </div>

                        <svg class="h-4 w-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                d="M12 8v4l3 2m6-2a9 9 0 1 1-18 0 9 9 0 0 1 18 0z" />
                        </svg>
                    </div>

                    <div class="flex flex-1 flex-col divide-y divide-gray-100">
                        @forelse ($notifications->take(4) as $task)
                            <div class="flex gap-3 p-5 transition hover:bg-gray-50/70">
                                <div
                                    class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-emerald-50 text-[#329B68]">
                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                            d="M12 5v14m-7-7h14" />
                                    </svg>
                                </div>

                                <div class="min-w-0 flex-1">
                                    <p class="text-xs font-bold text-gray-800">
                                        Tugas perlu diperhatikan
                                    </p>

                                    <p class="mt-1 break-words text-xs leading-relaxed text-gray-500">
                                        {{ $task->task }}
                                    </p>

                                    <p class="mt-2 text-[10px] font-medium text-gray-400">
                                        Deadline: {{ $task->deadline?->format('d M Y') ?? 'Belum ditentukan' }}
                                    </p>
                                </div>
                            </div>
                        @empty
                            <div class="flex flex-1 flex-col items-center justify-center px-5 py-10 text-center">
                                <div
                                    class="flex h-12 w-12 items-center justify-center rounded-2xl bg-gray-50 text-gray-400">
                                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                            d="M15 17h5l-1.4-1.4A2 2 0 0 1 18 14.2V11a6 6 0 0 0-12 0v3.2a2 2 0 0 1-.6 1.4L4 17h5m6 0a3 3 0 0 1-6 0" />
                                    </svg>
                                </div>
                                <p class="mt-3 text-sm font-semibold text-gray-600">
                                    Belum ada notifikasi
                                </p>
                                <p class="mt-1 text-xs text-gray-400">
                                    Informasi terbaru akan muncul di sini.
                                </p>
                            </div>
                        @endforelse
                    </div>

                    <div class="border-t border-gray-100 p-4">
                        <a href="{{ route('siswa.tasks.index') }}"
                            class="flex items-center justify-center gap-2 text-xs font-bold text-[#25764C] transition hover:text-green-800">
                            Lihat semua tugas
                            <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M5 12h14m-6-6 6 6-6 6" />
                            </svg>
                        </a>
                    </div>
                </div>
            </section>
        </div>
    </div>
</x-app-layout>