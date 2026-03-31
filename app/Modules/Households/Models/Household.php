<?php

namespace App\Modules\Households\Models;

use App\Modules\Residents\Models\Resident;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Household extends Model
{
    use HasFactory;

    protected $fillable = [
        'household_no',
        'head_resident_id',
        'purok',
        'address_line',
        'remarks',
    ];

    public function residents(): HasMany
    {
        return $this->hasMany(Resident::class);
    }

    public function headResident(): BelongsTo
    {
        return $this->belongsTo(Resident::class, 'head_resident_id');
    }
}
