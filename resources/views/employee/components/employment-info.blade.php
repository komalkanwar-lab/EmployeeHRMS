<h2 class="section-title">Employment Information</h2>
<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    {{-- Department --}}
    <div>
        <label class="label"> Department <span class="text-red-500">*</span> </label>
        <select name="department" class="input" {{ (isset($readonly) && $readonly) ? 'disabled' : '' }}>
            <option value="">Select</option>
            <option value="HR" {{ old('department', isset($employee) ? $employee->department : '') == 'HR' ? 'selected' : '' }}>HR</option>
            <option value="IT" {{ old('department', isset($employee) ? $employee->department : '') == 'IT' ? 'selected' : '' }}>IT</option>
            <option value="Finance" {{ old('department', isset($employee) ? $employee->department : '') == 'Finance' ? 'selected' : '' }}>Finance</option>
            <option value="Marketing" {{ old('department', isset($employee) ? $employee->department : '') == 'Marketing' ? 'selected' : '' }}>Marketing</option>
            <option value="Import/Export" {{ old('department', isset($employee) ? $employee->department : '') == 'Import/Export' ? 'selected' : '' }}>Import/Export</option>
            <option value="Africa Department" {{ old('department', isset($employee) ? $employee->department : '') == 'Africa Department' ? 'selected' : '' }}>Africa Department</option>
            <option value="Others" {{ old('department', isset($employee) ? $employee->department : '') == 'Others' ? 'selected' : '' }}>Others</option>
        </select>
        @error('department')
            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
        @enderror
    </div>

    {{-- Designation --}}
    <div>
        <label class="label"> Designation <span class="text-red-500">*</span> </label>
        @php
            $predefinedDesignations = ['Developer', 'Manager', 'Analyst', 'HR Executive', 'Sales Executive'];
            $storedDesignation = isset($employee) ? $employee->designation : '';
            $isCustomDesignation = !empty($storedDesignation) && !in_array($storedDesignation, $predefinedDesignations);
            $selectedDesignation = old('designation', $isCustomDesignation ? 'Others' : $storedDesignation);
        @endphp
        <select name="designation" id="designation" class="input" onchange="showOtherDesignation()" {{ (isset($readonly) && $readonly) ? 'disabled' : '' }}>
            <option value="">Select</option>
            <option value="Developer" {{ $selectedDesignation == 'Developer' ? 'selected' : '' }}>Developer</option>
            <option value="Manager" {{ $selectedDesignation == 'Manager' ? 'selected' : '' }}>Manager</option>
            <option value="Analyst" {{ $selectedDesignation == 'Analyst' ? 'selected' : '' }}>Analyst</option>
            <option value="HR Executive" {{ $selectedDesignation == 'HR Executive' ? 'selected' : '' }}>HR Executive</option>
            <option value="Sales Executive" {{ $selectedDesignation == 'Sales Executive' ? 'selected' : '' }}>Sales Executive</option>
            <option value="Others" {{ $selectedDesignation == 'Others' ? 'selected' : '' }}>Others</option>
        </select>
        @error('designation')
            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
        @enderror
    </div>

    {{-- Other Designation --}}
    <div id="otherDesignationDiv" class="{{ $selectedDesignation == 'Others' ? '' : 'hidden' }}">
        <label class="label"> Enter Designation </label>
        <input type="text" name="other_designation" class="input" value="{{ old('other_designation', $isCustomDesignation ? $storedDesignation : '') }}" placeholder="Enter designation" {{ (isset($readonly) && $readonly) ? 'disabled' : '' }}>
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

<script>
function showOtherDesignation() {
    let designation = document.getElementById("designation").value;
    let div = document.getElementById("otherDesignationDiv");
    if (designation === "Others") {
        div.classList.remove("hidden");
    } else {
        div.classList.add("hidden");
    }
}
</script>
