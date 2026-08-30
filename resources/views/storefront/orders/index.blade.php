@extends('layouts.app')
@section('title', 'MY ORDERS')

@section('content')
<div class="max-w-4xl mx-auto px-4 py-12">
    <h1 class="text-2xl font-bold mb-8" style="font-family:'IBM Plex Mono',monospace;border-bottom:3px solid #a654b0;display:inline-block;padding-bottom:4px;">
        MY ORDERS
    </h1>

    @if($orders->count())
    <div class="space-y-4">
        @foreach($orders as $order)
        <a href="{{ route('orders.show', $order) }}" class="card card-hover block hover:no-underline" style="text-decoration:none;">
            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                <div>
                    <p class="font-bold" style="font-family:'IBM Plex Mono',monospace;color:#f5f5f5;">
                        #{{ $order->order_number }}
                    </p>
                    <p class="text-sm" style="color:#a3a3a3;">
                        {{ $order->created_at->format('M d, Y') }} · {{ $order->items->count() }} item(s)
                    </p>
                </div>
                <div class="flex items-center gap-3">
                    @php
                        $statusColors = [
                            'pending' => ['bg' => '#525252', 'border' => '#737373'],
                            'confirmed' => ['bg' => '#166534', 'border' => '#22c55e'],
                            'shipped' => ['bg' => '#1e3a5f', 'border' => '#3b82f6'],
                            'delivered' => ['bg' => '#166534', 'border' => '#22c55e'],
                            'cancelled' => ['bg' => '#991b1b', 'border' => '#ef4444'],
                        ];
                        $sc = $statusColors[$order->status] ?? $statusColors['pending'];
                    @endphp
                    <span class="badge" style="background-color:{{ $sc['bg'] }};border-color:{{ $sc['border'] }};">
                        {{ strtoupper($order->status) }}
                    </span>
                    <span class="font-bold" style="color:#a654b0;font-family:'IBM Plex Mono',monospace;">
                        ${{ $order->totalDollars() }}
                    </span>
                </div>
            </div>
        </a>
        @endforeach
    </div>
    <div class="mt-8">
        {{ $orders->links() }}
    </div>
    @else
    <div class="card text-center py-12">
        <p style="font-family:'IBM Plex Mono',monospace;color:#a3a3a3;font-size:1.125rem;">NO ORDERS YET</p>
        <a href="{{ route('products.index') }}" class="btn btn-primary btn-sm mt-4">START SHOPPING</a>
    </div>
    @endif
</div>
@endsection
