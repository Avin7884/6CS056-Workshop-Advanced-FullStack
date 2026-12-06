@extends('layouts.app')
@section('title', 'Login | Training Institute')
@section('content')
    <section class="form-card card auth-card">
        <p class="eyebrow">Welcome back</p>
        <h1>Log in</h1>
        <p class="muted">Access your courses and shared student records.</p>

        @include('partials.errors')

        <form method="POST" action="{{ route('login.store') }}">
            @csrf
            <div class="form-grid">
                <x-form-input name="email" label="Email address" type="email" required autofocus autocomplete="email" />
                <x-form-input name="password" label="Password" type="password" required autocomplete="current-password" />
            </div>
            <button class="button" type="submit">Log in</button>
        </form>
        <p class="auth-prompt">Need an account? <a href="{{ route('register') }}">Register</a></p>
    </section>
@endsection
