<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use Illuminate\Http\Request;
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

        if ($request->filled('department')) {
            $query->where('department', $request->input('department'));
        }

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        $employees = $query->orderBy('id', 'asc')->paginate(10)->withQueryString();
        $totalEmployees = Employee::count();
        $activeEmployees = Employee::where('status', 'Active')->count();
        $probationEmployees = Employee::where('status', 'Probation')->count();
        $noticeEmployees = Employee::where('status', 'Notice Period')->count();

        return view('employee.index', compact('employees', 'totalEmployees', 'activeEmployees', 'probationEmployees', 'noticeEmployees'));
    }

    public function create()
    {
        $employee = new Employee();
        return view('employee.create', compact('employee'));
    }

    public function store(Request $request)
    {
    
        $request->validate([
            'emp_name'      => 'required',
            'emp_code'      => 'required|unique:employees,emp_code',
            'email'         => 'required|email|unique:employees,email',
            'mobile'        => 'required|digits:10',
            'dob'           => 'required|date',
            'department'    => 'required',
            'designation'   => 'required',
            'other_designation' => 'required_if:designation,Others',
            'joining_date'  => 'required|date|before_or_equal:today',
            'emp_type'      => 'required|in:Permanent,Contract,Intern',
            'status'        => 'required|in:Active,Probation,Notice Period',
        ], [
            'emp_name.required'             => 'Employee Name is mandatory.',
            'emp_code.required'             => 'Employee Code is mandatory.',
            'emp_code.unique'               => 'Employee Code must be unique.',
            'email.required'                => 'Email Address is mandatory.',
            'email.email'                   => 'Email must be in a valid format.',
            'email.unique'                  => 'Email Address must be unique.',
            'mobile.required'               => 'Mobile number is mandatory.',
            'mobile.digits'                 => 'Mobile number must contain exactly 10 digits.',
            'department.required'           => 'Department must be selected.',
            'designation.required'          => 'Designation must be selected.',
            'joining_date.required'         => 'Date of Joining is mandatory.',
            'joining_date.before_or_equal'  => 'Date of Joining cannot be a future date.',
            'emp_type.required'             => 'Employment Type is mandatory.',
            'emp_type.in'                   => 'Invalid Employment Type selected.',
            'status.required'               => 'Employment Status is mandatory.',
            'status.in'                     => 'Invalid Employment Status selected.',
            'other_designation.required_if' => 'Custom designation is required when Others is selected.',
        ]);

        $age = Carbon::parse($request->dob)->age;
        if ($age < 18) {
            return back()
                ->withErrors(['dob' => 'Employee should be at least 18 years old.'])
                ->withInput();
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
            'department'      => $request->department,
            'designation'     => $request->designation === 'Others' ? $request->other_designation : $request->designation,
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
        ]);

        User::create([
            'employee_id' => $employee->id,
            'full_name'   => $employee->emp_name,
            'username'    => strtolower($employee->emp_code), // or email
            'email'       => $employee->email,
            'password'    => Hash::make('123456'),
            'role' => $request->department == 'HR'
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
        return view('employee.edit', compact('employee'));
    }

    public function update(Request $request, Employee $employee)
    {
        $request->validate([
            'emp_name'      => 'required',
            'emp_code'      => 'required|unique:employees,emp_code,' . $employee->id,
            'email'         => 'required|email|unique:employees,email,' . $employee->id,
            'mobile'        => 'required|digits:10',
            'dob'           => 'required|date',
            'department'    => 'required',
            'designation'   => 'required',
            'other_designation' => 'required_if:designation,Others',
            'joining_date'  => 'required|date|before_or_equal:today',
            'emp_type'      => 'required|in:Permanent,Contract,Intern',
            'status'        => 'required|in:Active,Probation,Notice Period',
        ], [
            'emp_name.required'             => 'Employee Name is mandatory.',
            'emp_code.required'             => 'Employee Code is mandatory.',
            'emp_code.unique'               => 'Employee Code must be unique.',
            'email.required'                => 'Email Address is mandatory.',
            'email.email'                   => 'Email must be in a valid format.',
            'email.unique'                  => 'Email Address must be unique.',
            'mobile.required'               => 'Mobile number is mandatory.',
            'mobile.digits'                 => 'Mobile number must contain exactly 10 digits.',
            'department.required'           => 'Department must be selected.',
            'designation.required'          => 'Designation must be selected.',
            'joining_date.required'         => 'Date of Joining is mandatory.',
            'joining_date.before_or_equal'  => 'Date of Joining cannot be a future date.',
            'emp_type.required'             => 'Employment Type is mandatory.',
            'emp_type.in'                   => 'Invalid Employment Type selected.',
            'status.required'               => 'Employment Status is mandatory.',
            'status.in'                     => 'Invalid Employment Status selected.',
            'other_designation.required_if' => 'Custom designation is required when Others is selected.',
        ]);

        $age = Carbon::parse($request->dob)->age;
        if ($age < 18) {
            return back()
                ->withErrors(['dob' => 'Employee should be at least 18 years old.'])
                ->withInput();
        }

        $employee->update([
            'emp_name'        => $request->emp_name,
            'emp_code'        => $request->emp_code,
            'gender'          => $request->gender,
            'dob'             => $request->dob,
            'mobile'          => $request->mobile,
            'email'           => $request->email,
            'blood'           => $request->blood,
            'marital'         => $request->marital,
            'department'      => $request->department,
            'designation'     => $request->designation === 'Others' ? $request->other_designation : $request->designation,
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
        ]);

        // Sync with associated User model
        $user = User::where('employee_id', $employee->id)->first();
        if ($user) {
            $user->update([
                'full_name' => $employee->emp_name,
                'email'     => $employee->email,
                'username'  => strtolower($employee->emp_code),
                'role'      => $employee->department == 'HR' ? 'HR' : 'Employee',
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

        return view('employee.edit-profile', compact('employee'));
    }

    public function updateProfile(Request $request)
    {
        $employee = Employee::findOrFail(session('employee_id'));

        $request->validate([
            'emp_name' => 'required',
            'email' => 'required|email|unique:employees,email,' . $employee->id,
            'mobile' => 'required|digits:10',
            'dob' => 'required|date',
        ]);

        $age = Carbon::parse($request->dob)->age;
        if ($age < 18) {
            return back()
                ->withErrors(['dob' => 'Employee should be at least 18 years old.'])
                ->withInput();
        }

        $employee->update([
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
        ]);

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