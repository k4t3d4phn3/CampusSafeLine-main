<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Hash;



class AdminUserController extends Controller
{

    public function create()
{
    return view('admin.add-user');
}

public function index()
{
    $users = User::paginate(10); 
    return view('admin.users', compact('users'));
}



public function store(Request $request)
{

    
    // Validate the incoming request
    $data = $request->validate([
        'name' => 'required|string|max:255',
        'email' => [
            'required',
            'email',
            'max:255',
            Rule::unique('users'), 
        ],
        'role' => ['required', Rule::in(['officer','admin'])], 
        'is_active' => 'required|boolean',
        'password' => 'required|string|min:8|confirmed', 
    ]);

    // Create the new user
    User::create([
        'name' => $data['name'],
        'email' => $data['email'],
        'role' => $data['role'],
        'is_active' => $data['is_active'],
        'password' => Hash::make($data['password']), // hash password
    ]);

    return redirect()->route('admin.users')->with('success', 'User added successfully.');
}
    public function users(Request $request)
    {
        $query = User::query();

        // Role filter
        if ($request->role) {
            $query->where('role', $request->role);
        }

        // Status filter using is_active
        if ($request->is_active !== null && $request->is_active !== '') {
            $query->where('is_active', $request->is_active);
        }

        // Search filter
        if ($request->search) {
            $query->where(function($q) use ($request) {
                $q->where('name', 'like', '%'.$request->search.'%')
                  ->orWhere('email', 'like', '%'.$request->search.'%');
            });
        }

        $users = $query->paginate(10);

        return view('admin.users', compact('users'));
    }


public function edit(User $user)
{
    // Prevent editing admins
    if ($user->role === 'admin') {
        return redirect()->route('admin.users')->with('error', 'Cannot edit admin users.');
    }

    return view('admin.edit-users', compact('user'));
}

public function update(Request $request, User $user)
{
    // Prevent editing admins
    if ($user->role === 'admin') {
        return redirect()->route('admin.users')->with('error', 'Cannot edit admin users.');
    }

    $data = $request->validate([
        'name' => 'required|string|max:255',
        'email' => [
            'required','email','max:255',
            Rule::unique('users')->ignore($user->id),
        ],
        'role' => ['required', Rule::in(['officer','admin','reporter'])], 
        'is_active' => 'required|boolean',
    ]);

    $user->update($data);

    return redirect()->route('admin.users')->with('success', 'User updated successfully.');
}
public function destroy(User $user)
{
    // Prevent deleting admins
    if ($user->role === 'admin') {
        return redirect()->route('admin.users')->with('error', 'Cannot delete admin users.');
    }

    $user->delete();

    return redirect()->route('admin.users')->with('success', 'User deleted successfully.');
}

}
