@extends('layouts.app')

@section('title', 'Stay desk login — Aranya Mahal')

@section('content')
<section class="admin-login-page section-pad">
    <div class="admin-login-card">
        <p class="eyebrow"><span class="eyebrow-rule"></span> Private access</p>
        <h1>Welcome to the<br><em>stay desk.</em></h1>
        <p>Sign in to review incoming stay requests.</p>
        @if ($errors->any())
            <div class="form-alert" role="alert">{{ $errors->first() }}</div>
        @endif
        <form class="guest-form" action="{{ route('admin.login.store') }}" method="POST">
            @csrf
            <label class="form-field">
                <span>Email address</span>
                <input type="email" name="email" autocomplete="username" value="{{ old('email') }}" required>
            </label>
            <label class="form-field">
                <span>Password</span>
                <input type="password" name="password" autocomplete="current-password" required>
            </label>
            <label class="remember-row"><input type="checkbox" name="remember" value="1"> Keep me signed in</label>
            <button class="button button--forest button--wide" type="submit">Sign in</button>
        </form>
        <a class="back-link" href="{{ route('home') }}">Return to the guest site</a>
    </div>
</section>
@endsection
