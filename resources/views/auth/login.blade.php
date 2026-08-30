@extends('layouts.guest')
@section('title', 'LOGIN')

@section('content')
<div class="card" style="width:400px;max-width:90vw;">
    <h1 class="text-xl font-bold mb-6 text-center" style="font-family:'IBM Plex Mono',monospace;">
        LOGIN
    </h1>

    @if(session('status'))
        <div style="background-color:#166534;color:white;border:2px solid #22c55e;padding:8px 12px;margin-bottom:16px;font-family:'IBM Plex Mono',monospace;font-size:0.8rem;">
            {{ session('status') }}
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div class="mb-4">
            <label for="email" class="block text-sm mb-1" style="font-family:'IBM Plex Mono',monospace;color:#a3a3a3;">EMAIL</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" class="input" required autofocus>
            @error('email')<p style="color:#ef4444;font-size:0.75rem;margin-top:4px;">{{ $message }}</p>@enderror
        </div>

        <div class="mb-4">
            <label for="password" class="block text-sm mb-1" style="font-family:'IBM Plex Mono',monospace;color:#a3a3a3;">PASSWORD</label>
            <input id="password" type="password" name="password" class="input" required>
            @error('password')<p style="color:#ef4444;font-size:0.75rem;margin-top:4px;">{{ $message }}</p>@enderror
        </div>

        <div class="mb-4">
            <label class="inline-flex items-center gap-2 cursor-pointer">
                <input type="checkbox" name="remember" style="accent-color:#a654b0;">
                <span class="text-sm" style="color:#a3a3a3;">Remember me</span>
            </label>
        </div>

        <button type="submit" class="btn btn-primary w-full mb-4">LOG IN</button>

        @if(Route::has('password.request'))
        <div class="text-center mb-4">
            <a href="{{ route('password.request') }}" class="text-sm" style="color:#a654b0;">Forgot password?</a>
        </div>
        @endif

        <div style="border-top:2px solid #2a2a2a;padding-top:16px;margin-top:16px;">
            <p class="text-xs mb-2 text-center" style="color:#525252;font-family:'IBM Plex Mono',monospace;">
                DON'T HAVE AN ACCOUNT?
                <a href="{{ route('register') }}" style="color:#a654b0;">REGISTER</a>
            </p>
        </div>
    </form>

    <!-- Demo hint -->
    <div style="margin-top:24px;padding:12px;background-color:#0a0a0a;border:2px solid #2a2a2a;">
        <p class="text-xs font-bold mb-2" style="font-family:'IBM Plex Mono',monospace;color:#a654b0;">DEMO ACCOUNTS</p>
        <table style="width:100%;font-size:0.7rem;font-family:'IBM Plex Mono',monospace;color:#a3a3a3;">
            <tr>
                <td style="padding:3px 0;">Admin:</td>
                <td style="color:#f5f5f5;">admin@example.com</td>
                <td style="color:#f5f5f5;">password</td>
            </tr>
            <tr>
                <td style="padding:3px 0;">Demo:</td>
                <td style="color:#f5f5f5;">cenius@cenius.ai</td>
                <td style="color:#f5f5f5;">cenius</td>
            </tr>
        </table>
    </div>
</div>
@endsection
