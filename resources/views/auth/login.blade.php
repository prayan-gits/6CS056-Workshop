<x-layouts.app title="Login">
    <div class="card mx-auto mt-2 max-w-md sm:mt-10">
        <h1 class="page-title mb-4 text-center">Login</h1>

        <form action="{{ route('login') }}" method="POST">
            @csrf

            <x-form-input name="email" label="Email" type="email" autocomplete="email" required />

            <x-form-input name="password" label="Password" type="password" autocomplete="current-password" required />

            <button type="submit" class="btn btn-primary mt-2 w-full">Login</button>

            <p class="mt-4 text-center text-sm text-gray-600">
                Don't have an account? <a href="{{ route('register') }}" class="link">Create an account</a>
            </p>
        </form>
    </div>
</x-layouts.app>
