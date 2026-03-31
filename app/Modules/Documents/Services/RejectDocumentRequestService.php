<?php

namespace App\Modules\Documents\Services;

use App\Modules\Documents\Models\DocumentRequest;

class RejectDocumentRequestService
{
    public function handle(DocumentRequest $documentRequest): DocumentRequest
    {
        if ($documentRequest->status !== DocumentRequest::STATUS_RELEASED) {
            $documentRequest->update([
                'status' => DocumentRequest::STATUS_REJECTED,
                'approved_at' => null,
                'released_at' => null,
                'approved_by' => null,
                'released_by' => null,
            ]);
        }

        return $documentRequest->refresh();
    }
}
