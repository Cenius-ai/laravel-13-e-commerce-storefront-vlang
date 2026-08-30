@extends('layouts.guest')
@section('title', 'CONFIRM PASSWORD')

@section('content')
<div class="card" style="width:400px;max-width:90vw;">
    <h1 class="text-xl font-bold mb-4 text-center" style="font-family:'IBM Plex Mono',monospace;">
        CONFIRM PASSWORD
    </h1>
    <p class="text-sm mb-6 text-center" style="color:#a3a3a3;">
        This is a secure area. Please confirm your password.
    </p>

    <form method="POST" action="{{ route('password.confirm') }}">
        @csrf
        <div class="mb-4">
            <label for="password" class="block text-sm mb-1" style="font-family:'IBM Plex Mono',monospace;color:#a3a3a3;">PASSWORD</label>
            <input id="password" type="password" name="password" class="input" required autofocus>
            @error('password')<p style="color:#ef4444;font-size:0.75rem;margin-top:4px;">{{ $message }}</p>@enderror
        </div>
        <button type="submit" class="btn btn-primary w-full">CONFIRM</button>
    </form>
</div>
@endsection
