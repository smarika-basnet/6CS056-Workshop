<x-layouts.app title="Log In">
    <section class="mx-auto w-full max-w-md rounded-lg border border-gray-200 bg-white p-5 shadow-sm sm:p-8">
        <h1 class="text-2xl font-bold tracking-tight text-gray-900">Log In</h1>

        <form action="{{ url('/login') }}" method="POST" class="mt-6 space-y-5">
            @csrf
            <x-form-input name="email" label="Email" type="email" required />
            <x-form-input name="password" label="Password" type="password" required />
            <button type="submit" class="inline-flex w-full items-center justify-center rounded-md bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">Log In</button>
            <p class="text-center text-sm text-gray-600">
                Need an account?
                <a href="{{ url('/register') }}" class="font-medium text-blue-700 hover:text-blue-800 hover:underline">Register</a>
            </p>
        </form>
    </section>
</x-layouts.app>
