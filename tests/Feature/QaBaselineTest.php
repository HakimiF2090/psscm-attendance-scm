<?php

namespace Tests\Feature;

use App\Models\Attendance;
use App\Models\Batch;
use App\Models\Intake;
use App\Models\Student;
use App\Models\TrainingClass;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class QaBaselineTest extends TestCase
{
    use RefreshDatabase;

    private const PASSWORD = 'QaBaseline1!';

    // TC-001: Login by username.
    public function test_admin_can_login_with_valid_username_and_password(): void
    {
        $admin = User::factory()->admin()->create(['password' => Hash::make(self::PASSWORD)]);

        $this->post('/login', ['username' => $admin->username, 'password' => self::PASSWORD])
            ->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($admin);
    }

    // TC-001: Login by email.
    public function test_student_can_login_with_valid_email_and_password(): void
    {
        $student = User::factory()->create(['password' => Hash::make(self::PASSWORD)]);

        $this->post('/login', ['username' => $student->email, 'password' => self::PASSWORD])
            ->assertRedirect(route('student.dashboard'));
        $this->assertAuthenticatedAs($student);
    }

    // TC-002: Invalid password.
    public function test_wrong_password_does_not_authenticate(): void
    {
        $user = User::factory()->create(['password' => Hash::make(self::PASSWORD)]);

        $this->from('/login')->post('/login', ['username' => $user->email, 'password' => 'Incorrect1!'])
            ->assertRedirect('/login')->assertSessionHas('error');
        $this->assertGuest();
    }

    // TC-003: Valid temporary password forces a password change.
    public function test_valid_temporary_password_redirects_to_profile_change(): void
    {
        $user = User::factory()->create([
            'password' => Hash::make(self::PASSWORD),
            'temp_password' => Hash::make('TempQa123!'),
            'temp_password_expires' => now()->addMinutes(30),
        ]);

        $this->post('/login', ['username' => $user->email, 'password' => 'TempQa123!'])
            ->assertRedirect(route('profile.change'));
        $this->assertAuthenticatedAs($user);
        $this->assertTrue($user->fresh()->must_change_password);
        $this->get(route('student.dashboard'))->assertRedirect(route('profile.change'));
    }

    // TC-003: Expired temporary password is rejected.
    public function test_expired_temporary_password_is_rejected(): void
    {
        $user = User::factory()->create([
            'password' => Hash::make(self::PASSWORD),
            'temp_password' => Hash::make('TempQa123!'),
            'temp_password_expires' => now()->subMinute(),
        ]);

        $this->from('/login')->post('/login', ['username' => $user->email, 'password' => 'TempQa123!'])
            ->assertRedirect('/login')->assertSessionHas('error');
        $this->assertGuest();
    }

    // TC-004: Duplicate intake rejected without a second record.
    public function test_duplicate_intake_is_rejected(): void
    {
        $admin = User::factory()->admin()->create();
        Intake::create(['year' => 2027, 'sesi' => '1']);

        $this->actingAs($admin)->from(route('admin.intakes.create'))
            ->post(route('admin.intakes.store'), ['year' => 2027, 'sesi' => '1'])
            ->assertRedirect(route('admin.intakes.create'))->assertSessionHas('error');
        $this->assertDatabaseCount('intake', 1);
    }

    // TC-005: New batch linked to an intake.
    public function test_admin_can_link_batch_to_intake(): void
    {
        $admin = User::factory()->admin()->create();
        $intake = Intake::create(['year' => 2027, 'sesi' => '1']);

        $this->actingAs($admin)->post(route('admin.batches.store'), [
            'batch_no' => '40', 'intake_id' => $intake->id,
        ])->assertRedirect(route('admin.batches.index'));

        $batch = Batch::where('batch_no', '40')->firstOrFail();
        $this->assertDatabaseHas('batch_intake', ['batch_id' => $batch->id, 'intake_id' => $intake->id]);
    }

    // TC-006: Student creation automatically provisions a login.
    public function test_admin_can_create_student_and_linked_login(): void
    {
        $admin = User::factory()->admin()->create();
        $intake = Intake::create(['year' => 2027, 'sesi' => '1']);
        $batch = Batch::create(['batch_no' => '40']);
        $batch->intakes()->attach($intake->id);

        $this->actingAs($admin)->post(route('admin.students.store'), [
            'nama' => 'QA STUDENT', 'no' => '0123456789', 'email' => 'qa-student@example.test',
            'intake_id' => $intake->id, 'batch_id' => $batch->id,
        ])->assertRedirect(route('admin.students.index'));

        $student = Student::where('email', 'qa-student@example.test')->firstOrFail();
        $this->assertDatabaseHas('users', [
            'email' => $student->email, 'role' => 'user', 'must_change_password' => true,
        ]);
        $linked = User::where('email', $student->email)->firstOrFail();
        $this->assertNotEmpty($linked->password);
        $this->assertNotSame('unknown', password_get_info($linked->password)['algoName']);
    }

    // TC-007: Valid class creation.
    public function test_admin_can_create_class_with_assigned_batch(): void
    {
        $admin = User::factory()->admin()->create();
        $date = now()->addDays(2);
        $intake = Intake::create(['year' => $date->year, 'sesi' => '1']);
        $batch = Batch::create(['batch_no' => '40']);
        $batch->intakes()->attach($intake->id);

        $this->actingAs($admin)->post(route('admin.classes.store'), [
            'intake_id' => $intake->id, 'date' => $date->toDateString(),
            'time' => '21:00', 'batches' => [$batch->id],
        ])->assertRedirect(route('admin.classes.index'));

        $class = TrainingClass::firstOrFail();
        $this->assertDatabaseHas('class_batch', ['class_id' => $class->id, 'batch_id' => $batch->id]);
    }

    // TC-008: Mark attendance for two eligible students.
    public function test_admin_can_save_attendance(): void
    {
        [$admin, $class, $first, $second] = $this->attendanceFixture();

        $this->actingAs($admin)->post(route('admin.attendance.store', $class), [
            'status' => [$first->id => 'Hadir', $second->id => 'Tidak Hadir'],
        ])->assertRedirect(route('admin.attendance.mark', $class));

        $this->assertDatabaseHas('attendance', [
            'class_id' => $class->id, 'student_id' => $first->id, 'status' => 'Hadir',
        ]);
        $this->assertDatabaseHas('attendance', [
            'class_id' => $class->id, 'student_id' => $second->id, 'status' => 'Tidak Hadir',
        ]);
    }

    // TC-009: One of two marked students present = 50%.
    public function test_report_calculates_attendance_percentages(): void
    {
        [$admin, $class, $first, $second, $intake, $batch] = $this->attendanceFixture();
        Attendance::create(['class_id' => $class->id, 'student_id' => $first->id, 'status' => 'Hadir']);
        Attendance::create(['class_id' => $class->id, 'student_id' => $second->id, 'status' => 'Tidak Hadir']);

        $this->actingAs($admin)->get(route('admin.attendance.report', [
            'intake_id' => $intake->id, 'batch_id' => $batch->id, 'submit' => 1,
        ]))->assertOk()
            ->assertViewHas('overall_total_marked', 2)
            ->assertViewHas('overall_hadir_percent', fn ($value) => (float) $value === 50.0)
            ->assertViewHas('overall_tidak_hadir_percent', fn ($value) => (float) $value === 50.0)
            ->assertViewHas('overall_bersebab_percent', fn ($value) => (float) $value === 0.0);
    }

    // TC-013: Guest, student and admin cannot access unauthorized areas.
    public function test_guest_cannot_access_admin_dashboard(): void
    {
        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));
    }

    public function test_student_cannot_access_admin_dashboard(): void
    {
        $this->actingAs(User::factory()->create())
            ->get(route('admin.dashboard'))->assertRedirect(route('student.dashboard'));
    }

    public function test_admin_cannot_access_student_dashboard(): void
    {
        $this->actingAs(User::factory()->admin()->create())
            ->get(route('student.dashboard'))->assertRedirect(route('admin.dashboard'));
    }

    // TC-014: Public pages require no login.
    public function test_public_information_pages_are_accessible_to_guests(): void
    {
        foreach (['/', '/about', '/credit'] as $path) {
            $this->get($path)->assertOk();
        }
        $this->assertGuest();
    }

    // TC-015: Weak password is rejected and hash is unchanged.
    public function test_weak_password_is_rejected(): void
    {
        $user = User::factory()->create(['password' => Hash::make(self::PASSWORD)]);
        $this->actingAs($user)->from(route('profile.change'))->post(route('profile.change'), [
            'username' => $user->username, 'email' => $user->email,
            'new_password' => 'weak', 'confirm_password' => 'weak',
        ])->assertRedirect(route('profile.change'))->assertSessionHas('error');

        $this->assertTrue(Hash::check(self::PASSWORD, $user->fresh()->password));
    }

    // TC-016: Strong profile password is saved as a hash.
    public function test_profile_password_change_stores_hash_not_plain_text(): void
    {
        $user = User::factory()->create(['password' => Hash::make(self::PASSWORD)]);
        $new = 'NewBaseline2!';
        $this->actingAs($user)->post(route('profile.change'), [
            'username' => $user->username, 'email' => $user->email,
            'new_password' => $new, 'confirm_password' => $new,
        ])->assertRedirect(route('student.dashboard'));

        $stored = $user->fresh()->password;
        $this->assertNotSame($new, $stored);
        $this->assertTrue(Hash::check($new, $stored));
    }

    // TC-017: Student can update only their own contact number.
    public function test_student_can_update_own_phone_number(): void
    {
        [, , $first, $second] = $this->attendanceFixture();
        $user = User::factory()->create(['email' => $first->email]);
        $previousOther = $second->no;

        $this->actingAs($user)->from(route('student.dashboard'))->post(route('student.phone.update'), [
            'no' => '0198765432',
        ])->assertRedirect(route('student.dashboard'))->assertSessionHas('success');

        $this->assertSame('0198765432', $first->fresh()->no);
        $this->assertSame($previousOther, $second->fresh()->no);
    }

    private function attendanceFixture(): array
    {
        $admin = User::factory()->admin()->create();
        $intake = Intake::create(['year' => 2027, 'sesi' => '1']);
        $batch = Batch::create(['batch_no' => '40']);
        $batch->intakes()->attach($intake->id);
        $class = TrainingClass::create(['intake_id' => $intake->id, 'date' => '2027-01-04', 'time' => '21:00:00']);
        $class->batches()->attach($batch->id);
        $first = Student::create([
            'nama' => 'QA STUDENT ONE', 'no' => '0123456789', 'email' => 'qa-one@example.test',
            'intake_id' => $intake->id, 'batch_id' => $batch->id,
        ]);
        $second = Student::create([
            'nama' => 'QA STUDENT TWO', 'no' => '0134567890', 'email' => 'qa-two@example.test',
            'intake_id' => $intake->id, 'batch_id' => $batch->id,
        ]);
        return [$admin, $class, $first, $second, $intake, $batch];
    }
}
