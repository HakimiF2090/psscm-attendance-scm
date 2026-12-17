<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ClassBatchSeeder extends Seeder
{
    /**
     * Seed the class_batch pivot table with example data.
     */
    public function run(): void
    {
        DB::table('class_batch')->insert([
            [
                'id'         => 1,
                'class_id'   => 1,
                'batch_id'   => 2,
                'created_at' => '2026-06-26 14:46:09',
                'updated_at' => '2026-06-26 14:46:09',
            ],
            [
                'id'         => 2,
                'class_id'   => 1,
                'batch_id'   => 3,
                'created_at' => '2026-06-26 14:46:09',
                'updated_at' => '2026-06-26 14:46:09',
            ],
        ]);
    }
}
