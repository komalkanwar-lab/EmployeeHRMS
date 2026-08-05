<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\EmployeeRequest;
use App\Http\Resources\EmployeeResource;
use App\Models\Department;
use App\Models\Designation;
use App\Models\Employee;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class EmployeeController extends Controller
{
    /**
     * Display a listing of employees.
     */
    public function index(Request $request)
    {
        $query = Employee::query();

        // Search
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('emp_name', 'like', "%{$search}%")
                  ->orWhere('emp_code', 'like', "%{$search}%");
            });
        }

        // Department Filter
        if ($request->filled('department_id')) {
            $department = Department::find($request->department_id);

            if ($department) {
                $query->where('department', $department->department_name);
            }
        }

        // Status Filter
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $employees = $query->latest()->paginate(10);

        return EmployeeResource::collection($employees);
    }

    /**
     * Store a newly created employee.
     */
    public function store(EmployeeRequest $request)
    {
        $profilePicture = null;

        if ($request->hasFile('profile_picture')) {
            $profilePicture = $request->file('profile_picture')
                ->store('profile_pictures', 'public');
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
            'profile_picture' => $profilePicture,
        ]);

        User::create([
            'employee_id' => $employee->id,
            'full_name'   => $employee->emp_name,
            'username'    => strtolower($employee->emp_code),
            'email'       => $employee->email,
            'password'    => Hash::make('123456'),
            'role'        => 'Employee',
            'status'      => 'Active',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Employee created successfully.',
            'data'    => new EmployeeResource($employee),
        ], 201);
    }

    /**
     * Display the specified employee.
     */
    public function show(Employee $employee)
    {
        return response()->json([
            'success' => true,
            'data'    => new EmployeeResource($employee),
        ]);
    }

    /**
     * Update the specified employee.
     */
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

            if ($employee->profile_picture) {
                Storage::disk('public')->delete($employee->profile_picture);
            }

            $data['profile_picture'] = $request->file('profile_picture')
                ->store('profile_pictures', 'public');
        }

        $employee->update($data);

        $user = User::where('employee_id', $employee->id)->first();

        if ($user) {
            $user->update([
                'full_name' => $employee->emp_name,
                'username'  => strtolower($employee->emp_code),
                'email'     => $employee->email,
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Employee updated successfully.',
            'data'    => new EmployeeResource($employee),
        ]);
    }

    /**
     * Remove the specified employee.
     */
    public function destroy(Employee $employee)
    {
        User::where('employee_id', $employee->id)->delete();

        if ($employee->profile_picture) {
            Storage::disk('public')->delete($employee->profile_picture);
        }

        $employee->delete();

        return response()->json([
            'success' => true,
            'message' => 'Employee deleted successfully.',
        ]);
    }
}