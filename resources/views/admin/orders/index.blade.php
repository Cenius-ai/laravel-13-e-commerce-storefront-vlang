@extends('layouts.admin')
@section('title', 'Orders')

@section('content')
<div class="mb-4">
    <form action="{{ route('admin.orders.index') }}" method="GET" class="flex gap-3">
        <select name="status" class="input" style="max-width:200px;">
            <option value="">All Statuses</option>
            @foreach(['pending','confirmed','shipped','delivered','cancelled'] as $s)
                <option value="{{ $s }}" {{ request('status') === $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
            @endforeach
        </select>
        <button type="submit" class="btn btn-outline btn-sm">FILTER</button>
        @if(request('status'))
            <a href="{{ route('admin.orders.index') }}" class="btn btn-outline btn-sm">CLEAR</a>
        @endif
    </form>
</div>

<div class="card p-0" style="overflow:hidden;">
    <table class="table-nb" style="margin:0;">
        <thead>
            <tr>
                <th>ORDER #</th>
                <th>CUSTOMER</th>
                <th>DATE</th>
                <th>STATUS</th>
                <th>PAYMENT</th>
                <th>TOTAL</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @foreach($orders as $order)
            <tr>
                <td style="font-family:'IBM Plex Mono',monospace;">
                    <a href="{{ route('admin.orders.show', $order) }}" style="color:#a654b0;">#{{ $order->order_number }}</a>
                </td>
                <td>{{ $order->user->name }}</td>
                <td style="color:#a3a3a3;font-size:0.875rem;">{{ $order->created_at->format('M d, Y') }}</td>
                <td>
                    @php $colors = ['pending'=>'#737373','confirmed'=>'#22c55e','shipped'=>'#3b82f6','delivered'=>'#22c55e','cancelled'=>'#ef4444']; @endphp
                    <span class="badge" style="background-color:{{ $colors[$order->status]??'#737373' }};border-color:{{ $colors[$order->status]??'#737373' }};font-size:0.625rem;">
                        {{ $order->status }}
                    </span>
                </td>
                <td style="font-size:0.875rem;">{{ $order->payment_status }}</td>
                <td style="font-family:'IBM Plex Mono',monospace;color:#a654b0;">${{ $order->totalDollars() }}</td>
                <td>
                    <a href="{{ route('admin.orders.show', $order) }}" class="btn btn-outline btn-sm">VIEW</a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
<div class="mt-4">
    {{ $orders->links() }}
</div>
@endsection
