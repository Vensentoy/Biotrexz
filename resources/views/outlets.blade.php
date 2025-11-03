@extends('layouts.main')

@section('content')

<section class="outlet-menu">
  <div class="outlet-column">
    <h3><bold>COUNTRIES</bold></h3>
    <ul>
      <li><a href="{{ url('/japan') }}">Japan</a></li>
      <li><a href="{{ url('/USA') }}">USA</a></li>
      <li><a href="{{ url('/Germany') }}">Germany</a></li>
      <li><a href="{{ url('/switzerland') }}">Switzerland</a></li>
      <li><a href="{{ url('/philippines') }}">Philippines</a></li>
      <li><a href="{{ url('/italy') }}">Italy</a></li>
      <li><a href="{{ url('/russia') }}">Russia</a></li>
    </ul>
  </div>

  <div class="outlet-column">
    <h3><bold>NO. OF BRANCES</bold></h3>
    <ul>
      <li><a href="{{ url('/30') }}">20</a></li>
      <li><a href="{{ url('/39') }}">39</a></li>
      <li><a href="{{ url('/17') }}">17</a></li>
      <li><a href="{{ url('/11') }}">11</a></li>
      <li><a href="{{ url('/26') }}">26</a></li>
      <li><a href="{{ url('/15') }}">15</a></li>
      <li><a href="{{ url('/30') }}">30</a></li>
    </ul>
  </div>

  <div class="outlet-images">
    <div class="outlet-img">
      <img src="images/o1.jpg" alt="Outlet Collection">
      <p>BRANCHES ALL AROUND </p>
      <p>THE WORLD</p>
    </div>
    <div class="outlet-img">
      <img src="images/o2.jpg" alt="Outlet Collection">
    </div>
  </div>
</section>

<div class="shoes-footer">
  <img src="{{ asset('images/penklily-cut.jpg') }}" alt="Footer 1">
  <img src="{{ asset('images/lili-cut.jpg') }}" alt="Footer 2">
  <img src="{{ asset('images/bluesky-cut.jpg') }}" alt="Footer 3">
</div>
@endsection
