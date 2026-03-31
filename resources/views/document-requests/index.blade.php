@extends('layouts.admin', ['title' => 'Document Requests'])

@section('content')
    <section class="module-header">
        <div>
            <p class="eyebrow">Document requests</p>
            <h1 class="module-title">Request workflow</h1>
            <p class="module-copy">Track resident document requests from pending review to approval and release.</p>
        </div>

        <a href="{{ route('admin.documents.create') }}" class="btn btn-primary">Create request</a>
    </section>

    <section class="panel-card">
        <form method="GET" action="{{ route('admin.documents.index') }}" class="search-bar search-bar-split">
            <input type="text" name="search" value="{{ $search }}" placeholder="Search by document, resident, purpose, or reference no.">

            <select name="status">
                <option value="">All statuses</option>
                @foreach ($statuses as $workflowStatus)
                    <option value="{{ $workflowStatus }}" @selected($status === $workflowStatus)>{{ ucfirst($workflowStatus) }}</option>
                @endforeach
            </select>

            <button type="submit" class="btn btn-secondary">Filter</button>
        </form>

        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Resident</th>
                        <th>Document</th>
                        <th>Request Date</th>
                        <th>Status</th>
                        <th>Reference</th>
                        <th class="text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($documentRequests as $documentRequest)
                        <tr>
                            <td>
                                <strong>{{ $documentRequest->resident->full_name }}</strong>
                                <small>{{ $documentRequest->resident->barangay }}{{ $documentRequest->resident->purok ? ' / '.$documentRequest->resident->purok : '' }}</small>
                            </td>
                            <td>
                                <strong>{{ $documentRequest->display_document_type }}</strong>
                                <small>{{ \Illuminate\Support\Str::limit($documentRequest->purpose, 70) }}</small>
                            </td>
                            <td>{{ $documentRequest->request_date?->format('M d, Y') }}</td>
                            <td><span class="status-pill status-pill-{{ $documentRequest->status }}">{{ ucfirst($documentRequest->status) }}</span></td>
                            <td>{{ $documentRequest->reference_no ?: 'N/A' }}</td>
                            <td class="table-actions">
                                <a href="{{ route('admin.documents.show', $documentRequest) }}">View</a>
                                <a href="{{ route('admin.documents.edit', $documentRequest) }}">Edit</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="empty-state">No document requests found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pagination-wrap">
            {{ $documentRequests->links() }}
        </div>
    </section>
@endsection
