@extends('layouts.admin', ['title' => 'Households'])

@section('content')
    <section class="module-header">
        <div>
            <p class="eyebrow">Households module</p>
            <h1 class="module-title">Household records</h1>
            <p class="module-copy">Group residents by household, track family heads, and organize records by purok and address.</p>
        </div>

        <a href="{{ route('admin.households.create') }}" class="btn btn-primary">Create household</a>
    </section>

    <section class="panel-card">
        <form method="GET" action="{{ route('admin.households.index') }}" class="search-bar">
            <input type="text" name="search" value="{{ $search }}" placeholder="Search by household no., purok, address, or head resident">
            <button type="submit" class="btn btn-secondary">Search</button>
        </form>

        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Household No.</th>
                        <th>Purok</th>
                        <th>Head Resident</th>
                        <th>Members</th>
                        <th class="text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($households as $household)
                        <tr>
                            <td>
                                <strong>{{ $household->household_no }}</strong>
                                <small>{{ $household->address_line ?: 'No address line set' }}</small>
                            </td>
                            <td>{{ $household->purok }}</td>
                            <td>{{ $household->headResident?->full_name ?: 'N/A' }}</td>
                            <td>{{ $household->residents_count }}</td>
                            <td class="table-actions">
                                <a href="{{ route('admin.households.show', $household) }}">View</a>
                                <a href="{{ route('admin.households.edit', $household) }}">Edit</a>
                                <form method="POST" action="{{ route('admin.households.destroy', $household) }}" onsubmit="return confirm('Delete this household record?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="link-button link-danger">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="empty-state">No household records found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pagination-wrap">
            {{ $households->links() }}
        </div>
    </section>
@endsection
