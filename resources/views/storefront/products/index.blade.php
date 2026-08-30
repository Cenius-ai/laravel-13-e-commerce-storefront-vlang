@extends('layouts.app')
@section('title', 'PRODUCTS')

@section('content')
<div class="max-w-7xl mx-auto px-4 py-12">
    <div class="flex flex-col md:flex-row gap-8">
        <!-- Sidebar filters -->
        <aside style="width:100%;max-width:220px;flex-shrink:0;">
            <div class="card mb-6">
                <h3 class="font-bold text-sm mb-4" style="font-family:'IBM Plex Mono',monospace;">CATEGORIES</h3>
                <div class="space-y-2">
                    <a href="{{ route('products.index', request()->except('category')) }}" class="block text-sm hover:no-underline"
                       style="color:{{ !request('category') ? '#a654b0' : '#a3a3a3' }};font-family:'IBM Plex Mono',monospace;">
                        ALL
                    </a>
                    @foreach($categories as $cat)
                    <a href="{{ route('products.index', ['category' => $cat->slug] + request()->except('page')) }}" class="block text-sm hover:no-underline"
                       style="color:{{ request('category') === $cat->slug ? '#a654b0' : '#a3a3a3' }};font-family:'IBM Plex Mono',monospace;">
                        {{ $cat->name }}
                    </a>
                    @endforeach
                </div>
            </div>

            <div class="card">
                <h3 class="font-bold text-sm mb-4" style="font-family:'IBM Plex Mono',monospace;">SORT BY</h3>
                <div class="space-y-2">
                    @foreach([
                        'latest' => 'Latest',
                        'price_asc' => 'Price: Low→High',
                        'price_desc' => 'Price: High→Low',
                        'name' => 'Name: A→Z',
                    ] as $val => $label)
                    <a href="{{ route('products.index', ['sort' => $val] + request()->except('page')) }}" class="block text-sm hover:no-underline"
                       style="color:{{ request('sort', 'latest') === $val ? '#a654b0' : '#a3a3a3' }};font-family:'IBM Plex Mono',monospace;">
                        {{ $label }}
                    </a>
                    @endforeach
                </div>
            </div>
        </aside>

        <!-- Product grid -->
        <div class="flex-1">
            <!-- Search bar -->
            <form action="{{ route('products.index') }}" method="GET" class="mb-8 flex gap-3">
                <input type="text" name="search" placeholder="Search products..." value="{{ request('search') }}" class="input flex-1"
                       style="font-family:'IBM Plex Mono',monospace;">
                <button type="submit" class="btn btn-primary btn-sm">SEARCH</button>
                @if(request('search') || request('category') || request('sort'))
                    <a href="{{ route('products.index') }}" class="btn btn-outline btn-sm">CLEAR</a>
                @endif
            </form>

            @if($products->count())
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($products as $product)
                <div class="card card-hover flex flex-col">
                    <a href="{{ route('products.show', $product->slug) }}" class="block hover:no-underline" style="text-decoration:none;">
                        <div style="height:200px;display:flex;align-items:center;justify-content:center;background-color:#0a0a0a;margin-bottom:16px;border:1px solid #2a2a2a;">
                            @if($product->image)
                                <img src="{{ $product->image }}" alt="{{ $product->name }}" style="max-height:160px;max-width:160px;opacity:0.8;">
                            @else
                                <span style="color:#525252;font-family:'IBM Plex Mono',monospace;font-size:3rem;">◆</span>
                            @endif
                        </div>
                        <p style="color:#a3a3a3;font-size:0.75rem;font-family:'IBM Plex Mono',monospace;text-transform:uppercase;">{{ $product->category->name }}</p>
                        <h3 class="font-semibold mb-1" style="color:#f5f5f5;">{{ $product->name }}</h3>
                    </a>
                    <div class="flex items-center justify-between mt-auto pt-4" style="border-top:1px solid #2a2a2a;">
                        <p class="text-lg font-bold" style="color:#a654b0;font-family:'IBM Plex Mono',monospace;">${{ $product->priceDollars() }}</p>
                        <form action="{{ route('cart.add') }}" method="POST">
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $product->id }}">
                            <button type="submit" class="btn btn-primary btn-sm" {{ $product->stock <= 0 ? 'disabled' : '' }}>
                                {{ $product->stock > 0 ? '+ CART' : 'SOLD OUT' }}
                            </button>
                        </form>
                    </div>
                </div>
                @endforeach
            </div>
            <div class="mt-8">
                {{ $products->links() }}
            </div>
            @else
            <div class="card text-center py-16">
                <p class="text-lg" style="color:#a3a3a3;font-family:'IBM Plex Mono',monospace;">NO PRODUCTS FOUND</p>
                <a href="{{ route('products.index') }}" class="btn btn-outline btn-sm mt-4">CLEAR FILTERS</a>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
