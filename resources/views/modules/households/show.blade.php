@extends('layouts.admin', ['title' => 'Household Details'])

@section('content')
    <section class="module-header">
        <div>
            <p class="eyebrow">Households module</p>
            <h1 class="module-title">{{ $household->household_no }}</h1>
            <p class="module-copy">Household summary, assigned family head, and linked resident members.</p>
        </div>

        <div class="header-actions">
            <a href="{{ route('admin.households.edit', $household) }}" class="btn btn-secondary">Edit</a>
            <a href="{{ route('admin.residents.create') }}" class="btn btn-secondary">Add resident</a>
            <a href="{{ route('admin.households.index') }}" class="btn btn-primary">Back to list</a>
        </div>
    </section>

    <section class="detail-grid">
        <article class="panel-card detail-card">
            <h2>Household Information</h2>
            <dl class="detail-list">
                <div><dt>Household No.</dt><dd>{{ $household->household_no }}</dd></div>
                <div><dt>Purok</dt><dd>{{ $household->purok }}</dd></div>
                <div><dt>Address Line</dt><dd>{{ $household->address_line ?: 'N/A' }}</dd></div>
                <div><dt>Head Resident</dt><dd>{{ $household->headResident?->full_name ?: 'N/A' }}</dd></div>
                <div><dt>Remarks</dt><dd>{{ $household->remarks ?: 'No remarks available.' }}</dd></div>
            </dl>
        </article>

        <article class="panel-card detail-card">
            <h2>Members</h2>
            <div class="table-wrap">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Contact</th>
                            <th>Status</th>
                            <th class="text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($household->residents as $resident)
                            <tr>
                                <td>
                                    <strong>{{ $resident->full_name }}</strong>
                                    <small>{{ ucfirst($resident->sex) }} | {{ $resident->birth_date?->format('M d, Y') }}</small>
                                </td>
                                <td>{{ $resident->contact_number ?: ($resident->email ?: 'N/A') }}</td>
                                <td><span class="status-pill">{{ ucfirst($resident->resident_status) }}</span></td>
                                <td class="table-actions">
                                    <a href="{{ route('admin.residents.show', $resident) }}">View resident</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="empty-state">No residents linked to this household yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </article>
    </section>
@endsection
