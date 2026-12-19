@extends('layouts.app')
@section('title', 'Login | Training Institute')
@section('content')
    <section class="rounded-lg border border-gray-200 bg-white p-5 shadow-sm sm:p-8 mx-auto w-full max-w-md">
        <p class="text-sm font-semibold uppercase tracking-wide text-blue-700">Welcome back</p>
        <h1 class="mt-1 text-3xl font-bold tracking-tight">Log in</h1>
        <p class="mb-6 mt-2 text-sm text-gray-600">Access your courses and shared student records.</p>

        @include('partials.errors')

        <form method="POST" action="{{ route('login.store') }}">
            @csrf
            <div class="space-y-5">
                <x-form-input name="email" label="Email address" type="email" required autofocus autocomplete="email" />
                <x-form-input name="password" label="Password" type="password" required autocomplete="current-password" />
            </div>
            <button class="inline-flex items-center justify-center rounded-md bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-blue-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600 cursor-pointer mt-6 w-full" type="submit">Log in</button>
        </form>
        <p class="mt-6 text-center text-sm text-gray-600">Need an account? <a class="font-medium text-blue-700 hover:text-blue-900 hover:underline" href="{{ route('register') }}">Register</a></p>
    </section>
@endsection
