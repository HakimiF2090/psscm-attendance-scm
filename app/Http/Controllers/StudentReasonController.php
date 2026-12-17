<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\AttendanceReason;
use App\Models\Student;
use App\Models\TrainingClass;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Mail;
use Throwable;

class StudentReasonController extends Controller
{
    public function create(TrainingClass $class)
    {
        [$student, $reason, $attendance, $isLocked] = $this->prepareReasonData($class);

        return view('student.submit-reason', compact('class', 'student', 'reason', 'attendance', 'isLocked'));
    }

    public function store(Request $request, TrainingClass $class)
    {
        [$student, $reason, $attendance, $isLocked] = $this->prepareReasonData($class);

        if ($isLocked) {
            return back()->with('error', 'This reason has been locked. You cannot edit it.');
        }

        $validated = $request->validate([
            'reason_text' => ['required', 'string'],
            'reason_file' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png,doc,docx', 'max:5120'],
        ], [
            'reason_text.required' => 'Reason is required.',
            'reason_file.mimes' => 'Only PDF, JPG, PNG, DOC, DOCX allowed.',
            'reason_file.max' => 'File size must not exceed 5MB.',
        ]);

        $filePath = optional($reason)->file_path;

        if ($request->hasFile('reason_file')) {
            $uploadPath = public_path('uploads/reasons');

            if (!File::exists($uploadPath)) {
                File::makeDirectory($uploadPath, 0755, true);
            }

            $extension = $request->file('reason_file')->getClientOriginalExtension();
            $fileName = 'reason_' . $student->id . '_' . $class->id . '_' . time() . '.' . $extension;
            $request->file('reason_file')->move($uploadPath, $fileName);

            $filePath = 'uploads/reasons/' . $fileName;
        }

        AttendanceReason::updateOrCreate(
            [
                'class_id' => $class->id,
                'student_id' => $student->id,
            ],
            [
                'reason_text' => $validated['reason_text'],
                'file_path' => $filePath,
                'status' => 'Pending',
                'submitted_at' => now(),
            ]
        );

        $emailSent = $this->sendAdminReasonNotification(
            $student,
            $class,
            $validated['reason_text'],
            $filePath
        );

        $message = $emailSent
            ? 'Reason submitted successfully. Admin has been notified by email.'
            : 'Reason submitted successfully, but admin email notification could not be sent. Please check mail settings.';

        return redirect()
            ->route('student.reason.create', $class->id)
            ->with($emailSent ? 'success' : 'error', $message);
    }

    private function prepareReasonData(TrainingClass $class): array
    {
        $student = Student::with('batch')
            ->where('email', Auth::user()->email)
            ->firstOrFail();

        $allowed = $class->batches()
            ->where('batch.id', $student->batch_id)
            ->exists();

        if (!$allowed) {
            abort(403, 'This class is not assigned to your batch.');
        }

        $class->load(['intake']);

        $attendance = Attendance::where('class_id', $class->id)
            ->where('student_id', $student->id)
            ->latest('id')
            ->first();

        if ($attendance && $attendance->status === 'Hadir') {
            abort(403, 'You are marked as Hadir for this class. Reason submission is not required.');
        }

        $reason = AttendanceReason::where('class_id', $class->id)
            ->where('student_id', $student->id)
            ->first();

        $isLocked = ($reason && $reason->status === 'Locked') || ($attendance && $attendance->status === 'Bersebab');

        return [$student, $reason, $attendance, $isLocked];
    }

    private function sendAdminReasonNotification(Student $student, TrainingClass $class, string $reasonText, ?string $filePath = null): bool
    {
        $admin = User::where('role', 'admin')
            ->whereNotNull('email')
            ->orderBy('id')
            ->first();

        if (!$admin || empty($admin->email)) {
            return false;
        }

        $student->loadMissing('batch');
        $class->loadMissing('intake');

        $studentName = $student->nama ?? '-';
        $studentEmail = $student->email ?? '-';
        $studentNo = $student->no ?? '-';
        $batchNo = optional($student->batch)->batch_no ?? '-';
        $classDate = $class->date ? date('d/m/Y', strtotime($class->date)) : '-';
        $classTime = $class->time ? date('h:i A', strtotime($class->time)) : '-';
        $intakeText = optional($class->intake)->year
            ? optional($class->intake)->year . ' - Sesi ' . optional($class->intake)->sesi
            : '-';

        $safeReason = nl2br(e($reasonText));
        $fileInfo = $filePath ? 'Attached in this email' : 'No file uploaded';

        $html = <<<HTML
<!DOCTYPE html>
<html>
<body style="font-family: Arial, sans-serif; color:#222; line-height:1.5;">
    <h3 style="margin-bottom:16px;">New Absence Reason Submitted</h3>

    <p><strong>Student Name:</strong> {$studentName}</p>
    <p><strong>Student Email:</strong> {$studentEmail}</p>
    <p><strong>Student No:</strong> {$studentNo}</p>
    <p><strong>Batch:</strong> {$batchNo}</p>
    <p><strong>Intake:</strong> {$intakeText}</p>
    <p><strong>Class Date:</strong> {$classDate}</p>
    <p><strong>Class Time:</strong> {$classTime}</p>

    <p><strong>Reason:</strong></p>
    <div style="padding:12px; border-left:4px solid #1d4ed8; background:#f8fafc;">
        {$safeReason}
    </div>

    <p><strong>Uploaded File:</strong> {$fileInfo}</p>
</body>
</html>
HTML;

        try {
            Mail::html($html, function ($message) use ($admin, $studentName, $filePath) {
                $message->to($admin->email)
                    ->subject('New Absence Reason Submitted - ' . $studentName);

                if ($filePath) {
                    $fullPath = public_path($filePath);

                    if (File::exists($fullPath)) {
                        $message->attach($fullPath);
                    }
                }
            });

            return true;
        } catch (Throwable $e) {
            report($e);
            return false;
        }
    }
}
