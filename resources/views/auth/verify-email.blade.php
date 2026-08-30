@extends('layouts.guest')
@section('title', 'VERIFY EMAIL')

@section('content')
<div class="card" style="width:420px;max-width:90vw;">
    <h1 class="text-xl font-bold mb-4 text-center" style="font-family:'IBM Plex Mono',monospace;">
        VERIFY EMAIL
    </h1>
    <p class="text-sm mb-6 text-center" style="color:#a3a3a3;">
        Thanks for signing up! Please check your email and click the verification link.
    </p>

    @if(session('status') == 'verification-link-sent')
        <div style="background-color:#166534;color:white;border:2px solid #22c55e;padding:8px 12px;margin-bottom:16px;font-family:'IBM Plex Mono',monospace;font-size:0.8rem;">
            A new verification link has been sent.
        </div>
    @endif

    <form method="POST" action="{{ route('verification.send') }}" class="mb-4">
        @csrf
        <button type="submit" class="btn btn-primary w-full">RESEND VERIFICATION EMAIL</button>
    </form>

    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="btn btn-outline btn-sm w-full">LOGOUT</button>
    </form>
</div>
@endsection
