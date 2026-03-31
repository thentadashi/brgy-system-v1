@extends('layouts.admin', ['title' => 'Resident Details'])

@section('content')
    <section class="module-header">
        <div>
            <p class="eyebrow">Residents module</p>
            <h1 class="module-title">{{ $resident->full_name }}</h1>
            <p class="module-copy">Resident profile and barangay context details.</p>
        </div>

        <div class="header-actions">
            <a href="{{ route('admin.residents.edit', $resident) }}" class="btn btn-secondary">Edit</a>
            <a href="{{ route('admin.documents.create', ['resident_id' => $resident->id]) }}" class="btn btn-secondary">New document request</a>
            <a href="{{ route('admin.residents.index') }}" class="btn btn-primary">Back to list</a>
        </div>
    </section>

    <section class="detail-grid">
        <article class="panel-card detail-card">
            <h2>Personal Information</h2>
            <dl class="detail-list">
                <div><dt>Full Name</dt><dd>{{ $resident->full_name }}</dd></div>
                <div><dt>Sex</dt><dd>{{ ucfirst($resident->sex) }}</dd></div>
                <div><dt>Birth Date</dt><dd>{{ $resident->birth_date?->format('F d, Y') }}</dd></div>
                <div><dt>Civil Status</dt><dd>{{ ucfirst($resident->civil_status) }}</dd></div>
                <div><dt>Occupation</dt><dd>{{ $resident->occupation ?: 'N/A' }}</dd></div>
                <div><dt>Registered Voter</dt><dd>{{ $resident->voter_status ? 'Yes' : 'No' }}</dd></div>
                <div><dt>Head of Family</dt><dd>{{ $resident->is_head_of_family ? 'Yes' : 'No' }}</dd></div>
                <div><dt>Status</dt><dd>{{ ucfirst($resident->resident_status) }}</dd></div>
            </dl>
        </article>

        <article class="panel-card detail-card">
            <h2>Address and Contact</h2>
            <dl class="detail-list">
                <div>
                    <dt>Household No.</dt>
                    <dd>
                        @if ($resident->household)
                            <a href="{{ route('admin.households.show', $resident->household) }}" class="inline-link">{{ $resident->household->household_no }}</a>
                        @else
                            N/A
                        @endif
                    </dd>
                </div>
                <div><dt>Barangay</dt><dd>{{ $resident->barangay }}</dd></div>
                <div><dt>Purok</dt><dd>{{ $resident->purok ?: 'N/A' }}</dd></div>
                <div><dt>House No.</dt><dd>{{ $resident->house_no ?: 'N/A' }}</dd></div>
                <div><dt>Street</dt><dd>{{ $resident->street ?: 'N/A' }}</dd></div>
                <div><dt>City / Municipality</dt><dd>{{ $resident->city_municipality }}</dd></div>
                <div><dt>Province</dt><dd>{{ $resident->province }}</dd></div>
                <div><dt>Region</dt><dd>{{ $resident->region }}</dd></div>
                <div><dt>Contact Number</dt><dd>{{ $resident->contact_number ?: 'N/A' }}</dd></div>
                <div><dt>Email</dt><dd>{{ $resident->email ?: 'N/A' }}</dd></div>
            </dl>
        </article>

        <article class="panel-card detail-card detail-card-full">
            <h2>Emergency and Notes</h2>
            <dl class="detail-list">
                <div><dt>Emergency Contact</dt><dd>{{ $resident->emergency_contact_name ?: 'N/A' }}</dd></div>
                <div><dt>Emergency Number</dt><dd>{{ $resident->emergency_contact_number ?: 'N/A' }}</dd></div>
                <div><dt>Remarks</dt><dd>{{ $resident->remarks ?: 'No remarks available.' }}</dd></div>
            </dl>
        </article>

        <article class="panel-card detail-card detail-card-full">
            <div class="embedded-section-header">
                <h2>Document Requests</h2>
                <a href="{{ route('admin.documents.create', ['resident_id' => $resident->id]) }}" class="btn btn-secondary">Add request</a>
            </div>

            <div class="table-wrap">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Document</th>
                            <th>Request Date</th>
                            <th>Status</th>
                            <th>Reference</th>
                            <th class="text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($resident->documentRequests as $documentRequest)
                            <tr>
                                <td>
                                    <strong>{{ $documentRequest->document_type }}</strong>
                                    <small>{{ \Illuminate\Support\Str::limit($documentRequest->purpose, 80) }}</small>
                                </td>
                                <td>{{ $documentRequest->request_date?->format('M d, Y') }}</td>
                                <td><span class="status-pill status-pill-{{ $documentRequest->status }}">{{ ucfirst($documentRequest->status) }}</span></td>
                                <td>{{ $documentRequest->reference_no ?: 'N/A' }}</td>
                                <td class="table-actions">
                                    <a href="{{ route('admin.documents.show', $documentRequest) }}">View request</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="empty-state">No document requests linked to this resident yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </article>
    </section>
@endsection
