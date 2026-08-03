<h2 class="section-title"> Personal Information </h2>
<div class="grid grid-cols-2 gap-6">
    {{-- Employee Name --}}
    <div>
        <label class="label"> Employee Name <span class="text-red-500">*</span> </label>
        <input type="text" name="emp_name" value="{{ old('emp_name', isset($employee) ? $employee->emp_name : '') }}" class="input">
        @error('emp_name')
            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
        @enderror
    </div>

    {{-- Employee Code --}}
    <div>
        <label class="label"> Employee Code <span class="text-red-500">*</span> </label>
        <input type="text" name="emp_code" value="{{ old('emp_code', isset($employee) ? $employee->emp_code : '') }}" class="input" {{ (isset($employeeCodeReadonly) && $employeeCodeReadonly) ? 'disabled' : '' }}>
        @error('emp_code')
            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
        @enderror
    </div>

    {{-- Gender --}}
    <div>
        <label class="label"> Gender </label>
        <div class="mt-2 space-x-4">
            <label>
                <input type="radio" name="gender" value="Male" {{ old('gender', isset($employee) ? $employee->gender : '') == 'Male' ? 'checked' : '' }}> Male
            </label>
            <label>
                <input type="radio" name="gender" value="Female" {{ old('gender', isset($employee) ? $employee->gender : '') == 'Female' ? 'checked' : '' }}> Female
            </label>
            <label>
                <input type="radio" name="gender" value="Other" {{ old('gender', isset($employee) ? $employee->gender : '') == 'Other' ? 'checked' : '' }}> Other
            </label>
        </div>
        @error('gender')
            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
        @enderror
    </div>

    {{-- Date of Birth --}}
    <div>
        <label class="label"> Date of Birth <span class="text-red-500">*</span> </label>
        <input type="date" name="dob" value="{{ old('dob', isset($employee) && $employee->dob ? \Carbon\Carbon::parse($employee->dob)->format('Y-m-d') : '') }}" class="input">
        @error('dob')
            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
        @enderror
    </div>

    {{-- Mobile Number --}}
    <div>
        <label class="label"> Mobile Number <span class="text-red-500">*</span> </label>
        <input type="text" name="mobile" value="{{ old('mobile', isset($employee) ? $employee->mobile : '') }}" class="input">
        @error('mobile')
            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
        @enderror
    </div>

    {{-- Email --}}
    <div>
        <label class="label"> Email Address <span class="text-red-500">*</span> </label>
        <input type="email" name="email" value="{{ old('email', isset($employee) ? $employee->email : '') }}" class="input">
        @error('email')
            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
        @enderror
    </div>

    {{-- Blood Group --}}
    <div>
        <label class="label"> Blood Group </label>
        <select name="blood" class="input">
            <option value="">Select Blood Group</option>
            <option value="A+" {{ old('blood', isset($employee) ? $employee->blood : '') == 'A+' ? 'selected' : '' }}>A+</option>
            <option value="A-" {{ old('blood', isset($employee) ? $employee->blood : '') == 'A-' ? 'selected' : '' }}>A-</option>
            <option value="B+" {{ old('blood', isset($employee) ? $employee->blood : '') == 'B+' ? 'selected' : '' }}>B+</option>
            <option value="B-" {{ old('blood', isset($employee) ? $employee->blood : '') == 'B-' ? 'selected' : '' }}>B-</option>
            <option value="AB+" {{ old('blood', isset($employee) ? $employee->blood : '') == 'AB+' ? 'selected' : '' }}>AB+</option>
            <option value="AB-" {{ old('blood', isset($employee) ? $employee->blood : '') == 'AB-' ? 'selected' : '' }}>AB-</option>
            <option value="O+" {{ old('blood', isset($employee) ? $employee->blood : '') == 'O+' ? 'selected' : '' }}>O+</option>
            <option value="O-" {{ old('blood', isset($employee) ? $employee->blood : '') == 'O-' ? 'selected' : '' }}>O-</option>
        </select>
        @error('blood')
            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
        @enderror
    </div>

    {{-- Marital Status --}}
    <div>
        <label class="label"> Marital Status </label>
        <select name="marital" class="input">
            <option value="">Select Status</option>
            <option value="Single" {{ old('marital', isset($employee) ? $employee->marital : '') == 'Single' ? 'selected' : '' }}>Single</option>
            <option value="Married" {{ old('marital', isset($employee) ? $employee->marital : '') == 'Married' ? 'selected' : '' }}>Married</option>
            <option value="Divorced" {{ old('marital', isset($employee) ? $employee->marital : '') == 'Divorced' ? 'selected' : '' }}>Divorced</option>
            <option value="Widowed" {{ old('marital', isset($employee) ? $employee->marital : '') == 'Widowed' ? 'selected' : '' }}>Widowed</option>
        </select>
        @error('marital')
            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
        @enderror
    </div>

    {{-- Profile Picture --}}
    <div class="col-span-2 md:col-span-1">
        <label class="label"> Profile Picture </label>
        <div class="mb-3">
            @if(isset($employee) && $employee->profile_picture)
                <img src="{{ asset('storage/' . $employee->profile_picture) }}" alt="Profile Picture" class="w-24 h-24 object-cover rounded-full shadow border">
            @elseif(isset($employee) && $employee->emp_name)
                <div class="w-24 h-24 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center font-bold text-2xl shadow border">
                    {{ substr($employee->emp_name, 0, 1) }}
                </div>
            @endif
        </div>
        <input type="file" name="profile_picture" class="input p-1" accept=".jpg,.jpeg,.png">
        <p class="text-xs text-gray-500 mt-1">Accepted formats: JPG, JPEG, PNG. Max size: 2MB.</p>
        @error('profile_picture')
            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
        @enderror
    </div>
</div>
