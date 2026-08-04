<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Employee extends Model {
    protected $table = 'employees';

    protected $fillable = [
        // Personal Information
        'emp_name',
        'emp_code',
        'gender',
        'dob',
        'mobile',
        'email',
        'blood',
        'marital',
        'profile_picture',
        // Employment Information
        'department',
        'designation',
        'employment_type',
        'joining_date',
        'manager',
        'location',
        'shift',
        // Address
        'address1',
        'address2',
        'city',
        'state',
        'country',
        'pin',
        // Skills
        'skills',
        // Employment Status
        'status',
    ];

    protected $casts = [
        'dob' => 'date',
        'joining_date' => 'date',
    ];

    public function user() {
        return $this->hasOne(User::class, 'employee_id');
    }


    public function getDepartmentIdAttribute()
    {
        $deptName = $this->attributes['department'] ?? null;
        if (!$deptName) return null;
        $dept = Department::where('department_name', $deptName)->first();
        return $dept ? $dept->id : null;
    }

    public function getDesignationIdAttribute()
    {
        $desgTitle = $this->attributes['designation'] ?? null;
        if (!$desgTitle) return null;
        $desg = Designation::where('designation_name', $desgTitle)->first();
        return $desg ? $desg->id : null;
    }
}
