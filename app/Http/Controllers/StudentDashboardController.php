<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\AttendanceReason;
use App\Models\Intake;
use App\Models\Student;
use App\Models\TrainingClass;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class StudentDashboardController extends Controller
{
    public function index(Request $request)
    {
        $student = $this->currentStudent();

        if (!$student) {
            Auth::logout();

            return redirect()
                ->route('login')
                ->withErrors(['login' => 'Student profile not found. Please contact administrator.']);
        }

        $student->load(['intake', 'batch']);

        $availableSessions = Intake::select('intake.id', 'intake.year', 'intake.sesi')
            ->join('classes', 'classes.intake_id', '=', 'intake.id')
            ->join('class_batch', 'class_batch.class_id', '=', 'classes.id')
            ->where('class_batch.batch_id', $student->batch_id)
            ->distinct()
            ->orderByDesc('intake.year')
            ->orderByDesc('intake.sesi')
            ->get();

        $selectedIntakeId = $request->input('intake_id');
        $validSessionIds = $availableSessions->pluck('id')->map(fn ($id) => (string) $id)->toArray();

        if (!$selectedIntakeId || !in_array((string) $selectedIntakeId, $validSessionIds, true)) {
            $selectedIntakeId = optional($availableSessions->first())->id;
        }

        $classes = collect();

        if ($selectedIntakeId) {
            $classes = TrainingClass::query()
                ->select('classes.*')
                ->with(['intake'])
                ->join('class_batch', 'class_batch.class_id', '=', 'classes.id')
                ->leftJoin('attendance', function ($join) use ($student) {
                    $join->on('attendance.class_id', '=', 'classes.id')
                        ->where('attendance.student_id', '=', $student->id);
                })
                ->where('class_batch.batch_id', $student->batch_id)
                ->where('classes.intake_id', $selectedIntakeId)
                ->where(function ($query) {
                    $query->whereNull('attendance.id')
                        ->orWhereIn('attendance.status', ['Tidak Hadir', 'Bersebab']);
                })
                ->orderByDesc('classes.date')
                ->orderByDesc('classes.time')
                ->get()
                ->unique('id')
                ->values();
        }

        $attendanceMap = Attendance::where('student_id', $student->id)
            ->whereIn('class_id', $classes->pluck('id'))
            ->pluck('status', 'class_id');

        $reasonMap = AttendanceReason::where('student_id', $student->id)
            ->whereIn('class_id', $classes->pluck('id'))
            ->get()
            ->keyBy('class_id');

        if ($request->ajax() || $request->input('ajax') === 'classes') {
            return view('student.partials.classes', compact('availableSessions', 'selectedIntakeId', 'classes', 'attendanceMap', 'reasonMap'));
        }

        return view('student.dashboard', compact('student', 'availableSessions', 'selectedIntakeId', 'classes', 'attendanceMap', 'reasonMap'));
    }

    public function updatePhone(Request $request)
    {
        $student = $this->currentStudent();

        if (!$student) {
            return redirect()->route('login');
        }

        $validated = $request->validate([
            'no' => ['required', 'regex:/^[0-9+\-\s]{8,20}$/'],
        ], [
            'no.required' => 'Phone number is required.',
            'no.regex' => 'Please enter a valid phone number.',
        ]);

        if ($validated['no'] === $student->no) {
            return back()->with('error', 'No changes detected.');
        }

        $student->update(['no' => $validated['no']]);

        return back()->with('success', 'Phone number updated successfully.');
    }

    private function currentStudent(): ?Student
    {
        return Student::where('email', Auth::user()->email)->first();
    }
}
