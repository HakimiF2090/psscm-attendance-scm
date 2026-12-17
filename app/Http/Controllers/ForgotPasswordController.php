<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Throwable;

class ForgotPasswordController extends Controller
{
    public function show()
    {
        return view('auth.forgot-password');
    }

    public function sendTempPassword(Request $request)
    {
        $request->validate([
            'username_or_email' => ['required', 'string', 'max:100'],
        ]);

        $identifier = trim($request->input('username_or_email'));

        $user = User::where('username', $identifier)
            ->orWhere('email', $identifier)
            ->first();

        if (! $user) {
            return back()
                ->withInput()
                ->with('error', 'User account not found. Please check the username or email.');
        }

        if (empty($user->email)) {
            return back()
                ->withInput()
                ->with('error', 'This account does not have an email address. Please contact the administrator.');
        }

        $temporaryPassword = 'Temp@' . Str::upper(Str::random(6));

        $user->temp_password = Hash::make($temporaryPassword);
        $user->temp_password_expires = now()->addMinutes(30);
        $user->must_change_password = true;
        $user->save();

        $studentName = Student::where('email', $user->email)->value('nama');

        $displayName = $studentName ?: $user->username;

        try {
            Mail::raw(
                "Assalamualaikum / Hello {$displayName},\n\n" .
                "A temporary password has been generated for your PSSCM UPSI Attendance account.\n\n" .
                "Temporary Password: {$temporaryPassword}\n\n" .
                "This password expires in 30 minutes. After login, you must change your password immediately.\n\n" .
                "If you did not request this password reset, please contact the system administrator.",
                function ($message) use ($user) {
                    $message->to($user->email)
                        ->subject('PSSCM UPSI Attendance - Temporary Password');
                }
            );
        } catch (Throwable $e) {
            return back()
                ->withInput()
                ->with('error', 'Temporary password was created, but email failed to send. Please check your MAIL settings in .env.');
        }

        return back()
            ->with('success', 'Temporary password has been sent to your registered email address. Please check your inbox or spam folder.');
    }
}
