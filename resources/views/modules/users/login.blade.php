@extends('layouts.public', ['title' => 'Admin Login'])

@section('content')
    <section class="auth-shell">
        <div class="auth-card">
            <p class="eyebrow">Admin access</p>
            <h1 class="module-title">Sign in to the admin panel</h1>
            <p class="module-copy">Use an authorized account to access resident records, document workflows, and administrative tools.</p>

            @if ($errors->any())
                <div class="form-errors">
                    <strong>Login failed.</strong>
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('admin.login.store') }}" class="auth-form">
                @csrf

                <div class="form-field">
                    <label for="email">Email</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus>
                </div>

                <div class="form-field">
                    <label for="password">Password</label>
                    <input id="password" name="password" type="password" required>
                </div>

                <label class="checkbox-field">
                    <input id="remember" name="remember" type="checkbox" value="1" @checked(old('remember'))>
                    <span>Remember this session</span>
                </label>

                <div class="form-actions form-actions-start">
                    <a href="{{ route('home') }}" class="btn btn-secondary">Back to guest page</a>
                    <button type="submit" class="btn btn-primary">Log in</button>
                </div>
            </form>
        </div>
    </section>
@endsection
