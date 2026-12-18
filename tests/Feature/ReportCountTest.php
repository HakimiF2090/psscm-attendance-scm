<?php

namespace Tests\Feature;

use App\Models\Attendance;
use App\Models\Batch;
use App\Models\Intake;
use App\Models\Student;
use App\Models\TrainingClass;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

/**
 * CR-003: angka laporan mesti kekal betul selepas query dioptimumkan.
 */
class ReportCountTest extends TestCase
{
    use RefreshDatabase;

    public function test_report_counts_are_correct(): void
    {
        $intake = Intake::factory()->create();
        $batch = Batch::factory()->create();
        $student = Student::factory()->create(['intake_id' => $intake->id, 'batch_id' => $batch->id]);
        $noRecord = Student::factory()->create(['intake_id' => $intake->id, 'batch_id' => $batch->id]);

        foreach (['Hadir', 'Hadir', 'Bersebab', 'Tidak Hadir'] as $status) {
            $class = TrainingClass::factory()->create(['intake_id' => $intake->id]);
            DB::table('class_batch')->insert(['class_id' => $class->id, 'batch_id' => $batch->id]);
            Attendance::factory()->create([
                'class_id' => $class->id,
                'student_id' => $student->id,
                'status' => $status,
            ]);
        }

        $response = $this->actingAs(User::factory()->admin()->create())->get(
            "/admin/attendance/report?intake_id={$intake->id}&batch_id={$batch->id}&submit=1"
        );

        $response->assertOk();
        $response->assertViewHas('overall_hadir', 2);
        $response->assertViewHas('overall_bersebab', 1);
        $response->assertViewHas('overall_tidak_hadir', 1);
        $response->assertViewHas('total_classes', 4);
        $response->assertViewHas('attendance_map', function (array $map) use ($student, $noRecord) {
            return $map[$student->id]['hadir'] == 50
                && $map[$student->id]['total_marked'] === 4
                && $map[$noRecord->id]['total_marked'] === 0;
        });
    }
}
