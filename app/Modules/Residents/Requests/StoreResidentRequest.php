<?php

namespace App\Modules\Residents\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreResidentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'household_id' => ['nullable', 'exists:households,id'],
            'first_name' => ['required', 'string', 'max:100'],
            'middle_name' => ['nullable', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:100'],
            'suffix' => ['nullable', 'string', 'max:20'],
            'sex' => ['required', Rule::in(['male', 'female'])],
            'birth_date' => ['required', 'date', 'before_or_equal:today'],
            'civil_status' => ['required', Rule::in(['single', 'married', 'widowed', 'separated'])],
            'contact_number' => ['nullable', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:150'],
            'occupation' => ['nullable', 'string', 'max:150'],
            'barangay' => ['required', 'string', 'max:150'],
            'purok' => ['nullable', 'string', 'max:150'],
            'house_no' => ['nullable', 'string', 'max:50'],
            'street' => ['nullable', 'string', 'max:150'],
            'city_municipality' => ['required', 'string', 'max:150'],
            'province' => ['required', 'string', 'max:150'],
            'region' => ['required', 'string', 'max:150'],
            'resident_status' => ['required', Rule::in(['active', 'inactive', 'transferred'])],
            'voter_status' => ['nullable', 'boolean'],
            'is_head_of_family' => ['nullable', 'boolean'],
            'emergency_contact_name' => ['nullable', 'string', 'max:150'],
            'emergency_contact_number' => ['nullable', 'string', 'max:30'],
            'remarks' => ['nullable', 'string', 'max:1000'],
        ];
    }
}
