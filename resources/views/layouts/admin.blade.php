<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'ADMIN') — NEOSHOP</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body style="background-color:#0a0a0a;color:#f5f5f5;min-height:100vh;">
    <div class="flex min-h-screen">
        <!-- Sidebar -->
        <aside style="width:260px;border-right:3px solid #2a2a2a;background-color:#0a0a0a;min-height:100vh;flex-shrink:0;">
            <div style="padding:20px;border-bottom:3px solid #2a2a2a;">
                <a href="{{ route('admin.dashboard') }}" class="font-bold text-lg hover:no-underline block" style="font-family:'IBM Plex Mono',monospace;color:#a654b0;">
                    [NEOSHOP ADMIN]
                </a>
            </div>
            <nav style="padding:16px;font-family:'IBM Plex Mono',monospace;font-size:0.875rem;">
                <div style="margin-bottom:24px;">
                    <p style="color:#525252;font-size:0.75rem;text-transform:uppercase;margin-bottom:8px;">Management</p>
                    <a href="{{ route('admin.dashboard') }}" class="block py-2 px-3 mb-1 hover:no-underline {{ request()->routeIs('admin.dashboard') ? '' : '' }}"
                       style="color:{{ request()->routeIs('admin.dashboard') ? '#a654b0' : '#f5f5f5' }};{{ request()->routeIs('admin.dashboard') ? 'border-left:3px solid #a654b0;' : 'border-left:3px solid transparent;' }}">
                        Dashboard
                    </a>
                    <a href="{{ route('admin.products.index') }}" class="block py-2 px-3 mb-1 hover:no-underline {{ request()->routeIs('admin.products.*') ? '' : '' }}"
                       style="color:{{ request()->routeIs('admin.products.*') ? '#a654b0' : '#f5f5f5' }};{{ request()->routeIs('admin.products.*') ? 'border-left:3px solid #a654b0;' : 'border-left:3px solid transparent;' }}">
                        Products
                    </a>
                    <a href="{{ route('admin.categories.index') }}" class="block py-2 px-3 mb-1 hover:no-underline {{ request()->routeIs('admin.categories.*') ? '' : '' }}"
                       style="color:{{ request()->routeIs('admin.categories.*') ? '#a654b0' : '#f5f5f5' }};{{ request()->routeIs('admin.categories.*') ? 'border-left:3px solid #a654b0;' : 'border-left:3px solid transparent;' }}">
                        Categories
                    </a>
                    <a href="{{ route('admin.orders.index') }}" class="block py-2 px-3 mb-1 hover:no-underline {{ request()->routeIs('admin.orders.*') ? '' : '' }}"
                       style="color:{{ request()->routeIs('admin.orders.*') ? '#a654b0' : '#f5f5f5' }};{{ request()->routeIs('admin.orders.*') ? 'border-left:3px solid #a654b0;' : 'border-left:3px solid transparent;' }}">
                        Orders
                    </a>
                </div>

                <div style="margin-bottom:24px;">
                    <p style="color:#525252;font-size:0.75rem;text-transform:uppercase;margin-bottom:8px;">Storefront</p>
                    <a href="{{ route('home') }}" class="block py-2 px-3 mb-1 hover:no-underline" style="color:#f5f5f5;border-left:3px solid transparent;">
                        ← View Store
                    </a>
                </div>

                <div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="block w-full text-left py-2 px-3 hover:no-underline cursor-pointer" style="color:#a3a3a3;background:none;border:none;font-family:'IBM Plex Mono',monospace;font-size:0.875rem;">
                            Logout
                        </button>
                    </form>
                </div>
            </nav>
        </aside>

        <!-- Main Content -->
        <main class="flex-1" style="padding:32px;">
            @if(session('success'))
                <div style="background-color:#166534;color:white;border:2px solid #22c55e;padding:12px 16px;margin-bottom:24px;font-family:'IBM Plex Mono',monospace;font-size:0.875rem;">
                    ✓ {{ session('success') }}
                </div>
            @endif
            @if(session('error'))
                <div style="background-color:#991b1b;color:white;border:2px solid #ef4444;padding:12px 16px;margin-bottom:24px;font-family:'IBM Plex Mono',monospace;font-size:0.875rem;">
                    ✗ {{ session('error') }}
                </div>
            @endif

            <div style="margin-bottom:24px;">
                <h1 class="text-2xl font-bold" style="font-family:'IBM Plex Mono',monospace;border-bottom:3px solid #a654b0;display:inline-block;padding-bottom:4px;">@yield('title', 'Admin')</h1>
            </div>

            @yield('content')
        </main>
    </div>
</body>
</html>
