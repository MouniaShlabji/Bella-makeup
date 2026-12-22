@extends('layouts.site')

@section('content')
    <div class="admin-heading">
        <div>
            <span class="admin-eyebrow">Store organization</span>
            <h1>Categories</h1>
            <p>Group products so customers can browse your store with ease.</p>
        </div>
        <a class="admin-action" href="{{ route('categories.create') }}">Add category</a>
    </div>

    @if(session('success'))
        <p class="admin-alert" role="status">{{ session('success') }}</p>
    @endif

    <div class="admin-table-wrap">
        <table>
            <thead>
                <tr><th>#</th><th>Image</th><th>Title</th><th>Slug</th><th>Actions</th></tr>
            </thead>
            <tbody>
                @forelse($categories as $category)
                    <tr>
                        <td>{{ $category->id }}</td>
                        <td>
                            @if($category->image)
                                <img src="{{ asset('storage/' . $category->image) }}" alt="{{ $category->title }}">
                            @else
                                <span class="admin-muted">No image</span>
                            @endif
                        </td>
                        <td class="admin-item-title">{{ $category->title }}</td>
                        <td>{{ $category->slug }}</td>
                        <td class="admin-actions">
                            <a href="{{ route('categories.edit', $category) }}">Edit</a>
                            <form action="{{ route('categories.destroy', $category) }}" method="POST"
                                  onsubmit="return confirm('Delete this category?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td class="admin-empty" colspan="5">No categories yet. Add a category to organize your products.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection