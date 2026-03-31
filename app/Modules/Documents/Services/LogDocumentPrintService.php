<?php

namespace App\Modules\Documents\Services;

use App\Modules\Documents\Models\DocumentPrintLog;
use App\Modules\Documents\Models\DocumentRequest;

class LogDocumentPrintService
{
    public function handle(DocumentRequest $documentRequest, int $copies = 1): DocumentPrintLog
    {
        return $documentRequest->printLogs()->create([
            'printed_by' => auth()->id(),
            'copies' => $copies,
            'printed_at' => now(),
        ]);
    }
}
