@extends('layouts.main')

@section('content')
<meta name="csrf-token" content="{{ csrf_token() }}">
<link rel="stylesheet" href="{{ asset('css/category.css') }}">
<script src="{{ asset('javascript/category.js') }}" defer></script>

<h1>WOMEN’S SUNGLASSES</h1>
<div class="items-count">{{ collect($products)->count() }} ITEMS</div>

<div class="product-grid">
  @foreach ($products as $product)
    <div class="product-card" data-id="{{ $product->id }}">
      <div class="favorite">♡</div>

      <div class="image-container">
        <img
          src="{{ asset($product->image) }}"
          alt="{{ $product->name }}"
          class="product-image"
          data-images='@json([
            asset("images/womensunglasses" . ($loop->index + 1) . ".png"),
            asset("images/womensunglasses" . ($loop->index + 1) . "_side.png"),
            asset("images/womensunglasses" . ($loop->index + 1) . "_back.png")
          ])'>
      </div>

      <div class="product-name">{{ $product->name }}</div>
      <div class="product-price">
        <span class="price" data-baseprice="{{ $product->price }}">₱{{ number_format($product->price, 2) }}</span>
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
$productsJs = collect($products)->values()->map(function($p, $index) {
  return [
    'id' => $p->id,
    'name' => $p->name,
    'price' => "₱" . number_format($p->price, 2),
    'images' => [
      asset("images/womensunglasses" . ($index + 1) . ".png"),
      asset("images/womensunglasses" . ($index + 1) . "_side.png"),
      asset("images/womensunglasses" . ($index + 1) . "_back.png")
    ],
    'colors' => ['Black', 'Gray', 'Brown', 'Gold'],
    'sizes' => ['S', 'M', 'L', 'XL', 'XXL'],
    'soldOut' => []
  ];
})->toArray();
@endphp

<script>
document.addEventListener('DOMContentLoaded', () => {
  window.PRODUCTS = @json($productsJs);

  document.querySelectorAll('.product-card').forEach(card => {
    card.addEventListener('click', e => {
      if (e.target.closest('.favorite')) return;

      const id = card.dataset.id;
      const p = (window.PRODUCTS || []).find(x => String(x.id) === String(id));
      if (!p) return;

      const modal = document.getElementById('productModal');
      modal.dataset.productId = p.id;

      document.getElementById('mainImage').src = p.images[0] || '';
      ['thumb1', 'thumb2', 'thumb3'].forEach((n, i) => {
        const el = document.getElementById(n);
        if (p.images[i]) {
          el.src = p.images[i];
          el.style.display = 'inline-block';
          el.onclick = () => (document.getElementById('mainImage').src = p.images[i]);
        } else {
          el.style.display = 'none';
        }
      });

      document.getElementById('modalProductName').textContent = p.name;
      document.getElementById('modalProductPrice').textContent = p.price;
      document.getElementById('colorOptions').innerHTML = p.colors.map(c => `<span>${c}</span>`).join('');
      document.getElementById('sizeOptions').innerHTML = p.sizes.map(s => `<span>${s}</span>`).join('');

      modal.style.display = 'flex';
      modal.setAttribute('aria-hidden', 'false');
    });
  });

  document.querySelector('.close-btn').onclick = () => {
    const modal = document.getElementById('productModal');
    modal.style.display = 'none';
    modal.setAttribute('aria-hidden', 'true');
  };
});
</script>
@endsection
