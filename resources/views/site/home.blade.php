@extends('layouts.site')

@section('title', 'Bella Makeup | Beauty, gently made')

@section('content')
  <section class="home-hero">
    <div class="container home-hero-inner">
      <div class="home-hero-copy">
        <span class="eyebrow">Natural · Elegant · Yours</span>
        <p class="home-hero-kicker">A little ritual, a lovely feeling</p>
        <h1>Beauty,<br><em>gently</em> made.</h1>
        <p class="home-hero-description">
          Thoughtful essentials and soft, wearable shades to make every day feel a little more beautiful.
        </p>
        <div class="home-hero-actions">
          <a href="{{ route('shop') }}" class="btn">Explore the collection</a>
          <a href="#categories" class="home-text-link">Find your favorites <span aria-hidden="true">↓</span></a>
        </div>
        <div class="home-proof">
          <span class="home-proof-mark" aria-hidden="true">✳</span>
          <p><strong>Made for your everyday</strong><br>Feel-good beauty, chosen with care.</p>
        </div>
      </div>

      <div class="home-hero-visual">
        <div class="home-hero-image">
          <img
            src="{{ asset('images/Makeup_products_arranged_on_slabs_51fcf369_2K.jpg') }}"
            alt="Bella Makeup products arranged in a warm, natural setting"
          >
        </div>
        <div class="home-hero-note">
          <span class="home-note-flower" aria-hidden="true">✳</span>
          <span>Find your<br><strong>soft glow</strong></span>
        </div>
        <span class="home-hero-caption">YOUR BEAUTY, YOUR WAY</span>
      </div>
    </div>
  </section>

  <section class="home-categories section" id="categories">
    <div class="container">
      <div class="home-section-heading">
        <div>
          <span class="eyebrow">The Bella edit</span>
          <h2>Find your feel-good favorite</h2>
        </div>
        <a href="{{ route('shop') }}" class="home-text-link">Shop everything <span aria-hidden="true">→</span></a>
      </div>

      <div class="home-category-grid">
        @forelse($categories as $category)
          <a href="{{ route('category', $category->slug) }}" class="home-category-card">
            <div class="home-category-image">
              @if($category->image)
                <img src="{{ asset('storage/' . $category->image) }}" alt="{{ $category->title }}" loading="lazy">
              @else
                <span class="home-category-initial" aria-hidden="true">{{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($category->title, 0, 1)) }}</span>
              @endif
              <span class="home-category-arrow" aria-hidden="true">↗</span>
            </div>
            <span class="home-category-title">{{ $category->title }}</span>
          </a>
        @empty
          <p class="home-empty-state">Our collection is being curated. Check back soon.</p>
        @endforelse
      </div>
    </div>
  </section>

  <section class="home-featured section">
    <div class="container">
      <div class="home-section-heading">
        <div>
          <span class="eyebrow">Picked for you</span>
          <h2>Little things, lovely details</h2>
          <p>Meet the pieces we keep reaching for.</p>
        </div>
        <a href="{{ route('shop') }}" class="home-text-link">Discover all products <span aria-hidden="true">→</span></a>
      </div>

      <div class="product-grid">
        @forelse($featuredProducts as $product)
          <article class="product-card home-product-card">
            <a href="{{ route('products.show', ['product' => $product->slug]) }}" class="thumb product-card-link" aria-label="View {{ $product->title }}">
              @if($product->main_image)
                <img src="{{ asset('storage/' . $product->main_image) }}" alt="{{ $product->title }}" loading="lazy">
              @else
                <span class="home-product-placeholder" aria-hidden="true">{{ $product->title }}</span>
              @endif
              <span class="home-product-label">Bella favorite</span>
            </a>
            <div class="body">
              <span class="cat">{{ $product->category->title ?? 'Bella Makeup' }}</span>
              <h3><a href="{{ route('products.show', ['product' => $product->slug]) }}">{{ $product->title }}</a></h3>
              <p class="desc">{{ $product->short_description ?: \Illuminate\Support\Str::limit(strip_tags($product->description), 90) }}</p>
              <div class="row">
                <span class="price">${{ number_format((float) $product->price, 2) }}</span>
                <a href="{{ route('products.show', ['product' => $product->slug]) }}" class="home-product-link">Discover <span aria-hidden="true">→</span></a>
              </div>
            </div>
          </article>
        @empty
          <p class="home-empty-state">New favorites are on their way. In the meantime, explore the full collection.</p>
        @endforelse
      </div>
    </div>
  </section>

  <section class="home-invitation">
    <div class="container home-invitation-inner">
      <span class="eyebrow">A softer kind of beauty</span>
      <h2>Your everyday, with a little more glow.</h2>
      <a href="{{ route('shop') }}" class="btn outline">Meet your new favorites</a>
    </div>
  </section>
@endsection
