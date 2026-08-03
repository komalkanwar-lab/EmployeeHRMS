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
        'department_id',
        'designation_id',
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

    public function department() {
        return $this->belongsTo(Department::class);
    }

    public function designation() {
        return $this->belongsTo(Designation::class);
    }
}
