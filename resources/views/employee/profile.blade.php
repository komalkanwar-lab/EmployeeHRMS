@extends('layouts.app')

@section('content')
<div class="max-w-5xl mx-auto">
    <div class="bg-white rounded-xl shadow-lg">
        <div class="bg-blue-600 text-white p-6 rounded-t-xl flex justify-between items-center">
            <h2 class="text-3xl font-bold"> My Profile </h2>
        </div>
        <div class="p-8">
            @if(session('success'))
                <div class="mb-4 bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded relative" role="alert">
                    <span class="block sm:inline">{{ session('success') }}</span>
                </div>
            @endif

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <!-- Personal Details -->
                <div>
                    <h3 class="text-xl font-bold mb-4 border-b pb-2">Personal Details</h3>
                    <table class="w-full">
                        <tr class="border-b">
                            <td class="py-3 font-semibold w-1/3">Profile Picture</td>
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
                            <td class="py-3 font-semibold">Date of Birth</td>
                            <td>{{ $employee->dob ? \Carbon\Carbon::parse($employee->dob)->format('Y-m-d') : '-' }}</td>
                        </tr>
                        <tr class="border-b">
                            <td class="py-3 font-semibold">Blood Group</td>
                            <td>{{ $employee->blood ?? '-' }}</td>
                        </tr>
                        <tr class="border-b">
                            <td class="py-3 font-semibold">Marital Status</td>
                            <td>{{ $employee->marital ?? '-' }}</td>
                        </tr>
                    </table>
                </div>

                <!-- Contact & Work Details -->
                <div>
                    <h3 class="text-xl font-bold mb-4 border-b pb-2">Contact & Work Details</h3>
                    <table class="w-full">
                        <tr class="border-b">
                            <td class="py-3 font-semibold w-1/3">Email</td>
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
                            <td>{{ $employee->joining_date ? \Carbon\Carbon::parse($employee->joining_date)->format('Y-m-d') : '-' }}</td>
                        </tr>
                        <tr class="border-b">
                            <td class="py-3 font-semibold">Location</td>
                            <td>{{ $employee->location }}</td>
                        </tr>
                        <tr class="border-b">
                            <td class="py-3 font-semibold">Manager</td>
                            <td>{{ $employee->manager ?? '-' }}</td>
                        </tr>
                        <tr class="border-b">
                            <td class="py-3 font-semibold">Shift</td>
                            <td>{{ $employee->shift ?? '-' }}</td>
                        </tr>
                        <tr class="border-b">
                            <td class="py-3 font-semibold">Skills</td>
                            <td>{{ $employee->skills ?? '-' }}</td>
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
                </div>
                
                <!-- Address Details -->
                <div class="col-span-1 md:col-span-2 mt-4">
                    <h3 class="text-xl font-bold mb-4 border-b pb-2">Address Details</h3>
                    <table class="w-full">
                        <tr class="border-b">
                            <td class="py-3 font-semibold w-1/6">Address 1</td>
                            <td class="w-2/6">{{ $employee->address1 ?? '-' }}</td>
                            <td class="py-3 font-semibold w-1/6">Address 2</td>
                            <td class="w-2/6">{{ $employee->address2 ?? '-' }}</td>
                        </tr>
                        <tr class="border-b">
                            <td class="py-3 font-semibold">City</td>
                            <td>{{ $employee->city ?? '-' }}</td>
                            <td class="py-3 font-semibold">State</td>
                            <td>{{ $employee->state ?? '-' }}</td>
                        </tr>
                        <tr class="border-b">
                            <td class="py-3 font-semibold">Country</td>
                            <td>{{ $employee->country ?? '-' }}</td>
                            <td class="py-3 font-semibold">PIN Code</td>
                            <td>{{ $employee->pin ?? '-' }}</td>
                        </tr>
                    </table>
                </div>
            </div>

            <div class="mt-8 text-center">
                <a href="{{ route('employee.profile.edit') }}" class="bg-blue-600 text-white px-8 py-3 rounded-lg font-semibold hover:bg-blue-700 transition-colors inline-block">
                    Edit Profile
                </a>
            </div>

        </div>
    </div>
</div>
@endsection
