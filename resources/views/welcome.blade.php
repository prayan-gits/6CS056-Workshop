<x-layouts.app title="Home">
    <h1>Welcome to the Training Institute</h1>

    @guest
        <p>Log in or create an account to manage your courses and students.</p>

        <a href="{{ route('login') }}" class="btn">Login</a>
        <a href="{{ route('register') }}" class="btn">Register</a>
    @endguest

    @auth
        <p>Hello, {{ auth()->user()->name }}! What would you like to manage today?</p>

        <a href="{{ route('courses.index') }}" class="btn">Courses</a>
        <a href="{{ route('students.index') }}" class="btn">Students</a>
    @endauth
</x-layouts.app>
