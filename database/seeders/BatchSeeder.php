<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BatchSeeder extends Seeder
{
    /**
     * Seed the batch table with example data.
     */
    public function run(): void
    {
        DB::table('batch')->insert([
            [
                'id'         => 1,
                'batch_no'   => '36',
                'created_at' => '2026-06-26 14:42:48',
                'updated_at' => '2026-06-26 14:42:48',
            ],
            [
                'id'         => 2,
                'batch_no'   => '37',
                'created_at' => '2026-06-26 14:43:10',
                'updated_at' => '2026-06-26 14:43:10',
            ],
            [
                'id'         => 3,
                'batch_no'   => '38',
                'created_at' => '2026-06-26 14:43:44',
                'updated_at' => '2026-06-26 14:43:44',
            ],
        ]);
    }
}
