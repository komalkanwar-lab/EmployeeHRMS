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

        $employeesByDepartment = Employee::join('departments', 'employees.department_id', '=', 'departments.id')
            ->select('departments.name as department', \DB::raw('COUNT(employees.id) as total'))
            ->groupBy('departments.name')
            ->get();

        $probationEmployees = Employee::where('employment_type', 'Probation')
            ->orWhere('status', 'Probation')
            ->get();

        $recentJoiners = Employee::orderBy('joining_date', 'desc')
            ->take(5)
            ->get();

        return view('dashboard.index', compact(
            'totalEmployees',
            'totalDepartments',
            'totalDesignations',
            'activeEmployees',
            'employeesByDepartment',
            'probationEmployees',
            'recentJoiners'
        ));
    }
}