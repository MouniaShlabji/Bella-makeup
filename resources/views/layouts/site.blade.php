<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Bella Makeup')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;1,500&family=Montserrat:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

@include('partials.header')

<main>
    @php
        $isAdminPage = auth()->check()
            && auth()->user()->is_admin
            && request()->routeIs(
                'products.index',
                'products.create',
                'products.edit',
                'products.store',
                'products.update',
                'products.destroy',
                'categories.*',
                'tags.*'
            );
    @endphp

    @if($isAdminPage)
        <div class="admin-page">
            @include('partials.admin-navigation')
            <div class="admin-content">
                @yield('content')
            </div>
        </div>
    @else
        @yield('content')
    @endif
</main>

@include('partials.footer')

</body>
</html>