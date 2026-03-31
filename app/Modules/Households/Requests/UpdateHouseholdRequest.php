<?php

namespace App\Modules\Households\Requests;

use Illuminate\Validation\Rule;

class UpdateHouseholdRequest extends StoreHouseholdRequest
{
    public function rules(): array
    {
        $household = $this->route('household');

        return [
            'household_no' => ['required', 'string', 'max:50', Rule::unique('households', 'household_no')->ignore($household?->id)],
            'head_resident_id' => ['nullable', 'exists:residents,id'],
            'purok' => ['required', 'string', 'max:150'],
            'address_line' => ['nullable', 'string', 'max:255'],
            'remarks' => ['nullable', 'string', 'max:1000'],
        ];
    }
}
