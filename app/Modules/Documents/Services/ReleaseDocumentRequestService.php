<?php

namespace App\Modules\Documents\Services;

use App\Modules\Documents\Models\DocumentRequest;

class ReleaseDocumentRequestService
{
    public function handle(DocumentRequest $documentRequest): DocumentRequest
    {
        if (in_array($documentRequest->status, [DocumentRequest::STATUS_APPROVED, DocumentRequest::STATUS_VERIFIED], true)) {
            $documentRequest->update([
                'status' => DocumentRequest::STATUS_RELEASED,
                'approved_at' => $documentRequest->approved_at ?? now(),
                'released_at' => now(),
                'approved_by' => $documentRequest->approved_by ?? auth()->id(),
                'released_by' => auth()->id(),
            ]);
        }

        return $documentRequest->refresh();
    }
}
