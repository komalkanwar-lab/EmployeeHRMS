<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Department;

class DepartmentSeeder extends Seeder
{
    public function run(): void
    {
        Department::updateOrCreate(['code' => 'HR'], ['name' => 'Human Resources', 'description' => 'HR Department']);
        Department::updateOrCreate(['code' => 'IT'], ['name' => 'Information Technology', 'description' => 'IT Department']);
        Department::updateOrCreate(['code' => 'FIN'], ['name' => 'Finance', 'description' => 'Finance Department']);
        Department::updateOrCreate(['code' => 'MKT'], ['name' => 'Marketing', 'description' => 'Marketing Department']);
    }
}
