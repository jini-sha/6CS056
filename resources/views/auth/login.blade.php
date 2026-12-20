<x-layouts.app title="Sign in">
    <section class="mx-auto w-full max-w-md rounded-lg border border-gray-200 bg-white p-6 shadow-sm sm:p-8">
        <h1 class="mb-6 text-2xl font-bold text-gray-900">Sign in</h1>

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div class="mb-4">
                <label class="mb-1 block text-sm font-medium text-gray-700" for="email">Email</label>
                <input class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 focus:border-[#A3B18A] focus:outline-none focus:ring-2 focus:ring-[#A3B18A]/40" id="email" type="email" name="email" value="{{ old('email') }}" autocomplete="email" required autofocus>
                @error('email')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
            </div>

            <div class="mb-4">
                <label class="mb-1 block text-sm font-medium text-gray-700" for="password">Password</label>
                <input class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 focus:border-[#A3B18A] focus:outline-none focus:ring-2 focus:ring-[#A3B18A]/40" id="password" type="password" name="password" autocomplete="current-password" required>
                @error('password')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
            </div>

            <button type="submit" class="w-full rounded-md bg-[#A3B18A] px-4 py-2 font-medium text-white hover:bg-[#89966F]">Sign in</button>
        </form>

        <p class="mt-5 text-sm text-gray-600">New here? <a class="font-medium text-[#68764F] hover:underline" href="{{ route('register') }}">Create an account</a></p>
    </section>
</x-layouts.app>

