@php
    $household = $household ?? null;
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
        <label for="household_no">Household No.</label>
        <input id="household_no" name="household_no" type="text" value="{{ old('household_no', $household?->household_no) }}" required>
    </div>

    <div class="form-field">
        <label for="purok">Purok</label>
        <input id="purok" name="purok" type="text" value="{{ old('purok', $household?->purok) }}" required>
    </div>

    <div class="form-field">
        <label for="head_resident_id">Head Resident</label>
        <select id="head_resident_id" name="head_resident_id">
            <option value="">Select resident</option>
            @foreach ($residentOptions as $residentOption)
                <option value="{{ $residentOption->id }}" @selected((string) old('head_resident_id', $household?->head_resident_id) === (string) $residentOption->id)>
                    {{ trim($residentOption->last_name.', '.$residentOption->first_name.' '.$residentOption->middle_name.' '.$residentOption->suffix) }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="form-field">
        <label for="address_line">Address Line</label>
        <input id="address_line" name="address_line" type="text" value="{{ old('address_line', $household?->address_line) }}">
    </div>

    <div class="form-field form-field-full">
        <label for="remarks">Remarks</label>
        <textarea id="remarks" name="remarks" rows="4">{{ old('remarks', $household?->remarks) }}</textarea>
    </div>
</div>

<div class="form-actions">
    <a href="{{ route('admin.households.index') }}" class="btn btn-secondary">Cancel</a>
    <button type="submit" class="btn btn-primary">{{ $submitLabel }}</button>
</div>
