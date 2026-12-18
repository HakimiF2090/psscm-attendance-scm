<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Attendance;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\DB;

class AttendanceReportController extends Controller
{
    public function index(Request $request)
    {
        // AJAX request: load batch list based on selected intake.
        if ($request->get('ajax') === 'batches' && $request->filled('intake_id')) {
            $batches = DB::table('batch as b')
                ->join('batch_intake as bi', 'b.id', '=', 'bi.batch_id')
                ->where('bi.intake_id', $request->input('intake_id'))
                ->select('b.id', 'b.batch_no')
                ->orderByRaw('CAST(b.batch_no AS UNSIGNED) ASC')
                ->get();

            $html = '';

            foreach ($batches as $batch) {
                $html .= '<option value="' . e($batch->id) . '">Batch ' . e($batch->batch_no) . '</option>';
            }

            return response($html);
        }

        $selected_intake_id = $request->input('intake_id', '');
        $selected_batch_id = $request->input('batch_id', '');
        $hasSubmitted = $request->has('submit');

        $students = collect();
        $classes = collect();
        $attendance_map = [];
        $batch_name = '';
        $total_classes = 0;

        $overall_hadir = 0;
        $overall_bersebab = 0;
        $overall_tidak_hadir = 0;
        $overall_total_marked = 0;

        $overall_hadir_percent = 0;
        $overall_bersebab_percent = 0;
        $overall_tidak_hadir_percent = 0;

        $intakes = DB::table('intake')
            ->select('id', 'year', 'sesi')
            ->orderByDesc('year')
            ->orderBy('sesi')
            ->get();

        if ($hasSubmitted && $selected_intake_id !== '' && $selected_batch_id !== '') {
            $batch_name = DB::table('batch')
                ->where('id', $selected_batch_id)
                ->value('batch_no') ?? '';

            $students = DB::table('student')
                ->select('id', 'nama', 'no', 'email')
                ->where('batch_id', $selected_batch_id)
                ->orderBy('nama')
                ->get();

            $classes = DB::table('classes as c')
                ->join('class_batch as cb', 'c.id', '=', 'cb.class_id')
                ->where('cb.batch_id', $selected_batch_id)
                ->where('c.intake_id', $selected_intake_id)
                ->orderBy('c.date')
                ->orderBy('c.time')
                ->pluck('c.id');

            $total_classes = $classes->count();

            $attendanceCounts = collect();

            // CR-003: kira terus dalam database, satu baris bagi setiap pelajar.
            if ($students->isNotEmpty() && $classes->isNotEmpty()) {
                $attendanceCounts = Attendance::query()
                    ->whereIn('class_id', $classes)
                    ->whereIn('student_id', $students->pluck('id'))
                    ->groupBy('student_id')
                    ->select('student_id')
                    ->selectRaw("SUM(CASE WHEN status = 'Hadir' THEN 1 ELSE 0 END) as hadir")
                    ->selectRaw("SUM(CASE WHEN status = 'Bersebab' THEN 1 ELSE 0 END) as bersebab")
                    ->selectRaw("SUM(CASE WHEN status = 'Tidak Hadir' THEN 1 ELSE 0 END) as tidak_hadir")
                    ->toBase()
                    ->get()
                    ->keyBy('student_id');
            }

            foreach ($students as $student) {
                $counts = $attendanceCounts->get($student->id);

                $hadir = (int) ($counts->hadir ?? 0);
                $bersebab = (int) ($counts->bersebab ?? 0);
                $tidak_hadir = (int) ($counts->tidak_hadir ?? 0);

                $overall_hadir += $hadir;
                $overall_bersebab += $bersebab;
                $overall_tidak_hadir += $tidak_hadir;

                $total_marked = $hadir + $bersebab + $tidak_hadir;

                $attendance_map[$student->id] = [
                    'hadir' => $total_marked > 0 ? round(($hadir / $total_marked) * 100, 2) : 0,
                    'bersebab' => $total_marked > 0 ? round(($bersebab / $total_marked) * 100, 2) : 0,
                    'tidak_hadir' => $total_marked > 0 ? round(($tidak_hadir / $total_marked) * 100, 2) : 0,
                    'total_hadir' => $hadir,
                    'total_bersebab' => $bersebab,
                    'total_tidak_hadir' => $tidak_hadir,
                    'total_marked' => $total_marked,
                ];
            }

            $overall_total_marked = $overall_hadir + $overall_bersebab + $overall_tidak_hadir;

            if ($overall_total_marked > 0) {
                $overall_hadir_percent = round(($overall_hadir / $overall_total_marked) * 100, 2);
                $overall_bersebab_percent = round(($overall_bersebab / $overall_total_marked) * 100, 2);
                $overall_tidak_hadir_percent = round(($overall_tidak_hadir / $overall_total_marked) * 100, 2);
            }
        }

        $hadir_offset = 0;
        $bersebab_offset = -$overall_hadir_percent;
        $tidak_offset = -($overall_hadir_percent + $overall_bersebab_percent);

        // CR-002: muat turun laporan sebagai PDF.
        if ($request->input('export') === 'pdf' && $students->isNotEmpty()) {
            $intake = $intakes->firstWhere('id', (int) $selected_intake_id);

            return Pdf::loadView('admin.attendance.report-pdf', compact(
                'intake',
                'batch_name',
                'students',
                'attendance_map',
                'total_classes',
                'overall_hadir_percent',
                'overall_bersebab_percent',
                'overall_tidak_hadir_percent'
            ))->download('laporan-kehadiran-batch-' . $batch_name . '.pdf');
        }

        return view('admin.attendance.report', compact(
            'intakes',
            'selected_intake_id',
            'selected_batch_id',
            'students',
            'classes',
            'attendance_map',
            'batch_name',
            'total_classes',
            'overall_hadir',
            'overall_bersebab',
            'overall_tidak_hadir',
            'overall_total_marked',
            'overall_hadir_percent',
            'overall_bersebab_percent',
            'overall_tidak_hadir_percent',
            'hadir_offset',
            'bersebab_offset',
            'tidak_offset',
            'hasSubmitted'
        ));
    }
}
