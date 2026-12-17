<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\AttendanceReason;
use App\Models\Student;
use App\Models\TrainingClass;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AttendanceController extends Controller
{
    /**
     * Show attendance marking page for one class.
     * Mirrors legacy attendance/mark_attendance.php.
     */
    public function mark(TrainingClass $class)
    {
        $class->load(['intake', 'batches']);

        $batchIds = $class->batches->pluck('id')->toArray();

        $students = Student::with('batch')
            ->whereIn('batch_id', $batchIds)
            ->orderByRaw('(SELECT CAST(batch.batch_no AS UNSIGNED) FROM batch WHERE batch.id = student.batch_id) ASC')
            ->orderBy('nama')
            ->get();

        $attendanceMap = Attendance::where('class_id', $class->id)
            ->pluck('status', 'student_id')
            ->toArray();

        $reasonMap = AttendanceReason::where('class_id', $class->id)
            ->get()
            ->keyBy('student_id');

        $title = $this->formatMalayClassTitle($class);

        return view('admin.attendance.mark', compact('class', 'students', 'attendanceMap', 'reasonMap', 'title'));
    }

    /**
     * Save attendance status for one class.
     */
    public function store(Request $request, TrainingClass $class)
    {
        if (!$request->has('status') && $request->has('attendance')) {
            $request->merge([
                'status' => $request->input('attendance')
            ]);
        }

        $validated = $request->validate([
            'status' => ['required', 'array'],
            'status.*' => ['required', 'in:Hadir,Tidak Hadir,Bersebab'],
        ], [
            'status.required' => 'Please mark attendance before saving.',
            'status.*.required' => 'Please select status for every student.',
            'status.*.in' => 'Invalid attendance status selected.',
        ]);

        $class->load('batches');
        $batchIds = $class->batches->pluck('id')->toArray();

        $allowedStudentIds = Student::whereIn('batch_id', $batchIds)
            ->pluck('id')
            ->map(fn ($id) => (int) $id)
            ->toArray();

        $submittedStudentIds = collect(array_keys($validated['status']))
            ->map(fn ($id) => (int) $id)
            ->toArray();

        $invalidStudentIds = array_diff($submittedStudentIds, $allowedStudentIds);
        if (!empty($invalidStudentIds)) {
            return back()->with('error', 'Invalid student detected in attendance form.');
        }

        DB::transaction(function () use ($class, $validated) {
            Attendance::where('class_id', $class->id)->delete();

            foreach ($validated['status'] as $studentId => $status) {
                Attendance::create([
                    'class_id' => $class->id,
                    'student_id' => $studentId,
                    'status' => $status,
                ]);

                if ($status === 'Bersebab') {
                    AttendanceReason::where('class_id', $class->id)
                        ->where('student_id', $studentId)
                        ->update(['status' => 'Locked']);
                }
            }
        });

        return redirect()
            ->route('admin.attendance.mark', $class->id)
            ->with('success', 'Attendance saved successfully!');
    }

    private function formatMalayClassTitle(TrainingClass $class): string
    {
        $hariMalay = [
            'Monday' => 'Isnin',
            'Tuesday' => 'Selasa',
            'Wednesday' => 'Rabu',
            'Thursday' => 'Khamis',
            'Friday' => 'Jumaat',
            'Saturday' => 'Sabtu',
            'Sunday' => 'Ahad',
        ];

        $date = $class->date instanceof \Carbon\CarbonInterface
            ? $class->date
            : \Carbon\Carbon::parse($class->date);

        $time = $class->time instanceof \Carbon\CarbonInterface
            ? $class->time
            : \Carbon\Carbon::parse($class->time);

        $day = $hariMalay[$date->format('l')] ?? $date->format('l');

        return $day . ', ' . $date->format('d/m/Y') . ', ' . $time->format('h:i A');
    }
}
