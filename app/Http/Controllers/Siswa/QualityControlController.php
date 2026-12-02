<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\QualityControl;

class QualityControlController extends Controller
{
    /**
     * Menampilkan seluruh riwayat QC milik siswa yang login.
     */
    public function index()
    {
        $qualityControls = QualityControl::with([
            'production.product',
            'productionStudent',
            'checkedBy',
        ])
            ->whereHas('productionStudent', function ($query) {
                $query->where('student_id', auth()->id());
            })
            ->latest()
            ->paginate(10);

        return view(
            'siswa.quality-controls.index',
            compact('qualityControls')
        );
    }

    /**
     * Menampilkan detail hasil QC milik siswa.
     */
    public function show($id)
    {
        $qualityControl = QualityControl::with([
            'production.product',
            'productionStudent',
            'checkedBy',
        ])
            ->whereHas('productionStudent', function ($query) {
                $query->where('student_id', auth()->id());
            })
            ->findOrFail($id);

        return view(
            'siswa.quality-controls.show',
            compact('qualityControl')
        );
    }
}
