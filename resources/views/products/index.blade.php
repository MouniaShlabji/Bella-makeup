@extends('layouts.site')

@section('content')
    <div class="admin-heading">
        <div>
            <span class="admin-eyebrow">Store inventory</span>
            <h1>Products</h1>
            <p>Review and manage the products in your store.</p>
        </div>
        <a class="admin-action" href="{{ route('products.create') }}">Add product</a>
    </div>

    @if(session('success'))
        <p class="admin-alert" role="status">{{ session('success') }}</p>
    @endif

    <div class="admin-table-wrap">
        <table>
            <thead>
                <tr><th>#</th><th>Image</th><th>Title</th><th>Category</th><th>Price</th><th>Short Description</th><th>Tags</th><th>Actions</th></tr>
            </thead>
            <tbody>
                @forelse($products as $product)
                    <tr>
                        <td>{{ $product->id }}</td>
                        <td>
                            @if($product->main_image)
                                <img src="{{ asset('storage/' . $product->main_image) }}" alt="{{ $product->title }}">
                            @else
                                <span class="admin-muted">No image</span>
                            @endif
                        </td>
                        <td class="admin-item-title">{{ $product->title }}</td>
                        <td>{{ $product->category->title }}</td>
                        <td>{{ number_format($product->price, 2) }} $</td>
                        <td>{{ $product->short_description }}</td>
                        <td>{{ $product->tags->pluck('title')->join(', ') ?: '—' }}</td>
                        <td class="admin-actions">
                            <a href="{{ route('products.edit', $product) }}">Edit</a>
                            <form action="{{ route('products.destroy', $product) }}" method="POST"
                                  onsubmit="return confirm('Delete this product?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td class="admin-empty" colspan="8">No products yet. Add your first product to get started.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection