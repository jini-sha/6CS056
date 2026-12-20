@props(['title' => 'Home'])

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }} | Training Institute</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex flex-col bg-gray-50 text-gray-900">
    <x-navbar />

    <main class="mx-auto w-full flex-1 px-4 py-8 sm:px-6 lg:px-8 {{ request()->routeIs('login', 'register') ? 'max-w-md' : 'max-w-6xl' }}">
        <x-alert />
        @if ($errors->any() && ! request()->routeIs('login', 'register'))
            <div class="mb-4 rounded border border-red-200 bg-red-50 p-3 text-red-700" role="alert">Please correct the highlighted fields and try again.</div>
        @endif
        {{ $slot }}
    </main>

    <x-footer />
</body>
</html>
