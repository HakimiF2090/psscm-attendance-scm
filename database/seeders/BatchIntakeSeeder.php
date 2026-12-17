<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BatchIntakeSeeder extends Seeder
{
    /**
     * Seed the batch_intake pivot table with example data.
     */
    public function run(): void
    {
        DB::table('batch_intake')->insert([
            [
                'id'         => 1,
                'batch_id'   => 1,
                'intake_id'  => 1,
                'created_at' => '2026-06-26 14:42:48',
                'updated_at' => '2026-06-26 14:42:48',
            ],
            [
                'id'         => 2,
                'batch_id'   => 2,
                'intake_id'  => 1,
                'created_at' => '2026-06-26 14:43:10',
                'updated_at' => '2026-06-26 14:43:10',
            ],
            [
                'id'         => 3,
                'batch_id'   => 1,
                'intake_id'  => 2,
                'created_at' => '2026-06-26 14:43:20',
                'updated_at' => '2026-06-26 14:43:20',
            ],
            [
                'id'         => 4,
                'batch_id'   => 2,
                'intake_id'  => 2,
                'created_at' => '2026-06-26 14:43:30',
                'updated_at' => '2026-06-26 14:43:30',
            ],
            [
                'id'         => 5,
                'batch_id'   => 3,
                'intake_id'  => 3,
                'created_at' => '2026-06-26 14:43:44',
                'updated_at' => '2026-06-26 14:43:44',
            ],
            [
                'id'         => 6,
                'batch_id'   => 2,
                'intake_id'  => 3,
                'created_at' => '2026-06-26 14:43:54',
                'updated_at' => '2026-06-26 14:43:54',
            ],
        ]);
    }
}
