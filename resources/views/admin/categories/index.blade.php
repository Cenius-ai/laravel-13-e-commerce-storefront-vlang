@extends('layouts.admin')
@section('title', 'Categories')

@section('content')
<div class="mb-4 flex justify-between items-center">
    <p style="color:#a3a3a3;font-family:'IBM Plex Mono',monospace;font-size:0.875rem;">
        {{ $categories->total() }} categorie(s)
    </p>
    <a href="{{ route('admin.categories.create') }}" class="btn btn-primary btn-sm">+ NEW CATEGORY</a>
</div>

<div class="card p-0" style="overflow:hidden;">
    <table class="table-nb" style="margin:0;">
        <thead>
            <tr><th>NAME</th><th>SLUG</th><th>PRODUCTS</th><th>ACTIONS</th></tr>
        </thead>
        <tbody>
            @foreach($categories as $cat)
            <tr>
                <td style="color:#f5f5f5;font-weight:600;">{{ $cat->name }}</td>
                <td style="font-family:'IBM Plex Mono',monospace;color:#a3a3a3;">{{ $cat->slug }}</td>
                <td>{{ $cat->products_count }}</td>
                <td>
                    <div class="flex gap-2">
                        <a href="{{ route('admin.categories.edit', $cat) }}" class="btn btn-outline btn-sm">EDIT</a>
                        <form action="{{ route('admin.categories.destroy', $cat) }}" method="POST" onsubmit="return confirm('Delete this category?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm" {{ $cat->products_count > 0 ? 'disabled' : '' }}>DEL</button>
                        </form>
                    </div>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
<div class="mt-4">
    {{ $categories->links() }}
</div>
@endsection
