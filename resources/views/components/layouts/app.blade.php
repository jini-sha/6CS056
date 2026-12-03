@props(['title' => 'Home'])

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }} | Training Institute</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <x-navbar />

    <main class="container {{ request()->routeIs('login', 'register') ? 'auth-container' : '' }}">
        <x-alert />
        @if ($errors->any() && ! request()->routeIs('login', 'register'))
            <div class="alert alert-error" role="alert">Please correct the highlighted fields and try again.</div>
        @endif
        {{ $slot }}
    </main>

    <x-footer />
</body>
</html>
