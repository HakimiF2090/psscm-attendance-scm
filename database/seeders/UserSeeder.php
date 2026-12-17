<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Seed the users table with example data.
     *
     * All demo accounts use the password below so that
     * the example login credentials work out of the box.
     * The password for every demo account is 'Demo@1234'. Student accounts use
     * must_change_password = 1, matching the dump.
     */
    public function run(): void
    {
        DB::table('users')->insert([
            [
                'id'                   => 1,
                'username'             => 'admin',
                'email'                => 'admin@example.com',
                // Pre-hashed 'Demo@1234' — demo sahaja
                'password'             => '$2y$12$h8YnLdi3I29vK7sWGcxvju5plFsHnfhLtJB/0PHvLMBtyycmEyruS',
                'role'                 => 'admin',
                'must_change_password' => 0,
                'temp_password'        => null,
                'temp_password_expires' => null,
                'created_at'           => '2026-06-26 09:05:58',
                'updated_at'           => '2026-06-26 13:07:18',
            ],
            [
                'id'                   => 2,
                'username'             => 'student_1',
                'email'                => 'student1@example.com',
                'password'             => '$2y$12$h8YnLdi3I29vK7sWGcxvju5plFsHnfhLtJB/0PHvLMBtyycmEyruS',
                'role'                 => 'user',
                'must_change_password' => 1,
                'temp_password'        => null,
                'temp_password_expires' => null,
                'created_at'           => '2026-06-26 14:44:27',
                'updated_at'           => '2026-06-26 14:44:27',
            ],
            [
                'id'                   => 3,
                'username'             => 'student_2',
                'email'                => 'student2@example.com',
                'password'             => '$2y$12$h8YnLdi3I29vK7sWGcxvju5plFsHnfhLtJB/0PHvLMBtyycmEyruS',
                'role'                 => 'user',
                'must_change_password' => 1,
                'temp_password'        => null,
                'temp_password_expires' => null,
                'created_at'           => '2026-06-26 14:44:50',
                'updated_at'           => '2026-06-26 14:44:50',
            ],
            [
                'id'                   => 4,
                'username'             => 'student_3',
                'email'                => 'student3@example.com',
                'password'             => '$2y$12$h8YnLdi3I29vK7sWGcxvju5plFsHnfhLtJB/0PHvLMBtyycmEyruS',
                'role'                 => 'user',
                'must_change_password' => 0,
                'temp_password'        => null,
                'temp_password_expires' => null,
                'created_at'           => '2026-06-26 14:45:17',
                'updated_at'           => '2026-06-26 14:55:39',
            ],
        ]);
    }
}
