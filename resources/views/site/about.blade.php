@extends('layouts.site')

@section('title', 'About Us | Bella Makeup')

@section('content')

<section class="page-title">
  <div class="container">
    <div class="breadcrumb">Home / About Us</div>
    <h1 style="font-size:clamp(2.2rem,5vw,3.4rem)">About Bella</h1>
    <p>Makeup that feels as gentle as it looks.</p>
  </div>
</section>

<section class="section">
  <div class="container about-grid">
    <div class="about-img"></div>
    <div class="about-text">
      <span class="eyebrow">Our story</span>
      <h2>Inspired by nature, made for you</h2>
      <p>Bella Makeup began with a simple idea: beauty should feel calm. We take our colours from olive branches, warm sand and soft morning light, and turn them into shades that flatter every day.</p>
      <p>Each product is designed to be light on the skin, easy to wear and beautiful to hold, from our glossy lip colours to our silky foundations and glowing powders.</p>
      <p style="margin-bottom:26px">Our sage-green packaging and gold details are a small reminder to slow down and enjoy the ritual.</p>
      <a href="{{ route('shop') }}" class="btn">Explore the collection</a>
    </div>
  </div>
</section>

<section class="section alt">
  <div class="container">
    <div class="section-head">
      <span class="eyebrow">What we believe</span>
      <h2>Our values</h2>
    </div>
    <div class="values">
      <div class="value"><div class="num">01</div><h3>Gentle on skin</h3><p>Soft, skin-friendly formulas you can wear all day with comfort.</p></div>
      <div class="value"><div class="num">02</div><h3>Inspired by nature</h3><p>Earthy, natural shades drawn from plants, petals and sunlight.</p></div>
      <div class="value"><div class="num">03</div><h3>Made with care</h3><p>Small details, thoughtful packaging and honest quality in every product.</p></div>
    </div>
  </div>
</section>

@endsection