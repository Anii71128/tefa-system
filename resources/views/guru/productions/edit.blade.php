<x-app-layout>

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
                            <path d="M12 20h9" />
                            <path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L8 18l-4 1 1-4Z" />
                        </svg>
                    </span>

                    <div>
                        <p class="text-sm font-bold text-[#202532]">
                            Formulir Pembaruan Produksi
                        </p>
                        <p class="text-xs text-gray-500">
                            Perbarui data produksi yang sudah terdaftar.
                        </p>
                    </div>
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    <span
                        class="inline-flex items-center gap-1.5 rounded-full bg-amber-50 px-3 py-1.5 text-xs font-semibold text-amber-600">
                        <span class="size-1.5 rounded-full bg-amber-500"></span>
                        Mode Edit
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

            <form action="{{ route('guru.productions.update', $production) }}" method="POST"
                enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 items-start gap-5 xl:grid-cols-12">

                    {{-- KOLOM KIRI --}}
                    <div class="flex flex-col gap-5 xl:col-span-7">

                        {{-- SECTION A: INFORMASI PRODUK --}}
                        <section class="overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-sm">

                            <div class="border-b border-gray-100 px-6 py-5">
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
                                            Section A: Informasi Produk
                                        </h3>
                                        <p class="mt-0.5 text-xs text-gray-500">
                                            Perbarui produk dan jumlah yang akan diproduksi.
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <div class="space-y-5 p-6">

                                {{-- PRODUK --}}
                                <div>
                                    <label for="product_id" class="mb-2 block text-sm font-semibold text-gray-700">
                                        Pilih Produk <span class="text-red-500">*</span>
                                    </label>

                                    <select id="product_id" name="product_id" required
                                        class="w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-3 text-sm text-gray-700 outline-none transition focus:border-[#25764C] focus:bg-white focus:ring-4 focus:ring-green-50">
                                        @foreach ($products as $product)
                                            <option value="{{ $product->id }}" @selected(old('product_id', $production->product_id) == $product->id)>
                                                {{ $product->name }}
                                            </option>
                                        @endforeach
                                    </select>

                                    @error('product_id')
                                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                    @enderror

                                    <p class="mt-2 text-xs text-gray-400">
                                        Pilih produk yang sesuai dengan proses produksi ini.
                                    </p>
                                </div>

                                {{-- QUANTITY --}}
                                <div>
                                    <label for="quantity" class="mb-2 block text-sm font-semibold text-gray-700">
                                        Jumlah Produksi <span class="text-red-500">*</span>
                                    </label>

                                    <div class="relative">
                                        <input type="number" id="quantity" name="quantity" min="1" required
                                            value="{{ old('quantity', $production->quantity) }}"
                                            class="w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-3 pr-16 text-sm outline-none transition focus:border-[#25764C] focus:bg-white focus:ring-4 focus:ring-green-50">

                                        <span
                                            class="absolute right-4 top-1/2 -translate-y-1/2 text-xs font-semibold text-gray-400">
                                            Unit
                                        </span>
                                    </div>

                                    @error('quantity')
                                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                {{-- INFO PRODUK --}}
                                <div class="rounded-xl border border-[#dceee3] bg-[#f5faf6] p-4">
                                    <div class="flex items-center gap-2">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                            stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                                            stroke-linejoin="round" class="size-4 text-[#25764C]">
                                            <circle cx="12" cy="12" r="10" />
                                            <path d="M12 16v-4M12 8h.01" />
                                        </svg>

                                        <p class="text-xs font-semibold text-[#25764C]">
                                            Informasi Produk
                                        </p>
                                    </div>

                                    <p class="mt-2 text-xs leading-relaxed text-gray-500">
                                        Perubahan produk atau jumlah produksi akan disimpan sesuai data yang kamu
                                        masukkan.
                                    </p>
                                </div>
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
                                            Atur status dan pantau perkembangan produksi.
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <div class="space-y-5 p-6">

                                {{-- STATUS --}}
                                <div>
                                    <label for="status" class="mb-2 block text-sm font-semibold text-gray-700">
                                        Status Produksi <span class="text-red-500">*</span>
                                    </label>

                                    <select id="status" name="status" required
                                        class="w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-3 text-sm outline-none transition focus:border-[#25764C] focus:bg-white focus:ring-4 focus:ring-green-50">
                                        <option value="planned" @selected(old('status', $production->status) === 'planned')>
                                            Direncanakan
                                        </option>

                                        <option value="in_progress" @selected(old('status', $production->status) === 'in_progress')>
                                            Sedang Produksi
                                        </option>

                                        <option value="qc" @selected(old('status', $production->status) === 'qc')>
                                            Quality Control
                                        </option>

                                        <option value="revision" @selected(old('status', $production->status) === 'revision')>
                                            Revisi
                                        </option>

                                        <option value="completed" @selected(old('status', $production->status) === 'completed')>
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
                                        Progress Produksi
                                    </label>

                                    <div class="relative">
                                        <input type="number" id="progress" name="progress" min="0" max="100"
                                            value="{{ old('progress', $studentProgress) }}" readonly
                                            class="w-full cursor-not-allowed rounded-xl border border-gray-200 bg-gray-100 px-4 py-3 pr-12 text-sm text-gray-700 outline-none">

                                        <span
                                            class="absolute right-4 top-1/2 -translate-y-1/2 text-sm font-semibold text-gray-400">
                                            %
                                        </span>
                                    </div>

                                    <p class="mt-2 text-xs leading-relaxed text-gray-500">
                                        Progress dihitung otomatis dari rata-rata progress tugas siswa.
                                        Total siswa yang ditugaskan:
                                        <strong class="font-semibold text-[#25764C]">
                                            {{ $totalStudents }} orang
                                        </strong>.
                                    </p>

                                    @error('progress')
                                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                {{-- PROGRESS BAR --}}
                                <div class="rounded-xl bg-gray-50 p-4">
                                    <div class="mb-3 flex items-center justify-between">
                                        <p class="text-xs font-semibold text-gray-600">
                                            Visualisasi Progress
                                        </p>

                                        <p id="progress-label" class="text-sm font-bold text-[#25764C]">
                                            {{ old('progress', $studentProgress) }}%
                                        </p>
                                    </div>

                                    <div class="h-2.5 overflow-hidden rounded-full bg-gray-200">
                                        <div id="progress-bar"
                                            class="h-full rounded-full bg-[#25764C] transition-all duration-300"
                                            style="width: {{ min(100, max(0, (int) old('progress', $studentProgress))) }}%">
                                        </div>
                                    </div>

                                    <p class="mt-2 text-[11px] text-gray-400">
                                        Nilai progress diperbarui berdasarkan perkembangan tugas siswa.
                                    </p>
                                </div>
                            </div>
                        </section>

                        {{-- SECTION C: JADWAL --}}
                        <section class="overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-sm">

                            <div class="border-b border-gray-100 px-6 py-5">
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
                                            Perbarui tanggal pelaksanaan produksi.
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <div class="p-6">
                                <label for="production_date" class="mb-2 block text-sm font-semibold text-gray-700">
                                    Tanggal Produksi <span class="text-red-500">*</span>
                                </label>

                                <input type="date" id="production_date" name="production_date"
                                    value="{{ old('production_date', $production->production_date->format('Y-m-d')) }}"
                                    required
                                    class="w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-3 text-sm outline-none transition focus:border-[#25764C] focus:bg-white focus:ring-4 focus:ring-green-50">

                                @error('production_date')
                                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                @enderror

                                <div class="mt-4 flex items-start gap-3 rounded-xl bg-blue-50 p-4">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                                        stroke-linejoin="round" class="size-5 shrink-0 text-blue-600">
                                        <circle cx="12" cy="12" r="10" />
                                        <path d="M12 16v-4M12 8h.01" />
                                    </svg>

                                    <p class="text-xs leading-relaxed text-blue-700">
                                        Pastikan tanggal produksi sesuai dengan jadwal pelaksanaan Teaching Factory.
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
                                            Pratinjau informasi produksi saat ini.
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
                                        {{ $products->firstWhere('id', old('product_id', $production->product_id))?->name ?? 'Produk tidak ditemukan' }}
                                    </h4>

                                    <p class="mt-1 text-xs text-gray-500">
                                        Produksi #{{ $production->id }}
                                    </p>
                                </div>

                                <div class="grid grid-cols-2 gap-3">
                                    <div class="rounded-xl border border-gray-100 p-4">
                                        <p class="text-[11px] text-gray-400">
                                            Jumlah Produksi
                                        </p>

                                        <p class="mt-1 text-lg font-extrabold text-[#25764C]">
                                            <span
                                                id="detail-quantity">{{ old('quantity', $production->quantity) }}</span>
                                            <span class="text-xs font-medium text-gray-500">unit</span>
                                        </p>
                                    </div>

                                    <div class="rounded-xl border border-gray-100 p-4">
                                        <p class="text-[11px] text-gray-400">
                                            Progress
                                        </p>

                                        <p id="detail-progress" class="mt-1 text-lg font-extrabold text-blue-600">
                                            {{ old('progress', $studentProgress) }}%
                                        </p>
                                    </div>
                                </div>

                                <div class="rounded-xl bg-[#f4f8ff] p-4">
                                    <div class="flex items-center justify-between gap-3">
                                        <span class="text-xs font-semibold text-gray-600">
                                            Status Produksi
                                        </span>

                                        @php
                                            $statusLabels = [
                                                'planned' => 'Direncanakan',
                                                'in_progress' => 'Sedang Produksi',
                                                'qc' => 'Quality Control',
                                                'revision' => 'Revisi',
                                                'completed' => 'Selesai',
                                            ];

                                            $currentStatus = old('status', $production->status);

                                            $statusColors = [
                                                'planned' => 'bg-blue-100 text-blue-700',
                                                'in_progress' => 'bg-amber-100 text-amber-700',
                                                'qc' => 'bg-purple-100 text-purple-700',
                                                'revision' => 'bg-red-100 text-red-700',
                                                'completed' => 'bg-green-100 text-green-700',
                                            ];
                                        @endphp

                                        <span id="detail-status"
                                            class="rounded-full px-3 py-1 text-[11px] font-bold {{ $statusColors[$currentStatus] ?? 'bg-gray-100 text-gray-700' }}">
                                            {{ $statusLabels[$currentStatus] ?? $currentStatus }}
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
                                            Informasi Progress
                                        </p>
                                    </div>

                                    <p class="mt-2 text-xs leading-relaxed text-gray-500">
                                        Progress produksi dihitung otomatis berdasarkan rata-rata progress tugas siswa
                                        yang ditugaskan.
                                    </p>

                                    <div class="mt-3 flex items-center justify-between border-t border-[#dceee3] pt-3">
                                        <span class="text-xs text-gray-500">
                                            Total siswa ditugaskan
                                        </span>

                                        <span class="text-sm font-bold text-[#25764C]">
                                            {{ $totalStudents }} orang
                                        </span>
                                    </div>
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
                                            Perbarui catatan dan instruksi produksi.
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
                                    class="w-full resize-y rounded-xl border border-gray-200 bg-gray-50 px-4 py-3 text-sm leading-relaxed outline-none transition placeholder:text-gray-400 focus:border-[#25764C] focus:bg-white focus:ring-4 focus:ring-green-50">{{ old('notes', $production->notes) }}</textarea>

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

                    <a href="{{ route('guru.productions.show', $production) }}"
                        class="inline-flex items-center justify-center gap-2 rounded-xl px-4 py-3 text-sm font-semibold text-gray-500 transition hover:bg-gray-50 hover:text-gray-800">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-4">
                            <path d="M19 12H5M12 19l-7-7 7-7" />
                        </svg>

                        Batal dan Kembali
                    </a>
                    {{-- Hasil Akhir Produksi --}}
                    <div class="rounded-2xl border border-gray-200 bg-white p-5">
                        <div class="mb-4">
                            <h3 class="text-sm font-bold text-gray-900">
                                Hasil Akhir Produksi
                            </h3>

                            <p class="mt-1 text-xs text-gray-500">
                                Unggah dokumentasi atau hasil akhir produk untuk diperiksa pelanggan.
                            </p>
                        </div>

                        @if ($production->final_result_file)
                            <div
                                class="mb-4 flex items-center justify-between gap-3 rounded-xl border border-green-200 bg-green-50 p-4">
                                <div class="flex min-w-0 items-center gap-3">
                                    <div
                                        class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-green-100 text-green-700">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"
                                            fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                                            stroke-linejoin="round">
                                            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                                            <path d="M14 2v6h6" />
                                            <path d="M8 13h8" />
                                            <path d="M8 17h8" />
                                        </svg>
                                    </div>

                                    <div class="min-w-0">
                                        <p class="text-sm font-semibold text-green-800">
                                            File hasil sudah diunggah
                                        </p>
                                        <p class="truncate text-xs text-green-700">
                                            {{ basename($production->final_result_file) }}
                                        </p>
                                    </div>
                                </div>

                                <a href="{{ asset('storage/' . $production->final_result_file) }}" target="_blank"
                                    class="shrink-0 text-xs font-semibold text-green-700 hover:text-green-900">
                                    Lihat file
                                </a>
                            </div>
                        @endif

                        <label for="final_result_file" class="mb-2 block text-sm font-medium text-gray-700">
                            {{ $production->final_result_file ? 'Ganti File Hasil' : 'Pilih File Hasil' }}
                        </label>

                        <input type="file" name="final_result_file" id="final_result_file" accept=".pdf,.jpg,.jpeg,.png"
                            class="block w-full rounded-xl border border-gray-300 bg-white text-sm text-gray-600 file:mr-4 file:border-0 file:bg-green-50 file:px-4 file:py-3 file:text-sm file:font-semibold file:text-green-700 hover:file:bg-green-100">

                        <p class="mt-2 text-xs text-gray-400">
                            PDF, JPG, JPEG, atau PNG. Maksimal 5 MB.
                        </p>

                        @error('final_result_file')
                            <p class="mt-2 text-xs font-medium text-red-600">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>
                    <button type="submit"
                        class="inline-flex items-center justify-center gap-2 rounded-xl bg-[#25764C] px-6 py-3 text-sm font-bold text-white shadow-sm transition hover:bg-[#1e633f] focus:outline-none focus:ring-4 focus:ring-green-100">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-4">
                            <path d="m5 12 4 4L19 6" />
                        </svg>

                        Simpan Perubahan Produksi
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- INTERAKSI RINGKASAN --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const productSelect = document.getElementById('product_id');
            const quantityInput = document.getElementById('quantity');
            const progressInput = document.getElementById('progress');
            const statusSelect = document.getElementById('status');

            const detailProduct = document.getElementById('detail-product');
            const detailQuantity = document.getElementById('detail-quantity');
            const detailProgress = document.getElementById('detail-progress');
            const detailStatus = document.getElementById('detail-status');

            const progressBar = document.getElementById('progress-bar');
            const progressLabel = document.getElementById('progress-label');

            function updateProduct() {
                const selectedOption = productSelect.options[productSelect.selectedIndex];

                detailProduct.textContent = selectedOption
                    ? selectedOption.text.trim()
                    : 'Produk tidak ditemukan';
            }

            function updateQuantity() {
                detailQuantity.textContent = quantityInput.value || '0';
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

                const colors = {
                    planned: 'bg-blue-100 text-blue-700',
                    in_progress: 'bg-amber-100 text-amber-700',
                    qc: 'bg-purple-100 text-purple-700',
                    revision: 'bg-red-100 text-red-700',
                    completed: 'bg-green-100 text-green-700'
                };

                const selectedStatus = statusSelect.value;

                detailStatus.textContent = labels[selectedStatus] || selectedStatus;

                detailStatus.className =
                    'rounded-full px-3 py-1 text-[11px] font-bold';

                detailStatus.classList.add(
                    ...(colors[selectedStatus] || 'bg-gray-100 text-gray-700').split(' ')
                );
            }

            productSelect.addEventListener('change', updateProduct);
            quantityInput.addEventListener('input', updateQuantity);
            statusSelect.addEventListener('change', updateStatus);

            updateProduct();
            updateQuantity();
            updateProgress();
            updateStatus();
        });
    </script>
</x-app-layout>