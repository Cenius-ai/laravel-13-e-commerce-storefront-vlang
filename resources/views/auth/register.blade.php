@extends('layouts.guest')
@section('title', 'REGISTER')

@section('content')
<div class="card" style="width:420px;max-width:90vw;">
    <h1 class="text-xl font-bold mb-6 text-center" style="font-family:'IBM Plex Mono',monospace;">
        REGISTER
    </h1>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <div class="mb-4">
            <label for="name" class="block text-sm mb-1" style="font-family:'IBM Plex Mono',monospace;color:#a3a3a3;">NAME</label>
            <input id="name" type="text" name="name" value="{{ old('name') }}" class="input" required autofocus>
            @error('name')<p style="color:#ef4444;font-size:0.75rem;margin-top:4px;">{{ $message }}</p>@enderror
        </div>

        <div class="mb-4">
            <label for="email" class="block text-sm mb-1" style="font-family:'IBM Plex Mono',monospace;color:#a3a3a3;">EMAIL</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" class="input" required>
            @error('email')<p style="color:#ef4444;font-size:0.75rem;margin-top:4px;">{{ $message }}</p>@enderror
        </div>

        <div class="mb-4">
            <label for="password" class="block text-sm mb-1" style="font-family:'IBM Plex Mono',monospace;color:#a3a3a3;">PASSWORD</label>
            <input id="password" type="password" name="password" class="input" required>
            @error('password')<p style="color:#ef4444;font-size:0.75rem;margin-top:4px;">{{ $message }}</p>@enderror
        </div>

        <div class="mb-4">
            <label for="password_confirmation" class="block text-sm mb-1" style="font-family:'IBM Plex Mono',monospace;color:#a3a3a3;">CONFIRM PASSWORD</label>
            <input id="password_confirmation" type="password" name="password_confirmation" class="input" required>
        </div>

        <button type="submit" class="btn btn-primary w-full mb-4">REGISTER</button>

        <div style="border-top:2px solid #2a2a2a;padding-top:16px;">
            <p class="text-xs text-center" style="color:#525252;font-family:'IBM Plex Mono',monospace;">
                ALREADY HAVE AN ACCOUNT?
                <a href="{{ route('login') }}" style="color:#a654b0;">LOG IN</a>
            </p>
        </div>
    </form>
</div>
@endsection
