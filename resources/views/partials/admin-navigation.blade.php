<nav class="admin-navigation" aria-label="Admin navigation">
    <span class="admin-navigation-label">Manage store</span>
    <ul>
        <li>
            <a href="{{ route('products.index') }}"
               @if(request()->routeIs('products.*')) aria-current="page" @endif>
                Products
            </a>
        </li>
        <li>
            <a href="{{ route('categories.index') }}"
               @if(request()->routeIs('categories.*')) aria-current="page" @endif>
                Categories
            </a>
        </li>
        <li>
            <a href="{{ route('tags.index') }}"
               @if(request()->routeIs('tags.*')) aria-current="page" @endif>
                Tags
            </a>
        </li>
    </ul>
</nav>
