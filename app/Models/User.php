<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable {
    protected $fillable = [
        'employee_id',
        'username',
        'password',
        'full_name',
        'email',
        'role',
        'status',
        'last_login'
    ];

    protected $hidden = [
        'password',
        'remember_token'
    ];

    public function employee() {
        return $this->belongsTo(Employee::class, 'employee_id');
    }
}
