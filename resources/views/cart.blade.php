@extends('layouts.main')

@section('content')
<style>
/* ——— CART STYLES ——— */
.cart-container {
  width: 90%;
  max-width: 1100px;
  margin: 40px auto;
  background: #fff;
  border-radius: 6px;
  box-shadow: 0 1px 4px rgba(0,0,0,0.1);
  padding-bottom: 20px;
}
.cart-header {
  display: grid;
  grid-template-columns: 50px 120px 1fr 120px 150px 120px 100px;
  background: #fafafa;
  border-bottom: 1px solid #ddd;
  padding: 12px 20px;
  font-weight: bold;
  color: #555;
  font-size: 14px;
  align-items: center;
}
.cart-item {
  display: grid;
  grid-template-columns: 50px 120px 1fr 120px 150px 120px 100px;
  align-items: center;
  padding: 15px 20px;
  border-bottom: 1px solid #eee;
}
.cart-item img {
  width: 80px; height: 80px;
  object-fit: cover;
  border-radius: 6px;
  border: 1px solid #ddd;
}
.item-info { display: flex; flex-direction: column; gap: 4px; }
.item-info p { margin: 0; color: #555; font-size: 13px; }
.item-info strong { color: #222; }
.price, .total { font-weight: 600; color: #000000ff; }
.qty-control { display: flex; align-items: center; gap: 5px; }
.qty-control button {
  width: 28px; height: 28px;
  border: 1px solid #ccc;
  background: #fff; cursor: pointer;
  border-radius: 3px; font-size: 16px;
}
.qty-control button:hover { background: #f2f2f2; }
.qty-control input {
  width: 40px; text-align: center;
  border: 1px solid #ccc; border-radius: 4px;
  height: 28px;
}
.delete-btn {
  background: none; border: none;
  color: #000000ff; cursor: pointer;
  font-size: 13px;
}
.delete-btn:hover { text-decoration: underline; }
.cart-summary {
  display: flex;
  justify-content: flex-end;
  align-items: center;
  padding: 20px; gap: 20px;
  background: #fafafa;
  border-top: 1px solid #eee;
}
.cart-summary .total-text { font-weight: bold; font-size: 16px; }
.cart-summary .total-amount { color: #000000ff; font-size: 18px; font-weight: bold; }
.checkout-all-btn {
  background: #000000ff;
  color: white; border: none;
  padding: 10px 25px;
  border-radius: 5px;
  cursor: pointer;
}
.checkout-all-btn:disabled {
  background: #ccc;
  cursor: not-allowed;
}
.checkout-all-btn:hover:not(:disabled) { background: #000; }
/* Toast + Modal */
#orderModal {
  position: fixed; top: 0; left: 0;
  width: 100%; height: 100%;
  background: rgba(0,0,0,0.4);
  display: none;
  justify-content: center;
  align-items: center;
  z-index: 2000;
}
#orderModalContent {
  background: white; padding: 30px;
  border-radius: 10px; text-align: center;
  width: 320px;
  box-shadow: 0 2px 10px rgba(0,0,0,0.2);
}
#cart-toast {
  position: fixed; top: 80px; right: 40px;
  background: #000000ff; color: #fff;
  padding: 14px 20px; border-radius: 8px;
  font-size: 14px;
  box-shadow: 0 4px 12px rgba(0,0,0,0.2);
  display: none; z-index: 3000;
  animation: fadeInOut 3s ease forwards;
}
@keyframes fadeInOut {
  0% { opacity: 0; transform: translateY(-10px); }
  10%, 90% { opacity: 1; transform: translateY(0); }
  100% { opacity: 0; transform: translateY(-10px); }
}
</style>

<div class="cart-container">
  <h1 style="padding:20px;">Your Cart</h1>

  @if(count($cart) > 0)
  <div class="cart-header">
    <div><input type="checkbox" id="select-all"></div>
    <div>Product</div>
    <div>Product Name</div>
    <div>Unit Price</div>
    <div>Quantity</div>
    <div>Total Price</div>
    <div>Action</div>
  </div>

  @foreach($cart as $index => $item)
  <div class="cart-item"
       id="item-{{ $item['id'] }}"
       data-id="{{ $item['id'] }}"
       data-product-id="{{ $item['id'] }}"
       data-color="{{ $item['color'] }}"
       data-size="{{ $item['size'] }}"
       data-image="{{ $item['image'] }}">
    <div><input type="checkbox" class="select-item" value="{{ $item['id'] }}"></div>
    <div><img src="{{ asset('images/' . $item['image']) }}" alt="{{ $item['name'] }}"></div>
    <div class="item-info">
      <strong class="product-name">{{ $item['name'] }}</strong>
      <p>Color: {{ $item['color'] }}</p>
      <p>Size: {{ $item['size'] }}</p>
    </div>
    <div class="price">₱{{ number_format($item['price'], 2) }}</div>
    <div class="qty-control">
      <button onclick="updateQuantity('{{ $item['id'] }}', -1)">−</button>
      <input type="text" class="quantity" id="qty-{{ $item['id'] }}" value="{{ $item['quantity'] }}" readonly>
      <button onclick="updateQuantity('{{ $item['id'] }}', 1)">+</button>
    </div>
    <div class="total" id="total-{{ $item['id'] }}">₱{{ number_format($item['price'] * $item['quantity'], 2) }}</div>
    <div>
      <button class="delete-btn" onclick="removeItem('{{ $item['id'] }}')">Delete</button>
    </div>
  </div>
  @endforeach

  <div class="cart-summary">
    <div class="total-text">Total:</div>
    <div class="total-amount" id="grand-total">₱{{ number_format($total, 2) }}</div>
    <form action="{{ route('checkout.store') }}" method="POST" id="checkoutSelectedForm">
      @csrf
      <input type="hidden" name="items" id="checkoutItems">
      <button type="submit" id="checkoutBtn" class="checkout-all-btn" disabled>Checkout</button>
    </form>
  </div>
  @else
  <p style="padding:20px;">Your cart is empty.</p>
  @endif
</div>

<!-- Toast Popup -->
<div id="cart-toast"><span id="cart-toast-message"></span></div>

<!-- Order Modal -->
<div id="orderModal">
  <div id="orderModalContent">
    <h2>Thanks for your order!</h2>
    <p>Have payment ready when your order arrives.</p>
    <button id="viewOrderBtn"
      style="background:#e6e6e6;border:none;padding:10px 20px;margin-top:10px;border-radius:6px;cursor:pointer;font-weight:500;">
      View Order
    </button>
  </div>
</div>

<script>
/* ——— HELPERS ——— */
function parseCurrency(str){return parseFloat(str.replace(/[^0-9.]/g,''))||0;}
function formatCurrency(amount){return '₱'+parseFloat(amount).toFixed(2).replace(/\d(?=(\d{3})+\.)/g,'$&,');}
function showCartToast(message,type="success"){
  const toast=document.getElementById("cart-toast"),msg=document.getElementById("cart-toast-message");
  let bg="#000000ff";if(type==="error")bg="#d9534f";if(type==="info")bg="#0275d8";
  toast.style.background=bg;msg.textContent=message;toast.style.display="block";
  toast.style.animation="none";void toast.offsetWidth;toast.style.animation="fadeInOut 3s ease forwards";
  setTimeout(()=>toast.style.display="none",3000);
}

/* ——— QUANTITY UPDATE ——— */
function updateQuantity(id,change){
  const qty=document.getElementById('qty-'+id);
  if(!qty)return;
  let val=Math.max(1,(parseInt(qty.value)||0)+change);
  qty.value=val;
  const row=document.getElementById('item-'+id);
  const price=parseCurrency(row.querySelector('.price').textContent);
  row.querySelector('.total').textContent=formatCurrency(price*val);
  updateGrandTotal();
}

/* ——— TOTAL ——— */
function updateGrandTotal(){
  let total=0;document.querySelectorAll('.total').forEach(el=>total+=parseCurrency(el.textContent));
  document.getElementById('grand-total').textContent=formatCurrency(total);
}

/* ——— REMOVE ITEM ——— */
function removeItem(id){
  const el=document.getElementById('item-'+id);if(!el)return;
  el.style.transition='opacity 0.4s ease, transform 0.4s ease';
  el.style.opacity='0';el.style.transform='translateY(-10px)';
  setTimeout(()=>{el.remove();updateGrandTotal();updateCheckoutButton();},400);

  fetch(`/cart/remove/${id}`,{
    method:'DELETE',
    headers:{'X-CSRF-TOKEN':document.querySelector('meta[name="csrf-token"]').content}
  })
  .then(r=>r.json())
  .then(d=>{if(d.success)showCartToast('🗑️ Item removed.');else showCartToast('⚠️ Failed to delete.','error');})
  .catch(()=>showCartToast('⚠️ Network error.','error'));
}

/* ——— SELECTION LOGIC ——— */
const selectAll = document.getElementById('select-all');
const selectItems = document.querySelectorAll('.select-item');
const checkoutBtn = document.getElementById('checkoutBtn');

selectAll?.addEventListener('change', () => {
  selectItems.forEach(cb => cb.checked = selectAll.checked);
  updateCheckoutButton();
});

selectItems.forEach(cb => cb.addEventListener('change', () => {
  const allChecked = [...selectItems].every(c => c.checked);
  selectAll.checked = allChecked;
  updateCheckoutButton();
}));

function updateCheckoutButton(){
  const selected = document.querySelectorAll('.select-item:checked').length;
  const totalItems = document.querySelectorAll('.select-item').length;

  if(selected === 0){
    checkoutBtn.textContent = 'Checkout';
    checkoutBtn.disabled = true;
  } else if(selected === totalItems){
    checkoutBtn.textContent = 'Checkout All Items';
    checkoutBtn.disabled = false;
  } else {
    checkoutBtn.textContent = 'Checkout Selected Items';
    checkoutBtn.disabled = false;
  }
}

/* ——— CHECKOUT SELECTED ——— */
document.getElementById('checkoutSelectedForm').addEventListener('submit', function (e) {
  e.preventDefault();

  const selected = document.querySelectorAll('.select-item:checked');
  if (selected.length === 0) {
    showCartToast('Please select at least one item.','error');
    return;
  }

  const items = [];
  selected.forEach(cb => {
    const item = document.getElementById('item-' + cb.value);
    const qtyInput = item.querySelector('.quantity');
    items.push({
      id: item.dataset.id,
      name: item.querySelector('.product-name').textContent.trim(),
      price: parseCurrency(item.querySelector('.price').textContent),
      quantity: parseInt(qtyInput.value),
      color: item.dataset.color || null,
      size: item.dataset.size || null,
      image: item.dataset.image || null
    });
  });

  fetch('{{ route("checkout.cart") }}', {
    method: 'POST',
    headers: {
      'Content-Type': 'application/json',
      'X-CSRF-TOKEN': '{{ csrf_token() }}'
    },
    body: JSON.stringify({ items })
  })
  .then(res => res.json())
  .then(data => {
    if (data.success) {
      window.location.href = '{{ url("/checkout") }}';
    } else {
      showCartToast(data.message || 'Checkout failed.','error');
    }
  })
  .catch(() => showCartToast('Something went wrong.','error'));
});

/* ——— VIEW ORDER BUTTON ——— */
document.getElementById('viewOrderBtn').addEventListener('click',()=>window.location.href='/orders');
</script>
@endsection
