@extends('layouts.app')
@section('title', 'HOME')

@section('content')
<div class="max-w-7xl mx-auto px-4 py-12">
    <!-- Hero -->
    <div style="border:3px solid #a654b0;padding:48px;margin-bottom:48px;text-align:center;">
        <p class="text-sm mb-2" style="font-family:'IBM Plex Mono',monospace;color:#a654b0;">WELCOME TO</p>
        <h1 class="text-5xl md:text-7xl font-bold mb-4" style="font-family:'IBM Plex Mono',monospace;">
            NEOSHOP
        </h1>
        <p style="color:#a3a3a3;max-width:600px;margin:0 auto 32px;font-size:1.125rem;">
            Curated goods for the modern life. Bold design, honest prices, no bullshit.
        </p>
        <a href="{{ route('products.index') }}" class="btn btn-primary text-sm">
            BROWSE PRODUCTS →
        </a>
    </div>

    <!-- Featured Products -->
    @if($featuredProducts->count())
    <div class="mb-12">
        <h2 class="text-xl font-bold mb-6" style="font-family:'IBM Plex Mono',monospace;border-bottom:3px solid #a654b0;display:inline-block;padding-bottom:4px;">
            FEATURED
        </h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($featuredProducts as $product)
            <a href="{{ route('products.show', $product->slug) }}" class="card card-hover block hover:no-underline" style="text-decoration:none;">
                <div style="height:180px;display:flex;align-items:center;justify-content:center;background-color:#0a0a0a;margin-bottom:16px;border:1px solid #2a2a2a;">
                    @if($product->image)
                        <img src="{{ $product->image }}" alt="{{ $product->name }}" style="max-height:140px;max-width:140px;opacity:0.8;">
                    @else
                        <span style="color:#525252;font-family:'IBM Plex Mono',monospace;font-size:3rem;">◆</span>
                    @endif
                </div>
                <p style="color:#a3a3a3;font-size:0.75rem;font-family:'IBM Plex Mono',monospace;text-transform:uppercase;">{{ $product->category->name }}</p>
                <h3 class="font-semibold mb-2" style="color:#f5f5f5;">{{ $product->name }}</h3>
                <p class="text-lg font-bold" style="color:#a654b0;font-family:'IBM Plex Mono',monospace;">${{ $product->priceDollars() }}</p>
            </a>
            @endforeach
        </div>
    </div>
    @endif

    <!-- Categories -->
    <div class="mb-12">
        <h2 class="text-xl font-bold mb-6" style="font-family:'IBM Plex Mono',monospace;border-bottom:3px solid #a654b0;display:inline-block;padding-bottom:4px;">
            CATEGORIES
        </h2>
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4">
            @foreach($categories as $category)
            <a href="{{ route('products.index', ['category' => $category->slug]) }}"
               class="card card-hover text-center block hover:no-underline"
               style="text-decoration:none;padding:24px 16px;">
                <p class="font-bold text-sm" style="color:#f5f5f5;font-family:'IBM Plex Mono',monospace;">{{ $category->name }}</p>
                <p style="color:#a654b0;font-size:0.75rem;font-family:'IBM Plex Mono',monospace;">{{ $category->products_count }} items</p>
            </a>
            @endforeach
        </div>
    </div>

    <!-- Latest Products -->
    @if($latestProducts->count())
    <div>
        <h2 class="text-xl font-bold mb-6" style="font-family:'IBM Plex Mono',monospace;border-bottom:3px solid #a654b0;display:inline-block;padding-bottom:4px;">
            NEW ARRIVALS
        </h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($latestProducts as $product)
            <a href="{{ route('products.show', $product->slug) }}" class="card card-hover block hover:no-underline" style="text-decoration:none;">
                <div style="height:180px;display:flex;align-items:center;justify-content:center;background-color:#0a0a0a;margin-bottom:16px;border:1px solid #2a2a2a;">
                    @if($product->image)
                        <img src="{{ $product->image }}" alt="{{ $product->name }}" style="max-height:140px;max-width:140px;opacity:0.8;">
                    @else
                        <span style="color:#525252;font-family:'IBM Plex Mono',monospace;font-size:3rem;">◆</span>
                    @endif
                </div>
                <p style="color:#a3a3a3;font-size:0.75rem;font-family:'IBM Plex Mono',monospace;text-transform:uppercase;">{{ $product->category->name }}</p>
                <h3 class="font-semibold mb-2" style="color:#f5f5f5;">{{ $product->name }}</h3>
                <p class="text-lg font-bold" style="color:#a654b0;font-family:'IBM Plex Mono',monospace;">${{ $product->priceDollars() }}</p>
            </a>
            @endforeach
        </div>
    </div>
    @endif
</div>
@endsection
