<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Carbon\Carbon;

class EmployeeRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $employeeId = $this->route('employee') ? $this->route('employee')->id : null;

        return [
            'emp_name'      => 'required',
            'emp_code'      => 'required|unique:employees,emp_code,' . $employeeId,
            'email'         => 'required|email|unique:employees,email,' . $employeeId,
            'mobile'        => 'required|digits:10',
            'dob'           => 'required|date|before:' . Carbon::now()->subYears(18)->format('Y-m-d'),
            'department_id' => 'required|exists:departments,id',
            'designation_id'=> 'required|exists:designations,id',
            'joining_date'  => 'required|date|before_or_equal:today',
            'emp_type'      => 'required|in:Permanent,Contract,Intern',
            'status'        => 'required|in:Active,Probation,Notice Period',
            'profile_picture'=> 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ];
    }

    public function messages(): array
    {
        return [
            'emp_name.required'             => 'Employee Name is mandatory.',
            'emp_code.required'             => 'Employee Code is mandatory.',
            'emp_code.unique'               => 'Employee Code must be unique.',
            'email.required'                => 'Email Address is mandatory.',
            'email.email'                   => 'Email must be in a valid format.',
            'email.unique'                  => 'Email Address must be unique.',
            'mobile.required'               => 'Mobile number is mandatory.',
            'mobile.digits'                 => 'Mobile number must contain exactly 10 digits.',
            'department_id.required'        => 'Department must be selected.',
            'department_id.exists'          => 'Selected Department is invalid.',
            'designation_id.required'       => 'Designation must be selected.',
            'designation_id.exists'         => 'Selected Designation is invalid.',
            'joining_date.required'         => 'Date of Joining is mandatory.',
            'joining_date.before_or_equal'  => 'Date of Joining cannot be a future date.',
            'emp_type.required'             => 'Employment Type is mandatory.',
            'emp_type.in'                   => 'Invalid Employment Type selected.',
            'status.required'               => 'Employment Status is mandatory.',
            'status.in'                     => 'Invalid Employment Status selected.',
            'dob.before'                    => 'Employee should be at least 18 years old.',
        ];
    }
}
