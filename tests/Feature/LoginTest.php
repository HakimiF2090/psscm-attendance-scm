<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

/**
 * CR-001: kata laluan sah mesti boleh digunakan untuk log masuk.
 */
class LoginTest extends TestCase
{
    use RefreshDatabase;

    public static function validPasswords(): array
    {
        return [
            'kata laluan biasa' => ['Baru@1234'],
            'ada ruang di hujung' => ['Baru@1234 '],
            'ada ruang di depan' => [' Baru@1234'],
        ];
    }

    #[DataProvider('validPasswords')]
    public function test_user_can_login_with_the_password_they_just_set(string $newPassword): void
    {
        $user = User::factory()->admin()->create();

        $this->actingAs($user)->post('/change-profile', [
            'username' => $user->username,
            'email' => $user->email,
            'new_password' => $newPassword,
            'confirm_password' => $newPassword,
        ])->assertRedirect(route('admin.dashboard'));

        $this->post('/logout');
        $this->assertGuest();

        $this->post('/login', [
            'username' => $user->username,
            'password' => $newPassword,
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($user->fresh());
    }

    public function test_wrong_password_is_still_rejected(): void
    {
        $user = User::factory()->admin()->create();

        $this->post('/login', [
            'username' => $user->username,
            'password' => 'salah',
        ])->assertSessionHas('error');

        $this->assertGuest();
    }
}
