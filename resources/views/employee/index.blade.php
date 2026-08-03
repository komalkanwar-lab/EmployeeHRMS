@extends('layouts.app')

@section('content')

<div class="max-w-7xl mx-auto space-y-8">

{{-- Header --}}
<div class="flex flex-col sm:flex-row justify-between sm:items-center gap-4 bg-white p-6 md:p-8 rounded-2xl border border-slate-100 shadow-sm">
    <div>
        <h1 class="text-2xl md:text-3xl font-extrabold tracking-tight text-slate-800">
            Employee Management
        </h1>
        <p class="text-slate-500 mt-1.5 text-sm md:text-base">
            Manage employee records, departments, and organization information.
        </p>
    </div>

    @if(in_array(session('role'), ['Admin', 'HR']))
    <a href="{{ route('employees.create') }}"
        class="inline-flex items-center justify-center gap-2 bg-blue-600 hover:bg-blue-700 text-white font-semibold px-6 py-3 rounded-xl shadow-lg shadow-blue-500/20 hover:shadow-xl transition-all duration-300 hover:-translate-y-0.5 cursor-pointer">
        <i class="fa-solid fa-plus text-sm"></i>
        <span>Add Employee</span>
    </a>
    @endif
</div>

{{-- Stats Cards --}}
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">

    <!-- Total Employees Card -->
    <div class="group bg-white rounded-2xl border border-slate-100 shadow-sm p-6 hover-lift border-l-4 border-l-blue-600 transition-all duration-300">
        <div class="flex justify-between items-start">
            <div class="space-y-2.5">
                <p class="text-slate-400 text-xs font-bold uppercase tracking-wider">
                    Total Employees
                </p>
                <h2 class="text-3xl font-bold text-slate-800 group-hover:text-blue-600 transition-colors">
                    {{ $totalEmployees }}
                </h2>
            </div>
            <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center text-xl group-hover:bg-blue-600 group-hover:text-white transition-all duration-300 shadow-sm">
                <i class="fa-solid fa-users"></i>
            </div>
        </div>
    </div>

    <!-- Active Employees Card -->
    <div class="group bg-white rounded-2xl border border-slate-100 shadow-sm p-6 hover-lift border-l-4 border-l-emerald-600 transition-all duration-300">
        <div class="flex justify-between items-start">
            <div class="space-y-2.5">
                <p class="text-slate-400 text-xs font-bold uppercase tracking-wider">
                    Active Employees
                </p>
                <h2 class="text-3xl font-bold text-slate-800 group-hover:text-emerald-600 transition-colors">
                    {{ $activeEmployees }}
                </h2>
            </div>
            <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-xl group-hover:bg-emerald-600 group-hover:text-white transition-all duration-300 shadow-sm">
                <i class="fa-solid fa-user-check"></i>
            </div>
        </div>
    </div>

    <!-- Probation Card -->
    <div class="group bg-white rounded-2xl border border-slate-100 shadow-sm p-6 hover-lift border-l-4 border-l-amber-500 transition-all duration-300">
        <div class="flex justify-between items-start">
            <div class="space-y-2.5">
                <p class="text-slate-400 text-xs font-bold uppercase tracking-wider">
                    Probation
                </p>
                <h2 class="text-3xl font-bold text-slate-800 group-hover:text-amber-500 transition-colors">
                    {{ $probationEmployees }}
                </h2>
            </div>
            <div class="w-12 h-12 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center text-xl group-hover:bg-amber-600 group-hover:text-white transition-all duration-300 shadow-sm">
                <i class="fa-solid fa-hourglass-half"></i>
            </div>
        </div>
    </div>

    <!-- Notice Period Card -->
    <div class="group bg-white rounded-2xl border border-slate-100 shadow-sm p-6 hover-lift border-l-4 border-l-rose-500 transition-all duration-300">
        <div class="flex justify-between items-start">
            <div class="space-y-2.5">
                <p class="text-slate-400 text-xs font-bold uppercase tracking-wider">
                    Notice Period
                </p>
                <h2 class="text-3xl font-bold text-slate-800 group-hover:text-rose-600 transition-colors">
                    {{ $noticeEmployees }}
                </h2>
            </div>
            <div class="w-12 h-12 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center text-xl group-hover:bg-rose-600 group-hover:text-white transition-all duration-300 shadow-sm">
                <i class="fa-solid fa-triangle-exclamation"></i>
            </div>
        </div>
    </div>

