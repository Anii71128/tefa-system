<x-app-layout>
    <div class="min-h-screen ">

        <div class="mx-auto max-w-7xl px-6 py-7">

            {{-- Breadcrumb --}}
            <div class="mb-5 flex items-center gap-2 text-sm">
                <a href="{{ route('guru.dashboard') }}" class="text-gray-400 transition hover:text-[#25764C]">
                    Dashboard
                </a>

                <span class="text-gray-300">›</span>

                <a href="{{ route('guru.quality-controls.index') }}"
                    class="text-gray-400 transition hover:text-[#25764C]">
                    Quality Control
                </a>

                <span class="text-gray-300">›</span>

                <span class="font-medium text-[#25764C]">
                    Detail QC
                </span>
            </div>

            {{-- Success Message --}}
            @if (session('success'))
                <div
                    class="mb-5 flex items-center gap-3 rounded-xl border border-green-200 bg-green-50 px-5 py-4 text-sm text-green-700">
                    <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="m5 12 4 4L19 6" />
                    </svg>
                    {{ session('success') }}
                </div>
            @endif

            {{-- Header --}}
            <div class="mb-7 flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
                <div>
                    <div class="mb-2 flex items-center gap-2">
                        <span class="rounded-full bg-green-100 px-3 py-1 text-xs font-semibold text-[#25764C]">
                            Detail Pemeriksaan
                        </span>
                    </div>

                    <h1 class="text-2xl font-bold tracking-tight text-[#202532]">
                        Detail Quality Control
                    </h1>

                    <p class="mt-1 text-sm text-gray-500">
                        Informasi pemeriksaan kualitas hasil produksi dan tugas siswa.
                    </p>
                </div>

                <a href="{{ route('guru.quality-controls.index') }}"
                    class="inline-flex items-center justify-center gap-2 rounded-xl border border-gray-200 bg-white px-4 py-2.5 text-sm font-semibold text-gray-600 shadow-sm transition hover:bg-gray-50">

                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="m15 18-6-6 6-6" />
                        <path d="M9 12h12" />
                    </svg>

                    Kembali
                </a>
            </div>

            {{-- Status Overview --}}
            <div class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-3">

                {{-- ID QC --}}
                <div class="rounded-2xl border border-gray-100 bg-white p-5 shadow-sm">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wide text-gray-400">
                                ID Pemeriksaan
                            </p>

                            <h3 class="mt-2 text-xl font-bold text-[#202532]">
                                QC-{{ str_pad($qualityControl->id, 4, '0', STR_PAD_LEFT) }}
                            </h3>
                        </div>

                        <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-blue-50 text-blue-600">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="1.8">
                                <rect x="4" y="3" width="16" height="18" rx="2" />
                                <path d="M8 8h8M8 12h8M8 16h5" />
                            </svg>
                        </div>
                    </div>
                </div>

                {{-- Produksi --}}
                <div class="rounded-2xl border border-gray-100 bg-white p-5 shadow-sm">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wide text-gray-400">
                                Nomor Produksi
                            </p>

                            <h3 class="mt-2 text-xl font-bold text-[#202532]">
                                PRD-{{ str_pad($qualityControl->production->id, 4, '0', STR_PAD_LEFT) }}
                            </h3>
                        </div>

                        <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-purple-50 text-purple-600">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="1.8">
                                <path d="M3 7h18M5 7l1 14h12l1-14" />
                                <path d="M9 7V4h6v3M9 11v6M15 11v6" />
                            </svg>
                        </div>
                    </div>
                </div>

                {{-- Status --}}
                <div class="rounded-2xl border border-gray-100 bg-white p-5 shadow-sm">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wide text-gray-400">
                                Hasil Pemeriksaan
                            </p>

                            <div class="mt-2">
                                @if ($qualityControl->status === 'pending')
                                    <span
                                        class="inline-flex items-center gap-2 rounded-full bg-blue-50 px-3 py-1.5 text-sm font-semibold text-blue-700">
                                        <span class="h-2 w-2 rounded-full bg-blue-500"></span>
                                        Pending
                                    </span>
                                @elseif ($qualityControl->status === 'passed')
                                    <span
                                        class="inline-flex items-center gap-2 rounded-full bg-green-50 px-3 py-1.5 text-sm font-semibold text-green-700">
                                        <span class="h-2 w-2 rounded-full bg-green-500"></span>
                                        Lulus
                                    </span>
                                @else
                                    <span
                                        class="inline-flex items-center gap-2 rounded-full bg-red-50 px-3 py-1.5 text-sm font-semibold text-red-700">
                                        <span class="h-2 w-2 rounded-full bg-red-500"></span>
                                        Revisi
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div
                            class="flex h-11 w-11 items-center justify-center rounded-xl
                            {{ $qualityControl->status === 'passed' ? 'bg-green-50 text-green-600' : ($qualityControl->status === 'revision' ? 'bg-red-50 text-red-600' : 'bg-blue-50 text-blue-600') }}">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="1.8">
                                <path d="M9 12l2 2 4-4" />
                                <circle cx="12" cy="12" r="9" />
                            </svg>
                        </div>
                    </div>
                </div>

            </div>

            {{-- Main Content --}}
            <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">

                {{-- Left Content --}}
                <div class="space-y-6 lg:col-span-2">

                    {{-- Informasi Produksi --}}
                    <div class="overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-sm">

                        <div class="flex items-center gap-3 border-b border-gray-100 px-6 py-5">
                            <div
                                class="flex h-10 w-10 items-center justify-center rounded-xl bg-green-50 text-[#25764C]">
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="1.8">
                                    <path d="M3 7h18M5 7l1 14h12l1-14" />
                                    <path d="M9 7V4h6v3" />
                                </svg>
                            </div>

                            <div>
                                <h2 class="font-bold text-[#202532]">
                                    Informasi Produksi
                                </h2>

                                <p class="mt-0.5 text-xs text-gray-400">
                                    Detail hasil produksi yang diperiksa
                                </p>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 gap-6 p-6 sm:grid-cols-2">

                            <div>
                                <p class="text-xs font-medium text-gray-400">
                                    Nomor Produksi
                                </p>

                                <p class="mt-1.5 font-semibold text-gray-800">
                                    PRD-{{ str_pad($qualityControl->production->id, 4, '0', STR_PAD_LEFT) }}
                                </p>
                            </div>

                            <div>
                                <p class="text-xs font-medium text-gray-400">
                                    Jumlah Produksi
                                </p>

                                <p class="mt-1.5 font-semibold text-gray-800">
                                    {{ $qualityControl->production->quantity }}
                                    <span class="text-sm font-normal text-gray-400">Unit</span>
                                </p>
                            </div>

                            <div class="sm:col-span-2">
                                <p class="text-xs font-medium text-gray-400">
                                    Nama Produk
                                </p>

                                <p class="mt-1.5 font-semibold text-gray-800">
                                    {{ $qualityControl->production->product->name ?? '-' }}
                                </p>
                            </div>

                        </div>
                    </div>

                    {{-- Informasi Siswa --}}
                    <div class="overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-sm">

                        <div class="flex items-center gap-3 border-b border-gray-100 px-6 py-5">
                            <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-blue-50 text-blue-600">
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="1.8">
                                    <circle cx="9" cy="8" r="3" />
                                    <path d="M3 20v-1a6 6 0 0 1 12 0v1M16 5.5a3 3 0 0 1 0 5.8M18 14a5 5 0 0 1 3 5v1" />
                                </svg>
                            </div>

                            <div>
                                <h2 class="font-bold text-[#202532]">
                                    Informasi Siswa
                                </h2>

                                <p class="mt-0.5 text-xs text-gray-400">
                                    Siswa dan tugas yang menjadi objek pemeriksaan
                                </p>
                            </div>
                        </div>

                        <div class="p-6">
                            @if ($qualityControl->productionStudent)

                                <div class="flex flex-col gap-5 sm:flex-row sm:items-start">

                                    <div
                                        class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-green-100 text-lg font-bold text-[#25764C]">
                                        {{ strtoupper(substr($qualityControl->productionStudent->student->name ?? 'S', 0, 1)) }}
                                    </div>

                                    <div class="min-w-0 flex-1">
                                        <p class="font-semibold text-gray-900">
                                            {{ $qualityControl->productionStudent->student->name ?? 'Siswa' }}
                                        </p>

                                        <p class="mt-1 text-sm text-gray-400">
                                            Penugasan Produksi
                                        </p>

                                        <div class="mt-4 rounded-xl bg-gray-50 p-4">
                                            <p class="text-xs font-semibold uppercase tracking-wide text-gray-400">
                                                Tugas Siswa
                                            </p>

                                            <p class="mt-2 text-sm leading-relaxed text-gray-700">
                                                {{ $qualityControl->productionStudent->task }}
                                            </p>
                                        </div>

                                        <div class="mt-4">
                                            <div class="mb-2 flex items-center justify-between">
                                                <span class="text-xs font-medium text-gray-500">
                                                    Progres Pengerjaan
                                                </span>

                                                <span class="text-sm font-bold text-[#25764C]">
                                                    {{ $qualityControl->productionStudent->progress ?? 0 }}%
                                                </span>
                                            </div>

                                            <div class="h-2 overflow-hidden rounded-full bg-gray-100">
                                                <div class="h-full rounded-full bg-[#25764C] transition-all"
                                                    style="width: {{ min(100, max(0, (int) ($qualityControl->productionStudent->progress ?? 0))) }}%">
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                </div>

                            @else
                                <div
                                    class="rounded-xl border border-dashed border-gray-200 bg-gray-50 px-5 py-8 text-center">
                                    <svg class="mx-auto h-9 w-9 text-gray-300" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="1.5">
                                        <circle cx="12" cy="12" r="9" />
                                        <path d="M12 8v4m0 4h.01" />
                                    </svg>

                                    <p class="mt-3 text-sm font-medium text-gray-600">
                                        Belum terhubung dengan penugasan siswa
                                    </p>

                                    <p class="mt-1 text-xs text-gray-400">
                                        Data QC ini berasal dari pemeriksaan produksi lama.
                                    </p>
                                </div>
                            @endif
                        </div>
                    </div>

                    {{-- Catatan Pemeriksaan --}}
                    <div class="overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-sm">

                        <div class="flex items-center gap-3 border-b border-gray-100 px-6 py-5">
                            <div
                                class="flex h-10 w-10 items-center justify-center rounded-xl bg-amber-50 text-amber-600">
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="1.8">
                                    <path d="M12 20h9" />
                                    <path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L8 18l-4 1 1-4Z" />
                                </svg>
                            </div>

                            <div>
                                <h2 class="font-bold text-[#202532]">
                                    Catatan Pemeriksaan
                                </h2>

                                <p class="mt-0.5 text-xs text-gray-400">
                                    Hasil evaluasi dan arahan dari guru pemeriksa
                                </p>
                            </div>
                        </div>

                        <div class="p-6">
                            <div class="rounded-xl border border-gray-100 bg-gray-50 p-5">
                                <p class="whitespace-pre-line text-sm leading-7 text-gray-700">
                                    {{ $qualityControl->notes ?: 'Tidak ada catatan pemeriksaan.' }}</p>
                            </div>
                        </div>
                    </div>

                </div>

                {{-- Right Sidebar --}}
                <div class="space-y-6">

                    {{-- Informasi Pemeriksaan --}}
                    <div class="overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-sm">

                        <div class="border-b border-gray-100 px-5 py-5">
                            <h2 class="font-bold text-[#202532]">
                                Informasi Pemeriksaan
                            </h2>

                            <p class="mt-1 text-xs text-gray-400">
                                Data petugas dan waktu pemeriksaan
                            </p>
                        </div>

                        <div class="space-y-5 p-5">

                            <div>
                                <p class="text-xs font-medium text-gray-400">
                                    Guru Pemeriksa
                                </p>

                                <div class="mt-2 flex items-center gap-3">
                                    <div
                                        class="flex h-10 w-10 items-center justify-center rounded-full bg-green-100 text-sm font-bold text-[#25764C]">
                                        {{ strtoupper(substr($qualityControl->checkedBy->name ?? '-', 0, 1)) }}
                                    </div>

                                    <div class="min-w-0">
                                        <p class="truncate text-sm font-semibold text-gray-800">
                                            {{ $qualityControl->checkedBy->name ?? '-' }}
                                        </p>

                                        <p class="truncate text-xs text-gray-400">
                                            {{ $qualityControl->checkedBy->email ?? '' }}
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <div class="border-t border-gray-100 pt-5">
                                <p class="text-xs font-medium text-gray-400">
                                    Waktu Pemeriksaan
                                </p>

                                <div class="mt-2 flex items-center gap-2 text-sm font-semibold text-gray-800">
                                    <svg class="h-4 w-4 text-gray-400" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="1.8">
                                        <rect x="3" y="4" width="18" height="17" rx="2" />
                                        <path d="M16 2v4M8 2v4M3 10h18" />
                                    </svg>

                                    {{ $qualityControl->checked_at?->format('d M Y') ?? 'Belum diperiksa' }}
                                </div>

                                @if ($qualityControl->checked_at)
                                    <p class="mt-1 pl-6 text-xs text-gray-400">
                                        Pukul {{ $qualityControl->checked_at->format('H:i') }} WIB
                                    </p>
                                @endif
                            </div>

                            <div class="border-t border-gray-100 pt-5">
                                <p class="text-xs font-medium text-gray-400">
                                    Status Akhir
                                </p>

                                <div class="mt-2">
                                    @if ($qualityControl->status === 'pending')
                                        <span
                                            class="inline-flex rounded-lg bg-blue-50 px-3 py-2 text-xs font-semibold text-blue-700">
                                            Menunggu Pemeriksaan
                                        </span>
                                    @elseif ($qualityControl->status === 'passed')
                                        <span
                                            class="inline-flex rounded-lg bg-green-50 px-3 py-2 text-xs font-semibold text-green-700">
                                            Lulus Standar
                                        </span>
                                    @else
                                        <span
                                            class="inline-flex rounded-lg bg-red-50 px-3 py-2 text-xs font-semibold text-red-700">
                                            Memerlukan Revisi
                                        </span>
                                    @endif
                                </div>
                            </div>

                        </div>
                    </div>

                    {{-- Panduan --}}
                    <div class="rounded-2xl border border-green-100 bg-green-50 p-5">
                        <div class="flex items-center gap-2 text-[#25764C]">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="1.8">
                                <path d="M12 3 4 6v6c0 5 3.5 8 8 9 4.5-1 8-4 8-9V6Z" />
                                <path d="m9 12 2 2 4-4" />
                            </svg>

                            <h3 class="text-sm font-bold">
                                Validasi Kualitas
                            </h3>
                        </div>

                        <p class="mt-3 text-xs leading-6 text-gray-600">
                            Pemeriksaan Quality Control membantu memastikan hasil produksi memenuhi standar kualitas
                            Teaching Factory sebelum didistribusikan.
                        </p>
                    </div>

                </div>
            </div>

            {{-- Footer Actions --}}
            <div
                class="mt-6 flex flex-col-reverse justify-between gap-3 rounded-2xl border border-gray-100 bg-white p-5 shadow-sm sm:flex-row sm:items-center">

                <p class="text-xs text-gray-400">
                    Pastikan informasi pemeriksaan sudah sesuai sebelum melakukan perubahan.
                </p>

                <div class="flex flex-wrap items-center gap-2">

                    <form action="{{ route('guru.quality-controls.destroy', $qualityControl) }}" method="POST"
                        onsubmit="return confirm('Apakah kamu yakin ingin menghapus data Quality Control ini?')">
                        @csrf
                        @method('DELETE')

                        <button type="submit"
                            class="inline-flex items-center gap-2 rounded-xl border border-red-200 bg-white px-4 py-2.5 text-sm font-semibold text-red-600 transition hover:bg-red-50">

                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="1.8">
                                <path d="M3 6h18M8 6V4h8v2m3 0-1 14H6L5 6" />
                                <path d="M10 11v5m4-5v5" />
                            </svg>

                            Hapus
                        </button>
                    </form>

                    <a href="{{ route('guru.quality-controls.edit', $qualityControl) }}"
                        class="inline-flex items-center gap-2 rounded-xl bg-[#25764C] px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-[#1e633f]">

                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <path d="M12 20h9" />
                            <path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L8 18l-4 1 1-4Z" />
                        </svg>

                        Edit Pemeriksaan
                    </a>

                </div>
            </div>

        </div>
    </div>
</x-app-layout>
