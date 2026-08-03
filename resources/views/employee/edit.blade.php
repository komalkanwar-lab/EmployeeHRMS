@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto">
    <div class="bg-white rounded-xl shadow-lg">
        <div class="bg-yellow-500 text-white p-6 rounded-t-xl">
            <h2 class="text-3xl font-bold"> Edit Employee </h2>
            <p class="mt-2"> Update Employee Information </p>
        </div>
        <form action="{{ route('employees.update',$employee->id) }}" method="POST" class="p-8" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            {{--Personal Information--}}
            @include('employee.components.personal-info')

            {{-- Employment Information --}}
            @include('employee.components.employment-info')

            {{-- Address --}}
            @include('employee.components.address-info')

            {{-- Skills --}}
            @include('employee.components.skills')

            {{-- Status --}}
            @include('employee.components.employment-status')

            <div class="text-center mt-10">
                <button class="bg-yellow-500 hover:bg-yellow-600 text-white px-10 py-3 rounded-lg">
                    Update Employee
                </button>
                <a href="{{ route('employees.index') }}" class="ml-3 bg-gray-500 hover:bg-gray-600 text-white px-10 py-3 rounded-lg">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
