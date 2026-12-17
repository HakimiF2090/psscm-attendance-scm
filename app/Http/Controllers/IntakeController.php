<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Intake;

class IntakeController extends Controller
{
    /**
     * Display the intake list with year filter.
     * Mirrors: list_intake.php
     */
    public function index(Request $request)
    {
        // Get all distinct years for the year filter dropdown
        $years = Intake::select('year')
            ->distinct()
            ->orderByDesc('year')
            ->pluck('year');

        // Default to the latest year
        $latestYear    = $years->first();
        $selectedYear  = $request->query('year', $latestYear);

        // Get intakes for the selected year
        $intakes = Intake::where('year', $selectedYear)
            ->orderByDesc('sesi')
            ->get();

        return view('admin.intakes.index', compact('years', 'selectedYear', 'intakes'));
    }

    /**
     * Show the create intake form.
     * Mirrors: add_intake.php (GET)
     */
    public function create()
    {
        return view('admin.intakes.create');
    }

    /**
     * Store a new intake record.
     * Mirrors: add_intake.php (POST)
     */
    public function store(Request $request)
    {
        $request->validate([
            'year' => ['required', 'integer', 'digits:4'],
            'sesi' => ['required', 'in:1,2'],
        ], [
            'year.required' => 'Year is required.',
            'year.integer'  => 'Year must be a valid number.',
            'year.digits'   => 'Year must be exactly 4 digits.',
            'sesi.required' => 'Sesi is required.',
            'sesi.in'       => 'Sesi must be either 1 or 2 only.',
        ]);

        // Check for duplicate year + sesi
        $exists = Intake::where('year', $request->year)
            ->where('sesi', $request->sesi)
            ->exists();

        if ($exists) {
            return back()
                ->withInput()
                ->with('error', 'This intake already exists.');
        }

        Intake::create([
            'year' => $request->year,
            'sesi' => $request->sesi,
        ]);

        return redirect()->route('admin.intakes.index')
            ->with('success', 'Intake added successfully.');
    }

    /**
     * Show the edit intake form.
     * Mirrors: edit_intake.php (GET)
     */
    public function edit(Intake $intake)
    {
        return view('admin.intakes.edit', compact('intake'));
    }

    /**
     * Update an existing intake record.
     * Mirrors: edit_intake.php (POST)
     */
    public function update(Request $request, Intake $intake)
    {
        $request->validate([
            'year' => ['required', 'integer', 'digits:4'],
            'sesi' => ['required', 'in:1,2'],
        ], [
            'year.required' => 'Year is required.',
            'year.integer'  => 'Year must be a valid number.',
            'year.digits'   => 'Year must be exactly 4 digits.',
            'sesi.required' => 'Sesi is required.',
            'sesi.in'       => 'Sesi must be either 1 or 2 only.',
        ]);

        // Check for duplicate year + sesi, excluding the current record
        $exists = Intake::where('year', $request->year)
            ->where('sesi', $request->sesi)
            ->where('id', '!=', $intake->id)
            ->exists();

        if ($exists) {
            return back()
                ->withInput()
                ->with('error', 'This intake already exists.');
        }

        $intake->update([
            'year' => $request->year,
            'sesi' => $request->sesi,
        ]);

        return redirect()->route('admin.intakes.index')
            ->with('success', 'Intake updated successfully.');
    }

    /**
     * Delete an intake record via AJAX.
     * Mirrors: delete_intake_ajax.php
     */
    public function destroy(Intake $intake)
    {
        $intake->delete();

        return response()->json(['status' => 'success']);
    }
}
