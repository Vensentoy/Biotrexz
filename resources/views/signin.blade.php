@extends('layouts.main')

@section('content')
<div class="signin-container">
  <div class="signin-box">
    <!-- LEFT SIDE: SIGN-IN FORM -->
    <div class="signin-left">
      <h2>SIGN IN</h2>
      <p>If you have an account, sign in with your email address.</p>

      {{-- ✅ Modern Toast Notification --}}
      <div id="toast" class="toast">
        <div class="toast-icon">⚠️</div>
        <div class="toast-message">Error message</div>
        <div class="toast-progress"></div>
      </div>

      <form action="{{ route('signin') }}" method="POST" id="signinForm">
        @csrf
        <label for="email">EMAIL ADDRESS:</label>
        <input type="email" id="email" name="email" placeholder="Enter email address" required>

        <label for="password">ENTER YOUR PASSWORD:</label>
        <input type="password" id="password" name="password" placeholder="Enter your password" required>

        <a href="#" class="forgot-password">Forgot your password?</a>

        <button type="submit" class="btn-signin">SIGN IN</button>
      </form>
    </div>

    <div class="divider"></div>

    <!-- RIGHT SIDE: NEW CUSTOMER INFO -->
    <div class="signin-right">
      <h2>NEW CUSTOMER</h2>
      <p>
        By creating an account with our store, you will be able to move through
        the checkout process faster, store multiple shipping addresses, view and
        track your orders in your account, and more.
      </p>

      <a href="{{ url('/register') }}" class="btn-register">REGISTER</a>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
  const toast = document.getElementById('toast');
  const toastMessage = toast.querySelector('.toast-message');
  const progressBar = toast.querySelector('.toast-progress');

  function showToast(message, type = 'error') {
    toastMessage.textContent = message;

    toast.classList.remove('show', 'success', 'error');
    toast.classList.add('show', type);

    progressBar.style.animation = 'progress 3.5s linear forwards';

    setTimeout(() => {
      toast.classList.remove('show');
    }, 3500);
  }

  const form = document.getElementById('signinForm');
  form.addEventListener('submit', (e) => {
    const email = form.email.value.trim();
    const password = form.password.value.trim();

    if (!email || !password) {
      e.preventDefault();
      showToast('Please fill in both email and password.');
    }
  });

  // ✅ Show Laravel backend error
  @if ($errors->any())
      showToast("{{ $errors->first() }}");
  @endif
});
</script>
@endpush

<style>
/* ---------------- SIGN IN FORM ---------------- */
.signin-container {
  max-width: 1200px;
  margin: 60px auto 100px;
  padding: 10px;
  background: #fff;
  gap: 200px;
}

.signin-box {
  width: 1200px;
  display: flex;
  justify-content: space-between;
  border-top: 1px solid #ccc;
  border-bottom: 1px solid #ccc;
  padding: 40px 0;
  gap: 20px;
}

.signin-left, .signin-right {
  flex: 1;
}

.signin-left h2,
.signin-right h2 {
  font-size: 22px;
  letter-spacing: 1px;
  margin-bottom: 20px;
}

.signin-left p,
.signin-right p {
  color: #555;
  font-size: 15px;
  margin-bottom: 20px;
}

label {
  display: block;
  font-weight: bold;
  margin-top: 15px;
  font-size: 14px;
}

input[type="email"],
input[type="password"] {
  width: 100%;
  padding: 10px;
  margin-top: 6px;
  margin-bottom: 10px;
  border: 1px solid #ccc;
  font-size: 14px;
  border-radius: 5px;
}

.forgot-password {
  display: inline-block;
  margin-top: 5px;
  font-size: 13px;
  text-decoration: none;
  color: #000;
  transition: color 0.3s;
}

.forgot-password:hover {
  color: #444;
}

.btn-signin, .btn-register {
  display: inline-block;
  background: #000;
  color: #fff;
  border: none;
  padding: 12px 50px;
  font-size: 14px;
  font-weight: bold;
  letter-spacing: 1px;
  margin-top: 25px;
  cursor: pointer;
  transition: background 0.3s ease;
  text-decoration: none;
  border-radius: 5px;
}

.btn-signin:hover,
.btn-register:hover {
  background: #333;
}

.divider {
  width: 1px;
  background: #ccc;
  margin: 0 20px;
}

@media (max-width: 900px) {
  .signin-box {
    flex-direction: column;
    gap: 20px;
  }

  .divider {
    display: none;
  }

  .signin-container {
    margin: 120px 20px;
  }
}

/* ---------- AESTHETIC TOAST POPUP ---------- */
.toast {
  position: fixed;
  top: 30px;
  right: 30px;
  background: #000000ff;
  color: #fff;
  padding: 14px 20px;
  border-radius: 10px;
  box-shadow: 0 6px 20px rgba(0, 0, 0, 0.2);
  display: flex;
  align-items: center;
  gap: 10px;
  min-width: 280px;
  z-index: 9999;
  opacity: 0;
  transform: translateY(-20px);
  transition: all 0.4s ease;
  font-family: "Poppins", sans-serif;
}

.toast-icon {
  font-size: 20px;
}

.toast-message {
  flex: 1;
  font-size: 15px;
}

.toast-progress {
  position: absolute;
  bottom: 0;
  left: 0;
  height: 4px;
  background: rgba(255, 255, 255, 0.7);
  width: 100%;
  border-bottom-left-radius: 10px;
  border-bottom-right-radius: 10px;
  transform-origin: left;
}

@keyframes progress {
  from { width: 100%; }
  to { width: 0; }
}

.toast.show {
  opacity: 1;
  transform: translateY(0);
}

/* ✅ Green Success Style */
.toast.success {
  background: #28a745;
}

/* ✅ Red Error Style */
.toast.error {
  background: #000000ff;
}
</style>