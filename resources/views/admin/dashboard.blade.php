@extends('layouts.admin')
@section('title', 'Dashboard')

@section('content')
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <div class="card">
        <p class="text-sm mb-1" style="color:#a3a3a3;font-family:'IBM Plex Mono',monospace;">PRODUCTS</p>
        <p class="text-3xl font-bold" style="font-family:'IBM Plex Mono',monospace;color:#f5f5f5;">{{ $totalProducts }}</p>
    </div>
    <div class="card">
        <p class="text-sm mb-1" style="color:#a3a3a3;font-family:'IBM Plex Mono',monospace;">CATEGORIES</p>
        <p class="text-3xl font-bold" style="font-family:'IBM Plex Mono',monospace;color:#f5f5f5;">{{ $totalCategories }}</p>
    </div>
    <div class="card">
        <p class="text-sm mb-1" style="color:#a3a3a3;font-family:'IBM Plex Mono',monospace;">ORDERS</p>
        <p class="text-3xl font-bold" style="font-family:'IBM Plex Mono',monospace;color:#f5f5f5;">{{ $totalOrders }}</p>
    </div>
    <div class="card">
        <p class="text-sm mb-1" style="color:#a3a3a3;font-family:'IBM Plex Mono',monospace;">USERS</p>
        <p class="text-3xl font-bold" style="font-family:'IBM Plex Mono',monospace;color:#f5f5f5;">{{ $totalUsers }}</p>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <div class="card">
        <h3 class="font-bold text-sm mb-4" style="font-family:'IBM Plex Mono',monospace;color:#a654b0;">RECENT ORDERS</h3>
        @if($recentOrders->count())
        <table class="table-nb" style="margin:0 -1.5rem;width:calc(100% + 3rem);">
            <thead>
                <tr><th>ORDER</th><th>CUSTOMER</th><th>STATUS</th><th>TOTAL</th></tr>
            </thead>
            <tbody>
                @foreach($recentOrders as $order)
                <tr>
                    <td>
                        <a href="{{ route('admin.orders.show', $order) }}" style="color:#a654b0;font-family:'IBM Plex Mono',monospace;">
                            #{{ $order->order_number }}
                        </a>
                    </td>
                    <td>{{ $order->user->name }}</td>
                    <td>
                        @php $c = ['pending'=>'#737373','confirmed'=>'#22c55e','shipped'=>'#3b82f6','delivered'=>'#22c55e','cancelled'=>'#ef4444']; @endphp
                        <span class="badge" style="background-color:{{ $c[$order->status]??'#737373' }};border-color:{{ $c[$order->status]??'#737373' }};font-size:0.625rem;">
                            {{ $order->status }}
                        </span>
                    </td>
                    <td style="font-family:'IBM Plex Mono',monospace;">${{ $order->totalDollars() }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @else
            <p style="color:#a3a3a3;">No orders yet.</p>
        @endif
    </div>

    <div class="card">
        <h3 class="font-bold text-sm mb-4" style="font-family:'IBM Plex Mono',monospace;color:#a654b0;">QUICK ACTIONS</h3>
        <div class="space-y-3">
            <a href="{{ route('admin.products.create') }}" class="btn btn-primary w-full block text-center">+ ADD PRODUCT</a>
            <a href="{{ route('admin.categories.create') }}" class="btn btn-outline w-full block text-center">+ ADD CATEGORY</a>
            <a href="{{ route('admin.orders.index') }}" class="btn btn-outline w-full block text-center">VIEW ALL ORDERS</a>
        </div>
    </div>
</div>
@endsection
