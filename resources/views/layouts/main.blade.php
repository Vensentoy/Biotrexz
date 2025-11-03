<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>Sharks Clothing</title>

  <link rel="stylesheet" href="{{ asset('css/style.css') }}">
  <script defer src="{{ asset('js/script.js') }}"></script>
  @stack('styles')
</head>

<body>
  
  <!-- HEADER -->
  <header>
    <nav class="navbar">
      <div class="nav-left">
        <a href="{{ url('/') }}" title="Home">
          <img src="{{ asset('images/shark-logo.png') }}" alt="Logo">
        </a>

        <ul>
          <li><a href="{{ url('/shoes') }}">SHOES</a></li>
          <li><a href="{{ url('/men') }}">MEN</a></li>
          <li><a href="{{ url('/women') }}">WOMEN</a></li>
          <li><a href="{{ url('/kids') }}">KIDS</a></li>
          <li><a href="{{ url('/outlets') }}">OUTLETS</a></li>
          <li class="logo-text">
            <img src="{{ asset('images/shark-text-logo.png') }}" alt="Shark Logo">
          </li>
        </ul>
      </div>

      <div class="nav-right">
        <!-- SVG Icons -->
        <svg style="display:none">
          <symbol id="icon-search" viewBox="0 0 18 19" fill="none">
            <path fill-rule="evenodd" clip-rule="evenodd"
              d="M11.03 11.68A5.784 5.784 0 112.85 3.5a5.784 5.784 0 018.18 8.18zm.26 1.12a6.78 6.78 0 11.72-.7l5.4 5.4a.5.5 0 11-.71.7l-5.41-5.4z"
              fill="currentColor"/>
          </symbol>

          <symbol id="icon-reset" viewBox="0 0 18 18" stroke="currentColor">
            <circle r="8.5" cy="9" cx="9" stroke-opacity="0.2"/>
            <path d="M6.83 6.83L1.17 1.17" stroke-linecap="round" stroke-linejoin="round" transform="translate(5 5)"/>
            <path d="M1.23 6.89L6.77 1.12" stroke-linecap="round" stroke-linejoin="round" transform="translate(5 5)"/>
          </symbol>
        </svg>


        <!-- SEARCH FORM -->
<search-form>
  <form action="{{ route('search') }}" method="GET" class="search-bar" id="searchBar">
    <button type="button" class="search-btn" id="searchBtn">
      <!-- Search Icon -->
      <svg xmlns="http://www.w3.org/2000/svg" class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor"
        stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
        <circle cx="11" cy="11" r="8"></circle>
        <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
      </svg>
    </button>

    <input type="text" name="query" placeholder="Search products..." class="search-input" />

    <button type="submit" class="go-btn">
      <svg xmlns="http://www.w3.org/2000/svg" class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor"
        stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
        <path d="M5 12h14M12 5l7 7-7 7" />
      </svg>
    </button>
  </form>
</search-form>
        <!-- Wishlist -->
        <a href="{{ url(path: '/wishlist') }}" title="Wishlist">
          <img src="{{ asset(path: 'images/heart.jpg') }}" alt="Wishlist">
        </a>

        <!-- Cart -->
        <a href="{{ url(path: '/cart') }}" title="Cart">
          <img src="{{ asset(path: 'images/cart.jpg') }}" alt="Cart">
        </a>

      <!-- Profile dropdown -->
<div style="position: relative; display: inline-block;">
  <button id="profileToggle" type="button" style="background:none; border:none; cursor:pointer; padding:0;">
    @php
      $profilePic = Auth::check() && Auth::user()->profile_picture
          ? asset('storage/' . Auth::user()->profile_picture)
          : asset('images/profile-icon.png');
    @endphp

    <img src="{{ $profilePic }}" 
         alt="Profile"
         style="
            width: 40px;
            height: 40px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid #000;
            transition: 0.3s ease;
            display: block;
         "
         onmouseover="this.style.opacity='0.85'"
         onmouseout="this.style.opacity='1'"
    />
  </button>

  <!-- DROPDOWN MENU -->
