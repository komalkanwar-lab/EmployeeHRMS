<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Department;
use App\Models\Designation;

class DashboardController extends Controller {
    public function index() {
        $totalEmployees = Employee::count();
        $totalDepartments = Department::count();
        $totalDesignations = Designation::count();
        $activeEmployees = Employee::where('status', 'Active')->count();

        return view('dashboard.index', compact(
            'totalEmployees',
            'totalDepartments',
            'totalDesignations',
            'activeEmployees'
        ));
    }
}