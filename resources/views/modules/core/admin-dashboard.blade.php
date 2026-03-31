@extends('layouts.admin', ['title' => 'Admin Dashboard'])

@section('content')
    <section class="module-header">
        <div>
            <p class="eyebrow">Admin panel</p>
            <h1 class="module-title">Barangay operations dashboard</h1>
            <p class="module-copy">Manage internal records, process requests, and monitor system activity from a dedicated office interface.</p>
        </div>
    </section>

    <section class="service-grid service-grid-system">
        <article class="service-card service-card-link">
            <span class="service-kicker">Residents</span>
            <h3>{{ $stats['residents'] }} total records</h3>
            <p>Open the masterlist, update resident profiles, and prepare future household linkage.</p>
            <a href="{{ route('admin.residents.index') }}" class="inline-link">Manage residents</a>
        </article>

        <article class="service-card service-card-link">
            <span class="service-kicker">Documents</span>
            <h3>{{ $stats['documents'] }} total requests</h3>
            <p>Track document applications, update statuses, and handle administrative workflow.</p>
            <a href="{{ route('admin.documents.index') }}" class="inline-link">Manage documents</a>
        </article>

        <article class="service-card service-card-link">
            <span class="service-kicker">Households</span>
            <h3>Organize residents by family unit</h3>
            <p>Create household groupings and assign residents to the correct family record.</p>
            <a href="{{ route('admin.households.index') }}" class="inline-link">Manage households</a>
        </article>

        <article class="service-card service-card-link">
            <span class="service-kicker">Queue</span>
            <h3>{{ $stats['pending_documents'] }} pending</h3>
            <p>Prioritize approvals and release handling from a focused operational queue.</p>
            <a href="{{ route('admin.documents.index', ['status' => 'pending']) }}" class="inline-link">Open pending queue</a>
        </article>
    </section>
@endsection
