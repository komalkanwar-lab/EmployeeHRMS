<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use App\Http\Requests\UserRequest;
use App\Models\Employee;
use Illuminate\Support\Facades\DB;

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
    DB::transaction(function () use ($request) {

        // Create Employee First
        $employee = Employee::create([
            'emp_name'          => $request->full_name,
            'emp_code'          => $request->username,
            'email'             => $request->email,
            'mobile'            => '',
            'gender'            => null,
            'dob'               => null,
            'blood'             => null,
            'marital'           => null,
            'department'        => '',
            'designation'       => '',
            'employment_type'   => '',
            'joining_date'      => now(),
            'manager'           => null,
            'location'          => null,
            'shift'             => null,
            'address1'          => null,
            'address2'          => null,
            'city'              => null,
            'state'             => null,
            'country'           => null,
            'pin'               => null,
            'skills'            => null,
            'status'            => $request->status,
        ]);

        // Create User
        User::create([
            'employee_id' => $employee->id,
            'username'    => $request->username,
            'full_name'   => $request->full_name,
            'email'       => $request->email,
            'password'    => Hash::make($request->password),
            'role'        => $request->role,
            'status'      => $request->status,
        ]);

    });

    return redirect()
        ->route('users.index')
        ->with('success', 'User and Employee Created Successfully');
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

    $employee = Employee::find($user->employee_id);

    if ($employee) {

        $employee->update([

            'emp_name' => $request->full_name,

            'emp_code' => $request->username,

            'email' => $request->email,

            'status' => $request->status,

        ]);

    }
}

        return redirect()->route('users.index')
            ->with('success', 'User Updated Successfully');
    }

    public function destroy(User $user)
{
    DB::transaction(function () use ($user) {

        if ($user->employee_id) {

            Employee::where('id', $user->employee_id)->delete();

        }

        $user->delete();

    });

    return redirect()
        ->route('users.index')
        ->with('success', 'User Deleted Successfully');
}

}
