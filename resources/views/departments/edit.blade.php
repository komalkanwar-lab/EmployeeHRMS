@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="bg-white rounded-xl shadow-lg">
        <div class="bg-yellow-500 text-white p-6 rounded-t-xl">
            <h2 class="text-3xl font-bold"> Edit Department </h2>
        </div>
        <form action="{{ route('departments.update', $department->id) }}" method="POST" class="p-8 space-y-6">
            @csrf
            @method('PUT')
            <div>
                <label class="block text-sm font-semibold text-slate-700">Department Code</label>
                <input type="text" name="code" value="{{ old('code', $department->code) }}" class="w-full mt-2 border rounded-lg p-3 focus:ring-2 focus:ring-blue-500">
                @error('code') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block text-sm font-semibold text-slate-700">Department Name</label>
                <input type="text" name="name" value="{{ old('name', $department->name) }}" class="w-full mt-2 border rounded-lg p-3 focus:ring-2 focus:ring-blue-500">
                @error('name') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block text-sm font-semibold text-slate-700">Description</label>
                <textarea name="description" class="w-full mt-2 border rounded-lg p-3 focus:ring-2 focus:ring-blue-500">{{ old('description', $department->description) }}</textarea>
            </div>
            <div class="flex gap-4">
                <button type="submit" class="bg-yellow-500 hover:bg-yellow-600 text-white px-8 py-3 rounded-lg font-semibold">Update</button>
                <a href="{{ route('departments.index') }}" class="bg-gray-300 hover:bg-gray-405 text-slate-700 px-8 py-3 rounded-lg font-semibold">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
