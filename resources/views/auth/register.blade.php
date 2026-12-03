<x-layouts.app title="Create account">
    <section class="auth-card">
        <h1>Create account</h1>
        <p class="muted">Sign up to manage your courses and students.</p>

        <form method="POST" action="{{ route('register') }}">
            @csrf

            <div class="form-group">
                <label for="name">Name</label>
                <input id="name" type="text" name="name" value="{{ old('name') }}" autocomplete="name" required>
                @error('name')<p class="error">{{ $message }}</p>@enderror
            </div>

            <div class="form-group">
                <label for="email">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" autocomplete="email" required>
                @error('email')<p class="error">{{ $message }}</p>@enderror
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input id="password" type="password" name="password" autocomplete="new-password" required>
                @error('password')<p class="error">{{ $message }}</p>@enderror
            </div>

            <div class="form-group">
                <label for="password_confirmation">Confirm password</label>
                <input id="password_confirmation" type="password" name="password_confirmation" autocomplete="new-password" required>
                @error('password_confirmation')<p class="error">{{ $message }}</p>@enderror
            </div>

            <button type="submit" class="btn btn-primary btn-full">Create account</button>
        </form>

        <p class="auth-switch">Already have an account? <a href="{{ route('login') }}">Sign in</a></p>
    </section>
</x-layouts.app>
