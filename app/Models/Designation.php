<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Designation extends Model
{
    protected $fillable = ['title', 'designation_name', 'status'];

    public function employees()
    {
        return $this->hasMany(Employee::class);
    }

    public function getTitleAttribute()
    {
        return $this->attributes['designation_name'] ?? $this->attributes['title'] ?? null;
     }

    public function setTitleAttribute($value)
    {
        $this->attributes['designation_name'] = $value;
    }
}