<div id="profileDropdown" style="
  position: absolute;
  top: 55px;
  right: 0;
  background: #fff;
  color: #000;
  border: 1px solid #ddd;
  border-radius: 10px;
  box-shadow: 0 4px 12px rgba(0,0,0,0.15);
  min-width: 180px;
  padding: 10px 0;
  display: none;
  z-index: 1000;
  font-family: 'Poppins', sans-serif;
">
  @auth
    <div style="padding: 10px 15px; border-bottom: 1px solid #eee; text-align:center;">
      <strong>Welcome, {{ Auth::user()->first_name }}!</strong>
    </div>

    <a href="{{ url('/myaccount') }}" 
       style="display:block; padding:10px 15px; color:#000; text-decoration:none; font-size:15px; transition:background 0.3s;"
       onmouseover="this.style.background='#f0f0f0'" 
       onmouseout="this.style.background='transparent'">
      My Account
    </a>

    <a href="{{ route('orders.list') }}" 
       style="display:block; padding:10px 15px; color:#000; text-decoration:none; font-size:15px; transition:background 0.3s;"
       onmouseover="this.style.background='#f0f0f0'" 
       onmouseout="this.style.background='transparent'">
      My Purchases
    </a>

    {{-- ✅ Admin Link (only for admins) --}}
@if (Auth::check() && Auth::user()->role === 'admin')
      <a href="{{ route('admin.dashboard') }}" 
         style="display:block; padding:10px 15px; color:#000; text-decoration:none; font-size:15px; font-weight:500; transition:background 0.3s;"
         onmouseover="this.style.background='#e6f4ea'" 
         onmouseout="this.style.background='transparent'">
        🛠 Admin Dashboard
      </a>

      <a href="{{ route('admin.orders') }}" 
         style="display:block; padding:10px 15px; color:#000; text-decoration:none; font-size:15px; font-weight:500; transition:background 0.3s;"
         onmouseover="this.style.background='#e6f4ea'" 
         onmouseout="this.style.background='transparent'">
        📦 Manage Orders
      </a>
    @endif

    <form action="{{ route('logout') }}" method="POST" style="margin:0;">
      @csrf
      <button type="submit" 
              style="width:100%; padding:10px 15px; background:none; border:none; text-align:left; color:#000; font-size:15px; cursor:pointer; transition:background 0.3s;"
              onmouseover="this.style.background='#f0f0f0'" 
              onmouseout="this.style.background='transparent'">
        Logout
      </button>
    </form>
  @else
    <a href="{{ url('/signin') }}" 
       style="display:block; padding:10px 15px; color:#000; text-decoration:none; font-size:15px; transition:background 0.3s;"
       onmouseover="this.style.background='#f0f0f0'" 
       onmouseout="this.style.background='transparent'">
      Sign In
    </a>
    <a href="{{ url('/register') }}" 
       style="display:block; padding:10px 15px; color:#000; text-decoration:none; font-size:15px; transition:background 0.3s;"
       onmouseover="this.style.background='#f0f0f0'" 
       onmouseout="this.style.background='transparent'">
      Register
    </a>
  @endauth
</div>

</div>

</div>

<!-- JS -->
<script>
document.addEventListener("DOMContentLoaded", function() {
  const profileToggle = document.getElementById("profileToggle");
  const dropdown = document.getElementById("profileDropdown");

  // Toggle dropdown visibility
  profileToggle.addEventListener("click", (e) => {
    e.stopPropagation();
    dropdown.style.display = dropdown.style.display === "block" ? "none" : "block";
  });

  // Close when clicking outside
  document.addEventListener("click", (e) => {
    if (!dropdown.contains(e.target) && e.target !== profileToggle) {
      dropdown.style.display = "none";
    }
  });
});
</script>


