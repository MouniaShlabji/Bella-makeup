@extends('layouts.site')

@section('title', $category->title . ' | Bella Makeup')

@section('content')

<h1 style="text-align:center;margin-top:40px">{{ $category->title }}</h1>

<div class="shop-layout">

  <aside class="shop-sidebar">
    <h4>Filter</h4>
    @include('site._filters', [
      'baseUrl' => route('category', $category),
      'activeTag' => $activeTag,
      'activeMinPrice' => $activeMinPrice,
      'activeMaxPrice' => $activeMaxPrice,
    ])
  </aside>

  <div class="shop-main">
    <div class="product-grid">

      @forelse($products as $product)
        <article class="product-card">

          <a href="{{ route('products.show', ['product' => $product->slug]) }}" class="thumb product-card-link" aria-label="View {{ $product->title }}">
            @if($product->main_image)
              <img src="{{ asset('storage/' . $product->main_image) }}" alt="{{ $product->title }}">
            @endif
          </a>

          <div class="body">
            <span class="cat">{{ $product->category->title ?? '' }}</span>
            <h3><a href="{{ route('products.show', ['product' => $product->slug]) }}">{{ $product->title }}</a></h3>
            <p class="desc">{{ $product->short_description ?: \Illuminate\Support\Str::limit(strip_tags($product->description), 90) }}</p>
@if($product->color)
  <div class="tag-list">
    <span class="swatch-dot" style="background: {{ $product->color }}"></span>
  </div>
@endif
            @if($product->tags->count())
              <div class="tag-list">
                @foreach($product->tags as $tag)
                  @if($tag->type === 'color' && $tag->color)
                    <span class="swatch-dot" style="background: {{ $tag->color }}" title="{{ $tag->title }}"></span>
                  @else
                    <span class="tag">{{ $tag->title }}</span>
                  @endif
                @endforeach
              </div>
            @endif

            <div class="row">
              <span class="price">${{ $product->price }}</span>
              <form action="{{ route('cart.store', $product) }}" method="POST">
                @csrf
                <button type="submit" class="plus-btn" title="Add to cart">+</button>
              </form>
            </div>
          </div>

        </article>
      @empty
        <p>No products in this category yet.</p>
      @endforelse

    </div>
  </div>

</div>

@endsection