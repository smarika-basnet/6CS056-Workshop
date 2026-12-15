<x-layouts.app title="Register">
    <section class="mx-auto w-full max-w-md rounded-lg border border-gray-200 bg-white p-5 shadow-sm sm:p-8">
        <h1 class="text-2xl font-bold tracking-tight text-gray-900">Register</h1>

        <form action="{{ url('/register') }}" method="POST" class="mt-6 space-y-5">
            @csrf
            <x-form-input name="name" label="Name" required />
            <x-form-input name="email" label="Email" type="email" required />
            <x-form-input name="password" label="Password" type="password" required />
            <x-form-input name="password_confirmation" label="Confirm Password" type="password" required />
            <button type="submit" class="inline-flex w-full items-center justify-center rounded-md bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">Register</button>
            <p class="text-center text-sm text-gray-600">
                Already registered?
                <a href="{{ url('/login') }}" class="font-medium text-blue-700 hover:text-blue-800 hover:underline">Log In</a>
            </p>
        </form>
    </section>
</x-layouts.app>
