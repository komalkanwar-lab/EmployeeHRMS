<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Department;
use App\Models\Designation;

class DashboardController extends Controller {
    public function index() {
        $stats = \App\Models\Employee::selectRaw('
            COUNT(id) as total,
            SUM(CASE WHEN status = "Active" THEN 1 ELSE 0 END) as active
        ')->first();
        
        $totalEmployees = $stats->total ?? 0;
        $activeEmployees = $stats->active ?? 0;
        
        $totalDepartments = Department::count();
        $totalDesignations = Designation::count();

        $employeesByDepartment = Employee::select('department', \DB::raw('COUNT(id) as total'))
            ->groupBy('department')
            ->get();

        $probationEmployees = Employee::where('employment_type', 'Probation')
            ->orWhere('status', 'Probation')
            ->take(10)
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