<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'NEOSHOP')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body style="background-color:#0a0a0a;color:#f5f5f5;min-height:100vh;display:flex;align-items:center;justify-content:center;">
    <div>
        <div style="text-align:center;margin-bottom:32px;">
            <a href="{{ route('home') }}" class="font-bold text-2xl hover:no-underline" style="font-family:'IBM Plex Mono',monospace;color:#a654b0;">
                [NEOSHOP]
            </a>
        </div>
        @yield('content')
    </div>
</body>
</html>
