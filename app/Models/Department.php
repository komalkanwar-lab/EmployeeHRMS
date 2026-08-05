<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Department extends Model
{
    protected $fillable = ['name', 'department_name', 'status'];

    public function employees()
    {
        return $this->hasMany(Employee::class);
    }

    public function getNameAttribute()
    {
        return $this->attributes['department_name'] ?? $this->attributes['name'] ?? null;
    }

    public function setNameAttribute($value)
    {
        $this->attributes['department_name'] = $value;
    }
}
