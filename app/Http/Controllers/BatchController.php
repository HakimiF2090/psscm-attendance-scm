<?php

namespace App\Http\Controllers;

use App\Models\Batch;
use App\Models\Intake;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class BatchController extends Controller
{
    /**
     * Display the batch list.
     * Mirrors legacy batch/list_batch.php.
     */
    public function index()
    {
        $latestBatch = Batch::orderByRaw('CAST(batch_no AS UNSIGNED) DESC')->first();

        $batches = Batch::with(['intakes' => function ($query) {
                $query->orderBy('year')->orderBy('sesi');
            }])
            ->orderByRaw('CAST(batch_no AS UNSIGNED) DESC')
            ->get();

        return view('admin.batches.index', compact('latestBatch', 'batches'));
    }

    /**
     * Show the create batch form.
     * Mirrors legacy batch/add_batch.php.
     */
    public function create()
    {
        $intakes = Intake::orderByDesc('year')->orderBy('sesi')->get();

        return view('admin.batches.create', compact('intakes'));
    }

    /**
     * Store a batch and link it to one intake.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'batch_no' => ['required', 'string', 'max:10'],
            'intake_id' => ['required', 'exists:intake,id'],
        ], [
            'batch_no.required' => 'Batch number is required.',
            'batch_no.max' => 'Batch number cannot exceed 10 characters.',
            'intake_id.required' => 'Please select intake.',
            'intake_id.exists' => 'Selected intake does not exist.',
        ]);

        try {
            DB::transaction(function () use ($validated) {
                $batch = Batch::firstOrCreate([
                    'batch_no' => trim($validated['batch_no']),
                ]);

                if ($batch->intakes()->where('intake.id', $validated['intake_id'])->exists()) {
                    throw new \RuntimeException('This batch is already linked to selected intake.');
                }

                $batch->intakes()->attach($validated['intake_id']);
            });
        } catch (\RuntimeException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }

        return redirect()->route('admin.batches.index')
            ->with('success', 'Batch added successfully.');
    }

    /**
     * Show edit form.
     */
    public function edit(Batch $batch)
    {
        $intakes = Intake::orderByDesc('year')->orderBy('sesi')->get();
        $selectedIntakes = $batch->intakes()->pluck('intake.id')->toArray();

        return view('admin.batches.edit', compact('batch', 'intakes', 'selectedIntakes'));
    }

    /**
     * Update batch number and intake links.
     */
    public function update(Request $request, Batch $batch)
    {
        $validated = $request->validate([
            'batch_no' => [
                'required',
                'string',
                'max:10',
                Rule::unique('batch', 'batch_no')->ignore($batch->id),
            ],
            'intake_ids' => ['required', 'array', 'min:1'],
            'intake_ids.*' => ['exists:intake,id'],
        ], [
            'batch_no.required' => 'Batch number is required.',
            'batch_no.unique' => 'This batch number already exists.',
            'intake_ids.required' => 'Please select at least one intake.',
            'intake_ids.min' => 'Please select at least one intake.',
        ]);

        $batch->update([
            'batch_no' => trim($validated['batch_no']),
        ]);

        $batch->intakes()->sync($validated['intake_ids']);

        return redirect()->route('admin.batches.index')
            ->with('success', 'Batch updated successfully.');
    }

    /**
     * Delete a batch.
     * Mirrors legacy delete_batch_ajax.php but uses Laravel CSRF form.
     */
    public function destroy(Batch $batch)
    {
        $batch->delete();

        return redirect()->route('admin.batches.index')
            ->with('success', 'Batch deleted successfully.');
    }
}
