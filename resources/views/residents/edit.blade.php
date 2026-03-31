@extends('layouts.admin', ['title' => 'Edit Resident'])

@section('content')
    <section class="module-header">
        <div>
            <p class="eyebrow">Residents module</p>
            <h1 class="module-title">Edit resident</h1>
            <p class="module-copy">Update the resident profile and keep barangay records accurate.</p>
        </div>
    </section>

    <section class="panel-card">
        <form method="POST" action="{{ route('admin.residents.update', $resident) }}">
            @csrf
            @method('PUT')
            @include('residents._form', ['resident' => $resident, 'submitLabel' => 'Update resident', 'households' => $households])
        </form>
    </section>
@endsection