<!-- Overlay (added dynamically in JS) -->

    </nav>
  </header>

  <!-- MAIN CONTENT -->
  <main>
    @yield('content')
  </main>


  <!-- Main footer content -->
  <div class="footer-main">
    <div class="footer-column">
      <h2>SHARKS</h2>
      <p class="signup-label">SIGN UP FOR SHARKS UPDATE</p>
      <p class="signup-subtext">Subscribe for special offers and news</p>
      <div class="newsletter">
        <input type="email" placeholder="Input email address here">
        <button>Subscribe</button>
      </div>
      
    </div>

    <div class="footer-column">
      <h3>ABOUT SHARKS</h3>
      <ul>
        <li><a href="{{ route('footer.aboutus') }}">About Us</a></li>
        <li><a href="{{ route('footer.contactus') }}">Contact us</a></li>
        <li><a href="{{ route('footer.ourstore') }}">Our Store</a></li>
      </ul>
    </div>

    <div class="footer-column">
      <h3>SHOPPING ONLINE</h3>
      <ul>
        <li><a href="{{ route('footer.shipping') }}">Shipping</a></li>
        <li><a href="{{ route('footer.cookiespolicy') }}">Cookies Policy</a></li>
        <li><a href="{{ route('footer.faq') }}">F.A.Q</a></li>
      </ul>
    </div>

    <div class="footer-column">
      <h3>LEGAL</h3>
      <ul>
        <li><a href="{{ route('footer.terms&condition') }}">Terms & Conditions</a></li>
        <li><a href="{{ route('footer.returnpolicy') }}">Return Policy</a></li>
        <li><a href="{{ route('footer.privacypolicy') }}">Privacy Policy</a></li>
      </ul>
    </div>
      </div>
    </div>
  </div>

  <!-- Bottom copyright line -->
  <div class="footer-bottom">
    <p>Owned by <strong>sharks.com</strong></p>
  </div>
</footer>





<script>
document.addEventListener('DOMContentLoaded', () => {
  const profileInput = document.getElementById('profile_picture');
  const uploadForm = document.getElementById('profileUploadForm');
  const profileImage = document.getElementById('profileImage');
  const fileLabel = document.getElementById('fileLabel');

  // Live preview before upload
  if (profileInput) {
    profileInput.addEventListener('change', () => {
      const file = profileInput.files[0];
      if (file) {
        const reader = new FileReader();
        reader.onload = (e) => {
          profileImage.src = e.target.result; // preview image
        };
        reader.readAsDataURL(file);
        fileLabel.textContent = `Selected: ${file.name}`;
      }
    });
  }

  // AJAX upload
  if (uploadForm) {
    uploadForm.addEventListener('submit', (e) => {
      e.preventDefault();
      const formData = new FormData(uploadForm);

      // Keep current preview visible while uploading
      profileImage.style.opacity = '0.6';

      fetch(uploadForm.action, {
        method: 'POST',
        body: formData,
        headers: {
          'X-Requested-With': 'XMLHttpRequest',
          'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        }
      })
      .then(res => res.json())
      .then(data => {
        profileImage.style.opacity = '1';
        if (data.success && data.url) {
          // ✅ Force refresh with new uploaded image (no cache)
          profileImage.src = data.url + '?t=' + new Date().getTime();
          fileLabel.textContent = 'Upload complete ✔';
        } else {
          alert('Upload failed — please try again.');
        }
      })
      .catch(err => {
        profileImage.style.opacity = '1';
        console.error(err);
        alert('An error occurred.');
      });
    });
  }

document.addEventListener('DOMContentLoaded', () => {
  const profileToggle = document.getElementById('profileToggle');
  const sideMenu = document.getElementById('sideMenu');
  let overlay = document.getElementById('menuOverlay');

  if (!overlay) {
    overlay = document.createElement('div');
    overlay.id = 'menuOverlay';
    document.body.appendChild(overlay);
  }

  const toggleMenu = () => {
    sideMenu.classList.toggle('active');
    overlay.classList.toggle('active');
  };

  profileToggle.addEventListener('click', toggleMenu);
  overlay.addEventListener('click', toggleMenu);
});


});
</script>


<script>
document.addEventListener('DOMContentLoaded', () => {
  const removeForm = document.getElementById('removeProfileForm');
  const profileImage = document.getElementById('profileImage');

  if (removeForm) {
    removeForm.addEventListener('submit', (e) => {
      e.preventDefault();

      fetch(removeForm.action, {
        method: 'POST',
        headers: {
          'X-Requested-With': 'XMLHttpRequest',
          'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        }
      })
      .then(res => res.json())
      .then(data => {
        if (data.success && data.url) {
          profileImage.src = data.url + '?t=' + new Date().getTime(); // instantly refresh
          alert(data.message);
        }
      })
      .catch(err => console.error(err));
    });
  }
});
</script>


<style>
#sideMenu {
  position: fixed;
  top: 0;
  right: -220px; /* hidden by default */
  width: 220px;  /* smaller width */
  height: 100%;
  background: #fff;
  box-shadow: -2px 0 10px rgba(0,0,0,0.15);
  transition: right 0.3s ease-in-out;
  z-index: 1000;
  padding: 20px;
  border-radius: 10px 0 0 10px;
}

#sideMenu.active {
  right: 0; /* show */
}

