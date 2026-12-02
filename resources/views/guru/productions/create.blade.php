<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="text-xs font-medium text-gray-400">
                Dashboard / Produksi / Buat Produksi
            </p>
            <h2 class="mt-1 text-2xl font-bold tracking-tight text-[#202532]">
                Buat Proses Produksi Baru
            </h2>
            <p class="mt-1 text-sm text-gray-500">
                Buat dan jadwalkan proses produksi Teaching Factory berdasarkan pesanan pelanggan.
            </p>
        </div>
    </x-slot>

    <div class="min-h-screen bg-[#f6f8fc] py-6">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

            {{-- HEADER INFORMASI --}}
            <div
                class="mb-6 flex flex-col justify-between gap-4 rounded-2xl border border-gray-100 bg-white p-5 shadow-sm sm:flex-row sm:items-center">
                <div class="flex items-center gap-3">
                    <span
                        class="flex size-10 shrink-0 items-center justify-center rounded-xl bg-[#e9f5ee] text-[#25764C]">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" class="size-5">
                            <path d="M12 3l1.9 5.8L20 11l-6.1 2.2L12 19l-1.9-5.8L4 11l6.1-2.2L12 3z" />
                            <path d="M19 14l1 2.5 2.5 1-2.5 1L19 21l-1-2.5-2.5-1 2.5-1L19 14z" />
                        </svg>
                    </span>

                    <div>
                        <p class="text-sm font-bold text-[#202532]">
                            Formulir Perencanaan Produksi
                        </p>
                        <p class="text-xs text-gray-500">
                            Lengkapi informasi produksi sebelum disimpan.
                        </p>
                    </div>
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    <span
                        class="inline-flex items-center gap-1.5 rounded-full bg-[#e9f5ee] px-3 py-1.5 text-xs font-semibold text-[#25764C]">
                        <span class="size-1.5 rounded-full bg-[#25764C]"></span>
                        Formulir Baru
                    </span>

                    <span
                        class="inline-flex items-center gap-1.5 rounded-full bg-blue-50 px-3 py-1.5 text-xs font-semibold text-blue-600">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" class="size-3.5">
                            <path d="M3 21h18" />
                            <path d="M5 21V7l8-4v18" />
                            <path d="M19 21V11l-6-4" />
                            <path d="M9 9v.01M9 12v.01M9 15v.01M9 18v.01" />
                        </svg>
                        Produksi TEFA
                    </span>
                </div>
            </div>

            {{-- ERROR VALIDASI --}}
            @if ($errors->any())
                <div class="mb-5 rounded-xl border border-red-200 bg-red-50 p-4">
                    <div class="flex items-start gap-3">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                            class="mt-0.5 size-5 shrink-0 text-red-600">
                            <circle cx="12" cy="12" r="10" />
                            <path d="M12 8v4M12 16h.01" />
                        </svg>

                        <div>
                            <p class="text-sm font-bold text-red-700">
                                Terdapat data yang perlu diperbaiki.
                            </p>

                            <ul class="mt-2 list-inside list-disc text-sm text-red-600">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
            @endif

            <form action="{{ route('guru.productions.store') }}" method="POST">
                @csrf

                <div class="grid grid-cols-1 items-start gap-5 xl:grid-cols-12">

                    {{-- KOLOM KIRI --}}
                    <div class="flex flex-col gap-5 xl:col-span-7">

                        {{-- SECTION A: SUMBER PESANAN --}}
                        <section class="overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-sm">

                            <div class="border-b border-gray-100 px-6 py-5">
                                <div class="flex items-center justify-between gap-3">
                                    <div class="flex items-center gap-3">
                                        <span
                                            class="flex size-10 shrink-0 items-center justify-center rounded-xl bg-[#e9f5ee] text-[#25764C]">
                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                                stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                                                stroke-linejoin="round" class="size-5">
                                                <circle cx="9" cy="21" r="1" />
                                                <circle cx="20" cy="21" r="1" />
                                                <path d="M1 1h4l2.7 13.4a2 2 0 0 0 2 1.6h9.7a2 2 0 0 0 2-1.6L23 6H6" />
                                            </svg>
                                        </span>

                                        <div>
                                            <h3 class="text-base font-bold text-[#202532]">
                                                Section A: Sumber Pesanan
                                            </h3>
                                            <p class="mt-0.5 text-xs text-gray-500">
                                                Pilih pesanan pelanggan yang akan diproduksi.
                                            </p>
                                        </div>
                                    </div>

                                    <span
                                        class="hidden rounded-full bg-green-50 px-3 py-1 text-[11px] font-semibold text-[#25764C] sm:inline-flex">
                                        Verifikasi Pesanan
                                    </span>
                                </div>
                            </div>

                            <div class="space-y-5 p-6">
                                <div>
                                    <label for="order_item_id" class="mb-2 block text-sm font-semibold text-gray-700">
                                        Pilih Item Pesanan <span class="text-red-500">*</span>
                                    </label>

                                    <select id="order_item_id" name="order_item_id" required
                                        class="w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-3 text-sm text-gray-700 outline-none transition focus:border-[#25764C] focus:bg-white focus:ring-4 focus:ring-green-50">
                                        <option value="">Pilih item pesanan pelanggan</option>

                                        @forelse ($orderItems as $item)
                                            <option value="{{ $item->id }}" data-order="{{ $item->order->order_number }}"
                                                data-product="{{ $item->product->name ?? 'Produk' }}"
                                                data-quantity="{{ $item->quantity }}"
                                                data-customer="{{ $item->order->user->name ?? 'Pelanggan' }}"
                                                @selected(old('order_item_id') == $item->id)>
                                                {{ $item->order->order_number }}
                                                — {{ $item->product->name ?? 'Produk' }}
                                                (Jumlah: {{ $item->quantity }})
                                            </option>
                                        @empty
                                            <option value="" disabled>
                                                Belum ada item pesanan yang tersedia
                                            </option>
                                        @endforelse
                                    </select>

                                    @error('order_item_id')
                                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                    @enderror

                                    <p class="mt-2 text-xs text-gray-400">
                                        Produk dan jumlah produksi mengikuti pesanan pelanggan yang telah disetujui.
                                    </p>
                                </div>

                                {{-- RINGKASAN PESANAN --}}
                                <div class="rounded-xl border border-[#dceee3] bg-[#f5faf6] p-4">
                                    <div class="mb-3 flex items-center justify-between gap-2">
                                        <p class="text-xs font-bold uppercase tracking-wide text-[#25764C]">
                                            Ringkasan Pesanan
                                        </p>

                                        <span
                                            class="inline-flex items-center gap-1.5 rounded-full bg-[#dcf5e5] px-2.5 py-1 text-[10px] font-semibold text-[#25764C]">
                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                                stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                stroke-linejoin="round" class="size-3">
                                                <path d="m5 12 4 4L19 6" />
                                            </svg>
                                            Pesanan Disetujui
                                        </span>
                                    </div>

                                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                                        <div>
                                            <p class="text-[11px] text-gray-400">Nomor Pesanan</p>
                                            <p id="summary-order"
                                                class="mt-1 break-words text-sm font-bold text-gray-800">
                                                Belum dipilih
                                            </p>
                                        </div>

                                        <div>
                                            <p class="text-[11px] text-gray-400">Nama Pelanggan</p>
                                            <p id="summary-customer" class="mt-1 text-sm font-semibold text-gray-800">
                                                -
                                            </p>
                                        </div>

                                        <div>
                                            <p class="text-[11px] text-gray-400">Produk</p>
                                            <p id="summary-product" class="mt-1 text-sm font-semibold text-gray-800">
                                                -
                                            </p>
                                        </div>

                                        <div>
                                            <p class="text-[11px] text-gray-400">Jumlah Pesanan</p>
                                            <p class="mt-1 text-lg font-extrabold text-[#25764C]">
                                                <span id="summary-quantity">0</span>
                                                <span class="text-xs font-medium text-gray-500">unit</span>
                                            </p>
                                        </div>
                                    </div>
                                </div>

                                @if ($orderItems->isEmpty())
                                    <div class="flex items-start gap-3 rounded-xl border border-amber-200 bg-amber-50 p-4">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                            stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                                            stroke-linejoin="round" class="size-5 shrink-0 text-amber-600">
                                            <path
                                                d="M10.3 3.9 2.5 17.4A2 2 0 0 0 4.2 20h15.6a2 2 0 0 0 1.7-2.6L13.7 3.9a2 2 0 0 0-3.4 0z" />
                                            <path d="M12 9v4M12 17h.01" />
                                        </svg>

                                        <p class="text-sm leading-relaxed text-amber-700">
                                            Belum ada pesanan yang dapat diproduksi. Pastikan pesanan sudah disetujui dan
                                            belum memiliki produksi.
                                        </p>
                                    </div>
                                @endif
                            </div>
                        </section>

                        {{-- SECTION B: PARAMETER PRODUKSI --}}
                        <section class="overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-sm">

                            <div class="border-b border-gray-100 px-6 py-5">
                                <div class="flex items-center gap-3">
                                    <span
                                        class="flex size-10 shrink-0 items-center justify-center rounded-xl bg-blue-50 text-blue-600">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                            stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                                            stroke-linejoin="round" class="size-5">
                                            <circle cx="12" cy="12" r="3" />
                                            <path
                                                d="m19.4 15 .1.1 1.4 1.1-1.4 2.4-1.7-.7a8 8 0 0 1-1.7 1l-.3 1.8h-2.8l-.3-1.8a8 8 0 0 1-1.7-1l-1.7.7-1.4-2.4 1.4-1.1a8 8 0 0 1 0-2l-1.4-1.1 1.4-2.4 1.7.7a8 8 0 0 1 1.7-1l.3-1.8h2.8l.3 1.8a8 8 0 0 1 1.7 1l1.7-.7 1.4 2.4-1.4 1.1a8 8 0 0 1-.1 2z" />
                                        </svg>
                                    </span>

                                    <div>
                                        <h3 class="text-base font-bold text-[#202532]">
                                            Section B: Parameter Produksi
                                        </h3>
                                        <p class="mt-0.5 text-xs text-gray-500">
                                            Tentukan status dan perkembangan pekerjaan produksi.
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <div class="space-y-5 p-6">
                                <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">

                                    {{-- STATUS --}}
                                    <div>
                                        <label for="status" class="mb-2 block text-sm font-semibold text-gray-700">
                                            Status Produksi <span class="text-red-500">*</span>
                                        </label>

                                        <select id="status" name="status" required
                                            class="w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-3 text-sm outline-none transition focus:border-[#25764C] focus:bg-white focus:ring-4 focus:ring-green-50">
                                            <option value="planned" @selected(old('status', 'planned') === 'planned')>
                                                Direncanakan
                                            </option>
                                            <option value="in_progress" @selected(old('status') === 'in_progress')>
                                                Sedang Produksi
                                            </option>
                                            <option value="qc" @selected(old('status') === 'qc')>
                                                Quality Control
                                            </option>
                                            <option value="revision" @selected(old('status') === 'revision')>
                                                Revisi
                                            </option>
                                            <option value="completed" @selected(old('status') === 'completed')>
                                                Selesai
                                            </option>
                                        </select>

                                        @error('status')
                                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    {{-- PROGRESS --}}
                                    <div>
                                        <label for="progress" class="mb-2 block text-sm font-semibold text-gray-700">
                                            Progress Produksi (%) <span class="text-red-500">*</span>
                                        </label>

                                        <div class="relative">
                                            <input type="number" id="progress" name="progress"
                                                value="{{ old('progress', 0) }}" min="0" max="100" required
                                                class="w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-3 pr-12 text-sm outline-none transition focus:border-[#25764C] focus:bg-white focus:ring-4 focus:ring-green-50">

                                            <span
                                                class="absolute right-4 top-1/2 -translate-y-1/2 text-sm font-semibold text-gray-400">
                                                %
                                            </span>
                                        </div>

                                        @error('progress')
                                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                        @enderror
                                    </div>
                                </div>

                                {{-- PROGRESS BAR --}}
                                <div class="rounded-xl bg-gray-50 p-4">
                                    <div class="mb-3 flex items-center justify-between">
                                        <p class="text-xs font-semibold text-gray-600">
                                            Visualisasi Progress
                                        </p>

                                        <p id="progress-label" class="text-sm font-bold text-[#25764C]">
                                            {{ old('progress', 0) }}%
                                        </p>
                                    </div>

                                    <div class="h-2.5 overflow-hidden rounded-full bg-gray-200">
                                        <div id="progress-bar"
                                            class="h-full rounded-full bg-[#25764C] transition-all duration-300"
                                            style="width: {{ min(100, max(0, (int) old('progress', 0))) }}%"></div>
                                    </div>

                                    <p class="mt-2 text-[11px] text-gray-400">
                                        Masukkan perkembangan produksi dari 0 sampai 100 persen.
                                    </p>
                                </div>
                            </div>
                        </section>

                        {{-- SECTION C: JADWAL --}}
                        <section class="overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-sm">

                            <div class="border-b border-gray-100 px-6 py-5">
                                <div class="flex items-center justify-between gap-3">
                                    <div class="flex items-center gap-3">
                                        <span
                                            class="flex size-10 shrink-0 items-center justify-center rounded-xl bg-purple-50 text-purple-600">
                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                                stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                                                stroke-linejoin="round" class="size-5">
                                                <rect x="3" y="5" width="18" height="16" rx="2" />
                                                <path d="M16 3v4M8 3v4M3 11h18" />
                                                <path d="m9 16 2 2 4-4" />
                                            </svg>
                                        </span>

                                        <div>
                                            <h3 class="text-base font-bold text-[#202532]">
                                                Section C: Jadwal Produksi
                                            </h3>
                                            <p class="mt-0.5 text-xs text-gray-500">
                                                Atur tanggal mulai pelaksanaan produksi.
                                            </p>
                                        </div>
                                    </div>

                                    <span
                                        class="hidden rounded-full bg-green-50 px-3 py-1 text-[10px] font-bold text-[#25764C] sm:inline-flex">
                                        Jadwal Kerja
                                    </span>
                                </div>
                            </div>

                            <div class="p-6">
                                <label for="production_date" class="mb-2 block text-sm font-semibold text-gray-700">
                                    Tanggal Produksi <span class="text-red-500">*</span>
                                </label>

                                <input type="date" id="production_date" name="production_date"
                                    value="{{ old('production_date', now()->format('Y-m-d')) }}" required
                                    class="w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-3 text-sm outline-none transition focus:border-[#25764C] focus:bg-white focus:ring-4 focus:ring-green-50">

                                @error('production_date')
                                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                @enderror

                                <div class="mt-4 flex items-start gap-3 rounded-xl bg-blue-50 p-4">
                                    <span class="shrink-0 text-blue-600">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                            stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                                            stroke-linejoin="round" class="size-5">
                                            <circle cx="12" cy="12" r="10" />
                                            <path d="M12 16v-4M12 8h.01" />
                                        </svg>
                                    </span>

                                    <p class="text-xs leading-relaxed text-blue-700">
                                        Pastikan tanggal produksi telah disesuaikan dengan kesiapan pesanan dan jadwal
                                        kegiatan Teaching Factory.
                                    </p>
                                </div>
                            </div>
                        </section>
                    </div>

                    {{-- KOLOM KANAN --}}
                    <div class="flex flex-col gap-5 xl:col-span-5">

                        {{-- SECTION D: RINGKASAN --}}
                        <section class="overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-sm">

                            <div class="border-b border-gray-100 px-6 py-5">
                                <div class="flex items-center gap-3">
                                    <span
                                        class="flex size-10 shrink-0 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                            stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                                            stroke-linejoin="round" class="size-5">
                                            <rect x="5" y="4" width="14" height="18" rx="2" />
                                            <path d="M9 4.5V3h6v1.5M9 11h6M9 15h6M9 18h3" />
                                        </svg>
                                    </span>

                                    <div>
                                        <h3 class="text-base font-bold text-[#202532]">
                                            Section D: Ringkasan Produksi
                                        </h3>
                                        <p class="mt-0.5 text-xs text-gray-500">
                                            Informasi pekerjaan yang akan dibuat.
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <div class="space-y-4 p-6">

                                <div class="rounded-xl border border-gray-100 bg-gray-50 p-4">
                                    <p class="text-[11px] font-semibold uppercase tracking-wide text-gray-400">
                                        Produk yang Diproduksi
                                    </p>

                                    <h4 id="detail-product" class="mt-2 text-base font-bold text-[#202532]">
                                        Belum ada produk dipilih
                                    </h4>

                                    <p id="detail-order" class="mt-1 text-xs text-gray-500">
                                        Pilih item pesanan untuk melihat detail.
                                    </p>
                                </div>

                                <div class="grid grid-cols-2 gap-3">
                                    <div class="rounded-xl border border-gray-100 p-4">
                                        <p class="text-[11px] text-gray-400">
                                            Jumlah Produksi
                                        </p>

                                        <p class="mt-1 text-lg font-extrabold text-[#25764C]">
                                            <span id="detail-quantity">0</span>
                                            <span class="text-xs font-medium text-gray-500">unit</span>
                                        </p>
                                    </div>

                                    <div class="rounded-xl border border-gray-100 p-4">
                                        <p class="text-[11px] text-gray-400">
                                            Progress
                                        </p>

                                        <p id="detail-progress" class="mt-1 text-lg font-extrabold text-blue-600">
                                            {{ old('progress', 0) }}%
                                        </p>
                                    </div>
                                </div>

                                <div class="rounded-xl bg-[#f4f8ff] p-4">
                                    <div class="flex items-center justify-between gap-3">
                                        <span class="text-xs font-semibold text-gray-600">
                                            Status Produksi
                                        </span>

                                        <span id="detail-status"
                                            class="rounded-full bg-blue-100 px-3 py-1 text-[11px] font-bold text-blue-700">
                                            Direncanakan
                                        </span>
                                    </div>
                                </div>

                                <div class="rounded-xl bg-[#f5faf6] p-4">
                                    <div class="flex items-center gap-2">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                            stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                                            stroke-linejoin="round" class="size-4 text-[#25764C]">
                                            <circle cx="12" cy="12" r="10" />
                                            <path d="M12 16v-4M12 8h.01" />
                                        </svg>

                                        <p class="text-xs font-semibold text-[#25764C]">
                                            Informasi
                                        </p>
                                    </div>

                                    <p class="mt-2 text-xs leading-relaxed text-gray-500">
                                        Pastikan informasi pesanan, tanggal, dan parameter produksi telah benar sebelum
                                        menyimpan proses produksi.
                                    </p>
                                </div>
                            </div>
                        </section>

                        {{-- SECTION E: CATATAN --}}
                        <section class="overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-sm">

                            <div class="border-b border-gray-100 px-6 py-5">
                                <div class="flex items-center gap-3">
                                    <span
                                        class="flex size-10 shrink-0 items-center justify-center rounded-xl bg-amber-50 text-amber-600">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                            stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                                            stroke-linejoin="round" class="size-5">
                                            <path d="M12 20h9" />
                                            <path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L8 18l-4 1 1-4Z" />
                                        </svg>
                                    </span>

                                    <div>
                                        <h3 class="text-base font-bold text-[#202532]">
                                            Section E: Catatan Produksi
                                        </h3>
                                        <p class="mt-0.5 text-xs text-gray-500">
                                            Tambahkan informasi pendukung produksi.
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <div class="p-6">
                                <label for="notes" class="mb-2 block text-sm font-semibold text-gray-700">
                                    Catatan dan Instruksi
                                </label>

                                <textarea id="notes" name="notes" rows="7"
                                    placeholder="Tuliskan catatan, instruksi, atau informasi tambahan terkait proses produksi..."
                                    class="w-full resize-y rounded-xl border border-gray-200 bg-gray-50 px-4 py-3 text-sm leading-relaxed outline-none transition placeholder:text-gray-400 focus:border-[#25764C] focus:bg-white focus:ring-4 focus:ring-green-50">{{ old('notes') }}</textarea>

                                @error('notes')
                                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                @enderror

                                <p class="mt-2 text-xs text-gray-400">
                                    Catatan bersifat opsional.
                                </p>
                            </div>
                        </section>
                    </div>
                </div>

                {{-- FOOTER ACTION --}}
                <div
                    class="mt-6 flex flex-col-reverse justify-between gap-3 rounded-2xl border border-gray-100 bg-white p-4 shadow-sm sm:flex-row sm:items-center">

                    <a href="{{ route('guru.productions.index') }}"
                        class="inline-flex items-center justify-center gap-2 rounded-xl px-4 py-3 text-sm font-semibold text-gray-500 transition hover:bg-gray-50 hover:text-gray-800">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-4">
                            <path d="M19 12H5M12 19l-7-7 7-7" />
                        </svg>

                        Batal dan Kembali ke Daftar Produksi
                    </a>

                    <button type="submit" @disabled($orderItems->isEmpty())
                        class="inline-flex items-center justify-center gap-2 rounded-xl bg-[#25764C] px-6 py-3 text-sm font-bold text-white shadow-sm transition hover:bg-[#1e633f] focus:outline-none focus:ring-4 focus:ring-green-100 disabled:cursor-not-allowed disabled:opacity-50">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-4">
                            <path d="m5 12 4 4L19 6" />
                        </svg>

                        Buat Proses Produksi
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- INTERAKSI RINGKASAN --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const orderSelect = document.getElementById('order_item_id');
            const progressInput = document.getElementById('progress');
            const statusSelect = document.getElementById('status');

            const summaryOrder = document.getElementById('summary-order');
            const summaryCustomer = document.getElementById('summary-customer');
            const summaryProduct = document.getElementById('summary-product');
            const summaryQuantity = document.getElementById('summary-quantity');

            const detailProduct = document.getElementById('detail-product');
            const detailOrder = document.getElementById('detail-order');
            const detailQuantity = document.getElementById('detail-quantity');
            const detailProgress = document.getElementById('detail-progress');
            const detailStatus = document.getElementById('detail-status');

            const progressBar = document.getElementById('progress-bar');
            const progressLabel = document.getElementById('progress-label');

            function updateOrderSummary() {
                const selectedOption = orderSelect.options[orderSelect.selectedIndex];

                if (!selectedOption || !selectedOption.value) {
                    summaryOrder.textContent = 'Belum dipilih';
                    summaryCustomer.textContent = '-';
                    summaryProduct.textContent = '-';
                    summaryQuantity.textContent = '0';

                    detailProduct.textContent = 'Belum ada produk dipilih';
                    detailOrder.textContent = 'Pilih item pesanan untuk melihat detail.';
                    detailQuantity.textContent = '0';

                    return;
                }

                const order = selectedOption.dataset.order || '-';
                const customer = selectedOption.dataset.customer || 'Pelanggan';
                const product = selectedOption.dataset.product || 'Produk';
                const quantity = selectedOption.dataset.quantity || '0';

                summaryOrder.textContent = order;
                summaryCustomer.textContent = customer;
                summaryProduct.textContent = product;
                summaryQuantity.textContent = quantity;

                detailProduct.textContent = product;
                detailOrder.textContent = 'Nomor Pesanan: ' + order;
                detailQuantity.textContent = quantity;
            }

            function updateProgress() {
                let value = Number(progressInput.value);

                if (!Number.isFinite(value)) {
                    value = 0;
                }

                value = Math.min(100, Math.max(0, value));

                progressBar.style.width = value + '%';
                progressLabel.textContent = value + '%';
                detailProgress.textContent = value + '%';
            }

            function updateStatus() {
                const labels = {
                    planned: 'Direncanakan',
                    in_progress: 'Sedang Produksi',
                    qc: 'Quality Control',
                    revision: 'Revisi',
                    completed: 'Selesai'
                };

                const selectedStatus = statusSelect.value;

                detailStatus.textContent = labels[selectedStatus] || 'Direncanakan';

                detailStatus.className =
                    'rounded-full px-3 py-1 text-[11px] font-bold';

                const colors = {
                    planned: 'bg-blue-100 text-blue-700',
                    in_progress: 'bg-amber-100 text-amber-700',
                    qc: 'bg-purple-100 text-purple-700',
                    revision: 'bg-red-100 text-red-700',
                    completed: 'bg-green-100 text-green-700'
                };

                detailStatus.classList.add(
                    ...(colors[selectedStatus] || colors.planned).split(' ')
                );
            }

            orderSelect.addEventListener('change', updateOrderSummary);
            progressInput.addEventListener('input', updateProgress);
            statusSelect.addEventListener('change', updateStatus);

            updateOrderSummary();
            updateProgress();
            updateStatus();
        });
    </script>
</x-app-layout>