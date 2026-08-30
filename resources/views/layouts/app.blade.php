<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'STORE') — NEOSHOP</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex flex-col" style="background-color:#0a0a0a;color:#f5f5f5;">
    <!-- Navigation -->
    <nav style="border-bottom:3px solid #2a2a2a;background-color:#0a0a0a;">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex items-center justify-between h-16">
                <!-- Logo -->
                <a href="{{ route('home') }}" class="font-bold text-xl tracking-tight hover:no-underline" style="font-family:'IBM Plex Mono',monospace;color:#a654b0;">
                    [NEOSHOP]
                </a>

                <!-- Nav links -->
                <div class="hidden md:flex items-center space-x-6 text-sm" style="font-family:'IBM Plex Mono',monospace;">
                    <a href="{{ route('products.index') }}" class="hover:no-underline" style="color:#f5f5f5;">PRODUCTS</a>
                    <a href="{{ route('cart.index') }}" class="hover:no-underline relative" style="color:#f5f5f5;">
                        CART
                        @php $cartCount = app(\App\Services\CartService::class)->count(); @endphp
                        @if($cartCount > 0)
                            <span style="background-color:#a654b0;color:white;font-size:10px;padding:1px 5px;margin-left:4px;">{{ $cartCount }}</span>
                        @endif
                    </a>

                    @auth
                        <a href="{{ route('orders.index') }}" class="hover:no-underline" style="color:#f5f5f5;">ORDERS</a>
                        @if(auth()->user()->is_admin)
                            <a href="{{ route('admin.dashboard') }}" style="color:#a654b0;">[ADMIN]</a>
                        @endif
                        <form method="POST" action="{{ route('logout') }}" class="inline">
                            @csrf
                            <button type="submit" class="hover:no-underline cursor-pointer" style="color:#a3a3a3;background:none;border:none;font-family:'IBM Plex Mono',monospace;font-size:0.875rem;">
                                LOGOUT
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" style="color:#a654b0;">LOGIN</a>
                        <a href="{{ route('register') }}" style="color:#f5f5f5;">REGISTER</a>
                    @endauth
                </div>

                <!-- Mobile toggle -->
                <div class="md:hidden">
                    <button id="mobile-menu-toggle" class="p-2" style="color:#f5f5f5;background:none;border:2px solid #2a2a2a;cursor:pointer;" onclick="document.getElementById('mobile-menu').classList.toggle('hidden')">
                        ☰
                    </button>
                </div>
            </div>

            <!-- Mobile menu -->
            <div id="mobile-menu" class="hidden md:hidden pb-4 space-y-3 text-sm" style="font-family:'IBM Plex Mono',monospace;">
                <a href="{{ route('products.index') }}" class="block py-2" style="color:#f5f5f5;">PRODUCTS</a>
                <a href="{{ route('cart.index') }}" class="block py-2" style="color:#f5f5f5;">CART ({{ $cartCount }})</a>
                @auth
                    <a href="{{ route('orders.index') }}" class="block py-2" style="color:#f5f5f5;">ORDERS</a>
                    @if(auth()->user()->is_admin)
                        <a href="{{ route('admin.dashboard') }}" class="block py-2" style="color:#a654b0;">[ADMIN]</a>
                    @endif
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="block py-2 w-full text-left" style="color:#a3a3a3;background:none;border:none;font-family:'IBM Plex Mono',monospace;">LOGOUT</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="block py-2" style="color:#a654b0;">LOGIN</a>
                    <a href="{{ route('register') }}" class="block py-2" style="color:#f5f5f5;">REGISTER</a>
                @endauth
            </div>
        </div>
    </nav>

    <!-- Flash Messages -->
    @if(session('success'))
        <div style="background-color:#166534;color:white;border-bottom:3px solid #22c55e;padding:12px 24px;font-family:'IBM Plex Mono',monospace;font-size:0.875rem;">
            ✓ {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div style="background-color:#991b1b;color:white;border-bottom:3px solid #ef4444;padding:12px 24px;font-family:'IBM Plex Mono',monospace;font-size:0.875rem;">
            ✗ {{ session('error') }}
        </div>
    @endif

    <!-- Main Content -->
    <main class="flex-1">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer style="border-top:3px solid #2a2a2a;background-color:#0a0a0a;padding:32px 0;margin-top:auto;">
        <div class="max-w-7xl mx-auto px-4 text-center text-sm" style="color:#525252;font-family:'IBM Plex Mono',monospace;">
            <p>NEOSHOP &copy; {{ date('Y') }} — BUILT WITH LARAVEL</p>
        </div>
    </footer>
</body>
</html>
