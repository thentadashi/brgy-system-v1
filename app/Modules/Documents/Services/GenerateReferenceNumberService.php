<?php

namespace App\Modules\Documents\Services;

use App\Modules\Documents\Models\DocumentRequest;

class GenerateReferenceNumberService
{
    public function handle(): string
    {
        $latestId = (DocumentRequest::max('id') ?? 0) + 1;

        return 'DOC-' . now()->format('Ymd') . '-' . str_pad((string) $latestId, 5, '0', STR_PAD_LEFT);
    }
}
