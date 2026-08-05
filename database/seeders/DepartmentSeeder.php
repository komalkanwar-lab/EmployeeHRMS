<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Department;

class DepartmentSeeder extends Seeder
{
    public function run(): void
    {
        Department::updateOrCreate(['name' => 'Human Resources'], ['description' => 'HR Department']);
        Department::updateOrCreate(['name' => 'Information Technology'], ['description' => 'IT Department']);
        Department::updateOrCreate(['name' => 'Finance'], ['description' => 'Finance Department']);
        Department::updateOrCreate(['name' => 'Marketing'], ['description' => 'Marketing Department']);
    }
}
