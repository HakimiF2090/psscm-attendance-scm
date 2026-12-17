<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class IntakeSeeder extends Seeder
{
    /**
     * Seed the intake table with example data.
     */
    public function run(): void
    {
        DB::table('intake')->insert([
            [
                'id'         => 1,
                'year'       => '2026',
                'sesi'       => '1',
                'created_at' => '2026-06-26 14:42:12',
                'updated_at' => '2026-06-26 14:42:12',
            ],
            [
                'id'         => 2,
                'year'       => '2026',
                'sesi'       => '2',
                'created_at' => '2026-06-26 14:42:21',
                'updated_at' => '2026-06-26 14:42:21',
            ],
            [
                'id'         => 3,
                'year'       => '2027',
                'sesi'       => '1',
                'created_at' => '2026-06-26 14:42:33',
                'updated_at' => '2026-06-26 14:42:33',
            ],
        ]);
    }
}
