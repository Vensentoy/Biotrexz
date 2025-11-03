@extends('layouts.main')

@section('content')

<section class="shoes-section">
  <div class="shoes-menu">

    <!-- Left Category Grid -->
    <div class="category-grid">
  <div class="shoe-item">
    <a href="{{ url('/category/slippers') }}">
      <p>Slippers</p>
      <img src="{{ asset('images/slippers.png') }}" alt="Slippers">
    </a>
  </div>
  <div class="shoe-item">
    <a href="{{ url('/category/sneakers') }}">
      <p>Sneakers</p>
      <img src="{{ asset('images/sneakers.png') }}" alt="Sneakers">
    </a>
  </div>
  <div class="shoe-item">
    <a href="{{ url('/category/boots') }}">
      <p>Boots</p>
      <img src="{{ asset('images/boots.png') }}" alt="Boots">
    </a>
  </div>
  <div class="shoe-item">
    <a href="{{ url('/category/lowcut') }}">
      <p>Lowcut Shoes</p>
      <img src="{{ asset('images/lowcut.png') }}" alt="Lowcut Shoes">
    </a>
  </div>
  <div class="shoe-item">
    <a href="{{ url('/category/loafers') }}">
      <p>Loafers</p>
      <img src="{{ asset('images/loafers.png') }}" alt="Loafers">
    </a>
  </div>
</div>


    <!-- Right Collection Section -->
    <div class="shoes-collection">
      <div class="collection-item">
        <img src="{{ asset('images/s1.jpg') }}" alt="Collection 1">
        <p>SHOES COLLECTION</p>
      </div>
      <div class="collection-item">
        <img src="{{ asset('images/s2.jpg') }}" alt="Collection 2">
      </div>
    </div>

  </div>
</section>

<!-- Footer Images -->
<div class="shoes-footer">
  <img src="{{ asset('images/penklily-cut.jpg') }}" alt="Footer 1">
  <img src="{{ asset('images/lili-cut.jpg') }}" alt="Footer 2">
  <img src="{{ asset('images/bluesky-cut.jpg') }}" alt="Footer 3">
</div>

@endsection
