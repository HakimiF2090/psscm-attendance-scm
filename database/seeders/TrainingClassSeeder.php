<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TrainingClassSeeder extends Seeder
{
    /**
     * Seed the classes table with example data.
     */
    public function run(): void
    {
        DB::table('classes')->insert([
            [
                'id'         => 1,
                'date'       => '2027-01-04',
                'time'       => '21:00:00',
                'intake_id'  => 3,
                'created_at' => '2026-06-26 14:46:09',
                'updated_at' => '2026-06-26 14:46:09',
            ],
        ]);
    }
}
