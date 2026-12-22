@extends('layouts.site')

@section('title', 'Your Cart | Bella Makeup')

@section('content')
<section class="cart-page container">
    <div class="cart-heading">
        <div>
            <span class="eyebrow">Your selection</span>
            <h1>Your beauty bag</h1>
            <p>A little beauty, picked just for you.</p>
        </div>

        @if($cartItems->isNotEmpty())
            <a href="{{ route('shop') }}" class="cart-continue">Continue shopping <span aria-hidden="true">&rarr;</span></a>
        @endif
    </div>

    @if($cartItems->isEmpty())
        <div class="cart-empty">
            <div class="cart-empty-icon" aria-hidden="true">
                <svg viewBox="0 0 48 48" fill="none">
                    <path d="M12 17h24l2 24H10l2-24Z" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/>
                    <path d="M18 18v-5a6 6 0 0 1 12 0v5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                </svg>
            </div>
            <span class="eyebrow">A fresh start</span>
            <h2>Your beauty bag is waiting</h2>
            <p>Discover your next favorite and it will appear here.</p>
            <a href="{{ route('shop') }}" class="btn">Continue Shopping</a>
        </div>
    @else
        <div class="cart-layout">
            <div class="cart-list">
                <div class="cart-list-heading">
                    <h2>In your bag</h2>
                    <span>{{ $cartItems->sum('quantity') }} {{ $cartItems->sum('quantity') === 1 ? 'item' : 'items' }}</span>
                </div>

                <div class="cart-items">
                    @foreach($cartItems as $item)
                        <article class="cart-item">
                            <a href="{{ route('products.show', ['product' => $item->product->slug]) }}" class="cart-item-image">
                                <img src="{{ asset('storage/' . $item->product->main_image) }}" alt="{{ $item->product->title }}">
                            </a>
                            <div class="cart-item-info">
                                <span class="eyebrow">{{ $item->product->category->title ?? '' }}</span>
                                <h2><a href="{{ route('products.show', ['product' => $item->product->slug]) }}">{{ $item->product->title }}</a></h2>
                                @if($item->product->short_description)
                                    <p>{{ $item->product->short_description }}</p>
                                @endif
                            </div>
                            <div class="cart-item-pricing">
                                <span class="cart-item-quantity">Qty <strong>{{ $item->quantity }}</strong></span>
                                <div class="cart-item-subtotal">
                                    <span>Item total</span>
                                    <strong>${{ number_format((float) ($item->product->price * $item->quantity), 2) }}</strong>
                                </div>
                                <span class="cart-item-price">${{ number_format((float) $item->product->price, 2) }} each</span>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>

            <aside class="cart-summary">
                <span class="eyebrow">The details</span>
                <h2>Order summary</h2>
                <div class="cart-summary-row">
                    <span>Subtotal</span>
                    <span>${{ number_format((float) $total, 2) }}</span>
                </div>
                <div class="cart-summary-row">
                    <span>Shipping</span>
                    <span class="cart-shipping">Calculated at checkout</span>
                </div>
                <div class="cart-summary-total">
                    <span>Total</span>
                    <strong>${{ number_format((float) $total, 2) }}</strong>
                </div>
                <a href="{{ route('shop') }}" class="btn block">Explore more beauty</a>
                <p class="cart-summary-note">Your favorites are just a few clicks away.</p>
            </aside>
        </div>
    @endif
</section>
@endsection
