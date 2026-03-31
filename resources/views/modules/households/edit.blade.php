@extends('layouts.admin', ['title' => 'Edit Household'])

@section('content')
    <section class="module-header">
        <div>
            <p class="eyebrow">Households module</p>
            <h1 class="module-title">Edit household</h1>
            <p class="module-copy">Update household grouping details and assigned family head.</p>
        </div>
    </section>

    <section class="panel-card">
        <form method="POST" action="{{ route('admin.households.update', $household) }}">
            @csrf
            @method('PUT')
            @include('modules.households._form', ['household' => $household, 'submitLabel' => 'Update household'])
        </form>
    </section>
@endsection
