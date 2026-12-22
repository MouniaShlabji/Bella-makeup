@extends('layouts.site')

@section('title', 'Log in | Bella Makeup')

@section('content')
    <section class="auth-wrap">
        <div class="auth-shell">
            <aside class="auth-visual">
                <img
                    class="auth-visual-image"
                    src="{{ asset('images/Makeup_products_arranged_on_slabs_51fcf369_2K.jpg') }}"
                    alt="Bella Makeup products in a warm, natural setting"
                >
                <div class="auth-visual-shade"></div>
                <a class="auth-visual-brand" href="{{ route('home') }}" aria-label="Bella Makeup home">
                    <img src="{{ asset('images/bella.png') }}" alt="Bella Makeup">
                </a>
                <div class="auth-visual-copy">
                    <span class="auth-visual-kicker">Your beauty, your way</span>
                    <h2>A little ritual.<br>A lovely feeling.</h2>
                    <p>Thoughtful essentials and soft, wearable shades for your everyday glow.</p>
                </div>
                <span class="auth-visual-caption">NATURAL · ELEGANT · YOURS</span>
            </aside>

            <div class="auth-panel">
                <div class="auth-content">
                    <a class="auth-back-link" href="{{ route('shop') }}"><span aria-hidden="true">←</span> Back to the collection</a>

                    <div class="auth-heading">
                        <span class="eyebrow">Welcome back</span>
                        <h1>Log in</h1>
                        <p>Sign in to pick up where your beauty ritual left off.</p>
                    </div>

                    @if (session('success'))
                        <div class="auth-alert auth-alert--success" role="status">{{ session('success') }}</div>
                    @endif

                    <form class="auth-form" action="{{ route('login.store') }}" method="POST">
                        @csrf

                        <div class="auth-field">
                            <label for="email">Email address</label>
                            <input
                                id="email"
                                type="email"
                                name="email"
                                value="{{ old('email') }}"
                                autocomplete="email"
                                placeholder="you@example.com"
                                required
                                @error('email') aria-invalid="true" aria-describedby="email-error" @enderror
                            >
                            @error('email')
                                <small class="auth-error" id="email-error">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="auth-field">
                            <label for="password">Password</label>
                            <input
                                id="password"
                                type="password"
                                name="password"
                                autocomplete="current-password"
                                placeholder="Enter your password"
                                required
                                @error('password') aria-invalid="true" aria-describedby="password-error" @enderror
                            >
                            @error('password')
                                <small class="auth-error" id="password-error">{{ $message }}</small>
                            @enderror
                        </div>

                        <label class="auth-remember" for="remember">
                            <input id="remember" type="checkbox" name="remember" value="1" @checked(old('remember'))>
                            <span>Keep me signed in</span>
                        </label>

                        <button class="btn block auth-submit" type="submit">Log in <span aria-hidden="true">→</span></button>
                    </form>

                    <p class="auth-foot">New to Bella? <a href="{{ route('register') }}">Create an account</a></p>
                    <p class="auth-secure"><span aria-hidden="true">✳</span> Your details are kept safe and secure.</p>
                </div>
            </div>
        </div>
    </section>
@endsection
