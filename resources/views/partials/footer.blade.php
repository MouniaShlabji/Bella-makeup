<footer class="site-footer">
  <div class="container footer-grid">
    <div>
      <span class="name">Bella</span><span class="sub">MAKEUP</span>
      <p>Gentle, elegant makeup inspired by nature, made for everyday beauty.</p>
    </div>

    <div>
      <h4>Shop</h4>
      <ul>
        <li><a href="{{ route('shop') }}">All Products</a></li>
        @foreach($menuCategories as $category)
          <li><a href="{{ route('category', $category) }}">{{ $category->title }}</a></li>
        @endforeach
      </ul>
    </div>

    <div>
      <h4>Company</h4>
      <ul>
        <li><a href="{{ route('about') }}">About Us</a></li>
        <li><a href="{{ route('contact') }}">Contact</a></li>
        @guest
          <li><a href="{{ route('login') }}">Login</a></li>
          <li><a href="{{ route('register') }}">Create Account</a></li>
        @endguest
      </ul>
    </div>

    <div>
      <h4>Stay in touch</h4>
      <p>New shades and offers, straight to your inbox.</p>
      <form class="newsletter" onsubmit="return false">
        <input type="email" placeholder="Your email">
        <button>Join</button>
      </form>
    </div>
  </div>

  <div class="copyright">&copy; {{ date('Y') }} Bella Makeup. All rights reserved.</div>
</footer>