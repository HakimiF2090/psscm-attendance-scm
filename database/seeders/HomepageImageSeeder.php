<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class HomepageImageSeeder extends Seeder
{
    /**
     * Seed the homepage_images table with example data.
     */
    public function run(): void
    {
        DB::table('homepage_images')->insert([
            [
                'id'         => 22,
                'image_key'  => 'main_group',
                'title'      => 'Main Committee Image',
                'image_path' => 'Image/homepage_uploads/main_group_1782513601.png',
                'created_at' => '2026-06-26 14:40:01',
                'updated_at' => '2026-06-26 14:40:01',
            ],
            [
                'id'         => 23,
                'image_key'  => 'card1',
                'title'      => 'Profile Card 1',
                'image_path' => 'Image/homepage_uploads/card1_1782513608.jpg',
                'created_at' => '2026-06-26 14:40:08',
                'updated_at' => '2026-06-26 14:40:08',
            ],
            [
                'id'         => 25,
                'image_key'  => 'card3',
                'title'      => 'Profile Card 3',
                'image_path' => 'Image/homepage_uploads/card3_1782513621.jpg',
                'created_at' => '2026-06-26 14:40:21',
                'updated_at' => '2026-06-26 14:40:21',
            ],
            [
                'id'         => 26,
                'image_key'  => 'card2',
                'title'      => 'Profile Card 2',
                'image_path' => 'Image/homepage_uploads/card2_1782513633.jpg',
                'created_at' => '2026-06-26 14:40:33',
                'updated_at' => '2026-06-26 14:40:33',
            ],
            [
                'id'         => 27,
                'image_key'  => 'card4',
                'title'      => 'Profile Card 4',
                'image_path' => 'Image/homepage_uploads/card4_1782513642.jpg',
                'created_at' => '2026-06-26 14:40:42',
                'updated_at' => '2026-06-26 14:40:42',
            ],
            [
                'id'         => 29,
                'image_key'  => 'card5',
                'title'      => 'Profile Card 5',
                'image_path' => 'Image/homepage_uploads/card5_1782513675.jpeg',
                'created_at' => '2026-06-26 14:41:15',
                'updated_at' => '2026-06-26 14:41:15',
            ],
        ]);
    }
}
