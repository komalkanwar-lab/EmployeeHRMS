@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto space-y-8">
    <div class="flex flex-col sm:flex-row justify-between sm:items-center gap-4 bg-white p-6 md:p-8 rounded-2xl border border-slate-100 shadow-sm">
        <div>
            <h1 class="text-2xl md:text-3xl font-extrabold tracking-tight text-slate-800">
                Department Management
            </h1>
            <p class="text-slate-500 mt-1.5 text-sm md:text-base">
                Manage organization departments.
            </p>
        </div>
        <div class="flex flex-col sm:flex-row gap-3">
            <form action="{{ route('departments.index') }}" method="GET" class="relative">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search departments..." class="pl-10 pr-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all w-full sm:w-64">
                <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400"></i>
                @if(request('search'))
                    <a href="{{ route('departments.index') }}" class="absolute right-3.5 top-1/2 -translate-y-1/2 text-slate-400 hover:text-rose-500">
                        <i class="fa-solid fa-xmark"></i>
                    </a>
                @endif
            </form>

            <a href="{{ route('departments.create') }}"
                class="inline-flex items-center justify-center gap-2 bg-blue-600 hover:bg-blue-700 text-white font-semibold px-6 py-3 rounded-xl shadow-lg transition-all cursor-pointer flex-shrink-0">
                <i class="fa-solid fa-plus text-sm"></i>
                <span>Add Department</span>
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-5 py-4 rounded-xl shadow-sm">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead class="bg-gradient-employee-card text-white">
                    <tr>
                        <th class="px-5 py-4 text-xs font-bold uppercase tracking-wider text-center w-[10%]">S.No</th>
                        <th class="px-5 py-4 text-xs font-bold uppercase tracking-wider text-left w-[20%]">Department Code</th>
                        <th class="px-5 py-4 text-xs font-bold uppercase tracking-wider text-left w-[40%]">Department Name</th>
                        <th class="px-5 py-4 text-xs font-bold uppercase tracking-wider text-center w-[30%]">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @php $s_no = 1; @endphp
                    @forelse($departments as $dept)
                        <tr class="hover:bg-slate-50 transition-colors">
                            <td class="px-5 py-4 text-center text-sm font-semibold text-slate-500">{{ $s_no++ }}</td>
                            <td class="px-5 py-4 text-sm font-bold text-blue-600">{{ $dept->code }}</td>
                            <td class="px-5 py-4 text-sm font-semibold text-slate-800">{{ $dept->name }}</td>
                            <td class="px-5 py-4">
                                <div class="flex justify-center items-center gap-1.5">
                                    <a href="{{ route('departments.edit', $dept->id) }}"
                                       class="inline-flex items-center justify-center w-8 h-8 rounded-xl bg-amber-50 text-amber-600 hover:bg-amber-500 hover:text-white transition-all shadow-sm">
                                        <i class="fa-regular fa-pen-to-square text-sm"></i>
                                    </a>
                                    @if(session('role') === 'Admin')
                                    <form action="{{ route('departments.destroy', $dept->id) }}" method="POST" class="inline-block">
                                        @csrf
                                        @method('DELETE')
                                        <button onclick="return confirm('Are you sure?')"
                                                class="inline-flex items-center justify-center w-8 h-8 rounded-xl bg-rose-50 text-rose-600 hover:bg-rose-600 hover:text-white transition-all shadow-sm cursor-pointer">
                                            <i class="fa-regular fa-trash-can text-sm"></i>
                                        </button>
                                    </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center py-12 text-slate-400">No Departments Found</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="mt-6">
        {{ $departments->links() }}
    </div>
</div>
@endsection