#menuOverlay {
  position: fixed;
  inset: 0;
  background: rgba(0,0,0,0.3);
  display: none;
  z-index: 999;
  transition: opacity 0.3s ease;
}

#menuOverlay.active {
  display: block;
  opacity: 1;
}

#sideMenu h2 {
  font-weight: 600;
  letter-spacing: 1px;
  color: #fff;
}

#sideMenu button, 
#sideMenu a {
  font-family: "Poppins", sans-serif;
}

#sideMenu img {
  transition: transform 0.3s ease;
}

#sideMenu img:hover {
  transform: scale(1.05);
}

</style>
<script>
  window.isLoggedIn = {{ Auth::check() ? 'true' : 'false' }};
</script>
<script defer src="{{ asset('js/category.js') }}"></script>

</body>
</html>
























<style>
/* --- Toast Container --- */
.toast {
  position: fixed;
  top: 30px;
  left: 50%;
  transform: translateX(-50%) translateY(-20px);
  background: #111;
  color: #fff;
  padding: 14px 26px;
  border-radius: 30px;
  font-family: 'Poppins', sans-serif;
  font-size: 15px;
  box-shadow: 0 4px 12px rgba(0,0,0,0.25);
  opacity: 0;
  transition: all 0.4s ease;
  z-index: 9999;
}
.toast.show {
  opacity: 1;
  transform: translateX(-50%) translateY(0);
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function () {
  const newsletter = document.querySelector('.newsletter');
  if (!newsletter) return;

  const emailInput = newsletter.querySelector('input[type="email"]');
  const subscribeBtn = newsletter.querySelector('button');

  // ✅ Reusable Toast Function
  function showToast(message, bgColor = '#111') {
    const toast = document.createElement('div');
    toast.className = 'toast';
    toast.textContent = message;
    toast.style.background = bgColor;

    document.body.appendChild(toast);

    // Animate in
    requestAnimationFrame(() => toast.classList.add('show'));

    // Auto-hide after 3 seconds
    setTimeout(() => {
      toast.classList.remove('show');
      setTimeout(() => toast.remove(), 400);
    }, 3000);
  }

  // ✅ Subscribe button behavior
  subscribeBtn.addEventListener('click', function (e) {
    e.preventDefault();

    const email = emailInput.value.trim();

    if (email === '') {
      showToast('⚠ Please enter your email', '#b02a37'); // red alert
      return;
    }

    showToast('✓ Thank you for subscribing!', '#000000ff'); // green alert
    emailInput.value = '';
  });
});





</script>