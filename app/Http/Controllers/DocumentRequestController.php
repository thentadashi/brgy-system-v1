<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreDocumentRequestRequest;
use App\Http\Requests\UpdateDocumentRequestRequest;
use App\Models\DocumentRequest;
use App\Models\Resident;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class DocumentRequestController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->string('search'));
        $status = trim((string) $request->string('status'));

        $documentRequests = DocumentRequest::query()
            ->with('resident')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($documentQuery) use ($search) {
                    $documentQuery
                        ->where('document_type', 'like', "%{$search}%")
                        ->orWhere('reference_no', 'like', "%{$search}%")
                        ->orWhere('purpose', 'like', "%{$search}%")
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

        return view('document-requests.index', [
            'documentRequests' => $documentRequests,
            'search' => $search,
            'status' => $status,
            'statuses' => DocumentRequest::statuses(),
        ]);
    }

    public function create(Request $request): View
    {
        return view('document-requests.create', [
            'residents' => $this->residentOptions(),
            'selectedResidentId' => $request->integer('resident_id') ?: null,
            'statuses' => DocumentRequest::statuses(),
        ]);
    }

    public function store(StoreDocumentRequestRequest $request): RedirectResponse
    {
        $documentRequest = DocumentRequest::create($this->validatedData($request));

        return redirect()
            ->route('document-requests.show', $documentRequest)
            ->with('success', 'Document request created successfully.');
    }

    public function show(DocumentRequest $documentRequest): View
    {
        $documentRequest->load('resident');

        return view('document-requests.show', [
            'documentRequest' => $documentRequest,
            'statuses' => DocumentRequest::statuses(),
        ]);
    }

    public function edit(DocumentRequest $documentRequest): View
    {
        $documentRequest->load('resident');

        return view('document-requests.edit', [
            'documentRequest' => $documentRequest,
            'residents' => $this->residentOptions(),
            'statuses' => DocumentRequest::statuses(),
        ]);
    }

    public function update(UpdateDocumentRequestRequest $request, DocumentRequest $documentRequest): RedirectResponse
    {
        $documentRequest->update($this->validatedData($request));

        return redirect()
            ->route('document-requests.show', $documentRequest)
            ->with('success', 'Document request updated successfully.');
    }

    public function destroy(DocumentRequest $documentRequest): RedirectResponse
    {
        $documentRequest->delete();

        return redirect()
            ->route('document-requests.index')
            ->with('success', 'Document request deleted successfully.');
    }

    public function approve(DocumentRequest $documentRequest): RedirectResponse
    {
        if ($documentRequest->status === DocumentRequest::STATUS_PENDING) {
            $documentRequest->update([
                'status' => DocumentRequest::STATUS_APPROVED,
                'approved_at' => now(),
            ]);
        }

        return redirect()
            ->route('document-requests.show', $documentRequest)
            ->with('success', 'Document request approved successfully.');
    }

    public function release(DocumentRequest $documentRequest): RedirectResponse
    {
        if (in_array($documentRequest->status, [DocumentRequest::STATUS_PENDING, DocumentRequest::STATUS_APPROVED], true)) {
            $documentRequest->update([
                'status' => DocumentRequest::STATUS_RELEASED,
                'approved_at' => $documentRequest->approved_at ?? now(),
                'released_at' => now(),
            ]);
        }

        return redirect()
            ->route('document-requests.show', $documentRequest)
            ->with('success', 'Document request released successfully.');
    }

    private function residentOptions()
    {
        return Resident::query()
            ->orderBy('last_name')
            ->orderBy('first_name')
            ->get(['id', 'first_name', 'middle_name', 'last_name', 'suffix']);
    }

    private function validatedData(StoreDocumentRequestRequest|UpdateDocumentRequestRequest $request): array
    {
        $data = $request->validated();

        if ($data['status'] === DocumentRequest::STATUS_PENDING) {
            $data['approved_at'] = null;
            $data['released_at'] = null;
        }

        if ($data['status'] === DocumentRequest::STATUS_APPROVED) {
            $data['approved_at'] = $data['approved_at'] ?? now();
            $data['released_at'] = null;
        }

        if ($data['status'] === DocumentRequest::STATUS_RELEASED) {
            $data['approved_at'] = $data['approved_at'] ?? now();
            $data['released_at'] = $data['released_at'] ?? now();
        }

        return $data;
    }
}
