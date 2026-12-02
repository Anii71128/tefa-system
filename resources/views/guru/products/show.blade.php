<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>

            </div>

            <a href="{{ route('guru.products.index') }}"
                class="inline-flex items-center gap-2 self-start rounded-lg border border-gray-200 bg-white px-4 py-2.5 text-sm font-semibold text-gray-600 transition hover:bg-gray-50">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                </svg>
                Kembali
            </a>
        </div>
    </x-slot>

    @php
        $isActive = $product->status === 'active';
    @endphp

    <div class="min-h-screen py-7">
        <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">

            {{-- Ringkasan Produk --}}
            <div
                class="mb-6 flex flex-col gap-4 rounded-2xl border border-[#E5ECE7] bg-white p-5 shadow-sm sm:flex-row sm:items-center sm:justify-between sm:p-6">
                <div class="flex items-center gap-4">
                    <div
                        class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-[#EAF4EE] text-[#25764C]">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                        </svg>
                    </div>

                    <div>
                        <p class="text-xs font-medium uppercase tracking-wider text-gray-400">
                            Informasi Produk
                        </p>
                        <h3 class="mt-1 text-lg font-bold text-[#202532]">
                            {{ $product->name }}
                        </h3>
                    </div>
                </div>

                <div>
                    @if ($isActive)
                        <span
                            class="inline-flex items-center gap-2 rounded-full bg-green-50 px-3.5 py-2 text-xs font-semibold text-green-700 ring-1 ring-inset ring-green-200">
                            <span class="h-2 w-2 rounded-full bg-green-500"></span>
                            Produk Aktif
                        </span>
                    @else
                        <span
                            class="inline-flex items-center gap-2 rounded-full bg-gray-100 px-3.5 py-2 text-xs font-semibold text-gray-600 ring-1 ring-inset ring-gray-200">
                            <span class="h-2 w-2 rounded-full bg-gray-400"></span>
                            Tidak Aktif
                        </span>
                    @endif
                </div>
            </div>

            {{-- Konten Detail --}}
            <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">

                <div class="flex flex-col lg:flex-row">

                    {{-- Gambar Produk --}}
                    <div class="w-full bg-[#F8FAF9] p-5 sm:p-7 lg:w-[42%]">
                        <div class="mb-4 flex items-center gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-[#25764C]" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M4 6h16v12H4z" />
                            </svg>

                            <h4 class="text-sm font-bold text-[#202532]">
                                Gambar Produk
                            </h4>
                        </div>

                        <div
                            class="flex min-h-[280px] items-center justify-center overflow-hidden rounded-xl border border-gray-200 bg-white sm:min-h-[360px]">
                            @if ($product->image)
                                <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}"
                                    class="h-full max-h-[420px] w-full object-contain">
                            @else
                                <div class="flex flex-col items-center gap-3 py-16 text-center">
                                    <div
                                        class="flex h-16 w-16 items-center justify-center rounded-2xl bg-gray-100 text-gray-400">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none"
                                            viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M4 6h16v12H4z" />
                                        </svg>
                                    </div>

                                    <div>
                                        <p class="text-sm font-semibold text-gray-500">
                                            Belum Ada Gambar
                                        </p>
                                        <p class="mt-1 text-xs text-gray-400">
                                            Gambar produk belum tersedia.
                                        </p>
                                    </div>
                                </div>
                            @endif
                        </div>

                        <p class="mt-3 text-xs leading-5 text-gray-400">
                            Gambar yang ditampilkan merupakan dokumentasi produk Teaching Factory.
                        </p>
                    </div>

                    {{-- Informasi Produk --}}
                    <div class="flex-1 p-5 sm:p-7 lg:p-8">

                        <div class="border-b border-gray-100 pb-5">
                            <p class="text-xs font-semibold uppercase tracking-wider text-[#25764C]">
                                Detail Informasi
                            </p>

                            <h3 class="mt-2 text-2xl font-bold tracking-tight text-[#202532] sm:text-3xl">
                                {{ $product->name }}
                            </h3>

                            <p class="mt-3 text-sm leading-7 text-gray-500">
                                {{ $product->description ?: 'Belum ada deskripsi untuk produk ini.' }}
                            </p>
                        </div>

                        {{-- Harga dan Stok --}}
                        <div class="mt-6 flex flex-col gap-4 sm:flex-row">

                            <div class="flex-1 rounded-xl border border-[#E5ECE7] bg-[#F8FBF9] p-5">
                                <div class="flex items-center gap-2 text-gray-400">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
                                        viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8V6m0 2v8m0 0v2m0-2c-1.657 0-3-.895-3-2m6 0c0 1.105-1.343 2-3 2" />
                                    </svg>
                                    <span class="text-xs font-semibold uppercase tracking-wide">
                                        Harga Produk
                                    </span>
                                </div>

                                <p class="mt-3 text-2xl font-bold text-[#25764C]">
                                    Rp {{ number_format($product->price, 0, ',', '.') }}
                                </p>
                            </div>

                            <div class="flex-1 rounded-xl border border-gray-200 bg-white p-5">
                                <div class="flex items-center gap-2 text-gray-400">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
                                        viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                                    </svg>
                                    <span class="text-xs font-semibold uppercase tracking-wide">
                                        Stok Tersedia
                                    </span>
                                </div>

                                <p class="mt-3 text-2xl font-bold text-[#202532]">
                                    {{ number_format($product->stock, 0, ',', '.') }}
                                    <span class="text-sm font-medium text-gray-400">Unit</span>
                                </p>
                            </div>

                        </div>

                        {{-- Status Produk --}}
                        <div class="mt-6 rounded-xl border border-gray-100 p-5">
                            <div class="flex items-center justify-between gap-4">
                                <div class="flex items-center gap-3">
                                    <div
                                        class="flex h-10 w-10 items-center justify-center rounded-lg {{ $isActive ? 'bg-green-50 text-green-600' : 'bg-gray-100 text-gray-500' }}">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
                                            viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 3c-2.755 0-5.293.933-7.312 2.502A11.955 11.955 0 004 12c0 3.042 1.135 5.82 3 7.938" />
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M20 12a8 8 0 11-16 0 8 8 0 0116 0z" />
                                        </svg>
                                    </div>

                                    <div>
                                        <p class="text-sm font-semibold text-[#202532]">
                                            Status Produk
                                        </p>
                                        <p class="mt-0.5 text-xs text-gray-400">
                                            Ketersediaan produk pada sistem.
                                        </p>
                                    </div>
                                </div>

                                @if ($isActive)
                                    <span class="rounded-full bg-green-50 px-3 py-1.5 text-xs font-semibold text-green-700">
                                        Aktif
                                    </span>
                                @else
                                    <span class="rounded-full bg-gray-100 px-3 py-1.5 text-xs font-semibold text-gray-600">
                                        Tidak Aktif
                                    </span>
                                @endif
                            </div>
                        </div>

                    </div>
                </div>

                {{-- Footer Aksi --}}
                <div
                    class="flex flex-col gap-3 border-t border-gray-100 bg-gray-50/70 px-5 py-5 sm:flex-row sm:items-center sm:justify-between sm:px-7">
                    <p class="text-xs text-gray-400">
                        Pastikan informasi produk sudah sesuai sebelum melakukan perubahan.
                    </p>

                    <div class="flex flex-col gap-2 sm:flex-row">

                        <a href="{{ route('guru.products.index') }}"
                            class="inline-flex items-center justify-center gap-2 rounded-lg border border-gray-200 bg-white px-4 py-2.5 text-sm font-semibold text-gray-600 transition hover:bg-gray-100">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                            </svg>
                            Kembali
                        </a>

                        <a href="{{ route('guru.products.edit', $product) }}"
                            class="inline-flex items-center justify-center gap-2 rounded-lg bg-[#25764C] px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-[#1F6040]">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                            </svg>
                            Edit Produk
                        </a>

                        <form action="{{ route('guru.products.destroy', $product) }}" method="POST"
                            onsubmit="return confirm('Apakah kamu yakin ingin menghapus produk ini?')">
                            @csrf
                            @method('DELETE')

                            <button type="submit"
                                class="inline-flex w-full items-center justify-center gap-2 rounded-lg border border-red-200 bg-white px-4 py-2.5 text-sm font-semibold text-red-600 transition hover:bg-red-50">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6M9 7V4a1 1 0 011-1h4a1 1 0 011 1v3m-9 0h14" />
                                </svg>
                                Hapus Produk
                            </button>
                        </form>

                    </div>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
