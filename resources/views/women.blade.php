@extends('layouts.main')

@section('content')
<section class="mega-menu">
  <div class="menu-column">
    <h3><bold>TOPS</bold></h4>
    <ul>
      <li><a href="{{ url('/womentshirts') }}">T-Shirts</a></li>
      <li><a href="{{ url('/womencroptops') }}">Crop Tops</a></li>
      <li><a href="{{ url('/womensweaters') }}">Sweaters</a></li>
    </ul>
  </div>

  <div class="menu-column">
    <h3><bold>BOTTOMS</bold></h3>
    <ul>
      <li><a href="{{ url('/womenjeans') }}">Jeans</a></li>
      <li><a href="{{ url('/womenshorts') }}">Shorts</a></li>
      <li><a href="{{ url('/womenskirts') }}">Skirts</a></li>
      
    </ul>
  </div>

  <div class="menu-column">
    <h3><bold>ACCESSORIES</bold></h3>
    <ul>
      <li><a href="{{ url('/womenbags') }}">Bags</a></li>
      <li><a href="{{ url('/womennecklaces') }}">Necklaces</a></li>
      <li><a href="{{ url('/womensunglasses') }}">Sunglasses</a></li>
    </ul>
  </div>

  <div class="menu-images">
    <div class="menu-img">
      <img src="images/w1.jpg" alt="Women Collection">
      <p>WOMEN'S COLLECTION</p>
    </div>
    <div class="menu-img">
      <img src="images/w2.jpg" alt="Women Collection">
    </div>
  </div>
</section>

<div class="shoes-footer">
  <img src="{{ asset('images/penklily-cut.jpg') }}" alt="Footer 1">
  <img src="{{ asset('images/lili-cut.jpg') }}" alt="Footer 2">
  <img src="{{ asset('images/bluesky-cut.jpg') }}" alt="Footer 3">
</div>
@endsection
