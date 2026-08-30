@extends('layouts.admin')
@section('title', 'Edit Product')

@section('content')
<div class="max-w-2xl">
    <form action="{{ route('admin.products.update', $product) }}" method="POST" class="space-y-6">
        @csrf @method('PUT')

        <div class="card space-y-4">
            <div>
                <label class="block text-sm mb-1" style="font-family:'IBM Plex Mono',monospace;color:#a3a3a3;">NAME *</label>
                <input type="text" name="name" value="{{ old('name', $product->name) }}" class="input" required>
                @error('name')<p style="color:#ef4444;font-size:0.75rem;">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="block text-sm mb-1" style="font-family:'IBM Plex Mono',monospace;color:#a3a3a3;">DESCRIPTION *</label>
                <textarea name="description" rows="5" class="input" required>{{ old('description', $product->description) }}</textarea>
                @error('description')<p style="color:#ef4444;font-size:0.75rem;">{{ $message }}</p>@enderror
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm mb-1" style="font-family:'IBM Plex Mono',monospace;color:#a3a3a3;">PRICE ($) *</label>
                    <input type="number" name="price" value="{{ old('price', $product->price / 100) }}" step="0.01" min="0.01" class="input" required>
                    @error('price')<p style="color:#ef4444;font-size:0.75rem;">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-sm mb-1" style="font-family:'IBM Plex Mono',monospace;color:#a3a3a3;">STOCK *</label>
                    <input type="number" name="stock" value="{{ old('stock', $product->stock) }}" min="0" class="input" required>
                    @error('stock')<p style="color:#ef4444;font-size:0.75rem;">{{ $message }}</p>@enderror
                </div>
            </div>

            <div>
                <label class="block text-sm mb-1" style="font-family:'IBM Plex Mono',monospace;color:#a3a3a3;">CATEGORY *</label>
                <select name="category_id" class="input" required>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ old('category_id', $product->category_id) == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                    @endforeach
                </select>
                @error('category_id')<p style="color:#ef4444;font-size:0.75rem;">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="block text-sm mb-1" style="font-family:'IBM Plex Mono',monospace;color:#a3a3a3;">IMAGE URL</label>
                <input type="text" name="image" value="{{ old('image', $product->image) }}" class="input">
            </div>

            <div class="flex gap-4">
                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" name="is_featured" value="1" {{ old('is_featured', $product->is_featured) ? 'checked' : '' }} style="accent-color:#a654b0;width:16px;height:16px;">
                    <span class="text-sm" style="font-family:'IBM Plex Mono',monospace;">FEATURED</span>
                </label>
                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', $product->is_active) ? 'checked' : '' }} style="accent-color:#a654b0;width:16px;height:16px;">
                    <span class="text-sm" style="font-family:'IBM Plex Mono',monospace;">ACTIVE</span>
                </label>
            </div>
        </div>

        <div class="flex gap-3">
            <button type="submit" class="btn btn-primary">UPDATE PRODUCT</button>
            <a href="{{ route('admin.products.index') }}" class="btn btn-outline">CANCEL</a>
        </div>
    </form>
</div>
@endsection
