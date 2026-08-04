@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto">
    <div class="bg-white rounded-xl shadow-lg">
        <div class="bg-yellow-500 text-white p-6 rounded-t-xl">
            <h2 class="text-3xl font-bold"> Edit My Profile </h2>
            <p class="mt-2"> Update your profile information </p>
        </div>

        @if(session('success'))
            <div class="m-8 mb-0 bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded relative" role="alert">
                <span class="block sm:inline">{{ session('success') }}</span>
            </div>
        @endif

        <form action="{{ route('employee.profile.update') }}" method="POST" class="p-8" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            {{--Personal Information (Editable except Code)--}}
            @include('employee.components.personal-info', ['employeeCodeReadonly' => true])

            {{-- Employment Information (Readonly) --}}
            @include('employee.components.employment-info', ['readonly' => true])

            {{-- Address (Editable) --}}
            @include('employee.components.address-info')

            {{-- Skills (Readonly) --}}
            @include('employee.components.skills', ['readonly' => true])

            {{-- Status (Readonly) --}}
            @include('employee.components.employment-status', ['readonly' => true])

            <div class="text-center mt-10">
                <button class="bg-yellow-500 hover:bg-yellow-600 text-white px-10 py-3 rounded-lg font-semibold transition-colors">
                    Update Profile
                </button>
                <a href="{{ route('employee.profile') }}" class="ml-3 bg-gray-500 hover:bg-gray-600 text-white px-10 py-3 rounded-lg font-semibold transition-colors">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
