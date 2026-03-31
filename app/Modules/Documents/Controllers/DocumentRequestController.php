<?php

namespace App\Modules\Documents\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Documents\Models\DocumentRequest;
use App\Modules\Documents\Models\DocumentType;
use App\Modules\Documents\Requests\StoreDocumentRequestRequest;
use App\Modules\Documents\Requests\UpdateDocumentRequestRequest;
use App\Modules\Documents\Services\ApproveDocumentRequestService;
use App\Modules\Documents\Services\CreateDocumentRequestService;
use App\Modules\Documents\Services\LogDocumentPrintService;
use App\Modules\Documents\Services\RejectDocumentRequestService;
use App\Modules\Documents\Services\ReleaseDocumentRequestService;
use App\Modules\Documents\Services\VerifyDocumentRequestService;
use App\Modules\Residents\Models\Resident;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class DocumentRequestController extends Controller
{
    public function __construct(
        private readonly CreateDocumentRequestService $createDocumentRequestService,
        private readonly VerifyDocumentRequestService $verifyDocumentRequestService,
        private readonly ApproveDocumentRequestService $approveDocumentRequestService,
        private readonly RejectDocumentRequestService $rejectDocumentRequestService,
        private readonly ReleaseDocumentRequestService $releaseDocumentRequestService,
        private readonly LogDocumentPrintService $logDocumentPrintService
    ) {
    }

    public function index(Request $request): View
    {
        $search = trim((string) $request->string('search'));
        $status = trim((string) $request->string('status'));

        $documentRequests = DocumentRequest::query()
            ->with(['resident', 'documentType'])
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($documentQuery) use ($search) {
                    $documentQuery
                        ->where('document_type', 'like', "%{$search}%")
                        ->orWhere('reference_no', 'like', "%{$search}%")
                        ->orWhere('purpose', 'like', "%{$search}%")
                        ->orWhereHas('documentType', function ($documentTypeQuery) use ($search) {
                            $documentTypeQuery
                                ->where('name', 'like', "%{$search}%")
                                ->orWhere('code', 'like', "%{$search}%");
                        })
                        ->orWhereHas('resident', function ($residentQuery) use ($search) {
                            $residentQuery
                                ->where('first_name', 'like', "%{$search}%")
                                ->orWhere('middle_name', 'like', "%{$search}%")
                                ->orWhere('last_name', 'like', "%{$search}%");
                        });
                });
            })
            ->when($status !== '', fn ($query) => $query->where('status', $status))
            ->latest('request_date')
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        return view('modules.documents.index', [
            'documentRequests' => $documentRequests,
            'search' => $search,
            'status' => $status,
            'statuses' => DocumentRequest::statuses(),
        ]);
    }

    public function create(Request $request): View
    {
        return view('modules.documents.create', [
            'residents' => $this->residentOptions(),
            'documentTypes' => $this->documentTypes(),
            'selectedResidentId' => $request->integer('resident_id') ?: null,
            'statuses' => DocumentRequest::statuses(),
        ]);
    }

    public function store(StoreDocumentRequestRequest $request): RedirectResponse
    {
        $documentRequest = $this->createDocumentRequestService->handle($this->validatedData($request));

        return redirect()
            ->route('admin.documents.show', $documentRequest)
            ->with('success', 'Document request created successfully.');
    }

    public function show(DocumentRequest $document): View
    {
        $document->load(['resident', 'documentType', 'requestedBy', 'approvedBy', 'releasedBy', 'printLogs.printedBy']);

        return view('modules.documents.show', [
            'documentRequest' => $document,
            'statuses' => DocumentRequest::statuses(),
        ]);
    }

    public function edit(DocumentRequest $document): View
    {
        $document->load(['resident', 'documentType']);

        return view('modules.documents.edit', [
            'documentRequest' => $document,
            'residents' => $this->residentOptions(),
            'documentTypes' => $this->documentTypes(),
            'statuses' => DocumentRequest::statuses(),
        ]);
    }

    public function update(UpdateDocumentRequestRequest $request, DocumentRequest $document): RedirectResponse
    {
        $document->update($this->validatedData($request));

        return redirect()
            ->route('admin.documents.show', $document)
            ->with('success', 'Document request updated successfully.');
    }

    public function destroy(DocumentRequest $document): RedirectResponse
    {
        $document->delete();

        return redirect()
            ->route('admin.documents.index')
            ->with('success', 'Document request deleted successfully.');
    }

    public function approve(DocumentRequest $document): RedirectResponse
    {
        $this->approveDocumentRequestService->handle($document);

        return redirect()
            ->route('admin.documents.show', $document)
            ->with('success', 'Document request approved successfully.');
    }

    public function verify(DocumentRequest $document): RedirectResponse
    {
        $this->verifyDocumentRequestService->handle($document);

        return redirect()
            ->route('admin.documents.show', $document)
            ->with('success', 'Document request verified successfully.');
    }

    public function reject(DocumentRequest $document): RedirectResponse
    {
        $this->rejectDocumentRequestService->handle($document);

        return redirect()
            ->route('admin.documents.show', $document)
            ->with('success', 'Document request rejected successfully.');
    }

    public function release(DocumentRequest $document): RedirectResponse
    {
        $this->releaseDocumentRequestService->handle($document);

        return redirect()
            ->route('admin.documents.show', $document)
            ->with('success', 'Document request released successfully.');
    }

    public function print(DocumentRequest $document): RedirectResponse
    {
        $this->logDocumentPrintService->handle($document);

        return redirect()
            ->route('admin.documents.show', $document)
            ->with('success', 'Document print log recorded successfully.');
    }

    private function residentOptions()
    {
        return Resident::query()
            ->orderBy('last_name')
            ->orderBy('first_name')
            ->get(['id', 'first_name', 'middle_name', 'last_name', 'suffix']);
    }

    private function documentTypes()
    {
        return DocumentType::query()
            ->where('is_active', true)
            ->orderBy('name')
            ->get(['id', 'name', 'code', 'fee']);
    }

    private function validatedData(StoreDocumentRequestRequest|UpdateDocumentRequestRequest $request): array
    {
        $data = $request->validated();

        if ($data['status'] === DocumentRequest::STATUS_PENDING) {
            $data['requested_at'] = $data['requested_at'] ?? now();
            $data['approved_at'] = null;
            $data['released_at'] = null;
            $data['approved_by'] = null;
            $data['released_by'] = null;
        }

        if ($data['status'] === DocumentRequest::STATUS_VERIFIED) {
            $data['requested_at'] = $data['requested_at'] ?? now();
            $data['approved_at'] = null;
            $data['released_at'] = null;
        }

        if ($data['status'] === DocumentRequest::STATUS_APPROVED) {
            $data['requested_at'] = $data['requested_at'] ?? now();
            $data['approved_at'] = $data['approved_at'] ?? now();
            $data['approved_by'] = $data['approved_by'] ?? auth()->id();
            $data['released_at'] = null;
        }

        if ($data['status'] === DocumentRequest::STATUS_REJECTED) {
            $data['approved_at'] = null;
            $data['released_at'] = null;
            $data['approved_by'] = null;
            $data['released_by'] = null;
        }

        if ($data['status'] === DocumentRequest::STATUS_RELEASED) {
            $data['requested_at'] = $data['requested_at'] ?? now();
            $data['approved_at'] = $data['approved_at'] ?? now();
            $data['approved_by'] = $data['approved_by'] ?? auth()->id();
            $data['released_at'] = $data['released_at'] ?? now();
            $data['released_by'] = $data['released_by'] ?? auth()->id();
        }

        if (isset($data['document_type_id'])) {
            $documentType = DocumentType::find($data['document_type_id']);
            $data['document_type'] = $documentType?->name;
            $data['amount'] = $data['amount'] ?? $documentType?->fee;
        }

        return $data;
    }
}
