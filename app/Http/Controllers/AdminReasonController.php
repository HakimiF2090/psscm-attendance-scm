<?php

namespace App\Http\Controllers;

use App\Models\AttendanceReason;
use App\Models\Intake;
use Illuminate\Http\Request;

class AdminReasonController extends Controller
{
    public function index(Request $request)
    {
        $selectedIntakeId = $request->input('intake_id');

        $intakes = Intake::orderByDesc('year')
            ->orderBy('sesi')
            ->get();

        $reasons = AttendanceReason::with(['student', 'trainingClass.intake'])
            ->when($selectedIntakeId, function ($query) use ($selectedIntakeId) {
                $query->whereHas('trainingClass', function ($classQuery) use ($selectedIntakeId) {
                    $classQuery->where('intake_id', $selectedIntakeId);
                });
            })
            ->orderByDesc('submitted_at')
            ->orderByDesc('id')
            ->get();

        return view('admin.reasons.index', compact('intakes', 'selectedIntakeId', 'reasons'));
    }
}
