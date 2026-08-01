<h2 class="section-title"> Address Information </h2>
<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    <div>
        <label class="label"> Address Line 1 </label>
        <input type="text" name="address1" value="{{ old('address1', isset($employee) ? $employee->address1 : '') }}" class="input">
        @error('address1')
            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
        @enderror
    </div>
    <div>
        <label class="label"> Address Line 2 </label>
        <input type="text" name="address2" value="{{ old('address2', isset($employee) ? $employee->address2 : '') }}" class="input">
        @error('address2')
            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
        @enderror
    </div>
    <div>
        <label class="label"> City </label>
        <input type="text" name="city" value="{{ old('city', isset($employee) ? $employee->city : '') }}" class="input">
        @error('city')
            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
        @enderror
    </div>
    <div>
        <label class="label"> State </label>
        <input type="text" name="state" value="{{ old('state', isset($employee) ? $employee->state : '') }}" class="input">
        @error('state')
            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
        @enderror
    </div>
    <div>
        <label class="label"> Country </label>
        <input type="text" name="country" value="{{ old('country', isset($employee) ? $employee->country : '') }}" class="input">
        @error('country')
            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
        @enderror
    </div>
    <div>
        <label class="label"> PIN Code </label>
        <input type="text" name="pin" value="{{ old('pin', isset($employee) ? $employee->pin : '') }}" class="input">
        @error('pin')
            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
        @enderror
    </div>
</div>
