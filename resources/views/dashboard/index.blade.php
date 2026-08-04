@extends('layouts.app')

@section('content')

<div class="space-y-8">

    <!-- Welcome Section -->
    <div class="flex flex-col sm:flex-row justify-between sm:items-center gap-4 bg-white p-6 md:p-8 rounded-2xl border border-slate-100 shadow-sm">
        <div>
            <h1 class="text-2xl md:text-3xl font-bold tracking-tight text-slate-800 flex items-center gap-2.5">
                Welcome Back,
                <span class="text-blue-600 font-extrabold">
                    {{ session('full_name') ?? 'Administrator' }}
                </span>
                <span class="inline-block">👋</span>
            </h1>
            <p class="text-slate-500 mt-1 text-sm">
                Here's what's happening in your organization today.
            </p>
        </div>
        @if(in_array(session('role'), ['Admin', 'HR']))
        <div>
            <a href="{{ route('employees.create') }}" class="inline-flex items-center justify-center gap-2 bg-blue-600 hover:bg-blue-700 text-white font-semibold px-6 py-3 rounded-xl shadow-lg transition-all hover:-translate-y-0.5 cursor-pointer">
                <i class="fa-solid fa-plus text-sm"></i>
                <span>Add Employee</span>
            </a>
        </div>
        @endif
    </div>

    <!-- Statistics Cards Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Total Employees Card -->
        <div class="group bg-white rounded-2xl border border-slate-100 shadow-sm p-6 hover-lift border-l-4 border-l-blue-600 transition-all duration-300">
            <div class="flex justify-between items-start">
                <div class="space-y-2.5">
                    <p class="text-slate-400 text-[10px] font-bold uppercase tracking-wider">
                        Total Employees
                    </p>
                    <h2 class="text-3xl font-bold text-slate-850">
                        {{ $totalEmployees }}
                    </h2>
                    <p class="text-xs text-emerald-600 font-semibold flex items-center gap-1">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                        Active Database Records
                    </p>
                </div>
                <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center text-xl shadow-sm">
                    <i class="fa-solid fa-users"></i>
                </div>
            </div>
        </div>

        <!-- Departments Card -->
        <div class="group bg-white rounded-2xl border border-slate-100 shadow-sm p-6 hover-lift border-l-4 border-l-emerald-600 transition-all duration-300">
            <div class="flex justify-between items-start">
                <div class="space-y-2.5">
                    <p class="text-slate-400 text-[10px] font-bold uppercase tracking-wider">
                        Departments
                    </p>
                    <h2 class="text-3xl font-bold text-slate-850">
                        {{ $totalDepartments }}
                    </h2>
                    <p class="text-xs text-emerald-600 font-semibold flex items-center gap-1">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                        Active Departments
                    </p>
                </div>
                <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-xl shadow-sm">
                    <i class="fa-solid fa-sitemap"></i>
                </div>
            </div>
        </div>

        <!-- Designations Card -->
        <div class="group bg-white rounded-2xl border border-slate-100 shadow-sm p-6 hover-lift border-l-4 border-l-amber-500 transition-all duration-300">
            <div class="flex justify-between items-start">
                <div class="space-y-2.5">
                    <p class="text-slate-400 text-[10px] font-bold uppercase tracking-wider">
                        Designations
                    </p>
                    <h2 class="text-3xl font-bold text-slate-850">
                        {{ $totalDesignations }}
                    </h2>
                    <p class="text-xs text-blue-600 font-semibold flex items-center gap-1">
                        <i class="fa-solid fa-code-fork text-[10px]"></i>
                        Registered Job Positions
                    </p>
                </div>
                <div class="w-12 h-12 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center text-xl shadow-sm">
                    <i class="fa-solid fa-briefcase"></i>
                </div>
            </div>
        </div>

        <!-- Active Employees Card -->
        <div class="group bg-white rounded-2xl border border-slate-100 shadow-sm p-6 hover-lift border-l-4 border-l-rose-500 transition-all duration-300">
            <div class="flex justify-between items-start">
                <div class="space-y-2.5">
                    <p class="text-slate-400 text-[10px] font-bold uppercase tracking-wider">
                        Active Employees
                    </p>
                    <h2 class="text-3xl font-bold text-slate-850">
                        {{ $activeEmployees }}
                    </h2>
                    <p class="text-xs text-rose-600 font-semibold flex items-center gap-1">
                        <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>
                        Currently Working
                    </p>
                </div>
                <div class="w-12 h-12 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center text-xl shadow-sm">
                    <i class="fa-solid fa-user-check"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Lower Section Grid (Quick Access + Active Session) -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        @if(in_array(session('role'), ['Admin', 'HR']))
        <!-- Quick Access Controls -->
        <div class="lg:col-span-2 bg-white p-6 rounded-2xl border border-slate-100 shadow-sm space-y-6">
            <h2 class="text-base font-bold text-slate-800 flex items-center gap-2">
                <span class="text-amber-500">⚡</span> Quick Access Controls
            </h2>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <!-- Employee Master -->
                <a href="{{ route('employees.index') }}" class="flex flex-col items-center justify-center p-6 bg-gradient-employee-card rounded-2xl text-white text-center shadow-md transition-all hover:scale-[1.03] duration-300 hover:shadow-lg">
                    <div class="w-12 h-12 rounded-2xl bg-white/15 flex items-center justify-center text-xl mb-3 shadow-inner">
                        <i class="fa-solid fa-address-card text-lg"></i>
                    </div>
                    <span class="text-sm font-bold block">Employee Master</span>
                    <span class="text-[10px] opacity-80 mt-1">View & Edit Directory</span>
                </a>

                <!-- Departments -->
                <a href="{{ route('departments.index') }}" class="flex flex-col items-center justify-center p-6 bg-gradient-employee-card rounded-2xl text-white text-center shadow-md transition-all hover:scale-[1.03] duration-300 hover:shadow-lg">
                    <div class="w-12 h-12 rounded-2xl bg-white/15 flex items-center justify-center text-xl mb-3 shadow-inner">
                        <i class="fa-solid fa-sitemap text-lg"></i>
                    </div>
                    <span class="text-sm font-bold block">Departments</span>
                    <span class="text-[10px] opacity-80 mt-1">Manage Offices</span>
                </a>

                <!-- Designations -->
                <a href="{{ route('designations.index') }}" class="flex flex-col items-center justify-center p-6 bg-gradient-employee-card rounded-2xl text-white text-center shadow-md transition-all hover:scale-[1.03] duration-300 hover:shadow-lg">
                    <div class="w-12 h-12 rounded-2xl bg-white/15 flex items-center justify-center text-xl mb-3 shadow-inner">
                        <i class="fa-solid fa-briefcase text-lg"></i>
                    </div>
                    <span class="text-sm font-bold block">Designations</span>
                    <span class="text-[10px] opacity-80 mt-1">Manage Positions</span>
                </a>
            </div>
        </div>
        @endif

        <!-- Active Session Credentials -->
        <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm space-y-6 {{ in_array(session('role'), ['Admin', 'HR']) ? '' : 'lg:col-span-3' }}">
            <h2 class="text-base font-bold text-slate-800 flex items-center gap-2">
                <span class="text-blue-500">🛡️</span> Active Session Credentials
            </h2>
            <div class="space-y-4">
                <div class="flex justify-between items-center pb-3 border-b border-slate-50">
                    <span class="text-xs text-slate-400 font-semibold">Logged-in User</span>
                    <span class="text-xs text-slate-800 font-bold">{{ session('full_name') ?? 'Administrator' }}</span>
                </div>
                <div class="flex justify-between items-center pb-3 border-b border-slate-50">
                    <span class="text-xs text-slate-400 font-semibold">Security Role</span>
                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-blue-50 text-blue-600 border border-blue-100 flex items-center gap-1">
                        <i class="fa-solid fa-user-shield text-[9px]"></i> {{ session('role') ?? 'Admin' }}
                    </span>
                </div>
                <div class="flex justify-between items-center pb-3 border-b border-slate-50">
                    <span class="text-xs text-slate-400 font-semibold">Session Date</span>
                    <span class="text-xs text-slate-800 font-bold">{{ now()->format('d M Y') }}</span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-xs text-slate-400 font-semibold">Session Time</span>
                    <span class="text-xs text-slate-800 font-bold">{{ now()->format('h:i A') }}</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Data Sections -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Employees by Department Chart -->
        <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm space-y-6">
            <h2 class="text-base font-bold text-slate-800 flex items-center gap-2">
                <span class="text-indigo-500">📊</span> Employees by Department
            </h2>
            @if($employeesByDepartment->isEmpty())
                <div class="flex items-center justify-center p-8 bg-slate-50 rounded-xl border border-dashed border-slate-200">
                    <p class="text-slate-500 text-sm font-medium">No employee data available</p>
                </div>
            @else
                <div class="space-y-4">
                    @foreach($employeesByDepartment as $dept)
                        <div>
                            <div class="flex justify-between items-center mb-1">
                                <span class="text-sm font-medium text-slate-700">{{ $dept->department ?? 'Unassigned' }}</span>
                                <span class="text-xs font-bold bg-indigo-50 text-indigo-700 px-2.5 py-0.5 rounded-full">{{ $dept->total }}</span>
                            </div>
                            <div class="w-full bg-slate-100 rounded-full h-2">
                                <div class="bg-indigo-500 h-2 rounded-full" style="width: {{ $totalEmployees > 0 ? ($dept->total / $totalEmployees) * 100 : 0 }}%"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        <!-- Recent Joiners -->
        <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm space-y-6">
            <h2 class="text-base font-bold text-slate-800 flex items-center gap-2">
                <span class="text-emerald-500">🎉</span> Recent Joiners
            </h2>
            @if($recentJoiners->isEmpty())
                <div class="flex items-center justify-center p-8 bg-slate-50 rounded-xl border border-dashed border-slate-200">
                    <p class="text-slate-500 text-sm font-medium">No recent joiners found</p>
                </div>
            @else
                <div class="space-y-4">
                    @foreach($recentJoiners as $employee)
                        <div class="flex items-center gap-4 p-3 hover:bg-slate-50 rounded-xl transition-colors border border-transparent hover:border-slate-100">
                            <div class="w-10 h-10 rounded-full bg-slate-200 overflow-hidden flex-shrink-0">
                                @if(isset($employee) && $employee->profile_picture)
                                    <img src="{{ asset('storage/' . $employee->profile_picture) }}" alt="Photo" class="w-full h-full object-cover">
                                @else
                                    <div class="w-full h-full bg-emerald-100 text-emerald-600 flex items-center justify-center font-bold text-sm">
                                        {{ substr($employee->emp_name, 0, 1) }}
                                    </div>
                                @endif
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-bold text-slate-800 truncate">{{ $employee->emp_name }} <span class="text-xs text-slate-400 font-normal">({{ $employee->emp_code }})</span></p>
                                <p class="text-xs text-slate-500 truncate">{{ $employee->designation ? $employee->designation->title : '-' }} &bull; {{ $employee->department ? $employee->department->name : '-' }}</p>
                            </div>
                            <div class="text-right flex-shrink-0">
                                <p class="text-xs font-semibold text-slate-700">{{ \Carbon\Carbon::parse($employee->joining_date)->format('d M, Y') }}</p>
                                <span class="inline-block mt-1 px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-50 text-emerald-600 border border-emerald-100">
                                    {{ $employee->status }}
                                </span>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    <!-- Probation Employees -->
    <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm space-y-6">
        <h2 class="text-base font-bold text-slate-800 flex items-center gap-2">
            <span class="text-amber-500">⏳</span> Probation Employees
        </h2>
        @if($probationEmployees->isEmpty())
            <div class="flex items-center justify-center p-8 bg-slate-50 rounded-xl border border-dashed border-slate-200">
                <p class="text-slate-500 text-sm font-medium">No employees on probation</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-slate-100 bg-slate-50">
                            <th class="py-3 px-4 text-xs font-bold text-slate-500 uppercase tracking-wider rounded-tl-xl">Employee</th>
                            <th class="py-3 px-4 text-xs font-bold text-slate-500 uppercase tracking-wider">Department</th>
                            <th class="py-3 px-4 text-xs font-bold text-slate-500 uppercase tracking-wider">Joining Date</th>
                            <th class="py-3 px-4 text-xs font-bold text-slate-500 uppercase tracking-wider">Days Remaining</th>
                            <th class="py-3 px-4 text-xs font-bold text-slate-500 uppercase tracking-wider rounded-tr-xl text-right">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($probationEmployees as $probation)
                            <tr class="hover:bg-slate-50 transition-colors">
                                <td class="py-3 px-4">
                                    <div class="flex items-center gap-3">
                                        <div class="w-8 h-8 rounded-full bg-slate-200 overflow-hidden flex-shrink-0">
                                            @if(isset($probation) && $probation->profile_picture)
                                                <img src="{{ asset('storage/' . $probation->profile_picture) }}" alt="Photo" class="w-full h-full object-cover">
                                            @else
                                                <div class="w-full h-full bg-amber-100 text-amber-600 flex items-center justify-center font-bold text-xs">
                                                    {{ substr($probation->emp_name, 0, 1) }}
                                                </div>
                                            @endif
                                        </div>
                                        <div>
                                            <p class="text-sm font-bold text-slate-800">{{ $probation->emp_name }}</p>
                                            <p class="text-[10px] text-slate-400 font-semibold">{{ $probation->emp_code }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="py-3 px-4 text-sm text-slate-700">{{ $probation->department ? $probation->department->name : '-' }}</td>
                                <td class="py-3 px-4 text-sm text-slate-700">{{ \Carbon\Carbon::parse($probation->joining_date)->format('d M, Y') }}</td>
                                <td class="py-3 px-4 text-sm text-slate-700">
                                    @php
                                        $joiningDate = \Carbon\Carbon::parse($probation->joining_date);
                                        $probationEnd = $joiningDate->copy()->addMonths(6);
                                        $daysRemaining = now()->diffInDays($probationEnd, false);
                                    @endphp
                                    @if($daysRemaining > 0)
                                        <span class="text-amber-600 font-semibold">{{ intval($daysRemaining) }} days</span>
                                    @else
                                        <span class="text-rose-600 font-semibold">Overdue</span>
                                    @endif
                                </td>
                                <td class="py-3 px-4 text-center">
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-semibold bg-amber-50 text-amber-700 border border-amber-200/50">
                                        <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                                        {{ $probation->status === 'Probation' ? 'Probation' : $probation->employment_type }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

</div>

@endsection
