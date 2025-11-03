@extends('layouts.main')

@section('content')
<meta name="csrf-token" content="{{ csrf_token() }}">
<link rel="stylesheet" href="{{ asset('css/category.css') }}">
<script src="{{ asset('javascript/category.js') }}" defer></script>

<h1>SLIPPERS</h1>
<div class="items-count">{{ collect($products ?? [1,2,3,4])->count() }} ITEMS</div>

<div class="product-grid">
  @php
    $products = [
      ['id'=>13,'name'=>'Casual Motion Clogs Slipper','price'=>5266,'image'=>asset('images/slippers1.png')],
      ['id'=>14,'name'=>"All-Day Comfort Slippers",'price'=>3956,'image'=>asset('images/slippers2.png')],
      ['id'=>15,'name'=>'Minimal Motion Crocs Slipper','price'=>4095,'image'=>asset('images/slippers3.png')],
      ['id'=>16,'name'=>'Downtown Workman Hustle Slipper','price'=>2955,'image'=>asset('images/slippers4.png')],
    ];
  @endphp

  @foreach ($products as $product)
    <div class="product-card" data-id="{{ $product['id'] }}">
      <div class="favorite">♡</div>
      <div class="image-container">
        <img 
          src="{{ $product['image'] }}" 
          alt="{{ $product['name'] }}"
          class="product-image"
          data-images='@json([
            asset("images/slippers" . ($loop->index + 1) . ".png"),
            asset("images/sl" . ($loop->index + 1) . ".png"),
            asset("images/slback" . ($loop->index + 1) . ".png")
          ])'>
      </div>

      <div class="product-name">{{ $product['name'] }}</div>
      <div class="product-price">
        <span class="price" data-baseprice="{{ $product['price'] }}">
          ₱{{ number_format($product['price'], 2) }}
        </span>
      </div>
    </div>
  @endforeach
</div>

<!-- PRODUCT MODAL -->
<div id="productModal" class="modal" aria-hidden="true">
  <div class="modal-content">

    <div class="modal-left">
      <img id="mainImage" src="" alt="Product Image">
      <div class="thumbnail-container">
        <img id="thumb1" src="" alt="Front View">
        <img id="thumb2" src="" alt="Side View">
        <img id="thumb3" src="" alt="Back View">
      </div>
    </div>

    <div class="modal-right">
      <span class="close-btn">&times;</span>
      <h2 id="modalProductName"></h2>
      <p class="modal-price" id="modalProductPrice"></p>

      <div class="colors">
        <p><strong>Available Colors:</strong></p>
        <div id="colorOptions"></div>
      </div>

      <div class="sizes">
        <p><strong>Available Sizes:</strong></p>
        <div id="sizeOptions"></div>
      </div>

      <div class="modal-actions">
        <button class="add-to-cart">Add to Cart</button>
        <button class="buy-btn">Buy Now</button>
      </div>
    </div>
  </div>
</div>

@php
// Build JS product array safely for category.js
$productsJs = collect($products)->values()->map(function($p, $index) {
    return [
        'id' => $p['id'],
        'name' => $p['name'],
        'price' => "₱" . number_format($p['price'], 2),
        'images' => [
            asset("images/slippers" . ($index + 1) . ".png"), // front
            asset("images/sl" . ($index + 1) . ".png"),       // side
            asset("images/slback" . ($index + 1) . ".png")    // back
        ],
        'colors' => ['Black','Brown','Gray'],
        'sizes' => ['S','M','L','XL','XXL'],
        'soldOut' => []
    ];
})->toArray();
@endphp

<script>
document.addEventListener('DOMContentLoaded', () => {
  // Hover image rotation
  const productCards = document.querySelectorAll('.product-card');
  productCards.forEach(card => {
    const img = card.querySelector('.product-image');
    const images = JSON.parse(img.dataset.images);
    let currentIndex = 0;
    let interval;

    card.addEventListener('mouseenter', () => {
      currentIndex = 1;
      img.src = images[currentIndex];
      interval = setInterval(() => {
        currentIndex = (currentIndex + 1) % images.length;
        img.src = images[currentIndex];
      }, 800);
    });

    card.addEventListener('mouseleave', () => {
      clearInterval(interval);
      currentIndex = 0;
      img.src = images[0];
    });
  });
});

window.PRODUCTS = @json($productsJs);
window.userId = {{ auth()->check() ? auth()->id() : 'null' }};
window.isLoggedIn = {{ auth()->check() ? 'true' : 'false' }};

// 🔄 Sync wishlist across pages
window.addEventListener("wishlist-updated", e => {
  const id = e.detail.removedId;
  const heart = document.querySelector(`.product-card[data-id="${id}"] .favorite`);
  if (heart) heart.classList.remove("favorited");
});
</script>
@endsection
