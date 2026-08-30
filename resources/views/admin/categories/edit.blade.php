@extends('layouts.admin')
@section('title', 'Edit Category')

@section('content')
<div class="max-w-2xl">
    <form action="{{ route('admin.categories.update', $category) }}" method="POST" class="space-y-6">
        @csrf @method('PUT')
        <div class="card space-y-4">
            <div>
                <label class="block text-sm mb-1" style="font-family:'IBM Plex Mono',monospace;color:#a3a3a3;">NAME *</label>
                <input type="text" name="name" value="{{ old('name', $category->name) }}" class="input" required>
                @error('name')<p style="color:#ef4444;font-size:0.75rem;">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="block text-sm mb-1" style="font-family:'IBM Plex Mono',monospace;color:#a3a3a3;">DESCRIPTION</label>
                <textarea name="description" rows="3" class="input">{{ old('description', $category->description) }}</textarea>
            </div>
            <div>
                <label class="block text-sm mb-1" style="font-family:'IBM Plex Mono',monospace;color:#a3a3a3;">IMAGE URL</label>
                <input type="text" name="image" value="{{ old('image', $category->image) }}" class="input">
            </div>
        </div>
        <div class="flex gap-3">
            <button type="submit" class="btn btn-primary">UPDATE CATEGORY</button>
            <a href="{{ route('admin.categories.index') }}" class="btn btn-outline">CANCEL</a>
        </div>
    </form>
</div>
@endsection
