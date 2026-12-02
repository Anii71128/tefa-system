<x-app-layout>
    @php
        $currentSkill = old('skill_score', $evaluation->skill_score);
        $currentDiscipline = old('discipline_score', $evaluation->discipline_score);
        $currentQuality = old('quality_score', $evaluation->quality_score);
    @endphp

    <div class="p-6">

        {{-- Header --}}
        <div class="mb-7 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <div class="mb-2 flex items-center gap-2 text-xs font-medium text-gray-400">
                    <a href="{{ route('guru.evaluations.index') }}" class="transition hover:text-[#25764C]">
                        Akademik
                    </a>

                    <span>/</span>

                    <a href="{{ route('guru.evaluations.show', $evaluation) }}" class="transition hover:text-[#25764C]">
                        Detail Evaluasi
                    </a>

                    <span>/</span>

                    <span class="text-[#25764C]">Edit</span>
                </div>

                <h1 class="text-2xl font-bold tracking-tight text-gray-900">
                    Edit Evaluasi Siswa
                </h1>

                <p class="mt-1.5 text-sm text-gray-500">
                    Perbarui hasil penilaian dan catatan evaluasi siswa.
                </p>
            </div>

            <a href="{{ route('guru.evaluations.show', $evaluation) }}"
                class="inline-flex items-center justify-center gap-2 rounded-xl border border-gray-200 bg-white px-4 py-2.5 text-sm font-semibold text-gray-600 shadow-sm transition hover:border-[#25764C] hover:bg-green-50 hover:text-[#25764C]">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="m15 18-6-6 6-6" />
                    <path d="M20 12H9" />
                </svg>
                Kembali
            </a>
        </div>

        {{-- Validation Error --}}
        @if ($errors->any())
            <div class="mb-6 rounded-xl border border-red-200 bg-red-50 p-4">
                <div class="flex items-start gap-3">
                    <svg xmlns="http://www.w3.org/2000/svg" class="mt-0.5 h-5 w-5 shrink-0 text-red-600" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10" />
                        <path d="M12 8v4M12 16h.01" />
                    </svg>

                    <div>
                        <p class="text-sm font-semibold text-red-700">
                            Terdapat kesalahan pada formulir.
                        </p>

                        <ul class="mt-1 list-inside list-disc text-xs leading-6 text-red-600">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        @endif

        <form action="{{ route('guru.evaluations.update', $evaluation) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')

            {{-- Informasi Evaluasi --}}
            <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">

                <div class="flex items-center gap-3 border-b border-gray-100 px-6 py-5">
                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-green-50 text-[#25764C]">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M8 3H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V9l-6-6Z" />
                            <path d="M13 3v6h6M8 13h8M8 17h8" />
                        </svg>
                    </div>

                    <div>
                        <h2 class="text-base font-bold text-gray-900">
                            Informasi Evaluasi
                        </h2>

                        <p class="mt-1 text-xs text-gray-500">
                            Atur data produksi dan siswa yang akan dievaluasi.
                        </p>
                    </div>
                </div>

                <div class="space-y-5 p-6">

                    {{-- Produksi --}}
                    <div>
                        <label for="production_id" class="mb-2 block text-sm font-semibold text-gray-700">
                            Produksi
                            <span class="text-red-500">*</span>
                        </label>

                        <div class="relative">
                            <div
                                class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-gray-400">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                                    stroke-linejoin="round">
                                    <path d="M3 21h18" />
                                    <path d="M5 21V7l8-4v18" />
                                    <path d="M19 21V11l-6-4" />
                                </svg>
                            </div>

                            <select name="production_id" id="production_id"
                                class="w-full rounded-xl border border-gray-200 bg-gray-50 py-3 pl-11 pr-4 text-sm text-gray-700 outline-none transition focus:border-[#25764C] focus:bg-white focus:ring-2 focus:ring-green-100"
                                required>
                                <option value="">Pilih Produksi</option>

                                @foreach ($productions as $production)
                                    <option value="{{ $production->id }}" @selected(old('production_id', $evaluation->production_id) == $production->id)>
                                        Produksi #{{ $production->id }}
                                        - {{ $production->product->name ?? 'Produk' }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        @error('production_id')
                            <p class="mt-1.5 text-xs font-medium text-red-600">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    {{-- Siswa --}}
                    <div>
                        <label for="student_id" class="mb-2 block text-sm font-semibold text-gray-700">
                            Siswa
                            <span class="text-red-500">*</span>
                        </label>

                        <div class="relative">
                            <div
                                class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-gray-400">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                                    stroke-linejoin="round">
                                    <circle cx="12" cy="8" r="4" />
                                    <path d="M5 21v-2a7 7 0 0 1 14 0v2" />
                                </svg>
                            </div>

                            <select name="student_id" id="student_id"
                                class="w-full rounded-xl border border-gray-200 bg-gray-50 py-3 pl-11 pr-4 text-sm text-gray-700 outline-none transition focus:border-[#25764C] focus:bg-white focus:ring-2 focus:ring-green-100"
                                required>
                                <option value="">Pilih Siswa</option>

                                @foreach ($students as $student)
                                    <option value="{{ $student->id }}" @selected(old('student_id', $evaluation->student_id) == $student->id)>
                                        {{ $student->name }} - {{ $student->email }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        @error('student_id')
                            <p class="mt-1.5 text-xs font-medium text-red-600">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                </div>
            </div>

            {{-- Penilaian Siswa --}}
            <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">

                <div class="flex items-center gap-3 border-b border-gray-100 px-6 py-5">
                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-blue-50 text-blue-600">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M3 3v18h18" />
                            <path d="M18 17V9M13 17V5M8 17v-3" />
                        </svg>
                    </div>

                    <div>
                        <h2 class="text-base font-bold text-gray-900">
                            Penilaian Siswa
                        </h2>

                        <p class="mt-1 text-xs text-gray-500">
                            Masukkan nilai untuk setiap aspek penilaian dengan rentang 0–100.
                        </p>
                    </div>
                </div>

                <div class="p-6">

                    <div class="flex flex-col gap-4 md:flex-row">

                        {{-- Keterampilan --}}
                        <div class="flex-1 rounded-xl border border-blue-100 bg-blue-50/40 p-5">
                            <div class="mb-4 flex items-center justify-between">
                                <div class="flex items-center gap-2">
                                    <div
                                        class="flex h-9 w-9 items-center justify-center rounded-lg bg-blue-100 text-blue-600">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24"
                                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                            stroke-linejoin="round">
                                            <path d="m16 6 4 4" />
                                            <path d="m14 8 6 6" />
                                            <path d="m2 22 10-10" />
                                            <path d="M7 17 3 21" />
                                            <path d="m17 7 3-3" />
                                        </svg>
                                    </div>

                                    <span class="text-sm font-bold text-gray-800">
                                        Keterampilan
                                    </span>
                                </div>

                                <span class="rounded-lg bg-blue-100 px-2 py-1 text-[10px] font-bold text-blue-700">
                                    ASPEK 01
                                </span>
                            </div>

                            <label for="skill_score" class="mb-2 block text-xs font-medium text-gray-500">
                                Nilai Keterampilan
                            </label>

                            <div class="relative">
                                <input type="number" name="skill_score" id="skill_score" min="0" max="100" step="1"
                                    value="{{ $currentSkill }}" placeholder="0 - 100"
                                    class="w-full rounded-xl border border-blue-200 bg-white px-4 py-3 pr-16 text-lg font-bold text-gray-900 outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
                                    required>

                                <span
                                    class="pointer-events-none absolute inset-y-0 right-4 flex items-center text-xs font-semibold text-gray-400">
                                    / 100
                                </span>
                            </div>

                            @error('skill_score')
                                <p class="mt-1.5 text-xs font-medium text-red-600">
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        {{-- Disiplin --}}
                        <div class="flex-1 rounded-xl border border-purple-100 bg-purple-50/40 p-5">
                            <div class="mb-4 flex items-center justify-between">
                                <div class="flex items-center gap-2">
                                    <div
                                        class="flex h-9 w-9 items-center justify-center rounded-lg bg-purple-100 text-purple-600">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24"
                                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                            stroke-linejoin="round">
                                            <circle cx="12" cy="12" r="9" />
                                            <path d="m8 12 3 3 5-6" />
                                        </svg>
                                    </div>

                                    <span class="text-sm font-bold text-gray-800">
                                        Disiplin
                                    </span>
                                </div>

                                <span class="rounded-lg bg-purple-100 px-2 py-1 text-[10px] font-bold text-purple-700">
                                    ASPEK 02
                                </span>
                            </div>

                            <label for="discipline_score" class="mb-2 block text-xs font-medium text-gray-500">
                                Nilai Disiplin
                            </label>

                            <div class="relative">
                                <input type="number" name="discipline_score" id="discipline_score" min="0" max="100"
                                    step="1" value="{{ $currentDiscipline }}" placeholder="0 - 100"
                                    class="w-full rounded-xl border border-purple-200 bg-white px-4 py-3 pr-16 text-lg font-bold text-gray-900 outline-none transition focus:border-purple-500 focus:ring-2 focus:ring-purple-100"
                                    required>

                                <span
                                    class="pointer-events-none absolute inset-y-0 right-4 flex items-center text-xs font-semibold text-gray-400">
                                    / 100
                                </span>
                            </div>

                            @error('discipline_score')
                                <p class="mt-1.5 text-xs font-medium text-red-600">
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        {{-- Kualitas --}}
                        <div class="flex-1 rounded-xl border border-green-100 bg-green-50/40 p-5">
                            <div class="mb-4 flex items-center justify-between">
                                <div class="flex items-center gap-2">
                                    <div
                                        class="flex h-9 w-9 items-center justify-center rounded-lg bg-green-100 text-[#25764C]">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24"
                                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                            stroke-linejoin="round">
                                            <path
                                                d="m12 3 2.5 5.5 6 .8-4.3 4.2 1 6-5.2-2.8-5.2 2.8 1-6-4.3-4.2 6-.8L12 3Z" />
                                        </svg>
                                    </div>

                                    <span class="text-sm font-bold text-gray-800">
                                        Kualitas Kerja
                                    </span>
                                </div>

                                <span class="rounded-lg bg-green-100 px-2 py-1 text-[10px] font-bold text-[#25764C]">
                                    ASPEK 03
                                </span>
                            </div>

                            <label for="quality_score" class="mb-2 block text-xs font-medium text-gray-500">
                                Nilai Kualitas Kerja
                            </label>

                            <div class="relative">
                                <input type="number" name="quality_score" id="quality_score" min="0" max="100" step="1"
                                    value="{{ $currentQuality }}" placeholder="0 - 100"
                                    class="w-full rounded-xl border border-green-200 bg-white px-4 py-3 pr-16 text-lg font-bold text-gray-900 outline-none transition focus:border-[#25764C] focus:ring-2 focus:ring-green-100"
                                    required>

                                <span
                                    class="pointer-events-none absolute inset-y-0 right-4 flex items-center text-xs font-semibold text-gray-400">
                                    / 100
                                </span>
                            </div>

                            @error('quality_score')
                                <p class="mt-1.5 text-xs font-medium text-red-600">
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                    </div>

                    {{-- Preview Nilai --}}
                    <div class="mt-6 rounded-xl border border-gray-100 bg-gray-50 p-5">
                        <div class="mb-4 flex items-center justify-between">
                            <div>
                                <h3 class="text-sm font-bold text-gray-900">
                                    Ringkasan Nilai
                                </h3>

                                <p class="mt-1 text-xs text-gray-500">
                                    Perhitungan rata-rata otomatis berdasarkan nilai yang dimasukkan.
                                </p>
                            </div>

                            <div
                                class="flex h-9 w-9 items-center justify-center rounded-lg bg-white text-[#25764C] shadow-sm">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                                    stroke-linejoin="round">
                                    <path d="M3 3v18h18" />
                                    <path d="m19 9-5 5-4-4-5 5" />
                                </svg>
                            </div>
                        </div>

                        <div class="flex flex-col gap-4 sm:flex-row sm:items-center">
                            <div class="sm:w-40">
                                <p class="text-xs font-medium text-gray-400">
                                    Rata-rata Nilai
                                </p>

                                <div class="mt-1 flex items-baseline gap-1">
                                    <span id="average-score" class="text-3xl font-bold text-[#25764C]">
                                        0
                                    </span>

                                    <span class="text-xs font-medium text-gray-400">
                                        / 100
                                    </span>
                                </div>

                                <p id="average-label" class="mt-1 text-xs font-semibold text-gray-500">
                                    Menunggu nilai
                                </p>
                            </div>

                            <div class="flex-1 space-y-3">
                                <div>
                                    <div class="mb-1 flex justify-between text-xs">
                                        <span class="font-medium text-gray-500">Keterampilan</span>
                                        <span id="skill-preview" class="font-bold text-blue-600">0</span>
                                    </div>

                                    <div class="h-2 overflow-hidden rounded-full bg-white">
                                        <div id="skill-bar"
                                            class="h-full rounded-full bg-blue-500 transition-all duration-300"
                                            style="width: 0%">
                                        </div>
                                    </div>
                                </div>

                                <div>
                                    <div class="mb-1 flex justify-between text-xs">
                                        <span class="font-medium text-gray-500">Disiplin</span>
                                        <span id="discipline-preview" class="font-bold text-purple-600">0</span>
                                    </div>

                                    <div class="h-2 overflow-hidden rounded-full bg-white">
                                        <div id="discipline-bar"
                                            class="h-full rounded-full bg-purple-500 transition-all duration-300"
                                            style="width: 0%">
                                        </div>
                                    </div>
                                </div>

                                <div>
                                    <div class="mb-1 flex justify-between text-xs">
                                        <span class="font-medium text-gray-500">Kualitas</span>
                                        <span id="quality-preview" class="font-bold text-[#25764C]">0</span>
                                    </div>

                                    <div class="h-2 overflow-hidden rounded-full bg-white">
                                        <div id="quality-bar"
                                            class="h-full rounded-full bg-[#25764C] transition-all duration-300"
                                            style="width: 0%">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

            {{-- Catatan Evaluasi --}}
            <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">

                <div class="flex items-center gap-3 border-b border-gray-100 px-6 py-5">
                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-amber-50 text-amber-600">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M8 3H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-3" />
                            <path d="M16 3h5v5" />
                            <path d="m10 14 11-11" />
                        </svg>
                    </div>

                    <div>
                        <h2 class="text-base font-bold text-gray-900">
                            Catatan Evaluasi
                        </h2>

                        <p class="mt-1 text-xs text-gray-500">
                            Perbarui catatan, masukan, atau saran untuk siswa.
                        </p>
                    </div>
                </div>

                <div class="p-6">
                    <label for="notes" class="mb-2 block text-sm font-semibold text-gray-700">
                        Catatan Evaluasi
                    </label>

                    <textarea name="notes" id="notes" rows="5"
                        class="w-full resize-y rounded-xl border border-gray-200 bg-gray-50 px-4 py-3 text-sm leading-6 text-gray-700 outline-none transition placeholder:text-gray-400 focus:border-[#25764C] focus:bg-white focus:ring-2 focus:ring-green-100"
                        placeholder="Tuliskan hasil pengamatan, kelebihan, kekurangan, atau saran perbaikan untuk siswa...">{{ old('notes', $evaluation->notes) }}</textarea>

                    @error('notes')
                        <p class="mt-1.5 text-xs font-medium text-red-600">
                            {{ $message }}
                        </p>
                    @enderror
                </div>
            </div>

            {{-- Tombol Aksi --}}
            <div
                class="flex flex-col-reverse gap-3 rounded-2xl border border-gray-200 bg-white p-5 shadow-sm sm:flex-row sm:items-center sm:justify-between">

                <a href="{{ route('guru.evaluations.show', $evaluation) }}"
                    class="inline-flex items-center justify-center gap-2 rounded-xl border border-gray-200 px-5 py-2.5 text-sm font-semibold text-gray-600 transition hover:bg-gray-50">
                    Batal
                </a>

                <button type="submit"
                    class="inline-flex items-center justify-center gap-2 rounded-xl bg-[#25764C] px-6 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-[#1f6340] hover:shadow-md">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2Z" />
                        <path d="M17 21v-8H7v8M7 3v5h8" />
                    </svg>

                    Simpan Perubahan
                </button>

            </div>

        </form>
    </div>

    {{-- Script Preview Nilai --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const skillInput = document.getElementById('skill_score');
            const disciplineInput = document.getElementById('discipline_score');
            const qualityInput = document.getElementById('quality_score');

            const averageScore = document.getElementById('average-score');
            const averageLabel = document.getElementById('average-label');

            function updatePreview() {
                const skill = Number(skillInput.value) || 0;
                const discipline = Number(disciplineInput.value) || 0;
                const quality = Number(qualityInput.value) || 0;

                const average = (skill + discipline + quality) / 3;

                averageScore.textContent = average.toFixed(1);

                if (average >= 90) {
                    averageLabel.textContent = 'Sangat Baik';
                } else if (average >= 80) {
                    averageLabel.textContent = 'Baik';
                } else if (average >= 70) {
                    averageLabel.textContent = 'Cukup';
                } else if (average >= 60) {
                    averageLabel.textContent = 'Perlu Ditingkatkan';
                } else {
                    averageLabel.textContent = 'Kurang';
                }

                document.getElementById('skill-preview').textContent = skill;
                document.getElementById('discipline-preview').textContent = discipline;
                document.getElementById('quality-preview').textContent = quality;

                document.getElementById('skill-bar').style.width =
                    Math.max(0, Math.min(100, skill)) + '%';

                document.getElementById('discipline-bar').style.width =
                    Math.max(0, Math.min(100, discipline)) + '%';

                document.getElementById('quality-bar').style.width =
                    Math.max(0, Math.min(100, quality)) + '%';
            }

            [skillInput, disciplineInput, qualityInput].forEach(input => {
                input.addEventListener('input', updatePreview);
            });

            updatePreview();
        });
    </script>
</x-app-layout>