<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Department;
use App\Http\Requests\DepartmentRequest;

class DepartmentController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        
        $departments = Department::when($search, function ($query, $search) {
            $query->where('name', 'like', "%{$search}%")
                  ->orWhere('code', 'like', "%{$search}%");
        })->paginate(10);
        
        $departments->appends(['search' => $search]);

        return view('departments.index', compact('departments', 'search'));
    }

    public function create()
    {
        $department = new Department();
        return view('departments.create', compact('department'));
    }

    public function store(DepartmentRequest $request)
    {
        Department::create($request->all());

        return redirect()->route('departments.index')
            ->with('success', 'Department Created Successfully');
    }

    public function edit(Department $department)
    {
        return view('departments.edit', compact('department'));
    }

    public function update(DepartmentRequest $request, Department $department)
    {
        $department->update($request->all());

        return redirect()->route('departments.index')
            ->with('success', 'Department Updated Successfully');
    }

    public function destroy(Department $department)
    {
        $department->delete();
        return redirect()->route('departments.index')
            ->with('success', 'Department Deleted Successfully');
    }
}
