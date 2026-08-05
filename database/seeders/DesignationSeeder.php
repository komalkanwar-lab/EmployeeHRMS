<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Designation;

class DesignationSeeder extends Seeder
{
    public function run(): void
    {
        Designation::updateOrCreate(['title' => 'Developer']);
        Designation::updateOrCreate(['title' => 'Manager']);
        Designation::updateOrCreate(['title' => 'Analyst']);
        Designation::updateOrCreate(['title' => 'HR Executive']);
        Designation::updateOrCreate(['title' => 'Sales Executive']);
    }
}
