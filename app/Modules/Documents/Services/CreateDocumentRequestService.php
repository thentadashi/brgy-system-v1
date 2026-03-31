<?php

namespace App\Modules\Documents\Services;

use App\Modules\Documents\Models\DocumentType;
use App\Modules\Documents\Models\DocumentRequest;

class CreateDocumentRequestService
{
    public function __construct(
        private readonly GenerateReferenceNumberService $generateReferenceNumberService
    ) {
    }

    public function handle(array $data): DocumentRequest
    {
        if (empty($data['reference_no'])) {
            $data['reference_no'] = $this->generateReferenceNumberService->handle();
        }

        $data['requested_by'] = auth()->id();
        $data['requested_at'] = $data['requested_at'] ?? now();

        if (isset($data['document_type_id'])) {
            $documentType = DocumentType::find($data['document_type_id']);
            $data['document_type'] = $documentType?->name;
            $data['amount'] = $data['amount'] ?? $documentType?->fee;
        }

        return DocumentRequest::create($data);
    }
}
