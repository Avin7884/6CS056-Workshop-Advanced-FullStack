<x-layouts.app title="Login">
    <div class="mx-auto w-full max-w-md p-4 md:p-6 rounded-lg border border-gray-200 bg-white shadow-sm">
        <h1 class="mb-4 text-2xl font-bold text-center">Login</h1>

        <form action="{{ route('login') }}" method="POST">
            @csrf

            <x-form-input name="email" label="Email" type="email" required />
            <x-form-input name="password" label="Password" type="password" required />

            <button type="submit" class="w-full cursor-pointer rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">Login</button>

            <p class="mt-4 text-center text-sm">
                <a href="{{ route('register') }}" class="text-blue-600 hover:underline">Don't have an account? Register</a>
            </p>
        </form>
    </div>
</x-layouts.app>
