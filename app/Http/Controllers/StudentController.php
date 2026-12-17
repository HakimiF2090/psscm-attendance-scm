<?php

namespace App\Http\Controllers;

use App\Models\Batch;
use App\Models\Intake;
use App\Models\Student;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class StudentController extends Controller
{
    /**
     * Display students filtered by batch.
     * Mirrors legacy student/list_student.php.
     */
    public function index(Request $request)
    {
        $batches = Batch::orderByRaw('CAST(batch_no AS UNSIGNED) DESC')->get();
        $latestBatch = $batches->first();
        $selectedBatchId = $request->query('batch_id', optional($latestBatch)->id);

        $students = collect();
        if ($selectedBatchId) {
            $students = Student::with('batch')
                ->where('batch_id', $selectedBatchId)
                ->orderBy('id')
                ->get();
        }

        return view('admin.students.index', compact('batches', 'latestBatch', 'selectedBatchId', 'students'));
    }

    /**
     * Show student create form.
     */
    public function create()
    {
        $intakes = Intake::orderByDesc('year')->orderBy('sesi')->get();

        return view('admin.students.create', compact('intakes'));
    }

    /**
     * Store student and create matching user account.
     */
    public function store(Request $request)
    {
        $validated = $this->validateStudent($request);

        try {
            DB::transaction(function () use ($validated) {
                $this->ensureBatchBelongsToIntake($validated['batch_id'], $validated['intake_id']);

                if (Student::where('email', $validated['email'])->exists()) {
                    throw new \RuntimeException('This student email already exists.');
                }

                if (User::where('email', $validated['email'])->exists()) {
                    throw new \RuntimeException('This email already has a login account.');
                }

                $student = Student::create([
                    'nama' => trim($validated['nama']),
                    'no' => trim($validated['no']),
                    'email' => trim($validated['email']),
                    'intake_id' => $validated['intake_id'],
                    'batch_id' => $validated['batch_id'],
                ]);

                User::create([
                    'username' => 'student_' . $student->id,
                    'email' => trim($validated['email']),
                    'password' => Hash::make(bin2hex(random_bytes(16))),
                    'role' => 'user',
                    'must_change_password' => true,
                ]);
            });
        } catch (\RuntimeException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }

        return redirect()->route('admin.students.index')
            ->with('success', 'Student added successfully.');
    }

    /**
     * Show edit form.
     */
    public function edit(Student $student)
    {
        $intakes = Intake::orderByDesc('year')->orderBy('sesi')->get();

        return view('admin.students.edit', compact('student', 'intakes'));
    }

    /**
     * Update student and matching user email if found.
     */
    public function update(Request $request, Student $student)
    {
        $validated = $this->validateStudent($request, $student);
        $oldEmail = $student->email;
        $studentUsername = 'student_' . $student->id;

        try {
            DB::transaction(function () use ($validated, $student, $oldEmail, $studentUsername) {
                $this->ensureBatchBelongsToIntake($validated['batch_id'], $validated['intake_id']);

                if (Student::where('email', $validated['email'])->where('id', '!=', $student->id)->exists()) {
                    throw new \RuntimeException('This student email already exists.');
                }

                $currentUser = User::where('role', 'user')
                    ->where(function ($query) use ($oldEmail, $studentUsername) {
                        $query->where('email', $oldEmail)
                            ->orWhere('username', $studentUsername);
                    })
                    ->first();

                $duplicateUser = User::where('email', $validated['email'])
                    ->when($currentUser, fn ($query) => $query->where('id', '!=', $currentUser->id))
                    ->exists();

                if ($duplicateUser) {
                    throw new \RuntimeException('This email already has a login account.');
                }

                $student->update([
                    'nama' => trim($validated['nama']),
                    'no' => trim($validated['no']),
                    'email' => trim($validated['email']),
                    'intake_id' => $validated['intake_id'],
                    'batch_id' => $validated['batch_id'],
                ]);

                if ($currentUser) {
                    $currentUser->update([
                        'email' => trim($validated['email']),
                    ]);
                }
            });
        } catch (\RuntimeException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }

        return redirect()->route('admin.students.index', ['batch_id' => $validated['batch_id']])
            ->with('success', 'Student updated successfully.');
    }

    /**
     * Delete student. The legacy file deletes only from student table.
     */
    public function destroy(Student $student)
    {
        $student->delete();

        return response('success');
    }

    /**
     * AJAX options for batch dropdown based on selected intake.
     */
    public function batchesByIntake(Request $request)
    {
        $request->validate([
            'intake_id' => ['required', 'exists:intake,id'],
        ]);

        $batches = Batch::whereHas('intakes', function ($query) use ($request) {
                $query->where('intake.id', $request->input('intake_id'));
            })
            ->orderByRaw('CAST(batch_no AS UNSIGNED) ASC')
            ->get();

        $html = '<option value="">-- Select Batch --</option>';

        if ($batches->isEmpty()) {
            return $html . '<option value="">No batch found for this intake</option>';
        }

        foreach ($batches as $batch) {
            $html .= '<option value="' . e($batch->id) . '">' . e($batch->batch_no) . '</option>';
        }

        return $html;
    }

    private function validateStudent(Request $request, ?Student $student = null): array
    {
        return $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'no' => ['required', 'string', 'max:20'],
            'email' => ['required', 'email', 'max:100'],
            'intake_id' => ['required', 'exists:intake,id'],
            'batch_id' => ['required', 'exists:batch,id'],
        ], [
            'nama.required' => 'Nama is required.',
            'no.required' => 'No is required.',
            'email.required' => 'Valid email is required.',
            'email.email' => 'Valid email is required.',
            'intake_id.required' => 'Intake is required.',
            'batch_id.required' => 'Batch is required.',
        ]);
    }

    private function ensureBatchBelongsToIntake(int|string $batchId, int|string $intakeId): void
    {
        $exists = DB::table('batch_intake')
            ->where('batch_id', $batchId)
            ->where('intake_id', $intakeId)
            ->exists();

        if (!$exists) {
            throw new \RuntimeException('Selected batch does not belong to selected intake.');
        }
    }
}
