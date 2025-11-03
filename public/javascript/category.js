document.addEventListener('DOMContentLoaded', function () {

  /* -----------------------------
     HELPER: CSRF TOKEN
  ----------------------------- */
  function getCsrf() {
    const m = document.querySelector('meta[name="csrf-token"]');
    return m ? m.getAttribute('content') : '';
  }

  /* -----------------------------
     FAVORITES SETUP (per user)
  ----------------------------- */
  const categoryName = document.querySelector('h1')?.textContent.trim().toLowerCase().replace(/\s+/g, '_') || 'general';
  const userKey = window.userId
    ? `favorites_${window.userId}_${categoryName}`
    : `favorites_guest_${categoryName}`;
  let favorites = JSON.parse(localStorage.getItem(userKey) || '[]');

  function saveFavorites() {
    localStorage.setItem(userKey, JSON.stringify(favorites));
  }

  /* -----------------------------
     UPDATE FAVORITE ICONS
  ----------------------------- */
  function updateFavoriteIcons() {
    document.querySelectorAll('.product-card').forEach(card => {
      const fav = card.querySelector('.favorite');
      const id = String(card.dataset.id);
      const isFav = favorites.includes(id);
      fav.innerHTML = isFav ? '♥' : '♡';
      fav.classList.toggle('filled', isFav);
    });
  }

  /* -----------------------------
     TOGGLE FAVORITE (TOAST VERSION)
  ----------------------------- */
  function toggleFavorite(card, fav) {
    const id = String(card.dataset.id);
    const name = card.querySelector('.product-name')?.textContent.trim() || '';
    const price = card.querySelector('.price')?.dataset.baseprice || '';

    let image = '';
    const product = (window.PRODUCTS || []).find(p => String(p.id) === id);
    if (product && Array.isArray(product.images) && product.images.length > 0) {
      image = product.images[0].split('/').pop();
    } else {
      image = card.querySelector('img')?.src.split('/').pop() || '';
    }

    const isFav = fav.classList.toggle('filled');
    fav.innerHTML = isFav ? '♥' : '♡';

    if (isFav) {
      if (favorites.includes(id)) {
        showToast('⚠️ Already in wishlist', 'top-right');
        return;
      }
      favorites.push(id);
      saveFavorites();

      fetch('/wishlist/add', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'X-CSRF-TOKEN': getCsrf()
        },
        body: JSON.stringify({
          product_id: id,
          product_name: name,
          price,
          image
        })
      })
        .then(res => res.json())
        .then(data => {
          if (data.success) {
            showToast('✓ Added to wishlist', 'top-right');
          } else if (data.message?.toLowerCase().includes('exists')) {
            showToast('⚠️ Already in wishlist', 'top-right');
          } else {
            console.warn('Wishlist add failed:', data.message);
          }
        })
        .catch(err => console.error('Wishlist add error:', err));

    } else {
      showToast('❌ Removed from wishlist', 'top-right');
      favorites = favorites.filter(f => f !== id);
      saveFavorites();

      fetch(`/wishlist/remove/${id}`, {
        method: 'DELETE',
        headers: {
          'Content-Type': 'application/json',
          'X-CSRF-TOKEN': getCsrf()
        },
        body: JSON.stringify({ product_id: id })
      })
        .then(res => res.json())
        .then(data => {
          if (data.success) {
  // remove the wishlist item element
  const wishItem = document.getElementById(`wish-${id}`);
  if (wishItem) wishItem.remove();
window.dispatchEvent(new CustomEvent('wishlist-updated', { detail: { removedId: id } }));

  // clean up localStorage across all categories
  Object.keys(localStorage).forEach(key => {
    if (key.startsWith('favorites_')) {
      const favs = JSON.parse(localStorage.getItem(key) || '[]');
      const updated = favs.filter(favId => favId !== String(id));
      localStorage.setItem(key, JSON.stringify(updated));
    }
  });

  // trigger storage event manually to update hearts if open in another tab
  window.dispatchEvent(new Event('storage'));

  // optional: show empty wishlist message if none remain
  if (!document.querySelectorAll('.wishlist-item').length) {
    document.querySelector('.wishlist-grid').innerHTML =
      "<p style='text-align:center;color:#777;'>Your wishlist is empty.</p>";
  }

  showToast('❌ Removed from wishlist', 'top-right');
}

        })
        .catch(err => console.error('Wishlist remove error:', err));
    }
  }

  /* -----------------------------
     FAVORITE CLICK HANDLER FIX
     (prevents modal trigger)
  ----------------------------- */
  document.querySelectorAll('.favorite').forEach(fav => {
    fav.addEventListener('click', e => {
      e.stopPropagation(); // Prevent triggering product modal
      const card = fav.closest('.product-card');
      if (card) toggleFavorite(card, fav);
    });
  });

  /* -----------------------------
     SYNC FAVORITES FROM DATABASE
  ----------------------------- */
  if (window.userId) {
    fetch('/wishlist/fetch')
      .then(res => res.json())
      .then(serverFavorites => {
        const serverIds = serverFavorites.map(f => String(f));
        favorites = Array.from(new Set([...favorites, ...serverIds]));
        saveFavorites();
        updateFavoriteIcons();
      })
      .catch(err => console.error('Failed to sync wishlist:', err));
  }

  /* -----------------------------
     INITIALIZE ON LOAD
  ----------------------------- */
  updateFavoriteIcons();

  /* -----------------------------
     PRODUCT MODAL LOGIC
  ----------------------------- */
  const modal = document.getElementById('productModal');
  if (!modal) return;

  const mainImage = document.getElementById('mainImage');
  const thumbs = ['thumb1', 'thumb2', 'thumb3'].map(id => document.getElementById(id));
  const modalProductName = document.getElementById('modalProductName');
  const modalProductPrice = document.getElementById('modalProductPrice');
  const colorOptions = document.getElementById('colorOptions');
  const sizeOptions = document.getElementById('sizeOptions');
  const closeBtn = document.querySelector('.close-btn');
  const products = window.PRODUCTS || [];

  function openProductModal(productId) {
    const p = products.find(pr => String(pr.id) === String(productId));
    if (!p) return;

    modal.dataset.productId = p.id;
    mainImage.src = p.images[0];

    thumbs.forEach((t, i) => {
      if (p.images[i]) {
        t.src = p.images[i];
        t.style.display = 'inline-block';
      } else {
        t.style.display = 'none';
      }
    });

    modalProductName.textContent = p.name;
    modalProductPrice.textContent = p.price;

    colorOptions.innerHTML = '';
    p.colors.forEach(color => {
      const span = document.createElement('span');
      span.textContent = color;
      span.onclick = () => {
        colorOptions.querySelectorAll('span').forEach(s => s.classList.remove('selected'));
        span.classList.add('selected');
      };
      colorOptions.appendChild(span);
    });

    sizeOptions.innerHTML = '';
    p.sizes.forEach(size => {
      const span = document.createElement('span');
      if (p.soldOut.includes(size)) {
        span.textContent = `${size} (Sold Out)`;
        span.classList.add('size-soldout');
      } else {
        span.textContent = size;
        span.onclick = () => {
          sizeOptions.querySelectorAll('span').forEach(s => s.classList.remove('selected'));
          span.classList.add('selected');
        };
      }
      sizeOptions.appendChild(span);
    });

    modal.style.display = 'flex';
    modal.setAttribute('aria-hidden', 'false');
  }

  // Open modal only when clicking the product image (not favorite)
  // Open modal when clicking anywhere inside the product card except the favorite icon
