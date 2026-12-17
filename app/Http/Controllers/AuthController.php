<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    /**
     * Show the login form.
     */
    public function showLogin()
    {
        return view('auth.login');
    }

    /**
     * Handle login authentication requests.
     */
    public function login(Request $request)
    {
        $usernameOrEmail = trim($request->input('username'));
        $password = $request->input('password');

        if (empty($usernameOrEmail) || empty($password)) {
            return back()->withInput()->with('error', 'Username/Email and Password are required.');
        }

        // Search user by username or email
        $user = User::where('username', $usernameOrEmail)
                    ->orWhere('email', $usernameOrEmail)
                    ->first();

        $loginSuccess = false;
        $mustChangePassword = false;

        if ($user) {
            // 1. Primary password check
            if (Hash::check($password, $user->password)) {
                $loginSuccess = true;
                $mustChangePassword = $user->must_change_password;

                // Clear any existing temporary password if primary password is used
                $user->temp_password = null;
                $user->temp_password_expires = null;
                $user->save();
            }
            // 2. Temporary password check
            elseif (
                !empty($user->temp_password) &&
                !empty($user->temp_password_expires) &&
                $user->temp_password_expires->isFuture() &&
                Hash::check($password, $user->temp_password)
            ) {
                $loginSuccess = true;
                $mustChangePassword = true;

                // Mark user as must change password since temporary password is used
                $user->must_change_password = true;
                $user->save();
            }
            // 3. Clean up expired temporary password
            elseif (
                !empty($user->temp_password) &&
                !empty($user->temp_password_expires) &&
                $user->temp_password_expires->isPast()
            ) {
                $user->temp_password = null;
                $user->temp_password_expires = null;
                $user->save();
            }
        }

        if ($loginSuccess) {
            // Log user in via Laravel Auth
            Auth::login($user);

            // Regenerate session for security
            $request->session()->regenerate();

            // Redirect based on role and forced password status
            if ($mustChangePassword) {
                return redirect()->route('profile.change')
                    ->with('notice', 'You are using a temporary password. Please change your password before continuing.');
            }

            if ($user->isAdmin()) {
                return redirect()->route('admin.dashboard');
            } else {
                return redirect()->route('student.dashboard');
            }
        }

        return back()->withInput()->with('error', 'Invalid username/email or password.');
    }

    /**
     * Log the user out of the application.
     */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Logged out successfully.');
    }

    /**
     * Show the profile and password change form.
     */
    public function showChangeProfile()
    {
        $user = Auth::user();
        return view('auth.change-profile', compact('user'));
    }

    /**
     * Handle updates to profile details and passwords.
     */
    public function changeProfile(Request $request)
    {
        $user = Auth::user();
        $username = trim($request->input('username', ''));
        $email = trim($request->input('email', ''));
        $newPassword = $request->input('new_password');
        $confirmPassword = $request->input('confirm_password');

        // Validation logic matching the legacy PHP error flows exactly
        if ($username == '') {
            return back()->withInput()->with('error', 'Username is required.');
        }

        if ($email == '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return back()->withInput()->with('error', 'Valid email is required.');
        }

        if ($user->must_change_password && empty($newPassword)) {
            return back()->withInput()->with('error', 'You must set a new password before continuing.');
        }

        if (empty($newPassword) && !empty($confirmPassword)) {
            return back()->withInput()->with('error', 'Please enter your new password.');
        }

        if (!empty($newPassword)) {
            // Strong password rules (8+ chars, 1 upper, 1 lower, 1 digit, 1 special symbol)
            $hasLength = strlen($newPassword) >= 8;
            $hasUpper = preg_match('/[A-Z]/', $newPassword);
            $hasLower = preg_match('/[a-z]/', $newPassword);
            $hasNumber = preg_match('/[0-9]/', $newPassword);
            $hasSymbol = preg_match('/[^A-Za-z0-9]/', $newPassword);

            if (!$hasLength || !$hasUpper || !$hasLower || !$hasNumber || !$hasSymbol) {
                return back()->withInput()->with('error', 'Password must follow all password requirements.');
            }

            if (empty($confirmPassword)) {
                return back()->withInput()->with('error', 'Please confirm your new password.');
            }

            if ($newPassword !== $confirmPassword) {
                return back()->withInput()->with('error', 'New password and confirm password do not match.');
            }
        }

        // Check for duplicate username or email belonging to other users
        $existingUser = User::where('id', '!=', $user->id)
                            ->where(function($query) use ($username, $email) {
                                $query->where('username', $username)
                                      ->orWhere('email', $email);
                            })
                            ->first();

        if ($existingUser) {
            return back()->withInput()->with('error', 'Username or email already exists.');
        }

        // Apply profile updates
        $user->username = $username;
        $user->email = $email;
        
        if (!empty($newPassword)) {
            $user->password = Hash::make($newPassword);
        }

        // Clear forced password flags and temporary password columns
        $user->must_change_password = false;
        $user->temp_password = null;
        $user->temp_password_expires = null;
        $user->save();

        // Redirect based on role
        if ($user->isAdmin()) {
            return redirect()->route('admin.dashboard')->with('success', 'Profile updated successfully.');
        } else {
            return redirect()->route('student.dashboard')->with('success', 'Profile updated successfully.');
        }
    }
}
