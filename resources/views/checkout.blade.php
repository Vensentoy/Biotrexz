@extends('layouts.main')

@section('content')
@php
    use Illuminate\Support\Str;
@endphp

<style>
    .quantity-payment {
    display: flex;
    align-items: flex-start;
    justify-content: center;
    gap: 25px;
    flex-wrap: wrap;
}

.payment-choice {
    text-align: center;
}

.payment-choice label {
    display: block;
    font-size: 0.9rem;
    color: #555;
    margin-bottom: 5px;
}

.payment-select {
    padding: 6px 10px;
    border: 1px solid #ccc;
    border-radius: 6px;
    font-size: 0.9rem;
    cursor: pointer;
    background-color: #fff;
    transition: all 0.2s ease;
}

.payment-select:hover {
    background-color: #f5f5f5;
}

body {
        background-color: #f8f9fa;
        font-family: 'Poppins', sans-serif;
    }

    .checkout-container {
        max-width: 1000px;
        margin: 40px auto;
        background: #fff;
        border-radius: 12px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        overflow: hidden;
    }

    .address-section {
        padding: 20px 30px;
        border-bottom: 1px solid #eee;
        display: flex;
        align-items: flex-start;
        gap: 20px;
    }

    .address-icon img {
        width: 60px;
        height: 60px;
        border-radius: 50%;
        object-fit: cover;
        border: 2px solid #ddd;
    }

    .address-details { flex: 1; }
    .address-details h3 { font-size: 1.1rem; font-weight: 600; margin-bottom: 0; }
    .address-details p { margin: 0; font-size: 0.95rem; color: #333; }

    .change-btn {
        color: #007bff;
        cursor: pointer;
        font-weight: 600;
        margin-top: 6px;
        display: inline-block;
    }

    .change-btn:hover { transform: scale(1.03); }

    .product-list { padding: 25px 30px; border-top: 1px solid #eee; border-bottom: 1px solid #eee; }

    .product-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        border-bottom: 1px solid #eee;
        padding-bottom: 20px;
        margin-bottom: 20px;
    }

    .product-item:last-child {
        border-bottom: none;
        margin-bottom: 0;
    }

    .product-item img {
        width: 120px;
        height: 120px;
        object-fit: cover;
        border-radius: 10px;
        border: 1px solid #ddd;
        margin-right: 20px;
    }

    .product-info { flex: 1; min-width: 200px; }
    .product-info h4 { margin: 0; font-size: 1.1rem; }
    .product-info p { margin: 4px 0; font-size: 0.9rem; color: #555; }

    .quantity-container {
        text-align: center;
        margin-right: 20px;
    }

    .quantity-control {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 5px;
    }

    .qty-btn {
        width: 32px;
        height: 32px;
        border: 1px solid #ccc;
        background: #fff;
        cursor: pointer;
        border-radius: 4px;
        font-size: 18px;
        font-weight: 500;
        transition: all 0.2s ease;
    }

    .qty-btn:hover {
        background: #f2f2f2;
        transform: scale(1.05);
    }

    .qty-input {
        width: 48px;
        height: 32px;
        text-align: center;
        border: 1px solid #ccc;
        border-radius: 4px;
        font-size: 15px;
    }

    .subtotal-box { width: 120px; text-align: right; }
    .subtotal-box p { font-size: 1rem; font-weight: 600; margin: 0; }

    .summary {
        text-align: right;
        padding: 0 30px 30px;
        border-top: 1px solid #eee;
    }

    .summary p { margin: 5px 0; font-size: 1rem; }
    .summary strong { font-size: 1.2rem; }

    .checkout-btn {
        display: block;
        width: 100%;
        background: #000;
        color: #fff;
        padding: 16px;
        border: none;
        font-size: 1.1rem;
        cursor: pointer;
        border-radius: 0 0 12px 12px;
        transition: background 0.3s ease;
    }

    .checkout-btn:hover { background: #333; }

    .editable-input {
        display: block;
        width: 100%;
        padding: 8px;
        margin-top: 6px;
        border-radius: 6px;
        border: 1px solid #ccc;
    }
</style>

<div class="checkout-container">
    <form action="{{ route('checkout.complete') }}" method="POST">
        @csrf

        <!-- DELIVERY ADDRESS -->
        <div class="address-section">
            <div class="address-icon">
                <img src="{{ $user->profile_picture 
                    ? asset('storage/' . $user->profile_picture) 
                    : asset('images/default-profile.jpg') }}" 
                    alt="Profile Picture">
            </div>

            <div class="address-details">
                <h3>{{ $user->first_name }} {{ $user->last_name }}</h3>
                <p>({{ $user->contact_number }})</p>
                <p>{{ $user->email }}</p>
                <p>{{ $user->address }}</p>
                <div class="change-btn" onclick="toggleAddressEdit()">Change</div>

                <div id="editAddress" style="display:none; margin-top:10px;">
                    <input type="text" name="first_name" value="{{ $user->first_name }}" class="editable-input" placeholder="First Name">
                    <input type="text" name="last_name" value="{{ $user->last_name }}" class="editable-input" placeholder="Last Name">
                    <input type="text" name="contact_number" value="{{ $user->contact_number }}" class="editable-input" placeholder="Contact Number">
                    <input type="text" name="address" value="{{ $user->address }}" class="editable-input" placeholder="Address">
                </div>
            </div>
        </div>

        <!-- PRODUCTS ORDERED -->
        <div class="product-list">
            <h3>Products Ordered</h3>

            @foreach ($items as $index => $item)
                <div class="product-item" data-price="{{ $item['price'] }}">
                    <img src="{{ asset('images/' . basename($item['image'])) }}" 
                         alt="{{ $item['name'] }}" 
                         onerror="this.src='{{ asset('images/default.jpg') }}';">

                    <div class="product-info">
                        <h4>{{ $item['name'] }}</h4>
                        <p>Variation: {{ $item['color'] ?? 'N/A' }}, Size {{ $item['size'] ?? 'N/A' }}</p>
                        <p>₱{{ number_format($item['price'], 2) }}</p>
                    </div>

                    <div class="quantity-payment">
    <div class="quantity-container">
        <label>Quantity</label>
        <div class="quantity-control">
            <button type="button" class="qty-btn" onclick="updateQuantity(this, -1)">−</button>
            <input type="number" name="items[{{ $index }}][quantity]" value="{{ $item['quantity'] ?? 1 }}" min="1" class="qty-input" />
            <button type="button" class="qty-btn" onclick="updateQuantity(this, 1)">+</button>
        </div>
    </div>

    <!-- 🧾 PAYMENT METHOD beside quantity -->
    <div class="payment-choice">
        <label>Payment</label>
        <select name="items[{{ $index }}][payment_method]" class="payment-select">
            <option value="cod" {{ old('payment_method', 'cod') == 'cod' ? 'selected' : '' }}>Cash on Delivery</option>
            <option value="gcash" {{ old('payment_method') == 'gcash' ? 'selected' : '' }}>GCash</option>
            <option value="bank" {{ old('payment_method') == 'bank' ? 'selected' : '' }}>Bank Transfer</option>
        </select>
    </div>
</div>


                    <div class="subtotal-box">
                        <p>₱<span class="subtotal">{{ number_format($item['price'] * ($item['quantity'] ?? 1), 2) }}</span></p>
                    </div>

                    <input type="hidden" name="items[{{ $index }}][id]" value="{{ $item['id'] }}">
<input type="hidden" name="items[{{ $index }}][color]" value="{{ $item['color'] ?? '' }}">
<input type="hidden" name="items[{{ $index }}][size]" value="{{ $item['size'] ?? '' }}">
<input type="hidden" name="items[{{ $index }}][name]" value="{{ $item['name'] }}">
<input type="hidden" name="items[{{ $index }}][image]" value="{{ $item['image'] }}">
<input type="hidden" name="items[{{ $index }}][price]" value="{{ $item['price'] }}">

                </div>
            @endforeach
        </div>

        <!-- SUMMARY -->
        <div class="summary">
            <p>Product Total: ₱<span id="productTotal">{{ number_format($subtotal, 2) }}</span></p>
            <p>Shipping Fee: ₱<span id="shipping">{{ number_format($shipping, 2) }}</span></p>
            <hr>
            <p><strong>Grand Total: ₱<span id="grandTotal">{{ number_format($grandTotal, 2) }}</span></strong></p>
        </div>

        <button type="submit" class="checkout-btn">Confirm & Place Order</button>
    </form>
</div>




<script>
function updateQuantity(btn, delta) {
    const item = btn.closest('.product-item');
    const input = item.querySelector('.qty-input');
    const subtotalEl = item.querySelector('.subtotal');

    let qty = parseInt(input.value) + delta;
    if (qty < 1) qty = 1;
    input.value = qty;

    const price = parseFloat(item.dataset.price);
    const newSubtotal = price * qty;
    subtotalEl.textContent = newSubtotal.toLocaleString('en-PH', { minimumFractionDigits: 2 });

    recalcTotals();
}

function recalcTotals() {
    let subtotal = 0;
    document.querySelectorAll('.product-item').forEach(item => {
        const price = parseFloat(item.dataset.price);
        const qty = parseInt(item.querySelector('.qty-input').value);
        subtotal += price * qty;
    });

    const shipping = subtotal < 3000 ? 150 : (subtotal < 8000 ? 50 : 0);
    const grand = subtotal + shipping;

    document.getElementById('productTotal').textContent = subtotal.toLocaleString('en-PH', { minimumFractionDigits: 2 });
    document.getElementById('shipping').textContent = shipping.toLocaleString('en-PH', { minimumFractionDigits: 2 });
    document.getElementById('grandTotal').textContent = grand.toLocaleString('en-PH', { minimumFractionDigits: 2 });
}

function toggleAddressEdit() {
    const section = document.getElementById("editAddress");
    section.style.display = section.style.display === "none" ? "block" : "none";
}
</script>

<script>
document.addEventListener('DOMContentLoaded', function() {
  // Only fill if Blade didn't render any items (meaning $items was empty)
  const bladeHasItems = document.querySelectorAll('.product-item').length > 0;
  if (bladeHasItems) return;

  const container = document.querySelector('.product-list');
  container.innerHTML = '<h3>Products Ordered</h3>';

  const cart = JSON.parse(localStorage.getItem('cart')) || [];
  if (cart.length === 0) {
    container.innerHTML += '<p>Your cart is empty.</p>';
    return;
  }

  let subtotal = 0;

  cart.forEach((item, index) => {
    const price = parseFloat(item.price.replace(/[₱,]/g, ''));
    subtotal += price * (item.quantity || 1);

    container.innerHTML += `
      <div class="product-item" data-price="${price}">
        <img src="${item.image}" alt="${item.name}">
        <div class="product-info">
          <h4>${item.name}</h4>
          <p>Variation: ${item.color ?? 'N/A'}, Size ${item.size ?? 'N/A'}</p>
          <p>${item.price}</p>
        </div>
        <div class="quantity-container">
          <label>Quantity</label>
          <div class="quantity-control">
            <button type="button" class="qty-btn" onclick="updateQuantity(this, -1)">−</button>
            <input type="number" value="${item.quantity || 1}" min="1" class="qty-input" />
            <button type="button" class="qty-btn" onclick="updateQuantity(this, 1)">+</button>
          </div>
        </div>
        <div class="subtotal-box">
          <p>₱<span class="subtotal">${(price * (item.quantity || 1)).toLocaleString('en-PH', { minimumFractionDigits: 2 })}</span></p>
        </div>
      </div>
    `;
  });

  const shipping = subtotal < 3000 ? 150 : (subtotal < 8000 ? 50 : 0);
  const grand = subtotal + shipping;

  document.getElementById('productTotal').textContent = subtotal.toLocaleString('en-PH', { minimumFractionDigits: 2 });
  document.getElementById('shipping').textContent = shipping.toLocaleString('en-PH', { minimumFractionDigits: 2 });
  document.getElementById('grandTotal').textContent = grand.toLocaleString('en-PH', { minimumFractionDigits: 2 });
});
</script>

@endsection
