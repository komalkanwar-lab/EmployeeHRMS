@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="bg-white rounded-xl shadow-lg">
        <div class="bg-yellow-500 text-white p-6 rounded-t-xl">
            <h2 class="text-3xl font-bold"> Edit User </h2>
        </div>
        <form action="{{ route('users.update', $user->id) }}" method="POST" class="p-8 space-y-6">
            @csrf
            @method('PUT')
            <div>
                <label class="block text-sm font-semibold text-slate-700">Username</label>
                <input type="text" name="username" value="{{ old('username', $user->username) }}" class="w-full mt-2 border rounded-lg p-3 focus:ring-2 focus:ring-blue-500">
                @error('username') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block text-sm font-semibold text-slate-700">Full Name</label>
                <input type="text" name="full_name" value="{{ old('full_name', $user->full_name) }}" class="w-full mt-2 border rounded-lg p-3 focus:ring-2 focus:ring-blue-500">
                @error('full_name') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block text-sm font-semibold text-slate-700">Email Address</label>
                <input type="email" name="email" value="{{ old('email', $user->email) }}" class="w-full mt-2 border rounded-lg p-3 focus:ring-2 focus:ring-blue-500">
                @error('email') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block text-sm font-semibold text-slate-700">Password (leave blank to keep current)</label>
                <input type="password" name="password" class="w-full mt-2 border rounded-lg p-3 focus:ring-2 focus:ring-blue-500">
                @error('password') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block text-sm font-semibold text-slate-700">Role</label>
                <select name="role" class="w-full mt-2 border rounded-lg p-3 focus:ring-2 focus:ring-blue-500">
                    <option value="Employee" {{ old('role', $user->role) == 'Employee' ? 'selected' : '' }}>Employee</option>
                    <option value="HR" {{ old('role', $user->role) == 'HR' ? 'selected' : '' }}>HR</option>
                    <option value="Admin" {{ old('role', $user->role) == 'Admin' ? 'selected' : '' }}>Admin</option>
                </select>
                @error('role') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block text-sm font-semibold text-slate-700">Status</label>
                <select name="status" class="w-full mt-2 border rounded-lg p-3 focus:ring-2 focus:ring-blue-500">
                    <option value="Active" {{ old('status', $user->status) == 'Active' ? 'selected' : '' }}>Active</option>
                    <option value="Inactive" {{ old('status', $user->status) == 'Inactive' ? 'selected' : '' }}>Inactive</option>
                </select>
                @error('status') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
            </div>
            <div class="flex gap-4">
                <button type="submit" class="bg-yellow-500 hover:bg-yellow-605 text-white px-8 py-3 rounded-lg font-semibold">Update</button>
                <a href="{{ route('users.index') }}" class="bg-gray-300 hover:bg-gray-405 text-slate-700 px-8 py-3 rounded-lg font-semibold">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
