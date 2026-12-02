<?php

namespace App\Http\Controllers;

use App\Models\Production;
use App\Models\QualityControl;
use Illuminate\Http\Request;

class QualityControlController extends Controller
{
    public function index()
    {
        $qualityControls = QualityControl::with([
            'production.product',
            'productionStudent.student',
            'checkedBy',
        ])
            ->latest()
            ->paginate(10);

        return view(
            'guru.quality-controls.index',
            compact('qualityControls')
        );
    }

    public function create()
    {
        $productions = Production::with([
            'product',
            'productionStudents.student',
        ])
            ->latest()
            ->get();

        return view(
            'guru.quality-controls.create',
            compact('productions')
        );
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'production_id' => ['required', 'exists:productions,id'],
            'production_student_id' => [
                'required',
                'exists:production_students,id',
            ],
            'status' => ['required', 'in:pending,passed,revision'],
            'notes' => ['nullable', 'string'],
            'checked_at' => ['nullable', 'date'],
        ]);

        $productionStudent = \App\Models\ProductionStudent::findOrFail(
            $validated['production_student_id']
        );

        if ((int) $productionStudent->production_id !== (int) $validated['production_id']) {
            return back()
                ->withInput()
                ->withErrors([
                    'production_student_id' => 'Siswa tidak sesuai dengan produksi yang dipilih.',
                ]);
        }

        $validated['checked_by'] = auth()->id();

        QualityControl::create($validated);

        return redirect()
            ->route('guru.quality-controls.index')
            ->with('success', 'Data Quality Control berhasil ditambahkan.');
    }

    public function show(QualityControl $qualityControl)
    {
        $qualityControl->load([
            'production.product',
            'productionStudent.student',
            'checkedBy',
        ]);

        return view(
            'guru.quality-controls.show',
            compact('qualityControl')
        );
    }

    public function edit(QualityControl $qualityControl)
    {
        $productions = Production::with([
            'product',
            'productionStudents.student',
        ])
            ->latest()
            ->get();

        return view(
            'guru.quality-controls.edit',
            compact('qualityControl', 'productions')
        );
    }

    public function update(Request $request, QualityControl $qualityControl)
    {
        $validated = $request->validate([
            'production_id' => ['required', 'exists:productions,id'],
            'production_student_id' => [
                'required',
                'exists:production_students,id',
            ],
            'status' => ['required', 'in:pending,passed,revision'],
            'notes' => ['nullable', 'string'],
            'checked_at' => ['nullable', 'date'],
        ]);

        $productionStudent = \App\Models\ProductionStudent::findOrFail(
            $validated['production_student_id']
        );

        if ((int) $productionStudent->production_id !== (int) $validated['production_id']) {
            return back()
                ->withInput()
                ->withErrors([
                    'production_student_id' => 'Siswa tidak sesuai dengan produksi yang dipilih.',
                ]);
        }

        $qualityControl->update($validated);

        return redirect()
            ->route('guru.quality-controls.show', $qualityControl)
            ->with('success', 'Data Quality Control berhasil diperbarui.');
    }

    public function destroy(QualityControl $qualityControl)
    {
        $qualityControl->delete();

        return redirect()
            ->route('guru.quality-controls.index')
            ->with('success', 'Data Quality Control berhasil dihapus.');
    }
}
