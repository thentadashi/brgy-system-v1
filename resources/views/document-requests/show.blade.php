@extends('layouts.admin', ['title' => 'Document Request Details'])

@section('content')
    <section class="module-header">
        <div>
            <p class="eyebrow">Document requests</p>
            <h1 class="module-title">{{ $documentRequest->document_type }}</h1>
            <p class="module-copy">Resident-linked request details and workflow controls.</p>
        </div>

        <div class="header-actions">
            @if ($documentRequest->status === 'pending')
                <form method="POST" action="{{ route('admin.documents.verify', $documentRequest) }}">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="btn btn-secondary">Verify request</button>
                </form>
            @endif

            @if (in_array($documentRequest->status, ['pending', 'verified'], true))
                <form method="POST" action="{{ route('admin.documents.approve', $documentRequest) }}">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="btn btn-secondary">Approve request</button>
                </form>
            @endif

            @if ($documentRequest->status !== 'released')
                <form method="POST" action="{{ route('admin.documents.reject', $documentRequest) }}">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="btn btn-secondary">Reject request</button>
                </form>
            @endif

            @if (in_array($documentRequest->status, ['approved', 'verified'], true))
                <form method="POST" action="{{ route('admin.documents.release', $documentRequest) }}">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="btn btn-primary">Mark as released</button>
                </form>
            @endif

            <form method="POST" action="{{ route('admin.documents.print', $documentRequest) }}">
                @csrf
                <button type="submit" class="btn btn-secondary">Log print</button>
            </form>
        </div>
    </section>

    <section class="detail-grid">
        <article class="panel-card detail-card">
            <h2>Request Information</h2>
            <dl class="detail-list">
                <div><dt>Document Type</dt><dd>{{ $documentRequest->document_type }}</dd></div>
                <div><dt>Document Code</dt><dd>{{ $documentRequest->documentType?->code ?: 'N/A' }}</dd></div>
                <div><dt>Reference No.</dt><dd>{{ $documentRequest->reference_no ?: 'N/A' }}</dd></div>
                <div><dt>Request Date</dt><dd>{{ $documentRequest->requested_at?->format('F d, Y h:i A') ?: $documentRequest->request_date?->format('F d, Y') }}</dd></div>
                <div><dt>Status</dt><dd><span class="status-pill status-pill-{{ $documentRequest->status }}">{{ ucfirst($documentRequest->status) }}</span></dd></div>
                <div><dt>Amount</dt><dd>{{ $documentRequest->amount !== null ? number_format((float) $documentRequest->amount, 2) : 'N/A' }}</dd></div>
                <div><dt>Requested By</dt><dd>{{ $documentRequest->requestedBy?->name ?: 'N/A' }}</dd></div>
                <div><dt>Approved At</dt><dd>{{ $documentRequest->approved_at?->format('F d, Y h:i A') ?: 'N/A' }}</dd></div>
                <div><dt>Approved By</dt><dd>{{ $documentRequest->approvedBy?->name ?: 'N/A' }}</dd></div>
                <div><dt>Released At</dt><dd>{{ $documentRequest->released_at?->format('F d, Y h:i A') ?: 'N/A' }}</dd></div>
                <div><dt>Released By</dt><dd>{{ $documentRequest->releasedBy?->name ?: 'N/A' }}</dd></div>
            </dl>
        </article>

        <article class="panel-card detail-card">
            <h2>Resident Link</h2>
            <dl class="detail-list">
                <div>
                    <dt>Resident</dt>
                    <dd>
                        <a href="{{ route('admin.residents.show', $documentRequest->resident) }}" class="inline-link">
                            {{ $documentRequest->resident->full_name }}
                        </a>
                    </dd>
                </div>
                <div><dt>Barangay</dt><dd>{{ $documentRequest->resident->barangay }}</dd></div>
                <div><dt>Purok</dt><dd>{{ $documentRequest->resident->purok ?: 'N/A' }}</dd></div>
                <div><dt>Contact</dt><dd>{{ $documentRequest->resident->contact_number ?: 'N/A' }}</dd></div>
                <div><dt>Email</dt><dd>{{ $documentRequest->resident->email ?: 'N/A' }}</dd></div>
            </dl>
        </article>

        <article class="panel-card detail-card detail-card-full">
            <h2>Purpose and Notes</h2>
            <dl class="detail-list">
                <div><dt>Purpose</dt><dd>{{ $documentRequest->purpose }}</dd></div>
                <div><dt>Notes</dt><dd>{{ $documentRequest->notes ?: 'No notes available.' }}</dd></div>
                <div><dt>Remarks</dt><dd>{{ $documentRequest->remarks ?: 'No remarks available.' }}</dd></div>
            </dl>
        </article>

        <article class="panel-card detail-card detail-card-full">
            <h2>Print Logs</h2>
            <div class="table-wrap">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Printed By</th>
                            <th>Copies</th>
                            <th>Printed At</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($documentRequest->printLogs as $printLog)
                            <tr>
                                <td>{{ $printLog->printedBy?->name ?: 'N/A' }}</td>
                                <td>{{ $printLog->copies }}</td>
                                <td>{{ $printLog->printed_at?->format('M d, Y h:i A') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="empty-state">No print logs recorded yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </article>

        <article class="panel-card detail-card detail-card-full">
            <div class="table-actions table-actions-spread">
            <a href="{{ route('admin.documents.edit', $documentRequest) }}" class="btn btn-secondary">Edit request</a>
                <form method="POST" action="{{ route('admin.documents.destroy', $documentRequest) }}" onsubmit="return confirm('Delete this document request?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Delete request</button>
                </form>
            </div>
        </article>
    </section>
@endsection
