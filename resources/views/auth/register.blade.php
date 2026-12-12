<x-layouts.app title="Register">
    <h1>Register</h1>

    <form action="{{ route('register') }}" method="POST">
        @csrf

        <x-form-input name="name" label="Name" autocomplete="name" required />

        <x-form-input name="email" label="Email" type="email" autocomplete="email" required />

        <x-form-input name="password" label="Password" type="password" autocomplete="new-password" required />

        <x-form-input name="password_confirmation" label="Confirm Password" type="password"
                      autocomplete="new-password" required />

        <button type="submit" class="btn">Register</button>
        <a href="{{ route('login') }}">Already have an account?</a>
    </form>
</x-layouts.app>
