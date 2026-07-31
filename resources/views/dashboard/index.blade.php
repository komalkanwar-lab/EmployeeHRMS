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
        <div>
            <a href="{{ route('employees.create') }}" class="inline-flex items-center justify-center gap-2 bg-blue-600 hover:bg-blue-700 text-white font-semibold px-6 py-3 rounded-xl shadow-lg transition-all hover:-translate-y-0.5 cursor-pointer">
                <i class="fa-solid fa-plus text-sm"></i>
                <span>Add Employee</span>
            </a>
        </div>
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
        <!-- Quick Access Controls -->
        <div class="lg:col-span-2 bg-white p-6 rounded-2xl border border-slate-100 shadow-sm space-y-6">
            <h2 class="text-base font-bold text-slate-800 flex items-center gap-2">
                <span class="text-amber-500">⚡</span> Quick Access Controls
            </h2>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <!-- Employee Master -->
                <a href="{{ route('employees.index') }}" class="flex flex-col items-center justify-center p-6 bg-gradient-to-br from-blue-600 to-indigo-700 rounded-2xl text-white text-center shadow-md transition-all hover:scale-[1.03] duration-300 hover:shadow-lg">
                    <div class="w-12 h-12 rounded-2xl bg-white/15 flex items-center justify-center text-xl mb-3 shadow-inner">
                        <i class="fa-solid fa-address-card text-lg"></i>
                    </div>
                    <span class="text-sm font-bold block">Employee Master</span>
                    <span class="text-[10px] opacity-80 mt-1">View & Edit Directory</span>
                </a>

                <!-- Departments -->
                <div class="flex flex-col items-center justify-center p-6 bg-slate-50/30 border border-slate-100 rounded-2xl text-center">
                    <div class="w-12 h-12 rounded-xl bg-emerald-50/80 text-emerald-600 flex items-center justify-center text-xl mb-3 shadow-sm border border-emerald-100/30">
                        <i class="fa-solid fa-sitemap"></i>
                    </div>
                    <span class="text-sm font-semibold text-slate-800 block">Departments</span>
                    <span class="text-[9px] bg-slate-100/80 text-slate-400 px-2 py-0.5 rounded-full uppercase tracking-wider font-bold scale-90 mt-2">Coming Soon</span>
                </div>

                <!-- Designations -->
                <div class="flex flex-col items-center justify-center p-6 bg-slate-50/30 border border-slate-100 rounded-2xl text-center">
                    <div class="w-12 h-12 rounded-xl bg-amber-50/80 text-amber-600 flex items-center justify-center text-xl mb-3 shadow-sm border border-amber-100/30">
                        <i class="fa-solid fa-briefcase"></i>
                    </div>
                    <span class="text-sm font-semibold text-slate-800 block">Designations</span>
                    <span class="text-[9px] bg-slate-100/80 text-slate-400 px-2 py-0.5 rounded-full uppercase tracking-wider font-bold scale-90 mt-2">Coming Soon</span>
                </div>
            </div>
        </div>

        <!-- Active Session Credentials -->
        <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm space-y-6">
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

</div>

@endsection
