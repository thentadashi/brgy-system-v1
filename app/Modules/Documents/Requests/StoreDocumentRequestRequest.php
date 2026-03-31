<?php

namespace App\Modules\Documents\Requests;

use App\Modules\Documents\Models\DocumentRequest;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreDocumentRequestRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'resident_id' => ['required', 'exists:residents,id'],
            'document_type_id' => ['required', 'exists:document_types,id'],
            'reference_no' => ['nullable', 'string', 'max:100'],
            'purpose' => ['required', 'string', 'max:1000'],
            'status' => ['required', Rule::in(DocumentRequest::statuses())],
            'request_date' => ['required', 'date'],
            'approved_at' => ['nullable', 'date'],
            'released_at' => ['nullable', 'date'],
            'amount' => ['nullable', 'numeric', 'min:0'],
            'notes' => ['nullable', 'string', 'max:1000'],
            'remarks' => ['nullable', 'string', 'max:1000'],
        ];
    }
}
