<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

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
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
        'emp_name' => 'required|string|max:255',
        'emp_code' => [
                'required',
                Rule::unique('employees', 'emp_code')->ignore($employeeId)
            ],

            'email' => [
                'required',
                'email',
                Rule::unique('employees', 'email')->ignore($employeeId)
            ],

            'mobile' => 'required|digits:10',

            'gender' => 'nullable',

            'dob' => 'required|date',

            'blood' => 'nullable',

            'marital' => 'nullable',

            'department' => 'required',

            'designation' => 'required',

            'joining_date' => 'required|date|before_or_equal:today',

            'emp_type' => 'required|in:Permanent,Contract,Intern',

            'status' => 'required|in:Active,Probation,Notice Period',

            'address1' => 'nullable',

            'address2' => 'nullable',

            'city' => 'nullable',

            'state' => 'nullable',

            'country' => 'nullable',

            'pin' => 'nullable',

            'skills' => 'nullable|array',

            'skills.*' => 'string'
        ];
    }

 public function messages(): array
    {
        return [

            'emp_name.required' => 'Employee Name is mandatory.',

            'emp_code.required' => 'Employee Code is mandatory.',

            'emp_code.unique' => 'Employee Code already exists.',

            'email.required' => 'Email is mandatory.',

            'email.email' => 'Invalid Email Format.',

            'email.unique' => 'Email already exists.',

            'mobile.required' => 'Mobile Number is mandatory.',

            'mobile.digits' => 'Mobile Number must be exactly 10 digits.',

            'department.required' => 'Please select Department.',

            'designation.required' => 'Please select Designation.',

            'joining_date.required' => 'Joining Date is required.',

            'joining_date.before_or_equal' => 'Joining Date cannot be in the future.',

            'other_designation.required_if' => 'Please enter Designation.'
        ];
    }

}
