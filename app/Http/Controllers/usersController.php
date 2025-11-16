<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash; // <-- Add this import
use App\Models\User;
class UsersController extends Controller
{
    // Show users page
    public function admin_users()
    {
        // Fetch all users
        $users = User::all();

        // Pass users to the view
        return view('admin.admin_users', compact('users'));
    }

    public function updatePassword(Request $request)
{
    $request->validate([
        'current_password' => ['required', 'current_password'],
        'new_password' => ['required', 'string', 'min:8', 'confirmed'],
    ]);

    Auth::user()->update([
        'password' => Hash::make($request->new_password)
    ]);

    return back()->with('success', 'Password updated successfully.');
}

public function destroy($id)
{
    $user = User::findOrFail($id);
    $user->delete();

    return redirect()->back()->with('success', 'User deleted successfully.');
}
}
