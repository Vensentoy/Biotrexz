@extends('layouts.main')

@section('content')
<section class="mega-menu">
  <div class="menu-column">
    <h3><bold>TOPS</bold></h3>
    <ul>
      <li><a href="{{ url('/mentshirts') }}">T-Shirts</a></li>
      <li><a href="{{ url('/mentanktops') }}">Tank Tops</a></li>
      <li><a href="{{ url('/mensweatshirts') }}">Sweatshirts</a></li>
    </ul>
  </div>

  <div class="menu-column">
    <h3><bold>BOTTOMS</bold></h3>
    <ul>
      <li><a href="{{ url('/menjeans') }}">Jeans</a></li>
      <li><a href="{{ url('/menjoggers') }}">Joggers</a></li>
      <li><a href="{{ url('/menjorts') }}">Jorts</a></li>
    </ul>
  </div>

  <div class="menu-column">
    <h3><bold>ACCESSORIES</bold></h3>
    <ul>
      <li><a href="{{ url('/menbags') }}">Bags</a></li>
      <li><a href="{{ url('/menwatches') }}">Watches</a></li>
      <li><a href="{{ url('/mencaps') }}">Caps</a></li>

    </ul>
  </div>

  <div class="menu-images">
  <div class="menu-img">
    <img src="images/m1.jpg" alt="Men Collection">
    <p>MEN'S COLLECTION</p>
  </div>
  <div class="menu-img">
    <img src="images/m2.jpg" alt="Men Collection">
  </div>
</div>
</section>

<div class="shoes-footer">
  <img src="{{ asset('images/penklily-cut.jpg') }}" alt="Footer 1">
  <img src="{{ asset('images/lili-cut.jpg') }}" alt="Footer 2">
  <img src="{{ asset('images/bluesky-cut.jpg') }}" alt="Footer 3">
</div>
@endsection
