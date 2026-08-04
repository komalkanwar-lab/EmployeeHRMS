<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use App\Http\Requests\UserRequest;

class UserController extends Controller
{
    public function index()
    {
        $users = User::paginate(10);
        return view('users.index', compact('users'));
    }

    public function create()
    {
        $user = new User();
        return view('users.create', compact('user'));
    }

    public function store(UserRequest $request)
    {
        User::create([
            'username'  => $request->username,
            'full_name' => $request->full_name,
            'email'     => $request->email,
            'password'  => Hash::make($request->password),
            'role'      => $request->role,
            'status'    => $request->status,
        ]);

        return redirect()->route('users.index')
            ->with('success', 'User Created Successfully');
    }

    public function edit(User $user)
    {
        return view('users.edit', compact('user'));
    }

    public function update(UserRequest $request, User $user)
    {
        $data = [
            'username'  => $request->username,
            'full_name' => $request->full_name,
            'email'     => $request->email,
            'role'      => $request->role,
            'status'    => $request->status,
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        // Sync with associated Employee model
        if ($user->employee_id) {
            $employee = \App\Models\Employee::find($user->employee_id);
            if ($employee) {
                $employee->update([
                    'emp_name' => $request->full_name,
                    'email'    => $request->email,
                    'status'   => $request->status,
                ]);
            }
        }

        return redirect()->route('users.index')
            ->with('success', 'User Updated Successfully');
    }

    public function destroy(User $user)
    {
        $user->delete();
        return redirect()->route('users.index')
            ->with('success', 'User Deleted Successfully');
    }
}
