<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AttendanceReasonSeeder extends Seeder
{
    /**
     * Seed the attendance_reason table with example data.
     */
    public function run(): void
    {
        DB::table('attendance_reason')->insert([
            [
                'id'          => 1,
                'class_id'    => 1,
                'student_id'  => 3,
                'reason_text' => 'Im not feeling well',
                'file_path'   => 'uploads/reasons/reason_3_1_1782514571.pdf',
                'status'      => 'Locked',
                'submitted_at' => '2026-06-26 14:56:11',
                'created_at'  => '2026-06-26 14:56:11',
                'updated_at'  => '2026-06-26 14:57:13',
            ],
        ]);
    }
}
