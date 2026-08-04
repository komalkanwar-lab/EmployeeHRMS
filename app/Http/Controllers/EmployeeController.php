<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Department;
use App\Models\Designation;
use Illuminate\Http\Request;
use App\Http\Requests\EmployeeRequest;
use Carbon\Carbon;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class EmployeeController extends Controller
{
    public function index(Request $request)
    {
        $query = Employee::query();

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('emp_name', 'like', '%' . $search . '%')
                  ->orWhere('emp_code', 'like', '%' . $search . '%');
            });
        }

        if ($request->filled('department_id')) {
            $deptName = Department::find($request->input('department_id'))?->department_name;
            if ($deptName) {
                $query->where('department', $deptName);
            }
        }

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        $employees = $query->orderBy('id', 'asc')->paginate(10)->withQueryString();
        $stats = \App\Models\Employee::selectRaw('
            COUNT(id) as total,
            SUM(CASE WHEN status = "Active" THEN 1 ELSE 0 END) as active,
            SUM(CASE WHEN status = "Probation" THEN 1 ELSE 0 END) as probation,
            SUM(CASE WHEN status = "Notice Period" THEN 1 ELSE 0 END) as notice
        ')->first();
        
        $totalEmployees = $stats->total ?? 0;
        $activeEmployees = $stats->active ?? 0;
        $probationEmployees = $stats->probation ?? 0;
        $noticeEmployees = $stats->notice ?? 0;

        $departments = Department::all();
        return view('employee.index', compact('employees', 'totalEmployees', 'activeEmployees', 'probationEmployees', 'noticeEmployees', 'departments'));
    }

    public function create()
    {
        $employee = new Employee();
        $departments = Department::all();
        $designations = Designation::all();
        return view('employee.create', compact('employee', 'departments', 'designations'));
    }

    public function store(EmployeeRequest $request)
    {
        $profilePicturePath = null;
        if ($request->hasFile('profile_picture')) {
            $profilePicturePath = $request->file('profile_picture')->store('profile_pictures', 'public');
        }

       $employee = Employee::create([
            'emp_name'        => $request->emp_name,
            'emp_code'        => $request->emp_code,
            'gender'          => $request->gender,
            'dob'             => $request->dob,
            'mobile'          => $request->mobile,
            'email'           => $request->email,
            'blood'           => $request->blood,
            'marital'         => $request->marital,
            'department'      => Department::find($request->department_id)?->department_name,
            'designation'     => Designation::find($request->designation_id)?->title,
            'employment_type' => $request->emp_type,
            'joining_date'    => $request->joining_date,
            'manager'         => $request->manager,
            'location'        => $request->location,
            'shift'           => $request->shift,
            'address1'        => $request->address1,
            'address2'        => $request->address2,
            'city'            => $request->city,
            'state'           => $request->state,
            'country'         => $request->country,
            'pin'             => $request->pin,
            'skills'          => implode(',', $request->skills ?? []),
            'status'          => $request->status,
            'profile_picture' => $profilePicturePath,
        ]);

        User::create([
            'employee_id' => $employee->id,
            'full_name'   => $employee->emp_name,
            'username'    => strtolower($employee->emp_code), // or email
            'email'       => $employee->email,
            'password'    => Hash::make('123456'),
            'role' => (in_array(Department::find($request->department_id)?->name, ['HR', 'Human Resources']))
                        ? 'HR'
                        : 'Employee',
            'status'      => 'Active',
        ]);

        return redirect()->route('employees.index')
            ->with('success', 'Employee Added Successfully');
    }

    public function show(Employee $employee)
    {
        return view('employee.show', compact('employee'));
    }

    public function edit(Employee $employee)
    {
        $departments = Department::all();
        $designations = Designation::all();
        return view('employee.edit', compact('employee', 'departments', 'designations'));
    }

    public function update(EmployeeRequest $request, Employee $employee)
    {
        $data = [
            'emp_name'        => $request->emp_name,
            'emp_code'        => $request->emp_code,
            'gender'          => $request->gender,
            'dob'             => $request->dob,
            'mobile'          => $request->mobile,
            'email'           => $request->email,
            'blood'           => $request->blood,
            'marital'         => $request->marital,
            'department'      => Department::find($request->department_id)?->department_name,
            'designation'     => Designation::find($request->designation_id)?->title,
            'employment_type' => $request->emp_type,
            'joining_date'    => $request->joining_date,
            'manager'         => $request->manager,
            'location'        => $request->location,
            'shift'           => $request->shift,
            'address1'        => $request->address1,
            'address2'        => $request->address2,
            'city'            => $request->city,
            'state'           => $request->state,
            'country'         => $request->country,
            'pin'             => $request->pin,
            'skills'          => implode(',', $request->skills ?? []),
            'status'          => $request->status,
        ];

        if ($request->hasFile('profile_picture')) {
            // Delete old picture if exists
            if ($employee->profile_picture) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($employee->profile_picture);
            }
            $data['profile_picture'] = $request->file('profile_picture')->store('profile_pictures', 'public');
        }

        $employee->update($data);

        // Sync with associated User model
        $user = User::where('employee_id', $employee->id)->first();
        if ($user) {
            $dept = Department::find($employee->department_id);
            $user->update([
                'full_name' => $employee->emp_name,
                'email'     => $employee->email,
                'username'  => strtolower($employee->emp_code),
                'role'      => ($dept && $dept->name == 'HR') ? 'HR' : 'Employee',
            ]);
        }

        return redirect()->route('employees.index')
            ->with('success', 'Employee Updated Successfully');
    }

    public function destroy(Employee $employee)
    {
        User::where('employee_id', $employee->id)->delete();

        $employee->delete();

        return redirect()->route('employees.index')
            ->with('success', 'Employee Deleted Successfully');
    }

    public function myProfile()
    {
        $employee = Employee::findOrFail(session('employee_id'));

        return view('employee.profile', compact('employee'));
    }

    public function editProfile()
    {
        $employee = Employee::findOrFail(session('employee_id'));
        $departments = Department::all();
        $designations = Designation::all();

        return view('employee.edit-profile', compact('employee', 'departments', 'designations'));
    }

    public function updateProfile(Request $request)
    {
        $employee = Employee::findOrFail(session('employee_id'));

        $request->validate([
            'emp_name' => 'required',
            'email' => 'required|email|unique:employees,email,' . $employee->id,
            'mobile' => 'required|digits:10',
            'dob' => 'required|date',
            'profile_picture' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $age = Carbon::parse($request->dob)->age;
        if ($age < 18) {
            return back()
                ->withErrors(['dob' => 'Employee should be at least 18 years old.'])
                ->withInput();
        }

        $data = [
            'emp_name' => $request->emp_name,
            'gender' => $request->gender,
            'dob' => $request->dob,
            'mobile' => $request->mobile,
            'email' => $request->email,
            'blood' => $request->blood,
            'marital' => $request->marital,

            'address1' => $request->address1,
            'address2' => $request->address2,
            'city' => $request->city,
            'state' => $request->state,
            'country' => $request->country,
            'pin' => $request->pin,
        ];

        if ($request->hasFile('profile_picture')) {
            if ($employee->profile_picture) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($employee->profile_picture);
            }
            $data['profile_picture'] = $request->file('profile_picture')->store('profile_pictures', 'public');
        }

        $employee->update($data);

        // Sync with associated User model
        $user = User::where('employee_id', $employee->id)->first();
        if ($user) {
            $user->update([
                'full_name' => $employee->emp_name,
                'email'     => $employee->email,
            ]);
        }

        return redirect()
            ->route('employee.profile')
            ->with('success', 'Profile Updated Successfully.');
    }
}