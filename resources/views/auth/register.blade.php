@extends('layouts.site')

@section('title', 'Create an account | Bella Makeup')

@section('content')
    <section class="auth-wrap">
        <div class="auth-shell auth-shell--register">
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
                    <span class="auth-visual-kicker">A softer kind of beauty</span>
                    <h2>Find your<br>feel-good glow.</h2>
                    <p>Create your account and make room for little moments that feel like you.</p>
                </div>
                <span class="auth-visual-caption">NATURAL · ELEGANT · YOURS</span>
            </aside>

            <div class="auth-panel">
                <div class="auth-content">
                    <a class="auth-back-link" href="{{ route('shop') }}"><span aria-hidden="true">←</span> Back to the collection</a>

                    <div class="auth-heading">
                        <span class="eyebrow">Join the Bella community</span>
                        <h1>Create an account</h1>
                        <p>A few details, then your everyday beauty edit is waiting.</p>
                    </div>

                    <form class="auth-form" action="{{ route('register.store') }}" method="POST">
                        @csrf

                        <div class="auth-field">
                            <label for="name">Your name</label>
                            <input
                                id="name"
                                type="text"
                                name="name"
                                value="{{ old('name') }}"
                                autocomplete="name"
                                placeholder="Your name"
                                required
                                @error('name') aria-invalid="true" aria-describedby="name-error" @enderror
                            >
                            @error('name')
                                <small class="auth-error" id="name-error">{{ $message }}</small>
                            @enderror
                        </div>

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
                                autocomplete="new-password"
                                placeholder="Create a strong password"
                                required
                                @error('password') aria-invalid="true" aria-describedby="password-error" @enderror
                            >
                            <small class="auth-help">Use at least 8 characters, including a number and a symbol.</small>
                            @error('password')
                                <small class="auth-error" id="password-error">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="auth-field">
                            <label for="password_confirmation">Confirm password</label>
                            <input
                                id="password_confirmation"
                                type="password"
                                name="password_confirmation"
                                autocomplete="new-password"
                                placeholder="Enter your password again"
                                required
                            >
                        </div>

                        <button class="btn block auth-submit" type="submit">Create account <span aria-hidden="true">→</span></button>
                    </form>

                    <p class="auth-foot">Already have an account? <a href="{{ route('login') }}">Log in</a></p>
                    <p class="auth-secure"><span aria-hidden="true">✳</span> Your details are kept safe and secure.</p>
                </div>
            </div>
        </div>
    </section>
@endsection
