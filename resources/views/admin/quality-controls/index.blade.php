
@extends('admin.layouts.app')

@section('content')
    <div class="space-y-6">
        {{-- HEADER --}}
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Quality Control</h1>
                <p class="mt-1 text-sm text-gray-500">
                    Pantau hasil pemeriksaan kualitas produksi dan revisi siswa TEFA.
                </p>
            </div>
        </div>

        {{-- NOTIFIKASI --}}
        @if (session('success'))
            <div class="rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
                {{ session('success') }}
            </div>
        @endif

        {{-- FILTER DAN PENCARIAN --}}
        <div class="rounded-xl border border-gray-200 bg-white p-4 shadow-sm">
            <form action="{{ route('admin.quality-controls.index') }}" method="GET"
                class="flex flex-col gap-3 sm:flex-row">

                <input
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Cari nama produk atau pemeriksa..."
                    class="w-full rounded-lg border border-gray-300 px-4 py-2 text-sm focus:border-green-600 focus:outline-none focus:ring-1 focus:ring-green-600"
                >

                <select
                    name="status"
                    class="rounded-lg border border-gray-300 px-4 py-2 text-sm focus:border-green-600 focus:outline-none focus:ring-1 focus:ring-green-600"
                >
                    <option value="">Semua Status</option>
                    <option value="pending" @selected(request('status') === 'pending')>
                        Menunggu Pemeriksaan
                    </option>
                    <option value="passed" @selected(request('status') === 'passed')>
                        Lulus
                    </option>
                    <option value="revision" @selected(request('status') === 'revision')>
                        Perlu Revisi
                    </option>
                </select>

                <button
                    type="submit"
                    class="rounded-lg bg-gray-800 px-5 py-2 text-sm font-semibold text-white hover:bg-gray-900"
                >
                    Cari
                </button>

                <a
                    href="{{ route('admin.quality-controls.index') }}"
                    class="rounded-lg border border-gray-300 px-5 py-2 text-center text-sm font-medium text-gray-600 hover:bg-gray-50"
                >
                    Reset
                </a>
            </form>
        </div>

        {{-- TABEL QUALITY CONTROL --}}
        <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-gray-50 text-xs uppercase text-gray-500">
                        <tr>
                            <th class="px-5 py-4">No.</th>
                            <th class="px-5 py-4">Produk</th>
                            <th class="px-5 py-4">Siswa</th>
                            <th class="px-5 py-4">Pemeriksa</th>
                            <th class="px-5 py-4">Catatan QC</th>
                            <th class="px-5 py-4">Tanggal Pemeriksaan</th>
                            <th class="px-5 py-4">Status</th>
                            <th class="px-5 py-4 text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-100">
                        @forelse ($qualityControls as $qc)
                            <tr class="hover:bg-gray-50">
                                {{-- NOMOR --}}
                                <td class="px-5 py-4 text-gray-500">
                                    {{ $qualityControls->firstItem() + $loop->index }}
                                </td>

                                {{-- PRODUK --}}
                                <td class="px-5 py-4">
                                    <p class="font-semibold text-gray-800">
                                        {{ $qc->production?->product?->name ?? 'Produk tidak tersedia' }}
                                    </p>
                                    <p class="mt-1 text-xs text-gray-500">
                                        Produksi #{{ $qc->production_id }}
                                    </p>
                                </td>

                                {{-- SISWA --}}
                                <td class="px-5 py-4">
                                    <p class="font-semibold text-gray-800">
                                        {{ $qc->productionStudent?->student?->name ?? 'Belum terhubung' }}
                                    </p>
                                    <p class="mt-1 text-xs text-gray-500">
                                        {{ $qc->productionStudent?->task ?? 'Tugas tidak tersedia' }}
                                    </p>
                                </td>

                                {{-- PEMERIKSA --}}
                                <td class="px-5 py-4 text-gray-600">
                                    {{ $qc->checkedBy?->name ?? 'Tidak diketahui' }}
                                </td>

                                {{-- CATATAN QC --}}
                                <td class="px-5 py-4">
                                    <p class="max-w-xs whitespace-pre-line text-xs leading-5 text-gray-600">
                                        {{ $qc->notes ?: 'Tidak ada catatan.' }}
                                    </p>
                                </td>

                                {{-- TANGGAL --}}
                                <td class="px-5 py-4 text-gray-600">
                                    {{ $qc->checked_at?->format('d M Y, H:i') ?? '-' }}
                                </td>

                                {{-- STATUS --}}
                                <td class="px-5 py-4">
                                    @if ($qc->status === 'passed')
                                        <span class="inline-flex rounded-full bg-green-100 px-3 py-1 text-xs font-semibold text-green-700">
                                            Lulus
                                        </span>
                                    @elseif ($qc->status === 'revision')
                                        <span class="inline-flex rounded-full bg-yellow-100 px-3 py-1 text-xs font-semibold text-yellow-700">
                                            Perlu Revisi
                                        </span>
                                    @else
                                        <span class="inline-flex rounded-full bg-gray-100 px-3 py-1 text-xs font-semibold text-gray-600">
                                            Menunggu
                                        </span>
                                    @endif
                                </td>

                                {{-- AKSI: HANYA DETAIL --}}
                                <td class="px-5 py-4 text-center">
                                    <a
                                        href="{{ route('admin.quality-controls.show', $qc) }}"
                                        class="font-semibold text-blue-600 hover:text-blue-800"
                                    >
                                        Detail
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="px-5 py-12 text-center">
                                    <p class="font-medium text-gray-600">
                                        Belum ada data Quality Control.
                                    </p>
                                    <p class="mt-1 text-sm text-gray-400">
                                        Data pemeriksaan dari guru akan ditampilkan di sini.
                                    </p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- PAGINATION --}}
            @if ($qualityControls->hasPages())
                <div class="border-t border-gray-200 px-5 py-4">
                    {{ $qualityControls->links() }}
                </div>
            @endif
        </div>
    </div>
@endsection