document.addEventListener('click', e => {
  // Ignore clicks on the heart
  if (e.target.closest('.favorite')) return;

  // Detect clicks inside a product card
  const card = e.target.closest('.product-card');
  if (!card) return;

  // Only open modal if they clicked inside the image area or name area
  const clickedInImageOrName =
    e.target.closest('img') ||
    e.target.classList.contains('product-name') ||
    e.target.closest('.product-name');

  if (clickedInImageOrName) {
    openProductModal(card.dataset.id);
  }
});


  // Thumbnail switching
  thumbs.forEach(thumb => {
    thumb.addEventListener('click', () => {
      if (thumb.src) mainImage.src = thumb.src;
    });
  });

  // Close modal
  closeBtn.addEventListener('click', () => {
    modal.style.display = 'none';
    modal.setAttribute('aria-hidden', 'true');
  });

  window.addEventListener('click', e => {
    if (e.target === modal) {
      modal.style.display = 'none';
      modal.setAttribute('aria-hidden', 'true');
    }
  });

  /* -----------------------------
     ADD TO CART + BUY NOW LOGIC
  ----------------------------- */
  const addToCartBtn = document.querySelector('.add-to-cart');
  const buyNowBtn = document.querySelector('.buy-btn');

  async function postAddToCart(payload) {
    try {
      const res = await fetch('/cart/add', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'Accept': 'application/json',
          'X-CSRF-TOKEN': getCsrf()
        },
        body: JSON.stringify(payload),
        credentials: 'same-origin'
      });

      if (!res.ok) {
        let errText = 'Request failed.';
        try {
          const j = await res.json();
          errText = j.message || errText;
        } catch (_) {
          if (res.status === 419) errText = 'Session expired. Please refresh.';
          if (res.status === 401) errText = 'Please login to add items.';
        }
        return { success: false, message: errText };
      }

      return await res.json();
    } catch (err) {
      console.error('Cart error:', err);
      return { success: false, message: 'Network error. Please check your connection.' };
    }
  }

  function getSelectedOptions() {
    const color = colorOptions.querySelector('.selected');
    const size = sizeOptions.querySelector('.selected');
    return { color, size };
  }

  /* -----------------------------
   ADD TO CART + BUY NOW (works even after modal opens)
----------------------------- */
document.addEventListener('click', async e => {
  const target = e.target;

  // ========== ADD TO CART ==========
  if (target.classList.contains('add-to-cart')) {
    if (!window.isLoggedIn) {
      alert('Please log in to add items to your cart.');
      window.location.href = '/signin';
      return;
    }

    const color = document.querySelector('#colorOptions .selected');
    const size = document.querySelector('#sizeOptions .selected');
    if (!color || !size) {
      alert('Please select a color and size.');
      return;
    }

    const modal = document.getElementById('productModal');
    const productId = modal.dataset.productId;
    const product = (window.PRODUCTS || []).find(p => String(p.id) === String(productId));
    if (!product) {
      alert('Product not found.');
      return;
    }

    const payload = {
      product_id: product.id,
      product_name: product.name,
      price: product.price.replace(/[₱,]/g, '').trim(),
      image: product.images[0].split('/').pop(),
      color: color.textContent,
      size: size.textContent
    };

    try {
      const res = await fetch('/cart/add', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'Accept': 'application/json',
          'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        },
        body: JSON.stringify(payload)
      });

      const data = await res.json();
      if (data.success) {
        showToast('✓ Added to cart', 'top-right');
        modal.style.display = 'none';
      } else {
        alert(data.message || 'Failed to add to cart.');
      }
    } catch (err) {
      console.error(err);
      alert('Something went wrong while adding to cart.');
    }
  }

  // ========== BUY NOW ==========
  if (target.classList.contains('buy-btn')) {
    if (!window.isLoggedIn) {
      alert('Please log in to proceed with purchase.');
      window.location.href = '/signin';
      return;
    }

    const color = document.querySelector('#colorOptions .selected');
    const size = document.querySelector('#sizeOptions .selected');
    if (!color || !size) {
      alert('Please select a color and size before buying.');
      return;
    }

    const modal = document.getElementById('productModal');
    const productId = modal.dataset.productId;
    const selectedColor = color.textContent.trim();
    const selectedSize = size.textContent.trim();

    const url = `/checkout/${productId}?color=${encodeURIComponent(selectedColor)}&size=${encodeURIComponent(selectedSize)}`;
    window.location.href = url;
  }
});


  /* -----------------------------
     TOAST FUNCTION
  ----------------------------- */
  function showToast(message, position = 'top-right') {
    let toast = document.getElementById('toast');
    if (!toast) {
      toast = document.createElement('div');
      toast.id = 'toast';
      document.body.appendChild(toast);
    }

    toast.textContent = message;
    toast.className = `toast ${position}`;
    toast.classList.add('show');
    clearTimeout(window.toastTimer);
    window.toastTimer = setTimeout(() => {
      toast.classList.remove('show');
    }, 2500);
  }

  /* -----------------------------
     SYNC LOCAL FAVORITES (cross-tab)
  ----------------------------- */
  window.addEventListener("storage", function (e) {
    if (e.key && e.key.includes("favorites_")) {
      favorites = JSON.parse(localStorage.getItem(e.key) || "[]");
      updateFavoriteIcons();
    }
  });
  // Listen for manual wishlist updates (triggered by wishlist.blade.php)
