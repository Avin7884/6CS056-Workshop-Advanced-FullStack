<x-layouts.app title="Register">
    <div class="mx-auto w-full max-w-md p-4 md:p-6 rounded-lg border border-gray-200 bg-white shadow-sm">
        <h1 class="mb-4 text-2xl font-bold text-center">Register</h1>

        <form action="{{ route('register') }}" method="POST">
            @csrf

            <x-form-input name="name" label="Name" required />
            <x-form-input name="email" label="Email" type="email" required />
            <x-form-input name="password" label="Password" type="password" required />
            <x-form-input name="password_confirmation" label="Confirm Password" type="password" required />

            <button type="submit" class="w-full cursor-pointer rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">Register</button>

            <p class="mt-4 text-center text-sm">
                <a href="{{ route('login') }}" class="text-blue-600 hover:underline">Already registered? Login</a>
            </p>
        </form>
    </div>
</x-layouts.app>
