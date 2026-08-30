@extends('layouts.admin')
@section('title', 'Products')

@section('content')
<div class="mb-4 flex justify-between items-center">
    <p style="color:#a3a3a3;font-family:'IBM Plex Mono',monospace;font-size:0.875rem;">
        {{ $products->total() }} product(s)
    </p>
    <a href="{{ route('admin.products.create') }}" class="btn btn-primary btn-sm">+ NEW PRODUCT</a>
</div>

<div class="card p-0" style="overflow:hidden;">
    <table class="table-nb" style="margin:0;">
        <thead>
            <tr>
                <th>NAME</th>
                <th>CATEGORY</th>
                <th>PRICE</th>
                <th>STOCK</th>
                <th>FEATURED</th>
                <th>ACTIONS</th>
            </tr>
        </thead>
        <tbody>
            @foreach($products as $product)
            <tr>
                <td>
                    <a href="{{ route('products.show', $product->slug) }}" target="_blank" style="color:#f5f5f5;">
                        {{ $product->name }}
                    </a>
                </td>
                <td style="color:#a3a3a3;">{{ $product->category->name }}</td>
                <td style="font-family:'IBM Plex Mono',monospace;color:#a654b0;">${{ $product->priceDollars() }}</td>
                <td>{{ $product->stock }}</td>
                <td>
                    @if($product->is_featured)
                        <span style="color:#a654b0;">★</span>
                    @else
                        <span style="color:#525252;">—</span>
                    @endif
                </td>
                <td>
                    <div class="flex gap-2">
                        <a href="{{ route('admin.products.edit', $product) }}" class="btn btn-outline btn-sm">EDIT</a>
                        <form action="{{ route('admin.products.destroy', $product) }}" method="POST" onsubmit="return confirm('Delete this product?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">DEL</button>
                        </form>
                    </div>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
<div class="mt-4">
    {{ $products->links() }}
</div>
@endsection
