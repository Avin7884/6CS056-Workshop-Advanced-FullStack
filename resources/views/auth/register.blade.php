@extends('layouts.app')
@section('title', 'Register | Training Institute')
@section('content')
    <section class="form-card card auth-card">
        <p class="eyebrow">Create an account</p>
        <h1>Register</h1>
        <p class="muted">Your account will be created with staff user access.</p>

        @include('partials.errors')

        <form method="POST" action="{{ route('register.store') }}">
            @csrf
            <div class="form-grid">
                <x-form-input name="name" label="Name" required autofocus autocomplete="name" />
                <x-form-input name="email" label="Email address" type="email" required autocomplete="email" />
                <x-form-input name="password" label="Password" type="password" required autocomplete="new-password" />
                <x-form-input name="password_confirmation" label="Confirm password" type="password" required autocomplete="new-password" />
            </div>
            <button class="button" type="submit">Create account</button>
        </form>
        <p class="auth-prompt">Already registered? <a href="{{ route('login') }}">Log in</a></p>
    </section>
@endsection
