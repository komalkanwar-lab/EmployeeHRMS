<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class EmployeeResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,

            // Personal Information
            'emp_name' => $this->emp_name,
            'emp_code' => $this->emp_code,
            'gender' => $this->gender,
            'dob' => $this->dob?->format('Y-m-d'),
            'mobile' => $this->mobile,
            'email' => $this->email,
            'blood' => $this->blood,
            'marital' => $this->marital,

            // Employment Information
            'department' => $this->department,
            'designation' => $this->designation,
            'employment_type' => $this->employment_type,
            'joining_date' => $this->joining_date?->format('Y-m-d'),
            'manager' => $this->manager,
            'location' => $this->location,
            'shift' => $this->shift,

            // Address
            'address1' => $this->address1,
            'address2' => $this->address2,
            'city' => $this->city,
            'state' => $this->state,
            'country' => $this->country,
            'pin' => $this->pin,

            // Skills
            'skills' => $this->skills
                ? explode(',', $this->skills)
                : [],

            // Status
            'status' => $this->status,

            // Profile Image
            'profile_picture' => $this->profile_picture
                ? asset('storage/' . $this->profile_picture)
                : null,

            // Timestamps
            'created_at' => $this->created_at?->format('Y-m-d H:i:s'),
            'updated_at' => $this->updated_at?->format('Y-m-d H:i:s'),
        ];
    }
}