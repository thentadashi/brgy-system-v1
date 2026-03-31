@extends('layouts.admin', ['title' => 'Create Resident'])

@section('content')
    <section class="module-header">
        <div>
            <p class="eyebrow">Residents module</p>
            <h1 class="module-title">Create resident</h1>
            <p class="module-copy">Capture barangay-specific resident information in a structured and maintainable format.</p>
        </div>
    </section>

    <section class="panel-card">
        <form method="POST" action="{{ route('admin.residents.store') }}">
            @csrf
            @include('residents._form', ['submitLabel' => 'Save resident', 'households' => $households])
        </form>
    </section>
@endsection
