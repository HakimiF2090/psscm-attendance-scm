<?php

namespace App\Http\Controllers;

use App\Models\Batch;
use App\Models\Intake;
use App\Models\TrainingClass;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TrainingClassController extends Controller
{
    /**
     * Display class list filtered by intake.
     * Mirrors legacy classes/list_class.php.
     */
    public function index(Request $request)
    {
        $intakes = Intake::orderByDesc('year')
            ->orderByDesc('sesi')
            ->get();

        $latestIntake = $intakes->first();
        $selectedIntakeId = $request->query('intake_id', $latestIntake?->id);
        $selectedIntake = $intakes->firstWhere('id', (int) $selectedIntakeId) ?? $latestIntake;

        $classes = collect();

        if ($selectedIntake) {
            $classes = TrainingClass::with(['intake', 'batches' => function ($query) {
                    $query->orderByRaw('CAST(batch_no AS UNSIGNED) ASC');
                }])
                ->where('intake_id', $selectedIntake->id)
                ->orderBy('date')
                ->orderBy('time')
                ->get();
        }

        return view('admin.classes.index', compact('intakes', 'latestIntake', 'selectedIntake', 'selectedIntakeId', 'classes'));
    }

    /**
     * Show create class form.
     * Mirrors legacy classes/add_class.php.
     */
    public function create()
    {
        $intakes = Intake::orderByDesc('year')
            ->orderBy('sesi')
            ->get();

        return view('admin.classes.create', compact('intakes'));
    }

    /**
     * Store a new class and assign batches.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'intake_id' => ['required', 'exists:intake,id'],
            'date' => ['required', 'date_format:Y-m-d'],
            'time' => ['required', 'date_format:H:i'],
            'batches' => ['required', 'array', 'min:1'],
            'batches.*' => ['exists:batch,id'],
        ], [
            'intake_id.required' => 'Intake is required.',
            'intake_id.exists' => 'Invalid intake selected.',
            'date.required' => 'Date is required.',
            'date.date_format' => 'Invalid date format.',
            'time.required' => 'Time is required.',
            'time.date_format' => 'Invalid time format.',
            'batches.required' => 'Please select at least one batch.',
            'batches.min' => 'Please select at least one batch.',
        ]);

        $intake = Intake::findOrFail($validated['intake_id']);
        $todayDate = now()->toDateString();
        $intakeMinDate = $intake->year . '-01-01';
        $minAllowedDate = $intakeMinDate > $todayDate ? $intakeMinDate : $todayDate;

        if ($validated['date'] < $minAllowedDate) {
            return back()
                ->withInput()
                ->with('error', 'Date must be on or after ' . $minAllowedDate . '.');
        }

        $validBatchIds = Batch::whereIn('id', $validated['batches'])
            ->whereHas('intakes', function ($query) use ($validated) {
                $query->where('intake.id', $validated['intake_id']);
            })
            ->pluck('id')
            ->toArray();

        if (empty($validBatchIds)) {
            return back()
                ->withInput()
                ->with('error', 'No valid batch selected for this intake.');
        }

        DB::transaction(function () use ($validated, $validBatchIds) {
            $trainingClass = TrainingClass::create([
                'date' => $validated['date'],
                'time' => $validated['time'],
                'intake_id' => $validated['intake_id'],
            ]);

            $trainingClass->batches()->sync($validBatchIds);
        });

        return redirect()->route('admin.classes.index')
            ->with('success', 'Class added successfully.');
    }

    /**
     * Return batch checkboxes for selected intake.
     * Mirrors legacy classes/get_batches.php.
     */
    public function batchesByIntake(Request $request)
    {
        $request->validate([
            'intake_id' => ['required', 'exists:intake,id'],
        ]);

        $selectedBatches = collect((array) $request->query('selected', []))
            ->map(fn ($id) => (int) $id)
            ->toArray();

        $batches = Batch::whereHas('intakes', function ($query) use ($request) {
                $query->where('intake.id', $request->query('intake_id'));
            })
            ->orderByRaw('CAST(batch_no AS UNSIGNED) ASC')
            ->get();

        return view('admin.classes.partials.batch-checkboxes', compact('batches', 'selectedBatches'));
    }

    /**
     * Delete class.
     */
    public function destroy(TrainingClass $class)
    {
        $class->delete();

        return redirect()->route('admin.classes.index')
            ->with('success', 'Class deleted successfully.');
    }
}
