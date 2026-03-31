<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Resident extends Model
{
    use HasFactory;

    protected $fillable = [
        'household_no',
        'first_name',
        'middle_name',
        'last_name',
        'suffix',
        'sex',
        'birth_date',
        'civil_status',
        'contact_number',
        'email',
        'occupation',
        'barangay',
        'purok',
        'house_no',
        'street',
        'city_municipality',
        'province',
        'region',
        'resident_status',
        'voter_status',
        'is_head_of_family',
        'emergency_contact_name',
        'emergency_contact_number',
        'remarks',
    ];

    protected $casts = [
        'birth_date' => 'date',
        'voter_status' => 'boolean',
        'is_head_of_family' => 'boolean',
    ];

    public function documentRequests(): HasMany
    {
        return $this->hasMany(DocumentRequest::class);
    }

    public function getFullNameAttribute(): string
    {
        return trim(implode(' ', array_filter([
            $this->first_name,
            $this->middle_name,
            $this->last_name,
            $this->suffix,
        ])));
    }
}
