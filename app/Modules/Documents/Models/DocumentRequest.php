<?php

namespace App\Modules\Documents\Models;

use App\Models\User;
use App\Modules\Residents\Models\Resident;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DocumentRequest extends Model
{
    use HasFactory;

    public const STATUS_PENDING = 'pending';
    public const STATUS_VERIFIED = 'verified';
    public const STATUS_APPROVED = 'approved';
    public const STATUS_REJECTED = 'rejected';
    public const STATUS_RELEASED = 'released';

    protected $fillable = [
        'resident_id',
        'document_type_id',
        'document_type',
        'reference_no',
        'purpose',
        'status',
        'requested_by',
        'approved_by',
        'released_by',
        'requested_at',
        'request_date',
        'approved_at',
        'released_at',
        'amount',
        'notes',
        'remarks',
    ];

    protected $casts = [
        'requested_at' => 'datetime',
        'request_date' => 'date',
        'approved_at' => 'datetime',
        'released_at' => 'datetime',
        'amount' => 'decimal:2',
    ];

    public function resident(): BelongsTo
    {
        return $this->belongsTo(Resident::class);
    }

    public function documentType(): BelongsTo
    {
        return $this->belongsTo(DocumentType::class);
    }

    public function requestedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'requested_by');
    }

    public function approvedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function releasedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'released_by');
    }

    public function printLogs(): HasMany
    {
        return $this->hasMany(DocumentPrintLog::class);
    }

    public function getDisplayDocumentTypeAttribute(): string
    {
        return $this->documentType?->name ?? $this->document_type ?? 'Unassigned';
    }

    public static function statuses(): array
    {
        return [
            self::STATUS_PENDING,
            self::STATUS_VERIFIED,
            self::STATUS_APPROVED,
            self::STATUS_REJECTED,
            self::STATUS_RELEASED,
        ];
    }
}
