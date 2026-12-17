<?php

namespace Tests\Feature;

use App\Models\Attendance;
use App\Models\AttendanceReason;
use App\Models\Batch;
use App\Models\HomepageImage;
use App\Models\Intake;
use App\Models\Student;
use App\Models\TrainingClass;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FactoryTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test all factories can create models successfully.
     */
    public function test_all_factories_can_create_models(): void
    {
        $user = User::factory()->create();
        $this->assertInstanceOf(User::class, $user);
        $this->assertDatabaseHas('users', ['id' => $user->id]);

        $intake = Intake::factory()->create();
        $this->assertInstanceOf(Intake::class, $intake);
        $this->assertDatabaseHas('intake', ['id' => $intake->id]);

        $batch = Batch::factory()->create();
        $this->assertInstanceOf(Batch::class, $batch);
        $this->assertDatabaseHas('batch', ['id' => $batch->id]);

        $student = Student::factory()->create();
        $this->assertInstanceOf(Student::class, $student);
        $this->assertDatabaseHas('student', ['id' => $student->id]);

        $class = TrainingClass::factory()->create();
        $this->assertInstanceOf(TrainingClass::class, $class);
        $this->assertDatabaseHas('classes', ['id' => $class->id]);

        $attendance = Attendance::factory()->create();
        $this->assertInstanceOf(Attendance::class, $attendance);
        $this->assertDatabaseHas('attendance', ['id' => $attendance->id]);

        $reason = AttendanceReason::factory()->create();
        $this->assertInstanceOf(AttendanceReason::class, $reason);
        $this->assertDatabaseHas('attendance_reason', ['id' => $reason->id]);

        $image = HomepageImage::factory()->create();
        $this->assertInstanceOf(HomepageImage::class, $image);
        $this->assertDatabaseHas('homepage_images', ['id' => $image->id]);
    }

    /**
     * Test the DatabaseSeeder seeds the exact example data from the SQL dump.
     */
    public function test_database_seeder_runs_successfully(): void
    {
        $this->seed();

        // intake
        $this->assertDatabaseHas('intake', ['id' => 1, 'year' => '2026', 'sesi' => '1']);
        $this->assertDatabaseHas('intake', ['id' => 3, 'year' => '2027', 'sesi' => '1']);

        // batch
        $this->assertDatabaseHas('batch', ['id' => 1, 'batch_no' => '36']);
        $this->assertDatabaseHas('batch', ['id' => 3, 'batch_no' => '38']);

        // users
        $this->assertDatabaseHas('users', ['username' => 'admin',     'email' => 'admin@example.com',            'role' => 'admin']);
        $this->assertDatabaseHas('users', ['username' => 'student_1', 'email' => 'student1@example.com',        'role' => 'user']);
        $this->assertDatabaseHas('users', ['username' => 'student_2', 'email' => 'student2@example.com',  'role' => 'user']);
        $this->assertDatabaseHas('users', ['username' => 'student_3',    'email' => 'student3@example.com',       'role' => 'user']);

        // batch_intake
        $this->assertDatabaseHas('batch_intake', ['batch_id' => 1, 'intake_id' => 1]);
        $this->assertDatabaseHas('batch_intake', ['batch_id' => 2, 'intake_id' => 3]);

        // student
        $this->assertDatabaseHas('student', ['id' => 1, 'nama' => 'PELAJAR DEMO SATU', 'email' => 'student1@example.com']);
        $this->assertDatabaseHas('student', ['id' => 3, 'nama' => 'PELAJAR DEMO TIGA',  'email' => 'student3@example.com']);

        // homepage_images
        $this->assertDatabaseHas('homepage_images', ['id' => 22, 'image_key' => 'main_group']);
        $this->assertDatabaseHas('homepage_images', ['id' => 29, 'image_key' => 'card5']);

        // classes
        $this->assertDatabaseHas('classes', ['id' => 1, 'date' => '2027-01-04', 'time' => '21:00:00', 'intake_id' => 3]);

        // class_batch
        $this->assertDatabaseHas('class_batch', ['class_id' => 1, 'batch_id' => 2]);
        $this->assertDatabaseHas('class_batch', ['class_id' => 1, 'batch_id' => 3]);

        // attendance
        $this->assertDatabaseHas('attendance', ['id' => 3, 'class_id' => 1, 'student_id' => 2, 'status' => 'Tidak Hadir']);
        $this->assertDatabaseHas('attendance', ['id' => 4, 'class_id' => 1, 'student_id' => 3, 'status' => 'Bersebab']);

        // attendance_reason
        $this->assertDatabaseHas('attendance_reason', [
            'id'          => 1,
            'class_id'    => 1,
            'student_id'  => 3,
            'reason_text' => 'Im not feeling well',
            'status'      => 'Locked',
        ]);
    }
}
