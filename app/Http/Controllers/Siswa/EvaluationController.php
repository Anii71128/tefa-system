<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Evaluation;
use App\Models\EvaluationConsultation;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class EvaluationController extends Controller
{
    public function index(Request $request)
    {
        $studentId = $request->user()->id;
        $semesterOptions = [];
        $current = now();
        $academicStartYear = $current->month >= 7 ? $current->year : $current->year - 1;

        // Empat semester terakhir/berjalan; semester tanpa data tetap bisa dipilih.
        for ($offset = 0; $offset < 4; $offset++) {
            $startYear = $academicStartYear - (int) floor($offset / 2);
            $isOdd = $offset % 2 === 0;
            $key = $startYear . '-' . ($startYear + 1) . '-' . ($isOdd ? 'ganjil' : 'genap');
            $semesterOptions[$key] = [
                'label' => ($isOdd ? 'Semester Ganjil ' : 'Semester Genap ') . $startYear . '/' . ($startYear + 1),
                'from' => $isOdd ? Carbon::create($startYear, 7, 1)->startOfDay() : Carbon::create($startYear + 1, 1, 1)->startOfDay(),
                'to' => $isOdd ? Carbon::create($startYear, 12, 31)->endOfDay() : Carbon::create($startYear + 1, 6, 30)->endOfDay(),
            ];
        }

        $selectedSemester = $request->query('semester', array_key_first($semesterOptions));
        if (!array_key_exists($selectedSemester, $semesterOptions)) {
            $selectedSemester = array_key_first($semesterOptions);
        }

        $query = Evaluation::with(['production.product', 'evaluatedBy'])
            ->where('student_id', $studentId)
            ->whereBetween('created_at', [
                $semesterOptions[$selectedSemester]['from'],
                $semesterOptions[$selectedSemester]['to'],
            ]);

        $evaluations = (clone $query)->latest()->paginate(10)->withQueryString();
        $semesterEvaluations = (clone $query)->get();
        $totalEvaluations = $semesterEvaluations->count();
        $averageScore = $semesterEvaluations->isNotEmpty()
            ? $semesterEvaluations->avg(fn ($evaluation) => (
                (float) $evaluation->skill_score +
                (float) $evaluation->discipline_score +
                (float) $evaluation->quality_score
            ) / 3)
            : 0;

        return view('siswa.evaluations.index', compact(
            'evaluations', 'totalEvaluations', 'averageScore',
            'semesterOptions', 'selectedSemester'
        ));
    }

    public function downloadReport(Request $request): StreamedResponse
    {
        $student = $request->user();
        $range = $this->semesterRange($request->query('semester'));

        $evaluations = Evaluation::with(['production.product', 'evaluatedBy'])
            ->where('student_id', $student->id)
            ->when($range, fn ($query) => $query->whereBetween('created_at', $range))
            ->latest()
            ->get();

        return response()->streamDownload(function () use ($evaluations, $student) {
            $output = fopen('php://output', 'w');
            fwrite($output, "\xEF\xBB\xBF");
            fputcsv($output, ['Nama Siswa', 'Nama Proyek', 'Keterampilan', 'Disiplin', 'Kualitas', 'Rata-rata', 'Evaluator', 'Catatan', 'Tanggal']);

            foreach ($evaluations as $evaluation) {
                $average = ((float) $evaluation->skill_score + (float) $evaluation->discipline_score + (float) $evaluation->quality_score) / 3;
                fputcsv($output, [
                    $student->name,
                    $evaluation->production?->product?->name ?? '-',
                    $evaluation->skill_score,
                    $evaluation->discipline_score,
                    $evaluation->quality_score,
                    number_format($average, 2, '.', ''),
                    $evaluation->evaluatedBy?->name ?? '-',
                    $evaluation->notes ?? '-',
                    $evaluation->created_at?->format('d-m-Y'),
                ]);
            }

            fclose($output);
        }, 'rapor-evaluasi-' . now()->format('Ymd-His') . '.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    public function requestConsultation(Request $request)
    {
        $validated = $request->validate([
            'message' => ['nullable', 'string', 'max:2000'],
        ]);

        EvaluationConsultation::create([
            'student_id' => $request->user()->id,
            'message' => $validated['message'] ?? null,
            'status' => 'pending',
        ]);

        return redirect()->route('siswa.evaluations.index')
            ->with('success', 'Pengajuan konsultasi evaluasi berhasil dikirim.');
    }

    public function show(Request $request, int $id)
    {
        $evaluation = Evaluation::with(['production.product', 'evaluatedBy'])
            ->where('student_id', $request->user()->id)
            ->findOrFail($id);

        return view('siswa.evaluations.show', compact('evaluation'));
    }

    private function semesterRange(?string $semester): ?array
    {
        if (!$semester || !preg_match('/^(\\d{4})-(\\d{4})-(ganjil|genap)$/', $semester, $matches)) {
            return null;
        }

        $startYear = (int) $matches[1];

        return $matches[3] === 'ganjil'
            ? [Carbon::create($startYear, 7, 1)->startOfDay(), Carbon::create($startYear, 12, 31)->endOfDay()]
            : [Carbon::create($startYear + 1, 1, 1)->startOfDay(), Carbon::create($startYear + 1, 6, 30)->endOfDay()];
    }
}