</div>

{{-- Success Message --}}
@if(session('success'))
    <div class="flex items-center gap-3 bg-emerald-50 border border-emerald-200/60 text-emerald-800 px-5 py-4 rounded-xl shadow-sm">
        <i class="fa-solid fa-circle-check text-emerald-600 text-lg"></i>
        <span class="font-medium text-sm">{{ session('success') }}</span>
    </div>
@endif

<!-- Search & Filters Panel -->
<form method="GET" action="{{ route('employees.index') }}" id="filterForm" class="bg-white p-5 rounded-2xl border border-slate-100 shadow-sm flex flex-col md:flex-row md:items-center gap-4">
    <div class="flex-1 grid grid-cols-1 sm:grid-cols-3 gap-4">
        <!-- Search Name -->
        <div class="relative">
            <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 pointer-events-none text-slate-400">
                <i class="fa-solid fa-magnifying-glass text-xs"></i>
            </span>
            <input type="text" name="search" id="searchEmployee" placeholder="Search Employee..." value="{{ request('search') }}"
                   class="w-full pl-9 pr-4 py-2.5 text-xs rounded-xl border border-slate-200 bg-slate-50/30 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500">
        </div>

        <!-- Department Selector -->
        <div>
            <select name="department_id" id="filterDepartment" onchange="this.form.submit()"
                    class="w-full px-3 py-2.5 text-xs rounded-xl border border-slate-200 bg-slate-50/30 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500">
                <option value="">Department dropdown</option>
                @foreach($departments as $dept)
                    <option value="{{ $dept->id }}" {{ request('department_id') == $dept->id ? 'selected' : '' }}>{{ $dept->name }}</option>
                @endforeach
            </select>
        </div>

        <!-- Status Selector -->
        <div>
            <select name="status" id="filterStatus" onchange="this.form.submit()"
                    class="w-full px-3 py-2.5 text-xs rounded-xl border border-slate-200 bg-slate-50/30 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500">
                <option value="">Status dropdown</option>
                <option value="Active" {{ request('status') == 'Active' ? 'selected' : '' }}>Active</option>
                <option value="Probation" {{ request('status') == 'Probation' ? 'selected' : '' }}>Probation</option>
                <option value="Notice Period" {{ request('status') == 'Notice Period' ? 'selected' : '' }}>Notice Period</option>
                <option value="Inactive" {{ request('status') == 'Inactive' ? 'selected' : '' }}>Inactive</option>
            </select>
        </div>
    </div>

    <div class="flex items-center gap-3">
        <a href="{{ route('employees.index') }}" id="btnReset" class="flex-1 sm:flex-none inline-flex items-center justify-center gap-1.5 bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold px-5 py-2.5 rounded-xl text-xs transition duration-250 cursor-pointer">
            <i class="fa-solid fa-rotate-left"></i>
            <span>Reset</span>
        </a>
        <button type="button" id="btnExport" class="flex-1 sm:flex-none inline-flex items-center justify-center gap-1.5 bg-emerald-600 hover:bg-emerald-700 text-white font-semibold px-5 py-2.5 rounded-xl text-xs shadow-md shadow-emerald-600/10 transition duration-250 cursor-pointer">
            <i class="fa-solid fa-file-export"></i>
            <span>Export</span>
        </button>
    </div>
</form>

