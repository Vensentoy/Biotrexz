  @extends('layouts.main')

  @section('content')

  <section class="hero-section">
    <img src="{{ asset('images/penklily.jpg') }}" alt="Home 1" class="hero-img">
    <img src="{{ asset('images/lily.jpg') }}" alt="Home 2" class="hero-img">
    <img src="{{ asset('images/bluesky.jpg') }}" alt="Home 3" class="hero-img">

    <a href="{{ url('/shoes') }}" class="shop-btn">SHOP NOW</a>
  </section>
  @endsection



