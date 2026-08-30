@extends('layouts.app')
@section('title', 'ORDER #' . $order->order_number)

@section('content')
<div class="max-w-4xl mx-auto px-4 py-12">
    <div class="flex items-center justify-between mb-8">
        <h1 class="text-2xl font-bold" style="font-family:'IBM Plex Mono',monospace;border-bottom:3px solid #a654b0;display:inline-block;padding-bottom:4px;">
            ORDER #{{ $order->order_number }}
        </h1>
        <a href="{{ route('orders.index') }}" class="btn btn-outline btn-sm">← BACK TO ORDERS</a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <!-- Order info -->
        <div class="md:col-span-2">
            <div class="card mb-6">
                <h3 class="font-bold text-sm mb-4" style="font-family:'IBM Plex Mono',monospace;color:#a654b0;">ITEMS</h3>
                <table class="table-nb" style="margin:0 -1.5rem;width:calc(100% + 3rem);">
                    <thead>
                        <tr><th>PRODUCT</th><th>PRICE</th><th>QTY</th><th>TOTAL</th></tr>
                    </thead>
                    <tbody>
                        @foreach($order->items as $item)
                        <tr>
                            <td style="color:#f5f5f5;">{{ $item->name }}</td>
                            <td style="font-family:'IBM Plex Mono',monospace;">${{ $item->priceDollars() }}</td>
                            <td style="font-family:'IBM Plex Mono',monospace;">{{ $item->quantity }}</td>
                            <td style="font-family:'IBM Plex Mono',monospace;color:#a654b0;">${{ $item->subtotalDollars() }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="card">
                <h3 class="font-bold text-sm mb-4" style="font-family:'IBM Plex Mono',monospace;color:#a654b0;">SHIPPING INFO</h3>
                <div class="text-sm space-y-1" style="color:#a3a3a3;">
                    <p style="color:#f5f5f5;">{{ $order->shipping_name }}</p>
                    <p>{{ $order->shipping_address }}</p>
                    <p>{{ $order->shipping_city }}, {{ $order->shipping_state }} {{ $order->shipping_zip }}</p>
                    <p>{{ $order->shipping_country }}</p>
                    @if($order->shipping_phone)<p>📞 {{ $order->shipping_phone }}</p>@endif
                </div>
            </div>
        </div>

        <!-- Summary -->
        <div>
            <div class="card">
                <h3 class="font-bold text-sm mb-4" style="font-family:'IBM Plex Mono',monospace;color:#a654b0;">SUMMARY</h3>
                <div class="space-y-2 text-sm" style="font-family:'IBM Plex Mono',monospace;">
                    <div class="flex justify-between"><span style="color:#a3a3a3;">STATUS</span>
                        @php
                            $colors = ['pending'=>'#737373','confirmed'=>'#22c55e','shipped'=>'#3b82f6','delivered'=>'#22c55e','cancelled'=>'#ef4444'];
                        @endphp
                        <span style="color:{{ $colors[$order->status] ?? '#737373' }};">{{ strtoupper($order->status) }}</span>
                    </div>
                    <div class="flex justify-between"><span style="color:#a3a3a3;">PAYMENT</span><span>{{ strtoupper($order->payment_status) }}</span></div>
                    <div class="flex justify-between"><span style="color:#a3a3a3;">METHOD</span><span>COD</span></div>
                    <div style="border-top:2px solid #2a2a2a;margin-top:8px;padding-top:8px;">
                        <div class="flex justify-between"><span style="color:#a3a3a3;">SUBTOTAL</span><span>${{ number_format($order->subtotal / 100, 2) }}</span></div>
                        <div class="flex justify-between"><span style="color:#a3a3a3;">TAX</span><span>${{ number_format($order->tax / 100, 2) }}</span></div>
                    </div>
                    <div style="border-top:2px solid #a654b0;margin-top:8px;padding-top:8px;">
                        <div class="flex justify-between font-bold text-lg">
                            <span>TOTAL</span><span style="color:#a654b0;">${{ $order->totalDollars() }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
