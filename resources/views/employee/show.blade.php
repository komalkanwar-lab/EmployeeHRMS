@extends('layouts.app')

@section('content')
<div class="max-w-5xl mx-auto">
    <div class="bg-white rounded-xl shadow-lg">
        <div class="bg-blue-600 text-white p-6 rounded-t-xl">
            <h2 class="text-3xl font-bold"> Employee Details </h2>
        </div>
        <div class="p-8">
            <table class="w-full">
                <tr class="border-b">
                    <td class="py-3 font-semibold">Employee Name</td>
                    <td>{{ $employee->emp_name }}</td>
                </tr>
                <tr class="border-b">
                    <td class="py-3 font-semibold">Employee Code</td>
                    <td>{{ $employee->emp_code }}</td>
                </tr>
                <tr class="border-b">
                    <td class="py-3 font-semibold">Gender</td>
                    <td>{{ $employee->gender }}</td>
                </tr>
                <tr class="border-b">
                    <td class="py-3 font-semibold">Email</td>
                    <td>{{ $employee->email }}</td>
                </tr>
                <tr class="border-b">
                    <td class="py-3 font-semibold">Mobile</td>
                    <td>{{ $employee->mobile }}</td>
                </tr>
                <tr class="border-b">
                    <td class="py-3 font-semibold">Department</td>
                    <td>{{ $employee->department ? $employee->department->name : '-' }}</td>
                </tr>
                <tr class="border-b">
                    <td class="py-3 font-semibold">Designation</td>
                    <td>{{ $employee->designation ? $employee->designation->title : '-' }}</td>
                </tr>
                <tr class="border-b">
                    <td class="py-3 font-semibold">Employment Type</td>
                    <td>{{ $employee->employment_type }}</td>
                </tr>
                <tr class="border-b">
                    <td class="py-3 font-semibold">Joining Date</td>
                    <td>{{ $employee->joining_date ? \Carbon\Carbon::parse($employee->joining_date)->format('Y-m-d') : '' }}</td>
                </tr>
                <tr class="border-b">
                    <td class="py-3 font-semibold">Manager</td>
                    <td>{{ $employee->manager }}</td>
                </tr>
                <tr class="border-b">
                    <td class="py-3 font-semibold">Location</td>
                    <td>{{ $employee->location }}</td>
                </tr>
                <tr class="border-b">
                    <td class="py-3 font-semibold">Skills</td>
                    <td>{{ $employee->skills }}</td>
                </tr>
                <tr class="border-b">
                    <td class="py-3 font-semibold">Status</td>
                    <td>{{ $employee->status }}</td>
                </tr>
            </table>

            <div class="mt-8">
                <a href="{{ route('employees.index') }}" class="bg-blue-600 text-white px-6 py-3 rounded">
                    Back
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
