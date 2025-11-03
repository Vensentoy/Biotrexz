@extends('layouts.main')

@section('content')
<section class="mega-menu">
  <div class="menu-column">
    <h3><bold>TOPS</bold></h3>
    <ul>
      <li><a href="{{ url('/kidstshirts') }}">T-Shirts</a></li>
      <li><a href="{{ url('/kidstanktops') }}">Tank Tops</a></li>
      <li><a href="{{ url('/kidssweatshirts') }}">Sweatshirts</a></li>
    </ul>
  </div>

  <div class="menu-column">
    <h3><bold>BOTTOMS</bold></h3>
    <ul>
      <li><a href="{{ url('/kidsjeans') }}">Jeans</a></li>
      <li><a href="{{ url('/kidsjoggers') }}">Joggers</a></li>
      <li><a href="{{ url('/kidsshorts') }}">Shorts</a></li>
    </ul>
  </div> 

  <div class="menu-column">
    <h3><bold>ACCESSORIES</bold></h3>
    <ul>
    <li><a href="{{ url('/kidsbackpacks') }}">Backpacks</a></li>
      <li><a href="{{ url('/kidssocks') }}">Socks</a></li>
      <li><a href="{{ url('/kidstoys') }}">Toys</a></li>
    </ul>
  </div>

  <div class="menu-images">
    <div class="menu-img">
      <img src="images/k1.jpg" alt="Kids Collection">
      <p>KIDS COLLECTION</p>
    </div>
    <div class="menu-img">
      <img src="images/k2.jpg" alt="Kids Collection">
    </div>
  </div>
</section>

<div class="shoes-footer">
  <img src="{{ asset('images/penklily-cut.jpg') }}" alt="Footer 1">
  <img src="{{ asset('images/lili-cut.jpg') }}" alt="Footer 2">
  <img src="{{ asset('images/bluesky-cut.jpg') }}" alt="Footer 3">
</div>
@endsection
