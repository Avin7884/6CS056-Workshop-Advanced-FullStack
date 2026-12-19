@extends('layouts.app')
@section('title', 'Register | Training Institute')
@section('content')
    <section class="rounded-lg border border-gray-200 bg-white p-5 shadow-sm sm:p-8 mx-auto w-full max-w-md">
        <p class="text-sm font-semibold uppercase tracking-wide text-blue-700">Create an account</p>
        <h1 class="mt-1 text-3xl font-bold tracking-tight">Register</h1>
        <p class="mb-6 mt-2 text-sm text-gray-600">Your account will be created with staff user access.</p>

        @include('partials.errors')

        <form method="POST" action="{{ route('register.store') }}">
            @csrf
            <div class="space-y-5">
                <x-form-input name="name" label="Name" required autofocus autocomplete="name" />
                <x-form-input name="email" label="Email address" type="email" required autocomplete="email" />
                <x-form-input name="password" label="Password" type="password" required autocomplete="new-password" />
                <x-form-input name="password_confirmation" label="Confirm password" type="password" required autocomplete="new-password" />
            </div>
            <button class="inline-flex items-center justify-center rounded-md bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-blue-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600 cursor-pointer mt-6 w-full" type="submit">Create account</button>
        </form>
        <p class="mt-6 text-center text-sm text-gray-600">Already registered? <a class="font-medium text-blue-700 hover:text-blue-900 hover:underline" href="{{ route('login') }}">Log in</a></p>
    </section>
@endsection
