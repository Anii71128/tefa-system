<x-app-layout>
    <div class="min-h-screen p-6">

        {{-- Header --}}
        <div class="mb-6">
            <div class="mb-3 flex items-center gap-2 text-sm">
                <a href="{{ route('guru.quality-controls.index') }}"
                    class="text-gray-400 transition hover:text-[#25764C]">
                    Quality Control
                </a>

                <svg class="h-4 w-4 text-gray-400" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="1.8">
                    <path d="m9 18 6-6-6-6" stroke-linecap="round" stroke-linejoin="round" />
                </svg>

                <span class="font-medium text-[#25764C]">Edit QC</span>
            </div>

            <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
                <div>
                    <div class="flex items-center gap-3">
                        <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-[#E8F3EC] text-[#25764C]">
                            <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="1.8">
                                <path d="M12 3 4.5 6v5.5c0 4.5 3.2 7.7 7.5 9.5 4.3-1.8 7.5-5 7.5-9.5V6L12 3Z"
                                    stroke-linejoin="round" />
                                <path d="m9 12 2 2 4-4" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </div>

                        <div>
                            <h1 class="text-2xl font-bold tracking-tight text-gray-900">
                                Edit Quality Control
                            </h1>
                            <p class="mt-1 text-sm text-gray-500">
                                Perbarui hasil pemeriksaan kualitas produksi.
                            </p>
                        </div>
                    </div>
                </div>

                <a href="{{ route('guru.quality-controls.show', $qualityControl) }}"
                    class="inline-flex items-center justify-center gap-2 rounded-lg border border-gray-200 bg-white px-4 py-2.5 text-sm font-medium text-gray-600 shadow-sm transition hover:bg-gray-50">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path d="m15 18-6-6 6-6" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                    Kembali ke Detail
                </a>
            </div>
        </div>

        {{-- Informasi QC --}}
        <div class="mb-6 overflow-hidden rounded-xl border border-[#DCE9E0] bg-white shadow-sm">
            <div class="flex flex-col gap-3 p-5 sm:flex-row sm:items-center sm:justify-between">
                <div class="flex items-start gap-3">
                    <div
                        class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-[#E8F3EC] text-[#25764C]">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <path
                                d="M12 8v4m0 4h.01M10.3 3.8 2.8 17a2 2 0 0 0 1.7 3h15a2 2 0 0 0 1.7-3l-7.5-13.2a2 2 0 0 0-3.4 0Z"
                                stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                    </div>

                    <div>
                        <h3 class="text-sm font-semibold text-gray-900">
                            Perubahan Data Pemeriksaan
                        </h3>
                        <p class="mt-1 text-xs leading-relaxed text-gray-500">
                            Pastikan produksi, siswa, dan hasil pemeriksaan sudah sesuai
                            sebelum menyimpan perubahan.
                        </p>
                    </div>
                </div>

                <div
                    class="flex items-center gap-2 self-start rounded-full bg-[#F0F7F2] px-3 py-1.5 text-xs font-medium text-[#25764C] sm:self-center">
                    <span class="h-1.5 w-1.5 rounded-full bg-[#25764C]"></span>
                    Edit Pemeriksaan
                </div>
            </div>
        </div>

        {{-- Form dan Ringkasan --}}
        <div class="grid grid-cols-1 items-start gap-6 xl:grid-cols-3">

            {{-- Form Utama --}}
            <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm xl:col-span-2">

                <div class="border-b border-gray-100 px-6 py-5">
                    <h2 class="text-base font-semibold text-gray-900">
                        Form Edit Quality Control
                    </h2>
                    <p class="mt-1 text-xs text-gray-500">
                        Lengkapi informasi pemeriksaan di bawah ini.
                    </p>
                </div>

                <form action="{{ route('guru.quality-controls.update', $qualityControl) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="space-y-6 p-6">

                        {{-- Produksi --}}
                        <div>
                            <label for="production_id" class="mb-2 block text-sm font-semibold text-gray-700">
                                Produksi <span class="text-red-500">*</span>
                            </label>

                            <div class="relative">
                                <select name="production_id" id="production_id" required
                                    class="w-full appearance-none rounded-lg border border-gray-300 bg-white px-4 py-3 pr-10 text-sm text-gray-700 outline-none transition focus:border-[#25764C] focus:ring-2 focus:ring-[#25764C]/10">
                                    <option value="">Pilih Produksi</option>

                                    @foreach ($productions as $production)
                                        <option value="{{ $production->id }}" @selected(old('production_id', $qualityControl->production_id) == $production->id)>
                                            Produksi #{{ $production->id }}
                                            - {{ $production->product->name ?? 'Produk' }}
                                        </option>
                                    @endforeach
                                </select>

                                <svg class="pointer-events-none absolute right-4 top-1/2 h-4 w-4 -translate-y-1/2 text-gray-400"
                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="m7 10 5 5 5-5" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                            </div>

                            @error('production_id')
                                <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Siswa --}}
                        <div>
                            <label for="production_student_id" class="mb-2 block text-sm font-semibold text-gray-700">
                                Siswa yang Diperiksa
                                <span class="text-red-500">*</span>
                            </label>

                            <div class="relative">
                                <select name="production_student_id" id="production_student_id"
                                    data-selected="{{ old('production_student_id', $qualityControl->production_student_id) }}"
                                    required
                                    class="w-full appearance-none rounded-lg border border-gray-300 bg-white px-4 py-3 pr-10 text-sm text-gray-700 outline-none transition focus:border-[#25764C] focus:ring-2 focus:ring-[#25764C]/10 disabled:cursor-not-allowed disabled:bg-gray-100 disabled:text-gray-400">
                                    <option value="">Pilih produksi terlebih dahulu</option>
                                </select>

                                <svg class="pointer-events-none absolute right-4 top-1/2 h-4 w-4 -translate-y-1/2 text-gray-400"
                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="m7 10 5 5 5-5" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                            </div>

                            @error('production_student_id')
                                <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                            @enderror

                            <p class="mt-1.5 text-xs text-gray-400">
                                Pilihan siswa akan menyesuaikan penugasan pada produksi terpilih.
                            </p>
                        </div>

                        <div class="border-t border-gray-100"></div>

                        {{-- Status --}}
                        <div>
                            <label for="status" class="mb-2 block text-sm font-semibold text-gray-700">
                                Status Quality Control
                                <span class="text-red-500">*</span>
                            </label>

                            <div class="relative">
                                <select name="status" id="status" required
                                    class="w-full appearance-none rounded-lg border border-gray-300 bg-white px-4 py-3 pr-10 text-sm text-gray-700 outline-none transition focus:border-[#25764C] focus:ring-2 focus:ring-[#25764C]/10">
                                    <option value="pending" @selected(old('status', $qualityControl->status) === 'pending')>
                                        Pending
                                    </option>

                                    <option value="passed" @selected(old('status', $qualityControl->status) === 'passed')>
                                        Lulus
                                    </option>

                                    <option value="revision" @selected(old('status', $qualityControl->status) === 'revision')>
                                        Revisi
                                    </option>
                                </select>

                                <svg class="pointer-events-none absolute right-4 top-1/2 h-4 w-4 -translate-y-1/2 text-gray-400"
                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="m7 10 5 5 5-5" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                            </div>

                            @error('status')
                                <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                            @enderror

                            <p class="mt-2 text-xs text-gray-400">
                                Pilih hasil pemeriksaan sesuai kondisi hasil produksi.
                            </p>
                        </div>

                        {{-- Catatan --}}
                        <div>
                            <label for="notes" class="mb-2 block text-sm font-semibold text-gray-700">
                                Catatan Pemeriksaan
                            </label>

                            <textarea name="notes" id="notes" rows="5"
                                class="w-full resize-y rounded-lg border border-gray-300 px-4 py-3 text-sm text-gray-700 outline-none transition placeholder:text-gray-400 focus:border-[#25764C] focus:ring-2 focus:ring-[#25764C]/10"
                                placeholder="Masukkan catatan hasil pemeriksaan atau bagian yang perlu diperbaiki...">{{ old('notes', $qualityControl->notes) }}</textarea>

                            @error('notes')
                                <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Waktu Pemeriksaan --}}
                        <div>
                            <label for="checked_at" class="mb-2 block text-sm font-semibold text-gray-700">
                                Waktu Pemeriksaan
                            </label>

                            <input type="datetime-local" name="checked_at" id="checked_at"
                                value="{{ old('checked_at', $qualityControl->checked_at?->format('Y-m-d\TH:i')) }}"
                                class="w-full rounded-lg border border-gray-300 bg-white px-4 py-3 text-sm text-gray-700 outline-none transition focus:border-[#25764C] focus:ring-2 focus:ring-[#25764C]/10">

                            @error('checked_at')
                                <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                    </div>

                    {{-- Footer --}}
                    <div
                        class="flex flex-col-reverse gap-3 border-t border-gray-100 bg-gray-50/70 px-6 py-4 sm:flex-row sm:items-center sm:justify-between">
                        <p class="text-xs text-gray-400">
                            <span class="text-red-500">*</span>
                            Wajib diisi
                        </p>

                        <div class="flex items-center justify-end gap-3">
                            <a href="{{ route('guru.quality-controls.show', $qualityControl) }}"
                                class="rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm font-medium text-gray-600 transition hover:bg-gray-100">
                                Batal
                            </a>

                            <button type="submit"
                                class="inline-flex items-center justify-center gap-2 rounded-lg bg-[#25764C] px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-[#1e633f] focus:outline-none focus:ring-2 focus:ring-[#25764C]/30 focus:ring-offset-2">
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="2">
                                    <path d="m5 12 4 4L19 6" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                                Simpan Perubahan
                            </button>
                        </div>
                    </div>
                </form>
            </div>

            {{-- Panel Samping --}}
            <div class="space-y-5">

                {{-- Ringkasan --}}
                <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
                    <div class="border-b border-gray-100 px-5 py-4">
                        <h3 class="text-sm font-semibold text-gray-900">
                            Ringkasan Pemeriksaan
                        </h3>
                        <p class="mt-1 text-xs text-gray-400">
                            Data QC yang sedang diedit
                        </p>
                    </div>

                    <div class="space-y-4 p-5">
                        <div>
                            <p class="text-xs text-gray-400">Nomor QC</p>
                            <p class="mt-1 text-sm font-semibold text-gray-800">
                                QC-{{ str_pad($qualityControl->id, 4, '0', STR_PAD_LEFT) }}
                            </p>
                        </div>

                        <div class="border-t border-gray-100"></div>

                        <div>
                            <p class="text-xs text-gray-400">Produksi</p>
                            <p class="mt-1 text-sm font-medium text-gray-800">
                                Produksi #{{ $qualityControl->production_id }}
                            </p>
                        </div>

                        <div>
                            <p class="text-xs text-gray-400">Status Saat Ini</p>
                            <div class="mt-2">
                                @if ($qualityControl->status === 'pending')
                                    <span
                                        class="inline-flex items-center gap-1.5 rounded-full bg-blue-50 px-3 py-1.5 text-xs font-medium text-blue-700">
                                        <span class="h-1.5 w-1.5 rounded-full bg-blue-500"></span>
                                        Pending
                                    </span>
                                @elseif ($qualityControl->status === 'passed')
                                    <span
                                        class="inline-flex items-center gap-1.5 rounded-full bg-green-50 px-3 py-1.5 text-xs font-medium text-green-700">
                                        <span class="h-1.5 w-1.5 rounded-full bg-green-500"></span>
                                        Lulus
                                    </span>
                                @else
                                    <span
                                        class="inline-flex items-center gap-1.5 rounded-full bg-red-50 px-3 py-1.5 text-xs font-medium text-red-700">
                                        <span class="h-1.5 w-1.5 rounded-full bg-red-500"></span>
                                        Revisi
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="border-t border-gray-100"></div>

                        <div>
                            <p class="text-xs text-gray-400">Waktu Pemeriksaan</p>
                            <p class="mt-1 text-sm font-medium text-gray-800">
                                {{ $qualityControl->checked_at?->format('d M Y, H:i') ?? 'Belum ditentukan' }}
                            </p>
                        </div>

                        <div>
                            <p class="text-xs text-gray-400">Pemeriksa</p>
                            <p class="mt-1 text-sm font-medium text-gray-800">
                                {{ $qualityControl->checkedBy->name ?? '-' }}
                            </p>
                        </div>
                    </div>
                </div>

                {{-- Panduan --}}
                <div class="rounded-xl border border-[#DCE9E0] bg-[#F0F7F2] p-5">
                    <div class="flex items-center gap-2">
                        <svg class="h-5 w-5 text-[#25764C]" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="1.8">
                            <circle cx="12" cy="12" r="9" />
                            <path d="M12 11v5m0-8h.01" stroke-linecap="round" />
                        </svg>

                        <h3 class="text-sm font-semibold text-[#205C3C]">
                            Panduan Pemeriksaan
                        </h3>
                    </div>

                    <ul class="mt-3 space-y-2.5 text-xs leading-relaxed text-gray-600">
                        <li class="flex gap-2">
                            <span class="mt-1 h-1.5 w-1.5 shrink-0 rounded-full bg-[#25764C]"></span>
                            Pastikan produksi yang dipilih sudah benar.
                        </li>
                        <li class="flex gap-2">
                            <span class="mt-1 h-1.5 w-1.5 shrink-0 rounded-full bg-[#25764C]"></span>
                            Pilih siswa sesuai penugasan produksi.
                        </li>
                        <li class="flex gap-2">
                            <span class="mt-1 h-1.5 w-1.5 shrink-0 rounded-full bg-[#25764C]"></span>
                            Berikan catatan yang jelas jika hasil memerlukan revisi.
                        </li>
                    </ul>
                </div>

            </div>
        </div>
    </div>

    {{-- Data produksi dan siswa dari Laravel --}}
    @php
        $productionData = $productions->map(function ($production) {
            return [
                'id' => $production->id,
                'students' => $production->productionStudents->map(function ($assignment) {
                    return [
                        'id' => $assignment->id,
                        'name' => $assignment->student->name ?? 'Siswa',
                        'task' => $assignment->task,
                    ];
                })->values(),
            ];
        })->values();
    @endphp

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const productions = {{ Illuminate\Support\Js::from($productionData) }};

            const productionSelect = document.getElementById('production_id');
            const studentSelect = document.getElementById('production_student_id');

            if (!productionSelect || !studentSelect) {
                return;
            }

            function updateStudents() {
                const productionId = productionSelect.value;
                const selectedStudentId = studentSelect.dataset.selected || '';

                const production = productions.find(function (item) {
                    return String(item.id) === String(productionId);
                });

                studentSelect.innerHTML = '';

                if (!production || production.students.length === 0) {
                    studentSelect.disabled = true;

                    const option = document.createElement('option');
                    option.value = '';
                    option.textContent = production
                        ? 'Belum ada siswa yang ditugaskan'
                        : 'Pilih produksi terlebih dahulu';

                    studentSelect.appendChild(option);
                    return;
                }

                studentSelect.disabled = false;

                const placeholder = document.createElement('option');
                placeholder.value = '';
                placeholder.textContent = 'Pilih siswa / tugas';
                studentSelect.appendChild(placeholder);

                production.students.forEach(function (student) {
                    const option = document.createElement('option');

                    option.value = student.id;
                    option.textContent = student.name + ' - ' + student.task;

                    if (String(student.id) === String(selectedStudentId)) {
                        option.selected = true;
                    }

                    studentSelect.appendChild(option);
                });
            }

            productionSelect.addEventListener('change', function () {
                studentSelect.dataset.selected = '';
                updateStudents();
            });

            updateStudents();
        });
    </script>
</x-app-layout>
