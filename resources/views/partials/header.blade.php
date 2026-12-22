<header class="site-header">
  <div class="container header-inner">

    <button class="menu-toggle" onclick="document.querySelector('.main-nav').classList.toggle('open')">Menu</button>

    <a href="{{ route('home') }}" class="logo" style="grid-column:2;grid-row:1">
      <img src="{{ asset('images/bella.png') }}" alt="Bella Makeup" class="logo-img">
    </a>

    <div class="header-actions" style="grid-column:3;grid-row:1">
      @guest
        <a href="{{ route('login') }}" class="hide-m">Login</a>
        <a href="{{ route('register') }}" class="hide-m">Register</a>
      @endguest

      @auth
        <form action="{{ route('logout') }}" method="POST" style="display:inline">
          @csrf
          <button type="submit" class="hide-m" style="background:none;border:0;cursor:pointer;font:inherit;color:inherit">Logout</button>
        </form>
      @endauth

      <a href="{{ route('cart.index') }}" class="cart-link">Cart<span>
        @auth
          {{ auth()->user()->cards()->sum('quantity') }}
        @else
          0
        @endauth
      </span></a>
    </div>

    <nav class="main-nav" style="grid-column:1 / -1;grid-row:2">
      <ul style="justify-content:center">

        <li><a href="{{ route('home') }}">Home</a></li>

        <li class="has-dropdown">
          <a href="{{ route('shop') }}">Products ▾</a>
          <ul class="dropdown-menu">
            @foreach($menuCategories as $category)
              <li><a href="{{ route('category', $category) }}">{{ $category->title }}</a></li>
            @endforeach
            <li><a href="{{ route('shop') }}"><b>All Products</b></a></li>
          </ul>
        </li>

        <li><a href="{{ route('about') }}">About Us</a></li>
        <li><a href="{{ route('contact') }}">Contact Us</a></li>

        @auth
          @if(auth()->user()->is_admin)
            <li class="has-dropdown">
              <a href="{{ route('products.index') }}">Manage ▾</a>
              <ul class="dropdown-menu">
                <li><a href="{{ route('products.index') }}">Products</a></li>
                <li><a href="{{ route('categories.index') }}">Categories</a></li>
                <li><a href="{{ route('tags.index') }}">Tags</a></li>
              </ul>
            </li>
          @endif
        @endauth

      </ul>
    </nav>

  </div>
</header>