@extends('layouts.site')

@section('title', $category->title)

@section('content')
<section class="container section">
    <a href="{{ route('categories.index') }}">← كل التصنيفات</a>

    <h1>{{ $category->title }}</h1>

    @if($category->description)
        <p>{{ $category->description }}</p>
    @endif

    <h2>منتجات هذا التصنيف</h2>

    @forelse($category->products as $product)
        <article class="product-card">
            @if($product->main_image)
                <img
                    src="{{ asset('storage/' . $product->main_image) }}"
                    alt="{{ $product->title }}"
                    width="160"
                >
            @endif

            <h3>{{ $product->title }}</h3>
            <p>{{ $product->price }}</p>
        </article>
    @empty
        <p>ما في منتجات بهذا التصنيف حاليًا.</p>
    @endforelse
</section>
@endsection