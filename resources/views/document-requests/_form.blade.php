@php
    $documentRequest = $documentRequest ?? null;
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
        <label for="resident_id">Resident</label>
        <select id="resident_id" name="resident_id" required>
            <option value="">Select resident</option>
            @foreach ($residents as $resident)
                <option value="{{ $resident->id }}" @selected((string) old('resident_id', $documentRequest?->resident_id ?? $selectedResidentId ?? '') === (string) $resident->id)>
                    {{ trim($resident->last_name.', '.$resident->first_name.' '.$resident->middle_name.' '.$resident->suffix) }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="form-field">
        <label for="document_type_id">Document Type</label>
        <select id="document_type_id" name="document_type_id" required>
            <option value="">Select document type</option>
            @foreach ($documentTypes as $documentType)
                <option value="{{ $documentType->id }}" @selected((string) old('document_type_id', $documentRequest?->document_type_id) === (string) $documentType->id)>
                    {{ $documentType->name }} ({{ $documentType->code }})
                </option>
            @endforeach
        </select>
    </div>

    <div class="form-field">
        <label for="reference_no">Reference No.</label>
        <input id="reference_no" name="reference_no" type="text" value="{{ old('reference_no', $documentRequest?->reference_no) }}">
    </div>

    <div class="form-field">
        <label for="request_date">Request Date</label>
        <input id="request_date" name="request_date" type="date" value="{{ old('request_date', optional($documentRequest?->request_date)->format('Y-m-d') ?? now()->format('Y-m-d')) }}" required>
    </div>

    <div class="form-field">
        <label for="status">Status</label>
        <select id="status" name="status" required>
            @foreach ($statuses as $status)
                <option value="{{ $status }}" @selected(old('status', $documentRequest?->status ?? 'pending') === $status)>
                    {{ ucfirst($status) }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="form-field">
        <label for="amount">Amount</label>
        <input id="amount" name="amount" type="number" step="0.01" min="0" value="{{ old('amount', $documentRequest?->amount) }}">
    </div>

    <div class="form-field form-field-full">
        <label for="purpose">Purpose</label>
        <textarea id="purpose" name="purpose" rows="4" required>{{ old('purpose', $documentRequest?->purpose) }}</textarea>
    </div>

    <div class="form-field form-field-full">
        <label for="notes">Notes</label>
        <textarea id="notes" name="notes" rows="4">{{ old('notes', $documentRequest?->notes) }}</textarea>
    </div>

    <div class="form-field form-field-full">
        <label for="remarks">Remarks</label>
        <textarea id="remarks" name="remarks" rows="4">{{ old('remarks', $documentRequest?->remarks) }}</textarea>
    </div>
</div>

<div class="form-actions">
    <a href="{{ route('admin.documents.index') }}" class="btn btn-secondary">Cancel</a>
    <button type="submit" class="btn btn-primary">{{ $submitLabel }}</button>
</div>
