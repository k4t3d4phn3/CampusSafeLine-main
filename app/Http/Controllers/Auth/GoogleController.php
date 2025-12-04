<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;
use App\Models\User;
use Exception;

class GoogleController extends Controller
{
    /**
     * Redirect to Google.
     */
    public function redirectToGoogle()
    {
        return Socialite::driver('google')->redirect();
    }

    /**
     * Handle callback from Google.
     */
    public function handleGoogleCallback()
    {
        try {
            $googleUser = Socialite::driver('google')->user();

            // ✅ Allow only CATSU school emails
            if (!str_ends_with($googleUser->getEmail(), '@catsu.edu.ph')) {
                return redirect('/login')->withErrors([
                    'email' => 'Only CATSU school email addresses are allowed.',
                ]);
            }

            // Find or create the user
            $user = User::where('email', $googleUser->getEmail())->first();

            if (!$user) {
                $user = User::create([
                    'name' => $googleUser->getName(),
                    'email' => $googleUser->getEmail(),
                    'password' => bcrypt(str()->random(16)), // random password
                    'role' => 'reporter', // default role
                ]);
            }

            Auth::login($user);

            // Redirect based on role
            $role = $user->role;
            return redirect()->route(
                $role === 'admin'
                    ? 'admin.dashboard'
                    : ($role === 'officer'
                        ? 'officer.dashboard'
                        : 'reporter.dashboard')
            );
        } catch (Exception $e) {
            return redirect('/login')->withErrors([
                'google' => 'Google login failed: ' . $e->getMessage(),
            ]);
        }
    }
}
