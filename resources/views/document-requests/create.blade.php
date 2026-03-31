@extends('layouts.admin', ['title' => 'Create Document Request'])

@section('content')
    <section class="module-header">
        <div>
            <p class="eyebrow">Document requests</p>
            <h1 class="module-title">Create request</h1>
            <p class="module-copy">Register a new resident document request and place it into the workflow.</p>
        </div>
    </section>

    <section class="panel-card">
        <form method="POST" action="{{ route('admin.documents.store') }}">
            @csrf
            @include('document-requests._form', ['submitLabel' => 'Save request', 'documentTypes' => $documentTypes])
        </form>
    </section>
@endsection
