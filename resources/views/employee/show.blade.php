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
                    <td class="py-3 font-semibold">Profile Picture</td>
                    <td class="py-3">
                        @if($employee->profile_picture)
                            <img src="{{ asset('storage/' . $employee->profile_picture) }}" alt="Profile Picture" class="w-24 h-24 object-cover rounded-full shadow border">
                        @else
                            <div class="w-24 h-24 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center font-bold text-2xl shadow border">
                                {{ substr($employee->emp_name, 0, 1) }}
                            </div>
                        @endif
                    </td>
                </tr>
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
                    <td>
                        @if($employee->status == 'Active')
                            <span class="inline-flex items-center gap-1 bg-emerald-50 text-emerald-700 px-3 py-1 rounded-full text-xs font-semibold border border-emerald-200/50">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Active
                            </span>
                        @elseif($employee->status == 'Probation')
                            <span class="inline-flex items-center gap-1 bg-amber-50 text-amber-700 px-3 py-1 rounded-full text-xs font-semibold border border-amber-200/50">
                                <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span> Probation
                            </span>
                        @elseif($employee->status == 'Notice Period')
                            <span class="inline-flex items-center gap-1 bg-rose-50 text-rose-700 px-3 py-1 rounded-full text-xs font-semibold border border-rose-200/50">
                                <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span> Notice Period
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1 bg-slate-50 text-slate-700 px-3 py-1 rounded-full text-xs font-semibold border border-slate-200/50">
                                <span class="w-1.5 h-1.5 rounded-full bg-slate-500"></span> Inactive
                            </span>
                        @endif
                    </td>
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