{{-- Employee Table Card --}}
<div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
    <div class="overflow-x-auto custom-scrollbar">
        <table class="w-full text-left border-collapse">
            <thead class="bg-gradient-employee-card text-white sticky top-0 z-10">
                <tr>
                    <th class="px-5 py-4 text-xs font-bold uppercase tracking-wider text-center w-[8%]">S.No</th>
                    <th class="px-5 py-4 text-xs font-bold uppercase tracking-wider text-center w-[15%]">Employee Code</th>
                    <th class="px-5 py-4 text-xs font-bold uppercase tracking-wider text-left w-[25%]">Employee Name</th>
                    <th class="px-5 py-4 text-xs font-bold uppercase tracking-wider text-left w-[15%]">Department</th>
                    <th class="px-5 py-4 text-xs font-bold uppercase tracking-wider text-left w-[15%]">Designation</th>
                    <th class="px-5 py-4 text-xs font-bold uppercase tracking-wider text-center w-[12%]">Status</th>
                    <th class="px-5 py-4 text-xs font-bold uppercase tracking-wider text-center w-[15%]">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @php
                    $s_no = ($employees->currentPage() - 1) * $employees->perPage() + 1;
                @endphp
                @forelse($employees as $employee)
                    <tr class="hover:bg-slate-50/60 transition-colors duration-150">
                        <td class="emp-sno px-5 py-4 text-center text-sm font-semibold text-slate-500">
                            {{ $s_no }}
                        </td>
                        <td class="emp-code px-5 py-4 text-center text-sm font-bold text-blue-600">
                            {{ $employee->emp_code }}
                        </td>
                        <td class="emp-name px-5 py-4 text-sm font-semibold text-slate-800">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-full bg-slate-200 overflow-hidden flex-shrink-0">
                                    @if($employee->profile_picture)
                                        <img src="{{ asset('storage/' . $employee->profile_picture) }}" alt="Photo" class="w-full h-full object-cover">
                                    @else
                                        <div class="w-full h-full bg-blue-100 text-blue-600 flex items-center justify-center font-bold text-xs">
                                            {{ substr($employee->emp_name, 0, 1) }}
                                        </div>
                                    @endif
                                </div>
                                <span>{{ $employee->emp_name }}</span>
                            </div>
                        </td>
                        <td class="emp-dept px-5 py-4 text-sm font-medium text-slate-700">
                            {{ $employee->department ? $employee->department->name : '-' }}
                        </td>
                        <td class="emp-designation px-5 py-4 text-sm font-medium text-slate-700">
                            {{ $employee->designation ? $employee->designation->title : '-' }}
                        </td>
                        <td class="emp-status px-5 py-4 text-center" data-status="{{ $employee->status }}">
                            @if($employee->status == 'Active')
                                <span class="emp-status-badge inline-flex items-center gap-1 bg-emerald-50 text-emerald-700 px-3 py-1 rounded-full text-xs font-semibold border border-emerald-200/50">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                    Active
                                </span>
                            @elseif($employee->status == 'Probation')
                                <span class="emp-status-badge inline-flex items-center gap-1 bg-amber-50 text-amber-700 px-3 py-1 rounded-full text-xs font-semibold border border-amber-200/50">
                                    <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                                    Probation
                                </span>
                            @elseif($employee->status == 'Notice Period')
                                <span class="emp-status-badge inline-flex items-center gap-1 bg-rose-50 text-rose-700 px-3 py-1 rounded-full text-xs font-semibold border border-rose-200/50">
                                    <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>
                                    Notice Period
                                </span>
                            @else
                                <span class="emp-status-badge inline-flex items-center gap-1 bg-slate-50 text-slate-700 px-3 py-1 rounded-full text-xs font-semibold border border-slate-200/50">
                                    <span class="w-1.5 h-1.5 rounded-full bg-slate-500"></span>
                                    Inactive
                                </span>
                            @endif
                        </td>
                        <td class="px-5 py-4">
                            <div class="flex justify-center items-center gap-1.5">
                                <!-- View (Green) -->
                                <a href="{{ route('employees.show', $employee->id) }}"
                                   class="inline-flex items-center justify-center w-8 h-8 rounded-xl bg-emerald-50 text-emerald-600 hover:bg-emerald-600 hover:text-white transition-all duration-200 shadow-sm"
                                   title="View details">
                                    <i class="fa-regular fa-eye text-sm"></i>
                                </a>

                                <!-- Edit (Amber) -->
                                <a href="{{ route('employees.edit', $employee->id) }}"
                                   class="inline-flex items-center justify-center w-8 h-8 rounded-xl bg-amber-50 text-amber-600 hover:bg-amber-500 hover:text-white transition-all duration-200 shadow-sm"
                                   title="Edit employee">
                                    <i class="fa-regular fa-pen-to-square text-sm"></i>
                                </a>

                                <!-- Delete (Red) - Admin only -->
                                @if(session('role') === 'Admin')
                                <form action="{{ route('employees.destroy', $employee->id) }}"
                                      method="POST" class="inline-block">
                                    @csrf
                                    @method('DELETE')
                                    <button onclick="return confirm('Are you sure you want to delete this employee?')"
                                            class="inline-flex items-center justify-center w-8 h-8 rounded-xl bg-rose-50 text-rose-600 hover:bg-rose-600 hover:text-white transition-all duration-200 shadow-sm cursor-pointer"
                                            title="Delete employee">
                                        <i class="fa-regular fa-trash-can text-sm"></i>
                                    </button>
                                </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @php
                        $s_no++;
                    @endphp
                @empty
                    <tr id="noRecordsRow">
                        <td colspan="7" class="text-center py-12 text-slate-400 font-medium">
                            <div class="flex flex-col items-center justify-center gap-3">
                                <i class="fa-solid fa-folder-open text-4xl text-slate-200"></i>
                                <span>No Employees Found</span>
                            </div>
                        </td>
                    </tr>
                @endforelse
                <!-- Client-side No Records display fallback row -->
                <tr id="noRecordsRow" class="hidden">
                    <td colspan="7" class="text-center py-12 text-slate-400 font-medium">
                        <div class="flex flex-col items-center justify-center gap-3">
                            <i class="fa-solid fa-folder-open text-4xl text-slate-200"></i>
                            <span>No matching records found for active filters</span>
                        </div>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

