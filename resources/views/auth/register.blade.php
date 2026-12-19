<x-layouts.app title="Register">
    <div class="card mx-auto mt-2 max-w-md sm:mt-10">
        <h1 class="page-title mb-4 text-center">Register</h1>

        <form action="{{ route('register') }}" method="POST">
            @csrf

            <x-form-input name="name" label="Name" autocomplete="name" required />

            <x-form-input name="email" label="Email" type="email" autocomplete="email" required />

            <x-form-input name="password" label="Password" type="password" autocomplete="new-password" required />

            <x-form-input name="password_confirmation" label="Confirm Password" type="password"
                          autocomplete="new-password" required />

            <button type="submit" class="btn btn-primary mt-2 w-full">Register</button>

            <p class="mt-4 text-center text-sm text-gray-600">
                <a href="{{ route('login') }}" class="link">Already have an account?</a>
            </p>
        </form>
    </div>
</x-layouts.app>
