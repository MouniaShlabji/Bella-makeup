@extends('layouts.site')

@section('title', 'Add product | Bella Makeup')

@section('content')
    <div class="admin-heading">
        <div>
            <span class="admin-eyebrow">Store inventory</span>
            <h1>Add a product</h1>
            <p>Add the details, photos, and options for a new item.</p>
        </div>
    </div>

    <form class="admin-product-form" method="POST" action="{{ route('products.store') }}" enctype="multipart/form-data">
        @csrf
        @include('products._form')
        <div class="admin-form-actions">
            <button type="submit">Save product</button>
            <a class="admin-form-cancel" href="{{ route('products.index') }}">Cancel</a>
        </div>
    </form>
@endsection