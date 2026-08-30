@extends('layouts.app')
@section('title', 'ORDER CONFIRMED')

@section('content')
<div class="max-w-2xl mx-auto px-4 py-16 text-center">
    <div class="card" style="border-color:#22c55e;padding:48px;">
        <p style="font-size:4rem;margin-bottom:16px;">✓</p>
        <h1 class="text-2xl font-bold mb-4" style="font-family:'IBM Plex Mono',monospace;color:#22c55e;">ORDER CONFIRMED</h1>
        <p class="mb-2" style="color:#a3a3a3;">Thank you for your order!</p>
        <p class="text-lg font-bold mb-6" style="font-family:'IBM Plex Mono',monospace;">
            Order #{{ $order->order_number }}
        </p>

        <div class="card mb-6" style="background-color:#0a0a0a;text-align:left;">
            <h3 class="font-bold text-sm mb-3" style="font-family:'IBM Plex Mono',monospace;color:#a654b0;">ORDER DETAILS</h3>
            <div class="space-y-2 text-sm">
                @foreach($order->items as $item)
                <div class="flex justify-between">
                    <span style="color:#a3a3a3;">{{ $item->name }} × {{ $item->quantity }}</span>
                    <span style="font-family:'IBM Plex Mono',monospace;">${{ $item->subtotalDollars() }}</span>
                </div>
                @endforeach
            </div>
            <div style="border-top:2px solid #2a2a2a;margin-top:12px;padding-top:12px;">
                <div class="flex justify-between font-bold" style="font-family:'IBM Plex Mono',monospace;">
                    <span>TOTAL</span>
                    <span style="color:#a654b0;">${{ $order->totalDollars() }}</span>
                </div>
            </div>
        </div>

        <p class="text-sm mb-6" style="color:#525252;font-family:'IBM Plex Mono',monospace;">
            PAYMENT: CASH ON DELIVERY — PAY WHEN YOUR ORDER ARRIVES
        </p>

        <div class="flex gap-3 justify-center">
            <a href="{{ route('orders.index') }}" class="btn btn-outline btn-sm">VIEW ORDERS</a>
            <a href="{{ route('products.index') }}" class="btn btn-primary btn-sm">CONTINUE SHOPPING</a>
        </div>
    </div>
</div>
@endsection