window.addEventListener("wishlist-updated", function (e) {
  const removedId = e.detail?.removedId;
  if (removedId) {
    // Remove from local favorites
    favorites = favorites.filter(id => id !== String(removedId));
    saveFavorites();
    updateFavoriteIcons();
  }
});
/* -----------------------------
   HANDLE ADD TO CART + BUY NOW EVENTS
----------------------------- */
window.addEventListener("add-to-cart", async (e) => {
  const item = e.detail;
  if (!window.isLoggedIn) {
    alert("Please log in to add items to your cart.");
    window.location.href = "/signin";
    return;
  }

  try {
    const res = await fetch("/cart/add", {
      method: "POST",
      headers: {
        "Content-Type": "application/json",
        "Accept": "application/json",
        "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').content
      },
      body: JSON.stringify({
        product_id: item.id,
        product_name: item.name,
        price: item.price.replace(/[₱,]/g, '').trim(),
        color: item.color,
        size: item.size,
        image: item.image ? item.image.split('/').pop() : null
      })
    });

    const data = await res.json();
    if (data.success) {
      showToast("✓ Added to cart", "top-right");
      const modal = document.getElementById("productModal");
      modal.style.display = "none";
      modal.setAttribute("aria-hidden", "true");
    } else {
      alert(data.message || "Failed to add to cart.");
    }
  } catch (err) {
    console.error(err);
    alert("Something went wrong while adding to cart.");
  }
});

