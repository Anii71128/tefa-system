
<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>

            </div>

            <a href="{{ route('guru.products.index') }}"
                class="inline-flex shrink-0 items-center justify-center gap-2 rounded-xl border border-gray-200 bg-white px-4 py-2.5 text-sm font-semibold text-gray-600 shadow-sm transition hover:border-[#25764C]/30 hover:bg-[#F5FAF6] hover:text-[#25764C]">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 shrink-0"
                    fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
                </svg>
                Kembali
            </a>
        </div>
    </x-slot>

    <div class="min-h-screen py-8">
        <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">

            {{-- Intro Banner --}}
            <div class="relative mb-7 overflow-hidden rounded-2xl bg-[#25764C] px-6 py-6 shadow-sm sm:px-8">
                <div class="absolute -right-10 -top-16 h-52 w-52 rounded-full border-[25px] border-white/5"></div>
                <div class="absolute -bottom-20 right-28 h-44 w-44 rounded-full bg-white/5"></div>

                <div class="relative flex items-center gap-4">
                    <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl border border-white/15 bg-white/10 text-white">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7 shrink-0"
                            fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M12 4v16m8-8H4"/>
                        </svg>
                    </div>

                    <div class="min-w-0">
                        <p class="text-sm font-semibold text-white">
                            Tambahkan Produk Baru
                        </p>
                        <p class="mt-1 max-w-xl text-sm leading-6 text-green-50/80">
                            Lengkapi informasi produk, tentukan harga dan stok, lalu tambahkan gambar agar produk lebih mudah dikenali.
                        </p>
                    </div>
                </div>
            </div>

            {{-- Error Validasi --}}
            @if ($errors->any())
                <div class="mb-6 flex gap-3 rounded-xl border border-red-200 bg-red-50 p-4">
                    <svg xmlns="http://www.w3.org/2000/svg" class="mt-0.5 h-5 w-5 shrink-0 text-red-500"
                        fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>

                    <div>
                        <p class="text-sm font-semibold text-red-700">
                            Terdapat kesalahan pada formulir.
                        </p>
                        <p class="mt-1 text-xs leading-5 text-red-600">
                            Periksa kembali kolom yang ditandai sebelum menyimpan produk.
                        </p>
                    </div>
                </div>
            @endif

            <form action="{{ route('guru.products.store') }}"
                method="POST"
                enctype="multipart/form-data">

                @csrf

                <div class="flex flex-col gap-6 lg:flex-row lg:items-start">

                    {{-- KOLOM KIRI --}}
                    <div class="flex min-w-0 flex-1 flex-col gap-6">

                        {{-- Informasi Produk --}}
                        <section class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">
                            <div class="flex items-center gap-3 border-b border-gray-100 px-5 py-5 sm:px-7">
                                <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-[#EAF4EE] text-[#25764C]">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 shrink-0"
                                        fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                                    </svg>
                                </div>

                                <div class="min-w-0">
                                    <h3 class="text-base font-bold text-[#202532]">
                                        Informasi Produk
                                    </h3>
                                    <p class="mt-0.5 text-xs text-gray-400">
                                        Identitas dan deskripsi produk Teaching Factory.
                                    </p>
                                </div>
                            </div>

                            <div class="space-y-5 p-5 sm:p-7">

                                {{-- Nama Produk --}}
                                <div>
                                    <label for="name" class="mb-2 block text-sm font-semibold text-gray-700">
                                        Nama Produk <span class="text-red-500">*</span>
                                    </label>

                                    <input
                                        type="text"
                                        id="name"
                                        name="name"
                                        value="{{ old('name') }}"
                                        placeholder="Contoh: Keripik Pisang"
                                        required
                                        class="w-full rounded-xl border border-gray-200 bg-gray-50/50 px-4 py-3 text-sm text-gray-700 outline-none transition placeholder:text-gray-400 focus:border-[#25764C] focus:bg-white focus:ring-4 focus:ring-[#25764C]/10 @error('name') border-red-400 @enderror"
                                    >

                                    @error('name')
                                        <p class="mt-2 text-xs font-medium text-red-600">
                                            {{ $message }}
                                        </p>
                                    @enderror
                                </div>

                                {{-- Deskripsi --}}
                                <div>
                                    <label for="description" class="mb-2 block text-sm font-semibold text-gray-700">
                                        Deskripsi Produk
                                    </label>

                                    <textarea
                                        id="description"
                                        name="description"
                                        rows="5"
                                        placeholder="Tuliskan deskripsi, bahan, keunggulan, atau informasi produk lainnya..."
                                        class="w-full resize-y rounded-xl border border-gray-200 bg-gray-50/50 px-4 py-3 text-sm leading-6 text-gray-700 outline-none transition placeholder:text-gray-400 focus:border-[#25764C] focus:bg-white focus:ring-4 focus:ring-[#25764C]/10 @error('description') border-red-400 @enderror"
                                    >{{ old('description') }}</textarea>

                                    @error('description')
                                        <p class="mt-2 text-xs font-medium text-red-600">
                                            {{ $message }}
                                        </p>
                                    @enderror
                                </div>

                            </div>
                        </section>

                        {{-- Harga dan Stok --}}
                        <section class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">
                            <div class="flex items-center gap-3 border-b border-gray-100 px-5 py-5 sm:px-7">
                                <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-[#EAF4EE] text-[#25764C]">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 shrink-0"
                                        fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8V6m0 2v8m0 0v2"/>
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M19 12a7 7 0 11-14 0 7 7 0 0114 0z"/>
                                    </svg>
                                </div>

                                <div class="min-w-0">
                                    <h3 class="text-base font-bold text-[#202532]">
                                        Harga dan Persediaan
                                    </h3>
                                    <p class="mt-0.5 text-xs text-gray-400">
                                        Tentukan harga jual dan jumlah stok produk.
                                    </p>
                                </div>
                            </div>

                            <div class="flex flex-col gap-5 p-5 sm:flex-row sm:p-7">

                                {{-- Harga --}}
                                <div class="min-w-0 flex-1">
                                    <label for="price" class="mb-2 block text-sm font-semibold text-gray-700">
                                        Harga Produk <span class="text-red-500">*</span>
                                    </label>

                                    <div class="flex overflow-hidden rounded-xl border border-gray-200 bg-gray-50/50 transition focus-within:border-[#25764C] focus-within:bg-white focus-within:ring-4 focus-within:ring-[#25764C]/10 @error('price') border-red-400 @enderror">
                                        <span class="flex shrink-0 items-center border-r border-gray-200 bg-gray-100/70 px-4 text-sm font-semibold text-gray-500">
                                            Rp
                                        </span>

                                        <input
                                            type="number"
                                            id="price"
                                            name="price"
                                            value="{{ old('price') }}"
                                            min="0"
                                            required
                                            placeholder="0"
                                            class="min-w-0 w-full border-0 bg-transparent px-4 py-3 text-sm text-gray-700 outline-none focus:ring-0"
                                        >
                                    </div>

                                    @error('price')
                                        <p class="mt-2 text-xs font-medium text-red-600">
                                            {{ $message }}
                                        </p>
                                    @enderror
                                </div>

                                {{-- Stok --}}
                                <div class="min-w-0 flex-1">
                                    <label for="stock" class="mb-2 block text-sm font-semibold text-gray-700">
                                        Stok Produk <span class="text-red-500">*</span>
                                    </label>

                                    <div class="flex overflow-hidden rounded-xl border border-gray-200 bg-gray-50/50 transition focus-within:border-[#25764C] focus-within:bg-white focus-within:ring-4 focus-within:ring-[#25764C]/10 @error('stock') border-red-400 @enderror">
                                        <input
                                            type="number"
                                            id="stock"
                                            name="stock"
                                            value="{{ old('stock', 0) }}"
                                            min="0"
                                            required
                                            placeholder="0"
                                            class="min-w-0 w-full border-0 bg-transparent px-4 py-3 text-sm text-gray-700 outline-none focus:ring-0"
                                        >

                                        <span class="flex shrink-0 items-center border-l border-gray-200 bg-gray-100/70 px-4 text-sm font-medium text-gray-500">
                                            Unit
                                        </span>
                                    </div>

                                    @error('stock')
                                        <p class="mt-2 text-xs font-medium text-red-600">
                                            {{ $message }}
                                        </p>
                                    @enderror
                                </div>

                            </div>
                        </section>

                        {{-- Status --}}
                        <section class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">
                            <div class="flex items-center gap-3 border-b border-gray-100 px-5 py-5 sm:px-7">
                                <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-[#EAF4EE] text-[#25764C]">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 shrink-0"
                                        fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 3c-2.755 0-5.293.933-7.312 2.502A11.955 11.955 0 004 12c0 3.042 1.135 5.82 3 7.938"/>
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M20 12a8 8 0 11-16 0 8 8 0 0116 0z"/>
                                    </svg>
                                </div>

                                <div class="min-w-0">
                                    <h3 class="text-base font-bold text-[#202532]">
                                        Status Produk
                                    </h3>
                                    <p class="mt-0.5 text-xs text-gray-400">
                                        Atur status ketersediaan produk.
                                    </p>
                                </div>
                            </div>

                            <div class="p-5 sm:p-7">
                                <label for="status" class="mb-2 block text-sm font-semibold text-gray-700">
                                    Pilih Status <span class="text-red-500">*</span>
                                </label>

                                <select
                                    id="status"
                                    name="status"
                                    required
                                    class="w-full rounded-xl border border-gray-200 bg-gray-50/50 px-4 py-3 text-sm text-gray-700 outline-none transition focus:border-[#25764C] focus:bg-white focus:ring-4 focus:ring-[#25764C]/10 @error('status') border-red-400 @enderror"
                                >
                                    <option value="active" @selected(old('status', 'active') === 'active')>
                                        Aktif
                                    </option>

                                    <option value="inactive" @selected(old('status') === 'inactive')>
                                        Tidak Aktif
                                    </option>
                                </select>

                                @error('status')
                                    <p class="mt-2 text-xs font-medium text-red-600">
                                        {{ $message }}
                                    </p>
                                @enderror

                                <div class="mt-3 flex items-start gap-2 text-xs leading-5 text-gray-400">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="mt-0.5 h-4 w-4 shrink-0"
                                        fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    <p>
                                        Produk aktif dapat ditampilkan sebagai produk yang tersedia.
                                    </p>
                                </div>
                            </div>
                        </section>
                    </div>

                    {{-- KOLOM KANAN --}}
                    <aside class="flex w-full min-w-0 flex-col gap-6 lg:sticky lg:top-6 lg:w-[340px] lg:shrink-0">

                        {{-- Upload Gambar --}}
                        <section class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">
                            <div class="flex items-center gap-3 border-b border-gray-100 px-5 py-5">
                                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-[#EAF4EE] text-[#25764C]">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 shrink-0"
                                        fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M4 6h16v12H4z"/>
                                    </svg>
                                </div>

                                <div class="min-w-0">
                                    <h3 class="text-sm font-bold text-[#202532]">
                                        Gambar Produk
                                    </h3>
                                    <p class="mt-0.5 text-xs text-gray-400">
                                        Tambahkan foto produk.
                                    </p>
                                </div>
                            </div>

                            <div class="p-5">
                                <div class="mb-3 flex items-center justify-between gap-2">
                                    <p class="text-xs font-semibold text-gray-600">
                                        Preview Gambar
                                    </p>
                                    <span class="rounded-full bg-[#EAF4EE] px-2.5 py-1 text-[10px] font-semibold text-[#25764C]">
                                        Preview
                                    </span>
                                </div>

                                <div class="relative flex aspect-square w-full items-center justify-center overflow-hidden rounded-xl border border-gray-200 bg-[#F8FAF9]">
                                    <img
                                        id="image-preview"
                                        src=""
                                        alt="Preview gambar produk"
                                        class="hidden h-full w-full object-contain p-2"
                                    >

                                    <div id="image-placeholder"
                                        class="flex flex-col items-center gap-3 px-4 text-center">
                                        <div class="flex h-16 w-16 items-center justify-center rounded-2xl bg-white text-gray-300 shadow-sm">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 shrink-0"
                                                fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M4 6h16v12H4z"/>
                                            </svg>
                                        </div>

                                        <div>
                                            <p class="text-sm font-semibold text-gray-500">
                                                Belum Ada Gambar
                                            </p>
                                            <p class="mt-1 text-xs text-gray-400">
                                                Preview gambar akan tampil di sini.
                                            </p>
                                        </div>
                                    </div>
                                </div>

                                <div class="mt-5">
                                    <label for="image"
                                        class="flex cursor-pointer items-center justify-center gap-2 rounded-xl border border-[#25764C]/20 bg-[#F2F8F4] px-4 py-3 text-sm font-semibold text-[#25764C] transition hover:border-[#25764C] hover:bg-[#EAF4EE]">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 shrink-0"
                                            fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M12 16V4m0 0L8 8m4-4l4 4M4 16v3a1 1 0 001 1h14a1 1 0 001-1v-3"/>
                                        </svg>
                                        Pilih Gambar
                                    </label>

                                    <input
                                        type="file"
                                        id="image"
                                        name="image"
                                        accept="image/jpeg,image/png,image/webp"
                                        class="sr-only"
                                    >

                                    <p id="image-filename" class="mt-3 break-all text-center text-xs text-gray-500">
                                        Belum ada gambar dipilih.
                                    </p>

                                    <p class="mt-3 text-center text-[11px] leading-5 text-gray-400">
                                        Format JPG, JPEG, PNG, WEBP. Maksimal 2 MB.
                                    </p>

                                    @error('image')
                                        <p class="mt-2 text-center text-xs font-medium text-red-600">
                                            {{ $message }}
                                        </p>
                                    @enderror
                                </div>
                            </div>
                        </section>

                        {{-- Panduan --}}
                        <div class="rounded-2xl border border-[#DCEBE1] bg-[#F0F7F2] p-5">
                            <div class="flex items-center gap-2 text-[#25764C]">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 shrink-0"
                                    fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                    <circle cx="12" cy="12" r="9"/>
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M12 11v5m0-8h.01"/>
                                </svg>

                                <h4 class="text-sm font-bold">
                                    Panduan Pengisian
                                </h4>
                            </div>

                            <ul class="mt-3 space-y-2.5 text-xs leading-5 text-[#64806D]">
                                <li class="flex gap-2">
                                    <span class="shrink-0 font-bold">01.</span>
                                    Gunakan nama produk yang jelas dan mudah dikenali.
                                </li>
                                <li class="flex gap-2">
                                    <span class="shrink-0 font-bold">02.</span>
                                    Tuliskan deskripsi yang menggambarkan produk.
                                </li>
                                <li class="flex gap-2">
                                    <span class="shrink-0 font-bold">03.</span>
                                    Masukkan harga dan stok sesuai kondisi sebenarnya.
                                </li>
                                <li class="flex gap-2">
                                    <span class="shrink-0 font-bold">04.</span>
                                    Gunakan foto produk yang jelas dan sesuai.
                                </li>
                            </ul>
                        </div>
                    </aside>
                </div>

                {{-- TOMBOL AKSI --}}
                <div class="mt-6 flex flex-col gap-3 rounded-2xl border border-gray-200 bg-white p-5 shadow-sm sm:flex-row sm:items-center sm:justify-between sm:px-7">
                    <div class="flex items-center gap-2 text-xs text-gray-400">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 shrink-0"
                            fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M12 11c0-1.105.895-2 2-2s2 .895 2 2v2h-4v-2z"/>
                            <rect width="14" height="11" x="5" y="11" rx="2"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v3"/>
                        </svg>
                        Pastikan data produk sudah benar sebelum disimpan.
                    </div>

                    <div class="flex flex-col-reverse gap-2 sm:flex-row">
                        <a href="{{ route('guru.products.index') }}"
                            class="inline-flex items-center justify-center gap-2 rounded-xl border border-gray-200 bg-white px-5 py-3 text-sm font-semibold text-gray-600 transition hover:bg-gray-50">
                            Batal
                        </a>

                        <button type="submit"
                            class="inline-flex items-center justify-center gap-2 rounded-xl bg-[#25764C] px-6 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-[#1F6040] focus:outline-none focus:ring-4 focus:ring-[#25764C]/20">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 shrink-0"
                                fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M5 13l4 4L19 7"/>
                            </svg>
                            Simpan Produk
                        </button>
                    </div>
                </div>

            </form>
        </div>
    </div>

    {{-- Preview Gambar --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const imageInput = document.getElementById('image');
            const imagePreview = document.getElementById('image-preview');
            const imagePlaceholder = document.getElementById('image-placeholder');
            const imageFilename = document.getElementById('image-filename');

            if (!imageInput || !imagePreview || !imagePlaceholder || !imageFilename) {
                return;
            }

            imageInput.addEventListener('change', function () {
                const file = this.files && this.files[0];

                if (!file) {
                    imagePreview.src = '';
                    imagePreview.classList.add('hidden');
                    imagePlaceholder.classList.remove('hidden');
                    imageFilename.textContent = 'Belum ada gambar dipilih.';
                    return;
                }

                const allowedTypes = ['image/jpeg', 'image/png', 'image/webp'];

                if (!allowedTypes.includes(file.type)) {
                    imageInput.value = '';
                    imageFilename.textContent = 'Format gambar tidak didukung.';
                    return;
                }

                if (file.size > 2 * 1024 * 1024) {
                    imageInput.value = '';
                    imageFilename.textContent = 'Ukuran gambar melebihi 2 MB.';
                    return;
                }

                imageFilename.textContent = 'Gambar dipilih: ' + file.name;

                const reader = new FileReader();

                reader.onload = function (event) {
                    imagePreview.src = event.target.result;
                    imagePreview.classList.remove('hidden');
                    imagePlaceholder.classList.add('hidden');
                };

                reader.readAsDataURL(file);
            });
        });
    </script>
</x-app-layout>
