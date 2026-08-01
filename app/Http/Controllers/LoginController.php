<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class LoginController extends Controller {
    public function index() {
        if (session()->has('user_id')) {
            $role = session('role');
            if ($role === 'Admin') {
                return redirect()->route('dashboard');
            } elseif ($role === 'HR') {
                return redirect()->route('employees.index');
            } elseif ($role === 'Employee') {
                return redirect()->route('employee.profile');
            }
        }
        return view('auth.login');
    }

    public function login(Request $request) {
        $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        // Find user
        $user = User::where('username', $request->username)->first();

        if (!$user) {
            return back()->with('error', 'Invalid Username or Password.');
        }

        // Check Active Status
        if ($user->status === 'Inactive') {
            return back()->with('error', 'Inactive users cannot log in.');
        }

        // Verify Password
        if (!Hash::check($request->password, $user->password)) {
            return back()->with('error', 'Invalid Username or Password.');
        }

        // Update Last Login
        $user->last_login = now();
        $user->save();

        // Prevent Session Fixation
        $request->session()->regenerate();

        // Store Session
        session([
            'user_id' => $user->id,
            'employee_id' => $user->employee_id, // Added
            'full_name' => $user->full_name,
            'username' => $user->username,
            'role' => $user->role,
            'login_time' => now(),
            'last_activity' => now(),
        ]);

        if ($request->has('remember')) {
            cookie()->queue('remember_username', $request->username, 43200); // 30 days
        } else {
            cookie()->queue(cookie()->forget('remember_username'));
        }

        // Role-wise Redirect
        if ($user->role === 'Admin') {
            return redirect()->route('dashboard');
        } elseif ($user->role === 'HR') {
            return redirect()->route('employees.index');
        } elseif ($user->role === 'Employee') {
            return redirect()->route('employee.profile');
        }

        return redirect()->route('login')
            ->with('error', 'Invalid user role.');
    }

    public function logout(Request $request) {
        session()->flush();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('login')
            ->with('success', 'Logged out successfully.');
    }
}
