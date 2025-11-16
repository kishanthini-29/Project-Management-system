<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use App\Mail\SendDemoPassword;
use Illuminate\Support\Facades\Mail;
class LoginController extends Controller
{
    /**
     * Show login form (accessible by guests only)
     */
    public function showLoginForm()
    {
        if (Auth::check()) {
            // Redirect logged-in users based on role
            return Auth::user()->role === 'admin'
                ? redirect()->route('admin.admin_dashboard')
                : redirect()->route('dashboard');
        }

        return view('login');
    }

    /**
     * Show registration form (only accessible by admin)
     */
    public function showRegisterForm()
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            abort(403, 'Unauthorized'); // Forbidden access
        }

        return view('register');
    }

    /**
     * Create a new user (only admin can create users)
     */
    public function register(Request $request)
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            abort(403, 'Unauthorized');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|confirmed|min:6',
            'role' => 'required|in:admin,member,viewer', // Role must be one of these
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
        ]);

        return redirect()->route('admin.admin_users')->with('success', 'User created successfully!');
    }

    /**
     * Login function
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            // Redirect based on role
            if (Auth::user()->role === 'admin') {
                return redirect()->route('admin.admin_dashboard');
            } else {
                return redirect()->route('dashboard'); // Member/Viewer dashboard
            }
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ]);
    }

    /**
     * Logout function
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    public function showForgotForm()
{
    return view('forget_password'); // matches your Blade view
}

    // Send demo password via email
    public function sendDemoPassword(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email',
        ]);

        // Get the user
        $user = User::where('email', $request->email)->first();

        // Generate a random 8-character demo password
        $demoPassword = Str::random(8);

        // Update user's password (hashed)
        $user->password = Hash::make($demoPassword);
        $user->save();

        // Send demo password via email
        Mail::to($user->email)->send(new SendDemoPassword($demoPassword));

        return back()->with('status', 'Demo password has been sent to your email!');
    }
}
