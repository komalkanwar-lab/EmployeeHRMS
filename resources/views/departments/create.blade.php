@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="bg-white rounded-xl shadow-lg">
        <div class="bg-blue-600 text-white p-6 rounded-t-xl">
            <h2 class="text-3xl font-bold"> Add Department </h2>
        </div>
        <form action="{{ route('departments.store') }}" method="POST" class="p-8 space-y-6">
            @csrf
            <div>
                <label class="block text-sm font-semibold text-slate-700">Department Code</label>
                <input type="text" name="code" value="{{ old('code') }}" class="w-full mt-2 border rounded-lg p-3 focus:ring-2 focus:ring-blue-500">
                @error('code') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block text-sm font-semibold text-slate-700">Department Name</label>
                <input type="text" name="name" value="{{ old('name') }}" class="w-full mt-2 border rounded-lg p-3 focus:ring-2 focus:ring-blue-500">
                @error('name') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block text-sm font-semibold text-slate-700">Description</label>
                <textarea name="description" class="w-full mt-2 border rounded-lg p-3 focus:ring-2 focus:ring-blue-500">{{ old('description') }}</textarea>
            </div>
            <div class="flex gap-4">
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-8 py-3 rounded-lg font-semibold">Save</button>
                <a href="{{ route('departments.index') }}" class="bg-gray-300 hover:bg-gray-405 text-slate-700 px-8 py-3 rounded-lg font-semibold">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
