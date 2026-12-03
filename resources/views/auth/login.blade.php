<x-layouts.app title="Sign in">
    <section class="auth-card">
        <h1>Sign in</h1>
        <p class="muted">Access your courses and student records.</p>

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div class="form-group">
                <label for="email">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" autocomplete="email" required autofocus>
                @error('email')<p class="error">{{ $message }}</p>@enderror
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input id="password" type="password" name="password" autocomplete="current-password" required>
                @error('password')<p class="error">{{ $message }}</p>@enderror
            </div>

            <button type="submit" class="btn btn-primary btn-full">Sign in</button>
        </form>

        <p class="auth-switch">New here? <a href="{{ route('register') }}">Create an account</a></p>
    </section>
</x-layouts.app>
