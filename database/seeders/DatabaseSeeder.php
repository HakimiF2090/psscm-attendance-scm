<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * Seeders are called in dependency order so that foreign-key
     * constraints are satisfied at every step:
     *
     *  1. intake          — no foreign keys
     *  2. batch           — no foreign keys
     *  3. users           — no foreign keys
     *  4. batch_intake    — FK → intake, batch
     *  5. student         — FK → intake, batch
     *  6. homepage_images — no foreign keys
     *  7. classes         — FK → intake
     *  8. class_batch     — FK → classes, batch
     *  9. attendance      — FK → classes, student
     * 10. attendance_reason — FK → classes, student
     */
    public function run(): void
    {
        $this->call([
            IntakeSeeder::class,
            BatchSeeder::class,
            UserSeeder::class,
            BatchIntakeSeeder::class,
            StudentSeeder::class,
            HomepageImageSeeder::class,
            TrainingClassSeeder::class,
            ClassBatchSeeder::class,
            AttendanceSeeder::class,
            AttendanceReasonSeeder::class,
        ]);
    }
}
