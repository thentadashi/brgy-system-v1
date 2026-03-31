<?php

namespace App\Modules\Households\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreHouseholdRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'household_no' => ['required', 'string', 'max:50', Rule::unique('households', 'household_no')],
            'head_resident_id' => ['nullable', 'exists:residents,id'],
            'purok' => ['required', 'string', 'max:150'],
            'address_line' => ['nullable', 'string', 'max:255'],
            'remarks' => ['nullable', 'string', 'max:1000'],
        ];
    }
}
