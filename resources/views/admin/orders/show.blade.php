@extends('layouts.admin')
@section('title', 'Order #' . $order->order_number)

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2 space-y-6">
        <!-- Items -->
        <div class="card">
            <h3 class="font-bold text-sm mb-4" style="font-family:'IBM Plex Mono',monospace;color:#a654b0;">ITEMS</h3>
            <table class="table-nb" style="margin:0 -1.5rem;width:calc(100% + 3rem);">
                <thead><tr><th>PRODUCT</th><th>PRICE</th><th>QTY</th><th>TOTAL</th></tr></thead>
                <tbody>
                    @foreach($order->items as $item)
                    <tr>
                        <td style="color:#f5f5f5;">{{ $item->name }}</td>
                        <td style="font-family:'IBM Plex Mono',monospace;">${{ $item->priceDollars() }}</td>
                        <td>{{ $item->quantity }}</td>
                        <td style="font-family:'IBM Plex Mono',monospace;color:#a654b0;">${{ $item->subtotalDollars() }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Shipping -->
        <div class="card">
            <h3 class="font-bold text-sm mb-4" style="font-family:'IBM Plex Mono',monospace;color:#a654b0;">SHIPPING</h3>
            <div class="text-sm" style="color:#a3a3a3;">
                <p style="color:#f5f5f5;">{{ $order->shipping_name }}</p>
                <p>{{ $order->shipping_address }}</p>
                <p>{{ $order->shipping_city }}, {{ $order->shipping_state }} {{ $order->shipping_zip }}</p>
                <p>{{ $order->shipping_country }}</p>
                @if($order->shipping_phone)<p>{{ $order->shipping_phone }}</p>@endif
            </div>
            @if($order->notes)
            <div class="mt-4 p-3" style="background-color:#0a0a0a;border:2px solid #2a2a2a;">
                <p class="text-xs" style="color:#a3a3a3;">NOTES: {{ $order->notes }}</p>
            </div>
            @endif
        </div>
    </div>

    <!-- Sidebar -->
    <div class="space-y-6">
        <!-- Status update -->
        <div class="card">
            <h3 class="font-bold text-sm mb-4" style="font-family:'IBM Plex Mono',monospace;color:#a654b0;">UPDATE STATUS</h3>
            <form action="{{ route('admin.orders.update-status', $order) }}" method="POST">
                @csrf
                <select name="status" class="input mb-3">
                    @foreach(['pending','confirmed','shipped','delivered','cancelled'] as $s)
                        <option value="{{ $s }}" {{ $order->status === $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
                    @endforeach
                </select>
                <button type="submit" class="btn btn-primary btn-sm w-full">UPDATE</button>
            </form>
        </div>

        <!-- Summary -->
        <div class="card">
            <h3 class="font-bold text-sm mb-4" style="font-family:'IBM Plex Mono',monospace;color:#a654b0;">DETAILS</h3>
            <div class="space-y-2 text-sm" style="font-family:'IBM Plex Mono',monospace;">
                <div class="flex justify-between"><span style="color:#a3a3a3;">CUSTOMER</span><span>{{ $order->user->name }}</span></div>
                <div class="flex justify-between"><span style="color:#a3a3a3;">EMAIL</span><span>{{ $order->user->email }}</span></div>
                <div class="flex justify-between"><span style="color:#a3a3a3;">DATE</span><span>{{ $order->created_at->format('M d, Y H:i') }}</span></div>
                <div style="border-top:2px solid #2a2a2a;margin-top:8px;padding-top:8px;">
                    <div class="flex justify-between"><span style="color:#a3a3a3;">SUBTOTAL</span><span>${{ number_format($order->subtotal / 100, 2) }}</span></div>
                    <div class="flex justify-between"><span style="color:#a3a3a3;">TAX</span><span>${{ number_format($order->tax / 100, 2) }}</span></div>
                </div>
                <div style="border-top:2px solid #a654b0;margin-top:8px;padding-top:8px;">
                    <div class="flex justify-between font-bold text-base">
                        <span>TOTAL</span><span style="color:#a654b0;">${{ $order->totalDollars() }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
