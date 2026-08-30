@extends('layouts.app')
@section('title', 'CART')

@section('content')
<div class="max-w-4xl mx-auto px-4 py-12">
    <h1 class="text-2xl font-bold mb-8" style="font-family:'IBM Plex Mono',monospace;border-bottom:3px solid #a654b0;display:inline-block;padding-bottom:4px;">
        YOUR CART
    </h1>

    @if(count($cartItems) > 0)
    <div class="card mb-6 p-0" style="overflow:hidden;">
        <table class="table-nb" style="margin:0;">
            <thead>
                <tr>
                    <th>PRODUCT</th>
                    <th>PRICE</th>
                    <th>QTY</th>
                    <th>TOTAL</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @foreach($cartItems as $item)
                <tr>
                    <td>
                        <div class="flex items-center gap-3">
                            @if($item['image'])
                                <img src="{{ $item['image'] }}" style="width:48px;height:48px;object-fit:contain;opacity:0.7;">
                            @endif
                            <a href="{{ route('products.show', \App\Models\Product::find($item['product_id'])?->slug ?? '#') }}"
                               style="color:#f5f5f5;font-weight:600;">{{ $item['name'] }}</a>
                        </div>
                    </td>
                    <td style="font-family:'IBM Plex Mono',monospace;">${{ number_format($item['price'] / 100, 2) }}</td>
                    <td>
                        <form action="{{ route('cart.update') }}" method="POST" class="flex items-center gap-2">
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $item['product_id'] }}">
                            <input type="number" name="quantity" value="{{ $item['quantity'] }}" min="1" max="99"
                                   class="input" style="width:64px;text-align:center;padding:4px 8px;font-family:'IBM Plex Mono',monospace;font-size:0.875rem;"
                                   onchange="this.form.submit()">
                        </form>
                    </td>
                    <td style="font-family:'IBM Plex Mono',monospace;color:#a654b0;">${{ number_format(($item['price'] * $item['quantity']) / 100, 2) }}</td>
                    <td>
                        <form action="{{ route('cart.remove') }}" method="POST">
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $item['product_id'] }}">
                            <button type="submit" class="btn btn-danger btn-sm">✕</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="flex flex-col md:flex-row justify-between items-start gap-6">
        <a href="{{ route('products.index') }}" class="btn btn-outline btn-sm">← CONTINUE SHOPPING</a>
        <div class="card" style="min-width:280px;">
            <div class="flex justify-between mb-3 text-sm" style="font-family:'IBM Plex Mono',monospace;">
                <span style="color:#a3a3a3;">SUBTOTAL</span>
                <span>${{ number_format($subtotal / 100, 2) }}</span>
            </div>
            <div class="flex justify-between mb-3 text-sm" style="font-family:'IBM Plex Mono',monospace;">
                <span style="color:#a3a3a3;">TAX (8%)</span>
                <span>${{ number_format($tax / 100, 2) }}</span>
            </div>
            <div style="border-top:2px solid #2a2a2a;padding-top:12px;margin-bottom:16px;">
                <div class="flex justify-between font-bold text-lg" style="font-family:'IBM Plex Mono',monospace;">
                    <span>TOTAL</span>
                    <span style="color:#a654b0;">${{ number_format($total / 100, 2) }}</span>
                </div>
            </div>
            <a href="{{ route('checkout.index') }}" class="btn btn-primary w-full block text-center">PROCEED TO CHECKOUT</a>
        </div>
    </div>
    @else
    <div class="card text-center py-16">
        <p class="text-xl mb-4" style="font-family:'IBM Plex Mono',monospace;color:#a3a3a3;">YOUR CART IS EMPTY</p>
        <a href="{{ route('products.index') }}" class="btn btn-primary btn-sm">START SHOPPING</a>
    </div>
    @endif
</div>
@endsection
