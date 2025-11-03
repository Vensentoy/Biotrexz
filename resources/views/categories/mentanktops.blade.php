@extends('layouts.main')

@section('content')
<meta name="csrf-token" content="{{ csrf_token() }}">
<link rel="stylesheet" href="{{ asset('css/category.css') }}">
<script src="{{ asset('javascript/category.js') }}" defer></script>

<h1>MEN’S TANK TOP</h1>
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
            asset("images/mensleeveless" . ($loop->index + 1) . ".png"),
            asset("images/mensleevelessback" . ($loop->index + 1) . ".png"),
            asset("images/mensleeveless" . ($loop->index + 1) . "_side.png")
          ])'>
      </div>

      <div class="product-name">{{ $product->name }}</div>
      <div class="product-price">
        <span class="price" data-baseprice="{{ $product->price }}">
          ₱{{ number_format($product->price, 2) }}
        </span>
      </div>
    </div>
  @endforeach
</div>

<!-- PRODUCT MODAL (matches BOOTS structure exactly) -->
<div id="productModal" class="modal" aria-hidden="true">
  <div class="modal-content">

    <div class="modal-left">
      <img id="mainImage" src="" alt="Product Image">
      <div class="thumbnail-container">
        <img id="thumb1" src="" alt="Front View">
        <img id="thumb2" src="" alt="Back View">
        <img id="thumb3" src="" alt="Side View">
      </div>
    </div>

    <div class="modal-right">
      <span class="close-btn" aria-label="Close">&times;</span>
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
        <!-- exact class names your global JS listens for -->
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
            asset("images/mensleeveless" . ($index + 1) . ".png"),
            asset("images/mensleevelessback" . ($index + 1) . ".png"),
            asset("images/mensleeveless" . ($index + 1) . "_side.png")
        ],
        'colors' => match($p->id) {
            25 => ['Black', 'Gray'],
            26 => ['Black', 'Camo', 'Brown'],
            27 => ['Black', 'White', 'Purple'],
            28 => ['Brown', 'Black', 'Green'],
            default => ['Black']
        },
        'sizes' => ['S','M','L','XL','XXL'],
        'soldOut' => match($p->id) {
            25 => ['XL'],
            26 => ['L'],
            27 => ['S','XL'],
            28 => [],
            default => []
        }
    ];
})->toArray();
@endphp

