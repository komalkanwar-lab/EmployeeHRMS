<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Employee;
use App\Http\Requests\EmployeeRequest;
use App\Repositories\Interfaces\EmployeeRepositoryInterface;

class EmployeeController extends Controller
{
    protected $employeeRepository;

    public function __construct(EmployeeRepositoryInterface $employeeRepository)
    {
        $this->employeeRepository = $employeeRepository;
    }

    /**
     * Display Employee List
     */
    public function index(Request $request)
    {
        return $this->employeeRepository->index($request);
    }

    /**
     * Show Create Employee Form
     */
    public function create()
    {
        return $this->employeeRepository->create();
    }

    /**
     * Store Employee
     */
    public function store(EmployeeRequest $request)
    {
        return $this->employeeRepository->store($request);
    }

    /**
     * Display Employee Details
     */
    public function show(Employee $employee)
    {
        return $this->employeeRepository->show($employee);
    }

    /**
     * Show Edit Employee Form
     */
    public function edit(Employee $employee)
    {
        return $this->employeeRepository->edit($employee);
    }

    /**
     * Update Employee
     */
    public function update(EmployeeRequest $request, Employee $employee)
    {
        return $this->employeeRepository->update($request, $employee);
    }

    /**
     * Delete Employee
     */
    public function destroy(Employee $employee)
    {
        return $this->employeeRepository->destroy($employee);
    }

    /**
     * Employee Profile
     */
    public function myProfile()
    {
        return $this->employeeRepository->myProfile();
    }

    /**
     * Edit Profile
     */
    public function editProfile()
    {
        return $this->employeeRepository->editProfile();
    }

    /**
     * Update Profile
     */
    public function updateProfile(Request $request)
    {
        return $this->employeeRepository->updateProfile($request);
    }
}