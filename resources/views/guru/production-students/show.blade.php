
<x-app-layout>
    @php
        $student = $productionStudent->student;
        $production = $productionStudent->production;

        $studentName = $student->name ?? 'Siswa';
        $studentEmail = $student->email ?? '-';
        $productName = $production->product->name ?? 'Produk';

        $assignmentCode = 'ASG-' . str_pad($productionStudent->id, 6, '0', STR_PAD_LEFT);
        $productionCode = 'PRD-' . str_pad($production->id, 3, '0', STR_PAD_LEFT);

        $statusLabels = [
            'assigned' => 'Ditugaskan',
            'in_progress' => 'Sedang Dikerjakan',
            'completed' => 'Selesai',
        ];

        $statusStyles = [
            'assigned' => 'bg-blue-100 text-blue-700',
            'in_progress' => 'bg-amber-100 text-amber-700',
            'completed' => 'bg-green-100 text-green-700',
        ];

        $statusIcons = [
            'assigned' => 'text-blue-600',
            'in_progress' => 'text-amber-600',
            'completed' => 'text-green-600',
        ];

        $currentStatus = $productionStudent->status;
        $statusLabel = $statusLabels[$currentStatus] ?? ucfirst(str_replace('_', ' ', $currentStatus));
        $statusStyle = $statusStyles[$currentStatus] ?? 'bg-gray-100 text-gray-600';
        $statusIcon = $statusIcons[$currentStatus] ?? 'text-gray-500';

        $studentInitials = collect(explode(' ', trim($studentName)))
            ->filter()
            ->take(2)
            ->map(fn($word) => strtoupper(substr($word, 0, 1)))
            ->implode('');
    @endphp

    <div class="min-h-screen py-6">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

            {{-- BREADCRUMB --}}
            <div class="mb-4 flex flex-wrap items-center gap-2 text-xs font-medium text-gray-400">
                <a href="{{ route('guru.production-students.index') }}"
                    class="transition hover:text-[#25764C]">
                    Dashboard
                </a>

                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                    fill="none" stroke="currentColor" stroke-width="2"
                    stroke-linecap="round" stroke-linejoin="round" class="size-3">
                    <path d="m9 18 6-6-6-6"/>
                </svg>

                <a href="{{ route('guru.production-students.index') }}"
                    class="transition hover:text-[#25764C]">
                    Penugasan Siswa
                </a>

                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                    fill="none" stroke="currentColor" stroke-width="2"
                    stroke-linecap="round" stroke-linejoin="round" class="size-3">
                    <path d="m9 18 6-6-6-6"/>
                </svg>

                <span class="font-semibold text-[#25764C]">
                    {{ $assignmentCode }}
                </span>
            </div>

            {{-- HEADER --}}
            <div class="mb-6 flex flex-col justify-between gap-5 xl:flex-row xl:items-center">

                <div class="max-w-2xl">
                    <div class="flex flex-wrap items-center gap-3">
                        <h1 class="text-2xl font-extrabold tracking-tight text-[#202532] sm:text-3xl">
                            Detail Penugasan Siswa
                        </h1>

                        <span class="inline-flex items-center gap-1.5 rounded-full px-3 py-1 text-xs font-semibold {{ $statusStyle }}">
                            <span class="size-1.5 rounded-full bg-current"></span>
                            {{ $statusLabel }}
                        </span>
                    </div>

                    <p class="mt-2 text-sm leading-relaxed text-gray-500">
                        Pantau informasi penugasan, identitas siswa, kegiatan produksi,
                        dan tenggat waktu penyelesaian tugas.
                    </p>
                </div>

                {{-- HEADER ACTIONS --}}
                <div class="flex flex-wrap items-center gap-2">
                    <a href="{{ route('guru.production-students.index') }}"
                        class="inline-flex items-center gap-2 rounded-xl border border-gray-200 bg-white px-4 py-2.5 text-sm font-semibold text-gray-700 shadow-sm transition hover:bg-gray-50">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="1.8"
                            stroke-linecap="round" stroke-linejoin="round" class="size-4">
                            <path d="m12 19-7-7 7-7"/>
                            <path d="M19 12H5"/>
                        </svg>
                        Kembali
                    </a>

                    <a href="{{ route('guru.production-students.edit', $productionStudent) }}"
                        class="inline-flex items-center gap-2 rounded-xl bg-[#25764C] px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-[#1e633f]">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="1.8"
                            stroke-linecap="round" stroke-linejoin="round" class="size-4">
                            <path d="M12 20h9"/>
                            <path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L8 18l-4 1 1-4Z"/>
                        </svg>
                        Edit Penugasan
                    </a>
                </div>
            </div>

            {{-- IDENTITAS PENUGASAN --}}
            <div class="mb-6 grid grid-cols-1 gap-3 rounded-2xl border border-gray-100 bg-white p-4 shadow-sm sm:grid-cols-2 xl:grid-cols-4">

                {{-- KODE PENUGASAN --}}
                <div class="flex items-center gap-3 border-b border-gray-100 pb-3 sm:border-b-0 sm:pb-0">
                    <div class="flex size-11 shrink-0 items-center justify-center rounded-xl bg-[#e9f5ee] text-[#25764C]">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="1.8"
                            stroke-linecap="round" stroke-linejoin="round" class="size-5">
                            <path d="M7 3H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-2"/>
                            <path d="M16 3h5v5"/>
                            <path d="m10 14 11-11"/>
                            <path d="M7 8h3M7 12h2"/>
                        </svg>
                    </div>

                    <div class="min-w-0">
                        <p class="text-[10px] font-semibold uppercase tracking-wider text-gray-400">
                            ID Penugasan
                        </p>
                        <p class="mt-1 truncate text-sm font-bold text-[#202532]">
                            {{ $assignmentCode }}
                        </p>
                    </div>
                </div>

                {{-- PRODUKSI --}}
                <div class="flex items-center gap-3 border-b border-gray-100 pb-3 sm:border-b-0 sm:pb-0">
                    <div class="flex size-11 shrink-0 items-center justify-center rounded-xl bg-blue-50 text-blue-600">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="1.8"
                            stroke-linecap="round" stroke-linejoin="round" class="size-5">
                            <path d="M12 3 3 8l9 5 9-5-9-5Z"/>
                            <path d="m3 12 9 5 9-5M3 16l9 5 9-5"/>
                        </svg>
                    </div>

                    <div class="min-w-0">
                        <p class="text-[10px] font-semibold uppercase tracking-wider text-gray-400">
                            Kontrak Produksi
                        </p>
                        <p class="mt-1 truncate text-sm font-bold text-[#202532]">
                            {{ $productionCode }}
                        </p>
                        <p class="text-[10px] text-gray-400">
                            {{ $productName }}
                        </p>
                    </div>
                </div>

                {{-- SISWA --}}
                <div class="flex items-center gap-3 border-b border-gray-100 pb-3 sm:border-b-0 sm:pb-0">
                    <div class="flex size-11 shrink-0 items-center justify-center rounded-xl bg-purple-50 text-purple-600">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="1.8"
                            stroke-linecap="round" stroke-linejoin="round" class="size-5">
                            <path d="M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                            <circle cx="10" cy="7" r="4"/>
                            <path d="M20 8v6M23 11h-6"/>
                        </svg>
                    </div>

                    <div class="min-w-0">
                        <p class="text-[10px] font-semibold uppercase tracking-wider text-gray-400">
                            Siswa Ditugaskan
                        </p>
                        <p class="mt-1 truncate text-sm font-bold text-[#202532]">
                            {{ $studentName }}
                        </p>
                    </div>
                </div>

                {{-- DEADLINE --}}
                <div class="flex items-center gap-3">
                    <div class="flex size-11 shrink-0 items-center justify-center rounded-xl bg-amber-50 text-amber-600">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="1.8"
                            stroke-linecap="round" stroke-linejoin="round" class="size-5">
                            <rect x="3" y="5" width="18" height="16" rx="2"/>
                            <path d="M16 3v4M8 3v4M3 11h18"/>
                            <path d="M8 15h.01M12 15h.01M16 15h.01"/>
                        </svg>
                    </div>

                    <div class="min-w-0">
                        <p class="text-[10px] font-semibold uppercase tracking-wider text-gray-400">
                            Target Deadline
                        </p>
                        <p class="mt-1 truncate text-sm font-bold text-[#202532]">
                            {{ $productionStudent->deadline
    ? $productionStudent->deadline->format('d M Y')
    : 'Belum ditentukan' }}
                        </p>
                    </div>
                </div>
            </div>

            {{-- MAIN CONTENT --}}
            <div class="grid grid-cols-1 items-start gap-5 xl:grid-cols-3">

                {{-- KOLOM KIRI --}}
                <div class="space-y-5 xl:col-span-2">

                    {{-- INFORMASI TUGAS --}}
                    <div class="overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-sm">
                        <div class="flex items-center justify-between border-b border-gray-100 px-5 py-4">
                            <div class="flex items-center gap-3">
                                <div class="flex size-9 items-center justify-center rounded-lg bg-[#e9f5ee] text-[#25764C]">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                        fill="none" stroke="currentColor" stroke-width="1.8"
                                        stroke-linecap="round" stroke-linejoin="round" class="size-5">
                                        <path d="M8 6h13M8 12h13M8 18h13"/>
                                        <path d="M3 6h.01M3 12h.01M3 18h.01"/>
                                    </svg>
                                </div>

                                <div>
                                    <h2 class="text-sm font-bold text-[#202532]">
                                        Informasi Tugas
                                    </h2>
                                    <p class="mt-0.5 text-xs text-gray-400">
                                        Rincian pekerjaan yang harus diselesaikan siswa.
                                    </p>
                                </div>
                            </div>

                            <span class="rounded-full bg-gray-100 px-3 py-1 text-[10px] font-semibold text-gray-500">
                                Detail Tugas
                            </span>
                        </div>

                        <div class="p-5">
                            <div class="mb-5">
                                <p class="text-xs font-bold uppercase tracking-wider text-gray-400">
                                    Deskripsi Penugasan
                                </p>

                                <div class="mt-3 rounded-xl border border-gray-100 bg-[#f7f9fc] p-5">
                                    <p class="whitespace-pre-line text-sm leading-7 text-gray-700">{{ $productionStudent->task }}</p>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">

                                {{-- STATUS --}}
                                <div class="rounded-xl border border-gray-100 p-4">
                                    <div class="flex items-center gap-2 text-gray-400">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                            fill="none" stroke="currentColor" stroke-width="1.8"
                                            stroke-linecap="round" stroke-linejoin="round" class="size-4">
                                            <circle cx="12" cy="12" r="10"/>
                                            <path d="M12 6v6l4 2"/>
                                        </svg>
                                        <span class="text-[10px] font-bold uppercase tracking-wider">
                                            Status Pengerjaan
                                        </span>
                                    </div>

                                    <div class="mt-3">
                                        <span class="inline-flex items-center gap-2 rounded-full px-3 py-1.5 text-xs font-semibold {{ $statusStyle }}">
                                            <span class="size-1.5 rounded-full bg-current"></span>
                                            {{ $statusLabel }}
                                        </span>
                                    </div>
                                </div>

                                {{-- DEADLINE --}}
                                <div class="rounded-xl border border-gray-100 p-4">
                                    <div class="flex items-center gap-2 text-gray-400">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                            fill="none" stroke="currentColor" stroke-width="1.8"
                                            stroke-linecap="round" stroke-linejoin="round" class="size-4">
                                            <rect x="3" y="5" width="18" height="16" rx="2"/>
                                            <path d="M16 3v4M8 3v4M3 11h18"/>
                                        </svg>
                                        <span class="text-[10px] font-bold uppercase tracking-wider">
                                            Batas Waktu
                                        </span>
                                    </div>

                                    <p class="mt-3 text-sm font-bold text-[#202532]">
                                        {{ $productionStudent->deadline
    ? $productionStudent->deadline->format('d F Y')
    : 'Belum ditentukan' }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- INFORMASI PRODUKSI --}}
                    <div class="overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-sm">
                        <div class="flex items-center gap-3 border-b border-gray-100 px-5 py-4">
                            <div class="flex size-9 items-center justify-center rounded-lg bg-blue-50 text-blue-600">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="1.8"
                                    stroke-linecap="round" stroke-linejoin="round" class="size-5">
                                    <path d="m12 3 9 5-9 5-9-5 9-5Z"/>
                                    <path d="m3 12 9 5 9-5M3 16l9 5 9-5"/>
                                </svg>
                            </div>

                            <div>
                                <h2 class="text-sm font-bold text-[#202532]">
                                    Informasi Produksi
                                </h2>
                                <p class="mt-0.5 text-xs text-gray-400">
                                    Produksi yang menjadi bagian dari penugasan siswa.
                                </p>
                            </div>
                        </div>

                        <div class="p-5">
                            <div class="rounded-xl bg-[#f0f5ff] p-4">
                                <p class="text-[10px] font-bold uppercase tracking-wider text-gray-400">
                                    Produk yang Dikerjakan
                                </p>

                                <h3 class="mt-2 text-lg font-bold text-[#202532]">
                                    {{ $productName }}
                                </h3>

                                <p class="mt-1 text-xs text-gray-500">
                                    Nomor produksi: {{ $productionCode }}
                                </p>
                            </div>

                            <div class="mt-4 flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
                                <div>
                                    <p class="text-xs font-semibold text-gray-500">
                                        ID Produksi
                                    </p>
                                    <p class="mt-1 text-sm font-bold text-[#202532]">
                                        #{{ $production->id }}
                                    </p>
                                </div>

                                <span class="inline-flex w-fit items-center gap-2 rounded-lg bg-[#e9f5ee] px-3 py-2 text-xs font-semibold text-[#25764C]">
                                    <span class="size-2 rounded-full bg-[#25764C]"></span>
                                    Terhubung dengan produksi
                                </span>
                            </div>
                        </div>
                    </div>

                    {{-- ACTION --}}
                    <div class="rounded-2xl border border-red-100 bg-white p-5 shadow-sm">
                        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
                            <div>
                                <h3 class="text-sm font-bold text-gray-800">
                                    Hapus Penugasan
                                </h3>
                                <p class="mt-1 text-xs leading-relaxed text-gray-500">
                                    Hapus data penugasan ini jika sudah tidak diperlukan.
                                    Tindakan ini perlu dikonfirmasi.
                                </p>
                            </div>

                            <form
                                action="{{ route('guru.production-students.destroy', $productionStudent) }}"
                                method="POST"
                                onsubmit="return confirm('Apakah Anda yakin ingin menghapus penugasan ini?')"
                            >
                                @csrf
                                @method('DELETE')

                                <button
                                    type="submit"
                                    class="inline-flex w-full items-center justify-center gap-2 rounded-xl border border-red-200 bg-red-50 px-4 py-2.5 text-xs font-bold text-red-600 transition hover:bg-red-100 sm:w-auto"
                                >
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                        fill="none" stroke="currentColor" stroke-width="1.8"
                                        stroke-linecap="round" stroke-linejoin="round" class="size-4">
                                        <path d="M3 6h18"/>
                                        <path d="M8 6V4h8v2"/>
                                        <path d="m19 6-1 14H6L5 6"/>
                                        <path d="M10 11v5M14 11v5"/>
                                    </svg>
                                    Hapus Penugasan
                                </button>
                            </form>
                        </div>
                    </div>
                </div>

                {{-- KOLOM KANAN --}}
                <div class="space-y-5">

                    {{-- PROFIL SISWA --}}
                    <div class="overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-sm">
                        <div class="border-b border-gray-100 px-5 py-4">
                            <h2 class="text-sm font-bold text-[#202532]">
                                Profil Siswa
                            </h2>
                            <p class="mt-0.5 text-xs text-gray-400">
                                Informasi siswa yang menerima penugasan.
                            </p>
                        </div>

                        <div class="p-5">
                            <div class="flex items-center gap-3">
                                <div class="flex size-14 shrink-0 items-center justify-center rounded-full bg-[#e1f3e8] text-lg font-extrabold text-[#25764C]">
                                    {{ $studentInitials ?: 'S' }}
                                </div>

                                <div class="min-w-0">
                                    <h3 class="truncate text-base font-bold text-[#202532]">
                                        {{ $studentName }}
                                    </h3>
                                    <p class="mt-1 text-xs text-gray-400">
                                        Siswa Teaching Factory
                                    </p>
                                </div>
                            </div>

                            <div class="mt-5 space-y-3 rounded-xl bg-[#f5f7fc] p-4">
                                <div>
                                    <p class="text-[10px] font-semibold uppercase tracking-wider text-gray-400">
                                        Nama Siswa
                                    </p>
                                    <p class="mt-1 break-words text-xs font-semibold text-gray-700">
                                        {{ $studentName }}
                                    </p>
                                </div>

                                <div class="border-t border-gray-200"></div>

                                <div>
                                    <p class="text-[10px] font-semibold uppercase tracking-wider text-gray-400">
                                        Email
                                    </p>
                                    <p class="mt-1 break-all text-xs font-semibold text-gray-700">
                                        {{ $studentEmail }}
                                    </p>
                                </div>
                            </div>

                            <div class="mt-4 flex items-start gap-2 rounded-xl bg-[#e9f5ee] p-3">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="1.8"
                                    stroke-linecap="round" stroke-linejoin="round"
                                    class="mt-0.5 size-4 shrink-0 text-[#25764C]">
                                    <circle cx="12" cy="12" r="10"/>
                                    <path d="M12 16v-4M12 8h.01"/>
                                </svg>

                                <p class="text-[11px] leading-relaxed text-[#25764C]">
                                    Siswa ini terdaftar sebagai anggota pada kegiatan produksi di atas.
                                </p>
                            </div>
                        </div>
                    </div>

                    {{-- STATUS PENUGASAN --}}
                    <div class="overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-sm">
                        <div class="border-b border-gray-100 px-5 py-4">
                            <h2 class="text-sm font-bold text-[#202532]">
                                Status Penugasan
                            </h2>
                            <p class="mt-0.5 text-xs text-gray-400">
                                Kondisi pengerjaan tugas saat ini.
                            </p>
                        </div>

                        <div class="p-5">
                            <div class="flex items-center gap-3 rounded-xl p-4 {{ $statusStyle }}">
                                <div class="flex size-10 shrink-0 items-center justify-center rounded-full bg-white/70 {{ $statusIcon }}">
                                    @if ($currentStatus === 'completed')
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                            fill="none" stroke="currentColor" stroke-width="2"
                                            stroke-linecap="round" stroke-linejoin="round" class="size-5">
                                            <path d="m5 12 4 4L19 6"/>
                                        </svg>
                                    @elseif ($currentStatus === 'in_progress')
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                            fill="none" stroke="currentColor" stroke-width="1.8"
                                            stroke-linecap="round" stroke-linejoin="round" class="size-5">
                                            <circle cx="12" cy="12" r="10"/>
                                            <path d="M12 6v6l4 2"/>
                                        </svg>
                                    @else
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                            fill="none" stroke="currentColor" stroke-width="1.8"
                                            stroke-linecap="round" stroke-linejoin="round" class="size-5">
                                            <path d="M9 11l3 3L22 4"/>
                                            <path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/>
                                        </svg>
                                    @endif
                                </div>

                                <div>
                                    <p class="text-[10px] font-semibold uppercase tracking-wider opacity-75">
                                        Status Saat Ini
                                    </p>
                                    <p class="mt-1 text-sm font-extrabold">
                                        {{ $statusLabel }}
                                    </p>
                                </div>
                            </div>

                            <a href="{{ route('guru.production-students.edit', $productionStudent) }}"
                                class="mt-4 inline-flex w-full items-center justify-center gap-2 rounded-xl bg-[#e9f5ee] px-4 py-3 text-xs font-bold text-[#25764C] transition hover:bg-[#d9efdf]">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="1.8"
                                    stroke-linecap="round" stroke-linejoin="round" class="size-4">
                                    <path d="M12 20h9"/>
                                    <path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L8 18l-4 1 1-4Z"/>
                                </svg>
                                Perbarui Penugasan
                            </a>
                        </div>
                    </div>

                    {{-- DEADLINE CARD --}}
                    <div class="overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-sm">
                        <div class="border-b border-gray-100 px-5 py-4">
                            <h2 class="text-sm font-bold text-[#202532]">
                                Informasi Deadline
                            </h2>
                        </div>

                        <div class="p-5">
                            <div class="flex items-center gap-3">
                                <div class="flex size-11 shrink-0 items-center justify-center rounded-xl bg-amber-50 text-amber-600">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                        fill="none" stroke="currentColor" stroke-width="1.8"
                                        stroke-linecap="round" stroke-linejoin="round" class="size-5">
                                        <rect x="3" y="5" width="18" height="16" rx="2"/>
                                        <path d="M16 3v4M8 3v4M3 11h18"/>
                                    </svg>
                                </div>

                                <div>
                                    <p class="text-[10px] font-semibold uppercase tracking-wider text-gray-400">
                                        Batas Penyelesaian
                                    </p>

                                    <p class="mt-1 text-sm font-bold text-[#202532]">
                                        {{ $productionStudent->deadline
    ? $productionStudent->deadline->format('d M Y')
    : 'Belum ditentukan' }}
                                    </p>
                                </div>
                            </div>

                            <p class="mt-4 text-xs leading-relaxed text-gray-500">
                                Pastikan tugas diselesaikan sesuai tenggat waktu yang telah ditentukan.
                            </p>
                        </div>
                    </div>

                </div>
            </div>

            {{-- BOTTOM NAVIGATION --}}
            <div class="mt-6 flex flex-col justify-between gap-3 rounded-2xl border border-gray-100 bg-white p-4 shadow-sm sm:flex-row sm:items-center">
                <p class="text-xs text-gray-500">
                    Detail penugasan
                    <span class="font-bold text-[#25764C]">{{ $assignmentCode }}</span>
                </p>

                <div class="flex flex-wrap gap-2">
                    <a href="{{ route('guru.production-students.index') }}"
                        class="inline-flex items-center justify-center gap-2 rounded-lg border border-gray-200 px-4 py-2.5 text-xs font-semibold text-gray-600 transition hover:bg-gray-50">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="1.8"
                            stroke-linecap="round" stroke-linejoin="round" class="size-4">
                            <path d="m12 19-7-7 7-7"/>
                            <path d="M19 12H5"/>
                        </svg>
                        Kembali ke Daftar
                    </a>

                    <a href="{{ route('guru.production-students.edit', $productionStudent) }}"
                        class="inline-flex items-center justify-center gap-2 rounded-lg bg-[#25764C] px-4 py-2.5 text-xs font-bold text-white transition hover:bg-[#1e633f]">
                        Edit Penugasan
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round" class="size-4">
                            <path d="M5 12h14M12 5l7 7-7 7"/>
                        </svg>
                    </a>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
