<x-app-layout>
    <div class="min-h-screen bg-[#F3F4F6] py-8">
        <div class="mx-auto max-w-[1440px] space-y-6 px-4 sm:px-6 lg:px-8">

            {{-- SUCCESS MESSAGE --}}
            @if (session('success'))
                <div
                    class="flex items-center gap-3 rounded-xl border border-green-200 bg-green-50 px-5 py-4 text-sm text-green-700 shadow-sm">
                    <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-green-100">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m5 13 4 4L19 7" />
                        </svg>
                    </span>
                    {{ session('success') }}
                </div>
            @endif

            {{-- PAGE INTRODUCTION --}}
            <section
                class="flex flex-col justify-between gap-4 rounded-xl border border-green-100 bg-gradient-to-r from-green-50 to-white p-5 sm:flex-row sm:items-center sm:p-6">
                <div>
                    <span class="text-[10px] font-bold uppercase tracking-[0.15em] text-green-700">
                        Dashboard Siswa
                    </span>

                    <h3 class="mt-2 text-lg font-bold text-gray-800 sm:text-xl">
                        Pantau Progres Tugasmu
                    </h3>

                    <p class="mt-1 text-xs leading-5 text-gray-500 sm:text-sm">
                        Lihat perkembangan pekerjaan, periksa tenggat waktu,
                        dan kumpulkan hasil produksi.
                    </p>
                </div>

                <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-green-100 text-green-700">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                            d="M4 19V5m0 14h16M8 15v-4m4 4V7m4 8V9m4 6V4" />
                    </svg>
                </div>
            </section>

            {{-- TASK LIST --}}
            <section class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm sm:p-6">

                {{-- SECTION HEADER --}}
                <div class="mb-6 flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
                    <div>
                        <h3 class="text-base font-bold text-gray-800">
                            Progres Tugas Saya
                        </h3>
                        <p class="mt-1 text-xs text-gray-400">
                            Perbarui progres dan kumpulkan hasil pekerjaanmu.
                        </p>
                    </div>

                    <span
                        class="inline-flex w-fit items-center gap-2 rounded-lg border border-green-100 bg-green-50 px-3 py-2 text-xs font-semibold text-green-700">
                        <span class="h-2 w-2 rounded-full bg-green-500"></span>
                        {{ $tasks->total() }} Tugas
                    </span>
                </div>

                @if ($tasks->isEmpty())

                    {{-- EMPTY STATE --}}
                    <div
                        class="flex flex-col items-center justify-center rounded-xl border border-dashed border-gray-200 bg-[#FAFBFC] px-5 py-16 text-center">

                        <div class="flex h-16 w-16 items-center justify-center rounded-2xl bg-green-50 text-green-600">
                            <svg class="h-8 w-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6"
                                    d="M8 6h13M8 12h13M8 18h13M3 6h.01M3 12h.01M3 18h.01" />
                            </svg>
                        </div>

                        <h4 class="mt-4 text-sm font-bold text-gray-800">
                            Belum Ada Tugas
                        </h4>

                        <p class="mt-2 max-w-sm text-xs leading-5 text-gray-400">
                            Tugas produksi yang diberikan oleh guru akan muncul di halaman ini.
                            Silakan periksa kembali nanti.
                        </p>

                    </div>

                @else

                    {{-- TASK CARDS --}}
                    <div class="space-y-4">

                        @foreach ($tasks as $task)

                            @php
                                $progressValue = min(100, max(0, (int) ($task->progress ?? 0)));

                                $stage = min(5, max(1, (int) ceil($progressValue / 20)));

                                if ($progressValue >= 100) {
                                    $stageLabel = 'Pekerjaan Selesai';
                                } elseif ($progressValue >= 80) {
                                    $stageLabel = 'Tahap Penyelesaian';
                                } elseif ($progressValue >= 60) {
                                    $stageLabel = 'Tahap Pengerjaan Lanjutan';
                                } elseif ($progressValue >= 40) {
                                    $stageLabel = 'Tahap Pengerjaan';
                                } elseif ($progressValue >= 20) {
                                    $stageLabel = 'Tahap Awal Pengerjaan';
                                } else {
                                    $stageLabel = 'Belum Dimulai';
                                }
                            @endphp

                            <article
                                class="overflow-hidden rounded-xl border border-gray-200 bg-white transition duration-200 hover:border-green-200 hover:shadow-md">

                                {{-- CARD HEADER --}}
                                <div class="flex flex-col justify-between gap-4 p-4 sm:flex-row sm:items-start sm:p-5">

                                    <div class="flex min-w-0 items-start gap-3">

                                        <div
                                            class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-green-50 text-green-700">
                                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                                    d="M4 7a2 2 0 012-2h12a2 2 0 012 2v10a2 2 0 01-2 2H6a2 2 0 01-2-2V7z" />
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                                    d="M8 5V3m8 2V3M4 10h16" />
                                            </svg>
                                        </div>

                                        <div class="min-w-0">
                                            <div class="flex flex-wrap items-center gap-2">
                                                <h4 class="text-sm font-bold text-gray-800 sm:text-base">
                                                    {{ $task->production?->product?->name ?? 'Produk tidak tersedia' }}
                                                </h4>

                                                <span
                                                    class="rounded-md bg-gray-100 px-2 py-1 text-[9px] font-bold text-gray-500">
                                                    #TSK-{{ str_pad($task->id, 4, '0', STR_PAD_LEFT) }}
                                                </span>
                                            </div>

                                            <p class="mt-1 text-xs leading-5 text-gray-500">
                                                {{ $task->task }}
                                            </p>

                                            <div class="mt-2 flex flex-wrap items-center gap-2 text-[10px] text-gray-400">
                                                <svg class="h-3.5 w-3.5 text-red-400" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                                        d="M8 7V3m8 4V3M4 11h16M5 5h14a1 1 0 011 1v14H4V6a1 1 0 011-1z" />
                                                </svg>

                                                Deadline:
                                                <span class="font-semibold text-gray-600">
                                                    {{ $task->deadline?->format('d M Y') ?? 'Belum ditentukan' }}
                                                </span>
                                            </div>
                                        </div>
                                    </div>

                                    {{-- STATUS --}}
                                    <div class="shrink-0">
                                        @if ($task->status === 'completed')
                                            <span
                                                class="inline-flex items-center gap-1.5 rounded-full bg-green-50 px-3 py-1.5 text-[10px] font-semibold text-green-700">
                                                <span class="h-1.5 w-1.5 rounded-full bg-green-500"></span>
                                                Selesai
                                            </span>
                                        @elseif ($task->status === 'in_progress')
                                            <span
                                                class="inline-flex items-center gap-1.5 rounded-full bg-blue-50 px-3 py-1.5 text-[10px] font-semibold text-blue-700">
                                                <span class="h-1.5 w-1.5 rounded-full bg-blue-500"></span>
                                                Sedang Dikerjakan
                                            </span>
                                        @else
                                            <span
                                                class="inline-flex items-center gap-1.5 rounded-full bg-amber-50 px-3 py-1.5 text-[10px] font-semibold text-amber-700">
                                                <span class="h-1.5 w-1.5 rounded-full bg-amber-500"></span>
                                                Menunggu
                                            </span>
                                        @endif
                                    </div>

                                </div>

                                {{-- PROGRESS SECTION --}}
                                <div class="border-t border-gray-100 px-4 py-5 sm:px-5">

                                    <div class="flex flex-wrap items-center justify-between gap-3">
                                        <div>
                                            <h5 class="text-xs font-bold text-gray-700">
                                                Progress Pengerjaan
                                            </h5>
                                            <p class="mt-1 text-[10px] text-gray-400">
                                                {{ $stageLabel }}
                                            </p>
                                        </div>

                                        <span class="text-lg font-bold text-green-700">
                                            {{ $progressValue }}<span class="text-xs text-gray-400">%</span>
                                        </span>
                                    </div>

                                    {{-- PROGRESS BAR --}}
                                    <div class="mt-4 h-2.5 w-full overflow-hidden rounded-full bg-gray-100">
                                        <div class="h-full rounded-full bg-[#079669] transition-all duration-500"
                                            style="width: {{ $progressValue }}%">
                                        </div>
                                    </div>

                                    {{-- STAGE AND TARGET --}}
                                    <div class="mt-4 flex flex-col justify-between gap-3 sm:flex-row sm:items-center">

                                        <div class="flex items-center gap-2">
                                            <span
                                                class="flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-green-100">
                                                <svg class="h-3 w-3 text-green-700" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                                        d="m5 13 4 4L19 7" />
                                                </svg>
                                            </span>

                                            <span class="text-[11px] text-gray-500">
                                                Tahap <strong class="text-gray-700">{{ $stage }} dari 5</strong>
                                                — {{ $stageLabel }}
                                            </span>
                                        </div>

                                        <div class="flex flex-wrap items-center gap-2 text-[10px]">
                                            <span class="text-gray-500">
                                                Target Shift: <strong class="text-gray-700">80%</strong>
                                            </span>

                                            @if ($progressValue < 80)
                                                <span
                                                    class="rounded-md border border-amber-200 bg-amber-50 px-2 py-1 font-semibold text-amber-700">
                                                    ↓ -{{ 80 - $progressValue }}% dari target
                                                </span>
                                            @else
                                                <span
                                                    class="rounded-md border border-green-200 bg-green-50 px-2 py-1 font-semibold text-green-700">
                                                    <svg class="mr-1 inline h-3 w-3" fill="none" stroke="currentColor"
                                                        viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                            d="m5 13 4 4L19 7" />
                                                    </svg>
                                                    Target tercapai
                                                </span>
                                            @endif
                                        </div>

                                    </div>
                                </div>

                                {{-- CARD FOOTER --}}
                                <div
                                    class="flex flex-col justify-between gap-3 border-t border-gray-100 bg-[#FAFBFC] px-4 py-4 sm:flex-row sm:items-center sm:px-5">

                                    {{-- SUBMISSION STATUS --}}
                                    <div class="flex items-center gap-2">
                                        @if ($task->submission_file)
                                            <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-green-50">
                                                <svg class="h-4 w-4 text-green-600" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                                        d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8zM14 2v6h6" />
                                                </svg>
                                            </span>

                                            <div>
                                                <p class="text-[11px] font-semibold text-green-700">
                                                    File sudah dikumpulkan
                                                </p>
                                                <p class="mt-0.5 max-w-[220px] truncate text-[10px] text-gray-400">
                                                    {{ basename($task->submission_file) }}
                                                </p>
                                            </div>
                                        @else
                                            <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-amber-50">
                                                <svg class="h-4 w-4 text-amber-600" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                                        d="M12 8v4m0 4h.01M10.3 3.86 2.6 17.2A2 2 0 004.3 20h15.4a2 2 0 001.7-2.8L13.7 3.86a2 2 0 00-3.4 0z" />
                                                </svg>
                                            </span>

                                            <div>
                                                <p class="text-[11px] font-semibold text-amber-700">
                                                    Belum ada file pengumpulan
                                                </p>
                                                <p class="mt-0.5 text-[10px] text-gray-400">
                                                    Upload hasil pekerjaanmu
                                                </p>
                                            </div>
                                        @endif
                                    </div>

                                    {{-- ACTION --}}
                                    <a href="{{ route('siswa.progress.edit', $task->id) }}"
                                        class="inline-flex items-center justify-center gap-2 rounded-lg bg-[#168653] px-4 py-2.5 text-xs font-bold text-white shadow-sm transition hover:bg-green-800 focus:outline-none focus:ring-4 focus:ring-green-100">

                                        Perbarui Progres

                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                                d="M5 12h14m-6-6 6 6-6 6" />
                                        </svg>
                                    </a>

                                </div>

                            </article>

                        @endforeach

                    </div>

                    {{-- PAGINATION --}}
                    @if ($tasks->hasPages())
                        <div class="mt-6 border-t border-gray-100 pt-5">
                            {{ $tasks->links() }}
                        </div>
                    @endif

                @endif

            </section>

        </div>
    </div>
</x-app-layout>
