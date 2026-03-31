<?php

namespace App\Modules\Documents\Services;

use App\Modules\Documents\Models\DocumentRequest;

class VerifyDocumentRequestService
{
    public function handle(DocumentRequest $documentRequest): DocumentRequest
    {
        if ($documentRequest->status === DocumentRequest::STATUS_PENDING) {
            $documentRequest->update([
                'status' => DocumentRequest::STATUS_VERIFIED,
            ]);
        }

        return $documentRequest->refresh();
    }
}
