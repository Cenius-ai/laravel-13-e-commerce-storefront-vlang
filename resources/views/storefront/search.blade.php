@extends('layouts.app')
@section('title', 'SEARCH')

@section('content')
<div class="max-w-4xl mx-auto px-4 py-12">
    <h1 class="text-2xl font-bold mb-8" style="font-family:'IBM Plex Mono',monospace;border-bottom:3px solid #a654b0;display:inline-block;padding-bottom:4px;">
        SEARCH
    </h1>

    <form action="{{ route('search') }}" method="GET" class="flex gap-3 mb-8">
        <input type="text" name="q" placeholder="Search products..." value="{{ $search }}" class="input flex-1"
               style="font-family:'IBM Plex Mono',monospace;font-size:1.125rem;padding:16px;" autofocus>
        <button type="submit" class="btn btn-primary">SEARCH</button>
    </form>

    @if(strlen($search) >= 2)
        @if($products->count())
            <p class="text-sm mb-6" style="color:#a3a3a3;font-family:'IBM Plex Mono',monospace;">
                FOUND {{ $products->total() }} RESULT(S) FOR "{{ $search }}"
            </p>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($products as $product)
                <a href="{{ route('products.show', $product->slug) }}" class="card card-hover block hover:no-underline" style="text-decoration:none;">
                    <div style="height:180px;display:flex;align-items:center;justify-content:center;background-color:#0a0a0a;margin-bottom:12px;border:1px solid #2a2a2a;">
                        @if($product->image)
                            <img src="{{ $product->image }}" alt="{{ $product->name }}" style="max-height:140px;max-width:140px;opacity:0.8;">
                        @else
                            <span style="color:#525252;font-family:'IBM Plex Mono',monospace;font-size:3rem;">◆</span>
                        @endif
                    </div>
                    <p style="color:#a3a3a3;font-size:0.75rem;font-family:'IBM Plex Mono',monospace;text-transform:uppercase;">{{ $product->category->name }}</p>
                    <h3 class="font-semibold" style="color:#f5f5f5;">{{ $product->name }}</h3>
                    <p class="font-bold mt-1" style="color:#a654b0;font-family:'IBM Plex Mono',monospace;">${{ $product->priceDollars() }}</p>
                </a>
                @endforeach
            </div>
            <div class="mt-8">
                {{ $products->links() }}
            </div>
        @else
            <div class="card text-center py-12">
                <p style="font-family:'IBM Plex Mono',monospace;color:#a3a3a3;font-size:1.125rem;">NO RESULTS FOUND FOR "{{ $search }}"</p>
                <a href="{{ route('products.index') }}" class="btn btn-outline btn-sm mt-4">BROWSE ALL PRODUCTS</a>
            </div>
        @endif
    @elseif(strlen($search) > 0)
        <div class="card text-center py-12">
            <p style="font-family:'IBM Plex Mono',monospace;color:#a3a3a3;">ENTER AT LEAST 2 CHARACTERS TO SEARCH</p>
        </div>
    @endif
</div>
@endsection