<!-- Pagination Area -->
<div class="mt-6 flex justify-between items-center bg-white p-4 rounded-2xl border border-slate-100 shadow-sm">
    <div class="text-xs font-medium text-slate-500">
        Showing {{ $employees->firstItem() ?? 0 }} to {{ $employees->lastItem() ?? 0 }} of {{ $employees->total() }} results
    </div>
    <div class="pagination-wrapper">
        {{ $employees->links() }}
    </div>
</div>

</div>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const btnExport = document.getElementById('btnExport');
        const tableRows = document.querySelectorAll('tbody tr:not(#noRecordsRow)');

        if (btnExport) {
            btnExport.addEventListener('click', () => {
                let csv = [];
                // Add header row
                csv.push(['S.No', 'Employee Code', 'Employee Name', 'Department', 'Designation', 'Status'].join(','));
                
                // Add visible rows
                tableRows.forEach(row => {
                    if (!row.classList.contains('hidden')) {
                        const sNoEl = row.querySelector('.emp-sno');
                        const codeEl = row.querySelector('.emp-code');
                        const nameEl = row.querySelector('.emp-name');
                        const deptEl = row.querySelector('.emp-dept');
                        const designationEl = row.querySelector('.emp-designation');
                        const statusBadgeEl = row.querySelector('.emp-status-badge');
                        
                        const sNo = sNoEl ? sNoEl.textContent.trim() : '';
                        const code = codeEl ? codeEl.textContent.trim() : '';
                        const name = nameEl ? nameEl.textContent.trim() : '';
                        const dept = deptEl ? deptEl.textContent.trim() : '';
                        const designation = designationEl ? designationEl.textContent.trim() : '';
                        const status = statusBadgeEl ? statusBadgeEl.textContent.trim() : '';
                        
                        csv.push([
                            `"${sNo}"`,
                            `"${code}"`,
                            `"${name}"`,
                            `"${dept}"`,
                            `"${designation}"`,
                            `"${status}"`
                        ].join(','));
                    }
                });

                if (csv.length <= 1) {
                    alert('No data to export.');
                    return;
                }

                const csvFile = new Blob([csv.join('\n')], { type: 'text/csv' });
                const downloadLink = document.createElement('a');
                downloadLink.download = `employee_export_${new Date().toISOString().split('T')[0]}.csv`;
                downloadLink.href = window.URL.createObjectURL(csvFile);
                downloadLink.style.display = 'none';
                document.body.appendChild(downloadLink);
                downloadLink.click();
                document.body.removeChild(downloadLink);
            });
        }
    });
</script>

@endsection
