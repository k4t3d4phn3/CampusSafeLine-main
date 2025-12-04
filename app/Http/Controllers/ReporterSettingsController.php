<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Storage;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class ReporterSettingsController extends Controller
{
    /**
     * Display the settings page.
     *
     * @return \Illuminate\View\View
     */
    public function index(): \Illuminate\View\View
    {
        return view('reporter.settings');
    }

    /**
     * Update the user's profile information.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function updatePhoto(Request $request)
{
    $request->validate([
        'profile_photo' => 'required|image|mimes:jpg,jpeg,png|max:2048'
    ]);

    $user = auth()->user();

    // Delete old photo if exists
    if ($user->profile_photo && Storage::disk('public')->exists('profile_photos/' . $user->profile_photo)) {
        Storage::disk('public')->delete('profile_photos/' . $user->profile_photo);
    }

    // Save new photo
    $filename = time() . '_' . $request->file('profile_photo')->getClientOriginalName();
    $request->file('profile_photo')->storeAs('profile_photos', $filename, 'public');

    // Update user record
    $user->profile_photo = $filename;
    $user->save();

    return back()->with('status', 'Profile photo updated successfully!');
}
    /**
     * Update the user's password.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function updatePassword(Request $request): \Illuminate\Http\RedirectResponse
    {
        $request->validate([
            'current_password' => ['required', 'current_password:web'],
            'password' => ['required', 'confirmed', Password::defaults(), 'different:current_password'],
            'password_confirmation' => ['required'],
        ]);

        /** @var \App\Models\User $user */
        $user = User::find(Auth::id());
        
        if (!$user) {
            return back()->with('error', 'User not found.');
        }

        $user->password = Hash::make($request->password);
        $user->save();

        return back()->with('status', 'Password updated successfully.');
    }
public function updateProfile(Request $request)
{
    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:users,email,' . Auth::id(),
        'student_id' => 'nullable|string|max:50',
    ]);

    $user = Auth::user();
    $user->update($request->only('name', 'email', 'student_id'));

    return back()->with('status', 'Profile updated successfully.');
}
}