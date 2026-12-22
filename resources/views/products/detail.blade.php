@extends('layouts.site')

@section('title', $product->title . ' | Bella Makeup')

@section('content')
  @php
    $gallery = collect([$product->main_image])
      ->filter()
      ->merge($product->getRelation('images')->pluck('image'))
      ->unique()
      ->values();
  @endphp

  <section class="product-detail container">
    <nav class="product-breadcrumb" aria-label="Breadcrumb">
      <a href="{{ route('home') }}">Home</a>
      <span aria-hidden="true">/</span>
      <a href="{{ route('shop') }}">Shop</a>
      @if($product->category)
        <span aria-hidden="true">/</span>
        <a href="{{ route('category', $product->category->slug) }}">{{ $product->category->title }}</a>
      @endif
      <span aria-hidden="true">/</span>
      <span aria-current="page">{{ $product->title }}</span>
    </nav>

    <div class="product-detail-grid">
      <div class="product-gallery">
        <div class="product-gallery-main">
          <img
            src="{{ $gallery->isNotEmpty() ? asset('storage/' . $gallery->first()) : asset('images/makeup_product.jpg') }}"
            alt="{{ $product->title }}"
          >
          @if($product->is_feature)
            <span class="product-detail-badge">Bella favorite</span>
          @endif
        </div>

        @if($gallery->count() > 1)
          <div class="product-gallery-thumbnails" role="group" aria-label="Choose a product image">
            @foreach($gallery as $image)
              <button
                type="button"
                class="product-gallery-thumbnail"
                data-image-url="{{ asset('storage/' . $image) }}"
                data-image-alt="{{ $product->title }} - image {{ $loop->iteration }}"
                aria-label="Show product image {{ $loop->iteration }}"
                aria-pressed="{{ $loop->first ? 'true' : 'false' }}"
              >
                <img src="{{ asset('storage/' . $image) }}" alt="" loading="lazy">
              </button>
            @endforeach
          </div>
        @endif
      </div>

      <div class="product-detail-info">
        @if($product->category)
          <a class="eyebrow product-detail-category" href="{{ route('category', $product->category->slug) }}">{{ $product->category->title }}</a>
        @endif
        <h1>{{ $product->title }}</h1>

        @if($product->short_description)
          <p class="product-detail-summary">{{ $product->short_description }}</p>
        @endif

        <p class="product-detail-price">${{ number_format((float) $product->price, 2) }}</p>

        @if($product->color || $product->tags->isNotEmpty())
          <div class="product-detail-options">
            <h2>Details</h2>
            @if($product->color)
              <div class="product-detail-color">
                <span class="swatch-dot" style="background-color: {{ $product->color }}" aria-hidden="true"></span>
                <span>Product color</span>
              </div>
            @endif
            @if($product->tags->isNotEmpty())
              <div class="product-detail-tags">
                @foreach($product->tags as $tag)
                  @if($tag->type === 'color' && $tag->color)
                    <span class="product-detail-color-tag" title="{{ $tag->title }}">
                      <span class="swatch-dot" style="background-color: {{ $tag->color }}" aria-hidden="true"></span>
                      {{ $tag->title }}
                    </span>
                  @else
                    <span class="product-detail-tag">{{ $tag->title }}</span>
                  @endif
                @endforeach
              </div>
            @endif
          </div>
        @endif

        @if($product->description)
          <div class="product-detail-description">
            <h2>About this product</h2>
            <p>{{ $product->description }}</p>
          </div>
        @endif

        <a href="{{ route('shop') }}" class="btn product-detail-cta">Continue exploring</a>
        <p class="product-detail-note"><span aria-hidden="true">✳</span> Thoughtful essentials, chosen with care.</p>
      </div>
    </div>
  </section>

  @if($gallery->count() > 1)
    <script>
      document.querySelectorAll('.product-gallery-thumbnail').forEach((thumbnail) => {
        thumbnail.addEventListener('click', () => {
          const gallery = thumbnail.closest('.product-gallery');
          const preview = gallery.querySelector('.product-gallery-main img');

          preview.src = thumbnail.dataset.imageUrl;
          preview.alt = thumbnail.dataset.imageAlt;

          gallery.querySelectorAll('.product-gallery-thumbnail').forEach((item) => {
            item.setAttribute('aria-pressed', String(item === thumbnail));
          });
        });
      });
    </script>
  @endif

  @if($relatedProducts->isNotEmpty())
    <section class="product-related section">
      <div class="container">
        <div class="product-related-heading">
          <div>
            <span class="eyebrow">The Bella edit</span>
            <h2>You may also love</h2>
          </div>
          @if($product->category)
            <a href="{{ route('category', $product->category->slug) }}" class="home-text-link">Shop {{ $product->category->title }} <span aria-hidden="true">→</span></a>
          @endif
        </div>

        <div class="product-grid">
          @foreach($relatedProducts as $relatedProduct)
            <article class="product-card">
              <a href="{{ route('products.show', ['product' => $relatedProduct->slug]) }}" class="thumb product-card-link" aria-label="View {{ $relatedProduct->title }}">
                @if($relatedProduct->main_image)
                  <img src="{{ asset('storage/' . $relatedProduct->main_image) }}" alt="{{ $relatedProduct->title }}" loading="lazy">
                @else
                  <img src="{{ asset('images/makeup_product.jpg') }}" alt="{{ $relatedProduct->title }}" loading="lazy">
                @endif
              </a>
              <div class="body">
                @if($relatedProduct->category)
                  <span class="cat">{{ $relatedProduct->category->title }}</span>
                @endif
                <h3><a href="{{ route('products.show', ['product' => $relatedProduct->slug]) }}">{{ $relatedProduct->title }}</a></h3>
                <p class="desc">{{ $relatedProduct->short_description ?: \Illuminate\Support\Str::limit(strip_tags($relatedProduct->description), 90) }}</p>
                <div class="row">
                  <span class="price">${{ number_format((float) $relatedProduct->price, 2) }}</span>
                  <a href="{{ route('products.show', ['product' => $relatedProduct->slug]) }}" class="home-product-link">Discover <span aria-hidden="true">→</span></a>
                </div>
              </div>
            </article>
          @endforeach
        </div>
      </div>
    </section>
  @endif
@endsection