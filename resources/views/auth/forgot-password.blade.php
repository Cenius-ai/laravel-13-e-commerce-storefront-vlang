@extends('layouts.guest')
@section('title', 'FORGOT PASSWORD')

@section('content')
<div class="card" style="width:400px;max-width:90vw;">
    <h1 class="text-xl font-bold mb-4 text-center" style="font-family:'IBM Plex Mono',monospace;">
        FORGOT PASSWORD
    </h1>
    <p class="text-sm mb-6 text-center" style="color:#a3a3a3;">
        Enter your email and we'll send you a reset link.
    </p>

    @if(session('status'))
        <div style="background-color:#166534;color:white;border:2px solid #22c55e;padding:8px 12px;margin-bottom:16px;font-family:'IBM Plex Mono',monospace;font-size:0.8rem;">
            {{ session('status') }}
        </div>
    @endif

    <form method="POST" action="{{ route('password.email') }}">
        @csrf
        <div class="mb-4">
            <label for="email" class="block text-sm mb-1" style="font-family:'IBM Plex Mono',monospace;color:#a3a3a3;">EMAIL</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" class="input" required autofocus>
            @error('email')<p style="color:#ef4444;font-size:0.75rem;margin-top:4px;">{{ $message }}</p>@enderror
        </div>
        <button type="submit" class="btn btn-primary w-full mb-4">SEND RESET LINK</button>
        <p class="text-xs text-center" style="color:#525252;font-family:'IBM Plex Mono',monospace;">
            <a href="{{ route('login') }}" style="color:#a654b0;">← BACK TO LOGIN</a>
        </p>
    </form>
</div>
@endsection
