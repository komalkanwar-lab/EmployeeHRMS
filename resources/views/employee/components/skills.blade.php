<h2 class="section-title"> Skills </h2>
<div class="grid grid-cols-2 md:grid-cols-5 gap-4">
    @php
        $skills = old('skills');
        if (isset($readonly) && $readonly) {
            $skills = isset($employee) && $employee->skills ? (is_array($employee->skills) ? $employee->skills : explode(',', $employee->skills)) : [];
        } elseif (is_null($skills)) {
            if (session()->hasOldInput()) {
                $skills = [];
            } else {
                $skills = isset($employee) && $employee->skills ? (is_array($employee->skills) ? $employee->skills : explode(',', $employee->skills)) : [];
            }
        }
    @endphp
    <label class="flex items-center gap-2">
        <input type="checkbox" name="skills[]" value="PHP" {{ in_array('PHP', $skills) ? 'checked' : '' }} {{ (isset($readonly) && $readonly) ? 'disabled' : '' }}> PHP
    </label>
    <label class="flex items-center gap-2">
        <input type="checkbox" name="skills[]" value="SQL" {{ in_array('SQL', $skills) ? 'checked' : '' }} {{ (isset($readonly) && $readonly) ? 'disabled' : '' }}> SQL
    </label>
    <label class="flex items-center gap-2">
        <input type="checkbox" name="skills[]" value="JavaScript" {{ in_array('JavaScript', $skills) ? 'checked' : '' }} {{ (isset($readonly) && $readonly) ? 'disabled' : '' }}> JavaScript
    </label>
    <label class="flex items-center gap-2">
        <input type="checkbox" name="skills[]" value="Laravel" {{ in_array('Laravel', $skills) ? 'checked' : '' }} {{ (isset($readonly) && $readonly) ? 'disabled' : '' }}> Laravel
    </label>
    <label class="flex items-center gap-2">
        <input type="checkbox" name="skills[]" value="Java" {{ in_array('Java', $skills) ? 'checked' : '' }} {{ (isset($readonly) && $readonly) ? 'disabled' : '' }}> Java
    </label>
</div>
@error('skills')
    <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
@enderror
