<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    /**
     * Show the login form.
     */
    public function create()
    {
        return view('auth.login');
    }

    /**
     * Handle login form submission.
     */
    public function store(LoginRequest $request)
    {
        // Authenticate user credentials
        $request->authenticate();
        $request->session()->regenerate();

        $user = Auth::user();

        // Redirect based on user role
        return match ($user->role) {
            'admin'   => redirect()->route('admin.dashboard'),
            'officer' => redirect()->route('officer.dashboard'),
            default   => redirect()->route('reporter.dashboard'),
        };
    }

    /**
     * Log out the user.
     */
    public function destroy(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}
