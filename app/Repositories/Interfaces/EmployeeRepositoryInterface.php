<?php

namespace App\Repositories\Interfaces;

use App\Models\Employee;
use Illuminate\Http\Request;
use App\Http\Requests\EmployeeRequest;

interface EmployeeRepositoryInterface
{
    public function index(Request $request);

    public function create();

    public function store(EmployeeRequest $request);

    public function show(Employee $employee);

    public function edit(Employee $employee);

    public function update(EmployeeRequest $request, Employee $employee);

    public function destroy(Employee $employee);

    public function myProfile();

    public function editProfile();

    public function updateProfile(Request $request);
}