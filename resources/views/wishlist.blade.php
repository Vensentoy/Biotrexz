@extends('layouts.main')

@section('content')
<meta name="csrf-token" content="{{ csrf_token() }}">
<link rel="stylesheet" href="{{ asset('css/category.css') }}">

<style>
/* --- Buttons --- */
.add-to-cart, .buy-now {
  padding: 10px 20px;
  border: none;
  border-radius: 6px;
  cursor: pointer;
  font-weight: bold;
}
.add-to-cart { background: black; color: white; }
.buy-now { background: #e91e63; color: white; }

/* --- Wishlist Grid --- */
.wishlist-grid {
  display: flex;
  flex-wrap: wrap;
  gap: 18px;
  justify-content: flex-start;
  transition: justify-content 0.2s ease;
}
.wishlist-item {
  background: #fff;
  padding: 12px;
  border-radius: 10px;
  box-shadow: 0 6px 18px rgba(0,0,0,0.04);
  display: flex;
  flex-direction: column;
  align-items: center;
  text-align: center;
  max-width: 260px;
}
.image-wrap img {
  width: 100%;
  border-radius: 8px;
  transition: transform .25s ease, box-shadow .25s ease;
}
.image-wrap img:hover {
  transform: scale(1.04);
  box-shadow: 0 8px 24px rgba(0,0,0,0.08);
}
.actions {
  margin-top: 10px;
  display: flex;
  gap: 8px;
  justify-content: center;
}
.color-btn, .size-btn {
  margin: 5px; padding: 6px 12px;
  border: 1px solid #ccc; border-radius: 6px;
  background: white; cursor: pointer;
}
.color-btn.active, .size-btn.active {
  background: black; color: white; border-color: black;
}
</style>

<div class="wishlist-container" style="max-width:1200px;margin:40px auto;padding:20px;">
  <h1 style="font-size:28px;font-weight:bold;margin-bottom:20px;">My Wishlist 🖤</h1>

  @if($wishlist->isEmpty())
    <p style="text-align:center;color:#777;">Your wishlist is empty.</p>
  @else
    <div class="wishlist-grid">
      @foreach($wishlist as $item)
        <div id="wish-{{ $item->product_id }}" class="wishlist-item">
          <div class="image-wrap">
            <img src="{{ asset('images/' . $item->image) }}" alt="{{ $item->product_name }}">
          </div>

          <div class="product-name">{{ $item->product_name }}</div>
          <div class="product-price">₱{{ number_format($item->price, 2) }}</div>

          <div class="actions">
            <button class="remove-btn"
              onclick="removeWishlist({{ $item->product_id }})"
              style="background-color:#ff4444;color:white;border:none;padding:8px 12px;border-radius:8px;cursor:pointer;font-weight:bold;">
              Remove
            </button>

            <button class="addcart-btn"
              onclick="showProductModal({{ $item->product_id }}, '{{ addslashes($item->product_name) }}', {{ $item->price }}, '{{ $item->image }}')"
              style="background-color:black;color:white;border:none;padding:8px 12px;border-radius:8px;cursor:pointer;font-weight:bold;">
              Add to Cart 🛒
            </button>
          </div>
        </div>
      @endforeach
    </div>
  @endif
</div>

<!-- PRODUCT MODAL -->
<div id="productModal" class="modal" aria-hidden="true">
  <div class="modal-content" role="dialog" aria-modal="true">
    <span class="close-btn" aria-label="Close">&times;</span>
    <div class="modal-left">
      <img id="mainImage" src="" alt="Product Image" style="max-width:100%;border-radius:8px;">
      <div class="thumbnail-container" style="margin-top:10px;display:flex;flex-wrap:wrap;gap:8px;"></div>
    </div>
    <div class="modal-right">
      <h2 id="modalProductName"></h2>
      <p id="modalProductPrice"></p>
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
        <!--<button class="buy-btn">Buy Now</button>--><style>
          .add-to-cart,.buy-now,.buy-btn{flex:1;font-size:16px;border:none;border-radius:6px;padding:10px 0;cursor:pointer;transition:.3s;font-weight:bold}
        </style>
      </div>
    </div>
  </div>
</div>

<script>
/* -----------------------------------
   TOAST SYSTEM (Black & White Theme)
----------------------------------- */
function createToastContainer(pos) {
  let container = document.querySelector(`.toast-container.${pos}`);
  if (!container) {
    container = document.createElement("div");
    container.className = `toast-container ${pos}`;
    document.body.appendChild(container);
  }
  return container;
}
function showToast(message, type="info", options={}) {
  const pos = options.confirm ? "center-screen" : "right-below-header";
  const container = createToastContainer(pos);
  const toast = document.createElement("div");
  toast.className = `toast toast-${type}`;
  toast.innerHTML = message;

  if (options.confirm) {
    const actions = document.createElement("div");
    actions.className = "toast-actions";
    const yes = document.createElement("button");
    yes.textContent = "Yes"; yes.className = "toast-btn yes";
    yes.onclick = () => { options.onConfirm?.(); toast.remove(); };
    const cancel = document.createElement("button");
    cancel.textContent = "Cancel"; cancel.className = "toast-btn cancel";
    cancel.onclick = () => toast.remove();
    actions.append(yes, cancel);
    toast.appendChild(actions);
  }

  container.appendChild(toast);
  setTimeout(() => toast.classList.add("show"), 50);
  if (!options.confirm) {
    setTimeout(() => {
      toast.classList.remove("show");
      setTimeout(() => toast.remove(), 300);
    }, 3000);
  }
}
const toastCSS = document.createElement("style");
toastCSS.textContent = `
.toast-container { position:fixed; z-index:9999; display:flex; flex-direction:column; gap:12px; pointer-events:none; }
.toast-container.right-below-header { top:90px; right:20px; align-items:flex-end; }
.toast-container.center-screen { top:20%; left:50%; transform:translate(-50%,-120%); align-items:center}
.toast {
  background:#111; color:#fff; border-radius:14px; padding:24px 30px;
  font-weight:600; font-size:15px; opacity:0; transform:translateY(-20px) scale(.96);
  transition:all .35s ease; border:1px solid #444; box-shadow:0 8px 28px rgba(255,255,255,0.1);
  pointer-events:all; text-align:center;
}
.toast.show { opacity:1; transform:translateY(0) scale(1); }
.toast-success { border-left:4px solid #fff; }
.toast-warning { border-left:4px solid #888; }
.toast-error { border-left:4px solid #555; }
.toast-actions { display:flex; justify-content:center; gap:14px; margin-top:18px; }
.toast-btn { padding:8px 18px; border-radius:6px; font-weight:600; cursor:pointer; border:none; }
.toast-btn.yes { background:#fff; color:#000; }
.toast-btn.cancel { background:transparent; border:1px solid #fff; color:#fff; }
`;
document.head.appendChild(toastCSS);

/* -----------------------------------
   PRODUCT MODAL
----------------------------------- */
document.addEventListener("DOMContentLoaded", () => {
  const modal = document.getElementById("productModal");
  const closeBtn = modal.querySelector(".close-btn");
  const addBtn = modal.querySelector(".add-to-cart");
  let selectedProduct={}, selectedColor=null, selectedSize=null;

  function closeModal() { modal.style.display="none"; modal.setAttribute("aria-hidden","true"); }
  closeBtn.onclick = closeModal;
  window.onclick = e => { if (e.target===modal) closeModal(); };

  window.showProductModal = (id,name,price,img) => {
    selectedProduct={id,name,price,img};
    document.getElementById("modalProductName").textContent=name;
    document.getElementById("modalProductPrice").textContent="₱"+Number(price).toLocaleString();
    document.getElementById("mainImage").src="/images/"+img;
    modal.style.display="flex"; modal.setAttribute("aria-hidden","false");

    const colors=["Black","White","Navy Blue"];
    const sizes=["S","M","L","XL"];
    document.getElementById("colorOptions").innerHTML =
      colors.map(c=>`<button class="color-btn" data-color="${c}">${c}</button>`).join("");
    document.getElementById("sizeOptions").innerHTML =
      sizes.map(s=>`<button class="size-btn" data-size="${s}">${s}</button>`).join("");
  };

  document.addEventListener("click",e=>{
    if(e.target.classList.contains("color-btn")){
      document.querySelectorAll(".color-btn").forEach(b=>b.classList.remove("active"));
      e.target.classList.add("active"); selectedColor=e.target.dataset.color;
    }
    if(e.target.classList.contains("size-btn")){
      document.querySelectorAll(".size-btn").forEach(b=>b.classList.remove("active"));
      e.target.classList.add("active"); selectedSize=e.target.dataset.size;
    }
  });

  addBtn.onclick=()=>{
    if(!selectedColor||!selectedSize)
      return showToast("⚠ Please select both color and size.","warning");

    fetch("/cart/add",{
      method:"POST",
      headers:{
        "Content-Type":"application/json",
        "X-CSRF-TOKEN":document.querySelector('meta[name="csrf-token"]').content
      },
      body:JSON.stringify({
        product_id:selectedProduct.id,
        product_name:selectedProduct.name,
        price:selectedProduct.price,
        color:selectedColor,
        size:selectedSize,
        image:selectedProduct.img
      })
    })
    .then(r=>r.json())
    .then(d=>{
      if(d.success){ showToast("✓ Added to cart successfully.","success"); closeModal(); }
      else showToast("⚠ "+d.message,"warning");
    })
    .catch(()=>showToast("⚠ Error adding to cart.","error"));
  };
});

/* -----------------------------------
   REMOVE FROM WISHLIST
----------------------------------- */
function removeWishlist(productId){
  showToast(`
    <svg class="heart-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
      <path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5
      2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09
      C13.09 3.81 14.76 3 16.5 3
      19.58 3 22 5.42 22 8.5
      c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/>
    </svg>
    <div>Remove this item from your wishlist?</div>
  `,"warning",{
    confirm:true,
    onConfirm:()=>{
      fetch(`/wishlist/remove/${productId}`,{
        method:"DELETE",
        headers:{"X-CSRF-TOKEN":document.querySelector('meta[name="csrf-token"]').content}
      })
      .then(r=>r.json())
      .then(d=>{
        if(d.success){
          document.getElementById(`wish-${productId}`)?.remove();
          showToast("♥ Removed from wishlist.","success");
          if(!document.querySelectorAll(".wishlist-item").length)
            document.querySelector(".wishlist-grid").innerHTML="<p style='text-align:center;color:#777;'>Your wishlist is empty.</p>";
        } else showToast("⚠ "+d.message,"warning");
      })
      .catch(()=>showToast("⚠ Error removing item.","error"));
    }
  });
}

/* -----------------------------------
   GRID ALIGNMENT LOGIC
----------------------------------- */
document.addEventListener("DOMContentLoaded",()=>{
  const grid=document.querySelector(".wishlist-grid");
  function updateAlign(){
    const n=grid.querySelectorAll(".wishlist-item").length;
    grid.style.justifyContent = n<=1 ? "flex-start" : "center";
    grid.style.gap = n==2 ? "40px" : "18px";
  }
  updateAlign();
  new MutationObserver(updateAlign).observe(grid,{childList:true});
});
</script>
@endsection
