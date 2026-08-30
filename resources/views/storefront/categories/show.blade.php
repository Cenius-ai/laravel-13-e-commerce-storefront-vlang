@extends('layouts.app')
@section('title', strtoupper($category->name))

@section('content')
<div class="max-w-7xl mx-auto px-4 py-12">
    <div class="flex flex-col md:flex-row gap-8">
        <!-- Sidebar -->
        <aside style="width:100%;max-width:220px;flex-shrink:0;">
            <div class="card mb-6">
                <h3 class="font-bold text-sm mb-4" style="font-family:'IBM Plex Mono',monospace;">CATEGORIES</h3>
                <div class="space-y-2">
                    <a href="{{ route('products.index') }}" class="block text-sm hover:no-underline"
                       style="color:#a3a3a3;font-family:'IBM Plex Mono',monospace;">
                        ALL
                    </a>
                    @foreach($categories as $cat)
                    <a href="{{ route('categories.show', $cat->slug) }}" class="block text-sm hover:no-underline"
                       style="color:{{ $cat->slug === $category->slug ? '#a654b0' : '#a3a3a3' }};font-family:'IBM Plex Mono',monospace;">
                        {{ $cat->name }}
                    </a>
                    @endforeach
                </div>
            </div>
        </aside>

        <!-- Products -->
        <div class="flex-1">
            <div class="mb-6">
                <p class="text-sm" style="color:#a3a3a3;font-family:'IBM Plex Mono',monospace;">BROWSING</p>
                <h1 class="text-2xl font-bold" style="font-family:'IBM Plex Mono',monospace;border-bottom:3px solid #a654b0;display:inline-block;padding-bottom:4px;">
                    {{ $category->name }}
                </h1>
                @if($category->description)
                    <p class="mt-3 text-sm" style="color:#a3a3a3;">{{ $category->description }}</p>
                @endif
            </div>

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
                <p class="text-lg" style="color:#a3a3a3;font-family:'IBM Plex Mono',monospace;">NO PRODUCTS IN THIS CATEGORY</p>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