window.addEventListener("buy-now", (e) => {
  const item = e.detail;
  if (!window.isLoggedIn) {
    alert("Please log in to continue.");
    window.location.href = "/signin";
    return;
  }

  const url = `/checkout/${item.id}?color=${encodeURIComponent(item.color)}&size=${encodeURIComponent(item.size)}`;
  window.location.href = url;
});
/* -----------------------------
   HANDLE ADD TO CART + BUY NOW EVENTS
----------------------------- */
window.addEventListener("add-to-cart", async (e) => {
  const item = e.detail;

  // 🧩 Require login
  if (!window.isLoggedIn) {
    alert("Please log in to add items to your cart.");
    window.location.href = "/signin";
    return;
  }

  try {
    const res = await fetch("/cart/add", {
      method: "POST",
      headers: {
        "Content-Type": "application/json",
        "Accept": "application/json",
        "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').content
      },
      body: JSON.stringify({
        product_id: item.id,
        product_name: item.name,
        price: item.price.replace(/[₱,]/g, '').trim(),
        color: item.color,
        size: item.size,
        image: item.image ? item.image.split('/').pop() : null
      })
    });

    const data = await res.json();

    if (data.success) {
      showToast("✓ Added to cart", "top-right");
      const modal = document.getElementById("productModal");
      modal.style.display = "none";
      modal.setAttribute("aria-hidden", "true");
    } else {
      alert(data.message || "Failed to add to cart.");
    }
  } catch (err) {
    console.error("Add to cart error:", err);
    alert("Something went wrong while adding to cart.");
  }
});

window.addEventListener("buy-now", (e) => {
  const item = e.detail;

  if (!window.isLoggedIn) {
    alert("Please log in to continue.");
    window.location.href = "/signin";
    return;
  }

  const url = `/checkout/${item.id}?color=${encodeURIComponent(item.color)}&size=${encodeURIComponent(item.size)}`;
  window.location.href = url;
});

  

});
