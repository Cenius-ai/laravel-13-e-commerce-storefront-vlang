@extends('layouts.app')
@section('title', strtoupper($product->name))

@section('content')
<div class="max-w-7xl mx-auto px-4 py-12">
    <div class="grid grid-cols-1 md:grid-cols-2 gap-12">
        <!-- Product image -->
        <div class="card" style="min-height:400px;display:flex;align-items:center;justify-content:center;background-color:#0a0a0a;">
            @if($product->image)
                <img src="{{ $product->image }}" alt="{{ $product->name }}" style="max-height:350px;max-width:350px;opacity:0.9;">
            @else
                <span style="color:#525252;font-family:'IBM Plex Mono',monospace;font-size:6rem;">◆</span>
            @endif
        </div>

        <!-- Product info -->
        <div>
            <p style="color:#a654b0;font-family:'IBM Plex Mono',monospace;font-size:0.75rem;text-transform:uppercase;margin-bottom:8px;">
                <a href="{{ route('products.index', ['category' => $product->category->slug]) }}" class="hover:no-underline" style="color:#a654b0;">
                    {{ $product->category->name }}
                </a>
            </p>
            <h1 class="text-3xl font-bold mb-4" style="font-family:'IBM Plex Mono',monospace;">{{ $product->name }}</h1>
            <p class="text-3xl font-bold mb-6" style="color:#a654b0;font-family:'IBM Plex Mono',monospace;">${{ $product->priceDollars() }}</p>

            <div style="border-top:2px solid #2a2a2a;border-bottom:2px solid #2a2a2a;padding:16px 0;margin-bottom:24px;">
                <p style="color:#a3a3a3;line-height:1.7;">{{ $product->description }}</p>
            </div>

            <div class="mb-6">
                @if($product->stock > 0)
                    <p style="color:#22c55e;font-family:'IBM Plex Mono',monospace;font-size:0.875rem;">IN STOCK ({{ $product->stock }} available)</p>
                @else
                    <p style="color:#ef4444;font-family:'IBM Plex Mono',monospace;font-size:0.875rem;">OUT OF STOCK</p>
                @endif
            </div>

            <form action="{{ route('cart.add') }}" method="POST" class="flex gap-3 items-center">
                @csrf
                <input type="hidden" name="product_id" value="{{ $product->id }}">
                <input type="number" name="quantity" value="1" min="1" max="99" class="input"
                       style="width:80px;text-align:center;font-family:'IBM Plex Mono',monospace;">
                <button type="submit" class="btn btn-primary" {{ $product->stock <= 0 ? 'disabled' : '' }}>
                    ADD TO CART
                </button>
            </form>
        </div>
    </div>

    <!-- Related products -->
    @if($related->count())
    <div class="mt-16">
        <h2 class="text-xl font-bold mb-6" style="font-family:'IBM Plex Mono',monospace;border-bottom:3px solid #a654b0;display:inline-block;padding-bottom:4px;">
            RELATED PRODUCTS
        </h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($related as $rel)
            <a href="{{ route('products.show', $rel->slug) }}" class="card card-hover block hover:no-underline" style="text-decoration:none;">
                <div style="height:150px;display:flex;align-items:center;justify-content:center;background-color:#0a0a0a;margin-bottom:12px;border:1px solid #2a2a2a;">
                    @if($rel->image)
                        <img src="{{ $rel->image }}" alt="{{ $rel->name }}" style="max-height:120px;max-width:120px;opacity:0.8;">
                    @else
                        <span style="color:#525252;font-family:'IBM Plex Mono',monospace;font-size:2rem;">◆</span>
                    @endif
                </div>
                <h3 class="font-semibold text-sm" style="color:#f5f5f5;">{{ $rel->name }}</h3>
                <p class="text-sm font-bold mt-1" style="color:#a654b0;font-family:'IBM Plex Mono',monospace;">${{ $rel->priceDollars() }}</p>
            </a>
            @endforeach
        </div>
    </div>
    @endif
</div>
@endsection
