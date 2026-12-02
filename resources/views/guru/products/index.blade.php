@php
    $cards = [
        ['label' => 'Total Produk', 'value' => $summary->total ?? 0, 'note' => 'Semua produk terdaftar', 'label_c' => 'text-gray-600', 'icon' => 'bg-gray-100 text-gray-500'],
        ['label' => 'Aktif', 'value' => $summary->active ?? 0, 'note' => 'Tampil dan bisa dipesan', 'label_c' => 'text-emerald-700', 'icon' => 'bg-emerald-50 text-emerald-600'],
        ['label' => 'Tidak Aktif', 'value' => $summary->inactive ?? 0, 'note' => 'Disembunyikan sementara', 'label_c' => 'text-gray-600', 'icon' => 'bg-gray-100 text-gray-500'],
        ['label' => 'Stok Menipis', 'value' => $summary->low ?? 0, 'note' => 'Sisa 1 - 10 unit', 'label_c' => 'text-amber-700', 'icon' => 'bg-amber-50 text-amber-600'],
        ['label' => 'Stok Habis', 'value' => $summary->out_of_stock ?? 0, 'note' => 'Perlu produksi ulang', 'label_c' => 'text-red-600', 'icon' => 'bg-red-50 text-red-600'],
    ];

    $selectClass = 'rounded-lg border-gray-200 py-2 pr-9 pl-3 text-sm text-gray-700 focus:border-emerald-600 focus:ring-emerald-600';
@endphp

