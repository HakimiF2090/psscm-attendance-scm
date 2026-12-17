<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class StudentSeeder extends Seeder
{
    /**
     * Seed the student table with example data.
     */
    public function run(): void
    {
        DB::table('student')->insert([
            [
                'id'         => 1,
                'nama'       => 'PELAJAR DEMO SATU',
                'no'         => '0100000000',
                'email'      => 'student1@example.com',
                'intake_id'  => 1,
                'batch_id'   => 1,
                'created_at' => '2026-06-26 14:44:27',
                'updated_at' => '2026-06-26 14:44:27',
            ],
            [
                'id'         => 2,
                'nama'       => 'PELAJAR DEMO DUA',
                'no'         => '0100000000',
                'email'      => 'student2@example.com',
                'intake_id'  => 1,
                'batch_id'   => 2,
                'created_at' => '2026-06-26 14:44:50',
                'updated_at' => '2026-06-26 14:44:50',
            ],
            [
                'id'         => 3,
                'nama'       => 'PELAJAR DEMO TIGA',
                'no'         => '0100000000',
                'email'      => 'student3@example.com',
                'intake_id'  => 3,
                'batch_id'   => 3,
                'created_at' => '2026-06-26 14:45:17',
                'updated_at' => '2026-06-26 14:45:17',
            ],
        ]);
    }
}
