@extends('layouts.admin')
@section('title', 'Create Product')

@section('content')
<div class="max-w-2xl">
    <form action="{{ route('admin.products.store') }}" method="POST" class="space-y-6">
        @csrf

        <div class="card space-y-4">
            <div>
                <label class="block text-sm mb-1" style="font-family:'IBM Plex Mono',monospace;color:#a3a3a3;">NAME *</label>
                <input type="text" name="name" value="{{ old('name') }}" class="input" required>
                @error('name')<p style="color:#ef4444;font-size:0.75rem;">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="block text-sm mb-1" style="font-family:'IBM Plex Mono',monospace;color:#a3a3a3;">DESCRIPTION *</label>
                <textarea name="description" rows="5" class="input" required>{{ old('description') }}</textarea>
                @error('description')<p style="color:#ef4444;font-size:0.75rem;">{{ $message }}</p>@enderror
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm mb-1" style="font-family:'IBM Plex Mono',monospace;color:#a3a3a3;">PRICE ($) *</label>
                    <input type="number" name="price" value="{{ old('price') }}" step="0.01" min="0.01" class="input" required>
                    @error('price')<p style="color:#ef4444;font-size:0.75rem;">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-sm mb-1" style="font-family:'IBM Plex Mono',monospace;color:#a3a3a3;">STOCK *</label>
                    <input type="number" name="stock" value="{{ old('stock', 0) }}" min="0" class="input" required>
                    @error('stock')<p style="color:#ef4444;font-size:0.75rem;">{{ $message }}</p>@enderror
                </div>
            </div>

            <div>
                <label class="block text-sm mb-1" style="font-family:'IBM Plex Mono',monospace;color:#a3a3a3;">CATEGORY *</label>
                <select name="category_id" class="input" required>
                    <option value="">Select category...</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                    @endforeach
                </select>
                @error('category_id')<p style="color:#ef4444;font-size:0.75rem;">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="block text-sm mb-1" style="font-family:'IBM Plex Mono',monospace;color:#a3a3a3;">IMAGE URL</label>
                <input type="text" name="image" value="{{ old('image') }}" class="input" placeholder="/images/products/example.svg">
            </div>

            <div class="flex gap-4">
                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" name="is_featured" value="1" {{ old('is_featured') ? 'checked' : '' }} style="accent-color:#a654b0;width:16px;height:16px;">
                    <span class="text-sm" style="font-family:'IBM Plex Mono',monospace;">FEATURED</span>
                </label>
                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }} style="accent-color:#a654b0;width:16px;height:16px;">
                    <span class="text-sm" style="font-family:'IBM Plex Mono',monospace;">ACTIVE</span>
                </label>
            </div>
        </div>

        <div class="flex gap-3">
            <button type="submit" class="btn btn-primary">CREATE PRODUCT</button>
            <a href="{{ route('admin.products.index') }}" class="btn btn-outline">CANCEL</a>
        </div>
    </form>
</div>
@endsection
