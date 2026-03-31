@extends('layouts.admin', ['title' => 'Create Household'])

@section('content')
    <section class="module-header">
        <div>
            <p class="eyebrow">Households module</p>
            <h1 class="module-title">Create household</h1>
            <p class="module-copy">Register a household record before assigning residents to it.</p>
        </div>
    </section>

    <section class="panel-card">
        <form method="POST" action="{{ route('admin.households.store') }}">
            @csrf
            @include('modules.households._form', ['submitLabel' => 'Save household'])
        </form>
    </section>
@endsection
