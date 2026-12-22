@extends('layouts.site')

@section('title', 'Edit product | Bella Makeup')

@section('content')
    <div class="admin-heading">
        <div>
            <span class="admin-eyebrow">Store inventory</span>
            <h1>Edit product</h1>
            <p>Update the details, photos, and options for this item.</p>
        </div>
    </div>

    <form class="admin-product-form" method="POST" action="{{ route('products.update', $product) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        @include('products._form')
        <div class="admin-form-actions">
            <button type="submit">Save changes</button>
            <a class="admin-form-cancel" href="{{ route('products.index') }}">Cancel</a>
        </div>
    </form>
@endsection