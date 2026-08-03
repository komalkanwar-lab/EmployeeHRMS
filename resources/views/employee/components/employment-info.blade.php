<h2 class="section-title">Employment Information</h2>
<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    {{-- Department --}}
    <div>
        <label class="label"> Department <span class="text-red-500">*</span> </label>
        <select name="department_id" class="input" {{ (isset($readonly) && $readonly) ? 'disabled' : '' }}>
            <option value="">Select</option>
            @foreach($departments as $dept)
                <option value="{{ $dept->id }}" {{ old('department_id', isset($employee) ? $employee->department_id : '') == $dept->id ? 'selected' : '' }}>{{ $dept->name }}</option>
            @endforeach
        </select>
        @error('department_id')
            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
        @enderror
    </div>

    {{-- Designation --}}
    <div>
        <label class="label"> Designation <span class="text-red-500">*</span> </label>
        <select name="designation_id" class="input" {{ (isset($readonly) && $readonly) ? 'disabled' : '' }}>
            <option value="">Select</option>
            @foreach($designations as $desg)
                <option value="{{ $desg->id }}" {{ old('designation_id', isset($employee) ? $employee->designation_id : '') == $desg->id ? 'selected' : '' }}>{{ $desg->title }}</option>
            @endforeach
        </select>
        @error('designation_id')
            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
        @enderror
    </div>

    {{-- Employment Type --}}
    <div>
        <label class="label"> Employment Type </label>
        <select name="emp_type" class="input" {{ (isset($readonly) && $readonly) ? 'disabled' : '' }}>
            <option value="Permanent" {{ old('emp_type', isset($employee) ? $employee->employment_type : '') == 'Permanent' ? 'selected' : '' }}>Permanent</option>
            <option value="Contract" {{ old('emp_type', isset($employee) ? $employee->employment_type : '') == 'Contract' ? 'selected' : '' }}>Contract</option>
            <option value="Intern" {{ old('emp_type', isset($employee) ? $employee->employment_type : '') == 'Intern' ? 'selected' : '' }}>Intern</option>
        </select>
    </div>

    {{-- Date of Joining --}}
    <div>
        <label class="label"> Date of Joining <span class="text-red-500">*</span> </label>
        <input type="date" name="joining_date" value="{{ old('joining_date', isset($employee) && $employee->joining_date ? \Carbon\Carbon::parse($employee->joining_date)->format('Y-m-d') : '') }}" class="input" {{ (isset($readonly) && $readonly) ? 'disabled' : '' }}>
        @error('joining_date')
            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
        @enderror
    </div>

    {{-- Reporting Manager --}}
    <div>
        <label class="label"> Reporting Manager </label>
        <input type="text" name="manager" value="{{ old('manager', isset($employee) ? $employee->manager : '') }}" class="input" {{ (isset($readonly) && $readonly) ? 'disabled' : '' }}>
    </div>

    {{-- Work Location --}}
    <div>
        <label class="label"> Work Location </label>
        <input type="text" name="location" value="{{ old('location', isset($employee) ? $employee->location : '') }}" class="input" {{ (isset($readonly) && $readonly) ? 'disabled' : '' }}>
    </div>

    {{-- Shift --}}
    <div>
        <label class="label"> Shift </label>
        <select name="shift" class="input" {{ (isset($readonly) && $readonly) ? 'disabled' : '' }}>
            <option value="Morning" {{ old('shift', isset($employee) ? $employee->shift : '') == 'Morning' ? 'selected' : '' }}>Morning</option>
            <option value="Evening" {{ old('shift', isset($employee) ? $employee->shift : '') == 'Evening' ? 'selected' : '' }}>Evening</option>
            <option value="Night" {{ old('shift', isset($employee) ? $employee->shift : '') == 'Night' ? 'selected' : '' }}>Night</option>
        </select>
    </div>
</div>
