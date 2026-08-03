@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto">
    <div class="bg-white rounded-xl shadow-lg">
        <div class="bg-blue-600 text-white p-6 rounded-t-xl">
            <h2 class="text-3xl font-bold"> Add Employee </h2>
        </div>
        <form action="{{ route('employees.store') }}" method="POST" class="p-8" enctype="multipart/form-data">
            @csrf
            @include('employee.components.personal-info')
            @include('employee.components.employment-info')
            @include('employee.components.address-info')
            @include('employee.components.skills')
            @include('employee.components.employment-status')

            <div class="mt-10 text-center">
                <button class="bg-blue-600 hover:bg-blue-700 text-white px-8 py-3 rounded-lg">
                    Save Employee
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
