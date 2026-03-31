@extends('layouts.admin', ['title' => 'Edit Document Request'])

@section('content')
    <section class="module-header">
        <div>
            <p class="eyebrow">Document requests</p>
            <h1 class="module-title">Edit request</h1>
            <p class="module-copy">Update request details and adjust workflow status when needed.</p>
        </div>
    </section>

    <section class="panel-card">
        <form method="POST" action="{{ route('admin.documents.update', $documentRequest) }}">
            @csrf
            @method('PUT')
            @include('document-requests._form', ['submitLabel' => 'Update request', 'documentTypes' => $documentTypes])
        </form>
    </section>
@endsection
