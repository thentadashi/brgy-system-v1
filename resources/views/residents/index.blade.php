@extends('layouts.admin', ['title' => 'Residents'])

@section('content')
    <section class="module-header">
        <div>
            <p class="eyebrow">Residents module</p>
            <h1 class="module-title">Resident records</h1>
            <p class="module-copy">Track barangay residents with searchable, paginated records and a clean administrative workflow.</p>
        </div>

        <a href="{{ route('admin.residents.create') }}" class="btn btn-primary">Create resident</a>
    </section>

    <section class="panel-card">
        <form method="GET" action="{{ route('admin.residents.index') }}" class="search-bar">
            <input type="text" name="search" value="{{ $search }}" placeholder="Search by name, household no., barangay, or purok">
            <button type="submit" class="btn btn-secondary">Search</button>
        </form>

        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Household</th>
                        <th>Barangay / Purok</th>
                        <th>Contact</th>
                        <th>Status</th>
                        <th class="text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($residents as $resident)
                        <tr>
                            <td>
                                <strong>{{ $resident->full_name }}</strong>
                                <small>{{ ucfirst($resident->sex) }} | {{ $resident->birth_date?->format('M d, Y') }}</small>
                            </td>
                            <td>{{ $resident->household?->household_no ?: 'N/A' }}</td>
                            <td>{{ $resident->barangay }}{{ $resident->purok ? ' / '.$resident->purok : '' }}</td>
                            <td>{{ $resident->contact_number ?: ($resident->email ?: 'N/A') }}</td>
                            <td><span class="status-pill">{{ ucfirst($resident->resident_status) }}</span></td>
                            <td class="table-actions">
                                <a href="{{ route('admin.residents.show', $resident) }}">View</a>
                                <a href="{{ route('admin.residents.edit', $resident) }}">Edit</a>
                                <form method="POST" action="{{ route('admin.residents.destroy', $resident) }}" onsubmit="return confirm('Delete this resident record?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="link-button link-danger">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="empty-state">No resident records found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pagination-wrap">
            {{ $residents->links() }}
        </div>
    </section>
@endsection
