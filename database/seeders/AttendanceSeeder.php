<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AttendanceSeeder extends Seeder
{
    /**
     * Seed the attendance table with example data.
     */
    public function run(): void
    {
        DB::table('attendance')->insert([
            [
                'id'         => 3,
                'class_id'   => 1,
                'student_id' => 2,
                'status'     => 'Tidak Hadir',
                'created_at' => '2026-06-26 14:57:13',
                'updated_at' => '2026-06-26 14:57:13',
            ],
            [
                'id'         => 4,
                'class_id'   => 1,
                'student_id' => 3,
                'status'     => 'Bersebab',
                'created_at' => '2026-06-26 14:57:13',
                'updated_at' => '2026-06-26 14:57:13',
            ],
        ]);
    }
}
