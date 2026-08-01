<h2 class="section-title"> Employment Status </h2>
<div>
    <label class="label"> Status </label>
    <select name="status" class="input" {{ (isset($readonly) && $readonly) ? 'disabled' : '' }}>
        <option value="Active" {{ old('status', isset($employee) ? $employee->status : '') == 'Active' ? 'selected' : '' }}> Active </option>
        <option value="Probation" {{ old('status', isset($employee) ? $employee->status : '') == 'Probation' ? 'selected' : '' }}> Probation </option>
        <option value="Notice Period" {{ old('status', isset($employee) ? $employee->status : '') == 'Notice Period' ? 'selected' : '' }}> Notice Period </option>
    </select>
    @error('status')
        <p class="text-red-500 text-sm mt-1">
            {{ $message }}
        </p>
    @enderror
</div>
