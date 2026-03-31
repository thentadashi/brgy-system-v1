@php
    $resident = $resident ?? null;
@endphp

@if ($errors->any())
    <div class="form-errors">
        <strong>Please fix the following errors:</strong>
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="form-grid">
    <div class="form-field">
        <label for="household_id">Household</label>
        <select id="household_id" name="household_id">
            <option value="">Select household</option>
            @foreach ($households as $household)
                <option value="{{ $household->id }}" @selected((string) old('household_id', $resident?->household_id) === (string) $household->id)>
                    {{ $household->household_no }}{{ $household->purok ? ' / '.$household->purok : '' }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="form-field">
        <label for="barangay">Barangay</label>
        <input id="barangay" name="barangay" type="text" value="{{ old('barangay', $resident?->barangay) }}" required>
    </div>

    <div class="form-field">
        <label for="first_name">First Name</label>
        <input id="first_name" name="first_name" type="text" value="{{ old('first_name', $resident?->first_name) }}" required>
    </div>

    <div class="form-field">
        <label for="middle_name">Middle Name</label>
        <input id="middle_name" name="middle_name" type="text" value="{{ old('middle_name', $resident?->middle_name) }}">
    </div>

    <div class="form-field">
        <label for="last_name">Last Name</label>
        <input id="last_name" name="last_name" type="text" value="{{ old('last_name', $resident?->last_name) }}" required>
    </div>

    <div class="form-field">
        <label for="suffix">Suffix</label>
        <input id="suffix" name="suffix" type="text" value="{{ old('suffix', $resident?->suffix) }}">
    </div>

    <div class="form-field">
        <label for="sex">Sex</label>
        <select id="sex" name="sex" required>
            <option value="">Select sex</option>
            @foreach (['male' => 'Male', 'female' => 'Female'] as $value => $label)
                <option value="{{ $value }}" @selected(old('sex', $resident?->sex) === $value)>{{ $label }}</option>
            @endforeach
        </select>
    </div>

    <div class="form-field">
        <label for="birth_date">Birth Date</label>
        <input id="birth_date" name="birth_date" type="date" value="{{ old('birth_date', optional($resident?->birth_date)->format('Y-m-d')) }}" required>
    </div>

    <div class="form-field">
        <label for="civil_status">Civil Status</label>
        <select id="civil_status" name="civil_status" required>
            <option value="">Select civil status</option>
            @foreach (['single' => 'Single', 'married' => 'Married', 'widowed' => 'Widowed', 'separated' => 'Separated'] as $value => $label)
                <option value="{{ $value }}" @selected(old('civil_status', $resident?->civil_status) === $value)>{{ $label }}</option>
            @endforeach
        </select>
    </div>

    <div class="form-field">
        <label for="contact_number">Contact Number</label>
        <input id="contact_number" name="contact_number" type="text" value="{{ old('contact_number', $resident?->contact_number) }}">
    </div>

    <div class="form-field">
        <label for="email">Email</label>
        <input id="email" name="email" type="email" value="{{ old('email', $resident?->email) }}">
    </div>

    <div class="form-field">
        <label for="occupation">Occupation</label>
        <input id="occupation" name="occupation" type="text" value="{{ old('occupation', $resident?->occupation) }}">
    </div>

    <div class="form-field">
        <label for="purok">Purok</label>
        <input id="purok" name="purok" type="text" value="{{ old('purok', $resident?->purok) }}">
    </div>

    <div class="form-field">
        <label for="house_no">House No.</label>
        <input id="house_no" name="house_no" type="text" value="{{ old('house_no', $resident?->house_no) }}">
    </div>

    <div class="form-field">
        <label for="street">Street</label>
        <input id="street" name="street" type="text" value="{{ old('street', $resident?->street) }}">
    </div>

    <div class="form-field">
        <label for="city_municipality">City / Municipality</label>
        <input id="city_municipality" name="city_municipality" type="text" value="{{ old('city_municipality', $resident?->city_municipality) }}" required>
    </div>

    <div class="form-field">
        <label for="province">Province</label>
        <input id="province" name="province" type="text" value="{{ old('province', $resident?->province) }}" required>
    </div>

    <div class="form-field">
        <label for="region">Region</label>
        <input id="region" name="region" type="text" value="{{ old('region', $resident?->region) }}" required>
    </div>

    <div class="form-field">
        <label for="resident_status">Resident Status</label>
        <select id="resident_status" name="resident_status" required>
            @foreach (['active' => 'Active', 'inactive' => 'Inactive', 'transferred' => 'Transferred'] as $value => $label)
                <option value="{{ $value }}" @selected(old('resident_status', $resident?->resident_status ?? 'active') === $value)>{{ $label }}</option>
            @endforeach
        </select>
    </div>

    <div class="form-field">
        <label for="emergency_contact_name">Emergency Contact Name</label>
        <input id="emergency_contact_name" name="emergency_contact_name" type="text" value="{{ old('emergency_contact_name', $resident?->emergency_contact_name) }}">
    </div>

    <div class="form-field">
        <label for="emergency_contact_number">Emergency Contact Number</label>
        <input id="emergency_contact_number" name="emergency_contact_number" type="text" value="{{ old('emergency_contact_number', $resident?->emergency_contact_number) }}">
    </div>

    <div class="form-field form-field-full">
        <label for="remarks">Remarks</label>
        <textarea id="remarks" name="remarks" rows="4">{{ old('remarks', $resident?->remarks) }}</textarea>
    </div>

    <div class="form-checks form-field-full">
        <label class="checkbox-field">
            <input name="voter_status" type="hidden" value="0">
            <input name="voter_status" type="checkbox" value="1" @checked(old('voter_status', $resident?->voter_status))>
            <span>Registered voter</span>
        </label>

        <label class="checkbox-field">
            <input name="is_head_of_family" type="hidden" value="0">
            <input name="is_head_of_family" type="checkbox" value="1" @checked(old('is_head_of_family', $resident?->is_head_of_family))>
            <span>Head of family</span>
        </label>
    </div>
</div>

<div class="form-actions">
    <a href="{{ route('admin.residents.index') }}" class="btn btn-secondary">Cancel</a>
    <button type="submit" class="btn btn-primary">{{ $submitLabel }}</button>
</div>
