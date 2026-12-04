<x-layouts.app title="Log In">
    <h1>Log In</h1>

    <form action="{{ url('/login') }}" method="POST">
        @csrf
        <x-form-input name="email" label="Email" type="email" required />
        <x-form-input name="password" label="Password" type="password" required />
        <button type="submit" class="btn">Log In</button>
        <a href="{{ url('/register') }}">Register</a>
    </form>
</x-layouts.app>
