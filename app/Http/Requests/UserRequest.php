<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UserRequest extends FormRequest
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
        $userId = $this->route('user') ? $this->route('user')->id : null;

        $rules = [
            'username'  => 'required|unique:users,username,' . $userId,
            'full_name' => 'required',
            'email'     => 'required|email|unique:users,email,' . $userId,
            'role'      => 'required|in:Admin,HR,Employee',
            'status'    => 'required|in:Active,Inactive',
        ];

        if ($this->isMethod('post')) {
            $rules['password'] = 'required|min:6';
        } else {
            $rules['password'] = 'nullable|min:6';
        }

        return $rules;
    }
}
