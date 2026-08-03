<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class RegisterController extends Controller {
    public function showRegistrationForm() {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }
        return view('auth.register');
    }

    public function register(Request $request) {
        $request->validate([
            'full_name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'username' => 'required|string|max:255|unique:users',
            'password' => 'required|string|min:6|confirmed',
        ]);

        $user = User::create([
            'full_name' => $request->full_name,
            'email' => $request->email,
            'username' => $request->username,
            'password' => Hash::make($request->password),
            'role' => 'Employee',
            'status' => 'Active',
        ]);

        Auth::login($user);

        // Populate session custom keys similar to LoginController
        session([
            'user_id' => $user->id,
            'employee_id' => $user->employee_id,
            'full_name' => $user->full_name,
            'username' => $user->username,
            'role' => $user->role,
            'login_time' => now(),
            'last_activity' => now(),
        ]);

        return redirect()->route('employee.profile')->with('success', 'Registration successful.');
    }
}
