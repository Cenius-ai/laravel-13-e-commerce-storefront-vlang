@extends('layouts.app')
@section('title', 'CHECKOUT')

@section('content')
<div class="max-w-4xl mx-auto px-4 py-12">
    <h1 class="text-2xl font-bold mb-8" style="font-family:'IBM Plex Mono',monospace;border-bottom:3px solid #a654b0;display:inline-block;padding-bottom:4px;">
        CHECKOUT
    </h1>

    <form action="{{ route('checkout.store') }}" method="POST">
        @csrf
        <div class="grid grid-cols-1 md:grid-cols-5 gap-8">
            <!-- Shipping form -->
            <div class="md:col-span-3 space-y-6">
                <h2 class="font-bold text-lg" style="font-family:'IBM Plex Mono',monospace;">SHIPPING INFORMATION</h2>

                <div>
                    <label class="block text-sm mb-1" style="font-family:'IBM Plex Mono',monospace;color:#a3a3a3;">FULL NAME *</label>
                    <input type="text" name="shipping_name" value="{{ old('shipping_name', auth()->user()->name) }}" class="input" required>
                    @error('shipping_name')<p style="color:#ef4444;font-size:0.75rem;margin-top:4px;">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="block text-sm mb-1" style="font-family:'IBM Plex Mono',monospace;color:#a3a3a3;">ADDRESS *</label>
                    <input type="text" name="shipping_address" value="{{ old('shipping_address', auth()->user()->address) }}" class="input" required>
                    @error('shipping_address')<p style="color:#ef4444;font-size:0.75rem;margin-top:4px;">{{ $message }}</p>@enderror
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm mb-1" style="font-family:'IBM Plex Mono',monospace;color:#a3a3a3;">CITY *</label>
                        <input type="text" name="shipping_city" value="{{ old('shipping_city', auth()->user()->city) }}" class="input" required>
                        @error('shipping_city')<p style="color:#ef4444;font-size:0.75rem;margin-top:4px;">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block text-sm mb-1" style="font-family:'IBM Plex Mono',monospace;color:#a3a3a3;">STATE</label>
                        <input type="text" name="shipping_state" value="{{ old('shipping_state', auth()->user()->state) }}" class="input">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm mb-1" style="font-family:'IBM Plex Mono',monospace;color:#a3a3a3;">ZIP CODE *</label>
                        <input type="text" name="shipping_zip" value="{{ old('shipping_zip', auth()->user()->zip) }}" class="input" required>
                        @error('shipping_zip')<p style="color:#ef4444;font-size:0.75rem;margin-top:4px;">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block text-sm mb-1" style="font-family:'IBM Plex Mono',monospace;color:#a3a3a3;">COUNTRY *</label>
                        <select name="shipping_country" class="input" required>
                            <option value="US" {{ old('shipping_country', auth()->user()->country ?? 'US') === 'US' ? 'selected' : '' }}>United States</option>
                            <option value="CA" {{ old('shipping_country') === 'CA' ? 'selected' : '' }}>Canada</option>
                            <option value="GB" {{ old('shipping_country') === 'GB' ? 'selected' : '' }}>United Kingdom</option>
                            <option value="AU" {{ old('shipping_country') === 'AU' ? 'selected' : '' }}>Australia</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block text-sm mb-1" style="font-family:'IBM Plex Mono',monospace;color:#a3a3a3;">PHONE</label>
                    <input type="text" name="shipping_phone" value="{{ old('shipping_phone', auth()->user()->phone) }}" class="input">
                </div>

                <div>
                    <label class="block text-sm mb-1" style="font-family:'IBM Plex Mono',monospace;color:#a3a3a3;">ORDER NOTES</label>
                    <textarea name="notes" rows="3" class="input" style="resize:vertical;">{{ old('notes') }}</textarea>
                </div>
            </div>

            <!-- Order summary -->
            <div class="md:col-span-2">
                <div class="card">
                    <h2 class="font-bold text-lg mb-4" style="font-family:'IBM Plex Mono',monospace;">ORDER SUMMARY</h2>

                    <div class="space-y-3 mb-4">
                        @foreach($cartItems as $item)
                        <div class="flex justify-between text-sm">
                            <span style="color:#a3a3a3;">{{ $item['name'] }} × {{ $item['quantity'] }}</span>
                            <span style="font-family:'IBM Plex Mono',monospace;">${{ number_format(($item['price'] * $item['quantity']) / 100, 2) }}</span>
                        </div>
                        @endforeach
                    </div>

                    <div style="border-top:2px solid #2a2a2a;padding-top:12px;">
                        <div class="flex justify-between text-sm mb-2" style="font-family:'IBM Plex Mono',monospace;">
                            <span style="color:#a3a3a3;">SUBTOTAL</span>
                            <span>${{ number_format($subtotal / 100, 2) }}</span>
                        </div>
                        <div class="flex justify-between text-sm mb-2" style="font-family:'IBM Plex Mono',monospace;">
                            <span style="color:#a3a3a3;">TAX (8%)</span>
                            <span>${{ number_format($tax / 100, 2) }}</span>
                        </div>
                        <div style="border-top:2px solid #2a2a2a;margin-top:8px;padding-top:8px;">
                            <div class="flex justify-between font-bold text-lg" style="font-family:'IBM Plex Mono',monospace;">
                                <span>TOTAL</span>
                                <span style="color:#a654b0;">${{ number_format($total / 100, 2) }}</span>
                            </div>
                        </div>
                    </div>

                    <div style="margin-top:16px;padding:12px;background-color:#0a0a0a;border:2px solid #2a2a2a;">
                        <p class="text-xs" style="font-family:'IBM Plex Mono',monospace;color:#a3a3a3;">
                            PAYMENT METHOD: <strong style="color:#f5f5f5;">CASH ON DELIVERY</strong>
                        </p>
                        <p class="text-xs mt-1" style="color:#525252;">You'll pay when your order arrives.</p>
                    </div>

                    <button type="submit" class="btn btn-primary w-full mt-6 text-sm">
                        PLACE ORDER — ${{ number_format($total / 100, 2) }}
                    </button>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection
