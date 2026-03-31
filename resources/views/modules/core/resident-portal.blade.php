@extends('layouts.public', ['title' => 'Resident Portal'])

@section('content')
    <section class="content-section public-hero">
        <div class="section-heading">
            <div>
                <p class="eyebrow">Resident side</p>
                <h2>Public-facing access for services and information.</h2>
            </div>
        </div>

        <div class="service-grid service-grid-system">
            <article class="service-card service-card-link">
                <span class="service-kicker">Services</span>
                <h3>Request barangay documents</h3>
                <p>Use the public side to understand available services and prepare for future online requests.</p>
                <a href="{{ route('home') }}#services" class="inline-link">View services</a>
            </article>

            <article class="service-card service-card-link">
                <span class="service-kicker">Records</span>
                <h3>{{ $stats['residents'] }} resident records in system</h3>
                <p>The backend registry is active and ready to support future resident-facing workflows.</p>
                <a href="{{ route('home') }}#system" class="inline-link">See system overview</a>
            </article>

            <article class="service-card service-card-link">
                <span class="service-kicker">Administration</span>
                <h3>{{ $stats['pending_documents'] }} requests in processing</h3>
                <p>The admin panel handles resident records and document workflows separately from the public side.</p>
                <a href="{{ route('admin.login') }}" class="inline-link">Open admin login</a>
            </article>
        </div>
    </section>
@endsection