<script>
document.addEventListener('DOMContentLoaded', () => {
  // expose products for category.js and for this page logic
  window.PRODUCTS = @json($productsJs);
  window.userId = {{ auth()->check() ? auth()->id() : 'null' }};
  window.isLoggedIn = {{ auth()->check() ? 'true' : 'false' }};

  const productCards = document.querySelectorAll('.product-card');
  const modal = document.getElementById('productModal');
  const mainImage = document.getElementById('mainImage');
  const thumbs = [
    document.getElementById('thumb1'),
    document.getElementById('thumb2'),
    document.getElementById('thumb3')
  ];
  const nameEl = document.getElementById('modalProductName');
  const priceEl = document.getElementById('modalProductPrice');
  const colorOptions = document.getElementById('colorOptions');
  const sizeOptions = document.getElementById('sizeOptions');
  const closeBtn = document.querySelector('.close-btn');
  const addToCartBtn = document.querySelector('.add-to-cart');
  const buyNowBtn = document.querySelector('.buy-btn');

  // Hover front/back/side cycling (matches BOOTS)
  productCards.forEach(card => {
    const img = card.querySelector('.product-image');
    let images = [];
    try { images = JSON.parse(img.dataset.images || '[]'); } catch (err) { images = []; }

    let currentIndex = 0;
    let interval;

    card.addEventListener('mouseenter', () => {
      if (images.length > 1) {
        currentIndex = 1;
        img.src = images[currentIndex];
        interval = setInterval(() => {
          currentIndex = (currentIndex + 1) % images.length;
          img.src = images[currentIndex];
        }, 800);
      }
    });

    card.addEventListener('mouseleave', () => {
      clearInterval(interval);
      currentIndex = 0;
      if (images[0]) img.src = images[0];
    });

    // Open modal on click (but not when clicking the favorite heart)
    card.addEventListener('click', (e) => {
      if (e.target.closest('.favorite')) return;

      const id = card.dataset.id;
      const product = (window.PRODUCTS || []).find(p => String(p.id) === String(id));
      if (!product) return;

      // populate modal
      modal.dataset.productId = product.id;
      nameEl.textContent = product.name;
      priceEl.textContent = product.price;

      // main image & thumbnails
      mainImage.src = product.images[0] || '';
      thumbs.forEach((t, i) => {
        if (product.images[i]) {
          t.src = product.images[i];
          t.style.display = 'inline-block';
        } else {
          t.style.display = 'none';
        }
      });

      // colors
      colorOptions.innerHTML = '';
      product.colors.forEach(c => {
        const sp = document.createElement('span');
        sp.textContent = c;
        sp.style.cursor = 'pointer';
        sp.addEventListener('click', () => {
          colorOptions.querySelectorAll('span').forEach(s => s.classList.remove('selected'));
          sp.classList.add('selected');
        });
        colorOptions.appendChild(sp);
      });

      // sizes
      sizeOptions.innerHTML = '';
      product.sizes.forEach(s => {
        const sp = document.createElement('span');
        sp.textContent = s;
        sp.style.cursor = 'pointer';
        if ((product.soldOut || []).includes(s)) {
          sp.classList.add('size-soldout');
        } else {
          sp.addEventListener('click', () => {
            sizeOptions.querySelectorAll('span').forEach(x => x.classList.remove('selected'));
            sp.classList.add('selected');
          });
        }
        sizeOptions.appendChild(sp);
      });

      // show modal
      modal.style.display = 'flex';
      modal.setAttribute('aria-hidden', 'false');
    });
  });

  // thumbnail click -> main image
  thumbs.forEach(t => {
    t && t.addEventListener('click', () => {
      if (t.src) mainImage.src = t.src;
    });
  });

  // close modal
  closeBtn.addEventListener('click', () => {
    modal.style.display = 'none';
    modal.setAttribute('aria-hidden', 'true');
  });
  window.addEventListener('click', (e) => {
    if (e.target === modal) {
      modal.style.display = 'none';
      modal.setAttribute('aria-hidden', 'true');
    }
  });

  // Button clicks: dispatch custom events (category.js listens for these),
  // and also let category.js handle .add-to-cart/.buy-btn clicks if present.
  addToCartBtn.addEventListener('click', (e) => {
    // ensure options selected
    const color = colorOptions.querySelector('.selected');
    const size = sizeOptions.querySelector('.selected');
    if (!color || !size) {
      alert('Please select a color and size.');
      return;
    }

    const pid = modal.dataset.productId;
    const product = (window.PRODUCTS || []).find(p => String(p.id) === String(pid));
    if (!product) return;

    const payload = {
      id: product.id,
      name: product.name,
      price: product.price,
      color: color.textContent.trim(),
      size: size.textContent.trim(),
      image: product.images[0] ? product.images[0].split('/').pop() : null
    };

    // dispatch so event-listeners in category.js pick it up
    window.dispatchEvent(new CustomEvent('add-to-cart', { detail: payload }));
    // also allow any direct click handlers on .add-to-cart to run (they will)
  });

  buyNowBtn.addEventListener('click', (e) => {
    const color = colorOptions.querySelector('.selected');
    const size = sizeOptions.querySelector('.selected');
    if (!color || !size) {
      alert('Please select a color and size.');
      return;
    }

    const pid = modal.dataset.productId;
    const product = (window.PRODUCTS || []).find(p => String(p.id) === String(pid));
    if (!product) return;

    const payload = {
      id: product.id,
      name: product.name,
      price: product.price,
      color: color.textContent.trim(),
      size: size.textContent.trim(),
      image: product.images[0] ? product.images[0].split('/').pop() : null
    };

    window.dispatchEvent(new CustomEvent('buy-now', { detail: payload }));
  });

});
</script>
@endsection