<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-start justify-between gap-4">
            <div>
            </div>

            <a href="{{ route('guru.products.create') }}"
                class="inline-flex items-center gap-2 rounded-lg bg-emerald-800 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-emerald-900 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-emerald-800">
                <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                    stroke-linecap="round">
                    <path d="M12 5v14M5 12h14" />
                </svg>
                Tambah Produk
            </a>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="mx-auto max-w-7xl space-y-5 px-4 sm:px-6 lg:px-8">

            @if (session('success'))
                <div class="rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">
                    {{ session('success') }}
                </div>
            @endif

            {{-- Kartu ringkasan --}}
            <div class="grid grid-cols-2 gap-3 md:grid-cols-3 xl:grid-cols-5">
                @foreach ($cards as $c)
                    <div class="rounded-xl border border-gray-200 bg-white p-4 shadow-sm">
                        <div class="flex items-start justify-between gap-2">
                            <p class="text-xs font-medium {{ $c['label_c'] }}">{{ $c['label'] }}</p>
                            <span class="grid size-7 shrink-0 place-items-center rounded-lg {{ $c['icon'] }}">
                                <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M21 8l-9-5-9 5 9 5 9-5z" />
                                    <path d="M3 8v8l9 5 9-5V8" />
                                </svg>
                            </span>
                        </div>
                        <p class="mt-2 text-3xl font-semibold tracking-tight text-gray-900">{{ number_format($c['value']) }}
                        </p>
                        <p class="mt-1 text-xs text-gray-500">{{ $c['note'] }}</p>
                    </div>
                @endforeach
            </div>

            {{-- Filter --}}
            <form method="GET" class="rounded-xl border border-gray-200 bg-white p-4 shadow-sm">
                <div class="flex flex-wrap items-center gap-3">
                    <div class="relative min-w-64 flex-1">
                        <svg class="pointer-events-none absolute top-1/2 left-3 size-4 -translate-y-1/2 text-gray-400"
                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                            stroke-linecap="round">
                            <circle cx="11" cy="11" r="7" />
                            <path d="M20 20l-3.5-3.5" />
                        </svg>
                        <input type="search" name="q" value="{{ request('q') }}"
                            placeholder="Cari nama atau deskripsi produk..."
                            class="w-full rounded-lg border-gray-200 bg-gray-50 py-2 pr-3 pl-9 text-sm text-gray-800 placeholder:text-gray-400 focus:border-emerald-600 focus:ring-emerald-600">
                    </div>

                    <select name="status" class="{{ $selectClass }}">
                        <option value="">Semua Status</option>
                        <option value="active" @selected(request('status') === 'active')>Aktif</option>
                        <option value="inactive" @selected(request('status') === 'inactive')>Tidak Aktif</option>
                    </select>

                    <select name="stok" class="{{ $selectClass }}">
                        <option value="">Semua Stok</option>
                        <option value="menipis" @selected(request('stok') === 'menipis')>Stok Menipis</option>
                        <option value="habis" @selected(request('stok') === 'habis')>Stok Habis</option>
                    </select>

                    <select name="per_page" class="{{ $selectClass }}">
                        @foreach ([10, 25, 50] as $n)
                            <option value="{{ $n }}" @selected((int) request('per_page', 10) === $n)>{{ $n }} baris</option>
                        @endforeach
                    </select>

                    <button type="submit"
                        class="rounded-lg bg-emerald-800 px-4 py-2 text-sm font-medium text-white hover:bg-emerald-900">
                        Terapkan
                    </button>

                    <a href="{{ route('guru.products.index') }}" title="Reset filter" aria-label="Reset filter"
                        class="grid size-9 place-items-center rounded-lg border border-gray-200 text-gray-500 hover:bg-gray-50">
                        <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round">
                            <path d="M3 12a9 9 0 109-9 9 9 0 00-6.4 2.6L3 8" />
                            <path d="M3 3v5h5" />
                        </svg>
                    </a>
                </div>
            </form>

            {{-- Tabel --}}
            <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
                <div class="overflow-x-auto">
                    <table class="w-full min-w-200 text-left text-sm">
                        <thead class="border-b border-gray-200 bg-gray-50 text-xs font-semibold text-gray-600">
                            <tr>
                                <th class="w-10 px-4 py-3"><input type="checkbox"
                                        class="rounded border-gray-300 text-emerald-700 focus:ring-emerald-600"
                                        aria-label="Pilih semua"></th>
                                <th class="px-3 py-3">No</th>
                                <th class="px-3 py-3">Produk</th>
                                <th class="px-3 py-3">Harga</th>
                                <th class="px-3 py-3">Stok</th>
                                <th class="px-3 py-3">Status</th>
                                <th class="px-3 py-3 text-right">Aksi</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-100">
                            @forelse ($products as $product)
                                <tr class="hover:bg-gray-50/70">
                                    <td class="px-4 py-4"><input type="checkbox"
                                            class="rounded border-gray-300 text-emerald-700 focus:ring-emerald-600"
                                            aria-label="Pilih {{ $product->name }}"></td>

                                    <td class="px-3 py-4 text-gray-500">
                                        {{ str_pad($products->firstItem() + $loop->index, 2, '0', STR_PAD_LEFT) }}
                                    </td>

                                    <td class="px-3 py-4">
                                        <div class="flex items-center gap-3">
                                            @if ($product->image)
                                                <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}"
                                                    class="size-11 shrink-0 rounded-lg border border-gray-200 object-cover">
                                            @else
                                                <span
                                                    class="grid size-11 shrink-0 place-items-center rounded-lg bg-gray-100 text-gray-400">
                                                    <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                        stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                                        <rect x="3" y="3" width="18" height="18" rx="3" />
                                                        <circle cx="9" cy="9" r="1.5" />
                                                        <path d="M21 15l-5-5L5 21" />
                                                    </svg>
                                                </span>
                                            @endif

                                            <div class="min-w-0">
                                                <a href="{{ route('guru.products.show', $product) }}"
                                                    class="font-semibold text-gray-900 hover:text-emerald-700">
                                                    {{ $product->name }}
                                                </a>
                                                @if ($product->description)
                                                    <div class="mt-0.5 max-w-xs truncate text-xs text-gray-500">
                                                        {{ Str::limit($product->description, 60) }}
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                    </td>

                                    <td class="px-3 py-4 whitespace-nowrap font-medium text-gray-800">
                                        Rp {{ number_format($product->price, 0, ',', '.') }}
                                    </td>

                                    <td class="px-3 py-4 whitespace-nowrap">
                                        @if ($product->stock === 0)
                                            <span class="font-semibold text-red-600">Habis</span>
                                        @elseif ($product->stock <= 10)
                                            <span class="font-semibold text-amber-600">{{ $product->stock }}</span>
                                            <span class="text-xs text-amber-600">menipis</span>
                                        @else
                                            <span class="font-semibold text-gray-900">{{ $product->stock }}</span>
                                        @endif
                                    </td>

                                    <td class="px-3 py-4">
                                        @if ($product->status === 'active')
                                            <span
                                                class="rounded-md bg-emerald-50 px-2.5 py-1 text-xs font-medium text-emerald-700 ring-1 ring-emerald-200 ring-inset">Aktif</span>
                                        @else
                                            <span
                                                class="rounded-md bg-gray-100 px-2.5 py-1 text-xs font-medium text-gray-600 ring-1 ring-gray-200 ring-inset">Tidak
                                                Aktif</span>
                                        @endif
                                    </td>

                                    <td class="px-3 py-4">
                                        <div class="flex justify-end gap-2">
                                            <a href="{{ route('guru.products.show', $product) }}"
                                                class="rounded-lg border border-gray-200 px-3 py-1.5 text-xs font-medium text-gray-600 hover:bg-gray-50">Detail</a>
                                            <a href="{{ route('guru.products.edit', $product) }}"
                                                class="rounded-lg bg-emerald-50 px-3 py-1.5 text-xs font-medium text-emerald-700 hover:bg-emerald-100">Edit</a>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="px-6 py-14 text-center">
                                        @if (request()->hasAny(['q', 'status', 'stok']))
                                            <p class="font-medium text-gray-700">Tidak ada produk yang cocok.</p>
                                            <p class="mt-1 text-sm text-gray-500">
                                                Ubah kata kunci atau <a href="{{ route('guru.products.index') }}"
                                                    class="font-medium text-emerald-700 hover:underline">reset filter</a>.
                                            </p>
                                        @else
                                            <p class="font-medium text-gray-700">Belum ada data produk.</p>
                                            <p class="mt-1 text-sm text-gray-500">
                                                Tambahkan produk melalui tombol <span class="font-medium">Tambah Produk</span>.
                                            </p>
                                        @endif
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div
                    class="flex flex-wrap items-center justify-between gap-3 border-t border-gray-200 px-4 py-3 text-xs text-gray-600">
                    <span>
                        @if ($products->count())
                            Menampilkan <b>{{ $products->firstItem() }} - {{ $products->lastItem() }}</b> dari
                            <b>{{ $products->total() }}</b> produk
                        @else
                            Tidak ada data
                        @endif
                    </span>

                    @if ($products->hasPages())
                        {{ $products->links() }}
                    @endif
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
