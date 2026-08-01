<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Designation;

class DesignationSeeder extends Seeder
{
    public function run(): void
    {
        Designation::updateOrCreate(['title' => 'Developer'], ['description' => 'Software Developer']);
        Designation::updateOrCreate(['title' => 'Manager'], ['description' => 'Project Manager']);
        Designation::updateOrCreate(['title' => 'Analyst'], ['description' => 'Business Analyst']);
        Designation::updateOrCreate(['title' => 'HR Executive'], ['description' => 'Human Resources Executive']);
        Designation::updateOrCreate(['title' => 'Sales Executive'], ['description' => 'Sales Executive']);
    }
}
