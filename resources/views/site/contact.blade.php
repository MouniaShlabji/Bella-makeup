@extends('layouts.site')

@section('title', 'Contact Us | Bella Makeup')

@section('content')

<section class="page-title">
  <div class="container">
    <div class="breadcrumb">Home / Contact</div>
    <h1 style="font-size:clamp(2.2rem,5vw,3.4rem)">Contact Us</h1>
    <p>Questions about a product or an order? We would love to hear from you.</p>
  </div>
</section>

<section class="section">
  <div class="container contact-grid">

    <div class="info-card">
      <h3>Get in touch</h3>
      <ul>
        <li><b>Email</b>hello@bellamakeup.com</li>
        <li><b>Phone</b>+90 212 000 00 00</li>
        <li><b>Address</b>Istanbul, Turkey</li>
        <li><b>Working hours</b>Mon - Fri, 9:00 - 18:00</li>
      </ul>
    </div>

    <div class="form-card">
      <h3 style="margin-bottom:22px">Send us a message</h3>

      @if(session('success'))
        <p style="color:#4b7a4b;margin-bottom:16px">{{ session('success') }}</p>
      @endif

      <form action="{{ route('contact.send') }}" method="POST">
        @csrf
        <div class="two">
          <div class="field">
            <label>Full name</label>
            <input type="text" name="name" value="{{ old('name') }}" placeholder="Your name">
            @error('name') <small style="color:red">{{ $message }}</small> @enderror
          </div>
          <div class="field">
            <label>Email</label>
            <input type="email" name="email" value="{{ old('email') }}" placeholder="you@example.com">
            @error('email') <small style="color:red">{{ $message }}</small> @enderror
          </div>
        </div>

        <div class="field">
          <label>Subject</label>
          <input type="text" name="subject" value="{{ old('subject') }}" placeholder="How can we help?">
          @error('subject') <small style="color:red">{{ $message }}</small> @enderror
        </div>

        <div class="field">
          <label>Message</label>
          <textarea name="message" placeholder="Write your message here...">{{ old('message') }}</textarea>
          @error('message') <small style="color:red">{{ $message }}</small> @enderror
        </div>

        <button class="btn">Send message</button>
      </form>
    </div>

  </div>
</section>

@endsection