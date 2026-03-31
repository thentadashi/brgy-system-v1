<?php

namespace App\Modules\Documents\Services;

use App\Modules\Documents\Models\DocumentRequest;

class ApproveDocumentRequestService
{
    public function handle(DocumentRequest $documentRequest): DocumentRequest
    {
        if (in_array($documentRequest->status, [DocumentRequest::STATUS_PENDING, DocumentRequest::STATUS_VERIFIED], true)) {
            $documentRequest->update([
                'status' => DocumentRequest::STATUS_APPROVED,
                'approved_at' => now(),
                'approved_by' => auth()->id(),
            ]);
        }

        return $documentRequest->refresh();
    }
}
