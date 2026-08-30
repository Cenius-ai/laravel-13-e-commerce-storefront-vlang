@extends('layouts.guest')
@section('title', 'RESET PASSWORD')

@section('content')
<div class="card" style="width:400px;max-width:90vw;">
    <h1 class="text-xl font-bold mb-6 text-center" style="font-family:'IBM Plex Mono',monospace;">
        RESET PASSWORD
    </h1>

    <form method="POST" action="{{ route('password.store') }}">
        @csrf
        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <div class="mb-4">
            <label for="email" class="block text-sm mb-1" style="font-family:'IBM Plex Mono',monospace;color:#a3a3a3;">EMAIL</label>
            <input id="email" type="email" name="email" value="{{ old('email', $request->email) }}" class="input" required autofocus>
            @error('email')<p style="color:#ef4444;font-size:0.75rem;margin-top:4px;">{{ $message }}</p>@enderror
        </div>

        <div class="mb-4">
            <label for="password" class="block text-sm mb-1" style="font-family:'IBM Plex Mono',monospace;color:#a3a3a3;">NEW PASSWORD</label>
            <input id="password" type="password" name="password" class="input" required>
            @error('password')<p style="color:#ef4444;font-size:0.75rem;margin-top:4px;">{{ $message }}</p>@enderror
        </div>

        <div class="mb-4">
            <label for="password_confirmation" class="block text-sm mb-1" style="font-family:'IBM Plex Mono',monospace;color:#a3a3a3;">CONFIRM PASSWORD</label>
            <input id="password_confirmation" type="password" name="password_confirmation" class="input" required>
        </div>

        <button type="submit" class="btn btn-primary w-full">RESET PASSWORD</button>
    </form>
</div>
@endsection
