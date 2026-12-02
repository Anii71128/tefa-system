<x-app-layout>
    <x-slot name="header">
        <div class="mx-auto flex w-full flex-col gap-2 px-5 sm:px-7 lg:px-9 xl:px-10">
            <div class="flex items-center gap-2 text-xs">
                <span class="text-gray-400">TEFA Siswa</span>
                <span class="text-gray-300">›</span>
                <span class="font-semibold text-gray-800">Hasil Quality Control</span>
            </div>

            <h2 class="text-2xl font-bold tracking-tight text-[#1F2937] sm:text-[28px]">
                Hasil Quality Control
            </h2>

            <p class="text-xs text-gray-500">
                Pantau hasil pemeriksaan dan catatan revisi tugas produksi dari Guru.
            </p>
        </div>
    </x-slot>

    @php
        $totalQC = $qualityControls->total();
        $passedQC = $qualityControls->getCollection()->where('status', 'passed')->count();
        $revisionQC = $qualityControls->getCollection()->where('status', 'revision')->count();
        $pendingQC = $qualityControls->getCollection()->where('status', 'pending')->count();

        $statusConfig = [
            'passed' => [
                'label' => 'Lulus QC',
                'class' => 'border-emerald-100 bg-emerald-50 text-emerald-700',
                'dot' => 'bg-emerald-500',
            ],
            'revision' => [
                'label' => 'Perlu Revisi',
                'class' => 'border-amber-100 bg-amber-50 text-amber-700',
                'dot' => 'bg-amber-500',
            ],
            'pending' => [
                'label' => 'Menunggu Pemeriksaan',
                'class' => 'border-gray-200 bg-gray-50 text-gray-600',
                'dot' => 'bg-gray-400',
            ],
        ];
    @endphp

    <div class="w-full py-6 sm:py-8">
        <div class="mx-auto flex w-full flex-col gap-6 px-5 sm:px-7 lg:px-9 xl:px-10">

            {{-- RINGKASAN --}}
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
                <section class="rounded-2xl border border-gray-100 bg-white p-5 shadow-sm">
                    <p class="text-xs font-medium text-gray-500">Total Pemeriksaan</p>
                    <p class="mt-3 text-3xl font-extrabold text-gray-900">{{ $totalQC }}</p>
                    <p class="mt-1 text-[11px] text-gray-400">Seluruh riwayat QC</p>
                </section>

                <section class="rounded-2xl border border-emerald-100 bg-white p-5 shadow-sm">
                    <p class="text-xs font-medium text-gray-500">Lulus QC</p>
                    <p class="mt-3 text-3xl font-extrabold text-emerald-600">{{ $passedQC }}</p>
                    <p class="mt-1 text-[11px] text-gray-400">Pemeriksaan berhasil</p>
                </section>

                <section class="rounded-2xl border border-amber-100 bg-white p-5 shadow-sm">
                    <p class="text-xs font-medium text-gray-500">Perlu Revisi</p>
                    <p class="mt-3 text-3xl font-extrabold text-amber-600">{{ $revisionQC }}</p>
                    <p class="mt-1 text-[11px] text-gray-400">Perlu diperbaiki kembali</p>
                </section>

                <section class="rounded-2xl border border-gray-100 bg-white p-5 shadow-sm">
                    <p class="text-xs font-medium text-gray-500">Menunggu Pemeriksaan</p>
                    <p class="mt-3 text-3xl font-extrabold text-gray-700">{{ $pendingQC }}</p>
                    <p class="mt-1 text-[11px] text-gray-400">Belum mendapat keputusan</p>
                </section>
            </div>

            {{-- RIWAYAT QC --}}
            <section class="overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-sm">
                <div
                    class="flex flex-col justify-between gap-2 border-b border-gray-100 p-5 sm:flex-row sm:items-center sm:px-6">
                    <div>
                        <h3 class="text-base font-bold text-gray-800">Riwayat Pemeriksaan</h3>
                        <p class="mt-1 text-xs text-gray-500">
                            Daftar hasil pemeriksaan kualitas tugas produksi kamu.
                        </p>
                    </div>

                    <span class="w-fit rounded-full bg-emerald-50 px-3 py-1.5 text-[10px] font-semibold text-[#14583F]">
                        {{ $totalQC }} Data Pemeriksaan
                    </span>
                </div>

                @if ($qualityControls->isEmpty())
                    <div class="flex flex-col items-center justify-center px-5 py-16 text-center">
                        <span class="flex h-14 w-14 items-center justify-center rounded-full bg-gray-100 text-gray-400">
                            <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7"
                                    d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622C17.176 19.29 21 14.591 21 9c0-1.042-.133-2.053-.382-3.016z" />
                            </svg>
                        </span>

                        <h4 class="mt-4 text-sm font-bold text-gray-800">
                            Belum Ada Hasil Pemeriksaan
                        </h4>

                        <p class="mt-1 max-w-sm text-xs leading-5 text-gray-500">
                            Hasil Quality Control akan muncul di sini setelah Guru memeriksa tugas produksi kamu.
                        </p>

                        <a href="{{ route('siswa.tasks.index') }}"
                            class="mt-5 rounded-xl bg-[#14583F] px-5 py-2.5 text-xs font-semibold text-white transition hover:bg-emerald-800">
                            Lihat Tugas Saya
                        </a>
                    </div>
                @else
                    <div class="divide-y divide-gray-100">
                        @foreach ($qualityControls as $qc)
                            @php
                                $status = $statusConfig[$qc->status] ?? $statusConfig['pending'];
                            @endphp

                            <div
                                class="flex flex-col gap-4 p-5 transition hover:bg-gray-50/70 sm:flex-row sm:items-center sm:justify-between sm:px-6">
                                <div class="flex min-w-0 items-start gap-3">
                                    <span
                                        class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl
                                                {{ $qc->status === 'passed' ? 'bg-emerald-50 text-emerald-600' : ($qc->status === 'revision' ? 'bg-amber-50 text-amber-600' : 'bg-gray-100 text-gray-500') }}">
                                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                                d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622C17.176 19.29 21 14.591 21 9c0-1.042-.133-2.053-.382-3.016z" />
                                        </svg>
                                    </span>

                                    <div class="min-w-0">
                                        <h4 class="truncate text-sm font-bold text-gray-800">
                                            {{ $qc->production?->product?->name ?? 'Produk tidak tersedia' }}
                                        </h4>

                                        <p class="mt-1 text-xs text-gray-500">
                                            Tugas:
                                            {{ $qc->productionStudent?->task ?? 'Tugas produksi' }}
                                        </p>

                                        <div class="mt-2 flex flex-wrap items-center gap-x-3 gap-y-1 text-[10px] text-gray-400">
                                            <span>Guru: {{ $qc->checkedBy?->name ?? 'Guru TEFA' }}</span>
                                            <span>•</span>
                                            <span>{{ $qc->checked_at?->format('d M Y, H:i') ?? 'Tanggal belum tersedia' }}</span>
                                        </div>
                                    </div>
                                </div>

                                <div class="flex shrink-0 flex-wrap items-center gap-3 sm:justify-end">
                                    <span
                                        class="inline-flex items-center gap-2 rounded-full border px-3 py-1.5 text-[10px] font-semibold {{ $status['class'] }}">
                                        <span class="h-1.5 w-1.5 rounded-full {{ $status['dot'] }}"></span>
                                        {{ $status['label'] }}
                                    </span>

                                    <a href="{{ route('siswa.quality-controls.show', $qc->id) }}"
                                        class="inline-flex items-center gap-1 rounded-lg border border-gray-200 bg-white px-3 py-2 text-[11px] font-semibold text-gray-700 transition hover:border-[#14583F] hover:text-[#14583F]">
                                        Detail
                                        <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="m9 18 6-6-6-6" />
                                        </svg>
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    @if ($qualityControls->hasPages())
                        <div class="border-t border-gray-100 px-5 py-4 sm:px-6">
                            {{ $qualityControls->links() }}
                        </div>
                    @endif
                @endif
            </section>
        </div>
    </div>
</x-app-layout>